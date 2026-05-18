<v-dashboard-revenue-by-types>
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

    <template #default="{ revenueByTypes }">
        <div class="sidebar-widget">
            <div class="sidebar-widget-header">
                <h2 class="sidebar-widget-title">{{ __('admin::app.dashboard.revenue-by-types') }}</h2>
            </div>
            <div class="sidebar-widget-body">
                @if (count($revenueByTypes) > 0)
                    <div class="doughnut-section">
                        <div class="chart-container" style="height: 200px; max-width: 200px;">
                            <canvas ref="doughnutChartRef"></canvas>
                        </div>

                        <div class="doughnut-legend">
                            @foreach ($revenueByTypes as $type)
                                <div class="doughnut-legend-item">
                                    <span class="chart-legend-dot" style="background: {{ $type['color'] }};"></span>
                                    <span class="chart-legend-label">{{ $type['label'] }}</span>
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
</v-dashboard-revenue-by-types>