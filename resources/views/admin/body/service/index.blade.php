@extends('admin.admin_master')
@section('admin')

<div class="py-12">
    <div class="container">
        <div class="bento-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0">Service Management</h4>
                <a href="{{ route('add.about') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i> Add Service</a>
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
                            <th scope="col" width="20%" class="text-secondary opacity-75">Title</th>
                            <th scope="col" width="50%" class="text-secondary opacity-75">Description</th>
                            <th scope="col" width="20%" class="text-end text-secondary opacity-75">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php($i = 1)
                        @foreach($homeservices as $homeservice)
                        <tr>
                            <th scope="row" class="text-secondary opacity-75">{{ isset($i) ? $i++ : ''}}</th>
                            <td class="fw-medium">{{ $homeservice->title }}</td>
                            <td class="text-muted small">{{ Str::limit($homeservice->description, 60) }}</td>
                            <td class="text-end">
                                <a href="{{ url('/service/edit/'.$homeservice->id) }}" class="btn btn-sm btn-info text-white me-1"><i class="bi bi-pencil-square"></i> Edit</a>
                                <a href="{{ url('/service/delete/'.$homeservice->id) }}" onclick="return confirm('Are you sure to delete?')" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Delete</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection