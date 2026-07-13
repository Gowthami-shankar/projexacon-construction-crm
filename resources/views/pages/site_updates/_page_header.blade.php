@include('partials.page-header', [
    'title' => $title,
    'icon' => 'fa-wrench',
    'subtitle' => 'Site management, daily reporting, and field updates.',
    'breadcrumb' => '<ol class="breadcrumb"><li><a href="' . route('site_updates.daily') . '">Site Management</a></li><li class="active">' . e($title) . '</li></ol>',
])
