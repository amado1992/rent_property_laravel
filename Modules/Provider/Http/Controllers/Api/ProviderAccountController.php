<?php

namespace Modules\Provider\Http\Controllers\Api;

use Illuminate\Database\QueryException;
use Modules\Provider\Dtos\ProviderAccountDto;
use Modules\Provider\Http\Requests\Api\ProviderAccountRequest;
use Modules\Provider\Repositories\ProviderAccountRepository;
use Modules\Common\Http\Controllers\Api\CommonController;
use Modules\Provider\Repositories\ProviderRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Exception;

/**
 * Class ProviderAccountController
 * @package Modules\Provider\Http\Controllers\Api
 */
class ProviderAccountController extends CommonController
{
    /**
     * @var ProviderAccountRepository
     */
    private $providerAccountRepository;
    /**
     * @var ProviderRepository
     */
    private $providerRepository;

    public function __construct(ProviderAccountRepository $providerAccountRepo,
                                ProviderRepository $providerRepo)
    {
        $this->providerAccountRepository = $providerAccountRepo;
        $this->providerRepository = $providerRepo;
    }

    /**
     * @param $id
     * @param Request $request
     * @return JsonResponse
     *
     * @OA\Get (
     *     path="/v1/provider/providers/{id}/providerAccounts",
     *     summary="Get the list of provider accounts.",
     *     tags={"Provider Accounts"},
     *     description="Get the list of provider accounts.",
     *     operationId="indexProviderAccount",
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
     *                  type="array",
     *                  @OA\Items (ref ="#/components/schemas/ProviderAccountDto")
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
    public function index($id, Request $request)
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

            $providerAccounts = $this->providerAccountRepository->all()
                ->where('active', true)
                ->where('provider_id', $id);

            $results = [];
            foreach ($providerAccounts as $value)
                $results[] = new ProviderAccountDto($value);

            return $this->sendResponse($results, __('common::msgs.la_models_retrieved_successfully', [
                'model' => trans_choice('provider::msgs.label_provider_account', 2)
            ]));
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }

    /**
     * @param $id
     * @param Request $request
     * @return JsonResponse
     *
     * @OA\Get (
     *     path="/v1/provider/providers/{id}/providerAccounts/filter/all",
     *     summary="Gets a filtered and paged list of account (Bank Account) of provider.",
     *     tags={"Provider Accounts"},
     *     description="Gets a filtered and paged list of account (Bank Account) of provider.",
     *     operationId="filterProviderAccount",
     *     @OA\Parameter (
     *          name="id",
     *          description="Id of provider",
     *          in="path",
     *          required=true,
     *          @OA\Schema (type="integer")
     *     ),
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
     *          description="Field by which we are going to order. Possible values (bank_name, bank_rfc, number_account, created_at)",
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
                            <br><b>campo</b>(string): uno de los siguientes valores (<b>bank_name, bank_rfc, number_account</b>).
                            <br><b>operador</b>(string): Los posibles operadores son: ''='', ''!='', ''like'',  ''>'', ''<''.
                            <br><b>valor</b>: El valor que se usara en la busqueda.
                            <br><br><b>ej</b>: [[''bank_name'',''like'',''BBVA''],[''bank_rfc'',''like'',''RFC01010101''],[''number_account'',''like'',''1245125241'']]
                            <br><br><b>Nota: Cuando se envia el operador like en el filter el valor no debe contener los signos de ''%''.</b>",
     *          in="query",
     *          required=false,
     *          @OA\Schema (
     *              type="array",
     *              @OA\Items (
     *                  @OA\Property (
     *                      property="campo",
     *                      description="Campo para agregar al criterio de busqueda. Uno de los siguientes valores (<b>bank_name, bank_rfc, number_account</b>).",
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
     *                          @OA\Items(ref="#/components/schemas/ProviderAccountDto"),
     *                          description="Listado de elementos de la pagina actual."
     *                      ),
     *                      @OA\Property (
     *                          property="first_page_url",
     *                          type="string",
     *                          example="http://autocartaporte.cu/api/v1/provider/providers/{id}/providerAccounts/filter/all?page=1",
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
     *                          example="http://autocartaporte.cu/api/v1/provider/providers/{id}/providerAccounts/filter/all?page=2",
     *                          description="URL para acceder a la ultima pagina."
     *                      ),
     *                      @OA\Property (
     *                          property="next_page_url",
     *                          type="string",
     *                          example="http://autocartaporte.cu/api/v1/provider/providers/{id}/providerAccounts/filter/all?page=2",
     *                          description="URL de la proxima pagina."
     *                      ),
     *                      @OA\Property (
     *                          property="path",
     *                          type="string",
     *                          example="http://autocartaporte.cu/api/v1/provider/providers/{id}/providerAccounts/filter/all",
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
     *                          example="http://autocartaporte.cu/api/v1/provider/providers/{id}/providerAccounts/filter/all?page=1",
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
    public function filter($id, Request $request)
    {
        $paginate = $request->paginate ? $request->paginate : 10;
        $orderBy = $request->orderBy ? $request->orderBy : 'created_at';
        $direction = $request->direction ? $request->direction : 'ASC';
        $filter = $request->filter ? json_decode($request->filter) : [];
        try {
            $provider = $this->providerRepository->find($id);

            if (empty($provider)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.el_model_not_found', [
                        'model' => trans_choice('provider::msgs.label_provider', 1)
                    ])
                ]]);
            }

            $providerAccounts = $this->providerAccountRepository->filter($id, $filter, $orderBy, $direction, $paginate);

            $results = [];
            foreach ($providerAccounts->items() as $value)
                $results[] = new ProviderAccountDto($value);

            $providerAccounts = $providerAccounts->toArray();
            $providerAccounts['data'] = $results;
            if (isset($providerAccounts['links'])) {
                unset($providerAccounts['links']);
            }

            return $this->sendResponse($providerAccounts, __('common::msgs.la_models_retrieved_successfully', [
                'model' => trans_choice('provider::msgs.label_provider_account', 2)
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
     * @param $id
     * @param ProviderAccountRequest $request
     * @return JsonResponse
     *
     * @OA\Post (
     *     path="/v1/provider/providers/{id}/providerAccounts",
     *     summary="Add a new provider account.",
     *     tags={"Provider Accounts"},
     *     description="Add a new provider account.",
     *     operationId="storeProviderAccount",
     *     @OA\Parameter (
     *          name="id",
     *          description="Id of provider",
     *          in="path",
     *          required=true,
     *          @OA\Schema (type="integer")
     *     ),
     *     @OA\RequestBody (
     *          description="ProviderAccount object that needs to be added to the store.",
     *          required=true,
     *          @OA\JsonContent (ref="#/components/schemas/CreateProviderAccount")
     *     ),
     *     @OA\Response (
     *          response=201,
     *          description="Successful operation",
     *          @OA\JsonContent (
     *              type="object",
     *              @OA\Property (
     *                  property="data",
     *                  ref ="#/components/schemas/ProviderAccountDto"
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
    public function store($id, ProviderAccountRequest $request)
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

            $input = $request->all();
            $input['provider_id'] = $provider->id;

            $providerAccount = $this->providerAccountRepository->createEntity($input);

            return $this->sendResponse(new ProviderAccountDto($providerAccount), __('common::msgs.la_model_saved_successfully', [
                'model' => trans_choice('provider::msgs.label_provider_account', 1)
            ]), 201);
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }

    /**
     * @param int $id
     * @param int $account_id
     * @return JsonResponse
     *
     * @OA\Get (
     *     path="/v1/provider/providers/{id}/providerAccounts/{account_id}",
     *     summary="Get a provider account.",
     *     tags={"Provider Accounts"},
     *     description="Get a provider account.",
     *     operationId="showProviderAccount",
     *     @OA\Parameter (
     *          name="id",
     *          description="Id of provider",
     *          in="path",
     *          required=true,
     *          @OA\Schema (type="integer")
     *     ),
     *     @OA\Parameter (
     *          name="id",
     *          description="Id of provider account",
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
     *                  ref="#/components/schemas/ProviderAccountDto"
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
    public function show($id, $account_id)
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

            $providerAccount = $this->providerAccountRepository->find($account_id);

            if (empty($providerAccount)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.la_model_not_found', [
                        'model' => trans_choice('provider::msgs.label_provider_account', 1)
                    ])
                ]]);
            }

            return $this->sendResponse(new ProviderAccountDto($providerAccount), __('common::msgs.la_model_retrieved_successfully', [
                'model' => trans_choice('provider::msgs.label_provider_account', 1)
            ]));
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }

    /**
     * @param int $id
     * @param int $account_id
     * @param ProviderAccountRequest $request
     * @return JsonResponse
     *
     * @OA\Put (
     *     path="/v1/provider/providers/{id}/providerAccounts/{account_id}",
     *     summary="Update a provider account.",
     *     tags={"Provider Accounts"},
     *     description="Update a provider account.",
     *     operationId="updateProviderAccount",
     *     @OA\Parameter (
     *          name="id",
     *          description="Id of provider",
     *          in="path",
     *          required=true,
     *          @OA\Schema (type="integer")
     *     ),
     *     @OA\Parameter (
     *          name="id",
     *          description="Id of provider account",
     *          in="path",
     *          required=true,
     *          @OA\Schema (type="integer")
     *     ),
     *     @OA\RequestBody (
     *          description="ProviderAccount object that needs to be updated to the store.",
     *          required=true,
     *          @OA\JsonContent (ref="#/components/schemas/UpdateProviderAccount")
     *     ),
     *     @OA\Response (
     *          response=200,
     *          description="Successful operation",
     *          @OA\JsonContent (
     *              type="object",
     *              @OA\Property (
     *                  property="data",
     *                  ref ="#/components/schemas/ProviderAccountDto"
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
    public function update($id, $account_id, ProviderAccountRequest $request)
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

            $input = $request->all();

            $providerAccount = $this->providerAccountRepository->find($account_id);

            if (empty($providerAccount)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.la_model_not_found', [
                        'model' => trans_choice('provider::msgs.label_provider_account', 1)
                    ])
                ]]);
            }

            $providerAccount = $this->providerAccountRepository->updateEntity($input, $account_id);

            return $this->sendResponse(new ProviderAccountDto($providerAccount), __('common::msgs.la_model_updated_successfully', [
                'model' => trans_choice('provider::msgs.label_provider_account', 1)
            ]));
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }

    /**
     * @param int $id
     * @param int $account_id
     * @return JsonResponse
     *
     * @OA\Delete (
     *     path="/v1/provider/providers/{id}/providerAccounts/{account_id}",
     *     summary="Delete a provider account.",
     *     tags={"Provider Accounts"},
     *     description="Delete a provider account.",
     *     operationId="destroyProviderAccount",
     *     @OA\Parameter (
     *          name="id",
     *          description="Id of provider",
     *          in="path",
     *          required=true,
     *          @OA\Schema (type="integer")
     *     ),
     *     @OA\Parameter (
     *          name="id",
     *          description="Id of provider account",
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
    public function destroy($id, $account_id)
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

            $providerAccount = $this->providerAccountRepository->find($account_id);

            if (empty($providerAccount)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.la_model_not_found', [
                        'model' => trans_choice('provider::msgs.label_provider_account', 1)
                    ])
                ]]);
            }

            $providerAccount->delete();

            return $this->sendSuccess(__('common::msgs.la_model_deleted_successfully', [
                'model' => trans_choice('provider::msgs.label_provider_account', 1)
            ]));
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }

    /**
     * @param int $id
     * @param int $account_id
     * @return JsonResponse
     *
     * @OA\Patch  (
     *     path="/v1/provider/providers/{id}/providerAccounts/{account_id}/changeStatus",
     *     summary="Change status a provider account.",
     *     tags={"Provider Accounts"},
     *     description="Change status a provider account.",
     *     operationId="changeStatusProviderAccount",
     *     @OA\Parameter (
     *          name="id",
     *          description="Id of provider",
     *          in="path",
     *          required=true,
     *          @OA\Schema (type="integer")
     *     ),
     *     @OA\Parameter (
     *          name="account_id",
     *          description="Id of provider account",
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
     *                  ref ="#/components/schemas/ProviderAccountDto"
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
     *          response=500,
     *          description="Internal server Error",
     *          @OA\JsonContent (ref ="#/components/schemas/Error")
     *     ),
     *     security={
     *          {"Bearer": {}}
     *     }
     * )
     */
    public function changeStatus($id, $account_id)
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

            $providerAccount = $this->providerAccountRepository->find($account_id);

            if (empty($providerAccount)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.la_model_not_found', [
                        'model' => trans_choice('provider::msgs.label_provider_account', 1)
                    ])
                ]]);
            }

            $providerAccount = $this->providerAccountRepository->changeStatus($account_id);

            return $this->sendResponse(new ProviderAccountDto($providerAccount), __('common::msgs.la_model_updated_successfully', [
                'model' => trans_choice('provider::msgs.label_provider_account', 1)
            ]));
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }
}
