@extends('admin.admin_master')
@section('admin')
<div class="col-lg-12">
    <div class="card card-default">
                            @if(session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <strong>{{ session('success') }}</strong>
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            @endif
                                <div class="card-header">Update Member</div>
                                <div class="card-body">
                                    <form action="{{ url('/brand/update/'.$brand->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="old_image" value="{{ $brand->brand_image }}">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1">Member Name</label>
                                                <input type="text" name="brand_name" value="{{ $brand->brand_name }}" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                                                @error('brand_name')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="form-group">
                                                <label for="exampleInputEmail1">Position</label>
                                                <input type="text" name="position" value="{{ $brand->jabatan }}" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                                                @error('brand_name')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="form-group">
                                                <img src="{{ asset($brand->brand_image)}}" style="height: 200px; width:400px"/>
                                            </div>
                                            <div class="form-group">
                                                <label for="exampleInputEmail1">Member Image</label>
                                                <input type="file" accept="image/png" name="brand_image" value="{{ asset($brand->brand_image) }}" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                                                @error('brand_image')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <div class="form-group">
                                                <label for="long_desc">Description</label>
                                                <textarea class="form-control" id="long_desc" name="desc">{{ $brand->desc }}</textarea>
                                            </div>

                                            <button type="submit" class="btn btn-primary">Update Brand</button>
                                        </form>
                                </div>
                            </div>
                </div>
    
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>
<script>
jQuery(document).ready(function($) {
$('#long_desc').summernote({
placeholder: 'Enter long description here...',
tabsize: 2,
height: 300
});
});

</script>
@endsection
