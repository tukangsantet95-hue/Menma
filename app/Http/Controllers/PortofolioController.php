<?php

namespace App\Http\Controllers;
use App\Models\Aktivitas; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Models\User;

class PortofolioController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function activitiesContact()
    {
        return view('activities-contact');
    }

    public function sendContact(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);
        $waNumber = '6281234567890';

        $waMessage = "🚀 *Pesan Baru dari Portfolio Website* 🚀\n\n";
        $waMessage .= "👤 *Nama:* " . $request->name . "\n";
        $waMessage .= "📧 *Email:* " . $request->email . "\n";
        $waMessage .= "📋 *Subjek:* " . $request->subject . "\n\n";
        $waMessage .= "💬 *Pesan:*\n" . $request->message;

        $encodedMessage = urlencode($waMessage);
        
        $waUrl = "https://wa.me/{$waNumber}?text={$encodedMessage}";

        return redirect()->away($waUrl);
    }
    

    public function indexAktivitas() 
    {

        $aktivitas = Aktivitas::all();
        return view('aktivitas', compact('aktivitas'));
    }

    public function storeAktivitas(Request $request)
    {
        $request->validate([
        'nama_aktivitas' => 'required|string|max:255', 
        'deskripsi' => 'required|string',             
        'tanggal' => 'required|date',
        ]);

        try {
        \App\Models\Aktivitas::create($request->all());

        return redirect()->route('aktivitas.index')->with('success','Aktivitas berhasil disimpan!');
    }   catch (\Illuminate\Database\QueryException $e) {
        dd("GAGAL: Error SQL Terdeteksi.", $e->getMessage());
    }
}

    public function editAktivitas($id)
    {

        $aktivitas = Aktivitas::findOrFail($id);
        return view('aktivitas', compact('aktivitas')); 
    }

    public function updateAktivitas (Request $request, $id)
    {
        $request->validate([
            'nama_aktivitas' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'tanggal' => 'nullable|date',
            'status' => 'nullable|boolean',
        ]);

        $aktivitas = Aktivitas::findOrFail($id);
        $aktivitas->update($request->all());


        return redirect()->route('aktivitas.index')->with('success', 'Aktivitas berhasil diperbarui.');
    }

    public function destroyAktivitas($id){
        
        $aktivitas = Aktivitas::findOrFail($id);
        $aktivitas->delete();
        
        return redirect()->route('aktivitas.index')->with('success', 'Aktivitas berhasil dihapus.');
    }


public function daftaraktivitas() 
{
    $aktivitas = Aktivitas::all(); 
    
    return view('aktivitas-crud', compact('aktivitas')); 
}
}

