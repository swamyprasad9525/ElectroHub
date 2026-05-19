<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Order Update — ElectroHub</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f1f5f9; margin: 0; padding: 20px; }
        .container { max-width: 560px; margin: 0 auto; background: white; border-radius: 16px; overflow: hidden; }
        .header { background: linear-gradient(135deg, #1e3a5f 0%, #0f172a); padding: 36px 30px; text-align: center; }
        .header h1 { color: white; font-size: 24px; font-weight: 800; margin: 0; }
        .header p { color: rgba(255,255,255,0.7); margin: 8px 0 0; }
        .body { padding: 30px; }
        .status-badge { display: inline-block; padding: 10px 24px; border-radius: 50px; font-weight: 700; font-size: 16px; margin-bottom: 20px; }
        .steps { display: flex; gap: 8px; margin: 24px 0; }
        .step { flex: 1; text-align: center; font-size: 11px; }
        .step-dot { width: 24px; height: 24px; border-radius: 50%; margin: 0 auto 6px; display: flex; align-items: center; justify-content: center; font-size: 12px; }
        .step-dot.done { background: #22c55e; }
        .step-dot.current { background: #3b82f6; }
        .step-dot.pending { background: #e2e8f0; }
        .btn { display: inline-block; background: #3b82f6; color: white; padding: 12px 28px; border-radius: 10px; text-decoration: none; font-weight: 700; margin-top: 24px; }
        .footer { background: #f8fafc; padding: 20px 30px; text-align: center; border-top: 1px solid #e2e8f0; font-size: 13px; color: #94a3b8; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Order Status Update 📦</h1>
            <p>Hi {{ $order->user->name }}, your order has been updated!</p>
        </div>

        <div class="body" style="text-align:center">
            <p style="color:#64748b;font-size:15px;margin:0 0 8px">Your order <strong>#{{ $order->order_number }}</strong> is now:</p>

            @php
            $statusColors = [
                'pending' => '#f59e0b', 'processing' => '#3b82f6',
                'shipped' => '#6366f1', 'delivered' => '#22c55e',
                'cancelled' => '#ef4444', 'refunded' => '#6b7280',
            ];
            $color = $statusColors[$order->status] ?? '#3b82f6';
            @endphp

            <span class="status-badge" style="background:{{ $color }}20;color:{{ $color }};border:2px solid {{ $color }}40">
                {{ strtoupper($order->status) }}
            </span>

            @if($order->status === 'shipped')
            <p style="color:#64748b;font-size:14px">Your order is on the way! Expected delivery in 2-5 business days.</p>
            @elseif($order->status === 'delivered')
            <p style="color:#22c55e;font-size:14px;font-weight:700">🎉 Your order has been delivered!</p>
            @elseif($order->status === 'cancelled')
            <p style="color:#ef4444;font-size:14px">Your order has been cancelled. Refunds will be processed within 5-7 business days.</p>
            @endif

            <a href="{{ url('/account/orders/' . $order->id) }}" class="btn">View Order Details</a>

            <div style="margin-top:24px;padding:16px;background:#f8fafc;border-radius:12px;text-align:left">
                <p style="margin:0 0 4px;font-size:13px;color:#94a3b8">Order Number</p>
                <p style="margin:0;font-weight:700;color:#1e293b">#{{ $order->order_number }}</p>
            </div>
        </div>

        <div class="footer">
            <p>© {{ date('Y') }} ElectroHub • support@electrohub.com</p>
        </div>
    </div>
</body>
</html>
