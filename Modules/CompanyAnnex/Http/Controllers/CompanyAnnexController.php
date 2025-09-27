<?php

namespace Modules\CompanyAnnex\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\CompanyAnnex\Http\Requests\CompanyAnnexRequest;
use Modules\CompanyAnnex\Models\CompanyAnnex;
use Modules\CompanyAnnex\Repositories\CompanyAnnexRepository;

use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Validator;
use Modules\Common\Http\Controllers\Api\CommonController;
use Modules\CompanyAnnex\Dtos\CompanyAnnexDto;

class CompanyAnnexController extends CommonController
{
    /**
     * @var CompanyAnnexRepository
     */
    private $repository;

    public function __construct(CompanyAnnexRepository $repository)
    {
        $this->repository = $repository;
    }
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        return view('companyannex::index');
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('companyannex::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CompanyAnnexRequest $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), []);

            if ($validator->fails()){
                return response()->json(['status_code' => 400, 'message' => 'Bad request']);
            }

            $input = $request->all();

            $exists = CompanyAnnex::query()->where('contracts_id', $request->contracts_id)->exists();

            if ($exists) {
                $message = "Ya existe un anexo con este contrato.";
                return $this->sendError($message, [], 400);
            }

            $row = $this->repository->createEntity($input);

            return $this->sendResponse(new CompanyAnnexDto($row), __('common::msgs.el_model_saved_successfully', [
                'model' => trans_choice('companyannex::msgs.label_company_annex', 1)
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
        return view('companyannex::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('companyannex::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param int $id
     * @param CompanyAnnexRequest $request
     * @return JsonResponse
     */
    public function update(int $id, CompanyAnnexRequest  $request): JsonResponse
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
                        'model' => trans_choice('companyannex::msgs.label_company_annex', 1)
                    ])
                ]]);
            }

            $exists = CompanyAnnex::query()->where('id', '!=', $row->id)
                ->where(function ($query) use ($request) {
                    $query->where('contracts_id', $request->contracts_id);
                })
                ->exists();

            if ($exists) {
                $message = "Ya existe un anexo con este contrato.";
                return $this->sendError($message, [], 400);
            }

            $row = $this->repository->updateEntity($input, $id);

            return $this->sendResponse(new CompanyAnnexDto($row), __('common::msgs.el_model_updated_successfully', [
                'model' => trans_choice('companyannex::msgs.label_company_annex', 1)
            ]));
        } catch (Exception $exception) {
            dd($exception);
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
                        'model' => trans_choice('companyannex::msgs.label_company_annex', 1)
                    ])
                ]]);
            }

            $row->delete();

            return $this->sendSuccess(__('common::msgs.el_model_deleted_successfully', [
                'model' => trans_choice('companyannex::msgs.label_company_annex', 1)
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

        $filter = $request->filter ? json_decode($request->filter) : [];

        try {
            $urlFile = $this->repository->exportExcel($filter, $orderBy, $direction, $paginate);

            return $this->sendResponse($urlFile, __('common::msgs.el_models_export_successfully', [
                'model' => trans_choice('order::msgs.label_company_annex', 2)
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
                $results[] = new CompanyAnnexDto($value);

            $rows = $rows->toArray();
            $rows['data'] = $results;

            if (isset($rows['links'])) {
                unset($rows['links']);
            }

            return $this->sendResponse($rows, __('common::msgs.el_models_retrieved_successfully', [
                'model' => trans_choice('companyannex::msgs.label_company_annex', 2)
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
            $rows = $this->repository->indexSearch($request->search, $request->annexes_id);

            $results = [];
            foreach ($rows as $value)
                $results[] = new CompanyAnnexDto($value);

            return $this->sendResponse($results, __('common::msgs.el_models_retrieved_successfully', [
                'model' => trans_choice('contract::msgs.label_company_annex', 2)
            ]));
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }
}
