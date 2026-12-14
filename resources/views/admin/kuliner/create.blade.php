@extends('layouts.admin')

@section('title', 'Tambah Tempat Kuliner')
@section('page-title', 'Tambah Tempat Kuliner')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.kuliner.index') }}">Data Tempat Kuliner</a></li>
    <li class="breadcrumb-item active" aria-current="page">Tambah</li>
@endsection

@section('content')
    <form action="{{ route('admin.kuliner.store') }}" method="POST" enctype="multipart/form-data" novalidate>
        @csrf
        @include('admin.kuliner._form')
    </form>
@endsection
