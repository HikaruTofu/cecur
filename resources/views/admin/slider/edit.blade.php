@extends('admin.admin_master')
@section('admin')
<div class="col-lg-12">
    <div class="bento-card">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>{{ session('success') }}</strong>
                <button type="button" class="close text-white" data-dismiss="alert" aria-label="Close" style="opacity: 1;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
        
        <div class="card-header border-0 bg-transparent p-0 mb-4">
            <h2 class="mb-0">Update Slider</h2>
        </div>
        <div class="card-body p-0">
            <form action="{{ url('/slider/update/'.$slider->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="old_image" value="{{ $slider->image }}">
                
                <div class="mb-3">
                    <label for="slider_title" class="form-label text-secondary small text-uppercase fw-bold">Slider Title</label>
                    <input type="text" name="slider_title" value="{{ $slider->title }}" class="form-control" id="slider_title">
                    @error('slider_title')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label for="slider_desc" class="form-label text-secondary small text-uppercase fw-bold">Slider Description</label>
                    <textarea name="slider_desc" rows="3" class="form-control" id="slider_desc">{{ $slider->description }}</textarea>
                    @error('slider_name') {{-- Keeping slider_name error check as in original --}}
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="slider_image" class="form-label text-secondary small text-uppercase fw-bold">Slider Image</label>
                    <div class="mb-3 p-3 border rounded bg-light text-center">
                        <img src="{{ asset($slider->image)}}" class="img-fluid rounded shadow-sm" style="max-height: 200px; width: auto;" alt="Current Image"/>
                    </div>
                    <input type="file" name="slider_image" class="form-control" id="slider_image" accept="image/*">
                    @error('slider_image')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>

                <div class="d-flex justify-content-end pt-4 mt-4 border-top">
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-2"></i> Update Slider</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
