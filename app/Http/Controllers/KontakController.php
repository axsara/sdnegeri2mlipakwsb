<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kontak;
use Illuminate\Support\Facades\Mail;

class KontakController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kontaks = Kontak::latest()->get();
        return view('admin.kontak.index', compact('kontaks'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.kontak');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email',
            'hp' => 'required|string|max:20',
            'pesan' => 'required'
        ]);

        Kontak::create($data);

        return redirect()->route('kontak')
            ->with('success', 'Pesan berhasil terkirim!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    public function balas(Request $request, Kontak $kontak)
    {
        $request->validate([
            'balasan' => 'required'
        ]);

        Mail::send('emails.balas-kontak', [
            'kontak' => $kontak,
            'balasan' => $request->balasan
        ], function ($message) use ($kontak) {
            $message->to($kontak->email);
            $message->subject('Balasan dari SD Negeri 2 Mlipak');
        });

        return back()->with('success', 'Balasan berhasil dikirim!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kontak $kontak)
    {
        $kontak->delete();
        return back()->with('success', 'Pesan dihapus');
    }
}
