<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Orders</title>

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

        h1 {
            margin-bottom: 25px;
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

    <h1>Orders</h1>

<a href="{{ route('order.create') }}" class="add-btn">Add Order</a>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Status</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>

                   <tbody>
    @foreach($orders as $order)
        <tr>
            <td>{{ $order->id }}</td>
            <td>{{ $order->user?->name ?? 'N/A' }}</td>
            <td>{{ $order->status }}</td>
            <td>{{ $order->created_at }}</td>

            <td class="actions">
                <a href="{{ route('order.show', $order->id) }}">View</a>
<a href="{{ route('order.edit', $order->id) }}">Edit</a>        
<form action="{{ route('order.delete', $order->id) }}"
      method="POST"
      style="display:inline;"
      onsubmit="return confirm('Are you sure you want to delete this order?');">

    @csrf
    @method('DELETE')

    <button type="submit" style="background:#dc3545;color:white;border:none;padding:8px 12px;border-radius:5px;cursor:pointer;">
        Delete
    </button>
</form>            </td>
        </tr>
    @endforeach
</tbody>
    </table>

</div>

</body>
</html>