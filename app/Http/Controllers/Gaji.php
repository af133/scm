<?php

namespace App\Http\Controllers;

use App\Exports\GajiExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\GajiPegawai;
use App\Models\User;
use Illuminate\Http\Request;

class Gaji extends Controller
{
    public function index(Request $request)
    {
        $userRole = auth()->user()->role;

        $query = GajiPegawai::with('pegawai')->orderBy('created_at', 'desc');

        if ($request->filled('search')) {
            $query->whereHas('pegawai', fn($q) => $q->where('name', 'like', '%' . $request->search . '%'));
        }

        $paginatedGaji = $query->paginate(10);

        $rows = $paginatedGaji->map(fn($item) => [
            'nama_pegawai' => $item->pegawai->name ?? '-',
            'bulan' => $item->bulan,
            'jumlah_gaji' => $item->jumlah_gaji,
            'tanggal_input' => $item->tanggal_input->format('Y-m-d'),
            'id_pegawai' => $item->id_pegawai,
            'id_gaji' => $item->id,
        ]);

        return view('gaji.index', [
            'gaji' => $rows,
            'paginatedGaji' => $paginatedGaji,
            'userRole' => $userRole,
            'fitur' => 'gaji',
        ]);
    }

    public function export(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date',
        ]);

        $startDate = $request->start_date;
        $endDate = $request->end_date;

        $fileName = 'gaji_pegawai_' . $startDate . '_to_' . $endDate . '.xlsx';

        return Excel::download(new GajiExport($startDate, $endDate), $fileName);
    }

    public function create()
    {
        $pegawai = User::where('role', 'pegawai')->get();
        return view('gaji.create', compact('pegawai'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_pegawai' => 'required|exists:users,id',
            'jumlah_gaji' => 'required|numeric|min:0',
            'tanggal_input' => 'required|date',
        ]);

        GajiPegawai::create([
            'id_pegawai' => $request->id_pegawai,
            'bulan' => $request->bulan,
            'jumlah_gaji' => $request->jumlah_gaji,
            'tanggal_input' => $request->tanggal_input,
        ]);

        return redirect()->route('gaji.index')->with('status', 'Gaji berhasil ditambahkan!');
    }

    public function edit(Request $request, $id)
    {
        $gaji = GajiPegawai::with('pegawai')->findOrFail($id);

        return view('gaji.update', [
            'gaji' => $gaji,
        ]);
    }

    public function update(Request $request, $id)
    {
        $gaji = GajiPegawai::findOrFail($id);

        $request->validate([
            'jumlah_gaji' => 'required|numeric|min:0',
            'tanggal_input' => 'required|date',
        ]);

        $gaji->update([
            'jumlah_gaji' => $request->jumlah_gaji,
            'tanggal_input' => $request->tanggal_input,
        ]);

        return redirect()->route('gaji.index')->with('status', 'Data gaji berhasil diupdate.');
    }
}
