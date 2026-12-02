<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Order</title>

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

        h1 {
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        select {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .save-btn {
            background: #28a745;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .cancel-btn {
            color: #555;
            text-decoration: none;
            margin-left: 15px;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Add Order</h1>

    <form action="{{ route('order.store') }}" method="POST">
        @csrf

        <label>Customer</label>
        <select name="user_id" required>
            <option value="">Select Customer</option>

            @foreach($users as $user)
                <option value="{{ $user->id }}">
                    {{ $user->name }}
                </option>
            @endforeach
        </select>

        <label>Status</label>
        <select name="status" required>
            <option value="">Select Status</option>
            <option value="pending">Pending</option>
            <option value="processing">Processing</option>
            <option value="completed">Completed</option>
            <option value="cancelled">Cancelled</option>
        </select>

        <button type="submit" class="save-btn">Save Order</button>

        <a href="{{ route('order.index') }}" class="cancel-btn">
            Cancel
        </a>
    </form>

</div>

</body>
</html>