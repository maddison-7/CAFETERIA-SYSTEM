@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center content-header">
    <div>
        <span class="badge rounded-pill text-bg-warning mb-2">Cafeteria control room</span>
        <h1 class="h3 mb-1">Dashboard</h1>
        <p class="text-muted mb-0">A fresh overview of sales, orders, and menu activity.</p>
    </div>
    @can('foods.view')
    <a href="{{ route('foods.index') }}" class="btn btn-gradient shadow-sm">
        <i class="bi bi-cup-hot me-2"></i> Manage Food Items
    </a>
    @endcan
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="content-card overflow-hidden h-100">
            <div class="stat-photo" style="background-image:url('https://images.unsplash.com/photo-1551024506-0bccd828d307?auto=format&fit=crop&w=900&q=80')"></div>
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="badge rounded-pill text-bg-success">Total Sales</span>
                    <i class="bi bi-currency-dollar fs-3 text-success"></i>
                </div>
                <h2 class="display-6 mb-1">TZS {{ number_format($sales) }}</h2>
                <p class="text-muted mb-0">Today: TZS {{ number_format($dailySales) }}</p>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="content-card overflow-hidden h-100">
            <div class="stat-photo" style="background-image:url('https://images.unsplash.com/photo-1498654896293-37aacf113fd9?auto=format&fit=crop&w=900&q=80')"></div>
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="badge rounded-pill text-bg-danger">Orders</span>
                    <i class="bi bi-cart fs-3 text-danger"></i>
                </div>
                <h2 class="display-6 mb-1">{{ $orders }}</h2>
                <p class="text-muted mb-0">{{ $pendingOrders }} pending confirmation.</p>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="content-card overflow-hidden h-100">
            <div class="stat-photo" style="background-image:url('https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=900&q=80')"></div>
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="badge rounded-pill text-bg-warning">Food Items</span>
                    <i class="bi bi-cup-hot fs-3 text-warning"></i>
                </div>
                <h2 class="display-6 mb-1">{{ $foods }}</h2>
                <p class="text-muted mb-0">{{ $availableStock }} total units in stock.</p>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mt-1">
    <div class="col-xl-8">
        <div class="card analytics-card">
            <div class="card-body p-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h5 class="mb-1 fw-bold">Weekly sales overview</h5>
                <p class="text-muted mb-0">Real sales trends for the last 7 days.</p>
            </div>
            <span class="badge rounded-pill text-bg-success">Live</span>
        </div>
                <div class="chart-wrapper" style="min-height: 320px;">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="content-card mb-4">
            <div class="card-body">
                <h5 class="fw-bold mb-3">Popular Food Items</h5>
                @forelse($popularItems as $item)
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <span>{{ $item->foodItem?->food_name ?? 'Food item' }}</span>
                        <strong>{{ $item->ordered_quantity }}</strong>
                    </div>
                @empty
                    <p class="text-muted mb-0">Popular items will appear after customers order.</p>
                @endforelse
            </div>
        </div>

        <div class="content-card">
            <div class="card-body">
                <h5 class="fw-bold mb-3">Low Stock Alerts</h5>
                @forelse($lowStockFoods as $food)
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <span>{{ $food->food_name }}</span>
                        <span class="badge rounded-pill text-bg-warning">{{ $food->quantity }} left</span>
                    </div>
                @empty
                    <p class="text-muted mb-0">No low stock items.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const canvas = document.getElementById('salesChart');
    if (canvas) {
        const ctx = canvas.getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'Sales (TZS)',
                    data: @json($chartData),
                    backgroundColor: ['#0f766e', '#ef4444', '#f59e0b', '#14b8a6', '#fb7185', '#f97316', '#172026'],
                    borderColor: '#ffffff',
                    borderWidth: 1,
                    borderRadius: 12,
                    maxBarThickness: 40,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'TZS ' + value.toLocaleString();
                            }
                        },
                        grid: {
                            color: 'rgba(33,37,41,0.08)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'TZS ' + context.parsed.y.toLocaleString();
                            }
                        }
                    }
                }
            }
        });
    }
</script>
@endpush
