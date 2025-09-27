<?php

namespace Modules\Common\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;

/**
 * @OA\Info (
 *     version="1.0.0",
 *     title="Integration Swagger in Laravel - Project Auto Carta Portes",
 *     description="Implementation of Swagger with Laravel - Project Auto Carta Portes",
 *     @OA\Contact (
 *          name="API Support - Project Auto Carta Portes",
 *          email="ventas@dosbytes.com.mx"
 *     )
 * )
 */

/**
 * @OA\SecurityScheme (
 *     securityScheme="Bearer",
 *     type="apiKey",
 *     in="header",
 *     name="Authorization"
 * )
 */

/**
 * @OA\Schema (
 *     schema="SimpleModelDto",
 *     @OA\Property (
 *          property="id",
 *          description="id",
 *          type="integer",
 *          format="int32"
 *     ),
 *     @OA\Property (
 *          property="name",
 *          description="name",
 *          type="string"
 *     )
 * )
 */

/**
 * Class CommonController
 * @package Modules\Common\Http\Controllers\Api
 */
class CommonController extends Controller
{
    /**
     * @param $result
     * @param $message
     * @param int $code
     * @return JsonResponse
     */
    public function sendResponse($result, $message = "", $code = 200)
    {
        $response = [
            'data' => $result,
            'message' => $message,
            'success' => true
        ];
        return response()->json($response, $code);
    }

    /**
     * @param $error
     * @param array $data
     * @param int $code
     * @return JsonResponse
     *
     * @OA\Schema(
     *     schema = "Error",
     *     required={"message", "success"},
     *     @OA\Property (
     *          property="errors",
     *          type="array",
     *          @OA\Items (
     *              type="array",
     *              @OA\Items (type="string")
     *          )
     *     ),
     *     @OA\Property (
     *          property="message",
     *          type="string"
     *     ),
     *     @OA\Property (
     *          property="success",
     *          type="boolean",
     *          default=false
     *     )
     * )
     */
    public function sendError($error, array $data = [], $code = 404)
    {
        $response = [
            'message' => $error,
            'success' => false,
        ];

        if (!empty($data)) {
            $response['errors'] = $data['errors'];
        }

        return response()->json($response, $code);
    }

    /**
     * @param $message
     * @return JsonResponse
     *
     * @OA\Schema(
     *     schema = "Success",
     *     required={"message", "success"},
     *     @OA\Property (
     *          property="message",
     *          type="string"
     *     ),
     *     @OA\Property (
     *          property="success",
     *          type="boolean",
     *          default=true
     *     )
     * )
     */
    public function sendSuccess($message)
    {
        return response()->json([
            'message' => $message,
            'success' => true
        ], 200);
    }
}
