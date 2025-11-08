@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<!-- Welcome Message -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h3 class="mb-2">
                            <i class="bi bi-emoji-smile me-2"></i>
                            Welcome back, {{ Auth::user()->name }}!
                        </h3>
                        <p class="mb-0 opacity-90">
                            <i class="bi bi-calendar-check me-2"></i>
                            {{ now()->format('l, F j, Y') }} • {{ now()->format('g:i A') }}
                        </p>
                    </div>
                    <div class="text-end">
                        <div class="welcome-icon" style="font-size: 4rem; opacity: 0.3;">
                            <i class="bi bi-shop-window"></i>
                        </div>
                    </div>
                </div>
                <div class="mt-3 pt-3 border-top border-white border-opacity-25">
                    <div class="row text-center">
                        <div class="col-md-4">
                            <div class="d-flex align-items-center justify-content-center">
                                <i class="bi bi-graph-up-arrow me-2" style="font-size: 1.5rem;"></i>
                                <div class="text-start">
                                    <small class="d-block opacity-75">Quick Stats</small>
                                    <strong>{{ $stats['total_orders'] }} Orders</strong>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center justify-content-center">
                                <i class="bi bi-box-seam me-2" style="font-size: 1.5rem;"></i>
                                <div class="text-start">
                                    <small class="d-block opacity-75">Products</small>
                                    <strong>{{ $stats['total_products'] }} Items</strong>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center justify-content-center">
                                <i class="bi bi-chat-square-text me-2" style="font-size: 1.5rem;"></i>
                                <div class="text-start">
                                    <small class="d-block opacity-75">New Feedback</small>
                                    <strong>{{ \App\Models\Feedback::where('is_read', false)->count() }} Unread</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card primary">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-uppercase mb-1" style="font-size: 0.85rem; font-weight: 600;">Total Orders</div>
                        <div class="h2 mb-0 font-weight-bold">{{ $stats['total_orders'] }}</div>
                    </div>
                    <div class="stat-icon">
                        <i class="bi bi-bag-check-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card stat-card warning">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-uppercase mb-1" style="font-size: 0.85rem; font-weight: 600;">Pending</div>
                        <div class="h2 mb-0 font-weight-bold">{{ $stats['pending_orders'] }}</div>
                    </div>
                    <div class="stat-icon">
                        <i class="bi bi-clock-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card stat-card info">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-uppercase mb-1" style="font-size: 0.85rem; font-weight: 600;">In Progress</div>
                        <div class="h2 mb-0 font-weight-bold">{{ $stats['in_progress_orders'] }}</div>
                    </div>
                    <div class="stat-icon">
                        <i class="bi bi-arrow-repeat"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card stat-card success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-uppercase mb-1" style="font-size: 0.85rem; font-weight: 600;">Completed</div>
                        <div class="h2 mb-0 font-weight-bold">{{ $stats['completed_orders'] }}</div>
                    </div>
                    <div class="stat-icon">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Product Statistics -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card border-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Products</h6>
                        <h3 class="mb-0">{{ $stats['total_products'] }}</h3>
                    </div>
                    <div class="text-primary" style="font-size: 2.5rem;">
                        <i class="bi bi-box-seam"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Available Products</h6>
                        <h3 class="mb-0">{{ $stats['available_products'] }}</h3>
                    </div>
                    <div class="text-success" style="font-size: 2.5rem;">
                        <i class="bi bi-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-danger">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Out of Stock</h6>
                        <h3 class="mb-0">{{ $stats['out_of_stock'] }}</h3>
                    </div>
                    <div class="text-danger" style="font-size: 2.5rem;">
                        <i class="bi bi-x-circle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Orders -->
<div class="card table-card">
    <div class="card-header bg-white py-3">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold text-primary">
                <i class="bi bi-clock-history me-2"></i>Recent Orders
            </h5>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-primary">
                View All <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        @if(count($recentOrders) > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">ID</th>
                            <th>Customer</th>
                            <th>Garment Type</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentOrders as $order)
                            <tr>
                                <td class="ps-4 fw-bold">#{{ $order->id }}</td>
                                <td>
                                    <div class="fw-bold">{{ $order->customer_name }}</div>
                                    <small class="text-muted">{{ $order->email }}</small>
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
                                <td>{{ $order->created_at->format('M d, Y') }}</td>
                                <td class="text-center">
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                <p class="text-muted mt-3">No orders yet.</p>
                <a href="{{ route('custom-order') }}" class="btn btn-primary" target="_blank">
                    <i class="bi bi-plus-circle me-2"></i>Create Test Order
                </a>
            </div>
        @endif
    </div>
</div>

