@include('client.dashboard'){{--

@section('title', 'Client Portal - ProjexaCon')

@section('content')
@include('partials.page-header', [
    'title' => 'Welcome to Your Dashboard',
    'icon' => 'fa-dashboard',
    'subtitle' => 'Client portal preview and linked project overview.',
])

<div class="row">
    <!-- Projects -->
    <div class="col-md-12">
        <div class="panel panel-primary">
            <div class="panel-heading">Your Active Projects</div>
            <div class="panel-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Project Name</th>
                            <th>Status</th>
                            <th>Progress</th>
                            <th>Last Update</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($projects as $project)
                        <tr>
                            <td>{{ $project->project_name }}</td>
                            <td><span class="label label-success">{{ $project->status }}</span></td>
                            <td>
                                <div class="progress" style="height:10px; margin-bottom:0;">
                                    <div class="progress-bar" role="progressbar" style="width: {{ $project->progress }}%;"></div>
                                </div>
                                <small>{{ $project->progress }}%</small>
                            </td>
                            <td>{{ $project->updated_at->format('d-M-Y') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center">No projects assigned yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent Site Updates -->
    <div class="col-md-6">
        <div class="panel panel-info">
            <div class="panel-heading">Recent Site Activities</div>
            <div class="panel-body" style="max-height: 300px; overflow-y: auto;">
                <ul class="list-group">
                    @forelse($updates as $update)
                    <li class="list-group-item">
                        <strong>{{ $update->project->project_name }}</strong><br>
                        {{ $update->work_done }}
                        <div class="text-muted small">{{ $update->update_date }}</div>
                    </li>
                    @empty
                    <li class="list-group-item">No updates available.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    <!-- Invoices & Agreements -->
    <div class="col-md-6">
        <div class="panel panel-warning">
            <div class="panel-heading">Financials & Agreements</div>
            <div class="panel-body">
                <h4>Invoices</h4>
                <ul class="list-group">
                    @foreach($invoices as $invoice)
                    <li class="list-group-item">
                        {{ $invoice->project->project_name }} - {{ $invoice->invoice_date }}
                        <span class="pull-right">₹{{ number_format($invoice->amount) }} ({{ $invoice->payment_status }})</span>
                    </li>
                    @endforeach
                </ul>
                <hr>
                <h4>Agreements</h4>
                <ul class="list-group">
                    @foreach($agreements as $agreement)
                    <li class="list-group-item">
                        {{ $agreement->agreement_type }} - {{ $agreement->status }}
                        <span class="text-muted small">({{ $agreement->agreement_date }})</span>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection --}}
