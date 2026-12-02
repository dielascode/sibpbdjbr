@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-screen-lg p-4 md:p-6">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Tambah FAQ Baru</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400">Tambahkan pertanyaan dan jawaban baru untuk halaman publik.</p>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
        <form action="{{ route('faqs.store') }}" method="POST">
            @csrf
            @include('admin.faq._form', ['submitLabel' => 'Simpan FAQ'])
        </form>
    </div>
</div>
@endsection
