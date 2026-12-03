<?php

namespace App\Helpers;

class MenuHelper
{
    /**
     * Mendapatkan menu utama SI-BPBD berdasarkan hak akses role.
     */
    public static function getMainNavItems(): array
    {
        $role = auth()->user()?->role;

        $logisticSubItems = [
            ['name' => 'Data Barang', 'path' => route('stocks.index')],
            ['name' => 'Penerimaan Barang', 'path' => route('receipts.index')],
            ['name' => 'Pengeluaran Barang', 'path' => route('expenses.index')],
            ['name' => 'Permintaan TRC', 'path' => route('logistic.trc-requests.index')],
            [
                'name' => 'Master Data',
                'subItems' => [
                    ['name' => 'Kategori Barang', 'path' => route('category_items.index')],
                    ['name' => 'Barang', 'path' => route('items.index')],
                    ['name' => 'Sumber Barang', 'path' => route('sources.index')],
                    ['name' => 'Satuan', 'path' => route('units.index')],
                    ['name' => 'Gudang', 'path' => route('storages.index')],
                ],
            ],
        ];

        // Master Data tidak ditampilkan untuk Kepala Divisi Logistik & Super Admin
        if ($role === 'kepala_logistik' || $role === 'super_admin') {
            $logisticSubItems = array_values(array_filter(
                $logisticSubItems,
                fn (array $item): bool => $item['name'] !== 'Master Data'
            ));
        }

        $items = [
            [
                'icon' => 'dashboard',
                'name' => 'Dashboard',
                'path' => route('admin.dashboard'),
            ],
            [
                'icon' => 'shield',
                'name' => 'Prabencana',
                'path' => route('prabencana.index'),
                'subItems' => [
                    ['name' => 'Kencana', 'path' => route('kencana.index')],
                    ['name' => 'Destana', 'path' => route('destana.index')],
                    ['name' => 'SPAB', 'path' => route('spab.index')],
                    ['name' => 'Pestana', 'path' => route('pestana.index')],
                    [
                        'name' => 'Others',
                        'subItems' => [
                            ['name' => 'FAQ', 'path' => route('faqs.index')],
                            ['name' => 'Mitigasi', 'path' => route('mitigations.index')],
                            ['name' => 'Struktur Organisasi', 'path' => route('organization-structures.index')],
                        ],
                    ],
                ],
            ],
            [
                'icon'  => 'box',
                'name'  => 'Validasi Laporan',
                'path'  => route('validations.index', [], false),
                'roles' => ['kepala_pusdalop'],
                'badge' => 'pending_validation',
            ],
            [
                'icon' => 'alert',
                'name' => 'Pusdalops',
                'path' => route('incident_reports.index'),
                'subItems' => [
                    [
                        'name' => 'Ekspor Laporan PDF',
                        'path' => route('pusdalops.incident_reports.export.index'),
                    ],
                    [
                        'name' => 'Master Data',
                        'subItems' => [
                            ['name' => 'Kategori Kejadian', 'path' => route('events.index')],
                            ['name' => 'Jenis Kejadian', 'path' => route('incidents.index')],
                            ['name' => 'Titik Bencana', 'path' => route('spots.index')],
                            ['name' => 'Infrastruktur', 'path' => route('infrastructures.index')],
                        ],
                    ],
                ],
            ],
            [
                'icon' => 'box',
                'name' => 'Logistik',
                'path' => route('logistic.dashboard'),
                'subItems' => $logisticSubItems,
            ],
            [
                'icon' => 'others',
                'name' => 'Others',
                'subItems' => [
                    ['name' => 'Berita', 'path' => route('News.index')],
                    ['name' => 'Call Center', 'path' => route('call_centers.index')],
                    [
                        'name' => 'Master Data',
                        'subItems' => [
                            ['name' => 'Kategori Berita', 'path' => route('categories.index')],
                        ],
                    ],
                ],
            ],
        ];

        // Menu khusus Kepala Divisi
        if (in_array($role, [
            'kepala_prabencana',
            'kepala_pusdalop',
            'kepala_logistik',
        ], true)) {
            $items[] = [
                'icon' => 'user-profile',
                'name' => 'Kelola Admin',
                'path' => route('head.users.index'),
            ];
        }

        // Pengaturan menu berdasarkan role
        $allowedItems = match ($role) {
            'admin_praben' => ['Dashboard', 'Prabencana'],
            'admin_pusdalop' => ['Dashboard', 'Pusdalops', 'Others'],
            'admin_gudang', 'admin_logistik' => ['Dashboard', 'Logistik'],

            'kepala_prabencana' => [
                'Dashboard',
                'Prabencana',
                'Kelola Admin',
            ],

            'kepala_pusdalop' => [
                'Dashboard',
                'Validasi Laporan',
                'Pusdalops',
                'Kelola Admin',
            ],

            'kepala_logistik' => [
                'Dashboard',
                'Logistik',
                'Kelola Admin',
            ],

            default => null,
        };

        if ($allowedItems === null) {
            return $items;
        }

        return array_values(array_filter(
            $items,
            fn (array $item): bool => in_array(
                $item['name'],
                $allowedItems,
                true
            )
        ));
    }

