<?php

namespace Modules\Purchase\Repositories;

use Carbon\Carbon;
use Illuminate\Container\Container as Application;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Luecano\NumeroALetras\NumeroALetras;
use Modules\Common\Models\BranchOffice;
use Modules\Common\Models\TemporaryFile;
use Modules\Configuration\Models\Configuration;
use Modules\Inventory\Models\Inventory;
use Modules\Inventory\Models\MotiveMovement;
use Modules\Inventory\Models\Movement;
use Modules\Inventory\Repositories\InventoryRepository;
use Modules\Inventory\Repositories\MovementRepository;
use Modules\Purchase\Exports\PurchasesExport;
use Modules\Purchase\Models\Purchase;
use App\Repositories\BaseRepository;
use Modules\Purchase\Models\PurchaseProduct;
use Modules\Purchase\Models\Reception;
use Ozorrilla\IReportParser\IReportParser;

/**
 * Class PurchaseRepository
 * @package Modules\Purchase\Repositories
 * @version June 11, 2021, 7:16 pm UTC
 */
class PurchaseRepository extends BaseRepository
{
    /**
     * @var InventoryRepository
     */
    private $inventoryRepository;
    /**
     * @var MovementRepository
     */
    private $movementRepository;

    public function __construct(Application         $app,
                                InventoryRepository $inventoryRepo,
                                MovementRepository  $movementRepo)
    {
        parent::__construct($app);

        $this->inventoryRepository = $inventoryRepo;
        $this->movementRepository = $movementRepo;
    }

    /**
     * @var array
     */
    protected $fieldSearchable = [
        'number',
        'date',
        'ticket_type',
        'currency',
        'payment_way',
        'payment_date',
        'discount_applied',
        'subtotal',
        'vat_applied',
        'total',
        'total_paid',
        'payment_status',
        'status',
        'observations',
        'branch_office_id',
        'quotation_id',
        'payment_format_id',
        'provider_id',
        'user_employee_id',
        'user_authorize_id',
        'bill_id'
    ];

    /**
     * Return searchable fields
     *
     * @return array
     */
    public function getFieldsSearchable()
    {
        return $this->fieldSearchable;
    }

    /**
     * Configure the Model
     **/
    public function model()
    {
        return Purchase::class;
    }

    public function filter($filter = [], $orderBy = 'created_at', $direction = 'ASC', $paginate = 10)
    {
        $query = $this->buildQuery($filter, $orderBy, $direction);

        return $query->paginate($paginate);
    }

    public function buildQuery($filter, $orderBy, $direction)
    {
        $query = Purchase::query();
        $query->select('purchases.*');
        $query->join('branch_offices', 'branch_offices.id', '=', 'purchases.branch_office_id');
        $query->leftJoin('providers', 'providers.id', '=', 'purchases.provider_id');

        $filter_new = null;
        $exist_search = existFieldInFilter('search', $filter, $val_search);
        if ($exist_search) {
            $query->leftJoin('payment_formats', 'payment_formats.id', '=', 'purchases.payment_format_id');
            $query->where('providers.reason_social', 'like', "%$val_search%");
            $query->orWhere('branch_offices.name', 'like', "%$val_search%");
            $query->orWhere('payment_formats.description', 'like', "%$val_search%");
            $query->orWhere('purchases.number', 'like', "%$val_search%");
            $query->orWhere('purchases.payment_way', 'like', "%$val_search%");
        } else {
            foreach ($filter as $filterField => $val) {
                $val[0] = 'purchases.' . $val[0];
                $filter_new[] = $val;
            }
        }

        if ($orderBy !== 'created_at')
            $orderBy = $this->orderQueryBy($orderBy);

        return buildFilterQuery($filter_new, $query, $orderBy, $direction);
    }

    public function orderQueryBy($orderBy)
    {
        $name = 'created_at';

        switch ($orderBy) {
            case 'number':
                $name = 'purchases.number';
                break;
            case 'date':
                $name = 'purchases.date';
                break;
            case 'provider_name':
                $name = 'providers.reason_social';
                break;
            case 'branch_office_name':
                $name = 'branch_offices.name';
                break;
        }

        return $name;
    }

