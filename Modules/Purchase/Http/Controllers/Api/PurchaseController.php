<?php

namespace Modules\Purchase\Http\Controllers\Api;

use Illuminate\Database\QueryException;
use Modules\Inventory\Models\Inventory;
use Modules\Inventory\Models\MotiveMovement;
use Modules\Inventory\Models\Movement;
use Modules\Purchase\Dtos\PurchaseDto;
use Modules\Purchase\Http\Requests\Api\PurchasePaidRequest;
use Modules\Purchase\Http\Requests\Api\PurchaseRequest;
use Modules\Purchase\Models\Purchase;
use Modules\Purchase\Models\PurchaseProduct;
use Modules\Purchase\Repositories\PurchaseRepository;
use Illuminate\Http\Request;
use Modules\Common\Http\Controllers\Api\CommonController;
use Illuminate\Http\JsonResponse;
use Exception;

/**
 * Class PurchaseController
 * @package Modules\Purchase\Http\Controllers\Api
 */
class PurchaseController extends CommonController
{
    /**
     * @var PurchaseRepository
     */
    private $purchaseRepository;

    public function __construct(PurchaseRepository $purchaseRepo)
    {
        $this->purchaseRepository = $purchaseRepo;
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $purchases = $this->purchaseRepository->all();

            $results = [];
            foreach ($purchases as $value)
                $results[] = new PurchaseDto($value);

            return $this->sendResponse($results, __('common::msgs.el_models_retrieved_successfully', [
                'model' => trans_choice('purchase::msgs.label_purchase', 2)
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
     **/
    public function filter(Request $request): JsonResponse
    {
        $paginate = $request->paginate ? $request->paginate : 10;
        $orderBy = $request->orderBy ? $request->orderBy : 'created_at';
        $direction = $request->direction ? $request->direction : 'ASC';
        $filter = $request->filter ? json_decode($request->filter) : [];
        try {
            $purchases = $this->purchaseRepository->filter($filter, $orderBy, $direction, $paginate);

            $results = [];
            foreach ($purchases->items() as $value)
                $results[] = new PurchaseDto($value);

            $purchases = $purchases->toArray();
            $purchases['data'] = $results;
            if (isset($purchases['links'])) {
                unset($purchases['links']);
            }

            return $this->sendResponse($purchases, __('common::msgs.la_models_retrieved_successfully', [
                'model' => trans_choice('purchase::msgs.label_purchase', 2)
            ]));
        } catch (QueryException $queryException) {
            dd($queryException);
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
     * @param PurchaseRequest $request
     * @return JsonResponse
     */
    public function store(PurchaseRequest $request): JsonResponse
    {
        try {
            $input = $request->all();

            $purchase = $this->purchaseRepository->createEntity($input);

            return $this->sendResponse(new PurchaseDto($purchase), __('common::msgs.la_model_saved_successfully', [
                'model' => trans_choice('purchase::msgs.label_purchase', 1)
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
     */
    public function show(int $id): JsonResponse
    {
        try {
            $purchase = $this->purchaseRepository->find($id);

            if (empty($purchase)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.la_model_not_found', [
                        'model' => trans_choice('purchase::msgs.label_purchase', 1)
                    ])
                ]]);
            }

            return $this->sendResponse(new PurchaseDto($purchase), __('common::msgs.la_model_retrieved_successfully', [
                'model' => trans_choice('purchase::msgs.label_purchase', 1)
            ]));
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }

    /**
     * @param int $id
     * @param PurchaseRequest $request
     * @return JsonResponse
     */
    public function update(int $id, PurchaseRequest $request): JsonResponse
    {
        try {
            $input = $request->all();

            $purchase = $this->purchaseRepository->find($id);

            if (empty($purchase)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.la_model_not_found', [
                        'model' => trans_choice('purchase::msgs.label_purchase', 1)
                    ])
                ]]);
            }

            $purchase = $this->purchaseRepository->updateEntity($input, $id);

            return $this->sendResponse(new PurchaseDto($purchase), __('common::msgs.la_model_updated_successfully', [
                'model' => trans_choice('purchase::msgs.label_purchase', 1)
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
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $query = Purchase::query();
            $purchase = $query->find($id);

            if (empty($purchase)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.la_model_not_found', [
                        'model' => trans_choice('purchase::msgs.label_purchase', 1)
                    ])
                ]]);
            }

            $movements = Movement::query()->where('purchase_id', '=', $id)->get();

            foreach ($movements as $movement) {
                $isDeleted = $this->destroyMovement($movement->id);
            }

            $query->forceDelete();

            return $this->sendSuccess(__('common::msgs.la_model_deleted_successfully', [
                'model' => trans_choice('purchase::msgs.label_purchase', 1)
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
     */
    public function print(int $id): JsonResponse
    {
        try {
            $purchase = $this->purchaseRepository->find($id);

            if (empty($purchase)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.la_model_not_found', [
                        'model' => trans_choice('purchase::msgs.label_purchase', 1)
                    ])
                ]]);
            }

            $urlFile = $this->purchaseRepository->exportPdf($id);

            return $this->sendResponse($urlFile, __('common::msgs.la_model_pdf_successfully', [
                'model' => trans_choice('purchase::msgs.label_purchase', 1)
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
     */
    public function exportExcel(Request $request): JsonResponse
    {
        $filter = $request->filter ? json_decode($request->filter) : [];
        try {
            $urlFile = $this->purchaseRepository->exportExcel($filter);

            return $this->sendResponse($urlFile, __('common::msgs.la_models_export_successfully', [
                'model' => trans_choice('purchase::msgs.label_purchase', 2)
            ]));
        }  catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }

    /**
     * @param int $id
     * @return JsonResponse
     */
    public function sendToReception(int $id): JsonResponse
    {
        try {
            $purchase = $this->purchaseRepository->find($id);

            if (empty($purchase)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.la_model_not_found', [
                        'model' => trans_choice('purchase::msgs.label_purchase', 1)
                    ])
                ]]);
            }

            $purchase = $this->purchaseRepository->sendToReception($id);

            return $this->sendResponse(new PurchaseDto($purchase), __('purchase::msgs.send_purchase_successfully', [
                'model' => trans_choice('purchase::msgs.label_purchase', 1)
            ]));
        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }

    /**
     * @param int $id
     * @param PurchasePaidRequest $request
     * @return JsonResponse
     */
    public function pay(int $id, PurchasePaidRequest $request): JsonResponse
    {
        try {
            $input = $request->all();

            $purchase = $this->purchaseRepository->find($id);

            if (empty($purchase)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.la_model_not_found', [
                        'model' => trans_choice('purchase::msgs.label_purchase', 1)
                    ])
                ]]);
            }

            $purchase = $this->purchaseRepository->pay($input, $id);

            return $this->sendResponse(new PurchaseDto($purchase), __('purchase::msgs.purchase_paid_successfully', [
                'model' => trans_choice('purchase::msgs.label_purchase', 1)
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
     */
    public function cancel(int $id): JsonResponse
    {
        try {
            $purchase = $this->purchaseRepository->find($id);

            if (empty($purchase)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.la_model_not_found', [
                        'model' => trans_choice('purchase::msgs.label_purchase', 1)
                    ])
                ]]);
            }

            $purchase = $this->purchaseRepository->cancel($id);

            return $this->sendResponse(new PurchaseDto($purchase), __('purchase::msgs.purchase_cancelled_successfully', [
                'model' => trans_choice('purchase::msgs.label_purchase', 1)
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
     * @return bool
     */
    public function destroyMovement($id): bool
    {
        try {
            $movement = Movement::query()->find($id);

            if (empty($movement)) {
                return false;
            }

            $motiveMovement = MotiveMovement::query()->find($movement->motive_movement_id);

            if (empty($motiveMovement)) {
                return false;
            }

            $inventory = Inventory::query()->find($movement->inventory_id);

            if (empty($inventory)) {
                return false;
            }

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

            $movement->delete();

            return true;
        } catch (Exception $exception) {
            return false;
        }
    }
}
