<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Services Report</title>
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
    </style>
</head>
<body>
    <div class="header">
        <h1>Services Report</h1>
        <p>Generated on: {{ date('d F Y, H:i') }}</p>
        <p>Total Services: {{ count($services) }}</p>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th width="5%">ID</th>
                <th width="25%">Service Name</th>
                <th width="40%">Description</th>
                <th width="15%">Price</th>
                <th width="15%">Created Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($services as $service)
            <tr>
                <td>{{ $service->id }}</td>
                <td>{{ $service->nama }}</td>
                <td>{{ Str::limit($service->deskripsi, 80) }}</td>
                <td class="price">Rp {{ number_format($service->harga, 0, ',', '.') }}</td>
                <td>{{ $service->created_at ? $service->created_at->format('d/m/Y') : '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <h3>Summary</h3>
        <p><strong>Total Services:</strong> {{ count($services) }}</p>
        <p><strong>Total Revenue:</strong> Rp {{ number_format($services->sum('harga'), 0, ',', '.') }}</p>
        <p><strong>Average Price:</strong> Rp {{ number_format($services->avg('harga'), 0, ',', '.') }}</p>
    </div>

    <div class="footer">
        <p>Coffee Shop Management System - Services Report</p>
        <p>This document was automatically generated on {{ date('d F Y \a\t H:i') }}</p>
    </div>
</body>
</html>
