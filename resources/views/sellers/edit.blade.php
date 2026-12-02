
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Seller</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 40px;
        }

        .container {
            max-width: 550px;
            margin: 40px auto;
            background-color: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        h1 {
            color: #333;
            margin-bottom: 25px;
            text-align: center;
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
            font-size: 15px;
        }

        input:focus {
            outline: none;
            border-color: #28a745;
        }

        input:disabled {
            background-color: #f1f3f5;
            color: #777;
            cursor: not-allowed;
        }

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        .save-btn {
            flex: 1;
            background-color: #28a745;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }

        .save-btn:hover {
            background-color: #218838;
        }

        .cancel-btn {
            flex: 1;
            background-color: #6c757d;
            color: white;
            padding: 12px;
            border-radius: 6px;
            text-decoration: none;
            text-align: center;
            box-sizing: border-box;
        }

        .cancel-btn:hover {
            background-color: #5a6268;
        }
    </style>
</head>

<body>

    <div class="container">

        <h1>Edit Seller</h1>

        <form action="{{ route('seller.update',$seller->id) }}" method="POST">
              @csrf
              @method('PUT')
            <div class="form-group">
                <label for="user_id">User ID</label>
                <input
                    type="number"
                    id="user_id"
                    value="{{ $seller->user_id }}"
                    disabled
                >
            </div>

            <div class="form-group">
                <label for="store_name">Store Name</label>
                <input
                    type="text"
                    id="store_name"
                    name="store_name"
                    value="{{ $seller->store_name }}"
                    required
                >
            </div>

            <div class="buttons">
                <button type="submit" class="save-btn">
                    Save Changes
                </button>

                <a href="#" class="cancel-btn">
                    Cancel
                </a>
            </div>

        </form>

    </div>

</body>
</html>
