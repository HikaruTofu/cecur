@extends('admin.admin_master')
@section('admin')
<div class="py-12">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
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
                        <h4 class="mb-0">Update Partner Data</h4>
                    </div>
                    <div class="card-body p-0">
                        <form action="{{ url('/multi/update/'.$brand->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="old_image" value="{{ $brand->image }}">
                            
                            <div class="mb-3">
                                <label for="type" class="form-label text-secondary small text-uppercase fw-bold">Type</label>
                                <select name="type" class="form-select" id="type">
                                    <option value="funding" {{$brand->type == 'funding' ? "selected" : ""}}>Funding Partner</option>
                                    <option value="implementing" {{$brand->type == 'implementing' ? "selected" : ""}}>Implementing Partner</option>
                                    <option value="city" {{$brand->type == 'city' ? "selected" : ""}}>City Partner</option>
                                    <option value="university" {{$brand->type == 'university' ? "selected" : ""}}>University Partner</option>
                                </select>
                                @error('brand_name')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="brand_image" class="form-label text-secondary small text-uppercase fw-bold">Partner Image</label>
                                <div class="mb-3 p-3 border rounded bg-light text-center">
                                    <img src="{{ asset($brand->image)}}" class="img-fluid rounded shadow-sm" style="max-height: 200px; width: auto;" alt="Current Image"/>
                                </div>
                                <input type="file" name="brand_image" class="form-control" id="brand_image" accept="image/*">
                                @error('brand_image')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-end pt-3 border-top">
                                <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-2"></i> Update Partner</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
