@extends('admin.admin_master')
@section('admin')

<div class="col-lg-12">
    <div class="bento-card">
        <div class="card-header border-0 bg-transparent p-0 mb-4">
            <h2 class="mb-0">Edit Contact</h2>
        </div>
        <div class="card-body p-0">
            <form action="{{ url('/contact/update/'.$contact->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="phone" class="form-label text-secondary small text-uppercase fw-bold">Phone</label>
                    <input type="text" class="form-control" name="phone" id="phone" placeholder="Phone" value="{{ $contact->phone }}">
                </div>
                
                <div class="mb-3">
                    <label for="email" class="form-label text-secondary small text-uppercase fw-bold">Email</label>
                    <input class="form-control" type="email" id="email" name="email" placeholder="Email" value="{{ $contact->email }}">
                </div>

                <div class="mb-4">
                    <label for="address" class="form-label text-secondary small text-uppercase fw-bold">Address</label>
                    <textarea class="form-control" id="address" rows="3" name="address" placeholder="Address">{{ $contact->address }}</textarea>
                </div>

                <div class="d-flex justify-content-end pt-4 mt-4 border-top">
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-2"></i> Update Contact</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection