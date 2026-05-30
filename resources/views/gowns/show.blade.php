@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0"><i class="bi bi-eye"></i> Gown Details</h4>
                </div>
                <div class="card-body p-4">
                    <div class="row">
                        <!-- Image Column -->
                        <div class="col-md-6 mb-4">
                            <div style="height: 400px; border-radius: 8px; overflow: hidden; background-color: #f0f0f0;">
                                @if ($gown->resolvedImageUrl())
                                    <img src="{{ $gown->resolvedImageUrl() }}" 
                                         alt="{{ $gown->gown_name }}" 
                                         class="img-fluid rounded" 
                                         style="height: 100%; width: 100%; object-fit: cover;"
                                         onerror="this.src='https://via.placeholder.com/400x500?text={{ urlencode($gown->gown_name) }}'" />
                                @else
                                    <img src="https://via.placeholder.com/400x500?text={{ urlencode($gown->gown_name) }}" 
                                         alt="{{ $gown->gown_name }}" 
                                         class="img-fluid rounded" 
                                         style="height: 100%; width: 100%; object-fit: cover;" />
                                @endif
                            </div>
                        </div>

                        <!-- Details Column -->
                        <div class="col-md-6">
                            <h2 class="mb-3">{{ $gown->gown_name }}</h2>

                            <div class="mb-3">
                                <label class="fw-bold text-muted">Category:</label>
                                <p class="lead">{{ $gown->category }}</p>
                            </div>

                            <div class="row mb-3">
                                <div class="col-6">
                                    <label class="fw-bold text-muted">Size:</label>
                                    <p><span class="badge bg-primary" style="font-size: 1rem;">{{ $gown->size }}</span></p>
                                </div>
                                <div class="col-6">
                                    <label class="fw-bold text-muted">Color:</label>
                                    <p>
                                        <div class="color-box" style="display: inline-block; width: 30px; height: 30px; background-color: {{ strtolower($gown->color) }}; border: 2px solid #ddd; border-radius: 5px; margin-right: 10px; vertical-align: middle;"></div>
                                        {{ $gown->color }}
                                    </p>
                                </div>
                            </div>

                            <hr>

                            <div class="row mb-3">
                                <div class="col-6">
                                    <label class="fw-bold text-muted">Rental Price:</label>
                                    <p class="lead text-success">₱{{ number_format($gown->rental_price, 2) }}</p>
                                </div>
                                <div class="col-6">
                                    <label class="fw-bold text-muted">Quantity:</label>
                                    <p class="lead">
                                        @if ($gown->quantity > 5)
                                            <span class="badge bg-success" style="font-size: 1rem;">{{ $gown->quantity }}</span>
                                        @elseif ($gown->quantity > 0)
                                            <span class="badge bg-warning" style="font-size: 1rem;">{{ $gown->quantity }}</span>
                                        @else
                                            <span class="badge bg-danger" style="font-size: 1rem;">{{ $gown->quantity }}</span>
                                        @endif
                                    </p>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="fw-bold text-muted">Status:</label>
                                <p>
                                    @if ($gown->status === 'Available')
                                        <span class="badge bg-success" style="font-size: 1rem;">{{ $gown->status }}</span>
                                    @elseif ($gown->status === 'Rented')
                                        <span class="badge bg-warning" style="font-size: 1rem;">{{ $gown->status }}</span>
                                    @else
                                        <span class="badge bg-danger" style="font-size: 1rem;">{{ $gown->status }}</span>
                                    @endif
                                </p>
                            </div>

                            <hr>

                            <div class="mb-3">
                                <label class="fw-bold text-muted">Created:</label>
                                <p>{{ $gown->created_at->format('F j, Y') }}</p>
                            </div>

                            <div class="mb-4">
                                <label class="fw-bold text-muted">Last Updated:</label>
                                <p>{{ $gown->updated_at->format('F j, Y H:i A') }}</p>
                            </div>

                            @if ($gown->description)
                                <hr>
                                <div class="mb-4">
                                    <label class="fw-bold text-muted">Description:</label>
                                    <p class="text-justify">{{ $gown->description }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <hr>

                    <!-- Action Buttons -->
                    <div class="d-flex gap-2">
                        <a href="{{ route('gowns.edit', $gown) }}" class="btn btn-warning btn-lg text-dark">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <form action="{{ route('gowns.destroy', $gown) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this gown?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-lg">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </form>
                        <a href="{{ route('gowns.index') }}" class="btn btn-secondary btn-lg">
                            <i class="bi bi-arrow-left"></i> Back to List
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        border-radius: 8px;
        border: none;
    }

    .card-header {
        border-radius: 8px 8px 0 0;
        border-bottom: 3px solid #198754;
    }

    .lead {
        font-size: 1.1rem;
        margin-bottom: 0;
        color: #2c3e50;
    }

    .btn-lg {
        padding: 10px 20px;
        font-size: 1rem;
    }

    label.fw-bold {
        color: #6c757d;
        font-size: 0.9rem;
        margin-bottom: 5px;
    }

    .text-justify {
        text-align: justify;
    }
</style>
@endsection
