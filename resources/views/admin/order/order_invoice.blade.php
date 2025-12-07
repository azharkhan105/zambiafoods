<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $pageTitle ?? '' }}</title>
    <style>
        body {
            font-family: DejaVu Sans;
            font-size: 10px;
            margin: 3mm 20mm 3mm 20mm;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #000;
            padding: 3px;
            text-align: left;
            font-size: 10px;
        }

        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>

@php
    $chunks = array_chunk($orders, 24);
    $total_quantity = 0;
@endphp

@foreach($chunks as $chunkIndex => $chunk)
    @if($chunkIndex > 0)
        <div class="page-break"></div>
    @endif

    <table>
        <thead>
            {{-- @if($chunkIndex === 0) --}}
            <tr valign="top">
                <th colspan="3" style="width: 60%; font-size: 11px;">
                    Party : {{ $chunk[0]['customer_name'] }} <br>
                    {{ $chunk[0]['address'] }} <br>
                    Mob: {{ $chunk[0]['mobile'] }}
                </th>
                <th colspan="2" style="width: 40%; font-size: 11px;">
                    Invoice Number: {{ $chunk[0]['id'] }}<br>
                    Date: {{ date('d-m-Y', strtotime($chunk[0]['order_date'])) }}
                </th>
            </tr>
            {{-- @endif --}}
            <tr>
                <th style="width: 5%;">#</th>
                <th style="width: 40%;">Items</th>
                <th style="width: 10%; text-align:center;">Qty</th>
                <th style="width: 20%;">Rate</th>
                <th style="width: 20%;">Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach($chunk as $key => $o)
                @php $total_quantity += $o['quantity']; @endphp
                <tr>
                    <td>{{ ($chunkIndex * 24) + $key + 1 }}</td>
                    <td>{{ $o['product_name'] .' ( '. $o['packing_style'] .' )' }}</td>
                    <td style="text-align:center;">{{ $o['quantity'] }}</td>
                    <td>₹{{ number_format($o['order_price'], 2) }}</td>
                    <td>₹{{ number_format($o['order_price'] * $o['quantity'], 2) }}</td>
                </tr>
            @endforeach

            {{-- Totals only on last page --}}
            @if($loop->last && $chunkIndex === count($chunks) - 1)
                <tr>
                    <th rowspan="{{ $orders[0]['discount']>0 ? 3 : 2 }}" colspan="3"></th>
                    <th>Total Amount</th>
                    <th>₹{{ number_format($orders[0]['total_amount'], 2) }}</th>
                </tr>
                @if($orders[0]['discount'] > 0)
                <tr>
                    <th>Discount</th>
                    <th>₹{{ number_format($orders[0]['discount'], 2) }}</th>
                </tr>
                @endif
                <tr>
                    <th>Old Balance</th>
                    <th>₹{{ number_format($orders[0]['old_balance'], 2) }}</th>
                </tr>
                <tr>
                    <th colspan="3" style="text-align: right;">{{ number_format($total_quantity) }}</th>
                    <th>Final Amount</th>
                    <th>₹{{ number_format($orders[0]['final_amount'], 2) }}</th>
                </tr>
            @endif
        </tbody>
    </table>
@endforeach

<p style="text-align: right;">ZAMBIA FOODS</p>

</body>
</html>
