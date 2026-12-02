<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Order Item</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            padding: 40px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        label {
            display: block;
            margin: 15px 0 8px;
            font-weight: bold;
        }

        select, input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
        }

        button {
            background: #28a745;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 5px;
            margin-top: 20px;
            cursor: pointer;
        }

        a {
            margin-left: 15px;
            color: #555;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Edit Order Item</h1>

    <form action="{{ route('orderitem.update', $orderitem->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Order</label>
        <select name="order_id" required>
            @foreach($orders as $order)
               <option value="{{ $order->id }}"
    @selected(old('order_id', $orderitem->order_id) == $order->id)>
    Order #{{ $order->id }} -
    {{ $order->user?->name ?? 'N/A' }}
</option>
            @endforeach
        </select>

        <label>Product</label>
        <select name="product_id" required>
            @foreach($products as $product)
                <option value="{{ $product->id }}"
                    @selected(old('product_id', $orderitem->product_id) == $product->id)>
                    {{ $product->name }}
                </option>
            @endforeach
        </select>

        <label>Unit Price</label>
        <input type="number" name="unit_price"
               step="0.01" min="0"
               value="{{ old('unit_price', $orderitem->unit_price) }}"
               required>

        <label>Quantity</label>
        <input type="number" name="quantity"
               min="1"
               value="{{ old('quantity', $orderitem->quantity) }}"
               required>

        <button type="submit">Update Order Item</button>

        <a href="{{ route('orderitem.index') }}">Cancel</a>
    </form>

</div>

</body>
</html>