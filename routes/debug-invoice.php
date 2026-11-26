<?php

use Illuminate\Support\Facades\Route;

// DEBUG: Cek data invoice dan payment
Route::get('/debug-invoice-data', function() {
    // Ambil 5 invoice terbaru
    $invoices = \DB::table('invoices')
        ->select('id', 'invoice_no', 'no_rental', 'kontrak_id', 'penawaran_id', 'created_at')
        ->orderBy('id', 'desc')
        ->limit(5)
        ->get();
    
    // Ambil 5 payment terbaru
    $payments = \DB::table('invoice_payments')
        ->select('id', 'invoice_id', 'amount', 'payment_date', 'status', 'created_at')
        ->orderBy('id', 'desc')
        ->limit(5)
        ->get();
    
    // Ambil 5 rental terbaru
    $rentals = \DB::table('rentals')
        ->select('id', 'no_rental', 'member_id', 'status', 'created_at')
        ->orderBy('id', 'desc')
        ->limit(5)
        ->get();
    
    // Ambil 5 booking terbaru
    $bookings = \DB::table('bookings')
        ->select('id', 'no_rental', 'rental_id', 'total_biaya', 'created_at')
        ->orderBy('id', 'desc')
        ->limit(5)
        ->get();
    
    return response()->json([
        'message' => 'Debug Invoice & Payment Data',
        'invoices' => $invoices,
        'payments' => $payments,
        'rentals' => $rentals,
        'bookings' => $bookings,
        'summary' => [
            'total_invoices' => \DB::table('invoices')->count(),
            'total_payments' => \DB::table('invoice_payments')->count(),
            'invoices_with_no_rental' => \DB::table('invoices')->whereNotNull('no_rental')->where('no_rental', '!=', '')->count(),
            'invoices_without_no_rental' => \DB::table('invoices')->where(function($q) {
                $q->whereNull('no_rental')->orWhere('no_rental', '');
            })->count(),
        ]
    ], 200, [], JSON_PRETTY_PRINT);
});
