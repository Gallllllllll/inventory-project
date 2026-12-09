@extends('layouts.app')
@section('title', 'Ubah Lokasi')
@section('page_title', 'Lokasi')

@section('content')
<x-page-header
    title="Ubah Lokasi"
    subtitle="Perbarui data lokasi. Kolom bertanda * wajib diisi."
    :breadcrumbs="['Lokasi' => route('locations.index'), 'Ubah' => null]" />

<div class="row">
    <div class="col-xl-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('locations.update', $location) }}" method="POST">
                    @csrf
                    @method('PUT')
                    @include('locations._form')
                </form>
            </div>
        </div>
    </div>
</div>
@endsection