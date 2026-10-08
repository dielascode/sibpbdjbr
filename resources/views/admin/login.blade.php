@extends('layouts.fullscreen-layout')

@section('content')

<div class="relative z-1 min-h-screen bg-white dark:bg-gray-900">

    <div class="flex min-h-screen w-full">

        {{-- FORM LOGIN --}}
        <div class="flex w-full flex-1 flex-col justify-center px-6 py-12 lg:w-1/2">

            <div class="mx-auto w-full max-w-md">

                {{-- Logo / Nama Aplikasi --}}
                <div class="mb-8 text-center">

                    <h1 class="text-3xl font-bold text-gray-800 dark:text-white">
                        SI-BPBD
                    </h1>

                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                        Sistem Informasi BPBD Kabupaten Jember
                    </p>

                </div>


                {{-- Judul --}}
                <div class="mb-6">

                    <h2 class="text-title-sm sm:text-title-md mb-2 font-semibold text-gray-800 dark:text-white/90">
                        Masuk ke Sistem
                    </h2>

                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Silakan masuk menggunakan akun Anda.
                    </p>

                </div>


                {{-- SUCCESS --}}
                @if (session('success'))

                    <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                        {{ session('success') }}
                    </div>

                @endif


                {{-- ERROR --}}
                @if (session('error'))

                    <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        {{ session('error') }}
                    </div>

                @endif


                {{-- VALIDATION ERROR --}}
                @if ($errors->any())

                    <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">

                        <ul class="list-disc space-y-1 pl-5">

                            @foreach ($errors->all() as $error)

                                <li>{{ $error }}</li>

                            @endforeach

                        </ul>

                    </div>

                @endif


                {{-- FORM --}}
                <form action="{{ route('login.process') }}" method="POST">

                    @csrf

                    <div class="space-y-5">

                        {{-- EMAIL --}}
                        <div>

                            <label
                                for="email"
                                class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400"
                            >
                                Email
                                <span class="text-error-500">*</span>
                            </label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="Masukkan email"
                                autofocus
                                class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                            >

                            @error('email')

                                <p class="mt-1 text-sm text-red-500">
                                    {{ $message }}
                                </p>

                            @enderror

                        </div>


                        {{-- PASSWORD --}}
                        <div>

                            <label
                                for="password"
                                class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400"
                            >
                                Password
                                <span class="text-error-500">*</span>
                            </label>

                            <div
                                x-data="{ showPassword: false }"
                                class="relative"
                            >

                                <input
                                    :type="showPassword ? 'text' : 'password'"
                                    id="password"
                                    name="password"
                                    placeholder="Masukkan password"
                                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent py-2.5 pr-11 pl-4 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                                >

                                <button
                                    type="button"
                                    @click="showPassword = !showPassword"
                                    class="absolute top-1/2 right-4 -translate-y-1/2 text-gray-500"
                                >

                                    <svg
                                        x-show="!showPassword"
                                        class="fill-current"
                                        width="20"
                                        height="20"
                                        viewBox="0 0 20 20"
                                    >
                                        <path
                                            d="M10 4C6.5 4 3.5 6.3 2.4 9.5a1 1 0 0 0 0 1C3.5 13.7 6.5 16 10 16s6.5-2.3 7.6-5.5a1 1 0 0 0 0-1C16.5 6.3 13.5 4 10 4Zm0 10c-2.8 0-5.1-1.7-6.1-4C4.9 7.7 7.2 6 10 6s5.1 1.7 6.1 4c-1 2.3-3.3 4-6.1 4Zm0-6.2A2.2 2.2 0 1 0 10 12a2.2 2.2 0 0 0 0-4.2Z"
                                        />
                                    </svg>

                                    <svg
                                        x-show="showPassword"
                                        class="fill-current"
                                        width="20"
                                        height="20"
                                        viewBox="0 0 20 20"
                                    >
                                        <path
                                            d="M4.6 3.6 3.6 4.6l1.3 1.3C3.7 6.8 2.9 8 2.4 9.5a1 1 0 0 0 0 1C3.5 13.7 6.5 16 10 16c1.3 0 2.5-.3 3.5-.9l1.9 1.9 1-1-11.8-11.8ZM10 14c-2.8 0-5.1-1.7-6.1-4 .4-.9 1-1.7 1.8-2.4l1.5 1.5A2.2 2.2 0 0 0 10 12.2c.4 0 .8-.1 1.1-.3l.9.9c-.6.3-1.3.5-2 .5Zm0-6.2c.4 0 .8.1 1.1.3l1.5 1.5c.1.3.2.6.2.9 0 .4-.1.7-.3 1L9.2 8.7c.2-.5.4-.9.8-.9Z"
                                        />
                                    </svg>

                                </button>

                            </div>

                            @error('password')

                                <p class="mt-1 text-sm text-red-500">
                                    {{ $message }}
                                </p>

                            @enderror

                        </div>


                        {{-- BUTTON --}}
                        <div>

                            <button
                                type="submit"
                                class="bg-brand-500 hover:bg-brand-600 flex w-full items-center justify-center rounded-lg px-4 py-3 text-sm font-medium text-white transition"
                            >
                                Masuk
                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </div>


        {{-- BAGIAN KANAN --}}
        <div class="bg-brand-950 relative hidden w-1/2 items-center justify-center lg:flex dark:bg-white/5">

            <div class="relative z-10 flex max-w-md flex-col items-center px-10 text-center">

                <h2 class="text-4xl font-bold text-white">
                    SI-BPBD
                </h2>

                <p class="mt-4 text-gray-300">
                    Sistem Informasi untuk mendukung pengelolaan
                    data dan logistik kebencanaan BPBD Kabupaten Jember.
                </p>

            </div>

        </div>

    </div>

</div>

@endsection
