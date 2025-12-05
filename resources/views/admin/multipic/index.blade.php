
@extends('admin.admin_master')
@section('admin')
<div class="py-12">
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <div class="bento-card">
                    <div class="card-header border-0 bg-transparent p-0 mb-4">
                        <h4 class="mb-0">All Partners</h4>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th scope="col" class="text-secondary opacity-75">SL</th>
                                    <th scope="col" class="text-secondary opacity-75">Type</th>
                                    <th scope="col" class="text-secondary opacity-75">Image</th>
                                    <th scope="col" class="text-secondary opacity-75">Date</th>
                                    <th scope="col" class="text-end text-secondary opacity-75">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php($i = 1)
                                @foreach($images as $brand)
                                <tr>
                                    <th scope="row" class="text-secondary opacity-75">{{ isset($i) ? $i++ : ''}}</th>
                                    <td><span class="badge bg-light text-dark border">{{ ucfirst($brand->type) }}</span></td>
                                    <td>
                                        <div class="p-1 border rounded bg-white d-inline-block">
                                            <img src="{{ asset($brand->image) }}" style="height: 40px; width: auto; max-width: 80px;" alt="Partner">
                                        </div>
                                    </td>
                                    <td>
                                        @if($brand->created_at == NULL)
                                        <span class="text-muted small">No Date</span>
                                        @else
                                        <span class="text-body small">{{ Carbon\Carbon::parse($brand->created_at)->diffForHumans() }}</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        {{-- Keeping link functionality if it exists, styling the button --}}
                                        @if(isset($brand->link))
                                        <a href="{{$brand->link}}" class="btn btn-sm btn-outline-success me-1" target="_blank"><i class="bi bi-link-45deg"></i></a>
                                        @endif
                                        <a href="{{ url('/multi/edit/'.$brand->id) }}" class="btn btn-sm btn-info text-white me-1"><i class="bi bi-pencil"></i></a>
                                        <a href="{{ url('/multi/delete/'.$brand->id) }}" onclick="return confirm('Are You sure to delete?')" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>{{ session('success') }}</strong>
                    <button type="button" class="close text-white" data-dismiss="alert" aria-label="Close" style="opacity: 1;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                @endif
                
                <div class="bento-card">
                    <div class="card-header border-0 bg-transparent p-0 mb-4">
                        <h4 class="mb-0">Add Partner</h4>
                    </div>
                    <div class="card-body p-0">
                        <form action="{{ route('store.image') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label for="image" class="form-label text-secondary small text-uppercase fw-bold">Brand Image</label>
                                <input type="file" name="image[]" class="form-control" multiple="" id="image" accept="image/*">
                                @error('image')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                            
                            <div class="mb-4">
                                <label for="type" class="form-label text-secondary small text-uppercase fw-bold">Type</label>
                                <select name="type" class="form-select" id="type">
                                    <option value="funding">Funding Partner</option>
                                    <option value="implementing">Implementing Partner</option>
                                    <option value="city">City Partner</option>
                                    <option value="university">University Partner</option>
                                </select>
                                @error('brand_name') {{-- Keeping brand_name error check as in original --}}
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary"><i class="bi bi-upload me-2"></i> Upload Images</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
