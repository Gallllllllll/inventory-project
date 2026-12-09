@extends('layouts.app')
@section('title', 'Tambah Kategori')

@section('content')
<h4>Tambah Kategori</h4>
<div class="card card-body">
    <form action="{{ route('categories.store') }}" method="POST">
        @csrf
        @include('categories._form')
    </form>
</div>
@endsection