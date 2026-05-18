<v-dashboard-top-persons>
    <template #loading>
        <div class="dash-card">
            <div class="dash-card-header">
                <div class="h-5 w-36 rounded shimmer"></div>
            </div>
            <div class="dash-card-body">
                @for ($i = 0; $i < 5; $i++)
                    <div class="flex items-center gap-3 py-3">
                        <div class="h-10 w-10 rounded-full shimmer"></div>
                        <div class="flex-1 space-y-2">
                            <div class="h-4 w-28 rounded shimmer"></div>
                            <div class="h-3 w-36 rounded shimmer"></div>
                        </div>
                    </div>
                @endfor
            </div>
        </div>
    </template>

    <template #default="{ topPersons }">
        <div class="dash-card">
            <div class="dash-card-header">
                <h2 class="dash-card-title">{{ __('admin::app.dashboard.top-persons') }}</h2>
            </div>
            <div class="dash-card-body p-0">
                @if (count($topPersons) > 0)
                    <div class="top-items-list">
                        @foreach ($topPersons as $person)
                            <a href="{{ route('admin.contacts.persons.view', $person['id']) }}" class="top-item">
                                <div class="top-item-avatar bg-gradient-to-br from-violet-400 to-indigo-500 text-white">
                                    {{ strtoupper(substr($person['name'], 0, 1)) }}
                                </div>
                                <div class="top-item-info">
                                    <p class="top-item-name">{{ $person['name'] }}</p>
                                    <p class="top-item-detail">{{ $person['emails'][0] ?? '' }}</p>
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
</v-dashboard-top-persons>