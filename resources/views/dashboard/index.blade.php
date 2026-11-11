@extends('layouts.base')

@section('title', 'Dashboard')

@php
    $breadcrumb = [['title' => 'Dashboard']];
@endphp

@section('content')
    @if ($canSeeSales)
        @php
            $ranges = ['7d' => '7 days', '30d' => '30 days', '90d' => '90 days', 'ytd' => 'Year to date', '12m' => '12 months'];
            $openChecklist = collect($checklist)->where('done', false);
        @endphp

        @if (array_sum($attention) > 0)
            <div class="row g-3 mb-5">
                @if ($attention['unmapped_orders'])
                    <div class="col-md-4">
                        <a href="{{ route('orders.index', ['attention' => 1]) }}" class="alert alert-danger d-flex align-items-center mb-0 text-decoration-none">
                            <i class="ki-outline ki-information-5 fs-2x text-danger me-3"></i>
                            <span><strong>{{ $attention['unmapped_orders'] }}</strong> order(s) need a product mapping</span>
                        </a>
                    </div>
                @endif
                @if ($attention['failed_webhooks'])
                    <div class="col-md-4">
                        <a href="{{ route('webhook-events.index', ['status' => 'failed']) }}" class="alert alert-warning d-flex align-items-center mb-0 text-decoration-none">
                            <i class="ki-outline ki-notification-bing fs-2x text-warning me-3"></i>
                            <span><strong>{{ $attention['failed_webhooks'] }}</strong> webhook event(s) failed or were rejected</span>
                        </a>
                    </div>
                @endif
                @if ($attention['new_enquiries'])
                    <div class="col-md-4">
                        <a href="{{ route('enquiries.index', ['status' => 'new']) }}" class="alert alert-primary d-flex align-items-center mb-0 text-decoration-none">
                            <i class="ki-outline ki-messages fs-2x text-primary me-3"></i>
                            <span><strong>{{ $attention['new_enquiries'] }}</strong> new enquiry(ies)</span>
                        </a>
                    </div>
                @endif
            </div>
        @endif

        @if ($openChecklist->isNotEmpty())
            <div class="card mb-5">
                <div class="card-header">
                    <h3 class="card-title">Launch checklist</h3>
                    <div class="card-toolbar"><span class="text-muted">{{ count($checklist) - $openChecklist->count() }} of {{ count($checklist) }} complete</span></div>
                </div>
                <div class="card-body py-4">
                    @foreach ($checklist as $item)
                        <div class="d-flex align-items-center py-2">
                            <i class="ki-outline {{ $item['done'] ? 'ki-check-circle text-success' : 'ki-cross-circle text-gray-400' }} fs-2 me-3"></i>
                            @if ($item['url'] && ! $item['done'])
                                <a href="{{ $item['url'] }}" class="text-gray-800 text-hover-primary">{{ $item['label'] }}</a>
                            @else
                                <span class="{{ $item['done'] ? 'text-muted' : 'text-gray-800' }}">{{ $item['label'] }}</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <form method="GET" action="{{ route('dashboard') }}" class="d-flex flex-wrap align-items-center gap-2 mb-5">
            <div class="btn-group" role="group" aria-label="Date range">
                @foreach ($ranges as $key => $label)
                    <a href="{{ route('dashboard', ['range' => $key]) }}" class="btn btn-sm {{ $range === $key ? 'btn-primary' : 'btn-light' }}">{{ $label }}</a>
                @endforeach
            </div>
            <input type="hidden" name="range" value="custom">
            <input type="date" name="from" class="form-control form-control-sm w-auto" value="{{ $range === 'custom' ? $analytics->from->toDateString() : '' }}" aria-label="From">
            <input type="date" name="to" class="form-control form-control-sm w-auto" value="{{ $range === 'custom' ? $analytics->to->toDateString() : '' }}" aria-label="To">
            <button type="submit" class="btn btn-sm btn-light-primary">Apply</button>
            <span class="text-muted ms-2 fs-7">{{ $analytics->from->format('j M Y') }} – {{ $analytics->to->format('j M Y') }} · test purchases excluded</span>
        </form>

        <div class="row g-5 mb-5">
            @foreach ([
                ['label' => 'Gross sales', 'value' => money($summary['gross']), 'hint' => $summary['orders'] . ' orders'],
                ['label' => 'Refunds', 'value' => money($summary['refunds']), 'hint' => $summary['refunded_orders'] . ' fully refunded'],
                ['label' => 'Net revenue', 'value' => money($summary['net']), 'hint' => 'Gumroad fees: ' . money($summary['fees'])],
                ['label' => 'Successful purchases', 'value' => number_format($summary['successful']), 'hint' => 'Avg. order ' . money($summary['average_order'])],
                ['label' => 'Customers', 'value' => number_format($summary['total_customers']), 'hint' => $summary['new_customers'] . ' new in period'],
                ['label' => 'Disputes', 'value' => number_format($summary['disputed_orders']), 'hint' => 'Disputed or charged back'],
            ] as $card)
                <div class="col-sm-6 col-xl-2">
                    <div class="card h-100">
                        <div class="card-body py-5">
                            <div class="text-muted fw-semibold fs-7 mb-2">{{ $card['label'] }}</div>
                            <div class="fs-2 fw-bold text-gray-900">{{ $card['value'] }}</div>
                            <div class="text-muted fs-8 mt-1">{{ $card['hint'] }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="card mb-5">
            <div class="card-header"><h3 class="card-title">Sales trend</h3></div>
            <div class="card-body">
                @if (array_sum($series['gross']) > 0 || array_sum($series['refunds']) > 0)
                    <div id="sales_chart" style="height: 320px"></div>
                @else
                    <div class="text-center text-muted py-10">No sales in this period yet.</div>
                @endif
            </div>
        </div>

        <div class="row g-5 mb-5">
            <div class="col-xl-8">
                <div class="card h-100">
                    <div class="card-header"><h3 class="card-title">Product performance</h3></div>
                    <div class="card-body pt-2">
                        <div class="table-responsive"><table class="table table-row-dashed align-middle gs-0 gy-3 mb-0">
                            <thead>
                                <tr class="fw-semibold text-muted">
                                    <th>Product</th>
                                    <th class="text-end">Units</th>
                                    <th class="text-end">Gross</th>
                                    <th class="text-end">Refunds</th>
                                    <th class="text-end">Net</th>
                                    <th class="text-end" title="Units sold ÷ product page views">Conversion</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($productPerformance as $row)
                                    <tr>
                                        <td>
                                            @if ($row->product_id)
                                                <a href="{{ route('products.show', $row->product_id) }}" class="text-gray-900 text-hover-primary">{{ $row->name }}</a>
                                            @else
                                                {{ $row->name }} @if ($row->bundle_id)<span class="badge badge-light">Bundle</span>@elseif (! $row->product_id)<span class="badge badge-light-danger">Unmapped</span>@endif
                                            @endif
                                        </td>
                                        <td class="text-end">{{ $row->units }}</td>
                                        <td class="text-end">{{ money($row->gross) }}</td>
                                        <td class="text-end text-danger">{{ $row->refunds ? '−' . money($row->refunds) : '—' }}</td>
                                        <td class="text-end fw-bold">{{ money($row->net) }}</td>
                                        <td class="text-end">{{ $row->conversion !== null ? $row->conversion . '%' : '—' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center text-muted py-6">No product sales in this period.</td></tr>
                                @endforelse
                            </tbody>
                        </table></div>
                        <div class="text-muted fs-8">Conversion uses first-party product page views recorded by LamLab. Visits made before tracking began are not included.</div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4">
                <div class="card h-100">
                    <div class="card-header"><h3 class="card-title">Product page traffic</h3></div>
                    <div class="card-body pt-2">
                        <div class="table-responsive"><table class="table table-row-dashed align-middle gs-0 gy-3 mb-0">
                            <thead><tr class="fw-semibold text-muted"><th>Page</th><th class="text-end">Views</th><th class="text-end">Checkout clicks</th></tr></thead>
                            <tbody>
                                @forelse ($traffic as $row)
                                    <tr>
                                        <td>{{ $row->trackable?->name ?? 'Deleted item' }}</td>
                                        <td class="text-end">{{ number_format($row->views) }}</td>
                                        <td class="text-end">{{ number_format($row->clicks) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-center text-muted py-6">No traffic recorded yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-5 mb-5">
            <div class="col-xl-6">
                <div class="card h-100">
                    <div class="card-header">
                        <h3 class="card-title">Recent transactions</h3>
                        <div class="card-toolbar"><a href="{{ route('orders.index') }}" class="btn btn-sm btn-light">All orders</a></div>
                    </div>
                    <div class="card-body pt-2">
                        <div class="table-responsive"><table class="table table-row-dashed align-middle gs-0 gy-3 mb-0">
                            <tbody>
                                @forelse ($recentOrders as $order)
                                    <tr>
                                        <td>
                                            <a href="{{ route('orders.show', $order) }}" class="fw-bold text-gray-900 text-hover-primary">{{ $order->reference }}</a>
                                            @if ($order->is_test)<span class="badge badge-light-secondary">Test</span>@endif
                                            <div class="text-muted fs-7">{{ $order->customer->email }} · {{ $order->product_name }}</div>
                                        </td>
                                        <td class="text-end">{{ $order->formattedAmount() }}<div>{!! $order->statusBadge() !!}</div></td>
                                    </tr>
                                @empty
                                    <tr><td class="text-center text-muted py-6">No orders yet. Orders appear here once Gumroad confirms a purchase.</td></tr>
                                @endforelse
                            </tbody>
                        </table></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3">
                <div class="card h-100">
                    <div class="card-header"><h3 class="card-title">Discount usage</h3></div>
                    <div class="card-body pt-2">
                        @forelse ($discountUsage as $row)
                            <div class="d-flex justify-content-between py-2 border-bottom border-gray-200">
                                <span class="fw-bold">{{ $row->discount_code }}</span>
                                <span class="text-muted">{{ $row->uses }} × · {{ money((int) $row->gross) }}</span>
                            </div>
                        @empty
                            <div class="text-center text-muted py-6">No discount codes used.</div>
                        @endforelse
                    </div>
                </div>
            </div>
            <div class="col-xl-3">
                <div class="card h-100">
                    <div class="card-header"><h3 class="card-title">Referrers</h3></div>
                    <div class="card-body pt-2">
                        @forelse ($referrers as $row)
                            <div class="d-flex justify-content-between py-2 border-bottom border-gray-200">
                                <span class="text-truncate me-2" title="{{ $row->source }}">{{ $row->source }}</span>
                                <span class="text-muted text-nowrap">{{ $row->orders }} · {{ money($row->gross) }}</span>
                            </div>
                        @empty
                            <div class="text-center text-muted py-6">No referral data yet.</div>
                        @endforelse
                        <div class="text-muted fs-8 mt-3">As reported by Gumroad for each sale.</div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="row g-5 gx-xl-10 mb-5">
        @foreach (array_filter([
            ['label' => 'Staff users', 'value' => $stats['total_users'], 'class' => 'bg-primary'],
            ['label' => 'Active staff', 'value' => $stats['active_users'], 'class' => 'bg-success'],
            $is_admin_user ? ['label' => 'Inactive staff', 'value' => $stats['inactive_users'], 'class' => 'bg-warning'] : null,
            $is_admin_user ? ['label' => 'Active roles', 'value' => $stats['roles'], 'class' => 'bg-info'] : null,
        ]) as $card)
            <div class="col-xl-3">
                <div class="card card-flush bgi-no-repeat bgi-size-contain bgi-position-x-end h-xl-100 {{ $card['class'] }}"
                    style="background-image:url({{ asset('theme/media/svg/shapes/wave-bg-red.svg') }})">
                    <div class="card-body">
                        <span class="fs-2hx text-white fw-bold me-6">{{ number_format($card['value']) }}</span>
                        <p class="fs-3 fw-bold text-white py-2">{{ $card['label'] }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection

@if ($canSeeSales && (array_sum($series['gross']) > 0 || array_sum($series['refunds']) > 0))
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var el = document.getElementById('sales_chart');
                if (!el || typeof ApexCharts === 'undefined') return;
                var currency = new Intl.NumberFormat('en-US', { style: 'currency', currency: @json(store_currency()) });
                new ApexCharts(el, {
                    chart: { type: 'area', height: 320, toolbar: { show: false }, fontFamily: 'inherit' },
                    series: [
                        { name: 'Gross', data: @json($series['gross']) },
                        { name: 'Refunds', data: @json($series['refunds']) }
                    ],
                    xaxis: { categories: @json($series['labels']), labels: { rotate: -45, hideOverlappingLabels: true } },
                    yaxis: { labels: { formatter: function (v) { return currency.format(v); } } },
                    colors: ['#1B84FF', '#F8285A'],
                    stroke: { curve: 'smooth', width: 2 },
                    dataLabels: { enabled: false },
                    fill: { type: 'gradient', gradient: { opacityFrom: 0.35, opacityTo: 0.05 } },
                    tooltip: { y: { formatter: function (v) { return currency.format(v); } } },
                    legend: { position: 'top', horizontalAlign: 'right' }
                }).render();
            });
        </script>
    @endpush
@endif
