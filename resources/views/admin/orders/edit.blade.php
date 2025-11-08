@extends('layouts.admin')

@section('title', 'Edit Order')
@section('page-title', 'Edit Order #' . $order->id)

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Back to Order
    </a>
</div>

<div class="card table-card">
    <div class="card-header bg-white">
        <h5 class="mb-0 fw-bold text-primary">
            <i class="bi bi-pencil me-2"></i>Edit Order Information
        </h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-4">
                <!-- Customer Name -->
                <div class="col-md-6">
                    <label for="customer_name" class="form-label fw-bold">Customer Name <span class="text-danger">*</span></label>
                    <input type="text" name="customer_name" id="customer_name" 
                           value="{{ old('customer_name', $order->customer_name) }}" 
                           class="form-control @error('customer_name') is-invalid @enderror" required>
                    @error('customer_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Email -->
                <div class="col-md-6">
                    <label for="email" class="form-label fw-bold">Email Address <span class="text-danger">*</span></label>
                    <input type="email" name="email" id="email" 
                           value="{{ old('email', $order->email) }}" 
                           class="form-control @error('email') is-invalid @enderror" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Phone -->
                <div class="col-md-6">
                    <label for="phone" class="form-label fw-bold">Phone Number <span class="text-danger">*</span></label>
                    <input type="text" name="phone" id="phone" 
                           value="{{ old('phone', $order->phone) }}" 
                           class="form-control @error('phone') is-invalid @enderror" required>
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Gender -->
                <div class="col-md-6">
                    <label for="gender" class="form-label fw-bold">Gender <span class="text-danger">*</span></label>
                    <select name="gender" id="gender" class="form-select @error('gender') is-invalid @enderror" required>
                        <option value="Male" {{ old('gender', $order->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                        <option value="Female" {{ old('gender', $order->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                    </select>
                    @error('gender')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Garment Type -->
                <div class="col-md-6">
                    <label for="garment_type" class="form-label fw-bold">Garment Type <span class="text-danger">*</span></label>
                    <input type="text" name="garment_type" id="garment_type" 
                           value="{{ old('garment_type', $order->garment_type) }}" 
                           class="form-control @error('garment_type') is-invalid @enderror" 
                           placeholder="e.g., Dress, Shirt, Trousers" required>
                    @error('garment_type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Fabric -->
                <div class="col-md-6">
                    <label for="fabric" class="form-label fw-bold">Preferred Fabric</label>
                    <input type="text" name="fabric" id="fabric" 
                           value="{{ old('fabric', $order->fabric) }}" 
                           class="form-control @error('fabric') is-invalid @enderror"
                           placeholder="e.g., Cotton, Ankara, Satin">
                    @error('fabric')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Delivery Date -->
                <div class="col-md-6">
                    <label for="delivery_date" class="form-label fw-bold">Preferred Delivery Date</label>
                    <input type="date" name="delivery_date" id="delivery_date" 
                           value="{{ old('delivery_date', $order->delivery_date ? $order->delivery_date->format('Y-m-d') : '') }}" 
                           class="form-control @error('delivery_date') is-invalid @enderror">
                    @error('delivery_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Status -->
                <div class="col-md-6">
                    <label for="status" class="form-label fw-bold">Order Status <span class="text-danger">*</span></label>
                    <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="pending" {{ old('status', $order->status) == 'pending' ? 'selected' : '' }}>
                            🕐 Pending
                        </option>
                        <option value="in_progress" {{ old('status', $order->status) == 'in_progress' ? 'selected' : '' }}>
                            🔄 In Progress
                        </option>
                        <option value="completed" {{ old('status', $order->status) == 'completed' ? 'selected' : '' }}>
                            ✅ Completed
                        </option>
                        <option value="cancelled" {{ old('status', $order->status) == 'cancelled' ? 'selected' : '' }}>
                            ❌ Cancelled
                        </option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Measurement Details -->
                <div class="col-12">
                    <label for="measurement_details" class="form-label fw-bold">Measurement Details <span class="text-danger">*</span></label>
                    <textarea name="measurement_details" id="measurement_details" rows="5" 
                              class="form-control @error('measurement_details') is-invalid @enderror" 
                              placeholder="Provide detailed measurements and special instructions..." required>{{ old('measurement_details', $order->measurement_details) }}</textarea>
                    @error('measurement_details')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="mt-4 d-flex justify-content-end gap-2">
                <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-secondary">
                    <i class="bi bi-x-circle me-2"></i>Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-2"></i>Update Order
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
