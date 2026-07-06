<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Destination;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DestinationController extends Controller
{
    // Menampilkan halaman Home (Data Destinasi)
    public function index(Request $request) {
        // Menangkap kata kunci dari form pencarian
        $query = $request->input('search');

        if ($query) {
            // Cari berdasarkan judul atau lokasi
            $destinations = Destination::where('title', 'LIKE', "%{$query}%")
                                     ->orWhere('location', 'LIKE', "%{$query}%")
                                     ->get();
        } else {
            // Tampilkan semua jika tidak ada pencarian
            $destinations = Destination::all();
        }

        return view('home', compact('destinations'));
    }
    // Menampilkan Detail Destinasi, Review, dan Tour Guide
    public function show($id) {
        $destination = Destination::with(['tourGuides', 'reviews.user'])->findOrFail($id);
        $isLoggedIn = Auth::check(); // Cek apakah user sudah login
        
        return view('destination_detail', compact('destination', 'isLoggedIn'));
    }

    // --- FITUR ADMIN CRUD ---
   public function store(Request $request) {
        // Validasi input dari admin
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'location' => 'required',
            'price_range' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $imagePath = null;
        // Proses upload gambar jika ada
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('destinations', 'public');
        }

        // Simpan ke database
        Destination::create([
            'title' => $request->title,
            'description' => $request->description,
            'location' => $request->location,
            'price_range' => $request->price_range,
            'image_path' => $imagePath
        ]);

        return redirect()->route('home')->with('success', 'Destinasi berhasil ditambahkan!');
    }
    public function storeGuide(Request $request, $id) {
    // 1. Validasi Input Data Guide
    $request->validate([
        'name' => 'required|string|max:255',
        'age' => 'required|integer',
        'phone_number' => 'required|string',
        'price' => 'required|numeric',
        'photo' => 'required|image|mimes:jpeg,png,jpg|max:2048'
    ]);

    // 2. Logika Otomatis Sanitasi Nomor HP untuk WhatsApp API
    // Menghapus karakter non-angka seperti spasi, strip (-), atau tanda plus (+)
    $cleanPhone = preg_replace('/[^0-9]/', '', $request->phone_number);
    
    // Jika nomor diawali dengan '0', ubah menjadi '62'
    if (strpos($cleanPhone, '0') === 0) {
        $cleanPhone = '62' . substr($cleanPhone, 1);
    }

    // 3. Proses Upload Foto Profil Pemandu
    $photoPath = null;
    if ($request->hasFile('photo')) {
        $photoPath = $request->file('photo')->store('guides', 'public');
    }

    // 4. Simpan ke Database (Admin bisa mengulang proses ini untuk menambah lebih dari 1 guide)
    \App\Models\TourGuide::create([
        'destination_id' => $id,
        'name' => $request->name,
        'age' => $request->age,
        'phone_number' => $cleanPhone, // Menyimpan nomor yang sudah berformat 628xxx
        'price' => $request->price,
        'photo_path' => $photoPath
    ]);

    return redirect()->back()->with('success', 'Tour Guide resmi terverifikasi berhasil ditambahkan!');
}
public function updateGuide(Request $request, $id) {
    // 1. Cari data guide yang mau diedit
    $guide = \App\Models\TourGuide::findOrFail($id);

    // 2. Validasi input (foto dibuat nullable agar tidak wajib diisi saat edit)
    $request->validate([
        'name' => 'required|string|max:255',
        'age' => 'required|integer',
        'phone_number' => 'required|string',
        'price' => 'required|numeric',
        'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
    ]);

    // 3. Sanitasi Nomor HP seperti saat store
    $cleanPhone = preg_replace('/[^0-9]/', '', $request->phone_number);
    if (strpos($cleanPhone, '0') === 0) {
        $cleanPhone = '62' . substr($cleanPhone, 1);
    }

    // 4. Siapkan data teks
    $data = [
        'name' => $request->name,
        'age' => $request->age,
        'phone_number' => $cleanPhone,
        'price' => $request->price,
    ];

    // 5. Cek jika admin upload foto baru
    if ($request->hasFile('photo')) {
        // Hapus foto lama dari storage public agar memori tidak penuh
        if ($guide->photo_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($guide->photo_path)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($guide->photo_path);
        }
        // Simpan foto baru
        $data['photo_path'] = $request->file('photo')->store('guides', 'public');
    }

    // 6. Update database
    $guide->update($data);

    return redirect()->back()->with('success', 'Data Tour Guide berhasil diperbarui!');
}
    public function update(Request $request, $id)
{
    // 1. Cari data destinasi yang ingin diubah
    $destination = Destination::findOrFail($id);

    // 2. Validasi input data dari form edit
    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required',
        'location' => 'required|string',
        'price_range' => 'required|string',
        'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048' // Foto bersifat opsional saat edit
    ]);

    // 3. Tampung data teks
    $data = [
        'title' => $request->title,
        'description' => $request->description,
        'location' => $request->location,
        'price_range' => $request->price_range,
    ];

    // 4. Cek apakah admin mengunggah foto sampul baru
    if ($request->hasFile('image')) {
        // Hapus foto lama dari storage agar tidak memenuhi memori server
        if ($destination->image_path && Storage::disk('public')->exists($destination->image_path)) {
            Storage::disk('public')->delete($destination->image_path);
        }
        
        // Simpan foto baru ke folder 'destinations' di dalam public storage
        $data['image_path'] = $request->file('image')->store('destinations', 'public');
    }

    // 5. Perbarui data di database MySQL
    $destination->update($data);

    return redirect()->back()->with('success', 'Data destinasi berhasil diperbarui!');
}

    public function destroy($id) {
        Destination::findOrFail($id)->delete();
        return redirect()->route('home');
    }

    public function adventure() {
    $destinations = Destination::all();
    return view('adventure', compact('destinations'));
}
}