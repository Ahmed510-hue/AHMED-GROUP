@extends('layouts.admin')

@section('title', 'Custom Orders')
@section('page-title', 'Custom Orders Management')

@section('content')
<div class="card table-card">
    <div class="card-header bg-white py-3">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold text-primary">
                <i class="bi bi-bag-check me-2"></i>All Custom Orders
            </h5>
            <div>
                <span class="badge bg-primary">{{ count($orders) }} Total</span>
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        @if(count($orders) > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">ID</th>
                            <th>Customer Name</th>
                            <th>Contact</th>
                            <th>Garment Type</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr>
                                <td class="ps-4 fw-bold">#{{ $order->id }}</td>
                                <td>
                                    <div class="fw-bold">{{ $order->customer_name }}</div>
                                    <small class="text-muted">{{ $order->gender }}</small>
                                </td>
                                <td>
                                    <div><i class="bi bi-envelope me-1"></i>{{ $order->email }}</div>
                                    <div><i class="bi bi-telephone me-1"></i>{{ $order->phone }}</div>
                                </td>
                                <td>{{ $order->garment_type }}</td>
                                <td>
                                    @if($order->status == 'pending')
                                        <span class="badge bg-warning text-dark">
                                            <i class="bi bi-clock me-1"></i>Pending
                                        </span>
                                    @elseif($order->status == 'in_progress')
                                        <span class="badge bg-info">
                                            <i class="bi bi-arrow-repeat me-1"></i>In Progress
                                        </span>
                                    @elseif($order->status == 'completed')
                                        <span class="badge bg-success">
                                            <i class="bi bi-check-circle me-1"></i>Completed
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            <i class="bi bi-x-circle me-1"></i>Cancelled
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div>{{ $order->created_at->format('M d, Y') }}</div>
                                    <small class="text-muted">{{ $order->created_at->format('h:i A') }}</small>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.orders.edit', $order->id) }}" class="btn btn-sm btn-outline-success" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-danger" title="Delete" 
                                                onclick="if(confirm('Are you sure you want to delete this order?')) document.getElementById('delete-form-{{ $order->id }}').submit();">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                    <form id="delete-form-{{ $order->id }}" action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-inbox" style="font-size: 4rem; color: #ccc;"></i>
                <h5 class="mt-3 text-muted">No Custom Orders Yet</h5>
                <p class="text-muted">Orders will appear here once customers submit custom order requests.</p>
                <a href="{{ route('custom-order') }}" target="_blank" class="btn btn-primary mt-3">
                    <i class="bi bi-plus-circle me-2"></i>Create Test Order
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
