<?php

use Illuminate\Support\Facades\Http;
use Modules\Expense\Models\CurrencyExchangeRate;

if (!function_exists('buildFilterQuery')) {
    /**
     * Build a query based in the params send from the view.
     *
     * @param mixed $filters
     * @param Illuminate\Database\Query $query
     * @return Illuminate\Database\Query
     */
    function buildFilterQuery($filters, $query, $orderBy = 'id', $direction = 'asc')
    {
        if (is_array($filters)) {
            foreach ($filters as $field => $val) {

                /*
                 * pitfall for raw query
                 */
                if (is_array($val)) {
                    list($field, $operator, $value) = $val;
                } elseif (is_object($val)) {
                    $field = $val->field;
                    $operator = $val->operator;
                    $value = $val->value;
                }

                /*
                 * pitfall for operator
                 */
                switch ($operator) {
                    case 'is_null':
                        $query->whereNull($field);
                        break;
                    case 'not_null':
                        $query->whereNotNull($field);
                        break;
                    case 'in':
                        $query->whereIn($field, $value);
                        break;
                    case 'not_in':
                        $query->whereNotIn($field, $value);
                        break;
                    case 'between':
                        $query->whereBetween($field, $value);
                        break;
                    case 'like':
                        $query->where($field, 'like', "%$value%");
                        break;
                    default:
                        $query = $query->where($field, $operator, $value);
                        break;
                }
            }
        }

        $query->orderBy($orderBy, $direction);

        return $query;
    }
}

/**
 * @param $field
 * @param $filter
 * @param $value
 * @return bool
 */
function existFieldInFilter($field, $filter, &$value)
{
    foreach ($filter as $filterField => $val) {
        if (is_array($val)) {
            if (array_key_exists('field', $val)) {
                if ($val['field'] == $field) {
                    $value = $val['value'];
                    return true;
                }
            } else {
                if ($val[0] == $field) {
                    $value = $val[2];
                    return true;
                }
            }
        } elseif (is_object($val)) {
            if ($val->field == $field) {
                $value = $val->value;
                return true;
            }
        }
    }

    $value = false;
    return false;
}

/**
 * @param $field
 * @param $filter
 * @param $value
 * @return bool
 */
function updateFieldInFilter($field, &$filter, $value)
{
    foreach ($filter as $filterField => &$val) {
        if (is_array($val)) {

            if (array_key_exists('field', $val)) {
                if ($val['field'] == $field) {
                    $val['value'] = $value;
                    return true;
                }
            } else {
                if ($val[0] == $field) {
                    $val[2] = $value;
                }
            }
        } elseif (is_object($val)) {
            if ($val->field == $field) {
                $val->value = $value;
            }
        }
    }
}

function extractValidationDataFromFilter($rulesFields, $filter)
{
    if (!is_array($filter)) {
        $filter = [];
    }

    $validationData = [];
    foreach ($rulesFields as $rField) {
        $existFieldInFilter = existFieldInFilter($rField, $filter, $value);
        if ($existFieldInFilter) {
            $validationData[$rField] = $value;
        }
    }

    return $validationData;
}

function objectToArray($d)
{
    if (is_object($d)) {
        // Gets the properties of the given object
        // with get_object_vars function
        $d = get_object_vars($d);
    }

    if (is_array($d)) {
        /*
        * Return array converted to object
        * Using __FUNCTION__ (Magic constant)
        * for recursive call
        */
        return array_map(__FUNCTION__, $d);
    } else {
        // Return array
        return $d;
    }
}

function arrayToObject($d)
{
    if (is_array($d)) {
        /*
        * Return array converted to object
        * Using __FUNCTION__ (Magic constant)
        * for recursive call
        */
        return (object)array_map(__FUNCTION__, $d);
    } else {
        // Return object
        return $d;
    }
}

function createUniqueCode($start, $id, $size = 6): string
{
    $length = strlen($id . "");
    $code = "";
    for ($i = 0; $i < $size - $length; $i++) {
        $code = "0" . $code;
    }
    $code .= $id;
    $code = $start . "-" . $code;
    return $code;
}

function createFolioContract($id, $folio, $will_renew): string
{
    if ($will_renew) {
        $result = explode('.', $folio);
        $next = (int)$result[1] + 1;
        return $id . "." . $next;
    }

    return $id . ".0";
}

