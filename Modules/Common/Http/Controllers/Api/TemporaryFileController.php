<?php

namespace Modules\Common\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Modules\Common\Dtos\TemporaryFileDto;
use Modules\Common\Http\Requests\Api\TemporaryFileRequest;
use Modules\Common\Models\TemporaryFile;
use Modules\Common\Repositories\TemporaryFileRepository;
use Illuminate\Http\JsonResponse;
use Exception;

/**
 * Class TemporaryFileController
 * @package Modules\Common\Http\Controllers\Api
 */
class TemporaryFileController extends CommonController
{
    /**
     * @var TemporaryFileRepository
     */
    private $temporaryFileRepository;

    public function __construct(TemporaryFileRepository $temporaryFileRepo)
    {
        $this->temporaryFileRepository = $temporaryFileRepo;
    }

    /**
     * @param TemporaryFileRequest $request
     * @return JsonResponse
     *
     * @OA\Post (
     *     path="/v1/common/temporaryFiles/uploads",
     *     summary="Add a new temporary file.",
     *     tags={"Temporary Files"},
     *     description="Add a new temporary file.",
     *     operationId="storeTemporaryFile",
     *     @OA\RequestBody (
     *          description="Temporary file object that needs to be added to the store.",
     *          required=true,
     *          @OA\MediaType (
     *              mediaType = "multipart/form-data",
     *              @OA\Schema (ref ="#/components/schemas/CreateTemporaryFile")
     *          )
     *     ),
     *     @OA\Response (
     *          response=201,
     *          description="Successful operation",
     *          @OA\JsonContent (
     *              type="object",
     *              @OA\Property (
     *                  property="data",
     *                  ref ="#/components/schemas/TemporaryFileDto"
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
    public function store(TemporaryFileRequest $request)
    {
        try {
            $input = $request->all();

            switch ($input['model']) {
                case 'Truck':
                case 'Configuration':
                case 'User':
                case 'Order':
                    $validation = Validator::make($request->all(), [
                        'file' => 'required|file|mimes:jpeg,png,jpg|max:1024'
                    ]);
                    break;
                case 'Certificate':
                case 'PrivateKey':
                    $validation = Validator::make($request->all(), [
                        'file' => 'required|file'
                    ]);
                    break;
                default:
                    return $this->sendError('Temporary File Error', ['errors' => [
                        'not_found' => __('common::msgs.label_temporary_file_model_not_found', [
                            'model' => $input['model']
                        ])
                    ]], 500);
            }

            if ($validation->fails()) {
                return response()->json(['errors' => $validation->errors()], 422);
            }

            $input['name'] = Str::title($request->file('file')->getClientOriginalName());
            $path = $request->file('file')->store('temporaryFiles', 'public');
            $input['url'] = $path;
            $temporaryFile = $this->temporaryFileRepository->create($input);

            return $this->sendResponse(new TemporaryFileDto($temporaryFile), __('common::msgs.el_model_saved_successfully', [
                'model' => trans_choice('common::msgs.label_temporary_file', 1)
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
     *     path="/v1/common/temporaryFiles/{id}",
     *     summary="Get a temporary file.",
     *     tags={"Temporary Files"},
     *     description="Get a temporary file.",
     *     operationId="showTemporaryFile",
     *     @OA\Parameter (
     *          name="id",
     *          description="Id of temporary file",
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
     *                  ref="#/components/schemas/TemporaryFileDto"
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
            $temporaryFile = $this->temporaryFileRepository->find($id);

            if (empty($temporaryFile)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.el_model_not_found', [
                        'model' => trans_choice('common::msgs.label_temporary_file', 1)
                    ])
                ]]);
            }

            return $this->sendResponse(new TemporaryFileDto($temporaryFile), __('common::msgs.el_model_retrieved_successfully', [
                'model' => trans_choice('common::msgs.label_temporary_file', 1)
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
     *     path="/v1/common/temporaryFiles/{id}",
     *     summary="Delete a temporary file.",
     *     tags={"Temporary Files"},
     *     description="Delete a temporary file.",
     *     operationId="destroyTemporaryFile",
     *     @OA\Parameter (
     *          name="id",
     *          description="Id of temporary file",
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
    public function destroy(int $id): JsonResponse
    {
        try {
            $temporaryFile = $this->temporaryFileRepository->find($id);

            if (empty($temporaryFile)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.el_model_not_found', [
                        'model' => trans_choice('common::msgs.label_temporary_file', 1)
                    ])
                ]]);
            }

            $temporaryFile->delete();

            return $this->sendSuccess(__('common::msgs.el_model_deleted_successfully', [
                'model' => trans_choice('common::msgs.label_temporary_file', 1)
            ]));
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }


    public function uploadMultiple(Request $request): JsonResponse
    {
        try {
            $input = $request->all();

            switch ($input['model']) {
                case 'Truck':
                case 'Configuration':
                case 'User':
                case 'Order':
                case 'Payment':
                    $validation = Validator::make($request->all(), [
                        'files.*' => 'required|file|mimes:jpeg,png,jpg,pdf,doc,docx,mp4,mov|max:204800'
                    ]);
                    break;
                case 'Product':
                    $validation = Validator::make($request->all(), [
                        'files.*' => 'required|file|mimes:jpeg,png,jpg|max:10240' // 10MB x 1024KB = 10240KB
                    ]);
                    break;
                case 'Property':
                    $validation = Validator::make($request->all(), [
                        'files.*' => 'required|file|mimes:jpeg,png,jpg,pdf,doc,docx,mp4,mov|max:204800' // 200MB x 1024KB = 204800KB
                    ]);
                    break;
                case 'Certificate':
                case 'PrivateKey':
                    $validation = Validator::make($request->all(), [
                        'file' => 'required|file'
                    ]);
                    break;
                case 'Contract':
                    $validation = Validator::make($request->all(), [
                        'files.*' => 'required|file|mimes:jpeg,png,jpg,pdf,doc,docx,mp4,mov|max:204800'
                    ]);
                    break;
                default:
                    return $this->sendError('Temporary File Error', ['errors' => [
                        'not_found' => __('common::msgs.label_temporary_file_model_not_found', [
                            'model' => $input['model']
                        ])
                    ]], 500);
            }

            if ($validation->fails()) {
                return response()->json(['errors' => $validation->errors()], 422);
            }

            $files = $request->file('files');
            $temporaryFileDto = [];

            foreach ($files as $file) {
                $input['name'] = Str::title($file->getClientOriginalName());
                $folderPath = "";
                $path = "";

                if (isset($input['folder_name']) && !empty($input['folder_name'])) {
                    $folderName = $input['folder_name'];

                    if ($input['model'] == 'Contract') {
                        $folderPath = "contracts";
                    }

                    if ($input['model'] == 'Property') {
                        $folderPath = "properties";
                    }

                    if ($input['model'] == 'Payment') {
                        $folderPath = "payments";
                    }

                    if ($input['model'] == 'Product') {
                        $folderPath = "products";
                    }

                    $folderPath = "{$folderPath}/{$folderName}";

                    if (!Storage::disk('public')->exists($folderPath)) {
                        // Crear la carpeta solo si no existe
                        Storage::disk('public')->makeDirectory($folderPath);
                        $path = $file->storeAs($folderPath, $input['name'], 'public');
                    } else {
                        $path = $file->storeAs($folderPath, $input['name'], 'public');
                    }
                } else {
                    if ($input['model'] == 'Contract') {
                        $path = $file->storeAs('temporaryFiles', $input['name'], 'public');
                    } else {
                        $path = $file->store('temporaryFiles', 'public');
                    }
                }

                $input['url'] = $path;
                $temporaryFile = $this->temporaryFileRepository->create($input);
                $temporaryFileDto[] = new TemporaryFileDto($temporaryFile);
            }

            return $this->sendResponse($temporaryFileDto, __('common::msgs.el_model_saved_successfully', [
                'model' => trans_choice('common::msgs.label_temporary_file', 1)
            ]), 201);
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }
}
