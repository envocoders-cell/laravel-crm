<v-dashboard-total-leads>
    <template #loading>
        <div class="dash-card">
            <div class="dash-card-header">
                <div class="h-5 w-32 rounded shimmer"></div>
            </div>
            <div class="dash-card-body">
                <div class="h-64 rounded-xl shimmer"></div>
            </div>
        </div>
    </template>

    <template #default="{ totalLeads }">
        <div class="dash-card">
            <div class="dash-card-header">
                <h2 class="dash-card-title">{{ __('admin::app.dashboard.total-leads') }}</h2>
            </div>
            <div class="dash-card-body">
                <div class="chart-container" style="height: 280px;">
                    <canvas ref="totalLeadsChartRef"></canvas>
                </div>

                <div class="chart-legend">
                    <div class="chart-legend-item">
                        <span class="chart-legend-dot" style="background: #8979FF;"></span>
                        <span class="chart-legend-label">{{ __('admin::app.dashboard.total-leads') }}</span>
                    </div>
                    <div class="chart-legend-item">
                        <span class="chart-legend-dot" style="background: #63CFE5;"></span>
                        <span class="chart-legend-label">{{ __('admin::app.dashboard.won-leads') }}</span>
                    </div>
                    <div class="chart-legend-item">
                        <span class="chart-legend-dot" style="background: #FFA8A1;"></span>
                        <span class="chart-legend-label">{{ __('admin::app.dashboard.lost-leads') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </template>
</v-dashboard-total-leads>