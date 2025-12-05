@extends('admin.admin_master')
@section('admin')

<div class="col-lg-12">
    <div class="bento-card">
        <div class="card-header border-0 bg-transparent p-0 mb-4">
            <h2 class="mb-0">Change Password</h2>
        </div>
        <div class="card-body p-0">
            <form method="post" action="{{ route('password.update') }}">
                @csrf
                <div class="mb-3">
                    <label for="current_password" class="form-label text-secondary small text-uppercase fw-bold">Current Password</label>
                    <input type="password" class="form-control" id="current_password" name="oldpassword" placeholder="Enter Current Password">
                    @error('oldpassword')
                    <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label text-secondary small text-uppercase fw-bold">New Password</label>
                    <input type="password" id="password" class="form-control" name="password" placeholder="Enter New Password">
                    @error('password')
                    <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="password_confirmation" class="form-label text-secondary small text-uppercase fw-bold">Confirm Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" class="form-control" placeholder="Confirm New Password">
                    @error('password_confirmation')
                    <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>
                <div class="d-flex justify-content-end pt-4 mt-4 border-top">
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-shield-lock me-2"></i> Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection