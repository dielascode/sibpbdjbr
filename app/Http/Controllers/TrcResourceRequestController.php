<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Api\LogisticController as ApiLogisticController;
use App\Models\Item;
use App\Models\TrcResourceRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class TrcResourceRequestController extends Controller
{
    public function index()
    {
        $requests = TrcResourceRequest::with([
            'requestedBy',
            'reviewedBy',
            'assignment.incidentReport',
        ])
            ->latest()
            ->paginate(15);

        $items = Item::with('unit')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.logistic.trc.index', compact(
            'requests',
            'items'
        ));
    }

    public function review(Request $request, $id)
    {
        return $this->forwardApiAction(
            fn () => app(ApiLogisticController::class)
                ->reviewTrcResourceRequest($request, $id)
        );
    }

    public function prepare(Request $request, $id)
    {
        return $this->forwardApiAction(
            fn () => app(ApiLogisticController::class)
                ->prepareTrcResourceRequest($request, $id)
        );
    }

    public function distribute(Request $request, $id)
    {
        return $this->forwardApiAction(
            fn () => app(ApiLogisticController::class)
                ->distributeTrcResourceRequest($request, $id)
        );
    }

    private function forwardApiAction(callable $action)
    {
        $response = $action();

        if (!$response instanceof JsonResponse) {
            return back()->with(
                'error',
                'Respons proses permintaan TRC tidak dikenali.'
            );
        }

        $result = $response->getData(true);
        $message = $result['message']
            ?? 'Proses permintaan TRC selesai.';

        if ($response->getStatusCode() >= 400) {
            return back()->with('error', $message);
        }

        return back()->with('success', $message);
    }
}
