<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice #{{ $order->order_number }}</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 14px; color: #333; margin: 0; padding: 40px; }
        .header { border-bottom: 2px solid #3b82f6; padding-bottom: 20px; margin-bottom: 30px; }
        .logo { font-size: 28px; font-weight: 900; color: #1e3a8a; }
        .invoice-title { text-align: right; font-size: 24px; font-weight: 100; color: #666; margin-top: -35px; }
        .meta-container { width: 100%; margin-bottom: 40px; }
        .meta-left { float: left; width: 50%; }
        .meta-right { float: right; width: 50%; text-align: right; }
        .clear { clear: both; }
        .info-label { font-size: 10px; font-weight: bold; text-transform: uppercase; color: #999; margin-bottom: 4px; }
        .info-value { font-weight: bold; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th { background: #f9fafb; text-align: left; padding: 12px; font-size: 11px; border-bottom: 2px solid #eee; text-transform: uppercase; color: #666; }
        td { padding: 12px; border-bottom: 1px solid #eee; }
        .totals { float: right; width: 250px; }
        .totals-row { padding: 6px 0; border-bottom: 1px solid #eee; }
        .totals-label { float: left; color: #666; }
        .totals-value { float: right; font-weight: bold; }
        .grand-total { border-top: 2px solid #3b82f6; padding-top: 10px; margin-top: 10px; font-size: 18px; font-weight: 900; color: #1e3a8a; }
        .footer { position: fixed; bottom: 0; left: 0; width: 100%; text-align: center; font-size: 10px; color: #999; padding-bottom: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">ELECTROHUB</div>
        <div class="invoice-title">INVOICE</div>
    </div>

    <div class="meta-container">
        <div class="meta-left">
            <div class="info-label">Customer</div>
            <div class="info-value">{{ $order->shipping_name }}</div>
            <div class="info-label">Shipping Address</div>
            <div class="info-value">
                {{ $order->shipping_address }}<br>
                {{ $order->shipping_city }}, {{ $order->shipping_state }} - {{ $order->shipping_pincode }}<br>
                Phone: {{ $order->shipping_phone }}
            </div>
        </div>
        <div class="meta-right">
            <div class="info-label">Invoice Number</div>
            <div class="info-value">#{{ $order->order_number }}</div>
            <div class="info-label">Date</div>
            <div class="info-value">{{ $order->created_at->format('F d, Y') }}</div>
            <div class="info-label">Payment Method</div>
            <div class="info-value">{{ strtoupper($order->payment_method) }}</div>
        </div>
        <div class="clear"></div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="50%">Product</th>
                <th width="15%" style="text-align: center">Qty</th>
                <th width="15%" style="text-align: right">Price</th>
                <th width="20%" style="text-align: right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
            <tr>
                <td>{{ $item->product_name }}</td>
                <td style="text-align: center">{{ $item->quantity }}</td>
                <td style="text-align: right">₹{{ number_format($item->price, 0) }}</td>
                <td style="text-align: right; font-weight: bold">₹{{ number_format($item->total, 0) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        <div class="totals-row">
            <span class="totals-label">Subtotal</span>
            <span class="totals-value">₹{{ number_format($order->subtotal, 0) }}</span>
            <div class="clear"></div>
        </div>
        <div class="totals-row">
            <span class="totals-label">Tax</span>
            <span class="totals-value">₹{{ number_format($order->tax, 0) }}</span>
            <div class="clear"></div>
        </div>
        <div class="totals-row">
            <span class="totals-label">Shipping</span>
            <span class="totals-value">₹{{ number_format($order->shipping_charge, 0) }}</span>
            <div class="clear"></div>
        </div>
        @if($order->discount > 0)
        <div class="totals-row">
            <span class="totals-label">Discount ({{ $order->coupon_code }})</span>
            <span class="totals-value">-₹{{ number_format($order->discount, 0) }}</span>
            <div class="clear"></div>
        </div>
        @endif
        <div class="grand-total">
            <span class="totals-label">Grand Total</span>
            <span class="totals-value">₹{{ number_format($order->total, 0) }}</span>
            <div class="clear"></div>
        </div>
    </div>

    <div class="footer">
        <p>ElectroHub E-Commerce - Tech & Electronics<br>support@electrohub.com | +91 98765 43210</p>
    </div>
</body>
</html>
