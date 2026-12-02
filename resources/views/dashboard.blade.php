
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Commerce Dashboard</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 40px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        h1 {
            color: #333;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #777;
            margin-bottom: 30px;
        }

        .nav {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 30px;
        }

        .nav a {
            background: #28a745;
            color: white;
            padding: 10px 16px;
            border-radius: 6px;
            text-decoration: none;
        }

        .nav a:hover {
            background: #218838;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        }

        .card h3 {
            margin: 0 0 15px;
            color: #777;
            font-size: 16px;
        }

        .card .number {
            font-size: 30px;
            font-weight: bold;
            color: #333;
        }

        .revenue .number {
            color: #28a745;
        }

        .table-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #f8f9fa;
        }

        .view-btn {
            display: inline-block;
            background: #17a2b8;
            color: white;
            padding: 8px 12px;
            border-radius: 5px;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>E-Commerce Admin Dashboard</h1>
    <p class="subtitle">Overview of your store performance</p>

    <!-- Navigation -->
    <div class="nav">
        <a href="{{ route('user.index') }}">Users</a>
        <a href="{{ route('seller.index') }}">Sellers</a>
        <a href="{{ route('cat.index') }}">Categories</a>
        <a href="{{ route('product.index') }}">Products</a>
        <a href="{{ route('order.index') }}">Orders</a>
        <a href="{{ route('orderitem.index') }}">Order Items</a>
    </div>

    <!-- Statistics -->
    <div class="cards">

        <div class="card">
            <h3>Total Users</h3>
            <div class="number">{{ $usersCount }}</div>
        </div>

        <div class="card">
            <h3>Total Sellers</h3>
            <div class="number">{{ $sellersCount }}</div>
        </div>

        <div class="card">
            <h3>Total Categories</h3>
            <div class="number">{{ $categoriesCount }}</div>
        </div>

        <div class="card">
            <h3>Total Products</h3>
            <div class="number">{{ $productsCount }}</div>
        </div>

        <div class="card">
            <h3>Total Orders</h3>
            <div class="number">{{ $ordersCount }}</div>
        </div>

        <div class="card">
            <h3>Total Order Items</h3>
            <div class="number">{{ $orderitemsCount }}</div>
        </div>

        <div class="card revenue">
            <h3>Total Revenue</h3>
            <div class="number">
                {{ number_format($revenue, 2) }}
            </div>
        </div>

    </div>

    <!-- Recent Orders -->
    <div class="table-container">

        <h2>Recent Orders</h2>

        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Status</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach($recentOrders as $order)
                    <tr>
                        <td>#{{ $order->id }}</td>
                        <td>{{ $order->user?->name ?? 'N/A' }}</td>
                        <td>{{ $order->status }}</td>
                        <td>{{ $order->created_at }}</td>
                        <td>
                            <a href="{{ route('order.show', $order->id) }}"
                               class="view-btn">
                                View
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>

</div>

</body>
</html>
