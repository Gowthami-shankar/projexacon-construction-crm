<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $agreement->displayTitle() }} - Print</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        body { font-family: Arial, Helvetica, sans-serif; line-height: 1.6; color: #333; background: #f5f5f5; padding: 20px; margin: 0; }
        .page { background: #fff; max-width: 800px; margin: 0 auto; padding: 40px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .header { border-bottom: 2px solid #337ab7; margin-bottom: 30px; padding-bottom: 20px; text-align: center; }
        .header h1 { font-size: 26px; color: #337ab7; margin-bottom: 5px; }
        .section-title { font-size: 16px; font-weight: 700; margin-bottom: 12px; padding-bottom: 8px; border-bottom: 1px solid #ddd; }
        .detail-row { margin-bottom: 10px; }
        .detail-label { font-weight: 700; color: #555; }
        .status-badge { display: inline-block; padding: 6px 12px; border-radius: 4px; font-size: 12px; font-weight: 700; color: #fff; }
        .status-signed { background: #5cb85c; }
        .status-pending { background: #f0ad4e; color: #333; }
        .status-expired { background: #d9534f; }
        .description-box { background: #f9f9f9; border-left: 4px solid #337ab7; padding: 15px; margin: 15px 0; }
        .footer { margin-top: 40px; padding-top: 20px; border-top: 1px solid #ddd; text-align: center; font-size: 12px; color: #999; }
        @media print { body { background: #fff; padding: 0; } .page { box-shadow: none; max-width: 100%; } }
    </style>
</head>
<body>
    <div class="page">
        <div class="header">
            <h1><i class="fa fa-file-text"></i> Agreement Document</h1>
            <p>ProjexaCon — Print-Friendly Version</p>
        </div>

        <div class="section-title">Agreement Information</div>
        <div class="detail-row"><span class="detail-label">Title: </span>{{ $agreement->displayTitle() }}</div>
        <div class="detail-row"><span class="detail-label">Type: </span>{{ $agreement->agreement_type ?: 'General Agreement' }}</div>
        <div class="detail-row"><span class="detail-label">Project: </span>{{ $agreement->project->project_name ?? 'N/A' }}</div>
        @if(isset($agreement->client))
        <div class="detail-row"><span class="detail-label">Client: </span>{{ $agreement->client->name ?? 'N/A' }}</div>
        @endif
        <div class="detail-row">
            <span class="detail-label">Status: </span>
            @php $statusSlug = strtolower($agreement->resolvedStatus()); @endphp
            <span class="status-badge status-{{ $statusSlug }}">{{ $agreement->resolvedStatus() }}</span>
        </div>

        <div class="section-title" style="margin-top:25px;">Dates</div>
        <div class="detail-row"><span class="detail-label">Agreement Date: </span>{{ optional($agreement->agreement_date)->format('d M Y') ?: 'Not specified' }}</div>
        <div class="detail-row"><span class="detail-label">Expiration: </span>{{ optional($agreement->end_date)->format('d M Y') ?: 'No expiration' }}</div>
        @if($agreement->is_signed && $agreement->signed_date)
        <div class="detail-row"><span class="detail-label">Signed Date: </span>{{ $agreement->signed_date->format('d M Y') }}</div>
        @endif

        @if($agreement->description)
        <div class="section-title" style="margin-top:25px;">Description</div>
        <div class="description-box">{!! nl2br(e($agreement->description)) !!}</div>
        @endif

        @if($agreement->is_signed)
        <div class="section-title" style="margin-top:25px;">Signature</div>
        <div class="detail-row"><span class="detail-label">Signed By: </span>{{ $agreement->signed_by ?: 'Not recorded' }}</div>
        @endif

        <div class="footer">
            <p>Printed on {{ now()->format('d M Y H:i') }} · Document ID: {{ $agreement->id }}</p>
        </div>
    </div>
    <script>window.addEventListener('load', function () { window.print(); });</script>
</body>
</html>
