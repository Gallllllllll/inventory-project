@extends('layouts.app')
@section('title', 'Ubah Inventaris')
@section('page_title', 'Inventaris')

@section('content')
<x-page-header
    title="Ubah Inventaris"
    subtitle="Perbarui data alat. Kolom bertanda * wajib diisi."
    :breadcrumbs="['Inventaris' => route('inventories.index'), 'Ubah' => null]" />

<div class="row">
    <div class="col-xl-9">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('inventories.update', $inventory) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    @include('inventories._form')
                </form>
            </div>
        </div>
    </div>
</div>
@endsection