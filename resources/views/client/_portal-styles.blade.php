@push('styles')
<style>


.portal-card {
    transition: box-shadow 0.2s ease, transform 0.2s ease;
}
.portal-card:hover {
    box-shadow: 0 10px 28px rgba(15, 23, 42, 0.08);
}
.portal-card .card-header {
    font-weight: 700;
    color: #1f2937;
}
.portal-card .card-header i {
    margin-right: 8px;
    color: #337ab7;
}

.portal-table tbody tr {
    transition: background-color 0.2s ease;
}
.portal-table tbody tr:hover {
    background-color: #f9fafb;
}
.portal-table > thead > tr > th {
    padding: 14px 12px;
    border-bottom: 2px solid #e5e7eb;
    background: #f8fafc;
    font-weight: 700;
    color: #374151;
}
.portal-table > tbody > tr > td {
    padding: 14px 12px;
    vertical-align: middle;
}

.portal-actions .btn {
    margin-right: 4px;
    margin-bottom: 4px;
}

.portal-empty-state {
    padding: 40px 20px;
    text-align: center;
}
.portal-empty-state .fa {
    font-size: 48px;
    color: #ddd;
    display: block;
    margin-bottom: 12px;
}

.portal-nested-card {
    box-shadow: none;
    margin-bottom: 15px;
    border-left: 4px solid #337ab7;
    transition: border-color 0.2s ease, background-color 0.2s ease;
}
.portal-nested-card:hover {
    background-color: #fafbfc;
}

.status-pill {
    padding: 5px 12px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 600;
    display: inline-block;
}
</style>
@endpush
