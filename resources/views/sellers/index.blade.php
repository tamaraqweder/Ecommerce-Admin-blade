
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sellers Management</title>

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
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        h1 {
            color: #333;
            margin-bottom: 25px;
        }

        .add-btn {
            display: inline-block;
            background-color: #28a745;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #f1f3f5;
            color: #333;
        }

        tr:hover {
            background-color: #f9f9f9;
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
            border: none;
            padding: 9px 14px;
            border-radius: 5px;
            cursor: pointer;
        }

        .actions {
            display: flex;
            gap: 10px;
            align-items: center;
        }
    </style>
</head>
<body>

    <div class="container">

        <h1>Sellers Management</h1>

        <a href="{{ route('seller.create') }}" class="add-btn">+ Add Seller</a>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User ID</th>
                    <th>Store Name</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($sellers as $seller )
                
                <tr>
                    <td>{{ $seller->id }}</td>
                    <td>{{ $seller->user_id }}</td>
                  <td>{{ $seller->store_name}}</td>


                    <td>
    <div class="actions">

        <a href="{{ route('seller.edit', $seller->id) }}"
           class="edit-btn">
            Edit
        </a>

        <form action="{{ route('seller.delete', $seller->id) }}"
              method="POST"
              onsubmit="return confirm('Are you sure you want to delete this seller?');">

            @csrf
            @method('DELETE')

            <button type="submit" class="delete-btn">
                Delete
            </button>

            <a href="{{ route('seller.show', $seller->id) }}">View</a>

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
