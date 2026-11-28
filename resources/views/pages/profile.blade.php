@extends('layouts.app')

@section('content')
    <div x-data="{
        isProfileInfoModal: {{ $errors->default->any() ? 'true' : 'false' }},
        isPasswordModal: {{ $errors->updatePassword->any() ? 'true' : 'false' }},
        avatarPreview: '{{ $user->avatar_url }}'
    }">
        <x-common.page-breadcrumb pageTitle="User Profile" />

        @if (session('success'))
            <div
                class="mb-6 flex items-center justify-between rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-700 dark:border-green-500/20 dark:bg-green-500/10 dark:text-green-400">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="rounded-2xl border border-gray-200 bg-white p-5 lg:p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <h3 class="mb-5 text-lg font-semibold text-gray-800 lg:mb-7 dark:text-white/90">
                Profil Pengguna SI-BPBD
            </h3>

            <x-profile.profile-card :user="$user" />
            <x-profile.personal-info-card :user="$user" />
            <x-profile.security-card />
        </div>

        <!-- BEGIN MODAL: Edit Profil -->
        <div x-show="isProfileInfoModal" x-cloak
            class="fixed inset-0 z-99999 flex items-center justify-center overflow-y-auto p-5">
            <div class="fixed inset-0 h-full w-full bg-gray-400/50 backdrop-blur-[32px]"></div>
            <div @click.outside="isProfileInfoModal = false"
                class="no-scrollbar relative w-full max-w-[650px] overflow-y-auto rounded-3xl bg-white p-6 lg:p-10 dark:bg-gray-900">
                <button type="button" @click="isProfileInfoModal = false"
                    class="transition-color absolute top-5 right-5 z-999 flex h-10 w-10 items-center justify-center rounded-full bg-gray-100 text-gray-400 hover:bg-gray-200 hover:text-gray-600 dark:bg-white/[0.05] dark:text-gray-400 dark:hover:bg-white/[0.07] dark:hover:text-gray-300">
                    ✕
                </button>

                <div class="pr-10">
                    <h4 class="mb-1.5 text-2xl font-semibold text-gray-800 dark:text-white/90">
                        Edit Informasi Profil
                    </h4>
                    <p class="mb-6 text-sm text-gray-500 dark:text-gray-400">
                        Perbarui data kepegawaian dan kontak Anda. Hak akses role dikelola oleh Super Admin.
                    </p>
                </div>

                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="flex flex-col">
                    @csrf
                    @method('PUT')

                    <div class="custom-scrollbar max-h-[65vh] overflow-y-auto pr-1">
                        <!-- Upload Avatar -->
                        <div class="mb-6 flex items-center gap-5">
                            <div class="relative size-20 shrink-0 rounded-full">
                                <img :src="avatarPreview" alt="Preview Avatar"
                                    class="size-20 rounded-full border border-gray-200 object-cover dark:border-gray-700" />
                                <label for="avatar-upload"
                                    class="absolute right-0 bottom-0 flex size-8 cursor-pointer items-center justify-center rounded-full border border-gray-200 bg-white text-gray-600 shadow-sm hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                                    <input type="file" name="avatar" id="avatar-upload" accept="image/png,image/jpeg,image/webp" class="hidden"
                                        @change="const file = $event.target.files[0]; if (file) { avatarPreview = URL.createObjectURL(file); }" />
                                    <svg width="16" height="16" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M12.6731 3.41904C12.4371 3.10308 12.0659 2.91699 11.6715 2.91699H8.32809C7.93374 2.91699 7.56252 3.10308 7.32656 3.41904L6.83173 4.08164C6.59576 4.3976 6.22454 4.58369 5.83019 4.58369H3.5415C2.85115 4.58369 2.2915 5.14333 2.2915 5.83369V14.3754C2.2915 15.0657 2.85115 15.6254 3.5415 15.6254H16.4582C17.1485 15.6254 17.7082 15.0657 17.7082 14.3754V5.83369C17.7082 5.14333 17.1485 4.58369 16.4582 4.58369H14.1694C13.7751 4.58369 13.4039 4.3976 13.1679 4.08164L12.6731 3.41904Z"
                                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M13.3332 9.79362C13.3332 11.6346 11.8408 13.127 9.99984 13.127C8.15889 13.127 6.6665 11.6346 6.6665 9.79362C6.6665 7.95267 8.15889 6.46029 9.99984 6.46029C11.8408 6.46029 13.3332 7.95267 13.3332 9.79362Z"
                                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </label>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-800 dark:text-white/90">Foto Profil</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Format JPG, PNG, atau WEBP maksimal 2MB.</p>
                                @error('avatar')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-x-6 gap-y-5 lg:grid-cols-2">
                            <div class="col-span-2 lg:col-span-1">
                                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                    Nama Lengkap <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                                    class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                                @error('name')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="col-span-2 lg:col-span-1">
                                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                    NIP Pegawai
                                </label>
                                <input type="text" name="nip" value="{{ old('nip', $user->nip) }}"
                                    inputmode="numeric" maxlength="25" placeholder="Contoh: 199508172022031001"
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                    class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                                @error('nip')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="col-span-2 lg:col-span-1">
                                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                    Alamat Email <span class="text-red-500">*</span>
                                </label>
                                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                                    class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                                @error('email')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="col-span-2 lg:col-span-1">
                                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                    Nomor HP / WhatsApp
                                </label>
                                <input type="text" name="phone_number" value="{{ old('phone_number', $user->phone_number) }}"
                                    inputmode="tel" maxlength="20" placeholder="0812xxxxxxxx"
                                    oninput="this.value = this.value.replace(/[^0-9+]/g, '')"
                                    class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                                @error('phone_number')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="col-span-2 lg:col-span-1">
                                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                    Jabatan
                                </label>
                                <input type="text" name="position" value="{{ old('position', $user->position) }}"
                                    placeholder="Contoh: Operator Pusdalops"
                                    class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                                @error('position')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="col-span-2 lg:col-span-1">
                                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                    Role & Divisi (Terkunci)
                                </label>
                                <input type="text" value="{{ $user->roleLabel() }} — {{ $user->divisionLabel() }}" disabled
                                    class="h-11 w-full cursor-not-allowed rounded-lg border border-gray-200 bg-gray-100 px-4 py-2.5 text-sm text-gray-500 dark:border-gray-800 dark:bg-white/[0.03] dark:text-gray-400" />
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 flex items-center justify-end gap-3">
                        <button type="button" @click="isProfileInfoModal = false"
                            class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400">
                            Batal
                        </button>
                        <button type="submit"
                            class="bg-brand-500 hover:bg-brand-600 rounded-lg px-4 py-2.5 text-sm font-medium text-white">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <!-- END MODAL: Edit Profil -->

        <!-- BEGIN MODAL: Ubah Kata Sandi -->
        <div x-show="isPasswordModal" x-cloak
            class="fixed inset-0 z-99999 flex items-center justify-center overflow-y-auto p-5">
            <div class="fixed inset-0 h-full w-full bg-gray-400/50 backdrop-blur-[32px]"></div>
            <div @click.outside="isPasswordModal = false"
                class="no-scrollbar relative w-full max-w-[520px] overflow-y-auto rounded-3xl bg-white p-6 lg:p-10 dark:bg-gray-900">
                <button type="button" @click="isPasswordModal = false"
                    class="transition-color absolute top-5 right-5 z-999 flex h-10 w-10 items-center justify-center rounded-full bg-gray-100 text-gray-400 hover:bg-gray-200 hover:text-gray-600 dark:bg-white/[0.05] dark:text-gray-400">
                    ✕
                </button>

                <h4 class="mb-1.5 text-2xl font-semibold text-gray-800 dark:text-white/90">
                    Ubah Kata Sandi
                </h4>
                <p class="mb-6 text-sm text-gray-500 dark:text-gray-400">
                    Masukkan kata sandi saat ini untuk memverifikasi identitas Anda.
                </p>

                <form action="{{ route('profile.password.update') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Kata Sandi Saat Ini
                        </label>
                        <input type="password" name="current_password" required
                            class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                        @error('current_password', 'updatePassword')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Kata Sandi Baru
                        </label>
                        <input type="password" name="password" required minlength="8"
                            class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                        @error('password', 'updatePassword')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Konfirmasi Kata Sandi Baru
                        </label>
                        <input type="password" name="password_confirmation" required minlength="8"
                            class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                    </div>

                    <div class="mt-6 flex items-center justify-end gap-3 pt-2">
                        <button type="button" @click="isPasswordModal = false"
                            class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400">
                            Batal
                        </button>
                        <button type="submit"
                            class="bg-brand-500 hover:bg-brand-600 rounded-lg px-4 py-2.5 text-sm font-medium text-white">
                            Perbarui Kata Sandi
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <!-- END MODAL: Ubah Kata Sandi -->
    </div>
@endsection