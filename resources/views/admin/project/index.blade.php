@extends('admin.admin_master')
@section('admin')

<div class="py-12">
    <div class="container">
        <div class="bento-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0">Our Projects</h4>
                <a href="{{ route('add.project') }}" class="btn btn-primary"><i class="bi bi-briefcase me-2"></i> Add Project</a>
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
                            <th scope="col" width="20%" class="text-secondary opacity-75">Title</th>
                            <th scope="col" width="20%" class="text-secondary opacity-75">Partners</th>
                            <th scope="col" width="10%" class="text-secondary opacity-75">Duration</th>
                            <th scope="col" width="15%" class="text-secondary opacity-75">Author</th>
                            <th scope="col" width="10%" class="text-secondary opacity-75">Image</th>
                            <th scope="col" width="20%" class="text-end text-secondary opacity-75">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php($i = 1)
                        @foreach($project as $projects)
                        <tr>
                            <th scope="row" class="text-secondary opacity-75">{{ isset($i) ? $i++ : ''}}</th>
                            <td class="fw-medium">{{ $projects->name }}</td>
                            <td>{{ Str::limit($projects->partners, 30) }}</td>
                            <td>{{ $projects->duration }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $projects->author }}</span></td>
                            <td><img src="{{ asset($projects->p_image) }}" class="rounded" style="height: 40px; width: auto; max-width: 70px; object-fit: cover;" alt="{{ $projects->name }}"></td>
                            <td class="text-end">
                                <a href="{{ url('/project/edit/'.$projects->id) }}" class="btn btn-sm btn-info text-white me-1"><i class="bi bi-pencil-square"></i> Edit</a>
                                <a href="{{ url('/project/delete/'.$projects->id) }}" onclick="return confirm('Are You sure to delete?')" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Delete</a>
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
