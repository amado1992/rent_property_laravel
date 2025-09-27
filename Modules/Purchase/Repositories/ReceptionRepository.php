<?php

namespace Modules\Purchase\Repositories;

use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Luecano\NumeroALetras\NumeroALetras;
use Modules\Common\Models\TemporaryFile;
use Modules\Configuration\Models\Configuration;
use Modules\Inventory\Models\Inventory;
use Modules\Inventory\Models\Movement;
use Modules\Inventory\Repositories\InventoryRepository;
use Modules\Inventory\Repositories\MovementRepository;
use Modules\Purchase\Models\PurchaseProduct;
use Modules\Purchase\Models\Reception;
use App\Repositories\BaseRepository;
use Illuminate\Container\Container as Application;
use Ozorrilla\IReportParser\IReportParser;

/**
 * Class ReceptionRepository
 * @package Modules\Purchase\Repositories
 * @version August 20, 2021, 5:49 pm UTC
 */
class ReceptionRepository extends BaseRepository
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
        'date',
        'document_number',
        'delivery_method',
        'status',
        'discount_applied',
        'subtotal',
        'vat_applied',
        'total',
        'observations',
        'purchase_id',
        'user_authorize_id'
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
        return Reception::class;
    }

    public function filter($filter = [], $orderBy = 'created_at', $direction = 'ASC', $paginate = 10)
    {
        $query = Reception::query();
        $query->select('receptions.*');
        $query->join('purchases', 'purchases.id', '=', 'receptions.purchase_id');
        $query->join('branch_offices', 'branch_offices.id', '=', 'purchases.branch_office_id');
        $query->join('providers', 'providers.id', '=', 'purchases.provider_id');

        $filter_new = null;
        $exist_search = existFieldInFilter('search', $filter, $val_search);
        if ($exist_search) {
            $query->where('providers.reason_social', 'like', "%$val_search%");
            $query->orWhere('branch_offices.name', 'like', "%$val_search%");
            $query->orWhere('purchases.number', 'like', "%$val_search%");
            $query->orWhere('receptions.document_number', 'like', "%$val_search%");
            $query->orWhere('receptions.delivery_method', 'like', "%$val_search%");
        } else {
            foreach ($filter as $filterField => $val) {
                if ($val[0] != 'number') {
                    $filter_new[] = $val;
                }
            }

            $exist_number = existFieldInFilter('number', $filter, $val_number);
            if ($exist_number) {
                $query->where('purchases.number', 'like', "%$val_number%");
            }
        }

        if ($orderBy !== 'created_at')
            $orderBy = $this->orderQueryBy($orderBy);

        $query = buildFilterQuery($filter_new, $query, $orderBy, $direction);
        return $query->paginate($paginate);
    }

    public function orderQueryBy($orderBy)
    {
        $name = 'created_at';

        switch ($orderBy) {
            case 'date':
                $name = 'receptions.date';
                break;
            case 'document_number':
                $name = 'receptions.document_number';
                break;
            case 'purchase_number':
                $name = 'purchases.number';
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

    public function updateEntity($input, $id)
    {
        $reception = Reception::find($id);
        $reception->fill($input);
        $reception->save();

        foreach ($input['products'] as $product) {
            if ($product['id']) {
                $purchaseProduct = PurchaseProduct::find($product['id']);
                $purchaseProduct->fill($product);
                $purchaseProduct->save();
            }
        }

        return $reception;
    }

    public function exportPdf($id)
    {
        $reception = Reception::find($id);

        $products = array();
        foreach ($reception->products as $purchaseProduct) {
            $products[] = [
                'number' => $purchaseProduct->product->number,
                'description' => $purchaseProduct->description,
                'amount_piece_received' => $purchaseProduct->amount_piece_received,
                'amount_kilograms_received' => $purchaseProduct->amount_kilograms_received,
                'price' => $purchaseProduct->price,
                'subtotal' => $purchaseProduct->subtotal_received,
                'vat_applied' => $purchaseProduct->vat_applied_received,
                'total' => $purchaseProduct->total_received,
                'provider' => $purchaseProduct->provider->reason_social,
                'observations' => $purchaseProduct->observations
            ];
        }

        $parameters = $this->getParametersToPrint($id);

        $path = base_path('Modules/Purchase/Reports/');
        $xml_string = file_get_contents($path . "/reception.jrxml");
        $report = new IReportParser();
        $report->loadFromXml($xml_string, $products, $parameters);

        $name = 'Recepcion ' . $reception->document_number;
        $url = 'temporaryFiles/' . $name . '.pdf';
        TemporaryFile::updateOrCreate(['url' => $url], ['name' => $name, 'model' => 'PdfExport']);

        $report->show($name . '.pdf', 'F');
        return Storage::disk('public')->url($url);
    }

    public function getParametersToPrint($id)
    {
        $configuration = Configuration::find(1);

        $reception = Reception::find($id);
        $branch_office = $reception->purchase->branchOffice;
        $provider = $reception->purchase->provider;
        $user_employee = $reception->purchase->userEmployee;
        $user_authorize = $reception->userAuthorize;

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
        $totalInWords = ucfirst(mb_strtolower($formatter->toInvoice($reception->total, 2))) . ($reception->purchase->currency == 'PESOS_MXN' ? 'MXN' : 'USD');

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
            'NUMBER' => $reception->purchase->number,
            'DATE' => $reception->purchase->date,
            'CURRENCY' => $reception->purchase->currency,
            'TICKET_TYPE' => $reception->purchase->ticket_type,
            'PAYMENT_WAY' => $reception->purchase->payment_way,
            'PAYMENT_DATE' => $reception->purchase->payment_date,
            'TOTAL' => $reception->purchase->total,
            'STATUS' => $reception->purchase->status,
            'PAYMENT_FORMAT' => $reception->purchase->paymentFormat ? $reception->purchase->paymentFormat->description : null,
            'TOTAL_IN_WORDS' => $totalInWords,
            'RECEPTION_DATE' => $reception->date,
            'RECEPTION_DOCUMENT_NUMBER' => $reception->document_number,
            'RECEPTION_DELIVERY_METHOD' => $reception->delivery_method,
            'RECEPTION_STATUS' => $reception->status,
            'RECEPTION_DISCOUNT_APPLIED' => $reception->discount_applied,
            'RECEPTION_SUBTOTAL' => $reception->subtotal,
            'RECEPTION_VAT_APPLIED' => $reception->vat_applied,
            'RECEPTION_TOTAL' => $reception->total,
            'RECEPTION_OBSERVATIONS' => $reception->observations
        ];
    }

    public function markAsReceived($id)
    {
        $reception = Reception::find($id);

        $branch_office = $reception->purchase->branchOffice;

        $received_partial = false;
        foreach ($reception->products as $purchaseProduct) {
            $product = $purchaseProduct->product;

            if ($product->unitMeasurement->key_sat == 'KGM') {
                $amount_with_compare = 'kilograms';
                $amount_received = $purchaseProduct->amount_kilograms_received;
            } else {
                $amount_with_compare = 'piece';
                $amount_received = $purchaseProduct->amount_piece_received;
            }

            $input = [
                'product_id' => $purchaseProduct->product_id,
                'branch_office_id' => $branch_office->id
            ];

            $inventory = Inventory::query()
                ->where('product_id', $input['product_id'])
                ->where('branch_offices_id', $input['branch_office_id'])->first();

            if ($inventory) {
                if ($inventory->sales_price != $purchaseProduct->price) {
                    $new_price = ($inventory->sales_price + $purchaseProduct->price) / 2;
                    $new_price_level = ($inventory->product->sale_price - $new_price) * 100 / $new_price;

                    $inventory->product->purchase_price = $new_price;
                    $inventory->product->price_level = $new_price_level;
                    $inventory->product->save();

                    $inventory->sales_price = $new_price;
                    $inventory->save();
                }

                $input = [
                    'amount' => $amount_received,
                    'observation' => 'Movimiento por una compra recibida'
                ];

                $this->movementRepository->addMovement(2, $inventory, $input, $reception->purchase->id);

            } else {

                $dateCurrent = Carbon::now();

                $initial_inventory = Inventory::create([
                    'product_id' => $purchaseProduct->product_id,
                    'branch_offices_id' => $branch_office->id,
                    'quantity' => $amount_received,
                    'sold' => 0,
                    'given' => 0,
                    'sales_price' => $purchaseProduct->price,
                    'purchase_price' => 0.00,
                    'revenues' => 0.00,
                    'date_created' => $dateCurrent->toDateTimeString(),
                    'user_created_id' => Auth::user()->id,
                    'user_updated_id' => Auth::user()->id
                ]);

                Movement::create([
                    'date' => $dateCurrent->toDateString(),
                    'amount' => $amount_received,
                    'balance' => $amount_received,
                    'observation' => 'Inicio de inventario desde el módulo de compra',
                    'inventory_id' => $initial_inventory->id,
                    'motive_movement_id' => 2,
                    'user_id' => Auth::user()->id
                ]);

                $movement = $initial_inventory->movements->first();
                $movement->purchase_id = $reception->purchase->id;
                $movement->save();


            }

            /*if (!$received_partial) {
                if ($amount_with_compare == 'piece' && $purchaseProduct->amount_piece != $purchaseProduct->amount_piece_received) {
                    $received_partial = true;
                } else if ($amount_with_compare == 'kilograms' && $purchaseProduct->amount_kilograms != $purchaseProduct->amount_kilograms_received) {
                    $received_partial = true;
                }
            }*/
        }

        //dd($received_partial);
        $reception->status = $received_partial ? 'RECEPCIONADA_PARCIAL' : 'RECEPCIONADA';
        $reception->save();

        $reception->purchase->status = $received_partial ? 'RECIBIDA_PARCIAL' : 'RECIBIDA';
        $reception->purchase->save();

        return $reception;
    }
}
