@extends('admin.layout')
@section('title', 'Ticket #' . $ticket->id)
@section('breadcrumbs')
    <x-admin-breadcrumbs title="Ticket #{{ $ticket->id }}" :links="[['label' => 'Support Tickets', 'url' => route('admin.support-tickets.index')]]" />
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-4">
            <div class="card custom-card">
                <div class="card-header"><h3 class="card-title">Ticket Details</h3></div>
                <div class="card-body">
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <td class="text-muted">Subject</td>
                            <td class="fw-medium">{{ $ticket->subject }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Status</td>
                            <td>
                                @if($ticket->isClosed())
                                    <span class="badge bg-secondary-transparent">Closed</span>
                                @else
                                    <span class="badge bg-success-transparent">Open</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">Agent</td>
                            <td>{{ $ticket->agent?->name ?? '—' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Mobile</td>
                            <td>{{ $ticket->agent?->mobile ?? '—' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Created</td>
                            <td>{{ $ticket->created_at->format('d M Y H:i') }}</td>
                        </tr>
                        @if($ticket->isClosed())
                        <tr>
                            <td class="text-muted">Closed</td>
                            <td>{{ $ticket->closed_at?->format('d M Y H:i') ?? '—' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Closed By</td>
                            <td>{{ $ticket->closedBy?->name ?? '—' }}</td>
                        </tr>
                        @endif
                    </table>
                </div>
                @if($ticket->isOpen())
                    @can('Close Support Tickets')
                    <div class="card-footer text-end">
                        <form action="{{ route('admin.support-tickets.close', $ticket) }}" method="POST"
                              onsubmit="return confirm('Close this ticket? Agents will not be able to reply.');">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-wave btn-sm">
                                <i class="ri-close-circle-line me-1"></i> Close Ticket
                            </button>
                        </form>
                    </div>
                    @endcan
                @endif
            </div>
        </div>

        <div class="col-md-8">
            <div class="card custom-card">
                <div class="card-header"><h3 class="card-title">Conversation</h3></div>
                <div class="card-body" style="max-height: 480px; overflow-y: auto;">
                    @forelse($ticket->messages as $message)
                        @php $isAdmin = $message->sender_type === 'admin'; @endphp
                        <div class="d-flex mb-3 {{ $isAdmin ? 'justify-content-end' : 'justify-content-start' }}">
                            <div class="p-3 rounded {{ $isAdmin ? 'bg-primary-transparent' : 'bg-light' }}" style="max-width: 80%;">
                                <div class="d-flex justify-content-between gap-3 mb-1">
                                    <span class="fw-semibold fs-13">{{ $message->senderName() }}</span>
                                    <span class="text-muted fs-11">{{ $message->created_at->format('d M Y H:i') }}</span>
                                </div>
                                <div class="fs-13" style="white-space: pre-wrap;">{{ $message->body }}</div>
                                <div class="mt-1">
                                    <span class="badge {{ $isAdmin ? 'bg-primary-transparent' : 'bg-secondary-transparent' }}">
                                        {{ ucfirst($message->sender_type) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No messages yet.</p>
                    @endforelse
                </div>

                @if($ticket->isOpen())
                    @can('Reply Support Tickets')
                    <div class="card-footer">
                        <form action="{{ route('admin.support-tickets.reply', $ticket) }}" method="POST">
                            @csrf
                            <div class="mb-2">
                                <label class="form-label">Reply</label>
                                <textarea name="message" class="form-control @error('message') is-invalid @enderror"
                                          rows="3" required maxlength="5000"
                                          placeholder="Type your reply…">{{ old('message') }}</textarea>
                                @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="text-end">
                                <button type="submit" class="btn btn-primary btn-wave">
                                    <i class="ri-send-plane-line me-1"></i> Send Reply
                                </button>
                            </div>
                        </form>
                    </div>
                    @endcan
                @else
                    <div class="card-footer">
                        <p class="text-muted mb-0"><i class="ri-lock-line me-1"></i> This ticket is closed. Replies are disabled.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
