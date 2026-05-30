@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-0">
                Dashboard
            </h2>

            <p class="text-muted">
                Welcome back, {{ Auth::user()->name }}
            </p>
        </div>

        <div>
            <a href="{{ route('gowns.create') }}"
               class="btn btn-primary">
                Add New Gown
            </a>

            <form method="POST"
                  action="{{ route('logout') }}"
                  class="d-inline">
                @csrf

                <button type="submit"
                        class="btn btn-danger">
                    Logout
                </button>
            </form>
        </div>

    </div>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted">
                        Total Gowns
                    </h6>

                    <h2 class="fw-bold text-primary">
                        {{ $totalGowns }}
                    </h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted">
                        Available Gowns
                    </h6>

                    <h2 class="fw-bold text-success">
                        {{ $availableGowns }}
                    </h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted">
                        Currently Rented
                    </h6>

                    <h2 class="fw-bold text-warning">
                        {{ $rentedGowns }}
                    </h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted">
                        Total Revenue
                    </h6>

                    <h2 class="fw-bold text-danger">
                        ₱{{ number_format($totalRevenue,2) }}
                    </h2>
                </div>
            </div>
        </div>

    </div>

    <!-- Analytics -->
    <div class="row mb-4">

        <div class="col-lg-7 mb-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-graph-up"></i> Rental Analytics
                    </h5>
                    <span class="badge bg-success-subtle text-success border border-success-subtle">
                        {{ $monthlyRentals }} this month
                    </span>
                </div>

                <div class="card-body">

                    <div class="chart-wrap mb-3">
                        <canvas id="rentalTrendChart"></canvas>
                    </div>

                    <div class="row g-3 text-center">
                        <div class="col-4">
                            <div class="analytics-stat">
                                <span class="text-muted small d-block">This Month</span>
                                <strong class="fs-5 text-success">{{ $monthlyRentals }}</strong>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="analytics-stat">
                                <span class="text-muted small d-block">Active Rentals</span>
                                <strong class="fs-5 text-warning">{{ $rentedGowns }}</strong>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="analytics-stat">
                                <span class="text-muted small d-block">Revenue</span>
                                <strong class="fs-6 text-danger">₱{{ number_format($totalRevenue, 0) }}</strong>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-5 mb-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-pie-chart"></i> Inventory Overview
                    </h5>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                        {{ $totalGowns }} gowns
                    </span>
                </div>

                <div class="card-body">

                    <div class="row align-items-center">

                        <div class="col-md-6">
                            <div class="chart-wrap chart-wrap-donut">
                                <canvas id="inventoryStatusChart"></canvas>
                            </div>
                        </div>

                        <div class="col-md-6">

                            <ul class="list-unstyled inventory-legend mb-3">
                                <li>
                                    <span class="legend-dot bg-success"></span>
                                    Available
                                    <strong>{{ $availableGowns }}</strong>
                                </li>
                                <li>
                                    <span class="legend-dot bg-warning"></span>
                                    Rented
                                    <strong>{{ $rentedGowns }}</strong>
                                </li>
                                <li>
                                    <span class="legend-dot bg-danger"></span>
                                    Maintenance
                                    <strong>{{ $maintenanceGowns }}</strong>
                                </li>
                            </ul>

                            @if($categoryBreakdown->isNotEmpty())
                                <h6 class="fw-semibold text-muted small mb-2">By Category</h6>
                                <div class="chart-wrap chart-wrap-bar">
                                    <canvas id="categoryChart"></canvas>
                                </div>
                            @endif

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- Gowns Table -->

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white d-flex justify-content-between align-items-center">

            <h5 class="fw-bold mb-0">
                Gown Inventory
            </h5>

            <span class="badge bg-primary">
                {{ $totalGowns }} Total
            </span>

        </div>

        <div class="card-body p-0">

            @if($gowns->isEmpty())

                <div class="text-center py-5">

                    <h5 class="text-muted">
                        No gowns found
                    </h5>

                    <a href="{{ route('gowns.create') }}"
                       class="btn btn-primary mt-3">
                        Add First Gown
                    </a>

                </div>

            @else

                <div class="table-responsive">

                    <table class="table table-hover mb-0">

                        <thead class="table-light">

                            <tr>
                                <th width="80">Image</th>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th width="180">Actions</th>
                            </tr>

                        </thead>

                        <tbody>

                            @foreach($gowns as $gown)

                                <tr>

                                    <td>
                                        <div class="gown-thumb">
                                            @if ($gown->resolvedImageUrl())
                                                <img src="{{ $gown->resolvedImageUrl() }}"
                                                     alt="{{ $gown->gown_name }}"
                                                     class="rounded"
                                                     onerror="this.src='https://via.placeholder.com/60x80?text=Gown'">
                                            @else
                                                <img src="https://via.placeholder.com/60x80?text=Gown"
                                                     alt="{{ $gown->gown_name }}"
                                                     class="rounded">
                                            @endif
                                        </div>
                                    </td>

                                    <td>
                                        <strong>
                                            {{ $gown->gown_name }}
                                        </strong>
                                    </td>

                                    <td>
                                        {{ Str::limit($gown->description, 60) }}
                                    </td>

                                    <td>
                                        ₱{{ number_format($gown->rental_price, 2) }}
                                    </td>

                                    <td>

                                        @if($gown->status === 'Available')

                                            <span class="badge bg-success">
                                                Available
                                            </span>

                                        @elseif($gown->status === 'Rented')

                                            <span class="badge bg-warning text-dark">
                                                Rented
                                            </span>

                                        @else

                                            <span class="badge bg-danger">
                                                {{ $gown->status }}
                                            </span>

                                        @endif

                                    </td>

                                    <td>

                                        <a href="{{ route('gowns.show',$gown) }}"
                                           class="btn btn-sm btn-info text-white">
                                            View
                                        </a>

                                        <a href="{{ route('gowns.edit',$gown) }}"
                                           class="btn btn-sm btn-primary">
                                            Edit
                                        </a>

                                        <form action="{{ route('gowns.destroy',$gown) }}"
                                              method="POST"
                                              class="d-inline">

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                onclick="return confirm('Delete this gown?')"
                                                class="btn btn-sm btn-danger">
                                                Delete
                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @endif

        </div>

    </div>

