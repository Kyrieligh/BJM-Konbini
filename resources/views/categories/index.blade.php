@extends('layout.app')
@section('content_title', 'Data Categories')
@section('content')

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Data Categories</h3>
                </div>
                
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <x-categories.form-categories />
                        </div>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="table2" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th style="width: 5%">No</th>
                                    <th>Category Name</th>
                                    <th>Description</th>
                                    <th style="width: 15%">Option</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($categories as $index => $item)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $item->name_category }}</td>
                                        <td>{{ $item->description }}</td>
                                        <td>
                                            <div class="d-flex align-item-center">
                                                <x-categories.form-categories :id="$item->id" />
                                                
                                                <form action="{{ route('master-data.categories.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this category?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger ml-1">
                                                        <i class="fas fa-trash "></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div> 
                </div> 
            </div>
         </div> 
        </div> 
    </div> 
@endsection