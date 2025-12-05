@extends('admin.admin_master')
@section('admin')

<div class="py-12">
    <div class="container">
        <div class="bento-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0">Contact Messages</h4>
            </div>

            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>{{ session('success') }}</strong>
                <button type="button" class="close text-white" data-dismiss="alert" aria-label="Close" style="opacity: 1;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th scope="col" width="5%" class="text-secondary opacity-75">SL</th>
                            <th scope="col" width="15%" class="text-secondary opacity-75">Name</th>
                            <th scope="col" width="20%" class="text-secondary opacity-75">Email</th>
                            <th scope="col" width="20%" class="text-secondary opacity-75">Subject</th>
                            <th scope="col" width="30%" class="text-secondary opacity-75">Message</th>
                            <th scope="col" width="10%" class="text-end text-secondary opacity-75">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php($i = 1)
                        @forelse($messages as $message)
                        <tr>
                            <th scope="row" class="text-secondary opacity-75">{{ isset($i) ? $i++ : ''}}</th>
                            <td class="fw-medium">{{ $message->name }}</td>
                            <td>{{ $message->email }}</td>
                            <td>{{ $message->subject }}</td>
                            <td class="text-muted small">{{ Str::limit($message->message, 50) }}</td>
                            <td class="text-end">
                                <a href="{{ url('/message/delete/'.$message->id) }}" onclick="return confirm('Are You sure to delete?')" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Delete</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                <p class="mt-2 mb-0">No messages yet. Messages sent from the contact form will appear here.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
