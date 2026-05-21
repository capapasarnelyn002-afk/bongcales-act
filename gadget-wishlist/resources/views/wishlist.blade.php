<!DOCTYPE html>
<html>

<head>
    <title>Tech Gadget Wishlist</title>

     <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 20px;
            transition: 0.3s;
        }

        .dark-mode {
            background: #1e1e1e;
            color: #ffffff;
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
        }

        input, select, textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 12px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 6px;
        }

        .success {
            background: #d4edda;
            color: #155724;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 6px;
        }

        .high {
            color: red;
            font-weight: bold;
        }

        .medium {
            color: orange;
            font-weight: bold;
        }

        .low {
            color: green;
            font-weight: bold;
        }

        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }

        table th {
            background: #333;
            color: white;
            padding: 10px;
        }

        table td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

    </style>
</head>

<body>

<div class="container">

    <button onclick="toggleDark()" class="toggle-btn"> Toggle Dark Mode</button>

    <h2>Tech Gadget Wishlist</h2>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="/wishlist">
        @csrf
        <input type="text" name="gadget_name" placeholder="Gadget Name" value="{{ old('gadget_name') }}">
        <input type="text" name="brand" placeholder="Brand" value="{{ old('brand') }}">
        <input type="number" name="price" placeholder="Price (₱)" value="{{ old('price') }}">
        <select name="category">
            <option value="">Select Category</option>
            <option value="Smartphone">Smartphone</option>
            <option value="Laptop">Laptop</option>
            <option value="Gaming">Gaming</option>
            <option value="Accessories">Accessories</option>
        </select>
        <select name="priority">
            <option value="">Priority Level</option>
            <option value="High">High</option>
            <option value="Medium">Medium</option>
            <option value="Low">Low</option>
        </select>
        <textarea name="notes" placeholder="Why do you want this gadget?">{{ old('notes') }}</textarea>

        <button type="submit">Add to Wishlist</button>
    </form>

    @if(isset($wishlists))
    <table>
        <tr>
            <th>Name</th>
            <th>Brand</th>
            <th>Price</th>
            <th>Priority</th>
        </tr>
        @foreach($wishlists as $item)
        <tr>
            <td>{{ $item->gadget_name }}</td>
            <td>{{ $item->brand }}</td>
            <td>₱{{ number_format($item->price, 2) }}</td>
            <td class="{{ $item->priority == 'High' ? 'high' : '' }} {{ $item->priority == 'Medium' ? 'medium' : '' }} {{ $item->priority == 'Low' ? 'low' : '' }}">
                {{ $item->priority }}
            </td>
        </tr>
        @endforeach
    </table>
    @endif

</div>

<script>
    function toggleDark() {
        document.body.classList.toggle('dark-mode');
    }
</script>

</body>
</html>