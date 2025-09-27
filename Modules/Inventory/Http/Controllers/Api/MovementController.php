<?php

namespace Modules\Inventory\Http\Controllers\Api;

use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Modules\Common\Http\Controllers\Api\CommonController;
use Modules\Common\Repositories\BranchOfficeRepository;
use Modules\Inventory\Dtos\InventoryDto;
use Modules\Inventory\Dtos\MovementDto;
use Modules\Inventory\Http\Requests\Api\AdjustmentInventoryRequest;
use Modules\Inventory\Models\MotiveMovement;
use Modules\Inventory\Repositories\InventoryRepository;
use Modules\Inventory\Repositories\MovementRepository;
use Modules\Product\Repositories\ProductRepository;

/**
 * Class MovementController
 * @package Modules\Inventory\Http\Controllers\Api
 */
class MovementController extends CommonController
{
    /**
     * @var MovementRepository
     */
    private $movementRepository;
    /**
     * @var InventoryRepository
     */
    private $inventoryRepository;
    /**
     * @var ProductRepository
     */
    private $productRepository;
    /**
     * @var BranchOfficeRepository
     */
    private $branchOfficeRepository;

    public function __construct(MovementRepository     $movementRepo,
                                InventoryRepository    $inventoryRepo,
                                ProductRepository      $productRepo,
                                BranchOfficeRepository $branchOfficeRepo)
    {
        $this->movementRepository = $movementRepo;
        $this->inventoryRepository = $inventoryRepo;
        $this->productRepository = $productRepo;
        $this->branchOfficeRepository = $branchOfficeRepo;
    }

