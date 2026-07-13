{{-- Shared page header --}}
<div class="page-header-block">
    <div class="row">
        <div class="col-sm-8 page-header-main">
            @if(!empty($breadcrumb))
            <div class="page-header-breadcrumb">{!! $breadcrumb !!}</div>
            @endif
            <h3 class="page-header-title">@if(!empty($icon))<i class="fa {{ $icon }}"></i> @endif{!! $title !!}</h3>
            @if(!empty($subtitle))<p class="page-header-subtitle">{{ $subtitle }}</p>@endif
        </div>
        @if(!empty($meta) || !empty($actions) || !empty($right))
        <div class="col-sm-4 text-right page-header-aside header-actions">
            @if(!empty($meta))<div class="page-header-meta">{!! $meta !!}</div>@endif
            @if(!empty($actions))<div class="page-header-actions">{!! $actions !!}</div>@endif
            @if(!empty($right))
    {!! $right !!}
@endif
        </div>
        @endif
    </div>
</div>
