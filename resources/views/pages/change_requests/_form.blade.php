@if($errors->any())
<div class="alert alert-danger">
    <ul style="margin-bottom: 0;">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="panel panel-default">
    <div class="panel-heading">
        <strong>Request Details</strong>
    </div>
    <div class="panel-body">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Client</label>
                    <select name="client_id" class="form-control" required>
                        <option value="">Select Client</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" {{ (string) old('client_id', $changeRequest->client_id ?? '') === (string) $client->id ? 'selected' : '' }}>
                                {{ $client->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Project</label>
                    <select name="project_id" class="form-control" required>
                        <option value="">Select Project</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}" {{ (string) old('project_id', $changeRequest->project_id ?? '') === (string) $project->id ? 'selected' : '' }}>
                                {{ $project->project_name }}{{ $project->client ? ' - ' . $project->client->name : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="form-group">
            <label>Request Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $changeRequest->title ?? '') }}" required>
        </div>

        <div class="form-group">
            <label>Change Description</label>
            <textarea name="description" rows="4" class="form-control" required>{{ old('description', $changeRequest->description ?? '') }}</textarea>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Requested Date</label>
                    <input type="date" name="requested_date" class="form-control" value="{{ old('requested_date', isset($changeRequest) && $changeRequest->requested_date ? $changeRequest->requested_date->format('Y-m-d') : now()->format('Y-m-d')) }}" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control" required>
                        @foreach($statuses as $status)
                            <option value="{{ $status }}" {{ old('status', $changeRequest->status ?? \App\Models\ChangeRequest::STATUS_PENDING) === $status ? 'selected' : '' }}>
                                {{ $status }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="form-group">
            <label>Notes / Comments</label>
            <textarea name="notes" rows="4" class="form-control">{{ old('notes', $changeRequest->notes ?? '') }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">
            <i class="bi bi-check2"></i> {{ $submitLabel }}
        </button>
        <a href="{{ route('change_requests.index') }}" class="btn btn-default">Cancel</a>
    </div>
</div>
