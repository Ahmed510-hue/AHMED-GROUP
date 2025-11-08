@extends('layouts.admin')

@section('title', 'Feedback Management')
@section('page-title', 'Customer Feedback')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-chat-square-text me-2"></i>All Feedback
                </h5>
                <div>
                    <span class="badge bg-primary">{{ $feedbacks->total() }} Total</span>
                    <span class="badge bg-danger">{{ $feedbacks->where('is_read', false)->count() }} Unread</span>
                </div>
            </div>
            <div class="card-body">
                @if($feedbacks->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Status</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Subject</th>
                                    <th>Message</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($feedbacks as $feedback)
                                    <tr class="{{ !$feedback->is_read ? 'table-light' : '' }}">
                                        <td>
                                            @if($feedback->is_read)
                                                <span class="badge bg-success">Read</span>
                                            @else
                                                <span class="badge bg-danger">New</span>
                                            @endif
                                        </td>
                                        <td>{{ $feedback->name }}</td>
                                        <td>
                                            <a href="mailto:{{ $feedback->email }}">{{ $feedback->email }}</a>
                                        </td>
                                        <td>{{ $feedback->subject }}</td>
                                        <td>{{ Str::limit($feedback->message, 50) }}</td>
                                        <td>{{ $feedback->created_at->format('M d, Y H:i') }}</td>
                                        <td>
                                            <button class="btn btn-sm btn-primary" onclick="viewFeedback({{ $feedback->id }})">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-danger" onclick="deleteFeedback({{ $feedback->id }})">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-3">
                        {{ $feedbacks->links() }}
                    </div>
                @else
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-inbox" style="font-size: 4rem;"></i>
                        <p class="mt-3">No feedback received yet</p>
                    </div>
                @endif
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
                <button type="button" class="btn btn-danger" onclick="deleteFeedbackFromModal()">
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
    fetch(`/admin/feedback/${id}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('feedbackContent').innerHTML = `
                <div class="mb-3">
                    <div class="row">
                        <div class="col-md-6">
                            <strong>From:</strong> ${data.name}<br>
                            <strong>Email:</strong> <a href="mailto:${data.email}">${data.email}</a><br>
                            ${data.phone ? `<strong>Phone:</strong> ${data.phone}<br>` : ''}
                        </div>
                        <div class="col-md-6">
                            <strong>Subject:</strong> ${data.subject}<br>
                            <strong>Date:</strong> ${new Date(data.created_at).toLocaleString()}<br>
                            <strong>Status:</strong> ${data.is_read ? '<span class="badge bg-success">Read</span>' : '<span class="badge bg-danger">New</span>'}
                        </div>
                    </div>
                </div>
                <div class="alert alert-light">
                    <strong>Message:</strong>
                    <p class="mb-0 mt-2 white-space-pre-wrap">${data.message}</p>
                </div>
            `;
            new bootstrap.Modal(document.getElementById('feedbackModal')).show();
            
            // Reload page to update unread count
            setTimeout(() => location.reload(), 2000);
        })
        .catch(error => {
            alert('Error loading feedback details');
        });
}

function deleteFeedback(id) {
    if (confirm('Are you sure you want to delete this feedback?')) {
        fetch(`/admin/feedback/${id}`, {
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

function deleteFeedbackFromModal() {
    if (currentFeedbackId) {
        deleteFeedback(currentFeedbackId);
    }
}
</script>

<style>
.white-space-pre-wrap {
    white-space: pre-wrap;
}
</style>
@endsection
