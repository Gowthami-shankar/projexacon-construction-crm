from pathlib import Path

reports = Path("resources/views/pages/reports/index.blade.php")
text = reports.read_text(encoding="utf-8")
old = """<motion class="row">
    <div class="col-sm-8">
        <h3>Reports & Exports</h3>
        <p class="text-muted">Filter, review, print, and export CRM reports.</p>
    </div>
    <div class="col-sm-4 text-right" style="margin-top:20px;">
        <a href="{{ route('reports.print', $query) }}" target="_blank" class="btn btn-default">
            <i class="bi bi-printer"></i> Print
        </a>
        <a href="{{ route('reports.export', array_merge(['format' => 'pdf'], $query)) }}" class="btn btn-danger">
            <i class="bi bi-file-earmark-pdf"></i> PDF
        </a>
        <a href="{{ route('reports.export', array_merge(['format' => 'excel'], $query)) }}" class="btn btn-success">
            <i class="bi bi-file-earmark-spreadsheet"></i> Excel
        </a>
    </div>
</div>""".replace("<motion", "<motion").replace("motion", "div")

new = """@include('partials.page-header', [
    'title' => 'Reports & Exports',
    'icon' => 'fa-bar-chart',
    'subtitle' => 'Filter, review, print, and export CRM reports.',
    'actions' => '<a href="' . route('reports.print', $query) . '" target="_blank" class="btn btn-default"><i class="fa fa-print"></i> Print</a> <a href="' . route('reports.export', array_merge(['format' => 'pdf'], $query)) . '" class="btn btn-danger"><i class="fa fa-file-pdf-o"></i> PDF</a> <a href="' . route('reports.export', array_merge(['format' => 'excel'], $query)) . '" class="btn btn-success"><i class="fa fa-file-excel-o"></i> Excel</a>',
])"""

# build old without motion typo
old = """<div class="row">
    <motion class="col-sm-8">
        <h3>Reports & Exports</h3>
        <p class="text-muted">Filter, review, print, and export CRM reports.</p>
    </div>
    <div class="col-sm-4 text-right" style="margin-top:20px;">
        <a href="{{ route('reports.print', $query) }}" target="_blank" class="btn btn-default">
            <i class="bi bi-printer"></i> Print
        </a>
        <a href="{{ route('reports.export', array_merge(['format' => 'pdf'], $query)) }}" class="btn btn-danger">
            <i class="bi bi-file-earmark-pdf"></i> PDF
        </a>
        <a href="{{ route('reports.export', array_merge(['format' => 'excel'], $query)) }}" class="btn btn-success">
            <i class="bi bi-file-earmark-spreadsheet"></i> Excel
        </a>
    </motion>
</div>"""
old = old.replace("<motion", "<div").replace("</motion>", "</motion>").replace("</motion>", "</div>")

if old not in text:
    # try exact from file
    start = text.find('<motion class="row">')
    if start == -1:
        start = text.find('<div class="row">\n    <div class="col-sm-8">\n        <h3>Reports')
    if start != -1:
        end = text.find("</motion>\n\n<div class=\"row\">", start)
        if end == -1:
            end = text.find("</motion>\n\n<div class=\"row\">", start)
        if end == -1:
            end = text.find("</div>\n\n<div class=\"row\">", start)
            if end != -1:
                end += len("</div>")
        if end != -1:
            text = text[:start] + new + text[end:]
            reports.write_text(text, encoding="utf-8")
            print("reports patched via slice")
        else:
            print("reports end not found", start)
    else:
        print("reports start not found")
else:
    text = text.replace(old, new)
    reports.write_text(text, encoding="utf-8")
    print("reports replaced")
