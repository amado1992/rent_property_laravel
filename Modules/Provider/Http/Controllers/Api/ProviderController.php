<?php

namespace Modules\Provider\Http\Controllers\Api;

use Modules\Provider\Dtos\ProviderDto;
use Modules\Provider\Http\Requests\Api\ProviderRequest;
use Modules\Provider\Repositories\ProviderRepository;
use Illuminate\Http\Request;
use Modules\Common\Http\Controllers\Api\CommonController;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\QueryException;
use Exception;

/**
 * Class ProviderController
 * @package Modules\Provider\Http\Controllers\Api
 */
class ProviderController extends CommonController
{
    /**
     * @var ProviderRepository
     */
    private $providerRepository;

    public function __construct(ProviderRepository $providerRepo)
    {
        $this->providerRepository = $providerRepo;
    }

    /**
     * @param Request $request
     * @return JsonResponse
     *
     * @OA\Get (
     *     path="/v1/provider/providers",
     *     summary="Get the list of providers.",
     *     tags={"Providers"},
     *     description="Get the list of providers.",
     *     operationId="indexProvider",
     *     @OA\Response (
     *          response=200,
     *          description="Successful operation",
     *          @OA\JsonContent (
     *              type="object",
     *              @OA\Property (
     *                  property="data",
     *                  type="array",
     *                  @OA\Items (ref ="#/components/schemas/ProviderDto")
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
            $providers = $this->providerRepository->all();

            $results = [];
            foreach ($providers as $value)
                $results[] = new ProviderDto($value);

            return $this->sendResponse($results, __('common::msgs.el_models_retrieved_successfully', [
                'model' => trans_choice('provider::msgs.label_provider', 2)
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
     *     path="/v1/provider/providers/filter/all",
     *     summary="Gets a filtered and paged list of providers.",
     *     tags={"Operators"},
     *     description="Gets a filtered and paged list of providers.",
     *     operationId="filterOperator",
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
     *          description="Field by which we are going to order. Possible values (reason_social, rfc, email, cellphone, created_at)",
     *          in="query",
     *          required=false,
     *          @OA\Schema (type="string"),
     *          example="name"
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
                            <br><b>campo</b>(string): uno de los siguientes valores (<b>reason_social, rfc, email, cellphone</b>).
                            <br><b>operador</b>(string): Los posibles operadores son: ''='', ''!='', ''like'',  ''>'', ''<''.
                            <br><b>valor</b>: El valor que se usara en la busqueda.
                            <br><br><b>ej</b>: [[''reason_social'',''like'',''Customer''],[''rfc'',''like'',''RFC860412012''],[''email'',''like'',''email@example.com''],[''cellphone'',''like'',''0000000000'']]
                            <br><br><b>Nota: Cuando se envia el operador like en el filter el valor no debe contener los signos de ''%''.</b>",
     *          in="query",
     *          required=false,
     *          @OA\Schema (
     *              type="array",
     *              @OA\Items (
     *                  @OA\Property (
     *                      property="campo",
     *                      description="Campo para agregar al criterio de busqueda. Uno de los siguientes valores (<b>reason_social, rfc, email, cellphone</b>).",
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
     *                          @OA\Items(ref="#/components/schemas/ProviderDto"),
     *                          description="Listado de elementos de la pagina actual."
     *                      ),
     *                      @OA\Property (
     *                          property="first_page_url",
     *                          type="string",
     *                          example="http://autocartaporte.cu/api/v1/provider/providers/filter/all?page=1",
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
     *                          example="http://autocartaporte.cu/api/v1/provider/providers/filter/all?page=2",
     *                          description="URL para acceder a la ultima pagina."
     *                      ),
     *                      @OA\Property (
     *                          property="next_page_url",
     *                          type="string",
     *                          example="http://autocartaporte.cu/api/v1/provider/providers/filter/all?page=2",
     *                          description="URL de la proxima pagina."
     *                      ),
     *                      @OA\Property (
     *                          property="path",
     *                          type="string",
     *                          example="http://autocartaporte.cu/api/v1/provider/providers/filter/all",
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
     *                          example="http://autocartaporte.cu/api/v1/provider/providers/filter/all?page=1",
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
            $providers = $this->providerRepository->filter($filter, $orderBy, $direction, $paginate);

            $results = [];
            foreach ($providers->items() as $value)
                $results[] = new ProviderDto($value);

            $providers = $providers->toArray();
            $providers['data'] = $results;
            if (isset($providers['links'])) {
                unset($providers['links']);
            }

            return $this->sendResponse($providers, __('common::msgs.el_models_retrieved_successfully', [
                'model' => trans_choice('provider::msgs.label_provider', 2)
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
     * @param ProviderRequest $request
     * @return JsonResponse
     *
     * @OA\Post (
     *     path="/v1/provider/providers",
     *     summary="Add a new provider.",
     *     tags={"Providers"},
     *     description="Add a new provider.",
     *     operationId="storeProvider",
     *     @OA\RequestBody (
     *          description="Provider object that needs to be added to the store.",
     *          required=true,
     *          @OA\JsonContent (ref="#/components/schemas/CreateProvider")
     *     ),
     *     @OA\Response (
     *          response=201,
     *          description="Successful operation",
     *          @OA\JsonContent (
     *              type="object",
     *              @OA\Property (
     *                  property="data",
     *                  ref ="#/components/schemas/ProviderDto"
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
    public function store(ProviderRequest $request)
    {
        try {
            $input = $request->all();

            $provider = $this->providerRepository->createEntity($input);

            return $this->sendResponse(new ProviderDto($provider), __('common::msgs.el_model_saved_successfully', [
                'model' => trans_choice('provider::msgs.label_provider', 1)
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
     *     path="/v1/provider/providers/{id}",
     *     summary="Get a provider.",
     *     tags={"Providers"},
     *     description="Get a provider.",
     *     operationId="showProvider",
     *     @OA\Parameter (
     *          name="id",
     *          description="Id of provider",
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
     *                  ref="#/components/schemas/ProviderDto"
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
            $provider = $this->providerRepository->find($id);

            if (empty($provider)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.el_model_not_found', [
                        'model' => trans_choice('provider::msgs.label_provider', 1)
                    ])
                ]]);
            }

            return $this->sendResponse(new ProviderDto($provider), __('common::msgs.el_model_retrieved_successfully', [
                'model' => trans_choice('provider::msgs.label_provider', 1)
            ]));
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }

    /**
     * @param int $id
     * @param ProviderRequest $request
     * @return JsonResponse
     *
     * @OA\Put (
     *     path="/v1/provider/providers/{id}",
     *     summary="Update a provider.",
     *     tags={"Providers"},
     *     description="Update a provider.",
     *     operationId="updateProvider",
     *     @OA\Parameter (
     *          name="id",
     *          description="Id of provider",
     *          in="path",
     *          required=true,
     *          @OA\Schema (type="integer")
     *     ),
     *     @OA\RequestBody (
     *          description="Provider object that needs to be updated to the store.",
     *          required=true,
     *          @OA\JsonContent (ref="#/components/schemas/UpdateProvider")
     *     ),
     *     @OA\Response (
     *          response=200,
     *          description="Successful operation",
     *          @OA\JsonContent (
     *              type="object",
     *              @OA\Property (
     *                  property="data",
     *                  ref ="#/components/schemas/ProviderDto"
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
    public function update($id, ProviderRequest $request)
    {
        try {
            $input = $request->all();

            $provider = $this->providerRepository->find($id);

            if (empty($provider)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.el_model_not_found', [
                        'model' => trans_choice('provider::msgs.label_provider', 1)
                    ])
                ]]);
            }

            $provider = $this->providerRepository->updateEntity($input, $id);

            return $this->sendResponse(new ProviderDto($provider), __('common::msgs.el_model_updated_successfully', [
                'model' => trans_choice('provider::msgs.label_provider', 1)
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
     *     path="/v1/provider/providers/{id}",
     *     summary="Delete a provider.",
     *     tags={"Providers"},
     *     description="Delete a provider.",
     *     operationId="destroyProvider",
     *     @OA\Parameter (
     *          name="id",
     *          description="Id of provider",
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
            $provider = $this->providerRepository->find($id);

            if (empty($provider)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.el_model_not_found', [
                        'model' => trans_choice('provider::msgs.label_provider', 1)
                    ])
                ]]);
            }

            if ($provider->trucks->count() > 0 || $provider->invoices->count() > 0) {
                return $this->sendError('Model Not Deleted', ['errors' => [
                    'model_not_deleted' => __('common::msgs.el_models_not_deleted', [
                        'model' => trans_choice('provider::msgs.label_provider', 1)
                    ])
                ]], 422);
            }

            $provider->delete();

            return $this->sendSuccess(__('common::msgs.el_model_deleted_successfully', [
                'model' => trans_choice('provider::msgs.label_provider', 1)
            ]));
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }

    public function indexBySearch(Request $request): JsonResponse
    {
        try {
            $rows = $this->providerRepository->indexSearch($request->search);

            $results = [];
            foreach ($rows as $value)
                $results[] = new ProviderDto($value);

            return $this->sendResponse($results, __('common::msgs.el_models_retrieved_successfully', [
                'model' => trans_choice('provider::msgs.label_provider', 2)
            ]));
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }
}
