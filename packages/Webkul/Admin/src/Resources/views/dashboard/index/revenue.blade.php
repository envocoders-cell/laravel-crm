<v-dashboard-revenue-stats>
    <template #loading>
        <div class="dash-card">
            <div class="dash-card-header">
                <div class="h-5 w-32 rounded shimmer"></div>
            </div>
            <div class="dash-card-body">
                <div class="revenue-card">
                    <div class="h-48 rounded-xl shimmer"></div>
                    <div class="h-48 rounded-xl shimmer"></div>
                </div>
            </div>
        </div>
    </template>

    <template #default="{ revenueStats }">
        <div class="dash-card">
            <div class="dash-card-header">
                <h2 class="dash-card-title">{{ __('admin::app.dashboard.revenue') }}</h2>
            </div>
            <div class="dash-card-body">
                <div class="revenue-card">
                    <!-- Won Revenue -->
                    <div class="revenue-stat revenue-stat--won">
                        <div>
                            <p class="revenue-stat-label">{{ __('admin::app.dashboard.won-revenue') }}</p>
                            <p class="revenue-stat-value text-won">{{ core()->formatPrice(revenueStats.won_revenue ?? 0) }}</p>
                        </div>
                        <div class="chart-container" style="height: 120px;">
                            <canvas ref="wonChartRef"></canvas>
                        </div>
                    </div>

                    <!-- Lost Revenue -->
                    <div class="revenue-stat revenue-stat--lost">
                        <div>
                            <p class="revenue-stat-label">{{ __('admin::app.dashboard.lost-revenue') }}</p>
                            <p class="revenue-stat-value text-lost">{{ core()->formatPrice(revenueStats.lost_revenue ?? 0) }}</p>
                        </div>
                        <div class="chart-container" style="height: 120px;">
                            <canvas ref="lostChartRef"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Revenue Chart -->
                <div class="chart-container mt-4" style="height: 220px;">
                    <canvas ref="revenueChartRef"></canvas>
                </div>

                <div class="chart-legend">
                    <div class="chart-legend-item">
                        <span class="chart-legend-dot" style="background: #10b981;"></span>
                        <span class="chart-legend-label">{{ __('admin::app.dashboard.won-revenue') }}</span>
                    </div>
                    <div class="chart-legend-item">
                        <span class="chart-legend-dot" style="background: #f43f5e;"></span>
                        <span class="chart-legend-label">{{ __('admin::app.dashboard.lost-revenue') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </template>
</v-dashboard-revenue-stats>