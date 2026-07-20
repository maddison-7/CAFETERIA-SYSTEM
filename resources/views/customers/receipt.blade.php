<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cafeteria Receipt #{{ $order->id }}</title>
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            background: #fff8ed;
            color: #172026;
            font-family: Arial, Helvetica, sans-serif;
        }
        .ticket {
            width: min(420px, calc(100% - 32px));
            background: #ffffff;
            border: 1px solid #e7dac7;
            border-radius: 16px;
            box-shadow: 0 22px 70px rgba(23, 32, 38, .12);
            overflow: hidden;
        }
        .header {
            padding: 24px;
            color: #ffffff;
            background: linear-gradient(135deg, #0f766e, #172026);
        }
        .header h1 {
            margin: 8px 0 4px;
            font-size: 28px;
        }
        .header p,
        .muted {
            color: #6b7280;
        }
        .header p {
            margin: 0;
            color: rgba(255,255,255,.78);
        }
        .body {
            padding: 24px;
        }
        .badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 999px;
            background: #dcfce7;
            color: #166534;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
        }
        .row {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            padding: 10px 0;
            border-bottom: 1px dashed #e7dac7;
        }
        .row:last-child {
            border-bottom: 0;
        }
        .items {
            margin-top: 18px;
        }
        .total {
            margin-top: 18px;
            padding: 16px;
            border-radius: 12px;
            background: #172026;
            color: #ffffff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 18px;
            font-weight: 800;
        }
        .qr {
            margin-top: 22px;
            text-align: center;
        }
        .qr img {
            width: 180px;
            height: 180px;
            border: 10px solid #fff8ed;
            border-radius: 12px;
        }
        .footer {
            padding: 16px 24px 24px;
            text-align: center;
            font-size: 12px;
            color: #6b7280;
        }
        @media print {
            body {
                background: #ffffff;
            }
            .ticket {
                box-shadow: none;
            }
        }
    </style>
</head>
<body>
    <main class="ticket">
        <section class="header">
            <span class="badge">Confirmed</span>
            <h1>Cafeteria Ticket</h1>
            <p>Receipt #{{ $order->id }} | {{ $order->created_at?->format('Y-m-d H:i') }}</p>
        </section>

        <section class="body">
            <div class="row">
                <strong>Customer</strong>
                <span>{{ $order->user?->name }}</span>
            </div>
            <div class="row">
                <strong>Email</strong>
                <span>{{ $order->user?->email }}</span>
            </div>
            <div class="row">
                <strong>Status</strong>
                <span>{{ $order->status }}</span>
            </div>

            <div class="items">
                <h3>Ordered Items</h3>
                @foreach($order->items as $item)
                    <div class="row">
                        <span>
                            {{ $item->foodItem?->food_name ?? 'Food item' }}
                            <span class="muted">x {{ $item->quantity }}</span>
                        </span>
                        <strong>TZS {{ number_format($item->price * $item->quantity, 2) }}</strong>
                    </div>
                @endforeach
            </div>

            @if($order->discount_amount > 0)
                <div class="row">
                    <strong>Discount{{ $order->coupon ? ' ('.$order->coupon->code.')' : '' }}</strong>
                    <span>-TZS {{ number_format($order->discount_amount, 2) }}</span>
                </div>
            @endif
            @if($order->loyalty_points_redeemed > 0)
                <div class="row">
                    <strong>Points Redeemed</strong>
                    <span>{{ $order->loyalty_points_redeemed }} pts</span>
                </div>
            @endif

            <div class="total">
                <span>{{ $order->paid_via_meal_plan ? 'Paid via Meal Plan' : 'Total' }}</span>
                <span>TZS {{ number_format($order->total_amount, 2) }}</span>
            </div>

            <div class="qr">
                <img src="{{ $qrCodeUrl }}" alt="Receipt QR code">
                <p class="muted">Scan QR code to verify this ticket.</p>
                <p class="muted">Order #{{ $order->id }} | TZS {{ number_format($order->total_amount, 2) }}</p>
            </div>
        </section>

        <footer class="footer">
            Thank you for ordering with Cafeteria MIS.
        </footer>
    </main>
</body>
</html>
