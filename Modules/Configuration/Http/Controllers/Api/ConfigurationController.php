<?php

namespace Modules\Configuration\Http\Controllers\Api;

use Modules\Common\Exceptions\TemporaryFileNotModelException;
use Modules\Configuration\Dtos\ConfigurationDto;
use Modules\Configuration\Http\Requests\Api\ConfigurationRequest;
use Modules\Configuration\Repositories\ConfigurationRepository;
use Modules\Common\Http\Controllers\Api\CommonController;
use Illuminate\Http\JsonResponse;
use Exception;

/**
 * Class ConfigurationController
 * @package Modules\Configuration\Http\Controllers\Api
 */
class ConfigurationController extends CommonController
{
    /**
     * @var ConfigurationRepository
     */
    private $configurationRepository;

    public function __construct(ConfigurationRepository $configurationRepo)
    {
        $this->configurationRepository = $configurationRepo;
    }

    /**
     * @return JsonResponse
     *
     * @OA\Get (
     *     path="/v1/configuration/configurations",
     *     summary="Get a configuration.",
     *     tags={"Configurations"},
     *     description="Get a configuration.",
     *     operationId="showConfiguration",
     *     @OA\Response (
     *          response=200,
     *          description="Successful operation",
     *          @OA\JsonContent (
     *              type="object",
     *              @OA\Property (
     *                  property="data",
     *                  ref="#/components/schemas/ConfigurationDto"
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
    public function show()
    {
        try {
            $configuration = $this->configurationRepository->find(1);

            if (empty($configuration)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.la_model_not_found', [
                        'model' => trans_choice('configuration::msgs.label_configuration', 1)
                    ])
                ]]);
            }

            return $this->sendResponse(new ConfigurationDto($configuration), __('common::msgs.la_model_retrieved_successfully', [
                'model' => trans_choice('configuration::msgs.label_configuration', 1)
            ]));
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }

    /**
     * @param ConfigurationRequest $request
     * @return JsonResponse
     *
     * @OA\Put (
     *     path="/v1/configuration/configurations",
     *     summary="Update a configuration.",
     *     tags={"Configurations"},
     *     description="Update a configuration.",
     *     operationId="updateConfiguration",
     *     @OA\RequestBody (
     *          description="Configuration object that needs to be updated to the store.",
     *          required=true,
     *          @OA\JsonContent (ref="#/components/schemas/UpdateConfiguration")
     *     ),
     *     @OA\Response (
     *          response=200,
     *          description="Successful operation",
     *          @OA\JsonContent (
     *              type="object",
     *              @OA\Property (
     *                  property="data",
     *                  ref ="#/components/schemas/ConfigurationDto"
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
    public function update(ConfigurationRequest $request)
    {
        try {
            $input = $request->all();

            $configuration = $this->configurationRepository->find(1);

            if (empty($configuration)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.la_model_not_found', [
                        'model' => trans_choice('configuration::msgs.label_configuration', 1)
                    ])
                ]]);
            }

            $configuration = $this->configurationRepository->updateEntity($input);
            $configuration->refresh();

            return $this->sendResponse(new ConfigurationDto($configuration), __('common::msgs.la_model_updated_successfully', [
                'model' => trans_choice('configuration::msgs.label_configuration', 1)
            ]));
        }  catch (TemporaryFileNotModelException $exception) {
            return $this->sendError('', ['errors' => [
                __('common::msgs.error_count_model_temp_files', [
                    'model' => trans_choice('configuration::msgs.label_configuration', 1)
                ])
            ]], 422);
        }  catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }
}
