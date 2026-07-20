@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center content-header">
    <div>
        <span class="badge rounded-pill text-bg-info mb-2">AI-Powered Analytics</span>
        <h1 class="h3 mb-1">Demand Prediction</h1>
        <p class="text-muted mb-0">Forecast future demand for menu items using machine learning.</p>
    </div>
    <a href="{{ route('reports.sales') }}" class="btn btn-gradient shadow-sm">
        <i class="bi bi-bar-chart me-2"></i> View Sales Report
    </a>
</div>

<div class="content-card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Food Item</th>
                        <th>Current Stock</th>
                        <th>Avg Daily Sales</th>
                        <th>Predicted Demand</th>
                        <th>Trend</th>
                        <th>Action Needed</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($predictions as $prediction)
                        <tr>
                            <td>
                                <strong>{{ $prediction['food_name'] }}</strong>
                            </td>
                            <td>
                                <span class="badge rounded-pill text-bg-{{ $prediction['current_stock'] > 10 ? 'success' : ($prediction['current_stock'] > 0 ? 'warning' : 'danger') }}">
                                    {{ $prediction['current_stock'] }} units
                                </span>
                            </td>
                            <td>{{ $prediction['avg_daily_sales'] }} items/day</td>
                            <td>
                                <strong class="text-info">{{ $prediction['predicted_daily_demand'] }} items/day</strong>
                            </td>
                            <td>
                                @if($prediction['trend'] === 'increasing')
                                    <span class="badge rounded-pill text-bg-success">
                                        <i class="bi bi-trend-up me-1"></i> Increasing
                                    </span>
                                @elseif($prediction['trend'] === 'decreasing')
                                    <span class="badge rounded-pill text-bg-danger">
                                        <i class="bi bi-trend-down me-1"></i> Decreasing
                                    </span>
                                @else
                                    <span class="badge rounded-pill text-bg-secondary">
                                        <i class="bi bi-dash me-1"></i> Stable
                                    </span>
                                @endif
                            </td>
                            <td>
                                @if($prediction['reorder_needed'])
                                    <span class="badge rounded-pill text-bg-warning">
                                        <i class="bi bi-exclamation-triangle me-1"></i> Reorder recommended
                                    </span>
                                @else
                                    <span class="badge rounded-pill text-bg-success">
                                        <i class="bi bi-check-circle me-1"></i> Adequate stock
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="empty-state">
                                    <i class="bi bi-graph-up fs-1 text-info"></i>
                                    <h5 class="mt-3 mb-1">No demand data available</h5>
                                    <p class="text-muted mb-0">Predictions will appear once orders are placed.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(count($predictions) > 0)
        <div class="mt-4">
            <canvas id="predictionChart" style="min-height: 300px;"></canvas>
        </div>
        @endif
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const chartCanvas = document.getElementById('predictionChart');
    if (chartCanvas) {
        const ctx = chartCanvas.getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json(array_column($predictions, 'food_name')),
                datasets: [
                    {
                        label: 'Current Stock',
                        data: @json(array_column($predictions, 'current_stock')),
                        borderColor: '#0f766e',
                        backgroundColor: 'rgba(15, 118, 110, 0.1)',
                        tension: 0.3,
                        fill: true,
                    },
                    {
                        label: 'Predicted Daily Demand',
                        data: @json(array_column($predictions, 'predicted_daily_demand')),
                        borderColor: '#ef4444',
                        backgroundColor: 'rgba(239, 68, 68, 0.1)',
                        borderDash: [5, 5],
                        tension: 0.3,
                        fill: true,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(33,37,41,0.08)'
                        }
                    }
                },
                plugins: {
                    legend: {
                        position: 'top',
                    }
                }
            }
        });
    }
</script>
@endpush