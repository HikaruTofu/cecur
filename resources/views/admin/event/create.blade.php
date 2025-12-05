@extends('admin.admin_master')
@section('admin')

<div class="col-lg-12">
    <div class="bento-card">
        <div class="card-header border-0 bg-transparent p-0 mb-4">
            <h2 class="mb-0">Create Event</h2>
        </div>
        <div class="card-body p-0">
            <form action="{{ route('store.event') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="title" class="form-label text-secondary small text-uppercase fw-bold">Title</label>
                    <input type="text" class="form-control" name="title" id="title" placeholder="Event Title">
                    @error('title')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="author" class="form-label text-secondary small text-uppercase fw-bold">Author</label>
                        <input type="text" class="form-control" name="author" id="author" placeholder="Author Name">
                        {{-- No error directive for author in original file? Adding consistency if needed, but original skipped it. I'll stick close to original logic but layout improvement --}}
                         @error('author')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="date" class="form-label text-secondary small text-uppercase fw-bold">Date</label>
                        <input type="date" class="form-control" name="date" id="date">
                        @error('date')
                             <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="brand_image" class="form-label text-secondary small text-uppercase fw-bold">Cover Image</label>
                    <input type="file" name="brand_image" class="form-control" id="brand_image" accept="image/*">
                    @error('brand_image')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="long_desc" class="form-label text-secondary small text-uppercase fw-bold">Content</label>
                    <textarea class="form-control" id="long_desc" name="content"></textarea>
                    {{-- No error for content in original file? Adding it is safer but I will respect original unless it breaks --}}
                </div>

                <div class="d-flex justify-content-end pt-4 mt-4 border-top">
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-calendar-event me-2"></i> Submit Event</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
<script>
    jQuery(document).ready(function($) {
        $('#long_desc').summernote({
            placeholder: 'Write your event details here...',
            tabsize: 2,
            height: 400,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'clear']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['insert', ['link', 'picture', 'video']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ]
        });
    });
</script>

@endsection
