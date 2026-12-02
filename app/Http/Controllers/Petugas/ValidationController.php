<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Http\Requests\Ticket\ValidateTicketRequest;
use App\Models\Booking;
use App\Models\Ticket;
use App\Models\TicketValidation;
use App\Services\TicketService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ValidationController extends Controller
{
    public function __construct(private readonly TicketService $ticketService)
    {
    }

    public function scanner(): View
    {
        $recentValidations = TicketValidation::query()
            ->with(['ticket.booking.destination', 'petugas'])
            ->latest('validated_at')
            ->take(8)
            ->get();

        return view('petugas.scanner', compact('recentValidations'));
    }

    public function tickets(Request $request): View
    {
        $filter = (string) $request->string('filter', 'today');
        $search = trim((string) $request->string('q'));

        $query = Ticket::query()
            ->with(['booking.destination', 'booking.user', 'validator'])
            ->whereHas('booking', fn ($q) => $q->whereIn('status', [Booking::STATUS_PAID, Booking::STATUS_COMPLETED]))
            ->orderBy('visit_date')
            ->latest('issued_at');

        if ($filter === 'today') {
            $query->whereDate('visit_date', now()->toDateString());
        } elseif ($filter === 'active') {
            $query->where('status', Ticket::STATUS_ACTIVE);
        } elseif ($filter === 'used') {
            $query->where('status', Ticket::STATUS_USED);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('ticket_code', 'like', "%{$search}%")
                    ->orWhereHas('booking', fn ($bq) => $bq->where('booking_code', 'like', "%{$search}%")
                        ->orWhere('visitor_name', 'like', "%{$search}%"));
            });
        }

        $tickets = $query->paginate(12)->withQueryString();

        return view('petugas.tickets', compact('tickets', 'filter', 'search'));
    }

    public function verify(ValidateTicketRequest $request): JsonResponse|RedirectResponse
    {
        $markAsUsed = $request->input('mode', 'validate') === 'validate';
        $outcome = $this->ticketService->validateCode(
            $request->string('code')->toString(),
            $request->user(),
            $markAsUsed
        );

        if ($request->expectsJson()) {
            return response()->json([
                'valid' => $outcome['valid'],
                'result' => $outcome['result'],
                'message' => $outcome['message'],
                'ticket' => $outcome['ticket'] ? [
                    'ticket_code' => $outcome['ticket']->ticket_code,
                    'booking_code' => $outcome['ticket']->booking->booking_code,
                    'visitor_name' => $outcome['ticket']->booking->visitor_name,
                    'destination' => $outcome['ticket']->booking->destination->name,
                    'visit_date' => $outcome['ticket']->visit_date->translatedFormat('d F Y'),
                    'quantity' => $outcome['ticket']->quantity,
                    'status' => $outcome['ticket']->statusLabel(),
                ] : null,
            ], $outcome['valid'] ? 200 : 422);
        }

        return back()->with('validation_outcome', [
            'valid' => $outcome['valid'],
            'result' => $outcome['result'],
            'message' => $outcome['message'],
            'ticket_id' => $outcome['ticket']?->id,
        ]);
    }

    public function history(Request $request): View
    {
        $result = trim((string) $request->string('result'));
        $search = trim((string) $request->string('q'));

        $query = TicketValidation::query()
            ->with(['ticket.booking.destination', 'petugas'])
            ->latest('validated_at');

        if ($result !== '') {
            $query->where('result', $result);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('scanned_code', 'like', "%{$search}%")
                    ->orWhereHas('ticket', fn ($tq) => $tq->where('ticket_code', 'like', "%{$search}%"));
            });
        }

        $validations = $query->paginate(15)->withQueryString();

        return view('petugas.history', compact('validations', 'result', 'search'));
    }
}
