@extends('layouts.admin')

@section('title', 'Edit Tempat Kuliner')
@section('page-title', 'Edit Tempat Kuliner')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.kuliner.index') }}">Data Tempat Kuliner</a></li>
    <li class="breadcrumb-item active" aria-current="page">Edit {{ $tempatKuliner->id_tempat }}</li>
@endsection

@section('content')
    <form action="{{ route('admin.kuliner.update', $tempatKuliner) }}" method="POST" enctype="multipart/form-data" novalidate>
        @csrf
        @method('PUT')
        @include('admin.kuliner._form')
    </form>
@endsection
