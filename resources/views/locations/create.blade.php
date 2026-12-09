@extends('layouts.app')
@section('title', 'Tambah Lokasi')
@section('page_title', 'Lokasi')

@section('content')
<x-page-header
    title="Tambah Lokasi"
    subtitle="Isi data lokasi baru. Kolom bertanda * wajib diisi."
    :breadcrumbs="['Lokasi' => route('locations.index'), 'Tambah' => null]" />

<div class="row">
    <div class="col-xl-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('locations.store') }}" method="POST">
                    @csrf
                    @include('locations._form')
                </form>
            </div>
        </div>
    </div>
</div>
@endsection