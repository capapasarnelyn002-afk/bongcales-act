<!DOCTYPE html>
<html>
<head>
    <title>Campus Lost and Found Items</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: #ffffff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        /* Search Form */
        .search-form {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }

        .search-form input {
            flex: 1;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        .search-form button {
            padding: 10px 15px;
            border: none;
            background-color: #007bff;
            color: white;
            border-radius: 6px;
            cursor: pointer;
        }

        .search-form button:hover {
            background-color: #0056b3;
        }

        /* Add Button */
        .add-btn {
            display: inline-block;
            margin-bottom: 15px;
            text-decoration: none;
            background: #28a745;
            color: white;
            padding: 8px 12px;
            border-radius: 6px;
        }

        .add-btn:hover {
            background: #218838;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th {
            background-color: #343a40;
            color: white;
            padding: 10px;
        }

        table td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        table tr:hover {
            background-color: #f1f1f1;
        }

        /* Action Buttons */
        .action a {
            text-decoration: none;
            padding: 6px 10px;
            border-radius: 5px;
            color: white;
            margin-right: 5px;
        }

        .view-btn {
            background: #17a2b8;
        }

        .view-btn:hover {
            background: #117a8b;
        }

        .edit-btn {
            background: #ffc107;
            color: black;
        }

        .edit-btn:hover {
            background: #e0a800;
        }

        .delete-btn {
            background: #dc3545;
            border: none;
            padding: 6px 10px;
            border-radius: 5px;
            color: white;
            cursor: pointer;
        }

        .delete-btn:hover {
            background: #c82333;
        }

        .action form {
            display: inline;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            gap: 5px;
            margin-top: 20px;
        }

        .pagination a {
            padding: 5px 10px;
            background-color: #007bff;
            color: white;
            border-radius: 4px;
            text-decoration: none;
            font-size: 13px;
        }

        .pagination a:hover {
            background-color: #0056b3;
        }

        .pagination .active {
            background-color: #0056b3;
            pointer-events: none;
        }

        .pagination .disabled {
            background-color: #f0f0f0;
            color: #ccc;
        }

    </style>
</head>
<body>

<div class="container">
    <h2>Campus Lost and Found Items</h2>

    <!-- Search -->
    <form method="GET" class="search-form">
        <input type="text" name="search" placeholder="Search item...">
        <button type="submit">Search</button>
    </form>

    <!-- Add Item -->
    <a href="{{ route('items.create') }}" class="add-btn">Add Item</a>

    <!-- Table -->
    <table>
        <tr>
            <th>Item</th>
            <th>Category</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        @foreach($items as $item)
        <tr>
            <td>{{ $item->item_name }}</td>
            <td>{{ $item->category }}</td>
            <td>{{ $item->status }}</td>
            <td class="action">
                <a href="{{ route('items.show', $item->id) }}" class="view-btn">View</a>
                <a href="{{ route('items.edit', $item->id) }}" class="edit-btn">Edit</a>
                <form action="{{ route('items.destroy', $item->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="delete-btn">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>

    <!-- Pagination Links (Only showing page numbers) -->
    <div class="pagination">
        @foreach ($items->getUrlRange(1, $items->lastPage()) as $page => $url)
            <a href="{{ $url }}" class="{{ $page == $items->currentPage() ? 'active' : '' }}">
                {{ $page }}
            </a>
        @endforeach
    </div>

</div>

</body>
</html>