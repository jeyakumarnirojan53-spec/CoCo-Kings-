
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Receipt #{{ $sale->invoice_no }}</title>

    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            width: 320px;
            margin: 10px auto;
            font-size: 12px;
            color: #000;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .bold {
            font-weight: bold;
        }

        .logo-text {
            font-size: 16px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        hr {
            border: 0;
            border-top: 1px dashed #444;
            margin: 8px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td, th {
            padding: 4px 0;
        }

        th {
            border-bottom: 1px dashed #444;
            font-size: 11px;
        }

        .row-flex {
            display: flex;
            justify-content: space-between;
            margin: 3px 0;
        }

        /* Action Buttons */
        .receipt-actions {
            display: flex;
            gap: 8px;
            margin-top: 15px;
        }

        .btn-print,
        .btn-cancel {
            flex: 1;
            padding: 10px;
            font-family: Arial, sans-serif;
            font-size: 13px;
            font-weight: bold;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .btn-print {
            background: #07152B;
            color: #D4AF37;
        }

        .btn-cancel {
            background: #ca3116;
            color: white;
        }

        .btn-print:hover {
            background: #12294A;
        }

        .btn-cancel:hover {
            background: #b44f36;
        }

        @media print {
            body {
                margin: 0;
            }

            .receipt-actions {
                display: none !important;
            }
        }
    </style>
</head>

<body onload="window.print()">

    <!-- Shop Header -->
    <div class="text-center">

        <div class="logo-text">
            ⚜ {{ strtoupper(\App\Models\Setting::get('shop_name', 'Coco Kings')) }} ⚜
        </div>

        <p style="margin:2px 0;">
            {{ \App\Models\Setting::get('address', 'No. 10, KKS Road, Chunnakam, Jaffna.') }}
        </p>

        <p style="margin:2px 0;">
            Tel: {{ \App\Models\Setting::get('phone', '076 296 3792 ') }}
        </p>

    </div>

    <hr>

    <!-- Invoice Details -->
    <div class="row-flex">
        <span>Invoice No:</span>
        <span class="bold">{{ $sale->invoice_no }}</span>
    </div>

    <div class="row-flex">
        <span>Date:</span>
        <span>{{ $sale->created_at->format('d/m/Y h:i A') }}</span>
    </div>

    <div class="row-flex">
        <span>Customer:</span>
        <span>{{ $sale->customer->name ?? 'Walk-in Customer' }}</span>
    </div>

    <div class="row-flex">
        <span>Cashier:</span>
        <span>{{ $sale->user->name ?? 'Staff' }}</span>
    </div>

    <hr>

    <!-- Items -->
    <table>

        <thead>
            <tr>
                <th align="left">ITEM</th>
                <th class="text-center">QTY</th>
                <th class="text-right">PRICE</th>
                <th class="text-right">TOTAL</th>
            </tr>
        </thead>

        <tbody>

            @foreach($sale->items as $item)

                <tr>
                    <td colspan="4" class="bold" style="padding-top:4px;">
                        {{ $item->name }}
                    </td>
                </tr>

                <tr>
                    <td></td>

                    <td class="text-center">
                        {{ $item->qty }}
                    </td>

                    <td class="text-right">
                        {{ number_format($item->price, 2) }}
                    </td>

                    <td class="text-right bold">
                        {{ number_format($item->total, 2) }}
                    </td>
                </tr>

            @endforeach

        </tbody>

    </table>

    <hr>

    <!-- Totals -->
    <div class="row-flex">
        <span>Subtotal:</span>
        <span>Rs. {{ number_format($sale->subtotal, 2) }}</span>
    </div>

    @if($sale->discount > 0)

        <div class="row-flex">
            <span>Discount:</span>
            <span>- Rs. {{ number_format($sale->discount, 2) }}</span>
        </div>

    @endif

    @if($sale->tax > 0)

        <div class="row-flex">
            <span>Tax:</span>
            <span>+ Rs. {{ number_format($sale->tax, 2) }}</span>
        </div>

    @endif

    <div class="row-flex bold" style="font-size:14px; margin-top:4px;">
        <span>NET TOTAL:</span>
        <span>Rs. {{ number_format($sale->total, 2) }}</span>
    </div>

    <div class="row-flex">
        <span>Payment Method:</span>
        <span>{{ strtoupper($sale->payment_method) }}</span>
    </div>

    <hr>

    <!-- Footer -->
    <div class="text-center" style="margin-top:10px;">

        <p>
            {{ \App\Models\Setting::get('receipt_footer', 'Thank you for shopping with us! Visit again.') }}
        </p>

        <p style="font-size:10px; color:#666; margin-top:4px;">
            Software by Coco Kings POS Chunnakam
        </p>

    </div>

    <!-- Action Buttons -->
    <div class="receipt-actions">

        <button class="btn-print" onclick="window.print()">
            Print Thermal Receipt
        </button>

        <button class="btn-cancel" onclick="cancelReceipt()">
            Cancel
        </button>

    </div>

    <script>
        function cancelReceipt() {
            window.close();
        }
    </script>

</body>
</html>
