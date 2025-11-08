@extends('layouts.admin')

@section('title', 'Order Details')
@section('page-title', 'Order #' . $order->id . ' Details')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Back to Orders
    </a>
</div>

<div class="row g-4">
    <!-- Main Content -->
    <div class="col-lg-8">
        <!-- Customer Information -->
        <div class="card table-card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0 fw-bold text-primary">
                    <i class="bi bi-person me-2"></i>Customer Information
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="text-muted small mb-1">Full Name</label>
                        <div class="fw-bold">{{ $order->customer_name }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small mb-1">Gender</label>
                        <div class="fw-bold">{{ $order->gender }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small mb-1">Email Address</label>
                        <div>
                            <a href="mailto:{{ $order->email }}" class="text-decoration-none">
                                <i class="bi bi-envelope me-1"></i>{{ $order->email }}
                            </a>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small mb-1">Phone Number</label>
                        <div>
                            <a href="tel:{{ $order->phone }}" class="text-decoration-none">
                                <i class="bi bi-telephone me-1"></i>{{ $order->phone }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Details -->
        <div class="card table-card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0 fw-bold text-primary">
                    <i class="bi bi-bag me-2"></i>Order Details
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="text-muted small mb-1">Garment Type</label>
                        <div class="fw-bold fs-5">{{ $order->garment_type }}</div>
                    </div>
                    <div class="col-12">
                        <label class="text-muted small mb-1">Measurement Details</label>
                        <div class="border rounded p-3 bg-light">
                            {{ $order->measurement_details }}
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small mb-1">Preferred Fabric</label>
                        <div class="fw-bold">{{ $order->fabric ?? 'Not specified' }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small mb-1">Preferred Delivery Date</label>
                        <div class="fw-bold">
                            @if($order->delivery_date)
                                <i class="bi bi-calendar-event me-1"></i>{{ $order->delivery_date->format('M d, Y') }}
                            @else
                                Not specified
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Design Images -->
        @if($order->images && count($order->images) > 0)
        <div class="card table-card">
            <div class="card-header bg-white">
                <h5 class="mb-0 fw-bold text-primary">
                    <i class="bi bi-images me-2"></i>Design Images
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach($order->images as $image)
                        <div class="col-md-4">
                            <img src="{{ asset('storage/' . $image) }}" class="img-fluid rounded shadow-sm" alt="Design Image">
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Status Update -->
        <div class="card table-card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0 fw-bold text-primary">
                    <i class="bi bi-gear me-2"></i>Order Status
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Current Status</label>
                        <select name="status" class="form-select form-select-lg">
                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>
                                🕐 Pending
                            </option>
                            <option value="in_progress" {{ $order->status == 'in_progress' ? 'selected' : '' }}>
                                🔄 In Progress
                            </option>
                            <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>
                                ✅ Completed
                            </option>
                            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>
                                ❌ Cancelled
                            </option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-check-circle me-2"></i>Update Status
                    </button>
                </form>
            </div>
        </div>

        <!-- Order Information -->
        <div class="card table-card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0 fw-bold text-primary">
                    <i class="bi bi-info-circle me-2"></i>Order Information
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="text-muted small">Order ID</label>
                    <div class="fw-bold">#{{ $order->id }}</div>
                </div>
                <div class="mb-3">
                    <label class="text-muted small">Created At</label>
                    <div class="fw-bold">
                        <i class="bi bi-calendar me-1"></i>{{ $order->created_at->format('M d, Y') }}
                        <br>
                        <i class="bi bi-clock me-1"></i>{{ $order->created_at->format('h:i A') }}
                    </div>
                </div>
                <div>
                    <label class="text-muted small">Last Updated</label>
                    <div class="fw-bold">
                        <i class="bi bi-calendar me-1"></i>{{ $order->updated_at->format('M d, Y') }}
                        <br>
                        <i class="bi bi-clock me-1"></i>{{ $order->updated_at->format('h:i A') }}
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
                    <a href="{{ route('admin.orders.edit', $order->id) }}" class="btn btn-success">
                        <i class="bi bi-pencil me-2"></i>Edit Order
                    </a>
                    <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" 
                          onsubmit="return confirm('Are you sure you want to delete this order? This action cannot be undone.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="bi bi-trash me-2"></i>Delete Order
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
