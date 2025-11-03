<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Coffee Menu Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            color: #333;
            margin: 0;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .table th {
            background-color: #f8f9fa;
            font-weight: bold;
            color: #333;
        }
        .table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .price {
            text-align: right;
            font-weight: bold;
            color: #28a745;
        }
        .category {
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }
        .hot-coffee {
            background-color: #dc3545;
            color: white;
        }
        .cold-coffee {
            background-color: #17a2b8;
            color: white;
        }
        .cold-drink {
            background-color: #6f42c1;
            color: white;
        }
        .status {
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
            background-color: #28a745;
            color: white;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
        .summary {
            margin-top: 20px;
            padding: 15px;
            background-color: #e9ecef;
            border-radius: 5px;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-top: 10px;
        }
        .stat-item {
            text-align: center;
            padding: 10px;
            background-color: white;
            border-radius: 3px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Coffee Menu Report</h1>
        <p>Generated on: {{ date('d F Y, H:i') }}</p>
        <p>Total Menu Items: {{ count($coffeeItems) }}</p>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th width="5%">ID</th>
                <th width="25%">Coffee Name</th>
                <th width="35%">Description</th>
                <th width="15%">Category</th>
                <th width="12%">Price</th>
                <th width="8%">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($coffeeItems as $item)
            <tr>
                <td>{{ $item['id'] }}</td>
                <td>{{ $item['name'] }}</td>
                <td>{{ Str::limit($item['description'], 60) }}</td>
                <td>
                    <span class="category {{ strtolower(str_replace(' ', '-', $item['category'])) }}">
                        {{ $item['category'] }}
                    </span>
                </td>
                <td class="price">Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
                <td>
                    <span class="status">{{ ucfirst($item['status']) }}</span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <h3>Summary</h3>
        <div class="stats-grid">
            <div class="stat-item">
                <strong>Total Items</strong><br>
                {{ count($coffeeItems) }}
            </div>
            <div class="stat-item">
                <strong>Hot Coffee</strong><br>
                {{ count(array_filter($coffeeItems, function($item) { return $item['category'] == 'Hot Coffee'; })) }}
            </div>
            <div class="stat-item">
                <strong>Cold Coffee</strong><br>
                {{ count(array_filter($coffeeItems, function($item) { return $item['category'] == 'Cold Coffee'; })) }}
            </div>
        </div>
        <p style="margin-top: 15px;"><strong>Average Price:</strong> Rp {{ number_format(collect($coffeeItems)->avg('price'), 0, ',', '.') }}</p>
        <p><strong>Price Range:</strong> Rp {{ number_format(collect($coffeeItems)->min('price'), 0, ',', '.') }} - Rp {{ number_format(collect($coffeeItems)->max('price'), 0, ',', '.') }}</p>
    </div>

    <div class="footer">
        <p>Coffee Shop Management System - Coffee Menu Report</p>
        <p>This document was automatically generated on {{ date('d F Y \a\t H:i') }}</p>
    </div>
</body>
</html>
