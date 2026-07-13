<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $report['title'] }}</title>
    <link href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        body { padding: 24px; font-family: Arial, Helvetica, sans-serif; }
        .print-header { border-bottom: 2px solid #111827; margin-bottom: 20px; padding-bottom: 12px; }
        table { font-size: 12px; }
        @media print {
            .no-print { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body>
    <div class="print-header">
        <h3>{{ $report['title'] }}</h3>
        <p class="text-muted">ProjexaCon | Generated {{ $report['generated_at']->format('d M Y h:i A') }}</p>
    </div>

    @include('pages.reports._table')

    <div class="no-print text-right">
        <button onclick="window.print()" class="btn btn-primary">Print Report</button>
    </div>
</body>
</html>
