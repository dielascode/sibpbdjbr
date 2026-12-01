{{-- Notification Dropdown Component --}}
@php
    use App\Models\IncidentReport;
    use App\Models\ReceiptHistory;
    use Carbon\Carbon;

    $authUser = Auth::user();
    $role = $authUser?->role;
    $mappedNotifications = collect();

    $mapReceiptNotification = function (ReceiptHistory $item) {
        $isPending = $item->status === 'pending';
        $isApproved = $item->status === 'approved';
        $rawTimestamp = $isPending
            ? $item->submitted_at ?? $item->created_at
            : $item->reviewed_at ?? $item->updated_at;

        $timeLabel = $rawTimestamp ? Carbon::parse($rawTimestamp)->locale('id')->diffForHumans() : '-';

        if ($isPending) {
            $title = 'Menunggu Persetujuan';
            $actorName = $item->user?->name ?? 'Admin Logistik';
            $message = "{$actorName} mengajukan barang masuk {$item->rec_number} untuk divalidasi.";
        } elseif ($isApproved) {
            $title = 'Penerimaan Disetujui';
            $reviewerName = $item->reviewer?->name ?? 'Kepala Logistik';
            $message = "Penerimaan {$item->rec_number} disetujui oleh {$reviewerName} dan stok telah masuk.";
        } else {
            $title = 'Penerimaan Ditolak';
            $reviewerName = $item->reviewer?->name ?? 'Kepala Logistik';
            $reason = $item->rejection_reason ? " Alasan: {$item->rejection_reason}" : '';
            $message = "Penerimaan {$item->rec_number} ditolak oleh {$reviewerName}.{$reason}";
        }

        return [
            'key' => "receipt:{$item->id}:{$item->status}:{$rawTimestamp}",
            'sort_at' => $rawTimestamp ? Carbon::parse($rawTimestamp)->timestamp : 0,
            'status' => $item->status,
            'title' => $title,
            'message' => $message,
            'meta_primary' => $item->rec_number,
            'meta_secondary' => $item->storage?->name,
            'time' => $timeLabel,
            'url' => route('receipts.show', $item->id),
        ];
    };

    $mapIncidentNotification = function (IncidentReport $item) use ($role) {
        $isPending = $item->validation_status === 'pending';
        $isApproved = $item->validation_status === 'approved';
        $rawTimestamp = $isPending
            ? $item->created_at ?? $item->date
            : $item->validated_at ?? $item->updated_at;

        $timeLabel = $rawTimestamp ? Carbon::parse($rawTimestamp)->locale('id')->diffForHumans() : '-';
        $incidentName = $item->incident?->name ?? ($item->event?->name ?? 'Kejadian Bencana');
        $locationParts = array_filter([$item->village?->name, $item->subdistrict?->name]);
        $location = !empty($locationParts) ? implode(', ', $locationParts) : ($item->hamlet ?? '-');

        if ($isPending) {
            $title = 'Menunggu Validasi';
            $actorName = $item->user?->name ?? 'Admin Pusdalops';
            $message = "{$actorName} menginputkan data kejadian {$incidentName} ({$location}) untuk divalidasi.";
            $url = route('validations.index');
        } elseif ($isApproved) {
            $title = 'Laporan Divalidasi';
            $validatorName = $item->validator?->name ?? 'Kepala Pusdalops';
            $message = "Laporan kejadian {$incidentName} ({$location}) telah divalidasi oleh {$validatorName}.";
            $url = route('incident_reports.show', $item->id);
        } else {
            $title = 'Laporan Ditolak';
            $validatorName = $item->validator?->name ?? 'Kepala Pusdalops';
            $note = $item->validation_note ? " Catatan: {$item->validation_note}" : '';
            $message = "Laporan kejadian {$incidentName} ({$location}) ditolak oleh {$validatorName}.{$note}";
            $url = route('incident_reports.show', $item->id);
        }

        return [
            'key' => "incident:{$item->id}:{$item->validation_status}:{$rawTimestamp}",
            'sort_at' => $rawTimestamp ? Carbon::parse($rawTimestamp)->timestamp : 0,
            'status' => $item->validation_status,
            'title' => $title,
            'message' => $message,
            'meta_primary' => $incidentName,
            'meta_secondary' => $location,
            'time' => $timeLabel,
            'url' => $url,
        ];
    };

    if ($authUser) {
        if ($role === 'kepala_logistik') {
            $mappedNotifications = ReceiptHistory::with(['user', 'storage'])
                ->where('status', 'pending')
                ->has('details')
                ->orderByDesc('submitted_at')
                ->latest()
                ->take(15)
                ->get()
                ->map($mapReceiptNotification);
        } elseif ($role === 'admin_logistik') {
            $mappedNotifications = ReceiptHistory::with(['reviewer', 'storage'])
                ->where('user_id', $authUser->id)
                ->whereIn('status', ['approved', 'rejected'])
                ->orderByDesc('reviewed_at')
                ->latest()
                ->take(15)
                ->get()
                ->map($mapReceiptNotification);
        } elseif ($role === 'kepala_pusdalop') {
            $mappedNotifications = IncidentReport::with(['user', 'incident', 'event', 'village', 'subdistrict'])
                ->where('validation_status', 'pending')
                ->latest('created_at')
                ->take(15)
                ->get()
                ->map($mapIncidentNotification);
        } elseif ($role === 'admin_pusdalop') {
            $mappedNotifications = IncidentReport::with(['validator', 'incident', 'event', 'village', 'subdistrict'])
                ->whereIn('validation_status', ['approved', 'rejected'])
                ->orderByDesc('validated_at')
                ->latest()
                ->take(15)
                ->get()
                ->map($mapIncidentNotification);
        } elseif ($role === 'super_admin') {
            $receiptNotifs = ReceiptHistory::with(['user', 'reviewer', 'storage'])
                ->where(function ($query) {
                    $query
                        ->where(function ($q) {
                            $q->where('status', 'pending')->has('details');
                        })
                        ->orWhereIn('status', ['approved', 'rejected']);
                })
                ->orderByDesc('updated_at')
                ->take(15)
                ->get()
                ->map($mapReceiptNotification);

            $incidentNotifs = IncidentReport::with(['user', 'validator', 'incident', 'event', 'village', 'subdistrict'])
                ->whereIn('validation_status', ['pending', 'approved', 'rejected'])
                ->orderByDesc('updated_at')
                ->take(15)
                ->get()
                ->map($mapIncidentNotification);

            $mappedNotifications = $receiptNotifs
                ->concat($incidentNotifs)
                ->sortByDesc('sort_at')
                ->take(15)
                ->values();
        }
    }

    $mappedNotifications = $mappedNotifications->values();
    $allKeys = $mappedNotifications->pluck('key')->values();
    $storageKey = 'sibpbd_read_notifications_' . ($authUser?->id ?? 'guest');

    $viewAllUrl = match ($role) {
        'kepala_pusdalop' => route('validations.index'),
        'admin_pusdalop' => route('incident_reports.index'),
        default => route('receipts.index'),
    };

    $viewAllLabel = match ($role) {
        'kepala_pusdalop' => 'Lihat Semua Validasi Kejadian',
        'admin_pusdalop' => 'Lihat Semua Data Kejadian',
        default => 'Lihat Semua Penerimaan Barang',
    };
