<?php

namespace Modules\Expense\Http\Controllers;

use Exception;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Modules\Common\Http\Controllers\Api\CommonController;
use Modules\Expense\Dtos\ExpenseDto;
use Modules\Expense\Http\Requests\ExpenseRequest;
use Modules\Expense\Models\OperationType;
use Modules\Expense\Repositories\ExpenseRepository;

class ExpenseController extends CommonController
{
    /**
     * @var ExpenseRepository
     */
    private $repository;

    public function __construct(ExpenseRepository $repository)
    {
        $this->repository = $repository;
    }
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        return view('expense::index');
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('expense::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ExpenseRequest $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
            ]);

            if ($validator->fails()){
                return response()->json(['status_code' => 400, 'message' => 'Bad request']);
            }

            $input = $request->all();

            $row = $this->repository->createEntity($input);

            return $this->sendResponse(new ExpenseDto($row), __('common::msgs.el_model_saved_successfully', [
                'model' => trans_choice('expense::msgs.label_expense', 1)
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
        return view('expense::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('expense::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param int $id
     * @param ExpenseRequest $request
     * @return JsonResponse
     */
    public function update(int $id, ExpenseRequest $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
            ]);

            if ($validator->fails()) {
                return response()->json(['status_code' => 400, 'message' => 'Bad request']);
            }

            $input = $request->all();

            $row = $this->repository->find($id);

            if (empty($row)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.el_model_not_found', [
                        'model' => trans_choice('expense::msgs.label_expense', 1)
                    ])
                ]]);
            }

            $row = $this->repository->updateEntity($input, $id);

            return $this->sendResponse(new ExpenseDto($row), __('common::msgs.el_model_updated_successfully', [
                'model' => trans_choice('expense::msgs.label_expense', 1)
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
                        'model' => trans_choice('expense::msgs.label_expense', 1)
                    ])
                ]]);
            }

            $row->delete();

            return $this->sendSuccess(__('common::msgs.el_model_deleted_successfully', [
                'model' => trans_choice('expense::msgs.label_expense', 1)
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
        $contractId = $request->contractId;
        try {
            $rows = $this->repository->filter($filter, $orderBy, $direction, $paginate, $contractId);

            $results = [];
            foreach ($rows->items() as $value)
                $results[] = new ExpenseDto($value);

            $rows = $rows->toArray();
            $rows['data'] = $results;

            if (isset($rows['links'])) {
                unset($rows['links']);
            }

            return $this->sendResponse($rows, __('common::msgs.el_models_retrieved_successfully', [
                'model' => trans_choice('expense::msgs.label_expense', 2)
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
            $rows = $this->repository->indexSearchWithoutPaying($request->search, $request->contracts_id);

            $results = [];
            foreach ($rows as $value)
                $results[] = new ExpenseDto($value);

            return $this->sendResponse($results, __('common::msgs.el_models_retrieved_successfully', [
                'model' => trans_choice('expense::msgs.label_expense', 2)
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
    public function exportExcel(Request $request): JsonResponse
    {
        $paginate = $request->paginate ? $request->paginate : 10;
        $orderBy = $request->orderBy ? $request->orderBy : 'date_created';
        $direction = $request->direction ? $request->direction : 'desc';

        $orderBy = 'date_created';
        $direction = 'desc';
        $operation_type_id = $request->operation_type_id;

        $filter = $request->filter ? json_decode($request->filter) : [];

        try {

            $row = OperationType::query()->where('key', '=', $operation_type_id)->first();

            if (empty($row)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.el_model_not_found', [
                        'model' => trans_choice('expense::msgs.label_operation', 1)
                    ])
                ]]);
            }

            $urlFile = $this->repository->exportExcelExpense($filter, $orderBy, $direction, $paginate, $operation_type_id);

            return $this->sendResponse($urlFile, __('common::msgs.el_models_export_successfully', [
                'model' => trans_choice('order::msgs.label_expense', 2)
            ]));
        } catch (Exception $exception) {
            dd($exception);
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }
}
