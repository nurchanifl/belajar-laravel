<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Http\Requests\KegiatanRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class KegiatanController extends Controller
{
   public function index(Request $request)
    {
    $tz      = config('app.timezone');
    $hariIni = Carbon::now($tz)->toDateString();

    // Statistik
    $counts = [
        'all'      => Kegiatan::count(),
        'upcoming' => Kegiatan::whereDate('tanggal', '>=', $hariIni)->count(),
        'past'     => Kegiatan::whereDate('tanggal', '<',  $hariIni)->count(),
    ];

    // Highlight
    $berikutnya = Kegiatan::whereDate('tanggal', '>=', $hariIni)
                    ->orderBy('tanggal', 'asc')
                    ->first();

    $terbaru = Kegiatan::orderBy('created_at', 'desc')
                    ->take(6)
                    ->get();

    // Data utama + filter
    $filter = $request->get('filter');
    $query  = Kegiatan::query();

    if ($filter === 'upcoming') {
        $query->whereDate('tanggal', '>=', $hariIni)
              ->orderBy('tanggal', 'asc');
    } elseif ($filter === 'past') {
        $query->whereDate('tanggal', '<', $hariIni)
              ->orderBy('tanggal', 'desc');
    } else {
        $query->orderByRaw('tanggal IS NULL, tanggal DESC');
    }

    $data = $query->paginate(10)->appends(['filter' => $filter]);

    return view('kegiatan.index', compact(
        'data', 'filter', 'hariIni', 'tz', 'counts', 'berikutnya', 'terbaru'
    ));
    }
    public function create()
    {
        return view('dashboard.kegiatan.create');
    }

    public function store(KegiatanRequest $request)
    {
    Kegiatan::create($request->validated());
    return redirect()
        ->route('dashboard.kegiatan.index')
        ->with('success', 'Kegiatan berhasil ditambahkan.');
    }

    public function edit(Kegiatan $kegiatan)
    {
        return view('dashboard.kegiatan.edit', compact('kegiatan'));
    }

    public function update(KegiatanRequest $request, Kegiatan $kegiatan)
    {
    $kegiatan->update($request->validated());
    return redirect()
        ->route('dashboard.kegiatan.index')
        ->with('success', 'Kegiatan berhasil diperbarui.');
    }

    public function destroy(Kegiatan $kegiatan)
    {
        $kegiatan->delete();
        return redirect()->route('dashboard.kegiatan.index')->with('ok', 'Kegiatan dihapus');
    }

    public function show(Kegiatan $kegiatan)
    {
        return view('kegiatan.show', compact('kegiatan'));
    }

    public function __construct()
    {
        $this->middleware('auth')->except(['index','show']);
    }

    public function adminIndex(\Illuminate\Http\Request $request)
    {
    $tz      = config('app.timezone');
    $hariIni = \Illuminate\Support\Carbon::now($tz)->toDateString();

    // ===== Filter & Pencarian =====
    $filter = $request->get('filter');   // 'upcoming', 'past', atau null
    $q      = trim((string) $request->get('q')); // keyword search

    $query = \App\Models\Kegiatan::query();

    // Cari di judul, lokasi, atau deskripsi
    if ($q !== '') {
        $query->where(function($qq) use ($q) {
            $qq->where('judul','like',"%{$q}%")
               ->orWhere('lokasi','like',"%{$q}%")
               ->orWhere('deskripsi','like',"%{$q}%");
        });
    }

    // Filter tanggal
    if ($filter === 'upcoming') {
        $query->whereDate('tanggal','>=',$hariIni);
    } elseif ($filter === 'past') {
        $query->whereDate('tanggal','<',$hariIni);
    }

    // ===== Sorting =====
    $sort = in_array($request->get('sort'), ['judul','tanggal','lokasi']) ? $request->get('sort') : 'tanggal';
    $dir  = $request->get('dir') === 'asc' ? 'asc' : 'desc';

    if ($sort === 'tanggal') {
        // supaya NULL diurutkan terakhir
        $query->orderByRaw('tanggal IS NULL')->orderBy('tanggal', $dir);
    } else {
        $query->orderBy($sort, $dir);
    }

    // ===== Pagination =====
    $data = $query->paginate(12)->appends([
        'filter' => $filter,
        'q'      => $q,
        'sort'   => $sort,
        'dir'    => $dir,
    ]);

    // ===== Statistik kecil (opsional, buat header) =====
    $counts = [
        'all'      => \App\Models\Kegiatan::count(),
        'upcoming' => \App\Models\Kegiatan::whereDate('tanggal','>=',$hariIni)->count(),
        'past'     => \App\Models\Kegiatan::whereDate('tanggal','<',$hariIni)->count(),
    ];

    return view('dashboard.kegiatan.index', compact('data','tz','hariIni','counts','filter','q','sort','dir'));
    }
}