    /**
     * @param Int $id
     * @param Request $request
     * @return JsonResponse
     *
     * @OA\Get (
     *     path="/v1/inventory/{id}/movements/filter/all",
     *     summary="Gets a filtered and paged list of movements.",
     *     tags={"Inventories"},
     *     description="Gets a filtered and paged list of movements.",
     *     operationId="filterMovement",
     *     @OA\Parameter (
     *          name="id",
     *          description="Id of inventory",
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
     *          description="Field by which we are going to order. Possible values (number, date, user_name, created_at)",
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
    <br><b>campo</b>(string): uno de los siguientes valores (<b>number</b>).
    <br><b>operador</b>(string): Los posibles operadores son: ''='', ''!='', ''like'',  ''>'', ''<''.
    <br><b>valor</b>: El valor que se usara en la busqueda.
    <br><br><b>ej</b>: [[''number'',''like'',''01'']]
    <br><br><b>Nota: Cuando se envia el operador like en el filter el valor no debe contener los signos de ''%''.</b>",
     *          in="query",
     *          required=false,
     *          @OA\Schema (
     *              type="array",
     *              @OA\Items (
     *                  @OA\Property (
     *                      property="campo",
     *                      description="Campo para agregar al criterio de busqueda. Uno de los siguientes valores (<b>number</b>).",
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
     *                          @OA\Items(ref="#/components/schemas/MovementDto"),
     *                          description="Listado de elementos de la pagina actual."
     *                      ),
     *                      @OA\Property (
     *                          property="first_page_url",
     *                          type="string",
     *                          example="http://acerosw.cu/api/v1/inventory/{id}/movements/filter/all?page=1",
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
     *                          example="http://acerosw.cu/api/v1/inventory/{id}/movements/filter/all?page=2",
     *                          description="URL para acceder a la ultima pagina."
     *                      ),
     *                      @OA\Property (
     *                          property="next_page_url",
     *                          type="string",
     *                          example="http://acerosw.cu/api/v1/inventory/{id}/movements/filter/all?page=2",
     *                          description="URL de la proxima pagina."
     *                      ),
     *                      @OA\Property (
     *                          property="path",
     *                          type="string",
     *                          example="http://acerosw.cu/api/v1/inventory/{id}/movements/filter/all",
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
     *                          example="http://acerosw.cu/api/v1/inventory/{id}/movements/filter/all?page=1",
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
    public function filter(int $id, Request $request): JsonResponse
    {
        $paginate = $request->paginate ? $request->paginate : 10;
        $orderBy = $request->orderBy ? $request->orderBy : 'created_at';
        $direction = $request->direction ? $request->direction : 'desc';
        $filter = $request->filter ? json_decode($request->filter) : [];
        try {

            if ($id > 0) {
                $inventory = $this->inventoryRepository->find($id);

                if (empty($inventory)) {
                    return $this->sendError('Not Found', ['errors' => [
                        'not_found' => __('common::msgs.el_model_not_found', [
                            'model' => trans_choice('inventory::msgs.label_inventory', 1)
                        ])
                    ]]);
                }
            }

            $movements = $this->movementRepository->filter($id, $filter, $orderBy, $direction, $paginate);

            $results = [];
            foreach ($movements->items() as $value)
                $results[] = new MovementDto($value);

            $movements = $movements->toArray();
            $movements['data'] = $results;
            if (isset($movements['links'])) {
                unset($movements['links']);
            }

            return $this->sendResponse($movements, __('common::msgs.el_models_retrieved_successfully', [
                'model' => trans_choice('inventory::msgs.label_movement', 2)
            ]));
        } catch (QueryException $queryException) {
            dd($queryException);
            return $this->sendError('Query Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_filter_column_not_exist')
            ]], 500);
        } catch (Exception $exception) {
            dd($exception);
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }

    /**
     * @param Int $id
     * @param AdjustmentInventoryRequest $request
     * @return JsonResponse
     *
     * @OA\Post (
     *     path="/v1/inventory/{id}/movements",
     *     summary="Adjustment inventory.",
     *     tags={"Inventories"},
     *     description="Adjustment inventory.",
     *     operationId="adjustmentInventory",
     *     @OA\RequestBody (
     *          description="Inventory object that needs to be adjustment to the store.",
     *          required=true,
     *          @OA\JsonContent (ref="#/components/schemas/AdjustmentInventory")
     *     ),
     *     @OA\Response (
     *          response=201,
     *          description="Successful operation",
     *          @OA\JsonContent (
     *              type="object",
     *              @OA\Property (
     *                  property="data",
     *                  ref ="#/components/schemas/MovementDto"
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
    public function adjustment(int $id, AdjustmentInventoryRequest $request): JsonResponse
    {
        try {
            $inventory = $this->inventoryRepository->find($id);

            if (empty($inventory)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.el_model_not_found', [
                        'model' => trans_choice('inventory::msgs.label_inventory', 1)
                    ])
                ]]);
            }

            $input = $request->all();

            $product = $this->productRepository->find($input['product_id']);

            if (empty($product)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.la_model_not_found', [
                        'model' => trans_choice('product::msgs.label_product', 1)
                    ])
                ]]);
            }

            $branchOffice = $this->branchOfficeRepository->find($input['branch_office_id']);

            if (empty($branchOffice)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.la_model_not_found', [
                        'model' => trans_choice('common::msgs.label_branch_office', 1)
                    ])
                ]]);
            }

            $inputInventory = [
                'product_id' => $product->id,
                'branch_office_id' => $branchOffice->id
            ];

            $inventory = $this->inventoryRepository->productExistsBranchOfficeInventory($inputInventory, $id);

            $inputMovement = [
                'amount' => $input['amount'],
                'observation' => $input['observation']
            ];

            $result = $this->movementRepository->addMovement($input['motive_movement_id'], $inventory, $inputMovement, null);

            if (!$result) {
                return $this->sendResponse(new InventoryDto($inventory), "El valor de cantidad: {$input['amount']} no puede ser mayor que el total: {$inventory->quantity}.", 422);
            }

            return $this->sendResponse(new InventoryDto($inventory), __('common::msgs.el_model_saved_successfully', [
                'model' => trans_choice('inventory::msgs.label_movement', 1)
            ]), 201);
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }


    /**
     * Update the specified resource in storage.
     */
    public function update($id, AdjustmentInventoryRequest $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), []);

            if ($validator->fails()) {
                return response()->json(['status_code' => 400, 'message' => 'Bad request']);
            }

            $input = $request->all();

            $movement = $this->movementRepository->find($id);

            if (empty($movement)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.el_model_not_found', [
                        'model' => trans_choice('inventory::msgs.label_movement', 1)
                    ])
                ]]);
            }

            $inventory = $this->inventoryRepository->find($movement->inventory_id);

            if (empty($inventory) || ($input['inventory_id'] != $movement->inventory_id)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.el_model_not_found', [
                        'model' => trans_choice('inventory::msgs.label_inventory', 1)
                    ])
                ]]);
            }

            $product = $this->productRepository->find($inventory->product_id);

            if (empty($product)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.la_model_not_found', [
                        'model' => trans_choice('product::msgs.label_product', 1)
                    ])
                ]]);
            }

            $branchOffice = $this->branchOfficeRepository->find($inventory->branch_offices_id);

            if (empty($branchOffice)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.la_model_not_found', [
                        'model' => trans_choice('common::msgs.label_branch_office', 1)
                    ])
                ]]);
            }

            $motiveMovement = MotiveMovement::query()->find($movement->motive_movement_id);

            if (empty($motiveMovement) || ($movement->motive_movement_id != $input['motive_movement_id'])) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.la_model_not_found', [
                        'model' => trans_choice('inventory::msgs.label_motive_movement', 1)
                    ])
                ]]);
            }

            $result = $this->movementRepository->updateEntity($input, $id);

            $inventory = $this->inventoryRepository->find($movement->inventory_id);

            if (!$result) {
                $total = $inventory->quantity + $movement->amount;
                return $this->sendResponse(new InventoryDto($inventory), "El valor de cantidad: {$input['amount']} no puede ser mayor que el total: {$total}.", 422);
            }

            return $this->sendResponse(new InventoryDto($inventory), __('common::msgs.el_model_updated_successfully', [
                'model' => trans_choice('inventory::msgs.label_movement', 1)
            ]));
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     * @param $id
     * @return JsonResponse
     */
    public function destroy($id): JsonResponse
    {
        try {
            $movement = $this->movementRepository->find($id);

            if (empty($movement)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.la_model_not_found', [
                        'model' => trans_choice('inventory::msgs.label_movement', 1)
                    ])
                ]]);
            }

            $motiveMovement = MotiveMovement::query()->find($movement->motive_movement_id);

            $inventory = $this->inventoryRepository->find($movement->inventory_id);

            if (!empty($inventory) && !empty($motiveMovement)) {
                switch ($motiveMovement->operation) {
                    case 'SUM':
                        $inventory->quantity = $inventory->quantity - $movement->amount;
                        $inventory->save();
                        break;
                    case 'SUBTRACTION':
                        $inventory->quantity = $inventory->quantity + $movement->amount;
                        $inventory->save();
                        break;
                    case 'ADJUSTMENT':
                        $inventory->quantity = $movement->balance;
                        $inventory->save();
                        break;
                }
            }

            $movement->delete();

            return $this->sendSuccess(__('common::msgs.el_model_deleted_successfully', [
                'model' => trans_choice('inventory::msgs.label_movement', 1)
            ]));
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }
}
