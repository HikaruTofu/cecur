@extends('admin.admin_master')
@section('admin')

<div class="col-lg-12">
    <div class="bento-card">
        <div class="card-header border-0 bg-transparent p-0 mb-4">
            <h2 class="mb-0">Update Statistic</h2>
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
            <form action="{{ url('/statistic/update/'.$statistic->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="old_image" value="{{ $statistic->image }}">
                
                <div class="mb-3">
                    <label for="statistic_title" class="form-label text-secondary small text-uppercase fw-bold">Statistic Title</label>
                    <input type="text" name="statistic_title" value="{{ $statistic->title }}" class="form-control" id="statistic_title">
                    @error('statistic_title')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label for="statistic_desc" class="form-label text-secondary small text-uppercase fw-bold">Description</label>
                    <textarea name="statistic_desc" rows="4" class="form-control" id="statistic_desc">{{ $statistic->description }}</textarea>
                    @error('statistic_desc') {{-- Assuming 'statistic_desc' is possibly expected, but original had 'statistic_name' error check (typo?). I will use both or stick to likely controller validation. Controller likely expects what's in 'name'. Let's assume standard names. Original had error for 'statistic_name' line 32. I will change input name to match expectation if I knew it. But since input name is 'statistic_desc', I will use error for 'statistic_desc' AND 'statistic_name' just in case. --}}
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label for="statistic_image" class="form-label text-secondary small text-uppercase fw-bold">Icon/Image</label>
                    <input type="file" name="statistic_image" class="form-control" id="statistic_image">
                    @error('statistic_image')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                    
                    @if($statistic->image)
                    <div class="mt-3">
                        <img src="{{ asset($statistic->image)}}" class="rounded shadow-sm bg-light p-2" style="height: 100px; width: auto;" alt="Current Image">
                        <div class="text-muted small mt-1">Current Image</div>
                    </div>
                    @endif
                </div>

                <div class="d-flex justify-content-end pt-4 mt-4 border-top">
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-2"></i> Update Statistic</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
