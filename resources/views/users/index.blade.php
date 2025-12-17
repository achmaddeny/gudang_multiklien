@extends('layouts.app')

@section('content')
<div class="container">
    <a href="{{ route('users.create') }}" class="btn btn-success mb-3">Tambah User</a>

    <table class="table">
        <tr>
            <th>Nama</th>
            <th>Email</th>
            <th>Role</th>
        </tr>

        @foreach ($users as $user)
        <tr>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ $user->role }}</td>
        </tr>
        @endforeach
    </table>
</div>
@endsection
