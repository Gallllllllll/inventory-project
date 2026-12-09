@extends('layouts.app')
@section('title', 'Ubah Lokasi')

@section('content')
<h4>Ubah Lokasi</h4>
<div class="card card-body">
    <form action="{{ route('locations.update', $location) }}" method="POST">
        @csrf
        @method('PUT')
        @include('locations._form')
    </form>
</div>
@endsection