<?php

namespace Modules\Quotation\Repositories;

use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Luecano\NumeroALetras\NumeroALetras;
use Modules\Common\Models\Bill;
use Modules\Common\Models\BranchOffice;
use Modules\Common\Models\TemporaryFile;
use Modules\Configuration\Models\Configuration;
use Modules\Invoice\Models\Invoice;
use Modules\Invoice\Models\InvoiceProduct;
use Modules\Purchase\Models\Purchase;
use Modules\Purchase\Models\PurchaseProduct;
use Modules\Quotation\Exceptions\QuotationIsAlreadyInvoicedException;
use Modules\Quotation\Exceptions\QuotationIsAlreadyPurchasedException;
use Modules\Quotation\Exports\QuotationsExport;
use Modules\Quotation\Models\Quotation;
use App\Repositories\BaseRepository;
use Modules\Quotation\Models\QuotationProduct;
use Modules\User\Models\User;
use Ozorrilla\IReportParser\IReportParser;

/**
 * Class QuotationRepository
 * @package Modules\Quotation\Repositories
 * @version December 8, 2022, 3:11 pm CST
 */
class QuotationRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'number',
        'creation_date',
        'expiration_date',
        'project',
        'seller',
        'status',
        'total_amount_piece',
        'total_amount_kilograms',
        'discount_applied',
        'subtotal',
        'vat_applied',
        'retention',
        'total',
        'notes',
        'observations',
        'branch_office_id',
        'customer_id',
        'customer_contact_id'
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
        return Quotation::class;
    }

    public function indexSearch($search)
    {
        $query = Quotation::query();
        $query->whereRaw("number like '%$search%'");
        return $query->get();
    }

    public function filter($filter = [], $orderBy = 'created_at', $direction = 'ASC', $paginate = 10)
    {
        $query = $this->buildQuery($filter, $orderBy, $direction);

        return $query->paginate($paginate);
    }

    public function buildQuery($filter, $orderBy, $direction)
    {
        $query = Quotation::query();
        $query->select('quotations.*');
        $query->join('branch_offices', 'branch_offices.id', '=', 'quotations.branch_office_id');
        $query->join('customers', 'customers.id', '=', 'quotations.customer_id');

        $filter_new = null;
        $exist_search = existFieldInFilter('search', $filter, $val_search);
        if ($exist_search) {
            $query->where('branch_offices.name', 'like', "%$val_search%");
            $query->orWhere('customers.reason_social', 'like', "%$val_search%");
            $query->orWhere('customers.trade_name', 'like', "%$val_search%");
            $query->orWhere('customers.rfc', 'like', "%$val_search%");
            $query->orWhere('quotations.number', 'like', "%$val_search%");
        } else {
            foreach ($filter as $filterField => $val) {
                if ($val[0] != 'customer_reason_social') {
                    $val[0] = 'quotations.' . $val[0];
                    $filter_new[] = $val;
                }
            }

            $exist_reason_social = existFieldInFilter('customer_reason_social', $filter, $val_reason_social);
            if ($exist_reason_social) {
                $query->whereRaw("(customers.reason_social like '%$val_reason_social%'");
                $query->orWhereRaw("customers.trade_name like '%$val_reason_social%')");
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
                $name = 'quotations.number';
                break;
            case 'creation_date':
                $name = 'quotations.creation_date';
                break;
            case 'expiration_date':
                $name = 'quotations.expiration_date';
                break;
            case 'status':
                $name = 'quotations.status';
                break;
            case 'customer_reason_social':
                $name = 'customers.reason_social';
                break;
            case 'branch_office_name':
                $name = 'branch_offices.name';
                break;
        }

        return $name;
    }

    public function createEntity($input)
    {
        $quotation = Quotation::create($input);

        if (isset($input['products']) && $input['products']) {
            foreach ($input['products'] as $product) {
                $product['quotation_id'] = $quotation->id;
                QuotationProduct::create($product);
            }
        }

        return $quotation;
    }

    public function updateEntity($input, $id)
    {
        $quotation = Quotation::find($id);
        if ($quotation->branchOffice->id != $input['branch_office_id']) {
            $input['number'] = $this->changeQuotationNumber($input['branch_office_id']);
        }

        $quotation->fill($input);
        $quotation->save();

        $quotationProductNotDeleteIds = [];
        if (isset($input['products']) && $input['products']) {
            foreach ($input['products'] as $product) {
                if ($product['id']) {
                    $quotationProduct = QuotationProduct::find($product['id']);
                    $quotationProduct->fill($product);
                    $quotationProduct->save();
                    $quotationProductNotDeleteIds[] = $product['id'];
                } else {
                    $product['quotation_id'] = $quotation->id;
                    $quotationProduct = QuotationProduct::create($product);
                    $quotationProductNotDeleteIds[] = $quotationProduct->id;
                }
            }
        }

        QuotationProduct::where('quotation_id', $quotation->id)
            ->whereNotIn('id', $quotationProductNotDeleteIds)
            ->delete();

        return $quotation;
    }

    public function changeQuotationNumber($branch_office_id)
    {
        $branchOffice = BranchOffice::find($branch_office_id);
        $lastQuotation = $branchOffice->quotations()
            ->whereNotNull('number')
            ->get()
            ->last();

        $start = 'CT' . $branchOffice->serial;
        $id = 1;
        if ($lastQuotation) {
            $number = explode("-", $lastQuotation->number)[1];
            $id = ($number * 1) + 1;
        }

        return createUniqueCode($start, $id);
    }

    public function exportPdf($id)
    {
        $quotation = Quotation::find($id);

        $products = array();
        $count = 1;
        $amount_kilograms_total = 0;
        foreach ($quotation->products as $quotationProduct) {
            $product = $quotationProduct->product;
            $products[] = [
                'number' => $count,
                'description' => $quotationProduct->description,
                'text_long' => $quotationProduct->text_long,
                'amount_piece' => $quotationProduct->amount_piece,
                'amount_kilograms' => $quotationProduct->amount_kilograms,
                'price' => '$ ' . number_format($quotationProduct->price, 2, '.', ','),
                'subtotal' => '$ ' . number_format($quotationProduct->subtotal, 2, '.', ',')
            ];
            $count++;
            $amount_kilograms_total += $quotationProduct->amount_kilograms;
        }

        $countProducts = count($products);
        if ($countProducts < 20) {
            while ($countProducts < 20) {
                $products[] = [
                    'number' => $count,
                    'description' => null,
                    'text_long' => null,
                    'amount_piece' => null,
                    'amount_kilograms' => null,
                    'price' => null,
                    'subtotal' => null
                ];
                $count++;
                $countProducts++;
            }
        }

        $parameters = $this->getParametersToPrint($id);
        $parameters['TOTAL_KGS'] = $amount_kilograms_total;

        $path = base_path('Modules/Quotation/Reports/');
        $xml_string = file_get_contents($path . "/quotation.jrxml");
        $report = new IReportParser();
        $report->loadFromXml($xml_string, $products, $parameters);

        $name = 'Cotizacion ' . $quotation->number;
        $url = 'temporaryFiles/' . $name . '.pdf';
        TemporaryFile::updateOrCreate(['url' => $url], ['name' => $name, 'model' => 'PdfExport']);

        $report->show($name . '.pdf', 'F');
        return Storage::disk('public')->url($url);
    }

    public function exportPdfWithOtherFormat($id)
    {
        $quotation = Quotation::find($id);

        $products = array();
        foreach ($quotation->products as $quotationProduct) {
            $product = $quotationProduct->product;
            $products[] = [
                'number' => $product->number,
                'description' => $quotationProduct->description,
                'amount_piece' => $quotationProduct->amount_piece,
                'amount_kilograms' => $quotationProduct->amount_kilograms,
                'price' => $quotationProduct->price,
                'unit_measurement' => $product->unitMeasurement->description,
                'discount_applied' => $quotationProduct->discount_applied,
                'subtotal' => $quotationProduct->subtotal,
                'vat_applied' => $quotationProduct->vat_applied,
                'total' => $quotationProduct->total,
                'observations' => $quotationProduct->observations
            ];
        }

        $parameters = $this->getParametersToPrint($id);

        $path = base_path('Modules/Quotation/Reports/');
        $xml_string = file_get_contents($path . "/quotationWithOtherFormat.jrxml");
        $report = new IReportParser();
        $report->loadFromXml($xml_string, $products, $parameters);

        $name = 'Cotizacion ' . $quotation->number;
        $url = 'temporaryFiles/' . $name . '.pdf';
        TemporaryFile::updateOrCreate(['url' => $url], ['name' => $name, 'model' => 'PdfExport']);

        $report->show($name . '.pdf', 'F');
        return Storage::disk('public')->url($url);
    }

    public function getParametersToPrint($id)
    {
        $configuration = Configuration::find(1);
        $bill = Bill::find(1);

        $quotation = Quotation::find($id);
        $branch_office = $quotation->branchOffice;
        $receptor = $quotation->customer;

        $direction = null;
        if ($receptor->rfc != 'RFC') {
            if ($receptor->street || $receptor->exterior_number || $receptor->interior_number) {
                $direction = $receptor->street . " " . $receptor->exterior_number . " " . $receptor->interior_number . "\n" .
                    $receptor->cologne->name . ($receptor->location ? (", " . $receptor->location->name) : '') . ", " . $receptor->municipality->name . "\n" .
                    $receptor->stateCountry->name . ", " . $receptor->country->name . ", " . $receptor->postalCode->code;
            } else {
                $direction = $receptor->cologne->name . ($receptor->location ? (", " . $receptor->location->name) : '') . ", " . $receptor->municipality->name . "\n" .
                    $receptor->stateCountry->name . ", " . $receptor->country->name . ", " . $receptor->postalCode->code;
            }
        }

        if ($branch_office->street || $branch_office->exterior_number || $branch_office->interior_number) {
            $transmiter_direction = $branch_office->street . " " . $branch_office->exterior_number . " " . $branch_office->interior_number . "\n" .
                $branch_office->cologne->name . ($branch_office->location ? (", " . $branch_office->location->name) : '') . ", " . $branch_office->municipality->name . "\n" .
                $branch_office->stateCountry->name . ", " . $branch_office->country->name . ", " . $branch_office->postalCode->code;
        } else {
            $transmiter_direction = $branch_office->cologne->name . ($branch_office->location ? (", " . $branch_office->location->name) : '') . ", " . $branch_office->municipality->name . "\n" .
                $branch_office->stateCountry->name . ", " . $branch_office->country->name . ", " . $branch_office->postalCode->code;
        }

        $formatter = new NumeroALetras();
        $totalInWords = ucfirst(mb_strtolower($formatter->toInvoice($quotation->total, 2))) . 'MXN';

        return [
            'LOGO' => $configuration->file ? 'public/' . $configuration->file->url : null,
            'CELLPHONE' => $configuration->cellphone,
            'WEBSITE' => $configuration->website,
            'RECEPTOR_REASON_SOCIAL' => $receptor->trade_name ? $receptor->trade_name : $receptor->reason_social,
            'RECEPTOR_RFC' => $receptor->rfc != 'RFC' ? $receptor->rfc : null,
            'RECEPTOR_EMAIL' => $receptor->email,
            'RECEPTOR_CELLPHONE' => $receptor->cellphone,
            'RECEPTOR_DIRECTION' => $direction,
            'RECEPTOR_FISCAL_REGIMEN' => $receptor->fiscalRegimen->description,
            'TRANSMITTER_REASON_SOCIAL' => $configuration->reason_social,
            'TRANSMITTER_RFC' => $configuration->rfc,
            'TRANSMITTER_DIRECTION' => $transmiter_direction,
            'TRANSMITTER_FISCAL_REGIMEN' => $configuration->fiscalRegimen->description,
            'NUMBER' => $quotation->number,
            'STATUS' => $quotation->status,
            'CREATION_DATE' => $quotation->creation_date,
            'PROJECT' => $quotation->project,
            'DISCOUNT_APPLIED' => $quotation->discount_applied,
            'SUBTOTAL' => $quotation->subtotal,
            'VAT_APPLIED' => $quotation->vat_applied,
            'TOTAL' => $quotation->total,
            'TOTAL_IN_WORDS' => $totalInWords,
            'SELLER' => $quotation->seller,
            'NOTES' => $quotation->notes,
            'OBSERVATIONS' => $quotation->observations,
            'NAME_BANK' => $bill->name_bank,
            'NUMBER_BANK' => $bill->number,
            'CLABE_BANK' => $bill->clabe,
            'WATERMARK' => 'public/watermark/watermark.jpg'
        ];
    }

    public function exportExcel($filter = [])
    {
        $query = $this->buildQuery($filter, 'created_at', 'ASC');

        $name = 'Cotizaciones' . '-' . Carbon::now()->format('d-m-Y H.i.s');

        $url = 'temporaryFiles/' . $name . '.xlsx';

        (new QuotationsExport($query))->store($url, 'public');

        TemporaryFile::updateOrCreate(['url' => $url], ['name' => $name, 'model' => 'QuotationsExport']);

        return Storage::disk('public')->url($url);
    }

    public function sendToPurchase($id)
    {
        $quotation = Quotation::find($id);

        if ($quotation->purchase)
            throw new QuotationIsAlreadyPurchasedException();

        $purchase = Purchase::create([
            'date' => Carbon::now()->format('Y-m-d'),
            'ticket_type' => 'COMPRA',
            'currency' => 'PESOS_MXN',
            'payment_way' => 'CONTADO',
            'discount_applied' => '0.00',
            'subtotal' => '0.00',
            'vat_applied' => '0.00',
            'total' => '0.00',
            'branch_office_id' => $quotation->branchOffice->id,
            'quotation_id' => $quotation->id,
            'payment_format_id' => ($quotation->customer->paymentFormat) ? $quotation->customer->paymentFormat->id : 1,
            'user_employee_id' => User::where('id', '!=', 1)->first()->id,
            'user_authorize_id' => Auth::user()->id
        ]);

        $purchase_subtotal = $purchase_vat_applied = $purchase_total = 0;
        foreach ($quotation->products as $quotationProduct) {
            $product = $quotationProduct->product;
            $amount = $product->unitMeasurement->key_sat == 'KGM' ? $quotationProduct->amount_kilograms : $quotationProduct->amount_piece;
            $price = $product->purchase_price;
            $subtotal = $amount * $price;
            $vat_applied = $subtotal * (16 / 100);
            $total = $subtotal + $vat_applied;

            PurchaseProduct::create([
                'description' => $quotationProduct->description,
                'amount_piece' => $quotationProduct->amount_piece,
                'amount_kilograms' => $quotationProduct->amount_kilograms,
                'price' => $price,
                'discount' => '0',
                'discount_applied' => '0.00',
                'subtotal' => $subtotal,
                'vat' => '16',
                'vat_applied' => $vat_applied,
                'total' => $total,
                'product_id' => $product->id,
                'provider_id' => $product->provider->id,
                'purchase_id' => $purchase->id
            ]);

            $purchase_subtotal += $subtotal;
            $purchase_vat_applied += $vat_applied;
            $purchase_total += $total;
        }

        $purchase->subtotal = $purchase_subtotal;
        $purchase->vat_applied = $purchase_vat_applied;
        $purchase->total = $purchase_total;
        $purchase->save();

        return $quotation;
    }

    public function sendToInvoice($id)
    {
        $quotation = Quotation::find($id);

        if ($quotation->invoice)
            throw new QuotationIsAlreadyInvoicedException();

        $invoice = Invoice::create([
            'payment_condition' => 'CONTADO',
            'discount_applied' => $quotation->discount_applied,
            'subtotal' => $quotation->subtotal,
            'vat_applied' => $quotation->vat_applied,
            'retention' => $quotation->retention,
            'total' => $quotation->total,
            'customer_id' => $quotation->customer->id,
            'customer_contact_id' => $quotation->customerContact ? $quotation->customerContact->id : null,
            'use_cfdi_id' => $quotation->customer->useCFDI->id,
            'payment_method_id' => ($quotation->customer->paymentMethod) ? $quotation->customer->paymentMethod->id : 1,
            'payment_format_id' => ($quotation->customer->paymentFormat) ? $quotation->customer->paymentFormat->id : 1,
            'branch_office_id' => $quotation->branchOffice->id,
            'quotation_id' => $quotation->id
        ]);

        foreach ($quotation->products as $quotationProduct) {
            $product = $quotationProduct->product;
            InvoiceProduct::create([
                'description' => $quotationProduct->description,
                'amount' => $product->unitMeasurement->key_sat == 'KGM' ? $quotationProduct->amount_kilograms : $quotationProduct->amount_piece,
                'price' => $quotationProduct->price,
                'discount' => $quotationProduct->discount,
                'discount_applied' => $quotationProduct->discount_applied,
                'subtotal' => $quotationProduct->subtotal,
                'vat' => $quotationProduct->vat,
                'vat_applied' => $quotationProduct->vat_applied,
                'total' => $quotationProduct->total,
                'product_id' => $product->id,
                'catalogue_id' => $product->catalogue->id,
                'unit_measurement_id' => $product->unitMeasurement->id,
                'invoice_id' => $invoice->id
            ]);
        }

        $quotation->status = 'ACEPTADA';
        $quotation->save();

        return $quotation;
    }
}
