@extends('layouts.app')

@section('page-title', 'Edit Pinjaman')
@section('page-description', 'Perbarui data pengajuan pinjaman.')

@section('content')

<div class="card card-warning">
    <div class="card-header">
        <h3 class="card-title">Form Edit Pinjaman</h3>
    </div>

    <form action="{{ route('pinjaman.update', $pinjaman->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card-body">
            @include('pinjaman._form')
        </div>
    </form>
</div>

@endsection