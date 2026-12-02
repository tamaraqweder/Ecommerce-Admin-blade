
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Product Details</title>
    <style>
        body { font-family: Arial; background: #f4f6f8; padding: 40px; }
        .container { max-width: 1000px; margin: auto; background: white; padding: 30px; border-radius: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background: #f8f9fa; }
        img { max-width: 160px; border-radius: 8px; }
        .back-btn { display: inline-block; margin-top: 25px; padding: 10px 18px; background: #28a745; color: white; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
<div class="container">

    <h1>Product Details</h1>

    <p><strong>Name:</strong> {{ $product->name }}</p>
    <p><strong>Description:</strong> {{ $product->description }}</p>
    <p><strong>Price:</strong> {{ $product->price }}</p>
    <p><strong>Quantity:</strong> {{ $product->quantity }}</p>
    <p><strong>Seller:</strong> {{ $product->seller?->store_name ?? 'N/A' }}</p>
    <p><strong>Category:</strong> {{ $product->catigore?->name ?? 'N/A' }}</p>

    @if($product->image)
        <img src="{{ asset('storage/' . $product->image) }}" alt="Product Image">
    @endif

    <h2>Related Order Items</h2>

    <table>
        <thead>
            <tr>
                <th>Order</th>
                <th>Unit Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($product->orderitems as $item)
                <tr>
                    <td>Order #{{ $item->order_id }}</td>
                    <td>{{ $item->unit_price }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ $item->unit_price * $item->quantity }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <a href="{{ url()->previous() }}" class="back-btn">
        Back
    </a>

</div>
</body>
</html>
