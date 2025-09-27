<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Reporte de Inventario</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .company-name {
            font-size: 18px;
            font-weight: bold;
            color: #2c3e50;
        }

        .user-info {
            margin-top: 10px;
            font-size: 14px;
        }

        .report-title {
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            margin: 25px 0;
            color: #00b051;
        }

        .section {
            margin-bottom: 15px;
        }

        .section-title {
            font-weight: bold;
            border-bottom: 2px solid #00b051;
            padding-bottom: 5px;
            margin-bottom: 10px;
            color: #00b051;
        }

        .detail-row {
            display: flex;
            margin-bottom: 8px;
        }

        .detail-label {
            font-weight: bold;
            width: 180px;
        }

        .highlight {
            background-color: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
        }

        /* ... (tus estilos actuales) ... */
        .logo {
            text-align: center;
            margin-bottom: 15px;
        }

        .logo img {
            max-height: 80px; /* Ajusta según necesites */
        }

        .tabla-sin-bordes {
            width: 100%;
            border-collapse: collapse; /* Elimina espacios entre celdas */
            font-family: Arial, sans-serif;
        }

        .tabla-sin-bordes th,
        .tabla-sin-bordes td {
            padding: 12px 15px;
            text-align: left;
            border: none; /* Elimina bordes */
        }

        /* Efecto hover para mejorar legibilidad */
        .tabla-sin-bordes tr:hover {
            background-color: #f8f9fa;
        }

        /* Encabezados con estilo sutil */
        .tabla-sin-bordes th {
            background-color: #00b051;
            color: white;
            font-weight: normal;
        }

        /* Separación visual entre filas */
        .tabla-sin-bordes tr:not(:last-child) {
            border-bottom: 1px solid #e0e0e0; /* Línea sutil (opcional) */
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

        table thead th {
            background-color: #00b051; /* Verde corporativo */
            color: white; /* Texto blanco */
            padding: 8px;
            text-align: left;
            font-weight: bold;
        }

        .table-header {
            width: 100%;
            border-collapse: collapse; /* Elimina espacios entre celdas */
        }

        .table-header td {
            vertical-align: center;
            padding: 5px 10px; /* Espaciado interno */
            border: 1px solid transparent;
        }

        .name {
            font-weight: bold;
            font-size: 16px;
        }

        p {
            margin: 5px 0; /* Espaciado entre líneas */
        }

        .line {
            margin-top: 0;
            margin-bottom: 10px;
            border-top: 1px solid #00b051;
            width: 100%;
        }

        .title {
            text-align: center;
            font-weight: bold;
            font-size: 24px;
            color: #00b051;
            margin-top: 50px;
        }
    </style>
</head>
<body>

<table class="table-header">
    <tr>
        <td>
            <img src="{{ public_path("images/logo.png") }}" alt="" style="width: 150px; height: 100px;">
        </td>

        <td>
            <p class="name">{{ $company_name}}</p>
            <p>{{ $email }}</p>
            <p>{{ $cellphone }}</p>
            <p>{{ $address }}</p>
        </td>

        <td>
            <div class="title">MOVIMIENTOS EN INVENTARIO</div>
        </td>
    </tr>
</table>

<!-- Datos Generales -->
@if($id > 0)
    <div class="section">
        <div class="section-title">Datos generales del inventario</div>

        <table class="tabla-sin-bordes">
            <tbody>
            <tr>
                <td>
                    <div class="detail-label">Folio inventario</div>
                    <div>{{ $folio }}</div>
                </td>

                <td>
                    <div class="detail-label">Nombre producto</div>
                    <div>{{ $productName }}</div>
                </td>

                <td>
                    <div class="detail-label">Descripción producto</div>
                    <div>{{ $productDescription }}</div>
                </td>
            </tr>

            <tr>
                <td>
                    <div class="detail-label">Número producto</div>
                    <div>{{ $productNumber }}</div>
                </td>

                <td>
                    <div class="detail-label">Precio</div>
                    <div>${{ number_format($price, 2) }}</div>
                </td>

                <td>
                    <div class="detail-label">Cantidad</div>
                    <div>{{ $quantity }}</div>
                </td>
            </tr>

            <tr>
                <td>
                    <div class="detail-label">Sucursal</div>
                    <div>{{ $sucursal_name }}</div>
                </td>

                <td>
                    <div class="detail-label">Fecha</div>
                    <div>{{ $date }}</div>
                </td>
            </tr>
            </tbody>
        </table>
    </div>
@endif
<!-- Datos Generales -->
<div class="section">
    <div
        class="section-title">{{$id > 0 ? 'Movimientos del producto en el inventario' : 'Todos los movimientos en el inventario'}}</div>
    <!-- Tabla de movimientos -->
    <table class="section-margin">
        <thead>
        <tr>
            @if($id == 0)
                <th>Inventario</th>
            @endif

            <th>Folio</th>
            <th>Fecha</th>
            <th>Cantidad</th>
            <!--<th>Operación</th>-->
            <th>Total</th>
            <th>Motivo</th>
            <th>Observación</th>
            <th>Usuario</th>
        </tr>
        </thead>
        <tbody>
        @foreach($movements as $item)
            <tr>
                @if($id == 0)
                    <td>{{ $item['folio'] }}-{{$item['product_name']}}</td>
                @endif
                <td>{{ $item['movement_number'] }}</td>
                <td>{{ $item['movement_date'] }}</td>
                <td>{{ $item['movement_amount'] }}</td>
                <!--<td>{{ ($item['motive_operation'] === 'SUM') ? 'Adición' : (($item['motive_operation'] === 'SUBTRACTION') ? 'Disminución' : 'Ajuste') }}: {{ $item['movement_observation'] }}</td>-->
                <td>{{ $item['movement_balance'] }}</td>
                <td>{{ $item['motive_name'] }}</td>
                <td>{{ $item['movement_observation'] }}</td>
                <td>{{ $item['user_name'] }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
</body>
</html>
