
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Users Management</title>

<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f6f9;
        padding: 40px;
    }

    h2 {
        color: #333;
        margin-bottom: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background-color: white;
        border: none;
    }

    th, td {
        padding: 14px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    th {
        background-color: #34495e;
        color: white;
    }

    tr:hover {
        background-color: #f1f5f9;
    }

    button {
        padding: 8px 14px;
        border: none;
        border-radius: 5px;
        background-color: #3498db;
        color: white;
        cursor: pointer;
        margin: 2px;
    }

    button:hover {
        opacity: 0.85;
    }

    td button:nth-child(2) {
        background-color: #f39c12;
    }

    td button:nth-child(3) {
        background-color: #e74c3c;
    }
</style>

</head>
<body>

    <h2>Users Management</h2>


    <a href="{{ route('user.create') }}">
            <button type="button">Add User</button>


    </a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($users as $user)
            
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>
                    <a href="{{ route('user.show', $user->id) }}">View</a>
                     <a href="{{ route('user.edit',$user->id) }}">
            <button type="button">Edit</button>


    </a>
<form action="{{ route('user.delete', $user->id) }}"
      method="POST"
      onsubmit="return confirm('Are you sure you want to delete this user?');">

    @csrf
    @method('DELETE')

    <button type="submit">Delete</button>
</form>                </td>
            </tr>
              @endforeach

        </tbody>
    </table>

</body>
</html>
