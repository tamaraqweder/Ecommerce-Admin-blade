
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products List</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 40px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        h2 {
            margin: 0;
            color: #333;
        }

        .add-btn {
            background-color: #28a745;
            color: white;
            padding: 10px 18px;
            border-radius: 6px;
            text-decoration: none;
        }

        .add-btn:hover {
            background-color: #218838;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #f8f9fa;
            color: #333;
        }

        tr:hover {
            background-color: #f9f9f9;
        }

        .product-image {
            width: 65px;
            height: 65px;
            object-fit: cover;
            border-radius: 6px;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .actions button,
        .actions a {
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
            color: white;
            display: inline-block;
        }

        .view-btn {
            background-color: #17a2b8;
        }

        .edit-btn {
            background-color: #007bff;
        }

        .delete-btn {
            background-color: #dc3545;
        }

        .actions form {
            margin: 0;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h2>Products List</h2>

        <a href="{{ route('product.create') }}" class="add-btn">
            + Add Product
        </a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Product Name</th>
                <th>Category</th>
                <th>Seller</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>

                    <td>
                        @if ($product->image)
                            <img
                                src="{{ asset('storage/' . $product->image) }}"
                                alt="{{ $product->name }}"
                                class="product-image">
                        @else
                            No Image
                        @endif
                    </td>

                    <td>{{ $product->name }}</td>

                    <td>{{ $product->catigore?->name ?? 'N/A' }}</td>

                    <td>{{ $product->seller?->store_name ?? 'N/A' }}</td>

                    <td>{{ $product->price }}</td>

                    <td>{{ $product->quantity }}</td>

                    <td>
                        <div class="actions">

                            <a href="{{ route('product.show', $product->id) }}"
                               class="view-btn">
                                View
                            </a>

                            <a href="{{ route('product.edit', $product->id) }}"
                               class="edit-btn">
                                Edit
                            </a>

                            <form
                                action="{{ route('product.delete', $product->id) }}"
                                method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this product?');">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="delete-btn">
                                    Delete
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</div>

</body>
</html>
