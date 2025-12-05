@extends('admin.admin_master')
@section('admin')

<div class="py-12">
    <div class="container">
        <div class="bento-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0">Activity Logs</h4>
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
                            <th scope="col" width="10%" class="text-secondary opacity-75">SL</th>
                            <th scope="col" width="45%" class="text-secondary opacity-75">User</th>
                            <th scope="col" width="45%" class="text-secondary opacity-75">Login At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php($i = 1)
                        @foreach($log as $projects)
                        <tr>
                            <th scope="row" class="text-secondary opacity-75">{{ isset($i) ? $i++ : ''}}</th>
                            <td class="fw-medium">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-circle me-2 bg-primary text-white d-flex align-items-center justify-content-center rounded-circle" style="width: 32px; height: 32px; font-size: 0.8rem;">
                                        {{ substr($projects->user->name, 0, 1) }}
                                    </div>
                                    {{ $projects->user->name }}
                                </div>
                            </td>
                            <td class="text-muted">{{ Carbon\Carbon::parse($projects->created_at)->diffForHumans() }} <small class="text-secondary ms-1">({{ $projects->created_at }})</small></td>                                
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
