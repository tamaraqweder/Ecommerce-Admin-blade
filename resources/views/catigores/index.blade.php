
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories List</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 40px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        h2 {
            color: #333;
            margin: 0;
        }

        .add-btn {
            background-color: #28a745;
            color: white;
            padding: 10px 18px;
            border-radius: 6px;
            text-decoration: none;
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
            color: #444;
        }

        .category-image {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 6px;
        }

        .actions {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .actions form {
            margin: 0;
        }

        .edit-btn {
            background-color: #007bff;
            color: white;
            padding: 8px 14px;
            border-radius: 5px;
            text-decoration: none;
        }

        .delete-btn {
            background-color: #dc3545;
            color: white;
            padding: 8px 14px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .edit-btn:hover,
        .delete-btn:hover,
        .add-btn:hover {
            opacity: 0.9;
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="header">
            <h2>Categories List</h2>

            <a href="{{ route('cat.create') }}" class="add-btn">
                + Add Category
            </a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Category Name</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($catigores as $catigore)
                    <tr>
                        <td>{{ $catigore->id }}</td>

                        <td>{{ $catigore->name }}</td>

                        <td>
                            @if($catigore->image)
                                <img
                                    src="{{ asset('storage/' . $catigore->image) }}"
                                    alt="{{ $catigore->name }}"
                                    class="category-image"
                                >
                            @else
                                <span>No Image</span>
                            @endif
                        </td>

                        <td>
                            <div class="actions">

                                <a href="{{ route('catigore.show', $catigore->id) }}">
                                    View
                                </a>

                                <a href="{{ route('cat.edit', $catigore->id) }}"
                                   class="edit-btn">
                                    Edit
                                </a>

                                <form
                                    action="{{ route('cat.delete', $catigore->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this category?');"
                                >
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
