@extends('admin.admin_master')
@section('admin')

<div class="col-lg-12">
    <div class="bento-card">
        <div class="card-header border-0 bg-transparent p-0 mb-4">
            <h2 class="mb-0">Create User</h2>
        </div>
        <div class="card-body p-0">
            <form action="{{ route('store.user') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="usn" class="form-label text-secondary small text-uppercase fw-bold">Username</label>
                    <input type="text" class="form-control" name="usn" id="usn" placeholder="Enter Username">
                </div>                    
                
                <div class="mb-3">
                    <label for="email" class="form-label text-secondary small text-uppercase fw-bold">Email</label>
                    <input type="text" class="form-control" name="email" id="email" placeholder="Enter Email">
                </div>                    
                
                <div class="mb-4">
                    <label for="password" class="form-label text-secondary small text-uppercase fw-bold">Password</label>
                    <input type="password" class="form-control" name="password" id="password" placeholder="Enter Password">
                </div>                    
                
                <div class="d-flex justify-content-end pt-4 mt-4 border-top">
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-2"></i> Submit User</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection