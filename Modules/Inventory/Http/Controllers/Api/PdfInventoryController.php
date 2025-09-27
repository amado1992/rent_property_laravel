<?php

namespace Modules\Inventory\Http\Controllers\Api;

use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Modules\Common\Http\Controllers\Api\CommonController;
use Modules\Configuration\Models\Configuration;
use Modules\Inventory\Repositories\InventoryRepository;

class PdfInventoryController extends CommonController
{
    /**
     * @var InventoryRepository
     */
    private $repository;

    public function __construct(InventoryRepository $repository)
    {
        $this->repository = $repository;
    }


    public function generateInventoryPdf(int $id, Request $request)
    {
        $paginate = $request->paginate ? $request->paginate : 10;
        $orderBy = $request->orderBy ? $request->orderBy : 'created_at';
        $direction = $request->direction ? $request->direction : 'desc';
        $filter = $request->filter ? json_decode($request->filter) : [];
        try {

            if ($id > 0) {
                $inventory = $this->repository->find($id);

                if (empty($inventory)) {
                    return $this->sendError('Not Found', ['errors' => [
                        'not_found' => __('common::msgs.el_model_not_found', [
                            'model' => trans_choice('inventory::msgs.label_inventory', 1)
                        ])
                    ]]);
                }
            }

            $config = Configuration::query()->first();
            $company_address = '';

            if (!empty($config)) {
                $company_address = $config->inline_address;
            }

            $result = $this->repository->pdfInventory($id, $filter, $orderBy, $direction, $paginate);
            $dateCreated = new Carbon($result[0]->date_created);

            $data = [
                'id' => $id,
                'folio' => $result[0]->folio,
                'price' => $result[0]->sales_price,
                'productNumber' => $result[0]->product_number,
                'productDescription' => $result[0]->product_description,
                'quantity' => $result[0]->quantity,
                'company_name' => $config->trade_name,
                'email' => $config->email,
                'cellphone' => $config->cellphone,
                'address' => $company_address,
                'sucursal_name' => $result[0]->sucursal_name,
                'productName' => $result[0]->product_name,
                'date' => $dateCreated->format('d/m/Y'),
                'movements' => $result
            ];

            $pdf = PDF::loadView('inventory::pdf.inventory', $data);

            return $pdf->download("");

        } catch (Exception $exception) {
            dd($exception);
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }
}
