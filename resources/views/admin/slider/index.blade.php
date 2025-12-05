@extends('admin.admin_master')
@section('admin')

<div class="py-12">
    <div class="container">
        <div class="bento-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0">All Sliders</h4>
                <a href="{{ route('add.slider') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i> Add Slider</a>
            </div>

            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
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
                            <th scope="col" width="5%" class="text-secondary opacity-75">SL</th>
                            <th scope="col" width="20%" class="text-secondary opacity-75">Slider Title</th>
                            <th scope="col" width="15%" class="text-secondary opacity-75">Slider Image</th>
                            <th scope="col" width="40%" class="text-secondary opacity-75">Description</th>
                            <th scope="col" width="20%" class="text-end text-secondary opacity-75">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php($i = 1)
                        @foreach($sliders as $slider)
                        <tr>
                            <th scope="row" class="text-secondary opacity-75">{{ isset($i) ? $i++ : ''}}</th>
                            <td class="fw-medium">{{ $slider->title }}</td>
                            <td>
                                <div class="ratio ratio-16x9 border rounded overflow-hidden" style="width: 80px;">
                                    <img src="{{ asset($slider->image) }}" class="object-fit-cover" alt="Slider">
                                </div>
                            </td>
                            <td class="text-muted small">{{ Str::limit($slider->description, 50) }}</td>
                            <td class="text-end">
                                <a href="{{ url('/slider/edit/'.$slider->id) }}" class="btn btn-sm btn-info text-white me-1"><i class="bi bi-pencil-square"></i></a>
                                <a href="{{ url('/slider/delete/'.$slider->id) }}" onclick="return confirm('Are You sure to delete?')" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
