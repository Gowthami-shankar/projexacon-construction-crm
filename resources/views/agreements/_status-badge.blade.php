<span class="badge badge-{{ $agreement->statusBadgeClass() }} badge-status">
    <i class="fa {{ $agreement->statusIcon() }}"></i> {{ $agreement->resolvedStatus() }}
</span>
