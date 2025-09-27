<?php

namespace Modules\User\Http\Controllers\Api\Auth;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Validator;
use Laravel\Passport\Client;
use Lcobucci\JWT\Configuration;
use Modules\Common\Dtos\BranchOfficeDto;
use Modules\Common\Http\Controllers\Api\CommonController;
use Modules\Common\Repositories\BranchOfficeRepository;
use Modules\Common\Repositories\CountryRepository;
use Modules\Common\Repositories\FiscalRegimenRepository;
use Modules\Common\Repositories\PaymentFormatRepository;
use Modules\Common\Repositories\PaymentMethodRepository;
use Modules\Common\Repositories\StateCountryRepository;
use Modules\Common\Repositories\UnitMeasurementRepository;
use Modules\Common\Repositories\UseCFDIRepository;
use Modules\Contract\Repositories\ContractRepository;
use Modules\Inventory\Repositories\InventoryRepository;
use Modules\Product\Repositories\CategoryRepository;
use Modules\User\Dtos\PermissionAll;
use Modules\User\Dtos\UserDto;
use Modules\User\Models\Role;
use Modules\User\Models\User;
use Illuminate\Http\JsonResponse;

class LoginController extends CommonController
{
    private $client;

    /**
     * @var BranchOfficeRepository
     */
    private $branchOfficeRepository;
    /**
     * @var CountryRepository
     */
    private $countryRepository;
    /**
     * @var StateCountryRepository
     */
    private $stateCountryRepository;
    /**
     * @var PaymentFormatRepository
     */
    private $paymentFormatRepository;
    /**
     * @var PaymentMethodRepository
     */
    private $paymentMethodRepository;
    /**
     * @var FiscalRegimenRepository
     */
    private $fiscalRegimenRepository;
    /**
     * @var UseCFDIRepository
     */
    private $useCFDIRepository;
    /**
     * @var UnitMeasurementRepository
     */
    private $packagingTypeRepository;

    private $unitMeasurementRepository;

    private $contractRepository;

    private $inventoryRepository;
    private $categoryRepository;

    public function __construct(BranchOfficeRepository    $branchOfficeRepo,
                                CountryRepository         $countryRepo,
                                StateCountryRepository    $stateCountryRepo,
                                PaymentFormatRepository   $paymentFormatRepo,
                                PaymentMethodRepository   $paymentMethodRepo,
                                FiscalRegimenRepository   $fiscalRegimenRepo,
                                UseCFDIRepository         $useCFDIRepo,
                                UnitMeasurementRepository $unitMeasurementRepo,
                                ContractRepository        $contractRepo,
                                InventoryRepository       $inventoryRepo,
                                CategoryRepository        $categoryRepo,)
    {
        $this->client = Client::where('password_client', 1)->first();

        $this->branchOfficeRepository = $branchOfficeRepo;
        $this->countryRepository = $countryRepo;
        $this->stateCountryRepository = $stateCountryRepo;
        $this->paymentFormatRepository = $paymentFormatRepo;
        $this->paymentMethodRepository = $paymentMethodRepo;
        $this->fiscalRegimenRepository = $fiscalRegimenRepo;
        $this->useCFDIRepository = $useCFDIRepo;
        $this->unitMeasurementRepository = $unitMeasurementRepo;
        $this->contractRepository = $contractRepo;
        $this->inventoryRepository = $inventoryRepo;
        $this->categoryRepository = $categoryRepo;
    }

    protected function guard()
    {
        return Auth::guard('api');
    }