</div>

<style>
    .gown-thumb {
        width: 56px;
        height: 72px;
        overflow: hidden;
        border-radius: 6px;
        background-color: #f0f0f0;
        border: 1px solid #e9ecef;
    }

    .gown-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .chart-wrap {
        position: relative;
        height: 240px;
    }

    .chart-wrap-donut {
        height: 200px;
    }

    .chart-wrap-bar {
        height: 140px;
    }

    .analytics-stat {
        padding: 0.75rem;
        border-radius: 10px;
        background: #f8f9fa;
    }

    .inventory-legend li {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.45rem 0;
        border-bottom: 1px solid #f1f3f5;
        font-size: 0.9rem;
    }

    .inventory-legend li:last-child {
        border-bottom: none;
    }

    .legend-dot {
        display: inline-block;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        margin-right: 8px;
    }
</style>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const chartDefaults = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false }
        }
    };

    new Chart(document.getElementById('rentalTrendChart'), {
        type: 'line',
        data: {
            labels: @json($monthlyRentalLabels),
            datasets: [{
                label: 'Rentals',
                data: @json($monthlyRentalData),
                borderColor: '#198754',
                backgroundColor: 'rgba(25, 135, 84, 0.12)',
                borderWidth: 3,
                fill: true,
                tension: 0.35,
                pointRadius: 4,
                pointHoverRadius: 6,
                pointBackgroundColor: '#198754'
            }]
        },
        options: {
            ...chartDefaults,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1, precision: 0 },
                    grid: { color: 'rgba(0,0,0,0.05)' }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });

    new Chart(document.getElementById('inventoryStatusChart'), {
        type: 'doughnut',
        data: {
            labels: ['Available', 'Rented', 'Maintenance'],
            datasets: [{
                data: [
                    {{ $availableGowns }},
                    {{ $rentedGowns }},
                    {{ $maintenanceGowns }}
                ],
                backgroundColor: ['#198754', '#ffc107', '#dc3545'],
                borderWidth: 0,
                hoverOffset: 6
            }]
        },
        options: {
            ...chartDefaults,
            cutout: '68%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: (ctx) => ` ${ctx.label}: ${ctx.raw}`
                    }
                }
            }
        }
    });

    @if($categoryBreakdown->isNotEmpty())
    new Chart(document.getElementById('categoryChart'), {
        type: 'bar',
        data: {
            labels: @json($categoryBreakdown->keys()->values()),
            datasets: [{
                label: 'Gowns',
                data: @json($categoryBreakdown->values()->values()),
                backgroundColor: [
                    '#667eea', '#764ba2', '#4facfe', '#43e97b', '#fa709a', '#fee140'
                ],
                borderRadius: 6,
                maxBarThickness: 28
            }]
        },
        options: {
            ...chartDefaults,
            indexAxis: 'y',
            scales: {
                x: {
                    beginAtZero: true,
                    ticks: { stepSize: 1, precision: 0 },
                    grid: { color: 'rgba(0,0,0,0.05)' }
                },
                y: {
                    grid: { display: false }
                }
            }
        }
    });
    @endif
</script>
@endsection