
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>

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
            max-width: 650px;
            margin: auto;
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        h2 {
            margin-top: 0;
            margin-bottom: 25px;
            color: #333;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }

        input, select, textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }

        textarea {
            height: 100px;
            resize: vertical;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #28a745;
        }

        .current-image {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 6px;
            margin-top: 8px;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .save-btn {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 11px 20px;
            border-radius: 6px;
            cursor: pointer;
        }

        .save-btn:hover {
            background-color: #218838;
        }

        .cancel-btn {
            background-color: #6c757d;
            color: white;
            padding: 11px 20px;
            border-radius: 6px;
            text-decoration: none;
        }
    </style>
</head>

<body>

    <div class="container">

        <h2>Edit Product</h2>

        <form action="{{ route('product.update', $product->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Product Name</label>
                <input type="text"
                       name="name"
                       value="{{ old('name', $product->name) }}"
                       required>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description">{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="form-group">
                <label>Category</label>

                <select name="catigore_id" required>
                    <option value="">Select Category</option>

                    @foreach ($catigores as $catigore)
                        <option value="{{ $catigore->id }}"
                            @selected(old('catigore_id', $product->catigore_id) == $catigore->id)>
                            {{ $catigore->name }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="form-group">
                <label>Seller</label>

                <select name="seller_id" required>
                    <option value="">Select Seller</option>

                    @foreach ($sellers as $seller)
                        <option value="{{ $seller->id }}"
                            @selected(old('seller_id', $product->seller_id) == $seller->id)>
                            {{ $seller->store_name }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="form-group">
                <label>Price</label>
                <input type="number"
                       name="price"
                       step="0.01"
                       min="0"
                       value="{{ old('price', $product->price) }}"
                       required>
            </div>

            <div class="form-group">
                <label>Quantity</label>
                <input type="number"
                       name="quantity"
                       min="0"
                       value="{{ old('quantity', $product->quantity) }}"
                       required>
            </div>

            <div class="form-group">
                <label>Current Image</label>

                @if ($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}"
                         alt="{{ $product->name }}"
                         class="current-image">
                @else
                    <p>No Image</p>
                @endif
            </div>

            <div class="form-group">
                <label>Change Image</label>
                <input type="file"
                       name="image"
                       accept="image/*">
            </div>

            <div class="buttons">

                <button type="submit" class="save-btn">
                    Save Changes
                </button>

                <a href="{{ route('product.index') }}"
                   class="cancel-btn">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</body>
</html>