<!-- Feedback & Chat Messages -->
<div class="row mt-4">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-primary">
                    <i class="bi bi-chat-square-text me-2"></i>Recent Feedback
                </h5>
                <span class="badge bg-primary">{{ \App\Models\Feedback::where('is_read', false)->count() }} New</span>
            </div>
            <div class="card-body">
                @php
                    $feedbacks = \App\Models\Feedback::orderBy('created_at', 'desc')->take(5)->get();
                @endphp
                
                @if($feedbacks->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($feedbacks as $feedback)
                            <div class="list-group-item px-0 {{ !$feedback->is_read ? 'bg-light' : '' }}">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1">
                                        <div class="d-flex align-items-center mb-1">
                                            <strong class="me-2">{{ $feedback->name }}</strong>
                                            @if(!$feedback->is_read)
                                                <span class="badge bg-danger badge-sm">New</span>
                                            @endif
                                        </div>
                                        <p class="mb-1 text-muted small">
                                            <i class="bi bi-tag me-1"></i>{{ $feedback->subject }}
                                        </p>
                                        <p class="mb-1 text-truncate">{{ Str::limit($feedback->message, 80) }}</p>
                                        <small class="text-muted">
                                            <i class="bi bi-clock me-1"></i>{{ $feedback->created_at->diffForHumans() }}
                                        </small>
                                    </div>
                                    <div class="ms-2">
                                        <button class="btn btn-sm btn-outline-primary" onclick="viewFeedback({{ $feedback->id }})">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="text-center mt-3">
                        <a href="#" class="btn btn-sm btn-outline-primary" onclick="showAllFeedback()">
                            View All Feedback
                        </a>
                    </div>
                @else
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                        <p class="mt-2">No feedback received yet</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0 fw-bold text-success">
                    <i class="bi bi-chat-dots me-2"></i>Live Chat Monitor
                </h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    <strong>Live Chat is Active</strong>
                    <p class="mb-0 small">Customers can chat with you from the website. Messages will appear here in real-time.</p>
                </div>
                
                <div class="chat-stats mb-3">
                    <div class="row text-center">
                        <div class="col-4">
                            <div class="p-3 bg-light rounded">
                                <h4 class="mb-0 text-primary">0</h4>
                                <small class="text-muted">Active Chats</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 bg-light rounded">
                                <h4 class="mb-0 text-success">0</h4>
                                <small class="text-muted">Today</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 bg-light rounded">
                                <h4 class="mb-0 text-info">0</h4>
                                <small class="text-muted">This Week</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center">
                    <p class="text-muted mb-3">
                        <i class="bi bi-lightbulb me-2"></i>
                        Chat messages are handled automatically by our bot. You can customize responses in the settings.
                    </p>
                    <button class="btn btn-success" onclick="alert('Chat management feature coming soon!')">
                        <i class="bi bi-gear me-2"></i>Configure Chat Bot
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0 fw-bold text-primary">
                    <i class="bi bi-lightning-charge me-2"></i>Quick Actions
                </h5>
            </div>
            <div class="card-body">
                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('admin.products.index') }}" class="btn btn-primary">
                        <i class="bi bi-box-seam me-2"></i>Manage Products
                    </a>
                    <a href="{{ route('admin.products.create') }}" class="btn btn-success">
                        <i class="bi bi-plus-circle me-2"></i>Add New Product
                    </a>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-info text-white">
                        <i class="bi bi-list-ul me-2"></i>View All Orders
                    </a>
                    <a href="{{ route('shop') }}" target="_blank" class="btn btn-outline-secondary">
                        <i class="bi bi-shop me-2"></i>View Shop
                    </a>
                    <a href="{{ route('home') }}" target="_blank" class="btn btn-outline-secondary">
                        <i class="bi bi-globe me-2"></i>View Website
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Feedback Modal -->
<div class="modal fade" id="feedbackModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-chat-square-text me-2"></i>Feedback Details
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="feedbackContent">
                <!-- Content loaded via JavaScript -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-danger" onclick="deleteFeedback()">
                    <i class="bi bi-trash me-2"></i>Delete
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let currentFeedbackId = null;

function viewFeedback(id) {
    currentFeedbackId = id;
    // In a real application, you would fetch feedback details via AJAX
    fetch(`/admin/feedback/${id}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('feedbackContent').innerHTML = `
                <div class="mb-3">
                    <strong>From:</strong> ${data.name}<br>
                    <strong>Email:</strong> <a href="mailto:${data.email}">${data.email}</a><br>
                    ${data.phone ? `<strong>Phone:</strong> ${data.phone}<br>` : ''}
                    <strong>Subject:</strong> ${data.subject}<br>
                    <strong>Date:</strong> ${new Date(data.created_at).toLocaleString()}
                </div>
                <div class="alert alert-light">
                    <strong>Message:</strong>
                    <p class="mb-0 mt-2">${data.message}</p>
                </div>
            `;
            new bootstrap.Modal(document.getElementById('feedbackModal')).show();
        })
        .catch(error => {
            alert('Error loading feedback details');
        });
}

function showAllFeedback() {
    // Redirect to feedback management page
    window.location.href = '/admin/feedback';
}

function deleteFeedback() {
    if (confirm('Are you sure you want to delete this feedback?')) {
        fetch(`/admin/feedback/${currentFeedbackId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        });
    }
}
</script>

@endsection