@endphp

<div class="relative" x-data="{
    dropdownOpen: false,
    storageKey: @js($storageKey),
    allKeys: @js($allKeys),
    readKeys: [],
    init() {
        try {
            const saved = JSON.parse(localStorage.getItem(this.storageKey) || '[]');
            this.readKeys = Array.isArray(saved) ? saved : [];
        } catch (e) {
            this.readKeys = [];
        }
    },
    isUnread(key) {
        return !this.readKeys.includes(key);
    },
    get unreadCount() {
        return this.allKeys.filter(key => !this.readKeys.includes(key)).length;
    },
    markAsRead(key) {
        if (!this.readKeys.includes(key)) {
            this.readKeys.push(key);
            localStorage.setItem(this.storageKey, JSON.stringify(this.readKeys));
        }
    },
    markAllAsRead() {
        this.readKeys = Array.from(new Set([...this.readKeys, ...this.allKeys]));
        localStorage.setItem(this.storageKey, JSON.stringify(this.readKeys));
    },
    toggleDropdown() {
        this.dropdownOpen = !this.dropdownOpen;
    },
    closeDropdown() {
        this.dropdownOpen = false;
    }
}" @click.away="closeDropdown()">
    <!-- Notification Button -->
    <button
        class="relative flex items-center justify-center text-gray-500 transition-colors bg-white border border-gray-200 rounded-full hover:text-dark-900 h-11 w-11 hover:bg-gray-100 hover:text-gray-700 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400 dark:hover:bg-gray-800 dark:hover:text-white"
        @click="toggleDropdown()" type="button" aria-label="Notifikasi">
        <!-- Unread Badge -->
        <span x-show="unreadCount > 0" x-cloak
            class="absolute -right-0.5 -top-0.5 z-1 flex h-5 min-w-5 items-center justify-center rounded-full bg-orange-500 px-1 text-xs font-semibold text-white">
            <span x-text="unreadCount > 99 ? '99+' : unreadCount"></span>
            <span
                class="absolute inline-flex w-full h-full bg-orange-400 rounded-full opacity-75 -z-1 animate-ping"></span>
        </span>

        <!-- Bell Icon -->
        <svg class="fill-current" width="20" height="20" viewBox="0 0 20 20" fill="none"
            xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" clip-rule="evenodd"
                d="M10.75 2.29248C10.75 1.87827 10.4143 1.54248 10 1.54248C9.58583 1.54248 9.25004 1.87827 9.25004 2.29248V2.83613C6.08266 3.20733 3.62504 5.9004 3.62504 9.16748V14.4591H3.33337C2.91916 14.4591 2.58337 14.7949 2.58337 15.2091C2.58337 15.6234 2.91916 15.9591 3.33337 15.9591H4.37504H15.625H16.6667C17.0809 15.9591 17.4167 15.6234 17.4167 15.2091C17.4167 14.7949 17.0809 14.4591 16.6667 14.4591H16.375V9.16748C16.375 5.9004 13.9174 3.20733 10.75 2.83613V2.29248ZM14.875 14.4591V9.16748C14.875 6.47509 12.6924 4.29248 10 4.29248C7.30765 4.29248 5.12504 6.47509 5.12504 9.16748V14.4591H14.875ZM8.00004 17.7085C8.00004 18.1228 8.33583 18.4585 8.75004 18.4585H11.25C11.6643 18.4585 12 18.1228 12 17.7085C12 17.2943 11.6643 16.9585 11.25 16.9585H8.75004C8.33583 16.9585 8.00004 17.2943 8.00004 17.7085Z"
                fill="" />
        </svg>
    </button>

    <!-- Dropdown Start -->
    <div x-show="dropdownOpen" x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100"
        x-transition:leave-end="transform opacity-0 scale-95"
        class="absolute -right-[240px] mt-[17px] flex max-h-[480px] w-[350px] flex-col rounded-2xl border border-gray-200 bg-white p-3 shadow-theme-lg dark:border-gray-800 dark:bg-gray-dark sm:-right-[160px] sm:w-[380px] lg:right-0"
        style="display: none;">
        <!-- Dropdown Header -->
        <div class="flex items-center justify-between pb-3 mb-3 border-b border-gray-100 dark:border-gray-800">
            <div class="flex items-center gap-2">
                <h5 class="text-lg font-semibold text-gray-800 dark:text-white/90">Notifikasi</h5>
                <span x-show="unreadCount > 0" x-cloak
                    class="rounded-full bg-orange-100 px-2 py-0.5 text-xs font-medium text-orange-700 dark:bg-orange-500/20 dark:text-orange-300">
                    <span x-text="unreadCount"></span> baru
                </span>
            </div>

            <div class="flex items-center gap-2">
                <button x-show="unreadCount > 0" x-cloak @click="markAllAsRead()" type="button"
                    class="text-xs font-medium text-brand-600 hover:underline dark:text-brand-400">
                    Tandai dibaca
                </button>

                <button @click="closeDropdown()" aria-label="Tutup notifikasi"
                    class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200"
                    type="button">
                    <svg class="fill-current" width="22" height="22" viewBox="0 0 24 24" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M6.21967 7.28131C5.92678 6.98841 5.92678 6.51354 6.21967 6.22065C6.51256 5.92775 6.98744 5.92775 7.28033 6.22065L11.999 10.9393L16.7176 6.22078C17.0105 5.92789 17.4854 5.92788 17.7782 6.22078C18.0711 6.51367 18.0711 6.98855 17.7782 7.28144L13.0597 12L17.7782 16.7186C18.0711 17.0115 18.0711 17.4863 17.7782 17.7792C17.4854 18.0721 17.0105 18.0721 16.7176 17.7792L11.999 13.0607L7.28033 17.7794C6.98744 18.0722 6.51256 18.0722 6.21967 17.7794C5.92678 17.4865 5.92678 17.0116 6.21967 16.7187L10.9384 12L6.21967 7.28131Z"
                            fill="" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Notification List -->
        <ul class="flex flex-col h-auto overflow-y-auto custom-scrollbar divide-y divide-gray-100 dark:divide-gray-800">
            @forelse ($mappedNotifications as $notification)
                @php
                    $iconClasses = match ($notification['status']) {
                        'approved' => 'bg-success-100 text-success-600 dark:bg-success-500/20 dark:text-success-400',
                        'rejected' => 'bg-error-100 text-error-600 dark:bg-error-500/20 dark:text-error-400',
                        default => 'bg-warning-100 text-warning-600 dark:bg-warning-500/20 dark:text-warning-400',
                    };
                @endphp

                <li>
                    <a href="{{ $notification['url'] }}" @click="markAsRead(@js($notification['key']))"
                        :class="isUnread(@js($notification['key'])) ? 'bg-brand-50/60 dark:bg-brand-500/10' : ''"
                        class="flex items-start gap-3 rounded-lg p-3 transition-colors hover:bg-gray-100 dark:hover:bg-white/5">
                        <!-- Status Icon -->
                        <span
                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full {{ $iconClasses }}">
                            @if ($notification['status'] === 'approved')
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            @elseif ($notification['status'] === 'rejected')
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            @else
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                            @endif
                        </span>

                        <!-- Notification Content -->
                        <span class="block flex-1 min-w-0">
                            <span class="flex items-center justify-between gap-2 mb-0.5">
                                <span class="text-xs font-semibold text-gray-900 dark:text-white truncate">
                                    {{ $notification['title'] }}
                                </span>
                                <span x-show="isUnread(@js($notification['key']))" x-cloak
                                    class="h-2 w-2 shrink-0 rounded-full bg-brand-500"></span>
                            </span>

                            <span class="mb-1.5 block text-theme-sm text-gray-600 dark:text-gray-300 leading-snug">
                                {{ $notification['message'] }}
                            </span>

                            <span
                                class="flex flex-wrap items-center gap-1.5 text-gray-500 text-theme-xs dark:text-gray-400">
                                <span class="font-medium text-gray-700 dark:text-gray-300">
                                    {{ $notification['meta_primary'] }}
                                </span>
                                @if (!empty($notification['meta_secondary']))
                                    <span class="w-1 h-1 bg-gray-400 rounded-full"></span>
                                    <span>{{ $notification['meta_secondary'] }}</span>
                                @endif
                                <span class="w-1 h-1 bg-gray-400 rounded-full"></span>
                                <span>{{ $notification['time'] }}</span>
                            </span>
                        </span>
                    </a>
                </li>
            @empty
                <li class="py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                    Belum ada notifikasi.
                </li>
            @endforelse
        </ul>

        <!-- View All Button -->
        <a href="{{ $viewAllUrl }}"
            class="mt-3 flex justify-center rounded-lg border border-gray-300 bg-white p-2.5 text-theme-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 hover:text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-white/[0.03] dark:hover:text-white">
            {{ $viewAllLabel }}
        </a>
    </div>
    <!-- Dropdown End -->
</div>
