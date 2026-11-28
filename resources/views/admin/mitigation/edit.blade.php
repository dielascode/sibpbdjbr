@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Edit Panduan Bencana" />

    <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="border-b border-gray-200 px-6 py-5 dark:border-gray-800">
            <h3 class="text-base font-medium text-gray-800 dark:text-white/90">Edit Data Panduan Bencana</h3>
        </div>
        <form action="{{ route('mitigations.update', $mitigation) }}" method="POST" enctype="multipart/form-data" class="p-4 sm:p-6">
            @csrf @method('PUT')
            @include('admin.mitigation._form', ['mitigation' => $mitigation])
        </form>
    </div>
@endsection