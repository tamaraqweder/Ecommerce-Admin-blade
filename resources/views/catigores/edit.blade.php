
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Category</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 40px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        h2 {
            color: #333;
            margin-top: 0;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #444;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 14px;
        }

        input:focus {
            outline: none;
            border-color: #28a745;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .save-btn {
            background-color: #28a745;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }

        .cancel-btn {
            background-color: #6c757d;
            color: white;
            padding: 12px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
        }

        .save-btn:hover,
        .cancel-btn:hover {
            opacity: 0.9;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>Edit Category</h2>

<form action="{{ route('cat.update', $cat->id) }}" method="POST" enctype="multipart/form-data">            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Category Name</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ $cat->name }}"
                    placeholder="Enter category name"
                    required
                >
            </div>

            <div class="form-group">
    <label>Current Category Image</label>

    @if($cat->image)
        <img
            src="{{ asset('storage/' . $cat->image) }}"
            alt="Category Image"
            width="120"
            style="display: block; margin-bottom: 15px; border-radius: 6px;"
        >
    @else
        <p>No image available</p>
    @endif
</div>

<div class="form-group">
    <label for="image">Change Category Image</label>

    <input
        type="file"
        id="image"
        name="image"
        accept="image/*"
    >

    @error('image')
        <small style="color: red;">{{ $message }}</small>
    @enderror
</div>

            <div class="buttons">
                <button type="submit" class="save-btn">
                    Save Changes
                </button>

                <a href="{{ route('cat.index') }}" class="cancel-btn">
                    Cancel
                </a>
            </div>

        </form>
    </div>

</body>
</html>
