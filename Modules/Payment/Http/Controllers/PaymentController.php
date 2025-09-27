<?php

namespace Modules\Payment\Http\Controllers;

use Exception;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Modules\Common\Http\Controllers\Api\CommonController;
use Modules\Payment\Dtos\PaymentDto;
use Modules\Payment\Http\Requests\PaymentRequest;
use Modules\Payment\Repositories\PaymentRepository;

class PaymentController extends CommonController
{
    /**
     * @var PaymentRepository
     */
    private $repository;

    public function __construct(PaymentRepository $repository)
    {
        $this->repository = $repository;
    }
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        return view('payment::index');
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('payment::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PaymentRequest $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), []);

            if ($validator->fails()){
                return response()->json(['status_code' => 400, 'message' => 'Bad request']);
            }

            $input = $request->all();

            $row = $this->repository->createEntity($input);

            return $this->sendResponse(new PaymentDto($row), __('common::msgs.el_model_saved_successfully', [
                'model' => trans_choice('payment::msgs.label_payment', 1)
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
        return view('payment::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('payment::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param int $id
     * @param PaymentRequest $request
     * @return JsonResponse
     */
    public function update(int $id, PaymentRequest $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), []);

            if ($validator->fails()) {
                return response()->json(['status_code' => 400, 'message' => 'Bad request']);
            }

            $input = $request->all();

            $row = $this->repository->find($id);

            if (empty($row)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.el_model_not_found', [
                        'model' => trans_choice('payment::msgs.label_payment', 1)
                    ])
                ]]);
            }

            $row = $this->repository->updateEntity($input, $id);

            return $this->sendResponse(new PaymentDto($row), __('common::msgs.el_model_updated_successfully', [
                'model' => trans_choice('payment::msgs.label_payment', 1)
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
                        'model' => trans_choice('payment::msgs.label_payment', 1)
                    ])
                ]]);
            }

            $row->delete();

            $basePath = "payments";
            $folderToDelete = "{$basePath}/{$row->folder_name}";

            if (Storage::disk('public')->exists($folderToDelete)) {
                Storage::disk('public')->deleteDirectory($folderToDelete);
            }

            return $this->sendSuccess(__('common::msgs.el_model_deleted_successfully', [
                'model' => trans_choice('payment::msgs.label_payment', 1)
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
        $annexId = $request->annexId;

        try {
            $rows = $this->repository->filter($filter, $orderBy, $direction, $paginate, $contractId, $annexId);

            $results = [];
            foreach ($rows->items() as $value)
                $results[] = new PaymentDto($value);

            $rows = $rows->toArray();
            $rows['data'] = $results;

            if (isset($rows['links'])) {
                unset($rows['links']);
            }

            return $this->sendResponse($rows, __('common::msgs.el_models_retrieved_successfully', [
                'model' => trans_choice('payment::msgs.label_payment', 2)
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
            $rows = $this->repository->indexSearch($request->search);

            $results = [];
            foreach ($rows as $value)
                $results[] = new PaymentDto($value);

            return $this->sendResponse($results, __('common::msgs.el_models_retrieved_successfully', [
                'model' => trans_choice('payment::msgs.label_payment', 2)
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
        $id = $request->annexId;

        $filter = $request->filter ? json_decode($request->filter) : [];

        try {
            $urlFile = $this->repository->exportExcel($id, $filter, $orderBy, $direction, $paginate);

            return $this->sendResponse($urlFile, __('common::msgs.el_models_export_successfully', [
                'model' => trans_choice('payment::msgs.label_payment', 2)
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
    public function exportExcelContract(Request $request): JsonResponse
    {
        $paginate = $request->paginate ? $request->paginate : 10;
        $orderBy = $request->orderBy ? $request->orderBy : 'date_created';
        $direction = $request->direction ? $request->direction : 'desc';

        $orderBy = 'date_created';
        $direction = 'desc';

        $filter = $request->filter ? json_decode($request->filter) : [];

        try {
            $urlFile = $this->repository->exportExcelContract($filter, $orderBy, $direction, $paginate);

            return $this->sendResponse($urlFile, __('common::msgs.el_models_export_successfully', [
                'model' => trans_choice('payment::msgs.label_payment', 2)
            ]));
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }

}
