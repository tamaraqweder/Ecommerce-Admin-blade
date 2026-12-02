
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Items</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            padding: 40px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        .add-btn {
            display: inline-block;
            background: #28a745;
            color: white;
            padding: 10px 18px;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #f8f9fa;
        }

        .actions a {
            margin-right: 10px;
            color: #007bff;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Order Items</h1>

    <a href="{{ route('orderitem.create') }}" class="add-btn">
        Add Order Item
    </a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Order / Customer</th>
                <th>Product</th>
                <th>Unit Price</th>
                <th>Quantity</th>
                <th>Total</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach($orderitems as $item)
                <tr>
                    <td>{{ $item->id }}</td>

                    <td>
                        @if($item->order)
                            <a href="{{ route('order.show', $item->order->id) }}">
                                Order #{{ $item->order->id }}
                            </a>

                            <div>
                                {{ $item->order->user?->name ?? 'N/A' }}
                            </div>
                        @else
                            N/A
                        @endif
                    </td>

                    <td>{{ $item->product?->name ?? 'N/A' }}</td>

                    <td>{{ $item->unit_price }}</td>

                    <td>{{ $item->quantity }}</td>

                    <td>{{ $item->unit_price * $item->quantity }}</td>

                    <td class="actions">

                        <a href="{{ route('orderitem.edit', $item->id) }}">
                            Edit
                        </a>

                        <form
                            action="{{ route('orderitem.delete', $item->id) }}"
                            method="POST"
                            style="display:inline;"
                            onsubmit="return confirm('Are you sure you want to delete this order item?');"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                style="background:#dc3545;color:white;border:none;padding:8px 12px;border-radius:5px;cursor:pointer;"
                            >
                                Delete
                            </button>
                        </form>

                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</div>

</body>
</html>
