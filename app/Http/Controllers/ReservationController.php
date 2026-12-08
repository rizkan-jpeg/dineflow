<?php

namespace App\Http\Controllers;

use App\Models\DiningTable;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $reservations = $request->user()->reservations()->with('table')->orderByDesc('date')->orderByDesc('time')->get();

        return view('reservations.index', compact('reservations'));
    }

    public function create(Request $request)
    {
        $date = $request->date('date') ?? today()->addDay();
        $date = $date->lt(today()) ? today() : $date;
        $party = max(1, min(10, (int) $request->query('party', 2)));
        // Availability per slot for the chosen date and party size.
        $slots = collect(Reservation::SLOTS)->mapWithKeys(fn ($t) => [$t => Carbon::parse($date->toDateString().' '.$t)->isFuture() && Reservation::findTable($date->toDateString(), $t, $party) !== null]);

        return view('reservations.create', compact('date', 'party', 'slots'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'date' => ['required', 'date', 'after_or_equal:today', 'before_or_equal:'.today()->addDays(30)->toDateString()],
            'time' => ['required', Rule::in(Reservation::SLOTS)],
            'party_size' => ['required', 'integer', 'between:1,'.DiningTable::max('capacity')],
            'note' => ['nullable', 'string', 'max:200'],
        ], ['date.before_or_equal' => 'Reservasi paling jauh 30 hari ke depan.']);

        if (Carbon::parse($data['date'].' '.$data['time'])->isPast()) {
            return back()->withInput()->withErrors(['time' => 'Jam ini sudah lewat.']);
        }
        $table = Reservation::findTable($data['date'], $data['time'], $data['party_size']);
        if (! $table) {
            return back()->withInput()->withErrors(['time' => 'Meja untuk '.$data['party_size'].' orang di jam ini sudah penuh. Pilih jam lain.']);
        }
        $reservation = $request->user()->reservations()->create($data + ['dining_table_id' => $table->id]);

        return redirect()->route('reservations.index')->with('ok', "Reservasi {$reservation->code} terkonfirmasi: {$table->name}, {$reservation->startsAt()->translatedFormat('l j M, H.i')}.");
    }

    public function cancel(Request $request, Reservation $reservation)
    {
        abort_unless($reservation->user_id === $request->user()->id, 404);
        abort_unless($reservation->status === 'confirmed' && $reservation->startsAt()->gt(now()->addHours(2)), 422, 'Reservasi hanya bisa dibatalkan paling lambat 2 jam sebelumnya.');
        $reservation->update(['status' => 'cancelled']);

        return back()->with('ok', 'Reservasi dibatalkan.');
    }
}
