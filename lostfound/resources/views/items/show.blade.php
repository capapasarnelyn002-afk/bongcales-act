<!DOCTYPE html>
<html>
<head>
    <title>Item Details</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 600px;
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

        .item-info p {
            font-size: 16px;
            margin: 8px 0;
        }

        .label {
            font-weight: bold;
            color: #555;
        }

        .image-container {
            text-align: center;
            margin-top: 15px;
        }

        .image-container img {
            max-width: 350px;
            width: 100%;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }

        .back-btn {
            display: block;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
            background: #007bff;
            color: white;
            padding: 10px;
            border-radius: 6px;
        }

        .back-btn:hover {
            background: #0056b3;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Item Details</h2>

    <div class="item-info">
        <p><span class="label">Name:</span> {{ $item->item_name }}</p>
        <p><span class="label">Category:</span> {{ $item->category }}</p>
        <p><span class="label">Location:</span> {{ $item->location }}</p>
        <p><span class="label">Status:</span> {{ $item->status }}</p>
    </div>

    @if($item->image)
        <div class="image-container">
            <img src="{{ asset('storage/'.$item->image) }}" alt="Item Image">
        </div>
    @endif

    <a href="{{ route('items.index') }}" class="back-btn">← Back to List</a>

</div>

</body>
</html>