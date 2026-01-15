<?php

namespace App\Http\Controllers\PenyediaPenginapan;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use App\Models\Penginapan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ManageKamarController extends Controller
{
    public function create(Penginapan $penginapan)
    {
        $this->authorizePenginapan($penginapan);
        return view('penyediaPenginapan.manage.kamars.create', compact('penginapan'));
    }

    public function store(Request $request, Penginapan $penginapan)
    {
        $this->authorizePenginapan($penginapan);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'nullable|string|max:50',
            'price_per_night' => 'required|numeric',
            'capacity' => 'required|integer',
            'total_beds' => 'nullable|integer',
            'stock' => 'required|integer',
            'facilities' => 'nullable|string',
            'image' => 'nullable|image|max:4096',
            'is_active' => 'boolean'
        ]);

        $validated['penginapan_id'] = $penginapan->id;
        $validated['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('kamars', 'public');
        }

        Kamar::create($validated);

        return redirect()->route('penyediaPenginapan.manage.show', $penginapan->id)
            ->with('success', 'Kamar berhasil ditambahkan');
    }

    public function edit(Penginapan $penginapan, Kamar $kamar)
    {
        $this->authorizePenginapan($penginapan);
        return view('penyediaPenginapan.manage.kamars.edit', compact('penginapan', 'kamar'));
    }

    public function show(Penginapan $penginapan, Kamar $kamar)
{
    // pastikan kamar termasuk penginapan ini
    if ($kamar->penginapan_id !== $penginapan->id) {
        abort(404);
    }

    return view('penyediaPenginapan.manage.kamars.show', compact('penginapan', 'kamar'));
}

    public function update(Request $request, Penginapan $penginapan, Kamar $kamar)
    {
        $this->authorizePenginapan($penginapan);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'nullable|string|max:50',
            'price_per_night' => 'required|numeric',
            'capacity' => 'required|integer',
            'total_beds' => 'nullable|integer',
            'stock' => 'required|integer',
            'facilities' => 'nullable|string',
            'image' => 'nullable|image|max:4096',
            'is_active' => 'boolean'
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('image')) {
            if ($kamar->image && Storage::disk('public')->exists($kamar->image)) {
                Storage::disk('public')->delete($kamar->image);
            }
            $validated['image'] = $request->file('image')->store('kamars', 'public');
        }

        $kamar->update($validated);

        return redirect()->route('penyediaPenginapan.manage.show', $penginapan->id)
            ->with('success', 'Kamar berhasil diperbarui');
    }

    public function destroy(Penginapan $penginapan, Kamar $kamar)
    {
        $this->authorizePenginapan($penginapan);

        if ($kamar->image && Storage::disk('public')->exists($kamar->image)) {
            Storage::disk('public')->delete($kamar->image);
        }

        $kamar->delete();

        return redirect()->route('penyediaPenginapan.manage.show', $penginapan->id)
            ->with('success', 'Kamar berhasil dihapus');
    }

    private function authorizePenginapan(Penginapan $penginapan)
    {
        if ($penginapan->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak mengakses penginapan ini');
        }
    }
}
