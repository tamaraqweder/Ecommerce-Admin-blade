<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Order</title>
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

        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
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

    <h1>Edit Order</h1>

    <form action="{{ route('order.update', $order->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Customer</label>
        <select name="user_id" required>
            @foreach($users as $user)
                <option value="{{ $user->id }}"
                    @selected(old('user_id', $order->user_id) == $user->id)>
                    {{ $user->name }}
                </option>
            @endforeach
        </select>

        <label>Status</label>
        <select name="status" required>
            @foreach(['pending', 'processing', 'completed', 'cancelled'] as $status)
                <option value="{{ $status }}"
                    @selected(old('status', $order->status) == $status)>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>

        <button type="submit">Update Order</button>

        <a href="{{ route('order.index') }}">Cancel</a>
    </form>

</div>

</body>
</html>