<?php

namespace Modules\Common\Http\Controllers\Api;

use Exception;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Common\Repositories\TypeLeaseRepository;
use Modules\Common\Repositories\TypePropertyRepository;
use Modules\Proprietary\Dtos\ProprietaryDto;
use Modules\Proprietary\Http\Requests\ProprietaryRequest;

class TypeLeaseController extends CommonController
{
    /**
     * @var TypeLeaseRepository
     */
    private $repository;

    public function __construct(TypeLeaseRepository $repository)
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
    public function store(ProprietaryRequest $request)
    {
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
     */
    public function update(int $id, ProprietaryRequest $request)
    {
    }

    /**
     * Remove the specified resource from storage.
     * @param $id
     */
    public function destroy($id)
    {
    }

    /**
     * Filter
     * @param Request $request
     */
    public function filter(Request $request)
    {
    }

    public function indexBySearch(Request $request): JsonResponse
    {
        try {
            $rows = $this->repository->indexSearch($request->search);

            return $this->sendResponse($rows, __('common::msgs.el_models_retrieved_successfully', [
                'model' => trans_choice('common::msgs.label_type_lease', 2)
            ]));
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }
}
