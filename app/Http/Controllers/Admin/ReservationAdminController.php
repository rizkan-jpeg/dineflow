<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DiningTable;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReservationAdminController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->date('date') ?? today();
        $tables = DiningTable::orderBy('area')->orderBy('id')->get();
        $reservations = Reservation::with('user')->whereDate('date', $date)->orderBy('time')->get();
        $grid = $reservations->whereIn('status', array_merge(Reservation::ACTIVE, ['completed', 'no_show']))->groupBy(fn ($r) => $r->dining_table_id.'@'.$r->time);

        return view('admin.reservations.index', compact('date', 'tables', 'reservations', 'grid'));
    }

    public function update(Request $request, Reservation $reservation)
    {
        $data = $request->validate(['status' => ['required', Rule::in(array_keys(Reservation::STATUSES))]]);
        $reservation->update($data);

        return back()->with('ok', "{$reservation->code}: ".Reservation::STATUSES[$data['status']].'.');
    }
}
