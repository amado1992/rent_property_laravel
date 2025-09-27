<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $subject ?? 'Comprobante de Pago' }}</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 14px;
            line-height: 1.5;
            color: #333;
        }

        .container {
            width: 80%;
            margin: 20px auto;
            border: 1px solid #ddd;
            padding: 20px;
        }

        .header {
            display: flex;
            justify-content: flex-start;
            margin-bottom: 20px;
        }

        .logo {
            max-width: 100px;
            height: auto;
        }

        .title {
            font-size: 1.5em;
            margin-top: 10px;
            margin-left: 20px;
            font-weight: bold;
        }

        .info-section {
            margin-bottom: 15px;
        }

        .info-title {
            font-size: 0.9em;
            color: #777;
            margin-bottom: 5px;
        }

        .info-value {
            font-weight: bold;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .table th, .table td {
            padding: 10px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        .table th {
            font-weight: bold;
            color: #555;
        }

        .total-row {
            font-weight: bold;
        }

        .total-amount {
            text-align: right;
        }

        .footer {
            text-align: right;
            font-size: 0.8em;
            color: #999;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <div style="font-size: 2em; color: #7a1fa2; font-weight: bold;">MAGNO</div>
        <div class="title">Comprobante de pago de renta</div>
    </div>

    <div class="info-section">
        <div class="info-title">Inmueble</div>
        <div class="info-value">{{ $property_address ?? 'N/A' }}</div>
    </div>

    <div class="info-section">
        <div class="info-title">Propietario</div>
        <div class="info-value">{{ $owner_name ?? 'N/A' }}</div>
    </div>

    <div class="info-section">
        <div class="info-title">Cliente</div>
        <div class="info-value">{{ $tenant_name ?? 'N/A' }}</div>
    </div>

    <table class="table">
        <thead>
        <tr>
            <th>Concepto</th>
            <th style="text-align: right;">Cantidad</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td>{{ $payment_concept_period ?? 'N/A' }}:
                @if (isset($payment_period_start) && isset($payment_period_end))
                    <br>{{ $payment_period_start }} a {{ $payment_period_end }}
                @endif
            </td>
            <td style="text-align: right;">{{ $rent_amount_formatted ?? '$0.00 MXN' }}</td>
        </tr>
        </tbody>
    </table>

    <div class="footer">
        {{ $payment_date_formatted ?? \Carbon\Carbon::now()->format('d/m/Y, H:iA') }}
    </div>
</div>
</body>
</html>
