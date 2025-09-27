<?php

namespace Modules\Contract\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Exception;
use Illuminate\Http\Request;
use Modules\Common\Http\Controllers\Api\CommonController;
use Modules\Contract\Dtos\ContractDto;
use Modules\Contract\Models\Contract;
use Modules\Contract\Repositories\ContractRepository;

class PdfContractController extends CommonController
{
    /**
     * @var ContractRepository
     */
    private $repository;

    public function __construct(ContractRepository $repository)
    {
        $this->repository = $repository;
    }

    public function generateContractPdf(Request $request)
    {
        try {
            $contractId = $request->query('contractId');
            $name = $request->query('name');
            $contract = Contract::query()->find($contractId);

            if (empty($contract)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.el_model_not_found', [
                        'model' => trans_choice('contract::msgs.label_contract', 1)
                    ])
                ]]);
            }

            $result = new ContractDto($contract);

            if ($result->template == 'ENGLISH') {
                $data = [
                    'title' => $result->use_custom_folio ? $result->custom_folio : "Annex $result->folio",
                    'note' => $result->note,
                    'contract_no' => $result->contract_no,
                    'showElevators' => $result->property->elevators,
                    'showKitchen' => $result->property->integral_kitchen,
                    'showSecurity' => $result->property->security,
                    'showPlayground' => $result->property->playground_area,
                    'showGym' => $result->property->gym,
                    'showPartyRoom' => $result->property->party_room,
                    'showMultiPurposeRoom' => $result->property->multi_purpose_room,
                    'showSwimmingPool' => $result->property->swimming_pool,
                    'showNoPets' => $result->property->no_pets,

                    'property' => [
                        'address' => $result->property->inline_address,
                        'surface' => $result->property->total_surface,
                        'bedroom' => $result->property->bedroom,
                        'bathroom' => $result->property->bathroom,
                        'parking' => $result->property->parking,
                        'terrace' => $result->property->terrace
                    ],
                    'rent_period' => $result->lease_period,
                    'monthly_expenses' => [
                        'services' => $result->products,
                        'rental_price' => $result->rental_price_vat_included,
                        'internet' => $result->internet,
                        'fee_magnome' => $result->fee,
                        'subtotal' => $result->subtotal_monthly_expense_without_tax,
                        'iva' => $result->total_tax,
                        'total' => $result->total_monthly_expense,
                        'percent' => $result->percent . '%'
                    ],
                    'initial_expenses' => [
                        'legal_policy' => $result->legal_policy_vat_included,
                        'fee_magnome' => $result->fee_onetime,
                        'total' => $result->total_initial_onetime_expense,
                        'percent' => $result->percent . '%',
                        'payment_lease_agreement_each_month' => $result->payment_lease_agreement_each_month,
                        'payment_lease_agreement_month_one' => $result->payment_lease_agreement_month_one
                    ],
                    'deposits' => [
                        'magnome' => $result->guarantee_deposit_vat_included,
                        'owner' => $result->guarantee_deposit_proprietary_vat_included,
                    ],
                    'companies' => [
                        'company' =>!empty($result->company) ? $result->company->name . ' ' . '"THE COMPANY"' : '"THE COMPANY"',
                        'magnome' => 'MAGNOME "THE PROFESIONAL"',
                        'name' => 'ELVIRA GUADALUPE ESPINOSA BRACHO',
                    ],
                ];

                $pdf = PDF::loadView('contract::pdf.contract_english', $data);

                return $pdf->download($name);
            }

            $data = [
                'title' => $result->use_custom_folio ? $result->custom_folio : "Anexo $result->folio",
                'contract_no' => $result->contract_no,
                'property' => [
                    'address' => $result->property->inline_address,
                    'surface' => $result->property->total_surface,
                    'bedroom' => $result->property->bedroom,
                    'bathroom' => $result->property->bathroom,
                    'parking' => $result->property->parking,
                ],
                'rent_period' => $result->lease_period,
                'monthly_expenses' => [
                    'services' => $result->products,
                    'rental_price' => $result->rental_price,
                    'internet' => $result->internet,
                    'fee_magnome' => $result->fee,
                    'subtotal' => $result->subtotal_monthly_expense_without_tax,
                    'iva' => $result->total_tax,
                    'total' => $result->total_monthly_expense,
                    'percent' => $result->percent . '%'
                ],
                'initial_expenses' => [
                    'legal_policy' => $result->legal_policy,
                    'fee_magnome' => $result->fee_onetime,
                    'total' => $result->total_initial_onetime_expense,
                    'percent' => $result->percent . '%',
                    'payment_lease_agreement_each_month' => $result->payment_lease_agreement_each_month,
                    'payment_lease_agreement_month_one' => $result->payment_lease_agreement_month_one,
                ],
                'deposits' => [
                    'magnome' => $result->guarantee_deposit,
                    'owner' => $result->guarantee_deposit_proprietary,
                ],
                'companies' => [
                    'company' => !empty($result->company) ? $result->company->name . ' DELIVERY SERVICES MEXICO S. DE R.L. DE C.V.' : 'THE COMPANY' . ' DELIVERY SERVICES MEXICO S. DE R.L. DE C.V.',
                    'yi' => 'TIAN YI',
                    'magnome' => 'MAGNOME SA DE CV',
                    'elvira' => 'ELVIRA GUADALUPE ESPINOSA BRACHO',
                ],
            ];

            $pdf = PDF::loadView('contract::pdf.contract', $data);

            return $pdf->download($name);

        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }
}
