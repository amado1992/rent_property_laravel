<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .text-center {
            text-align: left;
        }

        .concept-line {
            margin-bottom: 4px;
        }

        .separator {
            margin: 8px 0;
            border-top: 1px solid black;
            width: 100%;
        }

        .signatures-container {
            margin-top: 60px;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
        }

        .signature-column {
            width: 100%;
        }

        .company-name {
            text-align: center;
        }

        .signature-line {
            margin-top: 40px;
            border-top: 1px solid black;
            width: 100%;
        }

        .signer-name {
            margin-top: 20px;
            text-align: center;
        }

        .no-contract {
            text-align: right !important;
        }
    </style>
</head>

<body>
<h3 class="no-contract">Contract NO: {{$contract_no}}</h3>
<h3 class="text-center">{{ $title }}</h3>
<table>
    <tr>
        <td><strong>Características departamento</strong></td>
        <td>
            <strong>Dirección:</strong> {{ $property['address'] }}<br>
            <strong>Superficie:</strong> {{ $property['surface'] }} m²<br>
            <strong>Recámaras:</strong> {{ $property['bedroom'] }}<br>
            <strong>Baños:</strong> {{ $property['bathroom'] }}<br>
            <strong>Estacionamiento:</strong> {{ $property['parking'] }}
        </td>
    </tr>
    <tr>
        <td><strong>Periodo de Renta</strong></td>
        <td>{{ $rent_period }}</td>
    </tr>

    <tr>
        <td><strong>GASTOS MENSUALES</strong></td>
        <td>
            <div class="concept-line"><strong>Renta Mensual Departamento:</strong>
                ${{ $monthly_expenses['rental_price'] }}</div>
            <div class="concept-line"><strong>Internet Mensual:</strong> ${{ $monthly_expenses['internet'] }}</div>

            @foreach($monthly_expenses['services'] as $value)
                <div class="concept-line">
                    <strong>{{ $value->product->description }}:</strong> ${{ number_format($value->price, 2) }}
                </div>
            @endforeach

            <div class="concept-line"><strong>Fee MAGNOME {{ $monthly_expenses['percent'] }}
                    :</strong> {{ $monthly_expenses['fee_magnome'] }} </div>

            <div class="separator"></div>
            <div class="concept-line"><strong>Subtotal:</strong> ${{ $monthly_expenses['subtotal'] }}</div>
            <div class="concept-line"><strong>IVA:</strong> ${{ $monthly_expenses['iva'] }}</div>
            <div class="concept-line"><strong>Total:</strong> ${{ $monthly_expenses['total'] }}</div>
        </td>
    </tr>

    <tr>
        <td>
            <strong>GASTO INICIAL Y ÚNICO</strong> <br>
            <strong>Gastos adicionales</strong> <br>
            <strong>(Un solo pago)</strong> <br>
            <strong>(IVA incluido)</strong>
        </td>
        <td>
            <div class="concept-line">Póliza Jurídica: ${{ $initial_expenses['legal_policy'] }}</div>
            <div class="concept-line">Fee MAGNOME {{ $initial_expenses['percent'] }}:
                ${{ $initial_expenses['fee_magnome'] }}</div>

            <div class="separator"></div>
            <div class="concept-line">TOTAL: ${{ $initial_expenses['total'] }}</div>
        </td>
    </tr>

    <tr>
        <td>
            <strong>Depósito en garantía</strong> <br>
            <strong>(Departamento y Muebles)</strong> <br>
        </td>
        <td>
            <div class="concept-line">Depósito en garantía Magnome: ${{ $deposits['magnome'] }}</div>
            <div class="concept-line">Depósito en garantía Propietario: ${{ $deposits['owner'] }}</div>
        </td>
    </tr>

</table>

<div class="signatures-container">
    <table>
        <tr>
            <td>
                <div class="signature-column">
                    <div class="company-name">
                        {{ $companies['company'] }}
                    </div>
                    <div class="signature-line"></div>
                    <div class="signer-name">{{ $companies['yi'] }}</div>
                </div>
            </td>

            <td>
                <div class="signature-column">
                    <div class="company-name">
                        {{ $companies['magnome'] }}
                    </div>
                    <div class="signature-line"></div>
                    <div class="signer-name">
                        {{ $companies['elvira'] }}
                    </div>
                </div>
            </td>
        </tr>
    </table>
</div>
</body>
</html>
