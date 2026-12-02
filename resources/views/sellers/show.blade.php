
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Seller Details</title>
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
            border-bottom: 1px solid #ddd;
            text-align: left;
        }
        th {
            background: #f8f9fa;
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

    <h1>Seller Details</h1>

    <p><strong>ID:</strong> {{ $seller->id }}</p>
    <p><strong>Store:</strong> {{ $seller->store_name }}</p>
    <p><strong>Owner:</strong> {{ $seller->user?->name ?? 'N/A' }}</p>

    <h2>Seller Products</h2>

    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach($seller->products as $product)
                <tr>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->price }}</td>
                    <td>{{ $product->quantity }}</td>
                   <td>{{ $product->name }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <a href="{{ route('seller.index') }}" class="back-btn">
        Back to Sellers
    </a>

</div>
</body>
</html>
