@extends('layouts.app')
@section('title', 'Tambah Inventaris')

@section('content')
<h4>Tambah Inventaris</h4>
<div class="card card-body">
    <form action="{{ route('inventories.store') }}" method="POST">
        @csrf
        @include('inventories._form')
    </form>
</div>
@endsection