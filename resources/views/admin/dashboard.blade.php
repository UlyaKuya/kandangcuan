@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Dashboard Admin</h3>
        <a href="/logout-admin" class="btn btn-danger btn-sm">Logout</a>
    </div>

    <a href="/admin/produk/create" class="btn btn-success">
        + Tambah Produk
    </a>

</div>
@endsection
