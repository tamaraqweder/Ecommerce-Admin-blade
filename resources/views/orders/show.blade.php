<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Details</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            padding: 40px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #f8f9fa;
        }

        .total {
            text-align: right;
            margin-top: 25px;
            font-size: 20px;
            font-weight: bold;
        }

        .back-btn {
            display: inline-block;
            margin-top: 25px;
            padding: 10px 18px;
            background: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>

<body>
<div class="container">

    <h1>Order #{{ $order->id }}</h1>

    <p><strong>Customer:</strong> {{ $order->user?->name ?? 'N/A' }}</p>
    <p><strong>Status:</strong> {{ $order->status }}</p>
    <p><strong>Date:</strong> {{ $order->created_at }}</p>

    <h2>Order Products</h2>

    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Unit Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
            </tr>
        </thead>

        <tbody>
            @foreach($order->orderitems as $item)
                <tr>
                    <td>{{ $item->product?->name ?? 'N/A' }}</td>
                    <td>{{ $item->unit_price }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ $item->unit_price * $item->quantity }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">
        Total: {{ number_format($total, 2) }}
    </div>

    <a href="{{ route('order.index') }}" class="back-btn">
        Back to Orders
    </a>

</div>
</body>
</html>