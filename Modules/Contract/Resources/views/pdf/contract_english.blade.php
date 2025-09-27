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

        .note {
            margin-top: 2px !important;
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
        <td><strong>Apartment Details</strong></td>
        <td>
            <strong>Address:</strong> {{ $property['address'] }} <br>
            <strong>Surface:</strong> {{ $property['surface'] }} m² <br>
            <strong>Bedrooms:</strong> {{ $property['bedroom'] }} <br>
            <strong>Bathrooms:</strong> {{ $property['bathroom'] }} <br>
            <strong>Parking lots:</strong> {{ $property['parking'] }} <br>
            <strong>Terrace:</strong> {{ $property['terrace'] }} m² <br>
            <span>
            <strong>
                @if($showElevators)
                    <span>-Elevators</span>
                @endif

                @if($showKitchen)
                    <span>-Integral Kitchen</span>
                @endif

                @if($showKitchen)
                    <span>-Private Security</span>
                @endif

                @if($showPlayground)
                    <span>-Playground Area</span>
                @endif

                @if($showGym)
                    <span>-Gym</span>
                @endif

                @if($showPartyRoom)
                    <span>-Party Room</span> <br>
                @endif

                @if($showMultiPurposeRoom)
                    <span>-Multi-purpose room</span>
                @endif

                @if($showSwimmingPool)
                    <span>-Swimming pool</span>
                @endif

                @if($showNoPets)
                    <span>-No pets</span>
                @endif
            </strong>
            </span>
        </td>
    </tr>
    <tr>
        <td>
            <strong>Rental period of the</strong> <br>
            <strong>apartment</strong>
        </td>
        <td>{{ $rent_period }}</td>
    </tr>

    <tr>
        <td>
            <strong>Monthly payment of the</strong> <br>
            <strong>apartment (VAT included)(MX)</strong>
        </td>
        <td>
            <span>${{ $monthly_expenses['rental_price'] }}</span>
        </td>
    </tr>

    <tr>
        <td>
            <strong>Initial and one-time expense</strong> <br>
            <strong>Additional expenses</strong> <br>
            <strong>(One-time payment)</strong> <br>
            <strong>(VAT included)</strong>
        </td>
        <td>
            <div class="concept-line">Legal Policy: ${{ $initial_expenses['legal_policy'] }}</div>
            <div class="concept-line">Fee MAGNOME {{ $initial_expenses['percent'] }}:
                ${{ $initial_expenses['fee_magnome'] }}</div>

            <div class="separator"></div>
            <div class="concept-line">TOTAL: ${{ $initial_expenses['total'] }}</div>
        </td>
    </tr>

    <tr>
        <td>
            <strong>Deposit costs of the </strong> <br>
            <strong>apartment (VAT included)(MX)</strong>
        </td>
        <td>
            <div class="concept-line">Coldwell Banker´s Deposit: ${{ $deposits['magnome'] }}</div>
            <div class="concept-line">Owner´s Deposit Guarantee: ${{ $deposits['owner'] }}</div>
        </td>
    </tr>

    <tr>
        <td>
            <strong>One-time agency service fee</strong> <br>
            <strong>apartment (VAT included)(MX)</strong>
        </td>
        <td>
            <div class="concept-line">Fee {{ $initial_expenses['percent'] }}</div>
            <div class="concept-line">(Sign Lease Agreement - Month 1) ${{ $initial_expenses['payment_lease_agreement_month_one'] }}</div>
            <div class="concept-line">(Each Month) ${{ $initial_expenses['payment_lease_agreement_each_month'] }}</div>
        </td>
    </tr>
</table>

<div class="note">
    <p>
        {{$note}}
    </p>
</div>

<div class="signatures-container">
    <table>
        <tr>
            <td>
                <div class="signature-column">
                    <div class="company-name">
                        {{ $companies['company'] }}
                    </div>
                    <div class="signature-line"></div>
                </div>
            </td>

            <td>
                <div class="signature-column">
                    <div class="company-name">
                        {{ $companies['magnome'] }}
                    </div>
                    <div class="signature-line"></div>
                    <div class="signer-name">
                        {{ $companies['name'] }}
                    </div>
                </div>
            </td>
        </tr>
    </table>
</div>
</body>
</html>
