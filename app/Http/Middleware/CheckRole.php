<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        // Jika belum login, arahkan ke halaman login
        if ($user === null) {
            return redirect()->guest(route('login'));
        }

        // Periksa apakah role pengguna diizinkan mengakses route
        if (!in_array($user->role, $roles, true)) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        $routeName = $request->route()?->getName() ?? '';
        $isWrite = !$request->isMethodSafe();

        $isForm = str_ends_with($routeName, '.create')
            || str_ends_with($routeName, '.edit');

        /*
        |--------------------------------------------------------------------------
        | Aturan Super Admin
        |--------------------------------------------------------------------------
        | Super Admin hanya dapat melihat data.
        | Pengecualian untuk tindakan tertentu.
        */

        if ($user->role === 'super_admin') {
            $isExempt = str_starts_with($routeName, 'user.')
                || str_starts_with($routeName, 'tools.')
                || in_array($routeName, [
                    'receipts.approve',
                    'receipts.reject',
                    'expenses.approve',
                    'expenses.reject',
                ], true);

            if (!$isExempt && ($isWrite || $isForm)) {
                abort(403, 'Super admin hanya dapat melihat data.');
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Aturan Kepala Divisi
        |--------------------------------------------------------------------------
        | Kepala Divisi hanya dapat melihat data dan melakukan tindakan
        | sesuai kewenangannya.
        */

        $isHead = in_array($user->role, [
            'kepala_prabencana',
            'kepala_pusdalop',
            'kepala_logistik',
        ], true);

        if ($isHead) {

            // Kepala Divisi boleh mengaktifkan/menonaktifkan admin
            $isUserActivation = in_array($routeName, [
                'head.users.activate',
                'head.users.deactivate',
            ], true);

            // Kepala Logistik boleh menyetujui/menolak penerimaan
            $isReceiptReview = $user->role === 'kepala_logistik'
                && in_array($routeName, [
                    'receipts.approve',
                    'receipts.reject',
                ], true);

            // Kepala Pusdalop boleh menyetujui/menolak laporan kejadian
            $isValidationReview = $user->role === 'kepala_pusdalop'
                && in_array($routeName, [
                    'validations.approve',
                    'validations.reject',
                ], true);
            
            // Kepala Pusdalops boleh menyetujui atau meminta revisi laporan akhir TRC
            $isTrcFinalReportReview = $user->role === 'kepala_pusdalop'
                && in_array($routeName, [
                    'incident_reports.trc-final-report.approve',
                    'incident_reports.trc-final-report.revision',
                ], true);

            // Kepala Logistik boleh menyetujui/menolak pengeluaran
            $isExpenseReview = $user->role === 'kepala_logistik'
                && in_array($routeName, [
                    'expenses.approve',
                    'expenses.reject',
                ], true);
            // Kepala Logistik boleh menyetujui atau menolak permintaan barang TRC
            $isTrcRequestReview = $user->role === 'kepala_logistik'
                && $routeName === 'logistic.trc-requests.review';
            if (
                $isForm ||
                (
                    $isWrite
                    && !$isUserActivation
                    && !$isReceiptReview
                    && !$isValidationReview
                    && !$isExpenseReview
                    && !$isTrcFinalReportReview
                    && !$isTrcRequestReview
                )
            ) {
                abort(
                    403,
                    'Kepala Divisi hanya dapat melihat data dan melakukan tindakan sesuai kewenangannya.'
                );
            }
 }

        return $next($request);
    }
}