    public function createEntity($input)
    {
        if ($input['payment_way'] === 'CONTADO')
            $input['payment_date'] = null;
        else if ($input['payment_way'] === 'CRÉDITO')
            $input['payment_format_id'] = null;
        $purchase = Purchase::create($input);

        if (isset($input['products']) && $input['products']) {
            foreach ($input['products'] as $product) {
                $product['purchase_id'] = $purchase->id;
                PurchaseProduct::create($product);

                /*$inventory = Inventory::query()
                    ->where('branch_offices_id', $input['branch_office_id'])
                    ->where('product_id', $product['product_id'])->first();*/

                /*if (!empty($inventory)) {
                    $inventory->quantity += $product['amount_piece'];
                    $inventory->fill((array)$inventory);
                    $inventory->save();

                    $this->sumMotiveMovement($product['amount_piece'], $inventory->quantity, $inventory->id, $purchase->id);
                } else {

                    $inventoryNew = Inventory::query()->create([
                        'product_id' => $product['product_id'],
                        'branch_offices_id' => $input['branch_office_id'],
                        'quantity' => $product['amount_piece'],
                        'sold' => 0,
                        'given' => 0,
                        'sales_price' => $product['price'],
                        'purchase_price' => 0.00,
                        'revenues' => 0.00,
                        'date_created' => Carbon::now()->toDateTimeString(),
                        'user_created_id' => Auth::user()->id,
                        'user_updated_id' => null
                    ]);

                    $this->sumMotiveMovement($product['amount_piece'], $inventoryNew->quantity, $inventoryNew->id, $purchase->id);
                }*/
            }
        }

        return $purchase;
    }

    public function updateEntity($input, $id)
    {
        $purchase = Purchase::find($id);
        if ($purchase->branchOffice->id != $input['branch_office_id']) {
            $input['number'] = $this->changeRequestNumber($input['branch_office_id']);
        }

        if ($input['payment_way'] === 'CONTADO')
            $input['payment_date'] = null;
        else if ($input['payment_way'] === 'CRÉDITO')
            $input['payment_format_id'] = null;

        $purchase->fill($input);
        $purchase->save();

        $purchaseProductNotDeleteIds = [];
        if (isset($input['products']) && $input['products']) {
            foreach ($input['products'] as $product) {

                $inventory = Inventory::query()
                    ->where('branch_offices_id', $input['branch_office_id'])
                    ->where('product_id', $product['product_id'])->first();

                if (empty($inventory)) {
                    $inventory = Inventory::query()->create([
                        'product_id' => $product['product_id'],
                        'branch_offices_id' => $input['branch_office_id'],
                        'quantity' => $product['amount_piece'],
                        'sold' => 0,
                        'given' => 0,
                        'sales_price' => $product['price'],
                        'purchase_price' => 0.00,
                        'revenues' => 0.00,
                        'date_created' => Carbon::now()->toDateTimeString(),
                        'user_created_id' => Auth::user()->id,
                        'user_updated_id' => null
                    ]);
                }

                if ($product['id']) {
                    $purchaseProduct = PurchaseProduct::query()
                        ->where('purchase_id', '=', $id)
                        ->where('product_id', '=', $product['product_id'])->first();

                    $quantity = $inventory->quantity - $purchaseProduct->amount_piece + $product['amount_piece'];

                    $inventory->quantity = $quantity;
                    $inventory->fill((array)$inventory);
                    $inventory->save();

                    $this->sumMotiveMovement($product['amount_piece'], $inventory->quantity, $inventory->id, $purchase->id);

                    $purchaseProduct->fill($product);
                    $purchaseProduct->save();
                    $purchaseProductNotDeleteIds[] = $product['id'];
                } else {

                    $inventory->quantity += $product['amount_piece'];
                    $inventory->fill((array)$inventory);
                    $inventory->save();

                    $this->sumMotiveMovement($product['amount_piece'], $inventory->quantity, $inventory->id, $purchase->id);

                    $product['purchase_id'] = $purchase->id;
                    $purchaseProduct = PurchaseProduct::create($product);
                    $purchaseProductNotDeleteIds[] = $purchaseProduct->id;
                }
            }
        }

        PurchaseProduct::where('purchase_id', $purchase->id)
            ->whereNotIn('id', $purchaseProductNotDeleteIds)
            ->delete();

        return $purchase;
    }

