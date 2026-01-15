<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Ulasan;


class AdminUlasanController extends Controller
{
    public function index()
    {
        $ulasans = Ulasan::with(['user', 'restaurant', 'balasan'])
            ->latest()
            ->paginate(10);

        return view('dashboard.admin.ulasan', compact('ulasans'));
    }

    public function destroy($id)
    {
        $ulasan = Ulasan::findOrFail($id);

        $ulasan->delete();

        return back()->with('success', 'Ulasan berhasil dihapus.');
    }
}