function createUniqueCodeUbication($id, $size = 6): string
{
    $length = strlen($id . "");
    $code = "";
    for ($i = 0; $i < $size - $length; $i++) {
        $code = "0" . $code;
    }
    $code .= $id;
    return $code;
}

function getProductCategories(): array
{
    return [
        ['id' => 'MERCANCIAS', 'name' => 'Mercancias'],
        ['id' => 'IMPORTES', 'name' => 'Importes'],
        ['id' => 'ABONOS', 'name' => 'Abonos'],
        ['id' => 'GASTOS_SALIDA', 'name' => 'Gastos de Salida'],
        ['id' => 'GASTOS_LIQUIDACION', 'name' => 'Gastos de Liquidación'],
        ['id' => 'OTROS', 'name' => 'Otros']
    ];
}

function getColors(): array
{
    return [
        ['id' => 'BLANCO', 'name' => 'Blanco'],
        ['id' => 'NEGRO', 'name' => 'Negro'],
        ['id' => 'AZUL', 'name' => 'Azul'],
        ['id' => 'Verde', 'name' => 'Verde']
    ];
}

function getTruckPermissions(): array
{
    return [
        ['id' => 'A', 'name' => 'A'],
        ['id' => 'B', 'name' => 'B'],
        ['id' => 'C', 'name' => 'C']
    ];
}

function getMerchandiseStatus(): array
{
    return [
        ['id' => 'EN_BODEGA', 'name' => 'En Bodega'],
        ['id' => 'EN_RUTA', 'name' => 'En Ruta'],
        ['id' => 'EN_DESTINO', 'name' => 'En Destino'],
        ['id' => 'ENTREGADA', 'name' => 'Entregada'],
        ['id' => 'CANCELADA', 'name' => 'Cancelada']
    ];
}

function getPaymentTypes(): array
{
    return [
        ['id' => 'COBRAR_CONTRA_ENTREGA', 'name' => 'Cobrar Contra Entrega'],
        ['id' => 'CONTADO', 'name' => 'Contado'],
        ['id' => 'CRÉDITO_REMITENTE', 'name' => 'Crédito Remitente'],
        ['id' => 'CRÉDITO_DESTINATARIO', 'name' => 'Crédito Destinatario']
    ];
}

function getPaymentTypeName($id): ?string
{
    $payment_types = getPaymentTypes();
    foreach ($payment_types as $payment_type) {
        if ($payment_type['id'] == $id) {
            return $payment_type['name'];
        }
    }
    return null;
}

function getTypesTravel(): array
{
    return [
        ['id' => 'REPARTO', 'name' => 'Reparto'],
        ['id' => 'COMPLETO', 'name' => 'Completo'],
        ['id' => 'MIXTO', 'name' => 'Mixto']
    ];
}

function getTypeTravelName($id): ?string
{
    $type_travels = getTypesTravel();
    foreach ($type_travels as $type_travel) {
        if ($type_travel['id'] == $id) {
            return $type_travel['name'];
        }
    }
    return null;
}

function getPaymentConditions(): array
{
    return [
        ['id' => 'CONTADO', 'name' => 'Contado'],
        ['id' => 'CRÉDITO', 'name' => 'Crédito'],
        ['id' => 'NO_APLICA', 'name' => 'No Aplica'],
        ['id' => 'OTRO', 'name' => 'Otro']
    ];
}

function getPaymentConditionName($id): ?string
{
    $payment_conditions = getPaymentConditions();
    foreach ($payment_conditions as $payment_condition) {
        if ($payment_condition['id'] == $id) {
            return $payment_condition['name'];
        }
    }
    return null;
}

function getPaymentCreditStatus(): array
{
    return [
        ['id' => 'PENDIENTE', 'name' => 'Pendiente'],
        ['id' => 'REVISIÓN', 'name' => 'Revisión'],
        ['id' => 'PAGO_EN_CAJA', 'name' => 'Pago en Caja'],
        ['id' => 'PAGO_EN_DESTINO', 'name' => 'Pago en Destino'],
        ['id' => 'PARCIAL', 'name' => 'Parcial'],
        ['id' => 'PAGADA', 'name' => 'Pagada'],
        ['id' => 'CANCELADA', 'name' => 'Cancelada']
    ];
}

function getPaymentCreditStatusName($id): ?string
{
    $payment_credit_status = getPaymentCreditStatus();
    foreach ($payment_credit_status as $status) {
        if ($status['id'] == $id) {
            return $status['name'];
        }
    }
    return null;
}

