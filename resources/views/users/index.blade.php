@extends('layout.app')
@section('content_title', 'Data Users')
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="m-0 border-0">Data User</h5>
        <x-user.form-user />
    </div>
    <div class="card-body p-2">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Opsi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <x-user.form-user :id="$user->id" :name="$user->name" :email="$user->email" />
                            
                            <x-user.reset-password :id="$user->id" />

                            <a href="{{ route('users.destroy', $user->id) }}" class="btn btn-danger mx-1" data-confirm-delete="true">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection