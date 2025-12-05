@extends('admin.admin_master')
@section('admin')

<div class="col-lg-12">
    <div class="bento-card">
        <div class="card-header border-0 bg-transparent p-0 mb-4">
            <h2 class="mb-0">Create Statistic</h2>
        </div>
        <div class="card-body p-0">
            <form action="{{ route('store.statistic') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="title" class="form-label text-secondary small text-uppercase fw-bold">Statistic Title</label>
                    <input type="text" class="form-control" name="title" id="title" placeholder="Enter Title">
                    @error('title')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label text-secondary small text-uppercase fw-bold">Description</label>
                    <textarea class="form-control" rows="4" name="description" id="description" placeholder="Enter Description"></textarea>
                    @error('description')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="image" class="form-label text-secondary small text-uppercase fw-bold">Icon/Image</label>
                    <input type="file" class="form-control" id="image" name="image">
                    @error('image')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>

                <div class="d-flex justify-content-end pt-4 mt-4 border-top">
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-2"></i> Submit Statistic</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
