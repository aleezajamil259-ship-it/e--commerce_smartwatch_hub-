@extends('admin.layouts.app')

@section('title', 'Messages')
@section('page-title', 'Contact Messages')

@section('breadcrumb')
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active" aria-current="page">Messages</li>
    </ol>
@endsection

@section('content')
    <div class="admin-page-header">
        <div>
            <h2 class="admin-section-title">Contact Messages</h2>
            <p class="text-muted mb-0">Messages sent by customers through the contact form.</p>
        </div>
    </div>

    <div class="admin-card mt-4">
        <div class="admin-card-body p-0">
            @if ($messages->isEmpty())
                <div class="admin-empty-state py-5">
                    <i class="bi bi-envelope"></i>
                    <p>No messages yet</p>
                    <small class="text-muted">Customer enquiries from the contact page will appear here.</small>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table admin-table mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>From</th>
                                <th>Subject</th>
                                <th>Status</th>
                                <th>Received</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($messages as $message)
                                <tr class="{{ $message->is_read ? '' : 'table-light' }}">
                                    <td>{{ $message->id }}</td>
                                    <td>
                                        <strong>{{ $message->full_name }}</strong>
                                        <br><small class="text-muted">{{ $message->email }}</small>
                                    </td>
                                    <td>{{ str()->limit($message->subject, 50) }}</td>
                                    <td>
                                        @if ($message->is_read)
                                            <span class="badge bg-secondary-subtle text-secondary">Read</span>
                                        @else
                                            <span class="badge bg-primary-subtle text-primary">New</span>
                                        @endif
                                    </td>
                                    <td>{{ $message->created_at->format('M d, Y H:i') }}</td>
                                    <td class="text-end">
                                        <div class="admin-table-actions">
                                            <a href="{{ route('admin.contact-messages.show', $message) }}" class="btn btn-sm btn-outline-primary" title="View">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <form action="{{ route('admin.contact-messages.destroy', $message) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this message?');">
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
            @endif
        </div>
        @if ($messages->hasPages())
            <div class="admin-card-footer">{{ $messages->links() }}</div>
        @endif
    </div>
@endsection
