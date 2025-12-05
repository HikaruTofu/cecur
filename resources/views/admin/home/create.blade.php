@extends('admin.admin_master')
@section('admin')

<div class="col-lg-12">
    <div class="bento-card">
        <div class="card-header border-0 bg-transparent p-0 mb-4">
            <h2 class="mb-0">Create HomeAbout</h2>
        </div>
        <div class="card-body p-0">
            <form action="{{ route('store.about') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="exampleFormControlTextarea1" class="form-label text-secondary small text-uppercase fw-bold">Description</label>
                    <textarea class="form-control" id="exampleFormControlTextarea1" rows="6" name="desc"></textarea>
                </div>
                <div class="d-flex justify-content-end pt-4 mt-4 border-top">
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-2"></i> Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection