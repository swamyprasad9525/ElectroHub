<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Order Confirmed — ElectroHub</title>
    <style>
        body { font-family: 'Inter', Arial, sans-serif; background: #f1f5f9; margin: 0; padding: 20px; }
        .container { max-width: 620px; margin: 0 auto; background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.07); }
        .header { background: linear-gradient(135deg, #1e3a5f 0%, #0f172a 100%); padding: 40px 30px; text-align: center; }
        .logo { display: inline-flex; align-items: center; gap: 10px; margin-bottom: 20px; }
        .logo-icon { width: 44px; height: 44px; background: #3b82f6; border-radius: 10px; line-height: 44px; font-weight: 900; font-size: 18px; color: white; text-align: center; }
        .logo-text { font-size: 22px; font-weight: 900; color: white; }
        .header h1 { margin: 0; font-size: 28px; color: white; font-weight: 800; }
        .header p { color: rgba(255,255,255,0.7); margin: 8px 0 0; }
        .badge { display: inline-block; background: #22c55e; color: white; padding: 6px 18px; border-radius: 50px; font-size: 13px; font-weight: 600; margin-top: 16px; }
        .body { padding: 36px 30px; }
        .order-info { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; margin-bottom: 24px; }
        .info-row { display: flex; justify-content: space-between; align-items: center; padding: 6px 0; font-size: 14px; }
        .info-label { color: #64748b; }
        .info-value { font-weight: 600; color: #1e293b; }
        .items-table { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
        .items-table th { background: #f8fafc; text-align: left; padding: 10px 12px; font-size: 12px; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; }
        .items-table td { padding: 14px 12px; border-bottom: 1px solid #f1f5f9; font-size: 14px; }
        .total-row { font-size: 18px; font-weight: 800; color: #1e293b; }
        .btn { display: inline-block; background: #3b82f6; color: white; padding: 14px 32px; border-radius: 12px; text-decoration: none; font-weight: 700; font-size: 15px; margin: 20px 0; }
        .footer { background: #f8fafc; padding: 24px 30px; text-align: center; border-top: 1px solid #e2e8f0; }
        .footer p { margin: 4px 0; font-size: 13px; color: #94a3b8; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">
                <div class="logo-icon">EH</div>
                <span class="logo-text">ElectroHub</span>
            </div>
            <h1>Order Confirmed! 🎉</h1>
            <p>Thank you for your purchase, {{ $order->user->name }}!</p>
            <span class="badge">✓ Order Placed Successfully</span>
        </div>

        <div class="body">
            <div class="order-info">
                <div class="info-row">
                    <span class="info-label">Order Number</span>
                    <span class="info-value">#{{ $order->order_number }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Order Date</span>
                    <span class="info-value">{{ $order->created_at->format('M d, Y • h:i A') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Payment Method</span>
                    <span class="info-value">{{ strtoupper($order->payment_method) }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Delivery To</span>
                    <span class="info-value">{{ $order->shipping_name }}, {{ $order->shipping_city }}</span>
                </div>
            </div>

            <h3 style="color:#1e293b;margin-bottom:12px;font-size:15px;">Your Items</h3>
            <table class="items-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th style="text-align:center">Qty</th>
                        <th style="text-align:right">Price</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->product_name }}</td>
                        <td style="text-align:center">{{ $item->quantity }}</td>
                        <td style="text-align:right;font-weight:600">₹{{ number_format($item->total, 0) }}</td>
                    </tr>
                    @endforeach
                    <tr>
                        <td colspan="2" style="text-align:right;color:#64748b;font-size:13px;padding-top:10px">Subtotal</td>
                        <td style="text-align:right;font-size:13px">₹{{ number_format($order->subtotal, 0) }}</td>
                    </tr>
                    <tr>
                        <td colspan="2" style="text-align:right;color:#64748b;font-size:13px">Tax</td>
                        <td style="text-align:right;font-size:13px">₹{{ number_format($order->tax, 0) }}</td>
                    </tr>
                    <tr>
                        <td colspan="2" style="text-align:right;color:#64748b;font-size:13px">Shipping</td>
                        <td style="text-align:right;font-size:13px">{{ $order->shipping_charge == 0 ? 'FREE' : '₹' . number_format($order->shipping_charge, 0) }}</td>
                    </tr>
                    <tr class="total-row">
                        <td colspan="2" style="text-align:right;color:#1e293b;padding-top:12px;border-top:2px solid #e2e8f0">Total</td>
                        <td style="text-align:right;color:#3b82f6;padding-top:12px;border-top:2px solid #e2e8f0">₹{{ number_format($order->total, 0) }}</td>
                    </tr>
                </tbody>
            </table>

            <div style="text-align:center">
                <a href="{{ url('/account/orders/' . $order->id) }}" class="btn">Track Your Order →</a>
            </div>
        </div>

        <div class="footer">
            <p><strong>ElectroHub Electronics</strong></p>
            <p>Questions? Email us at support@electrohub.com or call +91 98765 43210</p>
            <p style="margin-top:12px">© {{ date('Y') }} ElectroHub. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
