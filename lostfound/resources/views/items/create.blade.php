<!DOCTYPE html>
<html>
<head>
    <title>Add Item</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 500px;
            margin: auto;
            background: #ffffff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin-bottom: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        input:focus, select:focus {
            border-color: #007bff;
            outline: none;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #218838;
        }

        .back-btn {
            display: block;
            text-align: center;
            margin-top: 15px;
            text-decoration: none;
            color: #007bff;
        }

        .back-btn:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Add Item</h2>

    <form action="{{ route('items.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <input type="text" name="item_name" placeholder="Item Name" required>

        <input type="text" name="category" placeholder="Category" required>

        <input type="text" name="location" placeholder="Location" required>

        <select name="status" required>
            <option value="">Select Status</option>
            <option value="lost">Lost</option>
            <option value="found">Found</option>
        </select>

        <input type="date" name="date_reported" required>

        <input type="file" name="image">

        <button type="submit">Save Item</button>
    </form>

    <a href="{{ route('items.index') }}" class="back-btn">← Back to List</a>

</div>

</body>
</html>