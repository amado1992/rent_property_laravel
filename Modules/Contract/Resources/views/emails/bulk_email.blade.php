<!DOCTYPE html>
<html>
<head>
    <title>{{ $data['subject'] ?? 'Recibo de Pago' }}</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; line-height: 1.5; }
        .container { width: 80%; margin: 20px auto; border: 1px solid #ccc; padding: 20px; }
        .header { text-align: center; margin-bottom: 20px; }
        .details { margin-bottom: 20px; }
        .property-info strong, .payment-info strong { font-weight: bold; display: inline-block; width: 150px; }
        .total { text-align: right; font-size: 1.2em; margin-top: 20px; border-top: 1px solid #ccc; padding-top: 10px; }
        .footer { text-align: center; margin-top: 30px; font-size: 0.9em; color: #777; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>Recibo de pago</h2>
        @if (isset($data['company_name']))
            <p>{{ $data['company_name'] }}</p>
        @endif
        @if (isset($data['receipt_number']))
            <p><strong>Recibo No:</strong> {{ $data['receipt_number'] }}</p>
        @endif
        <p><strong>Inicio de vencimiento:</strong> {{ $data['expiration_start_date'] ?? date('Y-m-d') }}</p>
        <p><strong>Fin de vencimiento:</strong> {{ $data['expiration_end_date'] ?? date('Y-m-d') }}</p>
    </div>

    <div class="details property-info">
        <h3>Información de la propiedad</h3>
        <p><strong>Dirección:</strong> {{ $data['property_address'] ?? 'N/A' }}</p>
        @if (isset($data['property_identifier']))
            <p><strong>Identificador:</strong> {{ $data['property_identifier'] }}</p>
        @endif
        @if (isset($data['tenant_name']))
            <p><strong>Inquilino:</strong> {{ $data['tenant_name'] }}</p>
        @endif
    </div>

    <div class="details payment-info">
        <h3>Detalles del pago</h3>
        <p><strong>Concepto:</strong> {{ $data['payment_concept'] ?? 'Pago de alquiler' }}</p>
        <p><strong>Período Cubierto:</strong> {{ $data['payment_period'] ?? 'N/A' }}</p>
        <p><strong>Método de Pago:</strong> {{ $data['payment_method'] ?? 'N/A' }}</p>
    </div>

    <div>
        <h3>Monto del pago</h3>
        <div class="total">
            <strong>Total Pagado:</strong> ${{ $data['total_amount'] ?? '0.00' }}
        </div>
    </div>

    <div class="footer">
        @if (isset($data['thank_you_message']))
            <p>{{ $data['thank_you_message'] ?? 'Gracias por su pago.' }}</p>
        @else
            <p>Gracias por su pago.</p>
        @endif
        @if (isset($data['contact_email']))
            <p>Para cualquier consulta, contáctenos a: {{ $data['contact_email'] }}</p>
        @endif
        @if (isset($data['website']))
            <p><a href="{{ $data['website'] }}">{{ $data['website'] }}</a></p>
        @endif
    </div>
</div>
</body>
</html>
