<?php

namespace Modules\Unit\Http\Controllers;

use Exception;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Modules\Common\Http\Controllers\Api\CommonController;
use Modules\Unit\Dtos\UnitDto;
use Modules\Unit\Http\Requests\UnitRequest;
use Modules\Unit\Repositories\UnitRepository;

class UnitController extends CommonController
{
    /**
     * @var UnitRepository
     */
    private $repository;

    public function __construct(UnitRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        return view('unit::index');
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('unit::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UnitRequest $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required',
                'address' => 'required',
                'types_units_id' => 'required',
                'properties_id' => 'required'
            ]);

            if ($validator->fails()) {
                return response()->json(['status_code' => 400, 'message' => 'Bad request']);
            }

            $input = $request->all();
            $unit = $this->repository->createEntity($input);

            return $this->sendResponse(new UnitDto($unit), __('common::msgs.el_model_saved_successfully', [
                'model' => trans_choice('unit::msgs.label_unit', 1)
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
        return view('unit::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('unit::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update($id, UnitRequest $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required',
                'address' => 'required',
                'types_units_id' => 'required',
                'properties_id' => 'required'
            ]);

            if ($validator->fails()) {
                return response()->json(['status_code' => 400, 'message' => 'Bad request']);
            }

            $input = $request->all();

            $unit = $this->repository->find($id);

            if (empty($unit)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.el_model_not_found', [
                        'model' => trans_choice('unit::msgs.label_unit', 1)
                    ])
                ]]);
            }

            $unit = $this->repository->updateEntity($input, $id);

            return $this->sendResponse(new UnitDto($unit), __('common::msgs.el_model_updated_successfully', [
                'model' => trans_choice('unit::msgs.label_unit', 1)
            ]));
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id): \Illuminate\Http\JsonResponse
    {
        try {
            $row = $this->repository->find($id);

            if (empty($row)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.la_model_not_found', [
                        'model' => trans_choice('unit::msgs.label_unit', 1)
                    ])
                ]]);
            }

            $row->delete();

            return $this->sendSuccess(__('common::msgs.el_model_deleted_successfully', [
                'model' => trans_choice('unit::msgs.label_unit', 1)
            ]));
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }

    public function filter(Request $request): \Illuminate\Http\JsonResponse
    {
        $paginate = $request->paginate ? $request->paginate : 10;
        $orderBy = $request->orderBy ? $request->orderBy : 'created_at';
        $direction = $request->direction ? $request->direction : 'ASC';
        $filter = $request->filter ? json_decode($request->filter) : [];

        try {
            $rows = $this->repository->filter($filter, $orderBy, $direction, $paginate);

            $results = [];
            foreach ($rows as $value)
                $results[] = new UnitDto($value);

            $rows = $rows->toArray();
            $rows['data'] = $results;

            if (isset($rows['links'])) {
                unset($rows['links']);
            }

            return $this->sendResponse($rows, __('common::msgs.el_models_retrieved_successfully', [
                'model' => trans_choice('unit::msgs.label_unit', 2)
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
}
