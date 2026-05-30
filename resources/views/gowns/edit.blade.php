@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0"><i class="bi bi-pencil-square"></i> Edit Gown</h4>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('gowns.update', $gown) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Gown Name -->
                        <div class="mb-3">
                            <label for="gown_name" class="form-label fw-bold">Gown Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('gown_name') is-invalid @enderror" 
                                   id="gown_name" name="gown_name" placeholder="e.g., Elegant Black Gown" 
                                   value="{{ old('gown_name', $gown->gown_name) }}" required>
                            @error('gown_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Category -->
                        <div class="mb-3">
                            <label for="category" class="form-label fw-bold">Category <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('category') is-invalid @enderror" 
                                   id="category" name="category" placeholder="e.g., Graduation, Wedding, Ball Gown" 
                                   value="{{ old('category', $gown->category) }}" required>
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Examples: Graduation, Wedding, Ball Gown, Cocktail</small>
                        </div>

                        <div class="row">
                            <!-- Size -->
                            <div class="col-md-6 mb-3">
                                <label for="size" class="form-label fw-bold">Size <span class="text-danger">*</span></label>
                                <select class="form-select @error('size') is-invalid @enderror" 
                                        id="size" name="size" required>
                                    <option value="">-- Select Size --</option>
                                    <option value="S" {{ old('size', $gown->size) === 'S' ? 'selected' : '' }}>Small (S)</option>
                                    <option value="M" {{ old('size', $gown->size) === 'M' ? 'selected' : '' }}>Medium (M)</option>
                                    <option value="L" {{ old('size', $gown->size) === 'L' ? 'selected' : '' }}>Large (L)</option>
                                    <option value="XL" {{ old('size', $gown->size) === 'XL' ? 'selected' : '' }}>Extra Large (XL)</option>
                                </select>
                                @error('size')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Color -->
                            <div class="col-md-6 mb-3">
                                <label for="color" class="form-label fw-bold">Color <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('color') is-invalid @enderror" 
                                       id="color" name="color" placeholder="e.g., Black, White, Red" 
                                       value="{{ old('color', $gown->color) }}" required>
                                @error('color')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <!-- Rental Price -->
                            <div class="col-md-6 mb-3">
                                <label for="rental_price" class="form-label fw-bold">Rental Price (₱) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" class="form-control @error('rental_price') is-invalid @enderror" 
                                       id="rental_price" name="rental_price" placeholder="0.00" 
                                       value="{{ old('rental_price', $gown->rental_price) }}" required>
                                @error('rental_price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Quantity -->
                            <div class="col-md-6 mb-3">
                                <label for="quantity" class="form-label fw-bold">Quantity <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('quantity') is-invalid @enderror" 
                                       id="quantity" name="quantity" placeholder="0" 
                                       value="{{ old('quantity', $gown->quantity) }}" required>
                                @error('quantity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="mb-3">
                            <label for="status" class="form-label fw-bold">Status <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror" 
                                    id="status" name="status" required>
                                <option value="">-- Select Status --</option>
                                <option value="Available" {{ old('status', $gown->status) === 'Available' ? 'selected' : '' }}>Available</option>
                                <option value="Rented" {{ old('status', $gown->status) === 'Rented' ? 'selected' : '' }}>Rented</option>
                                <option value="Maintenance" {{ old('status', $gown->status) === 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Image -->
                        <div class="mb-3">
                            <label for="image_path" class="form-label fw-bold">Gown Image</label>
                            @if ($gown->resolvedImageUrl())
                                <div class="mb-3">
                                    <p class="text-muted"><small>Current Image:</small></p>
                                    <img src="{{ $gown->resolvedImageUrl() }}" 
                                         alt="{{ $gown->gown_name }}" 
                                         style="max-height: 200px; border-radius: 8px; max-width: 100%;"
                                         onerror="this.src='https://via.placeholder.com/300x400?text={{ urlencode($gown->gown_name) }}'" />
                                </div>
                            @endif
                            <input type="file" class="form-control @error('image_path') is-invalid @enderror" 
                                   id="image_path" name="image_path" accept="image/*">
                            <small class="form-text text-muted">Leave blank to keep current image. Uploaded to Supabase Storage. Max 2MB.</small>
                            @error('image_path')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="mb-3">
                            <label for="description" class="form-label fw-bold">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="4" 
                                      placeholder="Add any additional details about the gown...">{{ old('description', $gown->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-warning btn-lg text-dark">
                                <i class="bi bi-check-circle"></i> Update Gown
                            </button>
                            <a href="{{ route('gowns.index') }}" class="btn btn-secondary btn-lg">
                                <i class="bi bi-x-circle"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .form-label {
        color: #2c3e50;
    }

    .text-danger {
        font-weight: bold;
    }

    .card {
        border-radius: 8px;
        border: none;
    }

    .card-header {
        border-radius: 8px 8px 0 0;
        border-bottom: 3px solid #ffc107;
    }

    .btn-lg {
        padding: 10px 20px;
        font-size: 1rem;
    }
</style>
@endsection