    public function changeRequestNumber($branch_office_id)
    {
        $branchOffice = BranchOffice::find($branch_office_id);
        $last_purchase = $branchOffice->purchases()
            ->whereNotNull('number')
            ->get()
            ->last();

        $start = 'C' . $branchOffice->serial;
        $id = 1;
        if ($last_purchase) {
            $number = explode("-", $last_purchase->number)[1];
            $id = ($number * 1) + 1;
        }

        return createUniqueCode($start, $id);
    }

    public function exportPdf($id)
    {
        $purchase = Purchase::find($id);

        $products = array();
        foreach ($purchase->products as $purchaseProduct) {
            $products[] = [
                'number' => $purchaseProduct->product->number,
                'description' => $purchaseProduct->description,
                'amount_piece' => $purchaseProduct->amount_piece,
                'amount_kilograms' => $purchaseProduct->amount_kilograms,
                'price' => $purchaseProduct->price,
                'subtotal' => $purchaseProduct->subtotal,
                'vat_applied' => $purchaseProduct->vat_applied,
                'total' => $purchaseProduct->total,
                'provider' => $purchaseProduct->provider->reason_social,
                'observations' => $purchaseProduct->observations
            ];
        }

        $parameters = $this->getParametersToPrint($id);

        $path = base_path('Modules/Purchase/Reports/');
        $xml_string = file_get_contents($path . "/purchase.jrxml");
        $report = new IReportParser();
        $report->loadFromXml($xml_string, $products, $parameters);

        $name = 'Compra ' . $purchase->number;
        $url = 'temporaryFiles/' . $name . '.pdf';
        TemporaryFile::updateOrCreate(['url' => $url], ['name' => $name, 'model' => 'PdfExport']);

        $report->show($name . '.pdf', 'F');
        return Storage::disk('public')->url($url);
    }

    public function getParametersToPrint($id)
    {
        $configuration = Configuration::find(1);

        $purchase = Purchase::find($id);
        $branch_office = $purchase->branchOffice;
        $provider = $purchase->provider;
        $user_employee = $purchase->userEmployee;
        $user_authorize = $purchase->userAuthorize;

        $branch_office_direction = $branch_office->street . " " . $branch_office->exterior_number . " " . $branch_office->interior_number
            . ", " . $branch_office->cologne->name . ($branch_office->location ? (", " . $branch_office->location->name) : '') . ", " . $branch_office->municipality->name
            . ", " . $branch_office->stateCountry->name . ", " . $branch_office->country->name . ", " . $branch_office->postalCode->code;

        if ($provider->street || $provider->exterior_number || $provider->interior_number) {
            $direction = $provider->street . " " . $provider->exterior_number . " " . $provider->interior_number . "\n" .
                $provider->cologne->name . ($provider->location ? (", " . $provider->location->name) : '') . ", " . $provider->municipality->name . "\n" .
                $provider->stateCountry->name . ", " . $provider->country->name . ", " . $provider->postalCode->code;
        } else {
            $direction = $provider->cologne->name . ($provider->location ? (", " . $provider->location->name) : '') . ", " . $provider->municipality->name . "\n" .
                $provider->stateCountry->name . ", " . $provider->country->name . ", " . $provider->postalCode->code;
        }

        $formatter = new NumeroALetras();
        $totalInWords = ucfirst(mb_strtolower($formatter->toInvoice($purchase->total, 2))) . ($purchase->currency == 'PESOS_MXN' ? 'MXN' : 'USD');

        return [
            'LOGO' => $configuration->file ? 'public/' . $configuration->file->url : null,
            'CELLPHONE' => $configuration->cellphone,
            'WEBSITE' => $configuration->website,
            'PROVIDER_REASON_SOCIAL' => $provider->reason_social,
            'PROVIDER_RFC' => $provider->rfc,
            'PROVIDER_DIRECTION' => $direction,
            'PROVIDER_FISCAL_REGIMEN' => $provider->fiscalRegimen->description,
            'PROVIDER_EMAIL' => $provider->email,
            'PROVIDER_PHONE' => $provider->cellphone,
            'NUMBER' => $purchase->number,
            'DATE' => $purchase->date,
            'CURRENCY' => $purchase->currency,
            'TICKET_TYPE' => $purchase->ticket_type,
            'PAYMENT_WAY' => $purchase->payment_way,
            'PAYMENT_DATE' => $purchase->payment_date,
            'DISCOUNT_APPLIED' => $purchase->discount_applied,
            'SUBTOTAL' => $purchase->subtotal,
            'VAT_APPLIED' => $purchase->vat_applied,
            'TOTAL' => $purchase->total,
            'STATUS' => $purchase->status,
            'PAYMENT_FORMAT' => $purchase->paymentFormat ? $purchase->paymentFormat->description : null,
            'TOTAL_IN_WORDS' => $totalInWords,
            'OBSERVATIONS' => $purchase->observations,
            'WATERMARK' => 'public/watermark/watermark.jpg'
        ];
    }

