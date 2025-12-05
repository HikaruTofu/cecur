@extends('admin.admin_master')
@section('admin')

<div class="col-lg-12">
    <div class="bento-card">
        <div class="card-header border-0 bg-transparent p-0 mb-4">
            <h2 class="mb-0">User Profile Update</h2>
        </div>
        
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <strong>{{ session('success') }}</strong>
            <button type="button" class="close text-white" data-dismiss="alert" aria-label="Close" style="opacity: 1;">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        @endif

        <div class="card-body p-0">
            <form method="post" action="{{ route('update.user.profile') }}">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label text-secondary small text-uppercase fw-bold">User Name</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ $user['name'] }}" placeholder="User Name">
                </div>
                <div class="mb-4">
                    <label for="email" class="form-label text-secondary small text-uppercase fw-bold">User Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="{{ $user['email'] }}" placeholder="User Email">
                </div>
                <div class="d-flex justify-content-end pt-4 mt-4 border-top">
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-person-check me-2"></i> Update Profile</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection