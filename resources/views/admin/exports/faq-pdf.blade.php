<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>FAQ Report</title>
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
        .faq-item {
            margin-bottom: 20px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: #f9f9f9;
        }
        .question {
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
            font-size: 14px;
        }
        .answer {
            color: #555;
            line-height: 1.5;
        }
        .faq-number {
            color: #007bff;
            font-weight: bold;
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
        <h1>FAQ Report</h1>
        <p>Generated on: {{ date('d F Y, H:i') }}</p>
        <p>Total FAQ Items: {{ count($faqs) }}</p>
    </div>

    @foreach($faqs as $index => $faq)
    <div class="faq-item">
        <div class="question">
            <span class="faq-number">{{ $index + 1 }}.</span> {{ $faq->tanya }}
        </div>
        <div class="answer">
            {{ $faq->jawab }}
        </div>
    </div>
    @endforeach

    <div class="summary">
        <h3>Summary</h3>
        <p><strong>Total FAQ Items:</strong> {{ count($faqs) }}</p>
        <p><strong>Last Updated:</strong> {{ $faqs->max('updated_at') ? $faqs->max('updated_at')->format('d F Y') : 'N/A' }}</p>
    </div>

    <div class="footer">
        <p>Coffee Shop Management System - FAQ Report</p>
        <p>This document was automatically generated on {{ date('d F Y \a\t H:i') }}</p>
    </div>
</body>
</html>
