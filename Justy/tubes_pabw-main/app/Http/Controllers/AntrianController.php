<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAntrianRequest;
use App\Models\Antrian;
use App\Models\Puskesmas;
use App\Models\Poli;
use App\Models\Dokter;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AntrianController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user && $user->role !== 'patient') {
            // staff/dokter/admin: lihat semua antrian hari ini
            $today = Carbon::today();
            $antrians = Antrian::whereDate('queue_date', $today)->orderBy('queue_number')->paginate(20);
        } else {
            // patient: lihat antrian sendiria
            $antrians = $user ? Antrian::where('user_id', $user->id)->orderBy('queue_date','desc')->get() : collect();
        }

        return view('antrian.index', compact('antrians'));
    }

    public function create()
    {
        $puskesmases = Puskesmas::all();
        $polis = Poli::all();
        $dokters = Dokter::all();
        return view('antrian.create', compact('puskesmases','polis','dokters'));
    }

    public function store(StoreAntrianRequest $request)
    {
        $data = $request->validated();
        $user = $request->user();

        $queueDate = isset($data['queue_date']) ? Carbon::parse($data['queue_date'])->toDateString() : Carbon::today()->toDateString();

        // hitung nomor antrean otomatis (max + 1) untuk puskesmas+poli+date
        $max = Antrian::where('puskesmas_id', $data['puskesmas_id'])
            ->where('poli_id', $data['poli_id'])
            ->whereDate('queue_date', $queueDate)
            ->max('queue_number');

        $number = ($max ?? 0) + 1;

        $antrian = Antrian::create([
            'user_id' => $user->id,
            'puskesmas_id' => $data['puskesmas_id'],
            'poli_id' => $data['poli_id'],
            'dokter_id' => $data['dokter_id'] ?? null,
            'queue_date' => $queueDate,
            'queue_number' => $number,
            'scheduled_at' => $data['scheduled_at'] ?? null,
            'notes' => $data['notes'] ?? null,
        ]);

        return redirect()->route('antrian.show', $antrian)->with('success', 'Pendaftaran antrian berhasil. Nomor Anda: ' . $number);
    }

    public function show(Antrian $antrian)
    {
        $this->authorize('view', $antrian);
        return view('antrian.show', compact('antrian'));
    }

    public function cancel(Antrian $antrian)
    {
        $this->authorize('update', $antrian);
        $antrian->status = 'canceled';
        $antrian->save();
        return redirect()->back()->with('success','Antrian dibatalkan');
    }

    // staff: panggil pasien berikutnya
    public function callNext(Request $request)
    {
        $puskesmasId = $request->input('puskesmas_id');
        $poliId = $request->input('poli_id');
        $today = Carbon::today()->toDateString();

        $next = Antrian::where('puskesmas_id', $puskesmasId)
            ->where('poli_id', $poliId)
            ->where('status', 'waiting')
            ->whereDate('queue_date', $today)
            ->orderBy('queue_number')
            ->first();

        if (!$next) {
            return redirect()->back()->with('warning','Tidak ada antrian berikutnya');
        }

        $next->status = 'called';
        $next->save();

        return redirect()->back()->with('success','Memanggil nomor: '.$next->queue_number);
    }
}
