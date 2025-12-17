@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Tambah User Baru</h2>
    <form action="{{ route('users.store') }}" method="POST">
        @csrf

        <label>Nama</label>
        <input type="text" name="name" class="form-control">

        <label>Email</label>
        <input type="email" name="email" class="form-control">

        <label>Password</label>
        <input type="password" name="password" class="form-control">

        <label>Role</label>
        <select name="role" class="form-control">
            <option value="admin">Admin</option>
            <option value="staff">Staff</option>
        </select>

        <button type="submit" class="btn btn-primary mt-3">Simpan</button>
    </form>
</div>
@endsection
