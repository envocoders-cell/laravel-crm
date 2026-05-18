<v-dashboard-over-all-stats>
    <template #loading>
        <div class="quick-stats-grid">
            @for ($i = 0; $i < 6; $i++)
                <div class="stat-card">
                    <div class="stat-card-inner">
                        <div class="stat-card-icon">
                            <div class="h-6 w-6 rounded shimmer"></div>
                        </div>
                        <div class="mb-2 h-3 w-24 rounded shimmer"></div>
                        <div class="h-6 w-20 rounded shimmer"></div>
                    </div>
                </div>
            @endfor
        </div>
    </template>

    <template #default="{ overAllStats }">
        <div class="quick-stats-grid">
            <!-- Average Lead Value -->
            <div class="stat-card stat-card--purple animate-fade-in-up animate-delay-1">
                <div class="stat-card-inner">
                    <div class="stat-card-bg-shape"></div>
                    <div class="stat-card-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </div>
                    <p class="stat-card-label">{{ __('admin::app.dashboard.average-lead-value') }}</p>
                    <p class="stat-card-value">{{ core()->formatPrice(overAllStats.average_lead_value) }}</p>
                </div>
            </div>

            <!-- Total Leads -->
            <div class="stat-card stat-card--blue animate-fade-in-up animate-delay-2">
                <div class="stat-card-inner">
                    <div class="stat-card-bg-shape"></div>
                    <div class="stat-card-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                        </svg>
                    </div>
                    <p class="stat-card-label">{{ __('admin::app.dashboard.total-leads') }}</p>
                    <p class="stat-card-value">{{ overAllStats.total_leads }}</p>
                </div>
            </div>

            <!-- Average Leads Per Day -->
            <div class="stat-card stat-card--emerald animate-fade-in-up animate-delay-3">
                <div class="stat-card-inner">
                    <div class="stat-card-bg-shape"></div>
                    <div class="stat-card-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941" />
                        </svg>
                    </div>
                    <p class="stat-card-label">{{ __('admin::app.dashboard.average-leads-per-day') }}</p>
                    <p class="stat-card-value">{{ number_format(overAllStats.average_leads_per_day, 1) }}</p>
                </div>
            </div>

            <!-- Total Quotations -->
            <div class="stat-card stat-card--amber animate-fade-in-up animate-delay-4">
                <div class="stat-card-inner">
                    <div class="stat-card-bg-shape"></div>
                    <div class="stat-card-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                        </svg>
                    </div>
                    <p class="stat-card-label">{{ __('admin::app.dashboard.total-quotations') }}</p>
                    <p class="stat-card-value">{{ overAllStats.total_quotations }}</p>
                </div>
            </div>

            <!-- Total Persons -->
            <div class="stat-card stat-card--rose animate-fade-in-up animate-delay-5">
                <div class="stat-card-inner">
                    <div class="stat-card-bg-shape"></div>
                    <div class="stat-card-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                        </svg>
                    </div>
                    <p class="stat-card-label">{{ __('admin::app.dashboard.total-persons') }}</p>
                    <p class="stat-card-value">{{ overAllStats.total_persons }}</p>
                </div>
            </div>

            <!-- Total Organizations -->
            <div class="stat-card stat-card--cyan animate-fade-in-up animate-delay-6">
                <div class="stat-card-inner">
                    <div class="stat-card-bg-shape"></div>
                    <div class="stat-card-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                        </svg>
                    </div>
                    <p class="stat-card-label">{{ __('admin::app.dashboard.total-organizations') }}</p>
                    <p class="stat-card-value">{{ overAllStats.total_organizations }}</p>
                </div>
            </div>
        </div>
    </template>
</v-dashboard-over-all-stats>