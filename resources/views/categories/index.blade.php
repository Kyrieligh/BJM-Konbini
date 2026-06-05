@extends('layout.app')
@section('content_title', 'Data Categories')
@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Data Categories</h3>
    </div>
    @if ($errors->any())
    <div class="alert alert-danger d-flex flex-column">
        @foreach ($errors->all() as $error)
        <small class="text-white my-2">{{ $error }}</small>
        
        @endforeach
    </div>

    @endif
    <div class="card-body">
        <div class="d-flex justify-content-end mb-2">
            <x-categories.form-categories />
        </div>
        <table class="table table-sm table-responsive" id="table2">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Name Category</th>
                    <th>Description</th>
                    <th>Options</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categories as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->name_category }}</td>
                    <td>{{ $item->description }}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <x-categories.form-categories :id="$item->id" />
                                <a href="{{ route('master-data.categories.destroy', $item->id) }}" data-confirm-delete="true"
                                    class="btn btn-danger">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection