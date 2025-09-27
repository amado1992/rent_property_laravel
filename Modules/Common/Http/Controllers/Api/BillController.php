<?php

namespace Modules\Common\Http\Controllers\Api;

use Illuminate\Database\QueryException;
use Modules\Common\Dtos\BillDto;
use Modules\Common\Http\Requests\Api\BillRequest;
use Modules\Common\Repositories\BillRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Exception;

/**
 * Class BillController
 * @package Modules\Common\Http\Controllers\Api
 */
class BillController extends CommonController
{
    /**
     * @var BillRepository
     */
    private $billRepository;

    public function __construct(BillRepository $billRepo)
    {
        $this->billRepository = $billRepo;
    }

    /**
     * @param Request $request
     * @return JsonResponse
     *
     * @OA\Get (
     *     path="/v1/common/bills",
     *     summary="Get the list of bills.",
     *     tags={"Bills"},
     *     description="Get the list of bills.",
     *     operationId="indexBill",
     *     @OA\Response (
     *          response=200,
     *          description="Successful operation",
     *          @OA\JsonContent (
     *              type="object",
     *              @OA\Property (
     *                  property="data",
     *                  type="array",
     *                  @OA\Items (ref ="#/components/schemas/BillDto")
     *              ),
     *              @OA\Property (
     *                  property="message",
     *                  type="string"
     *              ),
     *              @OA\Property (
     *                  property="success",
     *                  type="boolean"
     *              )
     *          )
     *     ),
     *     @OA\Response (
     *          response=401,
     *          description="Unauthorized action."
     *     ),
     *     @OA\Response (
     *          response=403,
     *          description="Forbidden action.",
     *          @OA\JsonContent (ref ="#/components/schemas/Error")
     *     ),
     *     @OA\Response (
     *          response=500,
     *          description="Internal Server Error",
     *          @OA\JsonContent (ref ="#/components/schemas/Error")
     *     ),
     *     security={
     *          {"Bearer": {}}
     *     }
     * )
     */
    public function index(Request $request)
    {
        try {
            $bills = $this->billRepository->all();

            $results = [];
            foreach ($bills as $value)
                $results[] = new BillDto($value);

            return $this->sendResponse($results, __('common::msgs.la_models_retrieved_successfully', [
                'model' => trans_choice('common::msgs.label_bill', 2)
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
     *
     * @OA\Get (
     *     path="/v1/common/bills/filter/all",
     *     summary="Gets a filtered and paged list of bills.",
     *     tags={"Bills"},
     *     description="Gets a filtered and paged list of bills.",
     *     operationId="filterBill",
     *     @OA\Parameter (
     *          name="paginate",
     *          description="Number of items on each page.",
     *          in="query",
     *          required=false,
     *          @OA\Schema (type="integer"),
     *          example="10"
     *     ),
     *     @OA\Parameter (
     *          name="orderBy",
     *          description="Field by which we are going to order. Possible values (name_bank, number, clabe, created_at)",
     *          in="query",
     *          required=false,
     *          @OA\Schema (type="string"),
     *          example="number"
     *     ),
     *     @OA\Parameter (
     *          name="direction",
     *          description="Address in which we are going to order. Possible values (DESC or ASC)",
     *          in="query",
     *          required=false,
     *          @OA\Schema (type="string"),
     *          example="ASC"
     *     ),
     *     @OA\Parameter (
     *          name="page",
     *          description="Number of page",
     *          in="query",
     *          required=false,
     *          @OA\Schema (type="integer"),
     *          example="1"
     *     ),
     *     @OA\Parameter (
     *          name="filter",
     *          description="Cada elemento del arreglo filter debe estar en el formato: [[''<b>campo</b>'',''<b>operador</b>'',''<b>valor</b>'']]. <br>
                            <br><b>campo</b>(string): uno de los siguientes valores (<b>name_bank, number, clabe</b>).
                            <br><b>operador</b>(string): Los posibles operadores son: ''='', ''!='', ''like'',  ''>'', ''<''.
                            <br><b>valor</b>: El valor que se usara en la busqueda.
                            <br><br><b>ej</b>: [[''name_bank'',''like'',''Banco''],[''number'',''like'',''01''],[''clabe'',''like'',''5255'']]
                            <br><br><b>Nota: Cuando se envia el operador like en el filter el valor no debe contener los signos de ''%''.</b>",
     *          in="query",
     *          required=false,
     *          @OA\Schema (
     *              type="array",
     *              @OA\Items (
     *                  @OA\Property (
     *                      property="campo",
     *                      description="Campo para agregar al criterio de busqueda. Uno de los siguientes valores (<b>name_bank, number, clabe</b>).",
     *                      type="string"
     *                  ),
     *                  @OA\Property (
     *                      property="operador",
     *                      description="Los posibles operadores son: ''='', ''!='', ''like'',  ''>'', ''<''.",
     *                      type="string",
     *                      example="="
     *                  ),
     *                  @OA\Property (
     *                      property="valor",
     *                      description="Valor para comparar en la busqueda.",
     *                      type="string"
     *                  )
     *              )
     *          )
     *     ),
     *     @OA\Response (
     *          response=200,
     *          description="Operacion exitosa",
     *          @OA\JsonContent (
     *              type="object",
     *              @OA\Property (
     *                  property="data",
     *                  type="array",
     *                  @OA\Items (
     *                      type="object",
     *                      @OA\Property (
     *                          property="current_page",
     *                          type="integer",
     *                          description="El numero de la pagina actual.",
     *                      ),
     *                      @OA\Property (
     *                          property="data",
     *                          type="array",
     *                          @OA\Items(ref="#/components/schemas/BillDto"),
     *                          description="Listado de elementos de la pagina actual."
     *                      ),
     *                      @OA\Property (
     *                          property="first_page_url",
     *                          type="string",
     *                          example="http://acerosw.cu/api/v1/common/bills/filter/all?page=1",
     *                          description="Url para acceder a la primera pagina."
     *                      ),
     *                      @OA\Property (
     *                          property="from",
     *                          type="integer",
     *                          description="Index del elemento inicial de la pagina actual."
     *                      ),
     *                      @OA\Property (
     *                          property="last_page",
     *                          type="integer",
     *                          description="Numero total de las paginas."
     *                      ),
     *                      @OA\Property (
     *                          property="last_page_url",
     *                          type="string",
     *                          example="http://acerosw.cu/api/v1/common/bills/filter/all?page=2",
     *                          description="URL para acceder a la ultima pagina."
     *                      ),
     *                      @OA\Property (
     *                          property="next_page_url",
     *                          type="string",
     *                          example="http://acerosw.cu/api/v1/common/bills/filter/all?page=2",
     *                          description="URL de la proxima pagina."
     *                      ),
     *                      @OA\Property (
     *                          property="path",
     *                          type="string",
     *                          example="http://acerosw.cu/api/v1/common/bills/filter/all",
     *                          description="URL de la pagina actual."
     *                      ),
     *                      @OA\Property (
     *                          property="per_page",
     *                          type="integer",
     *                          description="Cantidad de elementos que se estan listando por pagina."
     *                      ),
     *                      @OA\Property (
     *                          property="prev_page_url",
     *                          type="string",
     *                          example="http://acerosw.cu/api/v1/common/bills/filter/all?page=1",
     *                          description="URL de la pagina anterior."
     *                      ),
     *                      @OA\Property (
     *                          property="to",
     *                          type="integer",
     *                          description="Index del elemento final de la pagina actual."
     *                      ),
     *                      @OA\Property (
     *                          property="total",
     *                          type="integer",
     *                          description="Total de elementos."
     *                      )
     *                  )
     *              ),
     *              @OA\Property (
     *                  property="message",
     *                  type="string"
     *              ),
     *              @OA\Property (
     *                  property="success",
     *                  type="boolean"
     *              )
     *          )
     *     ),
     *     @OA\Response (
     *          response=401,
     *          description="Unauthorized action.",
     *     ),
     *     @OA\Response (
     *          response=403,
     *          description="Forbidden action.",
     *          @OA\JsonContent (ref ="#/components/schemas/Error")
     *     ),
     *     @OA\Response (
     *          response=500,
     *          description="Internal server Error",
     *          @OA\JsonContent (ref ="#/components/schemas/Error")
     *     ),
     *     security={
     *          {"Bearer": {}}
     *     }
     * )
     */
    public function filter(Request $request)
    {
        $paginate = $request->paginate ? $request->paginate : 10;
        $orderBy = $request->orderBy ? $request->orderBy : 'created_at';
        $direction = $request->direction ? $request->direction : 'ASC';
        $filter = $request->filter ? json_decode($request->filter) : [];
        try {
            $bills = $this->billRepository->filter($filter, $orderBy, $direction, $paginate);

            $results = [];
            foreach ($bills->items() as $value)
                $results[] = new BillDto($value);

            $bills = $bills->toArray();
            $bills['data'] = $results;
            if (isset($bills['links'])) {
                unset($bills['links']);
            }

            return $this->sendResponse($bills, __('common::msgs.la_models_retrieved_successfully', [
                'model' => trans_choice('common::msgs.label_bill', 2)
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
     * @param BillRequest $request
     * @return JsonResponse
     *
     * @OA\Post (
     *     path="/v1/common/bills",
     *     summary="Add a new bill.",
     *     tags={"Bills"},
     *     description="Add a new bill.",
     *     operationId="storeBill",
     *     @OA\RequestBody (
     *          description="Bill object that needs to be added to the store.",
     *          required=true,
     *          @OA\JsonContent (ref="#/components/schemas/CreateBill")
     *     ),
     *     @OA\Response (
     *          response=201,
     *          description="Successful operation",
     *          @OA\JsonContent (
     *              type="object",
     *              @OA\Property (
     *                  property="data",
     *                  ref ="#/components/schemas/BillDto"
     *              ),
     *              @OA\Property (
     *                  property="message",
     *                  type="string"
     *              ),
     *              @OA\Property (
     *                  property="success",
     *                  type="boolean"
     *              )
     *          )
     *     ),
     *     @OA\Response (
     *          response=401,
     *          description="Unauthorized action."
     *     ),
     *     @OA\Response (
     *          response=403,
     *          description="Forbidden action.",
     *          @OA\JsonContent (ref ="#/components/schemas/Error")
     *     ),
     *     @OA\Response (
     *          response=422,
     *          description="Validation errors",
     *          @OA\JsonContent (ref ="#/components/schemas/Error")
     *     ),
     *     @OA\Response (
     *          response=500,
     *          description="Internal server Error",
     *          @OA\JsonContent (ref ="#/components/schemas/Error")
     *     ),
     *     security={
     *          {"Bearer": {}}
     *     }
     * )
     */
    public function store(BillRequest $request)
    {
        try {
            $input = $request->all();

            $bill = $this->billRepository->createEntity($input);

            return $this->sendResponse(new BillDto($bill), __('common::msgs.la_model_saved_successfully', [
                'model' => trans_choice('common::msgs.label_bill', 1)
            ]), 201);
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }

    /**
     * @param int $id
     * @return JsonResponse
     *
     * @OA\Get (
     *     path="/v1/common/bills/{id}",
     *     summary="Get a bill.",
     *     tags={"Bills"},
     *     description="Get a bill.",
     *     operationId="showBill",
     *     @OA\Parameter (
     *          name="id",
     *          description="Id of bill",
     *          in="path",
     *          required=true,
     *          @OA\Schema (type="integer")
     *     ),
     *     @OA\Response (
     *          response=200,
     *          description="Successful operation",
     *          @OA\JsonContent (
     *              type="object",
     *              @OA\Property (
     *                  property="data",
     *                  ref="#/components/schemas/BillDto"
     *              ),
     *              @OA\Property (
     *                  property="message",
     *                  type="string"
     *              ),
     *              @OA\Property (
     *                  property="success",
     *                  type="boolean"
     *              )
     *          )
     *     ),
     *     @OA\Response (
     *          response=401,
     *          description="Unauthorized action."
     *     ),
     *     @OA\Response (
     *          response=403,
     *          description="Forbidden action.",
     *          @OA\JsonContent (ref ="#/components/schemas/Error")
     *     ),
     *     @OA\Response (
     *          response=404,
     *          description="Page, Route or Model not found",
     *          @OA\JsonContent (ref ="#/components/schemas/Error")
     *     ),
     *     @OA\Response (
     *          response=500,
     *          description="Internal Server Error",
     *          @OA\JsonContent (ref ="#/components/schemas/Error")
     *     ),
     *     security={
     *          {"Bearer": {}}
     *     }
     * )
     */
    public function show($id)
    {
        try {
            $bill = $this->billRepository->find($id);

            if (empty($bill)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.la_model_not_found', [
                        'model' => trans_choice('common::msgs.label_bill', 1)
                    ])
                ]]);
            }

            return $this->sendResponse(new BillDto($bill), __('common::msgs.la_model_retrieved_successfully', [
                'model' => trans_choice('common::msgs.label_bill', 1)
            ]));
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }

    /**
     * @param int $id
     * @param BillRequest $request
     * @return JsonResponse
     *
     * @OA\Put (
     *     path="/v1/common/bills/{id}",
     *     summary="Update a bill.",
     *     tags={"Bills"},
     *     description="Update a bill.",
     *     operationId="updateBill",
     *     @OA\Parameter (
     *          name="id",
     *          description="Id of bill",
     *          in="path",
     *          required=true,
     *          @OA\Schema (type="integer")
     *     ),
     *     @OA\RequestBody (
     *          description="Bill object that needs to be updated to the store.",
     *          required=true,
     *          @OA\JsonContent (ref="#/components/schemas/UpdateBill")
     *     ),
     *     @OA\Response (
     *          response=200,
     *          description="Successful operation",
     *          @OA\JsonContent (
     *              type="object",
     *              @OA\Property (
     *                  property="data",
     *                  ref ="#/components/schemas/BillDto"
     *              ),
     *              @OA\Property (
     *                  property="message",
     *                  type="string"
     *              ),
     *              @OA\Property (
     *                  property="success",
     *                  type="boolean"
     *              )
     *          )
     *     ),
     *     @OA\Response (
     *          response=401,
     *          description="Unauthorized action.",
     *     ),
     *     @OA\Response (
     *          response=403,
     *          description="Forbidden action.",
     *          @OA\JsonContent (ref ="#/components/schemas/Error")
     *     ),
     *     @OA\Response (
     *          response=404,
     *          description="Page, Route or Model not found",
     *          @OA\JsonContent (ref ="#/components/schemas/Error")
     *     ),
     *     @OA\Response (
     *          response=422,
     *          description="Validation errors",
     *          @OA\JsonContent (ref ="#/components/schemas/Error")
     *     ),
     *     @OA\Response (
     *          response=500,
     *          description="Internal server Error",
     *          @OA\JsonContent (ref ="#/components/schemas/Error")
     *     ),
     *     security={
     *          {"Bearer": {}}
     *     }
     * )
     */
    public function update($id, BillRequest $request)
    {
        try {
            $input = $request->all();

            $bill = $this->billRepository->find($id);

            if (empty($bill)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.la_model_not_found', [
                        'model' => trans_choice('common::msgs.label_bill', 1)
                    ])
                ]]);
            }

            $bill = $this->billRepository->updateEntity($input, $id);

            return $this->sendResponse(new BillDto($bill), __('common::msgs.la_model_updated_successfully', [
                'model' => trans_choice('common::msgs.label_bill', 1)
            ]));
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }

    /**
     * @param int $id
     * @return JsonResponse
     *
     * @OA\Delete (
     *     path="/v1/common/bills/{id}",
     *     summary="Delete a bill.",
     *     tags={"Bills"},
     *     description="Delete a bill.",
     *     operationId="destroyBill",
     *     @OA\Parameter (
     *          name="id",
     *          description="Id of bill",
     *          in="path",
     *          required=true,
     *          @OA\Schema (type="integer")
     *     ),
     *     @OA\Response (
     *          response=200,
     *          description="Successful operation",
     *          @OA\JsonContent (ref ="#/components/schemas/Success")
     *     ),
     *     @OA\Response (
     *          response=401,
     *          description="Unauthorized action.",
     *     ),
     *     @OA\Response (
     *          response=403,
     *          description="Forbidden action.",
     *          @OA\JsonContent (ref ="#/components/schemas/Error")
     *     ),
     *     @OA\Response (
     *          response=404,
     *          description="Page, Route or Model not found",
     *          @OA\JsonContent (ref ="#/components/schemas/Error")
     *     ),
     *     @OA\Response (
     *          response=500,
     *          description="Internal server Error",
     *          @OA\JsonContent (ref ="#/components/schemas/Error")
     *     ),
     *     security={
     *          {"Bearer": {}}
     *     }
     * )
     */
    public function destroy($id)
    {
        try {
            $bill = $this->billRepository->find($id);

            if (empty($bill)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.la_model_not_found', [
                        'model' => trans_choice('common::msgs.label_bill', 1)
                    ])
                ]]);
            }

            $bill->delete();

            return $this->sendSuccess(__('common::msgs.la_model_deleted_successfully', [
                'model' => trans_choice('common::msgs.label_bill', 1)
            ]));
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }
}
