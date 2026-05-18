<v-dashboard-top-selling-products>
    <template #loading>
        <div class="dash-card">
            <div class="dash-card-header">
                <div class="h-5 w-40 rounded shimmer"></div>
            </div>
            <div class="dash-card-body">
                @for ($i = 0; $i < 5; $i++)
                    <div class="flex items-center gap-3 py-3">
                        <div class="h-10 w-10 rounded-lg shimmer"></div>
                        <div class="flex-1 space-y-2">
                            <div class="h-4 w-28 rounded shimmer"></div>
                            <div class="h-3 w-20 rounded shimmer"></div>
                        </div>
                        <div class="text-right space-y-2">
                            <div class="ml-auto h-4 w-16 rounded shimmer"></div>
                            <div class="ml-auto h-3 w-12 rounded shimmer"></div>
                        </div>
                    </div>
                @endfor
            </div>
        </div>
    </template>

    <template #default="{ topSellingProducts }">
        <div class="dash-card">
            <div class="dash-card-header">
                <h2 class="dash-card-title">{{ __('admin::app.dashboard.top-selling-products') }}</h2>
            </div>
            <div class="dash-card-body p-0">
                @if (count($topSellingProducts) > 0)
                    <div class="top-items-list">
                        @foreach ($topSellingProducts as $product)
                            <a href="{{ route('admin.products.view', $product['id']) }}" class="top-item">
                                <div class="top-item-avatar bg-gradient-to-br from-cyan-400 to-blue-500 text-white text-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                                    </svg>
                                </div>
                                <div class="top-item-info">
                                    <p class="top-item-name">{{ $product['name'] }}</p>
                                    <p class="top-item-detail">{{ core()->formatPrice($product['price']) }}</p>
                                </div>
                                <div class="top-item-meta">
                                    <p class="top-item-value">{{ $product['total_quantity'] ?? 0 }}</p>
                                    <p class="top-item-sub">{{ __('admin::app.dashboard.sold') }}</p>
                                </div>
                            </a>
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
</v-dashboard-top-selling-products>