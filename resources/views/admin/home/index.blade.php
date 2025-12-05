@extends('admin.admin_master')
@section('admin')

    <div class="py-12">
        <div class="container">
            <div class="row">

            <div class="col-md-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="mb-0">Home About - V2 Content Sections</h3>
                    <a href="{{ route('add.about') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i> Add New Section</a>
                </div>
                
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>{{ session('success') }}</strong>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                @endif

                <div class="bento-card">
                    <div class="card-header border-0 bg-transparent p-0 mb-4">
                        <h4 class="mb-0">All V2 Content Sections</h4>
                        <p class="text-muted small mb-0">Manage Vision, Mission, Story, and other content blocks displayed on the frontend</p>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th scope="col" width="5%" class="text-secondary opacity-75">SL</th>
                                    <th scope="col" width="25%" class="text-secondary opacity-75">Title</th>
                                    <th scope="col" width="45%" class="text-secondary opacity-75">Description</th>
                                    <th scope="col" width="25%" class="text-end text-secondary opacity-75">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php($i = 1)
                                @forelse($homeabouts as $homeabout)
                                <tr>
                                    <th scope="row" class="text-secondary opacity-75">{{ isset($i) ? $i++ : '' }}</th>
                                    <td class="fw-medium">{{ $homeabout->title ?? 'Untitled' }}</td>
                                    <td>
                                        <div class="text-truncate" style="max-width: 500px;" title="{{ strip_tags($homeabout->long_desc ?? $homeabout->short_desc ?? 'No description') }}">
                                            {!! Str::limit(strip_tags($homeabout->long_desc ?? $homeabout->short_desc ?? ''), 150) !!}
                                        </div>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ url('/about/edit/'.$homeabout->id) }}" class="btn btn-sm btn-info text-white me-1" title="Edit this section">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        <a href="{{ url('/about/delete/'.$homeabout->id) }}" onclick="return confirm('Are you sure you want to delete this section?')" class="btn btn-sm btn-danger" title="Delete this section">
                                            <i class="bi bi-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="bi bi-inbox" style="font-size: 3rem; opacity: 0.3;"></i>
                                            <p class="mt-3 mb-2">No content sections found.</p>
                                            <p class="small">Create your first section (Vision, Mission, Story, etc.) to get started.</p>
                                            <a href="{{ route('add.about') }}" class="btn btn-primary btn-sm mt-2">
                                                <i class="bi bi-plus-lg me-1"></i> Add First Section
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if(isset($homeabouts) && $homeabouts->count() > 0)
                    <div class="card-footer bg-transparent border-0 pt-3">
                        <div class="row">
                            <div class="col-md-6">
                                <p class="text-muted small mb-0">
                                    <strong>Total Sections:</strong> {{ $homeabouts->count() }}
                                </p>
                            </div>
                            <div class="col-md-6 text-end">
                                <p class="text-muted small mb-0">
                                    <strong>Expected V2 Sections:</strong> Vision, Mission, Story
                                </p>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>


            </div>
        </div>



    </div>
@endsection
