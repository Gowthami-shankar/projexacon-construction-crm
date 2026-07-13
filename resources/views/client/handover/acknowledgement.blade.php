<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Handover Acknowledgment</title>
    <link href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        body{background:#f3f4f6;color:#1f2937;font-family:Arial,Helvetica,sans-serif;padding:24px;}
        .ack-page{max-width:850px;margin:0 auto;background:#fff;border-radius:8px;box-shadow:0 8px 24px rgba(15,23,42,.08);padding:34px;}
        .ack-header{border-bottom:3px solid #1f3c88;padding-bottom:16px;margin-bottom:24px;}
        .brand-title{font-size:28px;font-weight:700;color:#111827;margin:0;}
        .brand-subtitle{font-size:12px;color:#6b7280;text-transform:uppercase;letter-spacing:.4px;margin-top:4px;}
        .approval-badge{display:inline-block;background:#dff0d8;color:#3c763d;border-radius:4px;padding:6px 10px;font-weight:700;}
        .detail-table th{width:32%;background:#f8fafc;}
        .signature-box{border:1px solid #dbe4f0;border-radius:6px;padding:12px;min-height:95px;background:#f8fafc;}
        .signature-box img{max-width:220px;max-height:90px;background:#fff;padding:6px;border:1px solid #e5e7eb;border-radius:4px;}
        .print-actions{max-width:850px;margin:0 auto 15px;text-align:right;}
        @media print{
            body{background:#fff;padding:0;}
            .ack-page{box-shadow:none;max-width:100%;border-radius:0;}
            .print-actions{display:none;}
        }
    </style>
</head>
<body>
<div class="print-actions">
    <button onclick="window.print()" class="btn btn-primary"><i class="glyphicon glyphicon-print"></i> Print Acknowledgment</button>
</div>

<div class="ack-page">
    <div class="row ack-header">
        <div class="col-sm-7">
            <h1 class="brand-title">ProjexaCon</h1>
            <div class="brand-subtitle">Smart Construction CRM</div>
        </div>
        <div class="col-sm-5 text-right">
            <h2 style="margin:0;color:#1f3c88;font-weight:700;">Handover Acknowledgment</h2>
            <p style="margin:6px 0 0;"><span class="approval-badge">{{ $handover->client_approval_status }}</span></p>
        </div>
    </div>

    <table class="table table-bordered detail-table">
        <tr>
            <th>Project</th>
            <td>{{ $handover->project->project_name ?? 'Project Handover' }}</td>
        </tr>
        <tr>
            <th>Client</th>
            <td>{{ $handover->client->name ?? 'Client' }}</td>
        </tr>
        <tr>
            <th>Handover Date</th>
            <td>{{ optional($handover->handover_date)->format('d M Y') ?: 'Pending' }}</td>
        </tr>
        <tr>
            <th>Approval Date</th>
            <td>{{ optional($handover->approval_date)->format('d M Y, h:i A') }}</td>
        </tr>
        <tr>
            <th>Approved By</th>
            <td>{{ $handover->approvedBy->name ?? 'Client' }}</td>
        </tr>
        <tr>
            <th>Checklist Status</th>
            <td>{{ $handover->checklist_status ?: 'Completed' }}</td>
        </tr>
        <tr>
            <th>Client Remarks</th>
            <td>{{ $handover->client_remarks ?: 'No remarks added.' }}</td>
        </tr>
    </table>

    <h4 style="font-weight:700;margin-top:24px;">Client Signature</h4>
    <div class="signature-box">
        @if($handover->signature_path)
            <img src="{{ route('handover.signature', $handover) }}" alt="Client signature">
        @else
            <span class="text-muted">No signature image uploaded. Approval was recorded electronically.</span>
        @endif
    </div>

    <p class="text-muted" style="margin-top:24px;">
        This acknowledgment confirms the client has reviewed and approved the project handover package in the ProjexaCon client portal.
    </p>
</div>
</body>
</html>
