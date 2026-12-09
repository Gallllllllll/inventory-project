@extends('layouts.app')
@section('title', 'Tambah Kategori')
@section('page_title', 'Kategori')

@section('content')
<x-page-header
    title="Tambah Kategori"
    subtitle="Isi data kategori baru. Kolom bertanda * wajib diisi."
    :breadcrumbs="['Kategori' => route('categories.index'), 'Tambah' => null]" />

<div class="row">
    <div class="col-xl-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf
                    @include('categories._form')
                </form>
            </div>
        </div>
    </div>
</div>
@endsection