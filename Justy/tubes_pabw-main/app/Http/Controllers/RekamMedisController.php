<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRekamMedisRequest;
use App\Models\RekamMedis;
use Illuminate\Http\Request;

class RekamMedisController extends Controller
{
    /**
     * Controller untuk mengelola Rekam Medis.
     *
     * Terdiri dari listing, pembuatan, tampilan, edit, dan pembaruan.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user && $user->role !== 'patient') {
            // dokter/staff: lihat semua rekam medis (atau filter sesuai perlu)
            $rekams = RekamMedis::orderBy('visit_date','desc')->paginate(20);
        } else {
            // patient: lihat rekam miliknya
            $rekams = RekamMedis::where('patient_id', $user->id)->orderBy('visit_date','desc')->get();
        }

        return view('rekam_medises.index', compact('rekams'));
    }

    /**
     * Tampilkan form pembuatan rekam medis (hanya dokter/staf).
     */
    public function create()
    {
        // hanya dokter/staf
        $this->authorize('create', RekamMedis::class);
        return view('rekam_medises.create');
    }

    /**
     * Simpan rekam medis baru.
     */
    public function store(StoreRekamMedisRequest $request)
    {
        $data = $request->validated();
        $data['created_by'] = $request->user()->id;

        $rekam = RekamMedis::create($data);

        return redirect()->route('rekam_medises.show', $rekam)->with('success','Rekam medis tersimpan');
    }

    /**
     * Tampilkan detail rekam medis.
     */
    public function show($id)
    {
        $rekam = RekamMedis::findOrFail($id);
      return view('rekam_medises.show', compact('rekam'));
    }

    /**
     * Tampilkan form edit untuk rekam medis.
     */
    public function edit(RekamMedis $rekam)
    {
        $this->authorize('update', $rekam);
        return view('rekam_medises.edit', compact('rekam'));
    }

    /**
     * Perbarui rekam medis.
     */
    public function update(StoreRekamMedisRequest $request, RekamMedis $rekam)
    {
        $this->authorize('update', $rekam);
        $rekam->update($request->validated());
        return redirect()->route('rekam_medises.show', $rekam)->with('success','Rekam medis diperbarui');
    }
}
