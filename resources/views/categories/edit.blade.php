@extends('layouts.app')
@section('title', 'Ubah Kategori')

@section('content')
<h4>Ubah Kategori</h4>
<div class="card card-body">
    <form action="{{ route('categories.update', $category) }}" method="POST">
        @csrf
        @method('PUT')
        @include('categories._form')
    </form>
</div>
@endsection