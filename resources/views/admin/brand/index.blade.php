@extends('admin.admin_master')
@section('admin')


<div class="py-12">
    <div class="row g-4">
        <!-- Brand List -->
        <div class="col-lg-8">
            <div class="bento-card h-100">
                <div class="card-header border-0 bg-transparent p-0 mb-4">
                    <h2 class="mb-0">All Members</h2>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th scope="col" width="5%" class="text-secondary opacity-75">SL</th>
                                <th scope="col" width="20%" class="text-secondary opacity-75">Member Name</th>
                                <th scope="col" width="15%" class="text-secondary opacity-75">Position</th>
                                <th scope="col" width="15%" class="text-secondary opacity-75">Image</th>
                                <th scope="col" width="20%" class="text-secondary opacity-75">Created At</th>
                                <th scope="col" width="25%" class="text-end text-secondary opacity-75">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($brands as $brand)
                            <tr>
                                <th scope="row" class="text-secondary opacity-75">{{ $brands->firstItem()+$loop->index }}</th>
                                <td class="fw-medium">{{ $brand->brand_name }}</td>
                                <td>{{ $brand->jabatan }}</td>
                                <td>
                                    <div class="ratio ratio-4x3" style="width: 60px;">
                                        <img src="{{ asset($brand->brand_image) }}" class="object-fit-cover rounded-2" alt="{{ $brand->brand_name }}">
                                    </div>
                                </td>
                                <td>
                                    @if($brand->created_at == NULL)
                                    <span class="text-danger small">No Date</span>
                                    @else
                                    <span class="text-secondary small">{{ Carbon\Carbon::parse($brand->created_at)->diffForHumans() }}</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ url('/brand/edit/'.$brand->id) }}" class="btn btn-sm btn-info text-white me-1"><i class="bi bi-pencil-square"></i> Edit</a>
                                    <a href="{{ url('/brand/delete/'.$brand->id) }}" onclick="return confirm('Are You sure to delete?')" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Delete</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <!-- Pagination -->
                <div class="mt-4">
                    {{ $brands->links() }}
                </div>
            </div>
        </div>

        <!-- Add Brand Form -->
        <div class="col-lg-4">
            <div class="bento-card">
                <div class="card-header border-0 bg-transparent p-0 mb-4">
                    <h3 class="mb-0">Add Member</h3>
                </div>
                <div class="card-body p-0">
                    <form action="{{ route('store.brand') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="brand_name" class="form-label text-secondary small text-uppercase fw-bold">Member Name</label>
                            <input type="text" name="brand_name" class="form-control" id="brand_name" placeholder="Full Name">
                            @error('brand_name')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="pos" class="form-label text-secondary small text-uppercase fw-bold">Position</label>
                            <input type="text" name="pos" class="form-control" id="pos" placeholder="Job Title">
                            @error('pos')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="long_desc" class="form-label text-secondary small text-uppercase fw-bold">Description</label>
                            <textarea class="form-control" id="long_desc" name="desc" rows="4"></textarea>
                            @error('desc')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="brand_image" class="form-label text-secondary small text-uppercase fw-bold">Member Image</label>
                            <input type="file" name="brand_image" accept="image/png, image/jpeg" class="form-control" id="brand_image">
                            @error('brand_image')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i> Add Member</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Summernote is legacy, but keeping script references if needed, or removing if we want plain textarea style. 
   The original used summernote for 'desc'. I will retain it for compatibility but style it cleanly if possible, 
   or just use the standard classes. --}}
<!-- Summernote Scripts (Retained) -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
{{-- Bootstrap 3 JS was here, removing it as we are on BS5 --}}
{{-- <script src="https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script> --}}
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
<script>
    jQuery(document).ready(function($) {
        $('#long_desc').summernote({
            placeholder: 'Brief description...',
            tabsize: 2,
            height: 150,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'clear']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['view', ['codeview', 'help']]
            ]
        });
    });
</script>
@endsection
