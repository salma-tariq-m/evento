<?php

namespace App\Http\Controllers;

use App\Models\Evenement;
use Illuminate\Http\Request;
use Carbon\Carbon;

class CalendarController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->get('month', Carbon::now()->month);
        $year = $request->get('year', Carbon::now()->year);
        
        $startOfMonth = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $endOfMonth = $startOfMonth->copy()->endOfMonth();
        
        $events = Evenement::whereBetween('date_evenement', [$startOfMonth, $endOfMonth])->get();
        
        $eventsByDate = [];
        foreach ($events as $event) {
            $date = $event->date_evenement->format('Y-m-d');
            $eventsByDate[$date][] = $event;
        }

        return view('calendar', compact('eventsByDate', 'startOfMonth', 'month', 'year'));
    }
}
