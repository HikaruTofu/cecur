@extends('admin.admin_master')
@section('admin')


<div class="col-lg-12">
            <div class="bento-card">

                <div class="card-header border-0 bg-transparent p-0 mb-4">
                    <h2 class="mb-0">Update HomeAbout</h2>
                </div>
                <div class="card-body p-0">
                    <form action="{{ url('/about/update/'.$homeabout->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-4">
                            <label for="title" class="form-label text-secondary small text-uppercase fw-bold">Title</label>
                            <input type="text" class="form-control" id="title" name="title" value="{{ $homeabout->title ?? '' }}" required>
                        </div>
                        <div class="mb-4">
                            <label for="short_desc" class="form-label text-secondary small text-uppercase fw-bold">Short Description (Optional)</label>
                            <textarea class="form-control" id="short_desc" name="short_desc" rows="3">{{ $homeabout->short_desc ?? '' }}</textarea>
                            <div class="form-text">Brief summary or excerpt</div>
                        </div>
                        @if (str_contains($homeabout->long_desc ?? '', '.pdf') || str_contains($homeabout->long_desc ?? '', 'images/lowongan/'))
                            <input type="hidden" name="old_file" value="{{ $homeabout->long_desc }}">
                            <div class="mb-4">
                                <label for="formFile" class="form-label text-secondary small text-uppercase fw-bold">Upload PDF File</label>
                                <input type="file" name="file" class="form-control" accept=".pdf" id="formFile">
                                <div class="form-text">Current file: {{ $homeabout->long_desc }}</div>
                            </div>
                        @else
                            <div class="mb-4">
                                <label for="exampleFormControlTextarea1" class="form-label text-secondary small text-uppercase fw-bold">Description (Long Description)</label>
                                <textarea class="form-control" id="exampleFormControlTextarea1" name="description" rows="6">{{ $homeabout->long_desc ?? '' }}</textarea>
                            </div>
                        @endif
                        <div class="d-flex justify-content-end pt-4 mt-4 border-top">
                            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-2"></i> Update HomeAbout</button>
                        </div>
                    </form>
                </div>
            </div>



        </div>
        <script src="https://cdn.ckeditor.com/ckeditor5/36.0.1/classic/ckeditor.js"></script>
        <script>
            ClassicEditor
                .create( document.querySelector( '#exampleFormControlTextarea1' ) )
                .catch( error => {
                    console.error( error );
                } );
        </script>
@endsection
