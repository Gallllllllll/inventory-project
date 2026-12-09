@extends('layouts.app')
@section('title', 'Ubah Kategori')
@section('page_title', 'Kategori')

@section('content')
<x-page-header
    title="Ubah Kategori"
    subtitle="Perbarui data kategori. Kolom bertanda * wajib diisi."
    :breadcrumbs="['Kategori' => route('categories.index'), 'Ubah' => null]" />

<div class="row">
    <div class="col-xl-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('categories.update', $category) }}" method="POST">
                    @csrf
                    @method('PUT')
                    @include('categories._form')
                </form>
            </div>
        </div>
    </div>
</div>
@endsection