
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Category Details</title>

    <style>
        body {
            font-family: Arial;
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

        .category-image {
            width: 180px;
            height: 180px;
            object-fit: cover;
            border-radius: 10px;
            margin-top: 10px;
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

    <h1>Category Details</h1>

    <p>
        <strong>ID:</strong>
        {{ $catigore->id }}
    </p>

    <p>
        <strong>Category:</strong>
        {{ $catigore->name }}
    </p>

    <div>
        <strong>Category Image:</strong>

        @if($catigore->image)
            <div>
                <img
                    src="{{ asset('storage/' . $catigore->image) }}"
                    alt="{{ $catigore->name }}"
                    class="category-image"
                >
            </div>
        @else
            <p>No Image Available</p>
        @endif
    </div>

    <h2>Category Products</h2>

    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
            </tr>
        </thead>

        <tbody>
            @foreach($catigore->products as $product)
                <tr>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->price }}</td>
                    <td>{{ $product->quantity }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <a href="{{ route('cat.index') }}" class="back-btn">
        Back to Categories
    </a>

</div>

</body>
</html>
