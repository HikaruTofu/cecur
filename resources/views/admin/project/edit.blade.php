@extends('admin.admin_master')
@section('admin')

<div class="col-lg-12">
    <div class="bento-card">
        <div class="card-header border-0 bg-transparent p-0 mb-4">
            <h2 class="mb-0">Update Project</h2>
        </div>
        <div class="card-body p-0">
            <form action="{{ url('/project/update/'.$project->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-12 mb-3">
                        <label for="title" class="form-label text-secondary small text-uppercase fw-bold">Title</label>
                        <input type="text" value="{{ $project->name }}" class="form-control" name="title" id="title" placeholder="Project Title">
                        @error('title')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="focus" class="form-label text-secondary small text-uppercase fw-bold">Focus Area</label>
                        <input type="text" value="{{ $project->focus }}" class="form-control" name="focus" id="focus" placeholder="e.g. Sustainable Energy">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="scope" class="form-label text-secondary small text-uppercase fw-bold">Scope of Work</label>
                        <input type="text" value="{{ $project->scope }}" class="form-control" name="scope" id="scope" placeholder="e.g. Research & Development">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="partners" class="form-label text-secondary small text-uppercase fw-bold">Partners</label>
                        <input type="text" value="{{ $project->partners }}" class="form-control" name="partners" id="partners" placeholder="Partner Organizations">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="location" class="form-label text-secondary small text-uppercase fw-bold">Location</label>
                        <input type="text" value="{{ $project->location }}" class="form-control" name="location" id="location" placeholder="Project Location">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="duration" class="form-label text-secondary small text-uppercase fw-bold">Duration</label>
                        <input type="text" value="{{ $project->duration }}" class="form-control" name="duration" id="duration" placeholder="e.g. 2023 - 2025">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="issues" class="form-label text-secondary small text-uppercase fw-bold">Issues</label>
                        <input type="text" value="{{ $project->issues }}" class="form-control" name="issues" id="issues" placeholder="Key Issues Addressed">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="author" class="form-label text-secondary small text-uppercase fw-bold">Author</label>
                        <input type="text" value="{{ $project->author }}" class="form-control" name="author" id="author" placeholder="Project Author">
                        @error('author')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="brand_image" class="form-label text-secondary small text-uppercase fw-bold">Project Image</label>
                        <input type="file" name="brand_image" class="form-control" id="brand_image" accept="image/*">
                        @if($project->p_image)
                            <div class="mt-2">
                                <img src="{{ asset($project->p_image) }}" alt="Current Image" class="rounded pb-1" style="height: 60px;">
                                <span class="d-block text-muted small">Current Image</span>
                            </div>
                        @endif
                        @error('brand_image')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-12 mb-3">
                        <label for="long_desc" class="form-label text-secondary small text-uppercase fw-bold">Content</label>
                        <textarea class="form-control" id="long_desc" name="content">{!! $project->content !!}</textarea>
                        @error('content')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end pt-4 mt-4 border-top">
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-2"></i> Update Project</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Summernote Configuration --}}
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
<script>
    jQuery(document).ready(function($) {
        $('#long_desc').summernote({
            placeholder: 'Brief description of the project...',
            tabsize: 2,
            height: 300,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'clear']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture', 'video']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ]
        });
    });
</script>
@endsection