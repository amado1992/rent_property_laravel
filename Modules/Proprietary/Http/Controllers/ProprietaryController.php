<?php

namespace Modules\Proprietary\Http\Controllers;

use Exception;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Modules\Common\Http\Controllers\Api\CommonController;
use Modules\Proprietary\Dtos\ProprietaryDto;
use Modules\Proprietary\Http\Requests\ProprietaryRequest;
use Modules\Proprietary\Repositories\ProprietaryRepository;

class ProprietaryController extends CommonController
{
    /**
     * @var ProprietaryRepository
     */
    private $repository;

    public function __construct(ProprietaryRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        return view('proprietary::index');
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('proprietary::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProprietaryRequest $request): \Illuminate\Http\JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'reason_social' => 'required'
            ]);

            if ($validator->fails()) {
                return response()->json(['status_code' => 400, 'message' => 'Bad request']);
            }

            $input = $request->all();
            $row = $this->repository->createEntity($input);

            return $this->sendResponse(new ProprietaryDto($row), __('common::msgs.el_model_saved_successfully', [
                'model' => trans_choice('proprietary::msgs.label_proprietary', 1)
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
        return view('proprietary::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('proprietary::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param int $id
     * @param ProprietaryRequest $request
     * @return JsonResponse
     */
    public function update(int $id, ProprietaryRequest $request): \Illuminate\Http\JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'reason_social' => 'required'
            ]);

            if ($validator->fails()) {
                return response()->json(['status_code' => 400, 'message' => 'Bad request']);
            }

            $input = $request->all();

            $row = $this->repository->find($id);

            if (empty($row)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.el_model_not_found', [
                        'model' => trans_choice('proprietary::msgs.label_proprietary', 1)
                    ])
                ]]);
            }

            $row = $this->repository->updateEntity($input, $id);

            return $this->sendResponse(new ProprietaryDto($row), __('common::msgs.el_model_updated_successfully', [
                'model' => trans_choice('proprietary::msgs.label_proprietary', 1)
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
                        'model' => trans_choice('proprietary::msgs.label_proprietary', 1)
                    ])
                ]]);
            }

            $row->delete();

            return $this->sendSuccess(__('common::msgs.el_model_deleted_successfully', [
                'model' => trans_choice('proprietary::msgs.label_proprietary', 1)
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
                $results[] = new ProprietaryDto($value);

            $rows = $rows->toArray();
            $rows['data'] = $results;

            if (isset($rows['links'])) {
                unset($rows['links']);
            }

            return $this->sendResponse($rows, __('common::msgs.el_models_retrieved_successfully', [
                'model' => trans_choice('proprietary::msgs.label_proprietary', 2)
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
                $results[] = new ProprietaryDto($value);

            return $this->sendResponse($results, __('common::msgs.el_models_retrieved_successfully', [
                'model' => trans_choice('proprietary::msgs.label_proprietary', 2)
            ]));
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }
}
