<?php

namespace Modules\Inventory\Http\Controllers\Api;

use Exception;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Modules\Common\Http\Controllers\Api\CommonController;
use Modules\Inventory\Dtos\InventoryDto;
use Modules\Inventory\Http\Requests\Api\InventoryRequest;
use Modules\Inventory\Repositories\InventoryRepository;

class InventoryController extends CommonController
{
    /**
     * @var InventoryRepository
     */
    private $inventoryRepository;

    public function __construct(InventoryRepository $inventoryRepo)
    {
        $this->inventoryRepository = $inventoryRepo;
    }

    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        return view('inventory::index');
    }

    public function filter(Request $request): JsonResponse
    {
        $paginate = $request->paginate ? $request->paginate : 10;
        $orderBy = $request->orderBy ? $request->orderBy : 'created_at';
        $direction = $request->direction ? $request->direction : 'ASC';
        $filter = $request->filter ? json_decode($request->filter) : [];
        try {
            $inventories = $this->inventoryRepository->filter($filter, $orderBy, $direction, $paginate);

            $results = [];
            foreach ($inventories->items() as $value)
                $results[] = new InventoryDto($value);

            $inventories = $inventories->toArray();
            $inventories['data'] = $results;

            if (isset($inventories['links'])) {
                unset($inventories['links']);
            }

            return $this->sendResponse($inventories, __('common::msgs.el_models_retrieved_successfully', [
                'model' => trans_choice('inventory::msgs.label_inventory', 2)
            ]));
        } catch (QueryException $queryException) {
            return $this->sendError('Query Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_filter_column_not_exist')
            ]], 500);
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('inventory::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(InventoryRequest $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'product_id' => 'required',
                'branch_offices_id' => 'required'
            ]);

            if ($validator->fails()) {
                return response()->json(['status_code' => 400, 'message' => 'Bad request']);
            }

            $input = $request->all();
            $inventory = $this->inventoryRepository->createEntity($input);

            return $this->sendResponse(new InventoryDto($inventory), __('common::msgs.el_model_saved_successfully', [
                'model' => trans_choice('inventory::msgs.label_inventory', 1)
            ]), 201);
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('inventory::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('inventory::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update($id, InventoryRequest $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'product_id' => 'required',
                'branch_offices_id' => 'required'
            ]);

            if ($validator->fails()) {
                return response()->json(['status_code' => 400, 'message' => 'Bad request']);
            }

            $input = $request->all();

            $inventory = $this->inventoryRepository->find($id);

            if (empty($inventory)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.el_model_not_found', [
                        'model' => trans_choice('inventory::msgs.label_inventory', 1)
                    ])
                ]]);
            }

            $inventory = $this->inventoryRepository->updateEntity($input, $id);

            return $this->sendResponse(new InventoryDto($inventory), __('common::msgs.el_model_updated_successfully', [
                'model' => trans_choice('inventory::msgs.label_inventory', 1)
            ]));
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     * @param $id
     * @return JsonResponse
     */
    public function destroy($id): JsonResponse
    {
        try {
            $inventory = $this->inventoryRepository->find($id);

            if (empty($inventory)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.la_model_not_found', [
                        'model' => trans_choice('inventory::msgs.label_inventory', 1)
                    ])
                ]]);
            }

            $inventory->delete();

            return $this->sendSuccess(__('common::msgs.el_model_deleted_successfully', [
                'model' => trans_choice('inventory::msgs.label_inventory', 1)
            ]));
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function allExportExcel(Request $request): JsonResponse
    {
        $paginate = $request->paginate ? $request->paginate : 10;
        $orderBy = $request->orderBy ? $request->orderBy : 'date_created';
        $direction = $request->direction ? $request->direction : 'desc';
        $filter = $request->filter ? json_decode($request->filter) : [];

        $title = $request->title ? $request->title : '';
        $title = urldecode($title);

        try {

            $urlFile = $this->inventoryRepository->allExportExcel($filter, $orderBy, $direction, $paginate, $title);

            return $this->sendResponse($urlFile, __('common::msgs.el_models_export_successfully', [
                'model' => trans_choice('inventory::msgs.label_inventory', 2)
            ]));
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }
}
