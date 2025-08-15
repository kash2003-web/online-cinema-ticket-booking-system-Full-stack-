<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PdfController extends Controller
{
    public function generateTicket(Request $request)
    {
        $booking = $request->validate([
            'reference' => 'required',
            'movie' => 'required',
            'showtime' => 'required',
            'hall' => 'required',
            'standard_seats' => 'required|integer',
            'vip_seats' => 'required|integer',
            'total_amount' => 'required|numeric'
        ]);

        $pdf = Pdf::loadView('tickets.pdf', [
            'booking' => $booking
        ]);

        return $pdf->download('ticket-'.$booking['reference'].'.pdf');
    }
}