<?php

namespace Modules\Common\Http\Controllers\Api;

use Illuminate\Http\Request;
use Modules\Common\Dtos\CologneDto;
use Modules\Common\Dtos\LocationDto;
use Modules\Common\Dtos\MunicipalityDto;
use Modules\Common\Dtos\PostalCodeDto;
use Illuminate\Http\JsonResponse;
use Modules\Common\Repositories\CologneRepository;
use Modules\Common\Repositories\LocationRepository;
use Modules\Common\Repositories\MunicipalityRepository;
use Modules\Common\Repositories\PostalCodeRepository;
use Exception;

/**
 * Class PostalCodeController
 * @package Modules\Common\Http\Controllers\Api
 */
class PostalCodeController extends CommonController
{
    /**
     * @var PostalCodeRepository
     */
    private $postalCodeRepository;
    /**
     * @var CologneRepository
     */
    private $cologneRepository;
    /**
     * @var LocationRepository
     */
    private $locationRepository;
    /**
     * @var MunicipalityRepository
     */
    private $municipalityRepository;

    public function __construct(PostalCodeRepository   $postalCodeRepo,
                                CologneRepository      $cologneRepo,
                                LocationRepository     $locationRepo,
                                MunicipalityRepository $municipalityRepo)
    {
        $this->postalCodeRepository = $postalCodeRepo;
        $this->cologneRepository = $cologneRepo;
        $this->locationRepository = $locationRepo;
        $this->municipalityRepository = $municipalityRepo;
    }

    /**
     * @param Request $request
     * @return JsonResponse
     *
     * @OA\Schema (
     *      schema="UbicationByPostalCodeDto",
     *      required={},
     *      @OA\Property (
     *          property="postal_code",
     *          description="postal_code",
     *          ref="#/components/schemas/PostalCodeDto"
     *      ),
     *      @OA\Property (
     *          property="colognes",
     *          description="colognes",
     *          type="array",
     *          @OA\Items (ref ="#/components/schemas/CologneDto")
     *      ),
     *      @OA\Property (
     *          property="locations",
     *          description="locations",
     *          type="array",
     *          @OA\Items (ref ="#/components/schemas/LocationDto")
     *      ),
     *      @OA\Property (
     *          property="municipalities",
     *          description="municipalities",
     *          type="array",
     *          @OA\Items (ref ="#/components/schemas/MunicipalityDto")
     *      )
     * )
     *
     * @OA\Post (
     *     path="/v1/common/postalCode/ubications",
     *     summary="Get ubications by postal code.",
     *     tags={"Ubications"},
     *     description="Get ubications by postal code.",
     *     operationId="indexUbication",
     *     @OA\RequestBody (
     *          description="Postal code you need to get the locations.",
     *          required=true,
     *          @OA\Property (
     *              property="postal_code",
     *              description="postal_code",
     *              type="string"
     *          )
     *     ),
     *     @OA\Response (
     *          response=201,
     *          description="Successful operation",
     *          @OA\JsonContent (
     *              type="object",
     *              @OA\Property (
     *                  property="data",
     *                  ref ="#/components/schemas/UbicationByPostalCodeDto"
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
    public function ubicationsOLD(Request $request)
    {
        try {
            $input = $request->all();

            $postal_code = $this->postalCodeRepository->all()->where('code', $input['postal_code'])->first();

            if (empty($postal_code)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.el_model_not_found', [
                        'model' => trans_choice('common::msgs.label_postal_code', 1)
                    ])
                ]], 200);
            }

            $results = $this->cologneRepository->all()
                ->where('postal_code', $postal_code->code);
            $colognes = [];
            foreach ($results as $value)
                $colognes[] = new CologneDto($value);

            $results = $this->locationRepository->all()
                ->where('state_code', $postal_code->state_code)
                ->where('code', $postal_code->location_code);
            $locations = [];
            foreach ($results as $value)
                $locations[] = new LocationDto($value);

            $results = $this->municipalityRepository->all()
                ->where('state_code', $postal_code->state_code)
                ->where('code', $postal_code->municipality_code);
            $municipalities = [];
            foreach ($results as $value)
                $municipalities[] = new MunicipalityDto($value);

            return $this->sendResponse(
                [
                    'postal_code' => new PostalCodeDto($postal_code),
                    'colognes' => $colognes,
                    'locations' => $locations,
                    'municipalities' => $municipalities
                ]
                , __('common::msgs.la_models_retrieved_successfully', [
                'model' => trans_choice('person::msgs.label_ubication', 2)
            ]));
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }

    public function ubications(Request $request): JsonResponse
    {
        try {
            $input = $request->all();

            // Search the zip code directly with a specific query
            $postal_code = $this->postalCodeRepository->findByField('code', $input['postal_code'])->first();

            if (empty($postal_code)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.el_model_not_found', [
                        'model' => trans_choice('common::msgs.label_postal_code', 1)
                    ])
                ]], 200);
            }

            $colognes = $this->cologneRepository
                ->findWhere(['postal_code' => $postal_code->code])
                ->map(function ($value) {
                    return new CologneDto($value);
                });

            $locations = $this->locationRepository
                ->findWhere([
                    'state_code' => $postal_code->state_code,
                    'code' => $postal_code->location_code
                ])
                ->map(function ($value) {
                    return new LocationDto($value);
                });

            $municipalities = $this->municipalityRepository
                ->findWhere([
                    'state_code' => $postal_code->state_code,
                    'code' => $postal_code->municipality_code
                ])
                ->map(function ($value) {
                    return new MunicipalityDto($value);
                });

            return $this->sendResponse(
                [
                    'postal_code' => new PostalCodeDto($postal_code),
                    'colognes' => $colognes,
                    'locations' => $locations,
                    'municipalities' => $municipalities
                ],
                __('common::msgs.la_models_retrieved_successfully', [
                    'model' => trans_choice('person::msgs.label_ubication', 2)
                ])
            );
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }
}
