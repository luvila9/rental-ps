<?php namespace App\Controllers;

use CodeIgniter\Controller;

class RentalController extends Controller
{
    public function bookingForm()
    {
        // Sesuaikan dengan nama template dan layout Anda.
        // Asumsi: View booking-form.php Anda berada di 'backend/booking-form/booking-form'
        return view('backend/booking-form/booking-form'); 
    }
}