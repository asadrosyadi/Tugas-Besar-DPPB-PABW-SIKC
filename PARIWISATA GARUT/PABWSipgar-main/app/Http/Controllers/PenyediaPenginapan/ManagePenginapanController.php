<?php

namespace App\Http\Controllers\PenyediaPenginapan;

use App\Http\Controllers\Controller;
use App\Models\Penginapan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ManagePenginapanController extends Controller
{
    public function index(Request $request)
    {
        $query = Penginapan::where('user_id', Auth::id());

        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        $penginapans = $query->latest()->paginate(10);

        $categories = Penginapan::where('user_id', Auth::id())->distinct()->pluck('type');

        return view('penyediaPenginapan.manage.index', compact('penginapans', 'categories'));
    }

    public function create()
    {
        $types = ['hotel', 'homestay', 'villa', 'guest house', 'losmen', 'hostel'];
        return view('penyediaPenginapan.manage.create', compact('types'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'nullable|string|max:255',
            'type' => 'required|string|max:50',
            'facilities' => 'nullable|string',
            'image' => 'nullable|image|max:4096',
            'is_active' => 'boolean'
        ]);

        $validated['user_id'] = Auth::id();
        $validated['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('penginapans', 'public');
        }

        Penginapan::create($validated);

        return redirect()->route('penyediaPenginapan.manage.index')
            ->with('success', 'Penginapan berhasil ditambahkan');
    }

    public function show(Penginapan $penginapan)
    {
        $this->authorizePenginapan($penginapan);
        $penginapan->load('kamars');

        return view('penyediaPenginapan.manage.show', compact('penginapan'));
    }

    public function edit(Penginapan $penginapan)
    {
        $this->authorizePenginapan($penginapan);
        $types = ['hotel', 'homestay', 'villa', 'guest house', 'losmen', 'hostel'];

        return view('penyediaPenginapan.manage.edit', compact('penginapan', 'types'));
    }

    public function update(Request $request, Penginapan $penginapan)
    {
        $this->authorizePenginapan($penginapan);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'nullable|string|max:255',
            'type' => 'required|string|max:50',
            'facilities' => 'nullable|string',
            'image' => 'nullable|image|max:4096',
            'is_active' => 'boolean'
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('image')) {
            if ($penginapan->image && Storage::disk('public')->exists($penginapan->image)) {
                Storage::disk('public')->delete($penginapan->image);
            }
            $validated['image'] = $request->file('image')->store('penginapans', 'public');
        }

        $penginapan->update($validated);

        return redirect()->route('penyediaPenginapan.manage.index')
            ->with('success', 'Penginapan berhasil diperbarui');
    }

    public function destroy(Penginapan $penginapan)
    {
        $this->authorizePenginapan($penginapan);

        if ($penginapan->image && Storage::disk('public')->exists($penginapan->image)) {
            Storage::disk('public')->delete($penginapan->image);
        }

        $penginapan->delete();

        return redirect()->route('penyediaPenginapan.manage.index')
            ->with('success', 'Penginapan berhasil dihapus');
    }

    private function authorizePenginapan(Penginapan $penginapan)
    {
        if ($penginapan->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak mengakses penginapan ini');
        }
    }
}
