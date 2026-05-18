<v-dashboard-revenue-by-sources>
    <template #loading>
        <div class="sidebar-widget">
            <div class="sidebar-widget-header">
                <div class="h-5 w-36 rounded shimmer"></div>
            </div>
            <div class="sidebar-widget-body">
                <div class="h-48 rounded-xl shimmer"></div>
            </div>
        </div>
    </template>

    <template #default="{ revenueBySources }">
        <div class="sidebar-widget">
            <div class="sidebar-widget-header">
                <h2 class="sidebar-widget-title">{{ __('admin::app.dashboard.revenue-by-sources') }}</h2>
            </div>
            <div class="sidebar-widget-body">
                @if (count($revenueBySources) > 0)
                    <div class="doughnut-section">
                        <div class="chart-container" style="height: 200px; max-width: 200px;">
                            <canvas ref="doughnutChartRef"></canvas>
                        </div>

                        <div class="doughnut-legend">
                            @foreach ($revenueBySources as $source)
                                <div class="doughnut-legend-item">
                                    <span class="chart-legend-dot" style="background: {{ $source['color'] }};"></span>
                                    <span class="chart-legend-label">{{ $source['label'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="dashboard-empty">
                        <img src="{{ asset('images/empty-charts.svg') }}" alt="" />
                        <p class="dashboard-empty-title">{{ __('admin::app.dashboard.no-records') }}</p>
                    </div>
                @endif
            </div>
        </div>
    </template>
</v-dashboard-revenue-by-sources>