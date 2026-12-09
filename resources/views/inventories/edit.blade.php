@extends('layouts.app')
@section('title', 'Ubah Inventaris')

@section('content')
<h4>Ubah Inventaris</h4>
<div class="card card-body">
    <form action="{{ route('inventories.update', $inventory) }}" method="POST">
        @csrf
        @method('PUT')
        @include('inventories._form')
    </form>
</div>
@endsection