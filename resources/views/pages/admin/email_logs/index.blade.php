@extends('layout.app')

@section('title', 'Email Logs Analyzer - ProjexaCon')

@push('styles')
<style>
    .log-container {
        background: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }
    .filter-panel {
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        padding: 15px;
        margin-bottom: 20px;
    }
    .stack-trace-box {
        background: #1e1e1e;
        color: #f1f1f1;
        font-family: monospace;
        font-size: 11px;
        padding: 15px;
        border-radius: 6px;
        overflow-x: auto;
        white-space: pre-wrap;
        max-height: 250px;
        border: 1px solid #333;
        margin-top: 10px;
    }
    .status-badge-pending {
        background: #fcf8e3;
        color: #8a6d3b;
        border: 1px solid #faebcc;
    }
</style>
@endpush

@section('content')
@include('partials.page-header', [
    'title' => 'Email Delivery Logs',
    'icon' => 'fa-envelope-open-o',
    'subtitle' => 'Track, inspect, troubleshoot, and retry automated CRM email deliveries.',
])

@if(session('success'))
<div class="alert alert-success alert-dismissible" role="alert">
    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible" role="alert">
    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
    <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
</div>
@endif

<div class="log-container">
    
    <!-- Search & Filters -->
    <div class="filter-panel">
        <form action="{{ route('admin.email_logs.index') }}" method="GET" class="form-inline">
            <div class="form-group" style="margin-right: 15px;">
                <label for="search" class="sr-only">Search</label>
                <div class="input-group">
                    <span class="input-group-addon"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control" id="search" name="search" placeholder="Recipient, Subject, Type" value="{{ request('search') }}" style="min-width: 250px;">
                </div>
            </div>

            <div class="form-group" style="margin-right: 15px;">
                <label for="status" style="margin-right: 5px;">Status:</label>
                <select name="status" id="status" class="form-control">
                    <option value="">All Statuses</option>
                    <option value="Sent" {{ request('status') === 'Sent' ? 'selected' : '' }}>Sent</option>
                    <option value="Failed" {{ request('status') === 'Failed' ? 'selected' : '' }}>Failed</option>
                    <option value="Pending" {{ request('status') === 'Pending' ? 'selected' : '' }}>Pending</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary"><i class="bi bi-funnel"></i> Filter</button>
            <a href="{{ route('admin.email_logs.index') }}" class="btn btn-default"><i class="bi bi-arrow-counterclockwise"></i> Reset</a>
        </form>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table table-hover table-striped">
            <thead>
                <tr>
                    <th style="width: 200px;">Recipient</th>
                    <th>Subject</th>
                    <th style="width: 100px;">Status</th>
                    <th style="width: 60px; text-align: center;">Tries</th>
                    <th style="width: 160px;">Delivery Date</th>
                    <th style="width: 150px;" class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                <tr>
                    <td style="font-weight: 600; color: #374151;">
                        {{ $log->recipient }}
                        <div style="font-size: 10px; color: #9ca3af; font-weight: normal; margin-top: 2px;">
                            {{ class_basename($log->mailable_class) }}
                        </div>
                    </td>
                    <td>{{ $log->subject }}</td>
                    <td>
                        @if($log->status === 'Sent')
                            <span class="status-pill status-completed"><i class="bi bi-check-circle"></i> Sent</span>
                        @elseif($log->status === 'Failed')
                            <span class="status-pill status-cancelled"><i class="bi bi-exclamation-octagon"></i> Failed</span>
                        @else
                            <span class="status-pill status-badge-pending"><i class="bi bi-clock-history"></i> Pending</span>
                        @endif
                    </td>
                    <td style="text-align: center; font-weight: bold;">
                        {{ $log->attempts }}
                    </td>
                    <td style="font-size: 13px; color: #4b5563;">
                        @if($log->sent_at)
                            <div>{{ $log->sent_at->format('d M Y') }}</div>
                            <small class="text-muted">{{ $log->sent_at->format('h:i A') }}</small>
                        @elseif($log->failed_at)
                            <div class="text-danger">{{ $log->failed_at->format('d M Y') }}</div>
                            <small class="text-danger">{{ $log->failed_at->format('h:i A') }}</small>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td class="text-right">
                        <!-- Preview Button -->
                        @if($log->body)
                            <button type="button" class="btn btn-info btn-xs preview-btn" data-id="{{ $log->id }}">
                                <i class="bi bi-eye"></i> Preview
                            </button>
                            <script type="text/template" id="email-body-{{ $log->id }}">{!! $log->body !!}</script>
                        @endif

                        <!-- Retry Button -->
                        @if($log->status === 'Failed')
                            <a href="{{ route('admin.email_logs.retry', $log) }}" class="btn btn-warning btn-xs" onclick="return confirm('Attempt redelivery for this email?');">
                                <i class="bi bi-send-dash"></i> Retry
                            </a>
                        @endif
                    </td>
                </tr>

                <!-- If Failed, Collapsible Error Row -->
                @if($log->status === 'Failed' && $log->error_message)
                <tr class="warning">
                    <td colspan="6" style="padding-top: 0; border-top: none;">
                        <div style="padding-left: 20px;">
                            <a href="#collapse-err-{{ $log->id }}" data-toggle="collapse" class="text-danger" style="font-size: 12px; font-weight: 700; text-decoration: none;">
                                <i class="bi bi-bug"></i> View Exception Stack Trace <span class="caret"></span>
                            </a>
                            <div id="collapse-err-{{ $log->id }}" class="collapse">
                                <div class="stack-trace-box">{{ $log->error_message }}</div>
                            </div>
                        </div>
                    </td>
                </tr>
                @endif

                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted" style="padding: 40px 0;">
                        <i class="bi bi-envelope" style="font-size: 32px; display: block; margin-bottom: 10px; color: #cbd5e1;"></i>
                        No email history found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div style="margin-top: 15px; text-align: center;">
        {!! $logs->links() !!}
    </div>

</div>

<!-- Interactive Iframe Preview Modal -->
<div class="modal fade" id="previewModal" tabindex="-1" role="dialog" aria-labelledby="previewModalLabel">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" style="border-radius: 8px; border: none; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.15);">
            <div class="modal-header" style="background-color: #1f2937; color: white; border-bottom: 2px solid #3b82f6;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: white; opacity: 0.8;"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="previewModalLabel" style="font-weight: 700;"><i class="bi bi-envelope-paper"></i> Email Render Preview</h4>
            </div>
            <div class="modal-body" style="padding: 0; background-color: #f3f4f6;">
                <iframe id="previewIframe" style="width: 100%; height: 550px; border: none; display: block; background-color: #f3f4f6;"></iframe>
            </div>
            <div class="modal-footer" style="margin-top: 0;">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close Preview</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('.preview-btn').on('click', function() {
            var logId = $(this).data('id');
            var rawHtml = $('#email-body-' + logId).html();
            
            // Get iframe and write contents
            var iframe = document.getElementById('previewIframe');
            var doc = iframe.contentDocument || iframe.contentWindow.document;
            
            doc.open();
            doc.write(rawHtml);
            doc.close();
            
            // Show modal
            $('#previewModal').modal('show');
        });
    });
</script>
@endpush
