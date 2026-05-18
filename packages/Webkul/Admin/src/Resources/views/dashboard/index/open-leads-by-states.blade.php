<v-dashboard-open-leads-by-states>
    <template #loading>
        <div class="sidebar-widget">
            <div class="sidebar-widget-header">
                <div class="h-5 w-36 rounded shimmer"></div>
            </div>
            <div class="sidebar-widget-body">
                <div class="h-64 rounded-xl shimmer"></div>
            </div>
        </div>
    </template>

    <template #default="{ openLeadsByStates }">
        <div class="sidebar-widget">
            <div class="sidebar-widget-header">
                <h2 class="sidebar-widget-title">{{ __('admin::app.dashboard.open-leads-by-states') }}</h2>
            </div>
            <div class="sidebar-widget-body">
                @if (count($openLeadsByStates) > 0)
                    <div class="funnel-chart-wrapper">
                        <canvas ref="funnelChartRef" style="height: 250px;"></canvas>
                    </div>

                    <div class="mt-4 space-y-2">
                        @foreach ($openLeadsByStates as $lead)
                            <div class="flex items-center justify-between rounded-lg bg-gray-50 px-3 py-2 dark:bg-gray-800/50">
                                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ $lead['label'] }}</span>
                                <span class="text-sm font-bold text-gray-900 dark:text-white">{{ $lead['value'] }}</span>
                            </div>
                        @endforeach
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
</v-dashboard-open-leads-by-states>