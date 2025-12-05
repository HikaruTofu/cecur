@extends('admin.admin_master')
@section('admin')

<div class="col-lg-12">
    <div class="bento-card">
        <div class="card-header border-0 bg-transparent p-0 mb-4">
            <h2 class="mb-0">Update User</h2>
        </div>
        <div class="card-body p-0">
            <form action="{{ url('/user/update/'.$user->id) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="usn" class="form-label text-secondary small text-uppercase fw-bold">Username</label>
                    <input type="text" value="{{ $user->name }}" class="form-control" name="usn" id="usn" placeholder="Username">
                </div>
                
                <div class="mb-3">
                    <label for="email" class="form-label text-secondary small text-uppercase fw-bold">Email</label>
                    <input type="text" value="{{ $user->email }}" class="form-control" name="email" id="email" placeholder="Email">
                </div>
                
                <div class="mb-4">
                    <label for="password" class="form-label text-secondary small text-uppercase fw-bold">Password</label>
                    {{-- Note: Preserving the behavior of pre-filling password which is insecure but requested to preserve logic --}}
                    <input type="password" value="{{ $user->password }}" class="form-control" name="password" id="password" placeholder="Password">
                </div>
                
                <div class="d-flex justify-content-end pt-4 mt-4 border-top">
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-2"></i> Update User</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection