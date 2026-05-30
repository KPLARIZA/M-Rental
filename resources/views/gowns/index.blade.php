@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row mb-4">
        
        <div class="col-md-4 text-end">
            <a href="{{ route('gowns.create') }}" class="btn btn-primary btn-lg">
                <i class="bi bi-plus-circle"></i> Add New Gown
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($gowns->isEmpty())
        <div class="alert alert-info text-center py-5">
            <i class="bi bi-info-circle" style="font-size: 2rem;"></i>
            <p class="mt-3">No gowns found. <a href="{{ route('gowns.create') }}">Create one now</a></p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th width="80">Image</th>
                        <th>Gown Name</th>
                        <th>Category</th>
                        <th>Size</th>
                        <th>Color</th>
                        <th>Rental Price</th>
                        <th>Quantity</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($gowns as $gown)
                        <tr>
                            <td><strong>#{{ $gown->id }}</strong></td>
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
                            <td>{{ $gown->gown_name }}</td>
                            <td><span class="badge bg-info">{{ $gown->category }}</span></td>
                            <td>{{ $gown->size }}</td>
                            <td>
                                <div class="color-box" style="display: inline-block; width: 20px; height: 20px; background-color: {{ strtolower($gown->color) }}; border: 1px solid #ddd; border-radius: 3px;" title="{{ $gown->color }}"></div>
                                {{ $gown->color }}
                            </td>
                            <td>₱{{ number_format($gown->rental_price, 2) }}</td>
                            <td>
                                @if ($gown->quantity > 5)
                                    <span class="badge bg-success">{{ $gown->quantity }}</span>
                                @elseif ($gown->quantity > 0)
                                    <span class="badge bg-warning">{{ $gown->quantity }}</span>
                                @else
                                    <span class="badge bg-danger">{{ $gown->quantity }}</span>
                                @endif
                            </td>
                            <td>
                                @if ($gown->status === 'Available')
                                    <span class="badge bg-success">{{ $gown->status }}</span>
                                @elseif ($gown->status === 'Rented')
                                    <span class="badge bg-warning">{{ $gown->status }}</span>
                                @else
                                    <span class="badge bg-danger">{{ $gown->status }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('gowns.show', $gown) }}" class="btn btn-sm btn-outline-info" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('gowns.edit', $gown) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('gowns.destroy', $gown) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $gowns->links() }}
        </div>
    @endif
</div>

<style>
    .table-hover tbody tr:hover {
        background-color: rgba(0, 0, 0, 0.05);
    }

    .btn-group {
        gap: 5px;
    }

    h1 {
        font-weight: 700;
        color: #2c3e50;
    }

    .badge {
        padding: 8px 12px;
        font-size: 0.85rem;
    }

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
</style>
@endsection
