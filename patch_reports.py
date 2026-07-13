from pathlib import Path

p = Path("resources/views/pages/reports/index.blade.php")
lines = p.read_text(encoding="utf-8").splitlines(keepends=True)
start, end = 49, 66
new = """@include('partials.page-header', [
    'title' => 'Reports & Exports',
    'icon' => 'fa-bar-chart',
    'subtitle' => 'Filter, review, print, and export CRM reports.',
    'actions' => '<a href="' . route('reports.print', $query) . '" target="_blank" class="btn btn-default"><i class="fa fa-print"></i> Print</a> <a href="' . route('reports.export', array_merge(['format' => 'pdf'], $query)) . '" class="btn btn-danger"><i class="fa fa-file-pdf-o"></i> PDF</a> <a href="' . route('reports.export', array_merge(['format' => 'excel'], $query)) . '" class="btn btn-success"><i class="fa fa-file-excel-o"></i> Excel</a>',
])

"""
p.write_text("".join(lines[:start]) + new + "\n" + "".join(lines[end:]), encoding="utf-8")
print("ok")
