<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    // Fungsi baru untuk menampilkan halaman global review
    public function index()
    {
        // Mengambil semua review beserta data user dan destinasinya, diurutkan dari yang terbaru
        $reviews = Review::with(['user', 'destination'])->latest()->get();
        
        return view('review', compact('reviews'));
    }

    public function store(Request $request, $destinationId)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000'
        ]);

        Review::create([
            'user_id' => Auth::id(), // Ambil ID user yang sedang login
            'destination_id' => $destinationId,
            'rating' => $request->rating,
            'comment' => $request->comment
        ]);

        return redirect()->back()->with('success', 'Terima kasih! Review kamu berhasil dikirim.');
    }
}