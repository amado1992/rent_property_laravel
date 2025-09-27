<?php

namespace Modules\Customer\Http\Controllers\Api;

use Illuminate\Database\QueryException;
use Modules\Customer\Dtos\CustomerAccountDto;
use Modules\Customer\Http\Requests\Api\CustomerAccountRequest;
use Modules\Customer\Repositories\CustomerAccountRepository;
use Modules\Common\Http\Controllers\Api\CommonController;
use Modules\Customer\Repositories\CustomerRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Exception;

/**
 * Class CustomerAccountController
 * @package Modules\Customer\Http\Controllers\Api
 */
class CustomerAccountController extends CommonController
{
    /**
     * @var CustomerAccountRepository
     */
    private $customerAccountRepository;
    /**
     * @var CustomerRepository
     */
    private $customerRepository;

    public function __construct(CustomerAccountRepository $customerAccountRepo,
                                CustomerRepository $customerRepo)
    {
        $this->customerAccountRepository = $customerAccountRepo;
        $this->customerRepository = $customerRepo;
    }

    /**
     * @param $id
     * @param Request $request
     * @return JsonResponse
     *
     * @OA\Get (
     *     path="/v1/customer/customers/{id}/customerAccounts",
     *     summary="Get the list of customer accounts.",
     *     tags={"Customer Accounts"},
     *     description="Get the list of customer accounts.",
     *     operationId="indexCustomerAccount",
     *     @OA\Parameter (
     *          name="id",
     *          description="Id of customer",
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
     *                  @OA\Items (ref ="#/components/schemas/CustomerAccountDto")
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
            $customer = $this->customerRepository->find($id);

            if (empty($customer)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.el_model_not_found', [
                        'model' => trans_choice('customer::msgs.label_customer', 1)
                    ])
                ]]);
            }

            $customerAccounts = $this->customerAccountRepository->all()
                ->where('active', true)
                ->where('customer_id', $id);

            $results = [];
            foreach ($customerAccounts as $value)
                $results[] = new CustomerAccountDto($value);

            return $this->sendResponse($results, __('common::msgs.la_models_retrieved_successfully', [
                'model' => trans_choice('customer::msgs.label_customer_account', 2)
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
     *     path="/v1/customer/customers/{id}/customerAccounts/filter/all",
     *     summary="Gets a filtered and paged list of account (Bank Account) of customer.",
     *     tags={"Customer Accounts"},
     *     description="Gets a filtered and paged list of account (Bank Account) of customer.",
     *     operationId="filterCustomerAccount",
     *     @OA\Parameter (
     *          name="id",
     *          description="Id of customer",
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
     *                          @OA\Items(ref="#/components/schemas/CustomerAccountDto"),
     *                          description="Listado de elementos de la pagina actual."
     *                      ),
     *                      @OA\Property (
     *                          property="first_page_url",
     *                          type="string",
     *                          example="http://autocartaporte.cu/api/v1/customer/customers/{id}/customerAccounts/filter/all?page=1",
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
     *                          example="http://autocartaporte.cu/api/v1/customer/customers/{id}/customerAccounts/filter/all?page=2",
     *                          description="URL para acceder a la ultima pagina."
     *                      ),
     *                      @OA\Property (
     *                          property="next_page_url",
     *                          type="string",
     *                          example="http://autocartaporte.cu/api/v1/customer/customers/{id}/customerAccounts/filter/all?page=2",
     *                          description="URL de la proxima pagina."
     *                      ),
     *                      @OA\Property (
     *                          property="path",
     *                          type="string",
     *                          example="http://autocartaporte.cu/api/v1/customer/customers/{id}/customerAccounts/filter/all",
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
     *                          example="http://autocartaporte.cu/api/v1/customer/customers/{id}/customerAccounts/filter/all?page=1",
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
            $customer = $this->customerRepository->find($id);

            if (empty($customer)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.el_model_not_found', [
                        'model' => trans_choice('customer::msgs.label_customer', 1)
                    ])
                ]]);
            }

            $customerAccounts = $this->customerAccountRepository->filter($id, $filter, $orderBy, $direction, $paginate);

            $results = [];
            foreach ($customerAccounts->items() as $value)
                $results[] = new CustomerAccountDto($value);

            $customerAccounts = $customerAccounts->toArray();
            $customerAccounts['data'] = $results;
            if (isset($customerAccounts['links'])) {
                unset($customerAccounts['links']);
            }

            return $this->sendResponse($customerAccounts, __('common::msgs.la_models_retrieved_successfully', [
                'model' => trans_choice('customer::msgs.label_customer_account', 2)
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
     * @param CustomerAccountRequest $request
     * @return JsonResponse
     *
     * @OA\Post (
     *     path="/v1/customer/customers/{id}/customerAccounts",
     *     summary="Add a new customer account.",
     *     tags={"Customer Accounts"},
     *     description="Add a new customer account.",
     *     operationId="storeCustomerAccount",
     *     @OA\Parameter (
     *          name="id",
     *          description="Id of customer",
     *          in="path",
     *          required=true,
     *          @OA\Schema (type="integer")
     *     ),
     *     @OA\RequestBody (
     *          description="CustomerAccount object that needs to be added to the store.",
     *          required=true,
     *          @OA\JsonContent (ref="#/components/schemas/CreateCustomerAccount")
     *     ),
     *     @OA\Response (
     *          response=201,
     *          description="Successful operation",
     *          @OA\JsonContent (
     *              type="object",
     *              @OA\Property (
     *                  property="data",
     *                  ref ="#/components/schemas/CustomerAccountDto"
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
    public function store($id, CustomerAccountRequest $request)
    {
        try {
            $customer = $this->customerRepository->find($id);

            if (empty($customer)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.el_model_not_found', [
                        'model' => trans_choice('customer::msgs.label_customer', 1)
                    ])
                ]]);
            }

            $input = $request->all();
            $input['customer_id'] = $customer->id;

            $customerAccount = $this->customerAccountRepository->createEntity($input);

            return $this->sendResponse(new CustomerAccountDto($customerAccount), __('common::msgs.la_model_saved_successfully', [
                'model' => trans_choice('customer::msgs.label_customer_account', 1)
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
     *     path="/v1/customer/customers/{id}/customerAccounts/{account_id}",
     *     summary="Get a customer account.",
     *     tags={"Customer Accounts"},
     *     description="Get a customer account.",
     *     operationId="showCustomerAccount",
     *     @OA\Parameter (
     *          name="id",
     *          description="Id of customer",
     *          in="path",
     *          required=true,
     *          @OA\Schema (type="integer")
     *     ),
     *     @OA\Parameter (
     *          name="account_id",
     *          description="Id of customer account",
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
     *                  ref="#/components/schemas/CustomerAccountDto"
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
            $customer = $this->customerRepository->find($id);

            if (empty($customer)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.el_model_not_found', [
                        'model' => trans_choice('customer::msgs.label_customer', 1)
                    ])
                ]]);
            }

            $customerAccount = $this->customerAccountRepository->find($account_id);

            if (empty($customerAccount)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.la_model_not_found', [
                        'model' => trans_choice('customer::msgs.label_customer_account', 1)
                    ])
                ]]);
            }

            return $this->sendResponse(new CustomerAccountDto($customerAccount), __('common::msgs.la_model_retrieved_successfully', [
                'model' => trans_choice('customer::msgs.label_customer_account', 1)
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
     * @param CustomerAccountRequest $request
     * @return JsonResponse
     *
     * @OA\Put (
     *     path="/v1/customer/customers/{id}/customerAccounts/{account_id}",
     *     summary="Update a customer account.",
     *     tags={"Customer Accounts"},
     *     description="Update a customer account.",
     *     operationId="updateCustomerAccount",
     *     @OA\Parameter (
     *          name="id",
     *          description="Id of customer",
     *          in="path",
     *          required=true,
     *          @OA\Schema (type="integer")
     *     ),
     *     @OA\Parameter (
     *          name="account_id",
     *          description="Id of customer account",
     *          in="path",
     *          required=true,
     *          @OA\Schema (type="integer")
     *     ),
     *     @OA\RequestBody (
     *          description="CustomerAccount object that needs to be updated to the store.",
     *          required=true,
     *          @OA\JsonContent (ref="#/components/schemas/UpdateCustomerAccount")
     *     ),
     *     @OA\Response (
     *          response=200,
     *          description="Successful operation",
     *          @OA\JsonContent (
     *              type="object",
     *              @OA\Property (
     *                  property="data",
     *                  ref ="#/components/schemas/CustomerAccountDto"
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
    public function update($id, $account_id, CustomerAccountRequest $request)
    {
        try {
            $customer = $this->customerRepository->find($id);

            if (empty($customer)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.el_model_not_found', [
                        'model' => trans_choice('customer::msgs.label_customer', 1)
                    ])
                ]]);
            }

            $input = $request->all();

            $customerAccount = $this->customerAccountRepository->find($account_id);

            if (empty($customerAccount)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.la_model_not_found', [
                        'model' => trans_choice('customer::msgs.label_customer_account', 1)
                    ])
                ]]);
            }

            $customerAccount = $this->customerAccountRepository->updateEntity($input, $account_id);

            return $this->sendResponse(new CustomerAccountDto($customerAccount), __('common::msgs.la_model_updated_successfully', [
                'model' => trans_choice('customer::msgs.label_customer_account', 1)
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
     *     path="/v1/customer/customers/{id}/customerAccounts/{account_id}",
     *     summary="Delete a customer account.",
     *     tags={"Customer Accounts"},
     *     description="Delete a customer account.",
     *     operationId="destroyCustomerAccount",
     *     @OA\Parameter (
     *          name="id",
     *          description="Id of customer",
     *          in="path",
     *          required=true,
     *          @OA\Schema (type="integer")
     *     ),
     *     @OA\Parameter (
     *          name="account_id",
     *          description="Id of customer account",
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
            $customer = $this->customerRepository->find($id);

            if (empty($customer)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.el_model_not_found', [
                        'model' => trans_choice('customer::msgs.label_customer', 1)
                    ])
                ]]);
            }

            $customerAccount = $this->customerAccountRepository->find($account_id);

            if (empty($customerAccount)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.la_model_not_found', [
                        'model' => trans_choice('customer::msgs.label_customer_account', 1)
                    ])
                ]]);
            }

            $customerAccount->delete();

            return $this->sendSuccess(__('common::msgs.la_model_deleted_successfully', [
                'model' => trans_choice('customer::msgs.label_customer_account', 1)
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
     *     path="/v1/customer/customers/{id}/customerAccounts/{account_id}/changeStatus",
     *     summary="Change status a customer account.",
     *     tags={"Customer Accounts"},
     *     description="Change status a customer account.",
     *     operationId="changeStatusCustomerAccount",
     *     @OA\Parameter (
     *          name="id",
     *          description="Id of customer",
     *          in="path",
     *          required=true,
     *          @OA\Schema (type="integer")
     *     ),
     *     @OA\Parameter (
     *          name="account_id",
     *          description="Id of customer account",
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
     *                  ref ="#/components/schemas/CustomerAccountDto"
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
            $customer = $this->customerRepository->find($id);

            if (empty($customer)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.el_model_not_found', [
                        'model' => trans_choice('customer::msgs.label_customer', 1)
                    ])
                ]]);
            }

            $customerAccount = $this->customerAccountRepository->find($account_id);

            if (empty($customerAccount)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.la_model_not_found', [
                        'model' => trans_choice('customer::msgs.label_customer_account', 1)
                    ])
                ]]);
            }

            $customerAccount = $this->customerAccountRepository->changeStatus($account_id);

            return $this->sendResponse(new CustomerAccountDto($customerAccount), __('common::msgs.la_model_updated_successfully', [
                'model' => trans_choice('customer::msgs.label_customer_account', 1)
            ]));
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }
}
