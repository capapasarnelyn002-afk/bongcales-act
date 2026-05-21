<!DOCTYPE html>
<html>
<head>
    <title>Edit Item</title>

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
            background: #ffc107;
            color: black;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #e0a800;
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

        .preview {
            text-align: center;
            margin-bottom: 15px;
        }

        .preview img {
            max-width: 280px;   /* bigger image */
            width: 100%;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Edit Item</h2>

    <!-- Image Preview -->
    @if($item->image)
        <div class="preview">
            <img src="{{ asset('storage/' . $item->image) }}" alt="Item Image">
        </div>
    @endif

    <form action="{{ route('items.update', $item->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <input type="text" name="item_name" value="{{ $item->item_name }}" required>

        <input type="text" name="category" value="{{ $item->category }}" required>

        <input type="text" name="location" value="{{ $item->location }}" required>

        <select name="status" required>
            <option value="lost" {{ $item->status == 'lost' ? 'selected' : '' }}>Lost</option>
            <option value="found" {{ $item->status == 'found' ? 'selected' : '' }}>Found</option>
            <option value="claimed" {{ $item->status == 'claimed' ? 'selected' : '' }}>Claimed</option>
        </select>

        <input type="date" name="date_reported" value="{{ $item->date_reported }}" required>

        <input type="file" name="image">

        <button type="submit">Update Item</button>
    </form>

    <a href="{{ route('items.index') }}" class="back-btn">← Back to List</a>

</div>

</body>
</html>