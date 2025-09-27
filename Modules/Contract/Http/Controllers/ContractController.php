<?php

namespace Modules\Contract\Http\Controllers;

use Exception;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Modules\Common\Http\Controllers\Api\CommonController;
use Modules\Contract\Dtos\ContractDto;
use Modules\Contract\Http\Requests\ContractRequest;
use Modules\Contract\Repositories\ContractRepository;

class ContractController extends CommonController
{
    /**
     * @var ContractRepository
     */
    private $repository;

    public function __construct(ContractRepository $repository)
    {
        $this->repository = $repository;
    }
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        return view('contract::index');
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('contract::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ContractRequest $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'customers_id' => 'required',
                'properties_id' => 'required',
                'types_leases_id' => 'required',
                'payment_formats_id' => 'required'
            ]);

            if ($validator->fails()){
                return response()->json(['status_code' => 400, 'message' => 'Bad request']);
            }

            $input = $request->all();

            $row = $this->repository->createEntity($input);

            return $this->sendResponse(new ContractDto($row), __('common::msgs.el_model_saved_successfully', [
                'model' => trans_choice('contract::msgs.label_contract', 1)
            ]), 201);
        } catch (Exception $exception) {
            dd($exception);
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
        return view('contract::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('contract::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param int $id
     * @param ContractRequest $request
     * @return JsonResponse
     */
    public function update(int $id, ContractRequest $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'customers_id' => 'required',
                'properties_id' => 'required',
                'types_leases_id' => 'required',
                'payment_formats_id' => 'required'
            ]);

            if ($validator->fails()) {
                return response()->json(['status_code' => 400, 'message' => 'Bad request']);
            }

            $input = $request->all();

            $row = $this->repository->find($id);

            if (empty($row)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.el_model_not_found', [
                        'model' => trans_choice('contract::msgs.label_contract', 1)
                    ])
                ]]);
            }

            $row = $this->repository->updateEntity($input, $id);

            return $this->sendResponse(new ContractDto($row), __('common::msgs.el_model_updated_successfully', [
                'model' => trans_choice('contract::msgs.label_contract', 1)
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
            $row = $this->repository->find($id);

            if (empty($row)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.la_model_not_found', [
                        'model' => trans_choice('contract::msgs.label_contract', 1)
                    ])
                ]]);
            }

            $row->delete();

            $basePath = "contracts";
            $folderToDelete = "{$basePath}/{$row->folder_name}";

            if (Storage::disk('public')->exists($folderToDelete)) {
                Storage::disk('public')->deleteDirectory($folderToDelete);
            }

            return $this->sendSuccess(__('common::msgs.el_model_deleted_successfully', [
                'model' => trans_choice('contract::msgs.label_contract', 1)
            ]));
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }

    /**
     * Filter
     * @param Request $request
     * @return JsonResponse
     */
    public function filter(Request $request): JsonResponse
    {
        $paginate = $request->paginate ? $request->paginate : 10;
        $orderBy = $request->orderBy ? $request->orderBy : 'created_at';
        $direction = $request->direction ? $request->direction : 'ASC';
        $filter = $request->filter ? json_decode($request->filter) : [];
        try {
            $rows = $this->repository->filter($filter, $orderBy, $direction, $paginate);

            $results = [];
            foreach ($rows->items() as $value)
                $results[] = new ContractDto($value);

            $rows = $rows->toArray();
            $rows['data'] = $results;

            if (isset($rows['links'])) {
                unset($rows['links']);
            }

            return $this->sendResponse($rows, __('common::msgs.el_models_retrieved_successfully', [
                'model' => trans_choice('contract::msgs.label_contract', 2)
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

    public function indexBySearch(Request $request): JsonResponse
    {
        try {
            $rows = $this->repository->indexSearch($request->search, $request->contracts_id);

            $results = [];
            foreach ($rows as $value)
                $results[] = new ContractDto($value);

            return $this->sendResponse($results, __('common::msgs.el_models_retrieved_successfully', [
                'model' => trans_choice('contract::msgs.label_contract', 2)
            ]));
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }
}
