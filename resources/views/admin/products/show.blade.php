@extends('layouts.admin')

@section('title', 'Product Details')
@section('page-title', $product->name)

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Back to Products
    </a>
</div>

<div class="row g-4">
    <!-- Main Content -->
    <div class="col-lg-8">
        <!-- Product Image -->
        <div class="card table-card mb-4">
            <div class="card-body text-center">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" 
                         class="img-fluid rounded" style="max-height: 400px;">
                @else
                    <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 400px;">
                        <div class="text-center">
                            <i class="bi bi-image" style="font-size: 4rem; color: #ccc;"></i>
                            <p class="text-muted mt-2">No image available</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Product Details -->
        <div class="card table-card">
            <div class="card-header bg-white">
                <h5 class="mb-0 fw-bold text-primary">
                    <i class="bi bi-info-circle me-2"></i>Product Details
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="text-muted small mb-1">Product Name</label>
                        <div class="fw-bold fs-4">{{ $product->name }}</div>
                    </div>
                    <div class="col-12">
                        <label class="text-muted small mb-1">Description</label>
                        <div class="border rounded p-3 bg-light">
                            {{ $product->description ?? 'No description provided' }}
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="text-muted small mb-1">Gender</label>
                        <div>
                            <span class="badge {{ $product->gender == 'Men' ? 'bg-primary' : 'bg-danger' }} fs-6">
                                {{ $product->gender }}
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="text-muted small mb-1">Category</label>
                        <div class="fw-bold">{{ $product->category }}</div>
                    </div>
                    <div class="col-md-4">
                        <label class="text-muted small mb-1">Price</label>
                        <div class="fw-bold text-success fs-4">${{ number_format($product->price, 2) }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Stock Information -->
        <div class="card table-card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0 fw-bold text-primary">
                    <i class="bi bi-box me-2"></i>Stock Information
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="text-muted small">Stock Quantity</label>
                    <div class="fw-bold fs-3">{{ $product->stock }}</div>
                </div>
                <div class="mb-3">
                    <label class="text-muted small">Status</label>
                    <div>
                        @if($product->stock > 10)
                            <span class="badge bg-success fs-6">In Stock</span>
                        @elseif($product->stock > 0)
                            <span class="badge bg-warning text-dark fs-6">Low Stock</span>
                        @else
                            <span class="badge bg-danger fs-6">Out of Stock</span>
                        @endif
                    </div>
                </div>
                <div>
                    <label class="text-muted small">Availability</label>
                    <div>
                        @if($product->is_available && $product->stock > 0)
                            <span class="badge bg-success fs-6">
                                <i class="bi bi-check-circle me-1"></i>Available
                            </span>
                        @else
                            <span class="badge bg-secondary fs-6">
                                <i class="bi bi-x-circle me-1"></i>Unavailable
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Product Info -->
        <div class="card table-card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0 fw-bold text-primary">
                    <i class="bi bi-calendar me-2"></i>Product Info
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="text-muted small">Product ID</label>
                    <div class="fw-bold">#{{ $product->id }}</div>
                </div>
                <div class="mb-3">
                    <label class="text-muted small">Created At</label>
                    <div class="fw-bold">
                        <i class="bi bi-calendar me-1"></i>{{ $product->created_at->format('M d, Y') }}
                        <br>
                        <i class="bi bi-clock me-1"></i>{{ $product->created_at->format('h:i A') }}
                    </div>
                </div>
                <div>
                    <label class="text-muted small">Last Updated</label>
                    <div class="fw-bold">
                        <i class="bi bi-calendar me-1"></i>{{ $product->updated_at->format('M d, Y') }}
                        <br>
                        <i class="bi bi-clock me-1"></i>{{ $product->updated_at->format('h:i A') }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="card table-card">
            <div class="card-header bg-white">
                <h5 class="mb-0 fw-bold text-primary">
                    <i class="bi bi-lightning me-2"></i>Actions
                </h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-success">
                        <i class="bi bi-pencil me-2"></i>Edit Product
                    </a>
                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" 
                          onsubmit="return confirm('Are you sure you want to delete this product? This action cannot be undone.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="bi bi-trash me-2"></i>Delete Product
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
