<div class="col-md-{{ $cols ?? 3 }} col-sm-6 col-xs-12">
    <div class="kpi-card">
        <div class="kpi-card-content">
            <span class="kpi-card-title">{{ $label }}</span>
            <h3 class="kpi-card-value">{{ $value }}</h3>
            @if(!empty($subtitle))
                <span class="kpi-card-status">{{ $subtitle }}</span>
            @else
                <span class="kpi-card-status">&nbsp;</span>
            @endif
        </div>
        <div class="kpi-card-icon-box kpi-icon-{{ $color ?? 'blue' }}">
            <i class="fa {{ $icon ?? 'fa-info-circle' }}"></i>
        </div>
    </div>
</div>
