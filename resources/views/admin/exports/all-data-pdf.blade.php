<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Complete Data Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            margin: 15px;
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
            font-size: 22px;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .section {
            margin-bottom: 40px;
            page-break-inside: avoid;
        }
        .section-title {
            font-size: 16px;
            font-weight: bold;
            color: #333;
            margin-bottom: 15px;
            padding: 8px 0;
            border-bottom: 1px solid #ddd;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 6px;
            text-align: left;
        }
        .table th {
            background-color: #f8f9fa;
            font-weight: bold;
            color: #333;
            font-size: 10px;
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
            font-size: 9px;
            color: #666;
        }
        .summary-box {
            background-color: #e9ecef;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .stats-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Complete Data Report</h1>
        <p>Coffee Shop Management System</p>
        <p>Generated on: {{ date('d F Y, H:i') }}</p>
    </div>

    <!-- Services Section -->
    <div class="section">
        <div class="section-title">Services ({{ count($services) }} items)</div>
        
        <div class="summary-box">
            <div class="stats-row">
                <span><strong>Total Services:</strong> {{ count($services) }}</span>
                <span><strong>Total Revenue:</strong> Rp {{ number_format($services->sum('harga'), 0, ',', '.') }}</span>
            </div>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th width="8%">ID</th>
                    <th width="30%">Service Name</th>
                    <th width="45%">Description</th>
                    <th width="17%">Price</th>
                </tr>
            </thead>
            <tbody>
                @foreach($services as $service)
                <tr>
                    <td>{{ $service->id }}</td>
                    <td>{{ $service->nama }}</td>
                    <td>{{ Str::limit($service->deskripsi, 70) }}</td>
                    <td class="price">Rp {{ number_format($service->harga, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Coffee Menu Section -->
    <div class="section">
        <div class="section-title">Coffee Menu ({{ count($coffeeItems) }} items)</div>
        
        <div class="summary-box">
            <div class="stats-row">
                <span><strong>Total Items:</strong> {{ count($coffeeItems) }}</span>
                <span><strong>Hot Coffee:</strong> {{ count(array_filter($coffeeItems, function($item) { return $item['category'] == 'Hot Coffee'; })) }}</span>
                <span><strong>Cold Coffee:</strong> {{ count(array_filter($coffeeItems, function($item) { return $item['category'] == 'Cold Coffee'; })) }}</span>
            </div>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th width="8%">ID</th>
                    <th width="25%">Coffee Name</th>
                    <th width="40%">Description</th>
                    <th width="12%">Category</th>
                    <th width="15%">Price</th>
                </tr>
            </thead>
            <tbody>
                @foreach($coffeeItems as $item)
                <tr>
                    <td>{{ $item['id'] }}</td>
                    <td>{{ $item['name'] }}</td>
                    <td>{{ Str::limit($item['description'], 50) }}</td>
                    <td>{{ $item['category'] }}</td>
                    <td class="price">Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- FAQ Section -->
    <div class="section">
        <div class="section-title">FAQ ({{ count($faqs) }} items)</div>
        
        <div class="summary-box">
            <div class="stats-row">
                <span><strong>Total FAQ Items:</strong> {{ count($faqs) }}</span>
                <span><strong>Last Updated:</strong> {{ $faqs->max('updated_at') ? $faqs->max('updated_at')->format('d M Y') : 'N/A' }}</span>
            </div>
        </div>

        @foreach($faqs as $index => $faq)
        <div style="margin-bottom: 15px; padding: 10px; border: 1px solid #ddd; border-radius: 3px;">
            <div style="font-weight: bold; margin-bottom: 5px;">{{ $index + 1 }}. {{ $faq->tanya }}</div>
            <div style="color: #555;">{{ Str::limit($faq->jawab, 150) }}</div>
        </div>
        @endforeach
    </div>

    <div class="footer">
        <p>Coffee Shop Management System - Complete Data Report</p>
        <p>This document was automatically generated on {{ date('d F Y \a\t H:i') }}</p>
    </div>
</body>
</html>
