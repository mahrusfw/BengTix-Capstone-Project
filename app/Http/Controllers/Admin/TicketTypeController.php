<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TicketType;
use Illuminate\Http\Request;

class TicketTypeController extends Controller
{
    
    public function index()
    {
        // Mengambil data terbaru dulu
        $ticketTypes = TicketType::latest()->paginate(10);
        return view('admin.ticket_types.index', compact('ticketTypes'));
    }

    
    public function create()
    {
        return view('admin.ticket_types.create');
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50|unique:ticket_types,name',
        ], [
           'name.required' => 'Nama tipe tiket wajib diisi.',
           'name.unique' => 'Nama tipe tiket ini sudah ada.',
        ]);

        TicketType::create([
            'name' => $request->name
        ]);

        return redirect()->route('admin.ticket-types.index')
            ->with('success', 'Tipe Tiket berhasil ditambahkan.');
    }

  
    public function edit(TicketType $ticketType)
    {
        return view('admin.ticket_types.edit', compact('ticketType'));
    }

    
    public function update(Request $request, TicketType $ticketType)
    {
        $request->validate([
            
            'name' => 'required|string|max:50|unique:ticket_types,name,' . $ticketType->id,
        ], [
            'name.required' => 'Nama tipe tiket wajib diisi.',
            'name.unique' => 'Nama tipe tiket ini sudah ada.',
         ]);

        $ticketType->update([
            'name' => $request->name
        ]);

        return redirect()->route('admin.ticket-types.index')
            ->with('success', 'Tipe Tiket berhasil diperbarui.');
    }

    
    public function destroy(TicketType $ticketType)
    {
        try {
            $ticketType->delete();
            return redirect()->route('admin.ticket-types.index')
                ->with('success', 'Tipe Tiket berhasil dihapus.');
        } catch (\Exception $e) {
            
            return redirect()->route('admin.ticket-types.index')
                ->with('error', 'Gagal menghapus. Tipe tiket ini mungkin sedang digunakan oleh Event.');
        }
    }
}