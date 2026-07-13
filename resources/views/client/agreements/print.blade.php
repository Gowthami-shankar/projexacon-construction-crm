<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $agreement->title ?: 'Agreement' }} - Print</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background: #f5f5f5;
            padding: 20px;
        }
        .page {
            background: white;
            max-width: 800px;
            margin: 0 auto;
            padding: 40px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .header {
            border-bottom: 2px solid #007bff;
            margin-bottom: 30px;
            padding-bottom: 20px;
            text-align: center;
        }
        .header h1 {
            font-size: 28px;
            color: #007bff;
            margin-bottom: 5px;
        }
        .header .subtitle {
            color: #666;
            font-size: 14px;
        }
        .content-section {
            margin-bottom: 30px;
        }
        .section-title {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 1px solid #ddd;
        }
        .detail-row {
            display: flex;
            margin-bottom: 12px;
            padding: 8px 0;
        }
        .detail-label {
            font-weight: 600;
            width: 35%;
            color: #555;
        }
        .detail-value {
            width: 65%;
            color: #333;
        }
        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            color: white;
        }
        .status-signed { background-color: #28a745; }
        .status-pending { background-color: #ffc107; color: #333; }
        .status-expired { background-color: #dc3545; }
        .description-box {
            background-color: #f9f9f9;
            border-left: 4px solid #007bff;
            padding: 15px;
            margin: 15px 0;
            border-radius: 4px;
        }
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-size: 12px;
            color: #999;
        }
        .timestamp {
            margin-top: 15px;
            font-size: 11px;
            color: #bbb;
        }
        .signature-section {
            margin-top: 50px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
        }
        .signature-line {
            border-top: 1px solid #333;
            text-align: center;
            padding-top: 10px;
            font-size: 12px;
        }
        @media print {
            body {
                background: white;
                padding: 0;
            }
            .page {
                box-shadow: none;
                padding: 20px;
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="page">
        <!-- Header -->
        <div class="header">
            <h1><i class="fa fa-file-contract"></i> Agreement Document</h1>
            <p class="subtitle">Print-Friendly Version</p>
        </div>

        <!-- Agreement Details -->
        <div class="content-section">
            <div class="section-title">Agreement Information</div>
            <div class="detail-row">
                <div class="detail-label">Title:</div>
                <div class="detail-value">{{ $agreement->title ?: 'Not specified' }}</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Type:</div>
                <div class="detail-value">{{ $agreement->agreement_type ?: 'General Agreement' }}</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Project:</div>
                <div class="detail-value">{{ $agreement->project->project_name ?? 'N/A' }}</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Status:</div>
                <div class="detail-value">
                    @php
                        $isExpired = optional($agreement->end_date)->isPast() ?? false;
                        $statusClass = $agreement->is_signed ? 'signed' : ($isExpired ? 'expired' : 'pending');
                    @endphp
                    <span class="status-badge status-{{ $statusClass }}">
                        @if($agreement->is_signed)
                            Signed
                        @elseif($isExpired)
                            Expired
                        @else
                            {{ $agreement->status ?: 'Pending' }}
                        @endif
                    </span>
                </div>
            </div>
        </div>

        <!-- Dates -->
        <div class="content-section">
            <div class="section-title">Dates</div>
            <div class="detail-row">
                <div class="detail-label">Agreement Date:</div>
                <div class="detail-value">
                    @if($agreement->agreement_date)
                        {{ $agreement->agreement_date->format('d MMMM Y') }}
                    @else
                        Not specified
                    @endif
                </div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Expiration Date:</div>
                <div class="detail-value">
                    @if($agreement->end_date)
                        {{ $agreement->end_date->format('d MMMM Y') }}
                    @else
                        No expiration
                    @endif
                </div>
            </div>
            @if($agreement->is_signed && $agreement->signed_date)
            <div class="detail-row">
                <div class="detail-label">Signed Date:</div>
                <div class="detail-value">{{ $agreement->signed_date->format('d MMMM Y') }}</div>
            </div>
            @endif
        </div>

        <!-- Description -->
        @if($agreement->description)
        <div class="content-section">
            <div class="section-title">Description</div>
            <div class="description-box">
                {!! nl2br(e($agreement->description)) !!}
            </div>
        </div>
        @endif

        <!-- Signed Information -->
        @if($agreement->is_signed)
        <div class="content-section">
            <div class="section-title">Signature Information</div>
            <div class="detail-row">
                <div class="detail-label">Signed By:</div>
                <div class="detail-value">{{ $agreement->signed_by ?: 'Not recorded' }}</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Signature Date:</div>
                <div class="detail-value">
                    @if($agreement->signed_date)
                        {{ $agreement->signed_date->format('d MMMM Y') }}
                    @else
                        Not recorded
                    @endif
                </div>
            </div>
        </div>
        @endif

        <!-- Footer -->
        <div class="footer">
            <p>This is a print-friendly version of the agreement document.</p>
            <div class="timestamp">
                Printed on {{ \Carbon\Carbon::now()->format('d M Y \a\t H:i') }}<br>
                Document ID: {{ $agreement->id }}
            </div>
        </div>
    </div>

    <script>
        window.addEventListener('load', function() {
            window.print();
        });
    </script>
</body>
</html>
