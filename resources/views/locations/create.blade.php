@extends('layouts.app')
@section('title', 'Tambah Lokasi')

@section('content')
<h4>Tambah Lokasi</h4>
<div class="card card-body">
    <form action="{{ route('locations.store') }}" method="POST">
        @csrf
        @include('locations._form')
    </form>
</div>
@endsection