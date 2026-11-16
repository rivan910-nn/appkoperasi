@extends('layouts.app')

@section('page-title', 'Tambah Pinjaman')
@section('page-description', 'Form pengajuan pinjaman anggota koperasi.')

@section('content')

<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Form Tambah Pinjaman</h3>
    </div>

    <form action="{{ route('pinjaman.store') }}" method="POST">
        @csrf

        <div class="card-body">
            @include('pinjaman._form')
        </div>
    </form>
</div>

@endsection