
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Details</title>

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

        h1, h2 {
            margin-bottom: 20px;
        }

        .info {
            margin-bottom: 25px;
        }

        .info p {
            margin: 12px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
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

    <h1>User Details</h1>

    <div class="info">
        <p><strong>ID:</strong> {{ $user->id }}</p>
        <p><strong>Name:</strong> {{ $user->name }}</p>
        <p><strong>Email:</strong> {{ $user->email }}</p>
    </div>

    <h2>Seller Information</h2>

    @if($user->seller)
        <p><strong>Store:</strong>
            {{ $user->seller->store_name }}
        </p>
    @else
        <p>No seller account.</p>
    @endif

    <h2>User Orders</h2>

    <table>
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Status</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach($user->orders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->status }}</td>
                    <td>{{ $order->created_at }}</td>
                    <td>
                        <a href="{{ route('order.show', $order->id) }}">
                            View Order
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <a href="{{ route('user.index') }}" class="back-btn">
        Back to Users
    </a>

</div>

</body>
</html>
