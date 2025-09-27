<?php

namespace Modules\Remission\Http\Controllers\Api;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Modules\Remission\Dtos\RemissionDto;
use Modules\Remission\Http\Requests\Api\RemissionRequest;
use Modules\Remission\Models\Remission;
use Modules\Remission\Repositories\RemissionRepository;
use Modules\Common\Http\Controllers\Api\CommonController;
use Illuminate\Http\JsonResponse;
use Exception;

/**
 * Class RemissionController
 * @package Modules\Remission\Http\Controllers\Api
 */
class RemissionController extends CommonController
{
    /**
     * @var RemissionRepository
     */
    private $remissionRepository;

    public function __construct(RemissionRepository $remissionRepo)
    {
        $this->remissionRepository = $remissionRepo;
    }

    /**
     * @param Request $request
     * @return JsonResponse
     *
     * @OA\Get (
     *     path="/v1/remission/remissions/filter/all",
     *     summary="Gets a filtered and paged list of remissions.",
     *     tags={"Remissions"},
     *     description="Gets a filtered and paged list of remissions.",
     *     operationId="filterRemission",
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
     *          description="Field by which we are going to order. Possible values (number, created_at)",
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
                            <br><b>campo</b>(string): uno de los siguientes valores (<b>number</b>).
                            <br><b>operador</b>(string): Los posibles operadores son: ''='', ''!='', ''like'',  ''>'', ''<''.
                            <br><b>valor</b>: El valor que se usara en la busqueda.
                            <br><br><b>ej</b>: [[''number'',''like'',''01'']]
                            <br><br><b>Nota: Cuando se envia el operador like en el filter el valor no debe contener los signos de ''%''.</b>",
     *          in="query",
     *          required=false,
     *          @OA\Schema (
     *              type="array",
     *              @OA\Items (
     *                  @OA\Property (
     *                      property="campo",
     *                      description="Campo para agregar al criterio de busqueda. Uno de los siguientes valores (<b>number</b>).",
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
     *                          @OA\Items(ref="#/components/schemas/RemissionDto"),
     *                          description="Listado de elementos de la pagina actual."
     *                      ),
     *                      @OA\Property (
     *                          property="first_page_url",
     *                          type="string",
     *                          example="http://acerosw.cu/api/v1/remission/remissions/filter/all?page=1",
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
     *                          example="http://acerosw.cu/api/v1/remission/remissions/filter/all?page=2",
     *                          description="URL para acceder a la ultima pagina."
     *                      ),
     *                      @OA\Property (
     *                          property="next_page_url",
     *                          type="string",
     *                          example="http://acerosw.cu/api/v1/remission/remissions/filter/all?page=2",
     *                          description="URL de la proxima pagina."
     *                      ),
     *                      @OA\Property (
     *                          property="path",
     *                          type="string",
     *                          example="http://acerosw.cu/api/v1/remission/remissions/filter/all",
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
     *                          example="http://acerosw.cu/api/v1/remission/remissions/filter/all?page=1",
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
            $remissions = $this->remissionRepository->filter($filter, $orderBy, $direction, $paginate);

            $results = [];
            foreach ($remissions->items() as $value)
                $results[] = new RemissionDto($value);

            $remissions = $remissions->toArray();
            $remissions['data'] = $results;
            if (isset($remissions['links'])) {
                unset($remissions['links']);
            }

            return $this->sendResponse($remissions, __('common::msgs.la_models_retrieved_successfully', [
                'model' => trans_choice('remission::msgs.label_remission', 2)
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
     * @param RemissionRequest $request
     * @return JsonResponse
     *
     * @OA\Post (
     *     path="/v1/remission/remissions",
     *     summary="Add a new remission.",
     *     tags={"Remissions"},
     *     description="Add a new remission.",
     *     operationId="storeRemission",
     *     @OA\RequestBody (
     *          description="Remission object that needs to be added to the store.",
     *          required=true,
     *          @OA\JsonContent (ref="#/components/schemas/CreateRemission")
     *     ),
     *     @OA\Response (
     *          response=201,
     *          description="Successful operation",
     *          @OA\JsonContent (
     *              type="object",
     *              @OA\Property (
     *                  property="data",
     *                  ref ="#/components/schemas/RemissionDto"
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
    public function store(RemissionRequest $request)
    {
        try {
            $input = $request->all();

            $remission = $this->remissionRepository->createEntity($input);

            return $this->sendResponse(new RemissionDto($remission), __('common::msgs.la_model_saved_successfully', [
                'model' => trans_choice('remission::msgs.label_remission', 1)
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
     *     path="/v1/remission/remissions/{id}",
     *     summary="Get a remission.",
     *     tags={"Remissions"},
     *     description="Get a remission.",
     *     operationId="showRemission",
     *     @OA\Parameter (
     *          name="id",
     *          description="Id of remission",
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
     *                  ref="#/components/schemas/RemissionDto"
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
            $remission = $this->remissionRepository->find($id);

            if (empty($remission)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.la_model_not_found', [
                        'model' => trans_choice('remission::msgs.label_remission', 1)
                    ])
                ]]);
            }

            return $this->sendResponse(new RemissionDto($remission), __('common::msgs.la_model_retrieved_successfully', [
                'model' => trans_choice('remission::msgs.label_remission', 1)
            ]));
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }

    /**
     * @param int $id
     * @param RemissionRequest $request
     * @return JsonResponse
     *
     * @OA\Put (
     *     path="/v1/remission/remissions/{id}",
     *     summary="Update a remission.",
     *     tags={"Remissions"},
     *     description="Update a remission.",
     *     operationId="updateRemission",
     *     @OA\Parameter (
     *          name="id",
     *          description="Id of remission",
     *          in="path",
     *          required=true,
     *          @OA\Schema (type="integer")
     *     ),
     *     @OA\RequestBody (
     *          description="Remission object that needs to be updated to the store.",
     *          required=true,
     *          @OA\JsonContent (ref="#/components/schemas/UpdateRemission")
     *     ),
     *     @OA\Response (
     *          response=200,
     *          description="Successful operation",
     *          @OA\JsonContent (
     *              type="object",
     *              @OA\Property (
     *                  property="data",
     *                  ref ="#/components/schemas/RemissionDto"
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
    public function update($id, RemissionRequest $request)
    {
        try {
            $input = $request->all();

            $remission = $this->remissionRepository->find($id);

            if (empty($remission)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.la_model_not_found', [
                        'model' => trans_choice('remission::msgs.label_remission', 1)
                    ])
                ]]);
            }

            $remission = $this->remissionRepository->updateEntity($input, $id);

            return $this->sendResponse(new RemissionDto($remission), __('common::msgs.la_model_updated_successfully', [
                'model' => trans_choice('remission::msgs.label_remission', 1)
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
     *     path="/v1/remission/remissions/{id}",
     *     summary="Delete a remission.",
     *     tags={"Remissions"},
     *     description="Delete a remission.",
     *     operationId="destroyRemission",
     *     @OA\Parameter (
     *          name="id",
     *          description="Id of remission",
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
            $remission = $this->remissionRepository->find($id);

            if (empty($remission)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.la_model_not_found', [
                        'model' => trans_choice('remission::msgs.label_remission', 1)
                    ])
                ]]);
            }

            $remission->delete();

            return $this->sendSuccess(__('common::msgs.la_model_deleted_successfully', [
                'model' => trans_choice('remission::msgs.label_remission', 1)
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
     * @OA\Post (
     *     path="/v1/remission/remissions/{id}/print",
     *     summary="Print a remission.",
     *     tags={"Remissions"},
     *     description="Print a remission.",
     *     operationId="printRemission",
     *     @OA\Parameter (
     *          name="id",
     *          description="Id of remission",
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
    public function print($id)
    {
        try {
            $remission = $this->remissionRepository->find($id);

            if (empty($remission)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.la_model_not_found', [
                        'model' => trans_choice('remission::msgs.label_remission', 1)
                    ])
                ]]);
            }

            $urlFile = $this->remissionRepository->exportPdf($id);

            return $this->sendResponse($urlFile, __('common::msgs.la_model_pdf_successfully', [
                'model' => trans_choice('remission::msgs.label_remission', 1)
            ]));
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }
}