    /**
     * @param Request $request
     * @return JsonResponse
     *
     * @OA\Post (
     *     path="/v1/auth/login",
     *     summary="Login",
     *     tags={"User Auth"},
     *     description="Login",
     *     operationId="loginUser",
     *     @OA\Parameter (
     *          name="email",
     *          description="User email",
     *          in="query",
     *          required=true,
     *          @OA\Schema (type="string"),
     *          example="admin@autocartaporte.cu"
     *     ),
     *     @OA\Parameter (
     *          name="password",
     *          description="User password",
     *          in="query",
     *          required=true,
     *          @OA\Schema (type="string"),
     *          example="AdminPass"
     *     ),
     *     @OA\Response (
     *          response=200,
     *          description="Successful operation",
     *          @OA\JsonContent (
     *              type="object",
     *              @OA\Property (
     *                  property="token_type",
     *                  type="string",
     *                  example="Bearer"
     *              ),
     *              @OA\Property (
     *                  property="expires_in",
     *                  type="integer"
     *              ),
     *              @OA\Property (
     *                  property="access_token",
     *                  type="string"
     *              ),
     *              @OA\Property (
     *                  property="refresh_token",
     *                  type="string"
     *              )
     *          )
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
     *     )
     * )
     */
    public function login(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|min:8'
        ]);

        if ($validation->fails()) {
            return $this->sendError('The given data was invalid.', ['errors' =>
                $validation->errors()
            ], 422);
        }

        try {
            $user = User::where('email', $request->email)->first();

            if (!$user) {
                return $this->sendError('The given data was invalid.', ['errors' => [
                    'credencials' => [__('user::msgs.login_error')]
                ]], 422);
            }

            if (!Hash::check($request->password, $user->password)) {
                return $this->sendError('The given data was invalid.', ['errors' => [
                    'password' => [__('user::msgs.login_password_error')]
                ]], 422);
            }

            if ($user->status === 'Inactivo') {
                return $this->sendError('The given data was invalid.', ['errors' => [
                    'status' => [__('user::msgs.msg_user_status')]
                ]], 422);
            }

            $request->request->add([
                'grant_type' => 'password',
                'client_id' => $this->client->id,
                'client_secret' => $this->client->secret,
                'username' => $request['email'],
                'password' => $request['password'],
                'provider' => 'api',
            ]);

            $proxy = Request::create(
                'oauth/token',
                'POST'
            );

            return Route::dispatch($proxy);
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
     * @OA\Post (
     *     path="/v1/auth/login/refresh",
     *     summary="Refresh the logged user access token",
     *     tags={"User Auth"},
     *     description="Refresh the logged user access token",
     *     operationId="loginRefreshUser",
     *     @OA\Parameter (
     *          name="refresh_token",
     *          description="User Refresh token",
     *          in="query",
     *          required=true,
     *          @OA\Schema (type="string")
     *     ),
     *     @OA\Response (
     *          response=200,
     *          description="Successful operation",
     *          @OA\Schema(
     *              type="object",
     *              @OA\Property (
     *                  property="token_type",
     *                  type="string",
     *                  example="Bearer"
     *              ),
     *              @OA\Property (
     *                  property="expires_in",
     *                  type="integer"
     *              ),
     *              @OA\Property (
     *                  property="access_token",
     *                  type="string"
     *              ),
     *              @OA\Property (
     *                  property="refresh_token",
     *                  type="string"
     *              )
     *          )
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
     *     )
     * )
     */
    public function refresh(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'refresh_token' => 'required',
        ]);

        if ($validation->fails()) {
            return $this->sendError('The given data was invalid.', ['errors' =>
                $validation->errors()
            ], 422);
        }

        try {
            $request->request->add([
                'grant_type' => 'refresh_token',
                'refresh_token' => $request->refresh_token,
                'client_id' => $this->client->id,
                'client_secret' => $this->client->secret,
            ]);

            $proxy = Request::create(
                '/oauth/token',
                'POST'
            );

            return Route::dispatch($proxy);
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }

    /**
     * @return JsonResponse
     */
    public function loggedUser()
    {
        try {
            $user = Auth::user();

            if (empty($user)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.el_model_not_found', [
                        'model' => trans_choice('user::msgs.label_user', 1)
                    ])
                ]]);
            }

            $countries = $this->countryRepository->getAllAllowed();
            $states_countries = $this->stateCountryRepository->getAllAllowed();
            $payment_formats = $this->paymentFormatRepository->getAllAllowed();
            $payment_methods = $this->paymentMethodRepository->getAllAllowed();
            $fiscal_regimens = $this->fiscalRegimenRepository->getAllAllowed();
            $use_cfdis = $this->useCFDIRepository->getAllAllowed();
            $unit_measurements = $this->unitMeasurementRepository->getAllAllowed();
            $companies = $this->contractRepository->getAllAllowed();
            $statusCompany = $this->contractRepository->getAllStatusCompany();
            $operationType = $this->contractRepository->getAllOperationType();
            $motiveMovements = $this->inventoryRepository->getAllAllowedMotive();
            $categories = $this->categoryRepository->getAllAllowed();
            $mode = $this->contractRepository->getAllMode();

            if ($user->role->name !== 'Super Administrador' && $user->role->name !== 'Administrador') {
                $results = $this->branchOfficeRepository->all()->where('id', $user->branchOffice->id);
            } else {
                $results = $this->branchOfficeRepository->all();
            }
            $branch_offices = [];
            foreach ($results as $value)
                $branch_offices[] = new BranchOfficeDto($value);

            $results = Role::whereNotIn('name', ['Super Administrador', 'Cliente'])->get();
            $roles = [];
            foreach ($results as $value)
                $roles[] = [
                    'id' => $value->id,
                    'name' => $value->name
                ];

            return $this->sendResponse(
                [
                    'user' => new UserDto($user),
                    'roles' => $roles,
                    'branch_offices' => $branch_offices,
                    'countries' => $countries,
                    'states_countries' => $states_countries,
                    'permissions' => PermissionAll::getPermissions(),
                    'payment_formats' => $payment_formats,
                    'payment_methods' => $payment_methods,
                    'fiscal_regimens' => $fiscal_regimens,
                    'use_cfdis' => $use_cfdis,
                    'unit_measurements' => $unit_measurements,
                    'product_categories' => $categories,
                    'colors' => getColors(),
                    'truck_permissions' => getTruckPermissions(),
                    'merchandise_status' => getMerchandiseStatus(),
                    'payment_types' => getPaymentTypes(),
                    'types_travel' => getTypesTravel(),
                    'payment_credit_status' => getPaymentCreditStatus(),
                    'liquidation_status' => getLiquidationStatus(),
                    'bank_types' => getBankTypes(),
                    'ticket_types' => getTicketTypes(),
                    'currencies' => getCurrencies(),
                    'payment_ways' => getPaymentWays(),
                    'type_template' => typeTemplate(),
                    'note' => note(),
                    'companies' => $companies,
                    'status_company' => $statusCompany,
                    'operation_type' => $operationType,
                    'motive_movements' => $motiveMovements,
                    'mode' => $mode,
                    'info_file' => infoFile()
                ], __('common::msgs.el_model_retrieved_successfully', [
                    'model' => trans_choice('user::msgs.label_user', 1)
                ])
            );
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
     *     path="/v1/auth/logout",
     *     summary="User logout",
     *     tags={"User Auth"},
     *     description="User logout",
     *     operationId="logoutUser",
     *     @OA\Parameter (
     *          name="Authorization",
     *          description="User Access token",
     *          in="header",
     *          required=true,
     *          @OA\Schema (type="string")
     *     ),
     *     @OA\Response (
     *          response=200,
     *          description="Successful operation",
     *          @OA\JsonContent (ref ="#/components/schemas/Success")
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
    public function logout(Request $request)
    {
        try {
            $value = $request->bearerToken();

            $id = Configuration::forUnsecuredSigner()->parser()->parse($value)->claims()->get('jti');
            $token = $this->guard()->user()->tokens->find($id);
            $token->revoke();

            return $this->sendSuccess(__('user::msgs.logout_success'));
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }
}