function getLiquidationStatus(): array
{
    return [
        ['id' => 'EN_PROCESO', 'name' => 'En Proceso'],
        ['id' => 'TERMINADA', 'name' => 'Terminada'],
        ['id' => 'PARCIAL', 'name' => 'Parcial'],
        ['id' => 'PAGADA', 'name' => 'Pagada']
    ];
}

function getLiquidationName($id): ?string
{
    $liquidation_status = getLiquidationStatus();
    foreach ($liquidation_status as $status) {
        if ($status['id'] == $id) {
            return $status['name'];
        }
    }
    return null;
}

function getBankTypes(): array
{
    return [
        ['id' => 'ABONO', 'name' => 'Abono'],
        ['id' => 'CARGO', 'name' => 'Cargo']
    ];
}

function getBankName($id): ?string
{
    $bank_types = getBankTypes();
    foreach ($bank_types as $type) {
        if ($type['id'] == $id) {
            return $type['name'];
        }
    }
    return null;
}

function getTicketTypes(): array
{
    return [
        ['id' => 'COMPRA', 'name' => 'Compra'],
        ['id' => 'INSUMOS SERVICIOS', 'name' => 'Insumos Servicios'],
        ['id' => 'OTROS', 'name' => 'Otros']
    ];
}

function getCurrencies(): array
{
    return [
        ['id' => 'PESOS_MXN', 'name' => 'Pesos MXN'],
        ['id' => 'DOLARES', 'name' => 'Dolares']
    ];
}

function getPaymentWays(): array
{
    return [
        ['id' => 'CONTADO', 'name' => 'Contado'],
        ['id' => 'CRÉDITO', 'name' => 'Crédito']
    ];
}

function typeTemplate(): array
{
    return [
        ['id' => 'ENGLISH', 'name' => 'Inglés'],
        ['id' => 'SPANISH', 'name' => 'Español']
    ];
}

function note(): string
{
    return "The Exchange Rate will be according to the day before the invoice date as indicated in BANXICO. Due to contract renewal, the following items: Coldwell Banker's Deposit Guarantee and Owner's Deposit Guarantee, that were paid in Annex named Annex_Old, will remain in force for this new Annex named Annex_New So the parties will continue keeping the deposits.";
}

/**
 * (MXN → USD)
 * USD = MXN ÷ (Tipo de cambio actual)
 * Si tienes 1,000 MXN y el tipo de cambio es 1 USD = 18.50 MXN:
 * USD = 1,000 ÷ 18.50 ≈ 54.05 USD
 */
function fetchUsdRate()
{
    // Hacer la solicitud a Frankfurter.app (sin API key)
    $response = Http::get('https://api.frankfurter.app/latest?from=USD&to=MXN');

    // Decodificar la respuesta JSON
    $data = $response->json();

    CurrencyExchangeRate::updateOrCreate(
        ['base_currency' => 'USD', 'target_currency' => 'MXN', 'date' => now()->format('Y-m-d')],
        ['rate' => $data['rates']['MXN']]
    );
}

/**
 * Info in upload file
 */
function infoFile(): array
{
    return [
        ['max_sum_size_file_mb' => 200],
        ['max_sum_size_img_mb' => 10],
        ['max_count_file' => 20],
        ['max_count_img' => 5]
    ];
}

function buildFilterQueryCustom($filters, $query)
{
    if (is_array($filters)) {
        foreach ($filters as $field => $val) {

            /*
             * pitfall for raw query
             */
            if (is_array($val)) {
                list($field, $operator, $value) = $val;
            } elseif (is_object($val)) {
                $field = $val->field;
                $operator = $val->operator;
                $value = $val->value;
            }

            /*
             * pitfall for operator
             */
            switch ($operator) {
                case 'is_null':
                    $query->whereNull($field);
                    break;
                case 'not_null':
                    $query->whereNotNull($field);
                    break;
                case 'in':
                    $query->whereIn($field, $value);
                    break;
                case 'not_in':
                    $query->whereNotIn($field, $value);
                    break;
                case 'between':
                    $query->whereBetween($field, $value);
                    break;
                case 'like':
                    $query->where($field, 'like', "%$value%");
                    break;
                default:
                    $query = $query->where($field, $operator, $value);
                    break;
            }
        }
    }

    return $query;
}