    public function exportExcel($filter = [])
    {
        $query = $this->buildQuery($filter, 'created_at', 'ASC');

        $name = 'Compras' . '-' . Carbon::now()->format('d-m-Y H.i.s');

        $url = 'temporaryFiles/' . $name . '.xlsx';

        (new PurchasesExport($query))->store($url, 'public');

        TemporaryFile::updateOrCreate(['url' => $url], ['name' => $name, 'model' => 'PurchasesExport']);

        return Storage::disk('public')->url($url);
    }

    public function sendToReception($id)
    {
        $purchase = Purchase::find($id);

        $reception = Reception::create([
            'date' => Carbon::now(),
            'purchase_id' => $purchase->id,
            'user_authorize_id' => $purchase->userAuthorize->id,
        ]);

        foreach ($purchase->products as $product) {
            $product->reception_id = $reception->id;
            $product->save();
        }

        $purchase->status = 'EN_RECEPCION';
        $purchase->save();

        return $purchase;
    }

    public function pay($input, $id)
    {
        $purchase = Purchase::find($id);
        $purchase->total_paid = $input['total_paid'];
        $purchase->bill_id = $input['bill_id'];
        $purchase->payment_status = 'PAGADA';
        $purchase->save();

        return $purchase;
    }

    public function cancel($id)
    {
        $purchase = Purchase::find($id);

        $branch_office = $purchase->branchOffice;

        foreach ($purchase->products as $purchaseProduct) {
            $amount_received = ($purchaseProduct->product->unitMeasurement->key_sat == 'KGM') ?
                $purchaseProduct->amount_kilograms_received :
                $purchaseProduct->amount_piece_received;

            $input = [
                'product_id' => $purchaseProduct->product_id,
                'branch_office_id' => $branch_office->id
            ];
            $inventory = $this->inventoryRepository->productExistsBranchOfficeInventory($input);
            if ($inventory) {
                if ($inventory->price != $purchaseProduct->price) {
                    $new_price = ($inventory->price * 2) - $purchaseProduct->price;
                    $new_price_level = ($inventory->product->sale_price - $new_price) * 100 / $new_price;

                    $inventory->product->purchase_price = $new_price;
                    $inventory->product->price_level = $new_price_level;
                    $inventory->product->save();

                    $inventory->price = $new_price;
                    $inventory->save();
                }

                $input = [
                    'amount' => $amount_received,
                    'observation' => 'Movimiento por una compra cancelada'
                ];

                $this->movementRepository->addMovement(5, $inventory, $input, $purchase->id);
            }
        }

        $purchase->status = 'CANCELADA';
        $purchase->payment_status = 'CANCELADA';
        $purchase->save();
        return $purchase;
    }

    public function sumMotiveMovement($amount, $quantity, $id, $purchase_id): void
    {
        $motive = MotiveMovement::query()->where('operation', '=', 'SUM')->first();
        $motiveMovementId = !empty($motive) ? $motive->id : null;

        $dateCurrent = Carbon::now();
            Movement::create([
                'date' => $dateCurrent->toDateString(),
                'amount' => $amount,
                'balance' => $quantity,
                'observation' => '',
                'inventory_id' => $id,
                'motive_movement_id' => $motiveMovementId,
                'user_id' => Auth::user()->id,
                'purchase_id' => $purchase_id,
                'invoice_id' => null
            ]);
    }
}
