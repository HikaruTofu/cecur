@extends('admin.admin_master')
@section('admin')

<div class="py-12">
    <div class="container">
        <div class="bento-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0">All Media Coverage</h4>
                <a href="{{ route('add.media') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i> Add Media</a>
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
                            <th scope="col" width="20%" class="text-secondary opacity-75">Author</th>
                            <th scope="col" width="40%" class="text-secondary opacity-75">Title</th>
                            <th scope="col" width="15%" class="text-secondary opacity-75">Image</th>
                            <th scope="col" width="20%" class="text-end text-secondary opacity-75">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php($i = 1)
                        @foreach($news as $projects)
                        <tr>
                            <th scope="row" class="text-secondary opacity-75">{{ isset($i) ? $i++ : ''}}</th>
                            <td>{{ $projects->author }}</td>
                            <td class="fw-medium">{{ $projects->title }}</td>
                            <td>
                                <div class="ratio ratio-16x9" style="width: 80px;">
                                    <img src="{{ asset($projects->image) }}" class="object-fit-cover rounded-2" alt="Media Image">
                                </div>
                            </td>
                            <td class="text-end">
                                <a href="{{ url('/media/edit/'.$projects->id) }}" class="btn btn-sm btn-info text-white me-1"><i class="bi bi-pencil-square"></i> Edit</a>
                                <a href="{{ url('/news/delete/'.$projects->id) }}" onclick="return confirm('Are You sure to delete?')" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Delete</a>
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
