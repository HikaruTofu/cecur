@extends('admin.admin_master')
@section('admin')
<div class="py-12">
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <div class="bento-card mb-4">
                    <div class="card-header border-0 bg-transparent p-0 mb-4">
                        <h4 class="mb-0">All Categories</h4>
                    </div>
                    
                    @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                        <strong>{{ session('success') }}</strong>
                        <button type="button" class="close text-white" data-dismiss="alert" aria-label="Close" style="opacity: 1;">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th scope="col" class="text-secondary opacity-75">SL</th>
                                    <th scope="col" class="text-secondary opacity-75">Category Name</th>
                                    <th scope="col" class="text-secondary opacity-75">User</th>
                                    <th scope="col" class="text-secondary opacity-75">Created At</th>
                                    <th scope="col" class="text-end text-secondary opacity-75">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($categories as $cat)
                                <tr>
                                    <th scope="row" class="text-secondary opacity-75">{{ $categories->firstItem()+$loop->index }}</th>
                                    <td class="fw-medium">{{ $cat->category_name }}</td>
                                    <td><span class="badge bg-light text-dark border">{{ $cat->user->name }}</span></td>
                                    <td class="text-muted small">
                                        @if($cat->created_at == NULL)
                                        <span class="text-danger">No Date</span>
                                        @else
                                        {{ Carbon\Carbon::parse($cat->created_at)->diffForHumans() }}
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ url('category/edit/'.$cat->id) }}" class="btn btn-sm btn-info text-white me-1"><i class="bi bi-pencil-square"></i></a>
                                        <a href="{{ url('/SoftDeletes/category/'.$cat->id) }}" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="px-4 py-2">
                            {{ $categories->links() }}
                        </div>
                    </div>
                </div>

                {{-- Trash Section --}}
                <div class="bento-card">
                    <div class="card-header border-0 bg-transparent p-0 mb-4">
                        <h4 class="mb-0 text-danger"><i class="bi bi-trash me-2"></i>Trashed Categories</h4>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th scope="col" class="text-secondary opacity-75">SL</th>
                                    <th scope="col" class="text-secondary opacity-75">Category Name</th>
                                    <th scope="col" class="text-secondary opacity-75">User</th>
                                    <th scope="col" class="text-secondary opacity-75">Created At</th>
                                    <th scope="col" class="text-end text-secondary opacity-75">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($trashCat as $cat)
                                <tr>
                                    <th scope="row" class="text-secondary opacity-75">{{ $categories->firstItem()+$loop->index }}</th>
                                    <td class="fw-medium text-muted">{{ $cat->category_name }}</td>
                                    <td class="text-muted">{{ $cat->user->name }}</td>
                                    <td class="text-muted small">
                                        @if($cat->created_at == NULL)
                                        <span class="text-danger">No Date</span>
                                        @else
                                        {{ Carbon\Carbon::parse($cat->created_at)->diffForHumans() }}
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ url('category/restore/'.$cat->id) }}" class="btn btn-sm btn-info text-white me-1">Restore</a>
                                        <a href="{{ url('pdelete/category/'.$cat->id) }}" class="btn btn-sm btn-danger">Delete</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                         <div class="px-4 py-2">
                            {{ $trashCat->links() }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="bento-card">
                    <div class="card-header border-0 bg-transparent p-0 mb-4">
                        <h4 class="mb-0">Add Category</h4>
                    </div>
                    <div class="card-body p-0">
                        <form action="{{ route('store.category') }}" method="POST">
                            @csrf
                            <div class="mb-4">
                                <label for="category_name" class="form-label text-secondary small text-uppercase fw-bold">Category Name</label>
                                <input type="text" name="category_name" class="form-control" id="category_name" placeholder="Enter Category Name">
                                @error('category_name')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i> Add Category</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
