@extends('layouts.app')
@section('title', 'Tambah Inventaris')
@section('page_title', 'Inventaris')

@section('content')
<x-page-header
    title="Tambah Inventaris"
    subtitle="Isi data alat baru. Kolom bertanda * wajib diisi."
    :breadcrumbs="['Inventaris' => route('inventories.index'), 'Tambah' => null]" />

<div class="row">
    <div class="col-xl-9">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('inventories.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @include('inventories._form')
                </form>
            </div>
        </div>
    </div>
</div>
@endsection