    /**
     * Mendapatkan menu pengaturan khusus Super Admin.
     */
    public static function getOthersItems(): array
    {
        if (auth()->user()?->role !== 'super_admin') {
            return [];
        }

        return [
            [
                'icon' => 'user-profile',
                'name' => 'Pengguna',
                'subItems' => [
                    ['name' => 'Data Pengguna', 'path' => route('user.index')],
                    ['name' => 'Profil Saya',   'path' => '/profile'],
                ],
            ],
        ];
    }

    /**
     * Menggabungkan seluruh grup menu yang diizinkan untuk di-render.
     */
    public static function getMenuGroups(): array
    {
        $groups = [
            ['title' => 'Menu Utama', 'items' => self::getMainNavItems()],
            ['title' => 'Pengaturan', 'items' => self::getOthersItems()],
        ];

        return array_values(array_filter(
            $groups,
            fn (array $group): bool => $group['items'] !== []
        ));
    }

    /**
     * Mengecek apakah menu sedang aktif berdasarkan URL request saat ini.
     */
    public static function isActive(string $path): bool
    {
        return request()->is(ltrim($path, '/'));
    }

    /**
     * Mengembalikan raw SVG string berdasarkan nama icon.
     */
    public static function getIconSvg(string $iconName): string
    {
        $icons = [
            'dashboard' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M5.5 3.25C4.25736 3.25 3.25 4.25736 3.25 5.5V8.99998C3.25 10.2426 4.25736 11.25 5.5 11.25H9C10.2426 11.25 11.25 10.2426 11.25 8.99998V5.5C11.25 4.25736 10.2426 3.25 9 3.25H5.5ZM4.75 5.5C4.75 5.08579 5.08579 4.75 5.5 4.75H9C9.41421 4.75 9.75 5.08579 9.75 5.5V8.99998C9.75 9.41419 9.41421 9.74998 9 9.74998H5.5C5.08579 9.74998 4.75 9.41419 4.75 8.99998V5.5Z" fill="currentColor"/><path d="M5.5 12.75C4.25736 12.75 3.25 13.7574 3.25 15V18.5C3.25 19.7426 4.25736 20.75 5.5 20.75H9C10.2426 20.75 11.25 19.7427 11.25 18.5V15C11.25 13.7574 10.2426 12.75 9 12.75H5.5Z" fill="currentColor"/><path d="M15 3.25C13.7574 3.25 12.75 4.25736 12.75 5.5V9C12.75 10.2426 13.7574 11.25 15 11.25H18.5C19.7426 11.25 20.75 10.2426 20.75 9V5.5C20.75 4.25736 19.7426 3.25 18.5 3.25H15Z" fill="currentColor"/><path d="M15 12.75C13.7574 12.75 12.75 13.7574 12.75 15V18.5C12.75 19.7426 13.7574 20.75 15 20.75H18.5C19.7426 20.75 20.75 19.7427 20.75 18.5V15C20.75 13.7574 19.7426 12.75 18.5 12.75H15Z" fill="currentColor"/></svg>',
            'user-profile' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M12 3.5C7.30558 3.5 3.5 7.30558 3.5 12C3.5 14.1526 4.3002 16.1184 5.61936 17.616C6.17279 15.3096 8.24852 13.5955 10.7246 13.5955H13.2746C15.7509 13.5955 17.8268 15.31 18.38 17.6167C19.6996 16.119 20.5 14.153 20.5 12C20.5 7.30558 16.6944 3.5 12 3.5Z" fill="currentColor"/><path d="M2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12Z" stroke="currentColor" stroke-width="1.5"/></svg>',
            'shield' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 3L19 6V11.5C19 16.5 15.8 19.7 12 21C8.2 19.7 5 16.5 5 11.5V6L12 3Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M9 12L11 14L15 10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>',
            'alert' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 3L21 19H3L12 3Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M12 9V13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M12 16H12.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>',
            'box' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4 7L12 3L20 7V17L12 21L4 17V7Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M4 7L12 11L20 7M12 11V21" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg>',
            'report' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 3H15L19 7V21H6C5.44772 21 5 20.5523 5 20V4C5 3.44772 5.44772 3 6 3Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M14 3V8H19" stroke="currentColor" stroke-width="1.5"/><path d="M8 12H16M8 16H16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>',
            'others' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 3L14.78 8.63L21 9.54L16.5 13.92L17.56 20.1L12 17.17L6.44 20.1L7.5 13.92L3 9.54L9.22 8.63L12 3Z" fill="currentColor"/></svg>',
        ];

        return $icons[$iconName] ?? '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z" fill="currentColor"/></svg>';
    }
}
