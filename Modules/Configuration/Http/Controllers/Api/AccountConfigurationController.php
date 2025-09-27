<?php

namespace Modules\Configuration\Http\Controllers\Api;

use Illuminate\Database\QueryException;
use Modules\Configuration\Dtos\AccountConfigurationDto;
use Modules\Configuration\Http\Requests\Api\AccountConfigurationRequest;
use Modules\Configuration\Repositories\AccountConfigurationRepository;
use Modules\Common\Http\Controllers\Api\CommonController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Exception;

/**
 * Class AccountConfigurationController
 * @package Modules\Configuration\Http\Controllers\Api
 */

class AccountConfigurationController extends CommonController
{
    /**
     * @var AccountConfigurationRepository
     */
    private $accountConfigurationRepository;

    public function __construct(AccountConfigurationRepository $accountConfigurationRepo)
    {
        $this->accountConfigurationRepository = $accountConfigurationRepo;
    }

    /**
     * @param Request $request
     * @return JsonResponse
     *
     * @OA\Get (
     *     path="/v1/configuration/accountConfigurations",
     *     summary="Get the list of account configurations (Bank Account).",
     *     tags={"Account Configurations"},
     *     description="Get the list of account configurations (Bank Account).",
     *     operationId="indexAccountConfiguration",
     *     @OA\Response (
     *          response=200,
     *          description="Successful operation",
     *          @OA\JsonContent (
     *              type="object",
     *              @OA\Property (
     *                  property="data",
     *                  type="array",
     *                  @OA\Items (ref ="#/components/schemas/AccountConfigurationDto")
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
            $accountConfigurations = $this->accountConfigurationRepository->all()
                ->where('active', true);

            $results = [];
            foreach ($accountConfigurations as $value)
                $results[] = new AccountConfigurationDto($value);

            return $this->sendResponse($results, __('common::msgs.la_models_retrieved_successfully', [
                'model' => trans_choice('configuration::msgs.label_account_configuration', 2)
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
     *     path="/v1/configuration/accountConfigurations/filter/all",
     *     summary="Gets a filtered and paged list of account configurations (Bank Account).",
     *     tags={"Account Configurations"},
     *     description="Gets a filtered and paged list of account configurations (Bank Account).",
     *     operationId="filterAccountConfiguration",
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
     *                          @OA\Items(ref="#/components/schemas/AccountConfigurationDto"),
     *                          description="Listado de elementos de la pagina actual."
     *                      ),
     *                      @OA\Property (
     *                          property="first_page_url",
     *                          type="string",
     *                          example="http://autocartaporte.cu/api/v1/configuration/accountConfigurations/filter/all?page=1",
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
     *                          example="http://autocartaporte.cu/api/v1/configuration/accountConfigurations/filter/all?page=2",
     *                          description="URL para acceder a la ultima pagina."
     *                      ),
     *                      @OA\Property (
     *                          property="next_page_url",
     *                          type="string",
     *                          example="http://autocartaporte.cu/api/v1/configuration/accountConfigurations/filter/all?page=2",
     *                          description="URL de la proxima pagina."
     *                      ),
     *                      @OA\Property (
     *                          property="path",
     *                          type="string",
     *                          example="http://autocartaporte.cu/api/v1/configuration/accountConfigurations/filter/all",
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
     *                          example="http://autocartaporte.cu/api/v1/configuration/accountConfigurations/filter/all?page=1",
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
            $accountConfigurations = $this->accountConfigurationRepository->filter($filter, $orderBy, $direction, $paginate);

            $results = [];
            foreach ($accountConfigurations->items() as $value)
                $results[] = new AccountConfigurationDto($value);

            $accountConfigurations = $accountConfigurations->toArray();
            $accountConfigurations['data'] = $results;
            if (isset($accountConfigurations['links'])) {
                unset($accountConfigurations['links']);
            }

            return $this->sendResponse($accountConfigurations, __('common::msgs.la_models_retrieved_successfully', [
                'model' => trans_choice('configuration::msgs.label_account_configuration', 2)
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
     * @param AccountConfigurationRequest $request
     * @return JsonResponse
     *
     * @OA\Post (
     *     path="/v1/configuration/accountConfigurations",
     *     summary="Add a new account configuration (Bank Account).",
     *     tags={"Account Configurations"},
     *     description="Add a new account configuration (Bank Account).",
     *     operationId="storeAccountConfiguration",
     *     @OA\RequestBody (
     *          description="AccountConfiguration object that needs to be added to the store.",
     *          required=true,
     *          @OA\JsonContent (ref="#/components/schemas/CreateAccountConfiguration")
     *     ),
     *     @OA\Response (
     *          response=201,
     *          description="Successful operation",
     *          @OA\JsonContent (
     *              type="object",
     *              @OA\Property (
     *                  property="data",
     *                  ref ="#/components/schemas/AccountConfigurationDto"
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
    public function store(AccountConfigurationRequest $request)
    {
        try {
            $input = $request->all();

            $accountConfiguration = $this->accountConfigurationRepository->createEntity($input);

            return $this->sendResponse(new AccountConfigurationDto($accountConfiguration), __('common::msgs.la_model_saved_successfully', [
                'model' => trans_choice('configuration::msgs.label_account_configuration', 1)
            ]), 201);
        } catch (Exception $exception) {
            /*return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);*/
        }
    }

    /**
     * @param int $id
     * @return JsonResponse
     *
     * @OA\Get (
     *     path="/v1/configuration/accountConfigurations/{id}",
     *     summary="Get a account configuration (Bank Account).",
     *     tags={"Account Configurations"},
     *     description="Get a account configuration (Bank Account).",
     *     operationId="showAccountConfiguration",
     *     @OA\Parameter (
     *          name="id",
     *          description="Id of account configuration (Bank Account)",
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
     *                  ref="#/components/schemas/AccountConfigurationDto"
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
            $accountConfiguration = $this->accountConfigurationRepository->find($id);

            if (empty($accountConfiguration)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.la_model_not_found', [
                        'model' => trans_choice('configuration::msgs.label_account_configuration', 1)
                    ])
                ]]);
            }

            return $this->sendResponse(new AccountConfigurationDto($accountConfiguration), __('common::msgs.la_model_retrieved_successfully', [
                'model' => trans_choice('configuration::msgs.label_account_configuration', 1)
            ]));
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }

    /**
     * @param int $id
     * @param AccountConfigurationRequest $request
     * @return JsonResponse
     *
     * @OA\Put (
     *     path="/v1/configuration/accountConfigurations/{id}",
     *     summary="Update a account configuration (Bank Account).",
     *     tags={"Account Configurations"},
     *     description="Update a account configuration (Bank Account).",
     *     operationId="updateAccountConfiguration",
     *     @OA\Parameter (
     *          name="id",
     *          description="Id of account configuration (Bank Account)",
     *          in="path",
     *          required=true,
     *          @OA\Schema (type="integer")
     *     ),
     *     @OA\RequestBody (
     *          description="AccountConfiguration object that needs to be updated to the store.",
     *          required=true,
     *          @OA\JsonContent (ref="#/components/schemas/UpdateAccountConfiguration")
     *     ),
     *     @OA\Response (
     *          response=200,
     *          description="Successful operation",
     *          @OA\JsonContent (
     *              type="object",
     *              @OA\Property (
     *                  property="data",
     *                  ref ="#/components/schemas/AccountConfigurationDto"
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
    public function update($id, AccountConfigurationRequest $request)
    {
        try {
            $input = $request->all();

            $accountConfiguration = $this->accountConfigurationRepository->find($id);

            if (empty($accountConfiguration)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.la_model_not_found', [
                        'model' => trans_choice('configuration::msgs.label_account_configuration', 1)
                    ])
                ]]);
            }

            $accountConfiguration = $this->accountConfigurationRepository->updateEntity($input, $id);

            return $this->sendResponse(new AccountConfigurationDto($accountConfiguration), __('common::msgs.la_model_updated_successfully', [
                'model' => trans_choice('configuration::msgs.label_account_configuration', 1)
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
     *     path="/v1/configuration/accountConfigurations/{id}",
     *     summary="Delete a account configuration (Bank Account).",
     *     tags={"Account Configurations"},
     *     description="Delete a account configuration (Bank Account).",
     *     operationId="destroyAccountConfiguration",
     *     @OA\Parameter (
     *          name="id",
     *          description="Id of account configuration (Bank Account)",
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
            $accountConfiguration = $this->accountConfigurationRepository->find($id);

            if (empty($accountConfiguration)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.la_model_not_found', [
                        'model' => trans_choice('configuration::msgs.label_account_configuration', 1)
                    ])
                ]]);
            }

            //Validar que no este asociado a ninguna transaccion en banco.
            $accountConfiguration->delete();

            return $this->sendSuccess(__('common::msgs.la_model_deleted_successfully', [
                'model' => trans_choice('configuration::msgs.label_account_configuration', 1)
            ]));
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }

    /**
     * @param $id
     * @return JsonResponse
     *
     * @OA\Patch  (
     *     path="/v1/configuration/accountConfigurations/{id}/changeStatus",
     *     summary="Change status a account configuration (Bank Account).",
     *     tags={"Account Configurations"},
     *     description="Change status a account configuration (Bank Account).",
     *     operationId="changeStatusAccountConfiguration",
     *     @OA\Parameter (
     *          name="id",
     *          description="Id of account configuration (Bank Account)",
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
     *                  ref ="#/components/schemas/AccountConfigurationDto"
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
    public function changeStatus($id)
    {
        try {
            $accountConfiguration = $this->accountConfigurationRepository->find($id);

            if (empty($accountConfiguration)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.la_model_not_found', [
                        'model' => trans_choice('configuration::msgs.label_account_configuration', 1)
                    ])
                ]]);
            }

            $accountConfiguration = $this->accountConfigurationRepository->changeStatus($id);

            return $this->sendResponse(new AccountConfigurationDto($accountConfiguration), __('common::msgs.la_model_updated_successfully', [
                'model' => trans_choice('configuration::msgs.label_account_configuration', 1)
            ]));
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }
}
