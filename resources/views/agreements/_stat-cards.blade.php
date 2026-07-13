<div class="row" style="margin-bottom: 20px;">
    <!-- Total Agreements (Blue) -->
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">Total Agreements</span>
                <h3 class="kpi-card-value">{{ $stats['total'] }}</h3>
                <span class="kpi-card-status">All time agreements</span>
            </div>
            <div class="kpi-card-icon-box kpi-icon-blue">
                <i class="fa fa-file-text"></i>
            </div>
        </div>
    </div>

    <!-- Signed Agreements (Green) -->
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">Signed Agreements</span>
                <h3 class="kpi-card-value">{{ $stats['signed'] }}</h3>
                <span class="kpi-card-status">Legally signed</span>
            </div>
            <div class="kpi-card-icon-box kpi-icon-green">
                <i class="fa fa-check-square"></i>
            </div>
        </div>
    </div>

    <!-- Pending Agreements (Orange) -->
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">Pending Agreements</span>
                <h3 class="kpi-card-value">{{ $stats['pending'] }}</h3>
                <span class="kpi-card-status">Awaiting signature</span>
            </div>
            <div class="kpi-card-icon-box kpi-icon-orange">
                <i class="fa fa-clock-o"></i>
            </div>
        </div>
    </div>

    <!-- Expired Agreements (Red) -->
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">Expired Agreements</span>
                <h3 class="kpi-card-value">{{ $stats['expired'] }}</h3>
                <span class="kpi-card-status">Needs attention</span>
            </div>
            <div class="kpi-card-icon-box kpi-icon-red">
                <i class="fa fa-times-circle"></i>
            </div>
        </div>
    </div>
</div>
