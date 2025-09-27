<?php

namespace Modules\User\Http\Controllers\Api;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Modules\Common\Exceptions\TemporaryFileNotModelException;
use Modules\Common\Http\Controllers\Api\CommonController;
use Modules\User\Dtos\UserDto;
use Modules\User\Http\Requests\Api\UserChangeAccountRequest;
use Modules\User\Http\Requests\Api\UserChangePasswordRequest;
use Modules\User\Repositories\UserRepository;
use Illuminate\Http\JsonResponse;
use Exception;

/**
 * Class AccountSettingController
 * @package Modules\User\Http\Controllers\Api
 */
class AccountSettingController extends CommonController
{
    /**
     * @var UserRepository
     */
    private $userRepository;

    public function __construct(UserRepository $userRepo)
    {
        $this->userRepository = $userRepo;
    }

    /**
     * @return JsonResponse
     *
     * * @OA\Patch (
     *     path="/v1/user/users/account/language",
     *     summary="Changes a user's language.",
     *     tags={"User Account Setting"},
     *     description="Changes a user's language.",
     *     operationId="languageUserAccount",
     *     @OA\Response (
     *          response=200,
     *          description="Successful operation",
     *          @OA\JsonContent (
     *              type="object",
     *              @OA\Property (
     *                  property="data",
     *                  ref="#/components/schemas/UserDto"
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
     *          response=404,
     *          description="User not found",
     *		    @OA\JsonContent (ref ="#/components/schemas/Error")
     *     ),
     *     @OA\Response (
     *          response=422,
     *          description="Validation Errors",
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
    public function language()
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

            $user->language = $user->language === 'es' ? 'en' : 'es';
            $user->save();

            return $this->sendResponse(new UserDto($user), __('common::msgs.el_model_updated_successfully', [
                'model' => trans_choice('user::msgs.label_user', 1)
            ]));
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }

    /**
     * @param UserChangePasswordRequest $request
     * @return JsonResponse
     *
     * @OA\Patch (
     *     path="/v1/user/users/account/password",
     *     summary="Changes a user's password.",
     *     tags={"User Account Setting"},
     *     description="Changes a user's password.",
     *     operationId="passwordUserAccount",
     *     @OA\RequestBody (
     *          description="Object that needs to be updated to the store.",
     *          required=true,
     *          @OA\JsonContent (ref="#/components/schemas/UpdateUserPassword")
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
     *          response=404,
     *          description="User not found",
     *		    @OA\JsonContent (ref ="#/components/schemas/Error")
     *     ),
     *     @OA\Response (
     *          response=422,
     *          description="Validation Errors",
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
    public function changePassword(UserChangePasswordRequest $request)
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

            $input = $request->all();

            if (Hash::check($input['old_password'], $user->password)) {
                $user->password = $input['password'];
                $user->save();

                return $this->sendSuccess(__('common::msgs.la_model_updated_successfully', [
                    'model' => trans_choice('user::msgs.label_user_password', 1)
                ]));
            } else {
                return $this->sendError('Old Password Not Match', ['errors' => [
                    'not_match' => __('user::msgs.change_password_not_match')
                ]], 422);
            }
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }

    /**
     * @param UserChangeAccountRequest $request
     * @return JsonResponse
     *
     * @OA\Put (
     *     path="/v1/user/users/account/change",
     *     summary="Changes a user's account.",
     *     tags={"User Account Setting"},
     *     description="Changes a user's account.",
     *     operationId="userAccount",
     *     @OA\RequestBody (
     *          description="Object that needs to be updated to the store.",
     *          required=true,
     *          @OA\JsonContent (ref="#/components/schemas/UpdateUserAccount")
     *     ),
     *     @OA\Response (
     *          response=200,
     *          description="Successful operation",
     *          @OA\JsonContent (
     *              type="object",
     *              @OA\Property (
     *                  property="data",
     *                  ref="#/components/schemas/UserDto"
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
     *          response=404,
     *          description="User not found",
     *		    @OA\JsonContent (ref ="#/components/schemas/Error")
     *     ),
     *     @OA\Response (
     *          response=422,
     *          description="Validation Errors",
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
    public function update(UserChangeAccountRequest $request)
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

            $input = $request->all();

            $userUpdate = $this->userRepository->updateAccountEntity($input, $user->id);
            $userUpdate->refresh();

            return $this->sendResponse(new UserDto($userUpdate), __('common::msgs.el_model_updated_successfully', [
                'model' => trans_choice('user::msgs.label_user', 1)
            ]));
        } catch (TemporaryFileNotModelException $exception) {
            return $this->sendError('', ['errors' => [
                __('common::msgs.error_count_model_temp_files', [
                    'model' => trans_choice('user::msgs.label_user', 1)
                ])
            ]], 422);
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }
}
