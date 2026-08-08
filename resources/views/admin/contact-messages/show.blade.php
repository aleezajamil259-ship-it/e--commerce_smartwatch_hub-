@extends('admin.layouts.app')

@section('title', 'Message from '.$contactMessage->full_name)
@section('page-title', 'Message Details')

@section('breadcrumb')
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.contact-messages.index') }}">Messages</a></li>
        <li class="breadcrumb-item active" aria-current="page">View</li>
    </ol>
@endsection

@section('content')
    <div class="admin-page-header">
        <div>
            <h2 class="admin-section-title">{{ $contactMessage->subject }}</h2>
            <p class="text-muted mb-0">Received on {{ $contactMessage->created_at->format('M d, Y \a\t H:i') }}</p>
        </div>
        <a href="{{ route('admin.contact-messages.index') }}" class="btn btn-outline-secondary">Back to Messages</a>
    </div>

    <div class="row g-4 mt-2">
        <div class="col-lg-8">
            <div class="admin-card">
                <div class="admin-card-header"><h5 class="mb-0">Message</h5></div>
                <div class="admin-card-body">
                    <p style="white-space: pre-wrap; line-height: 1.8; margin: 0;">{{ $contactMessage->message }}</p>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="admin-card">
                <div class="admin-card-header"><h5 class="mb-0">Sender Details</h5></div>
                <div class="admin-card-body">
                    <ul class="admin-info-list">
                        <li><span>Name</span><strong>{{ $contactMessage->full_name }}</strong></li>
                        <li><span>Email</span><strong><a href="mailto:{{ $contactMessage->email }}">{{ $contactMessage->email }}</a></strong></li>
                        <li><span>Phone</span><strong>{{ $contactMessage->phone ?? '—' }}</strong></li>
                        <li><span>Subject</span><strong>{{ $contactMessage->subject }}</strong></li>
                        <li><span>Status</span><strong>{{ $contactMessage->is_read ? 'Read' : 'New' }}</strong></li>
                    </ul>
                </div>
            </div>

            <form action="{{ route('admin.contact-messages.destroy', $contactMessage) }}" method="POST" class="mt-3" onsubmit="return confirm('Delete this message?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger w-100">Delete Message</button>
            </form>
        </div>
    </div>
@endsection
