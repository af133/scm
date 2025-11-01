<?php

namespace App\Http\Controllers;

use App\Exports\SupplyExport;
use App\Models\JenisSupply;
use App\Models\Supply;
use App\Models\Pemasok;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class Supplier extends Controller
{
    public function SupplyShow(Request $request)
    {
        $query = Supply::with(['jenis_supply', 'pemasok']);

        if ($request->filled('search')) {
            $query->where('nama_supply', 'like', '%' . $request->search . '%');
        }

        // Ambil 10 data per halaman
        $barang = $query->paginate(10)->withQueryString();

        $rows = $barang->map(function ($item) {
            return [
                'nama' => $item->nama_supply,
                'jumlah' => $item->jumlah,
                'tanggal' => $item->tanggal_supply,
                'jenis_barang' => $item->jenis_supply->nama_jenis ?? '-',
                'nama_supplier' => $item->pemasok->nama_pemasok ?? '-',
                'status_konfirmasi' => $item->status_konfirmasi,
                'id_supply' => $item->id_supply,
                'gambar_url' => $item->gambar ? asset('storage/' . $item->gambar) : null
            ];
        });

        $jenisList = JenisSupply::all();

        return view('supply.index', [
            'rows' => $rows,
            'paginatedBarang' => $barang,
            'userRole' => auth()->user()->role,
            'jenisList' => $jenisList,
            'fitur' => 'supply',
        ]);
    }

    public function konfirmasi(Request $request, $id)
    {
        $supply = Supply::find($id);
        if (!$supply) {
            return response()->json(['success' => false], 404);
        }

        $supply->status_konfirmasi = $request->status_konfirmasi;
        $supply->save();

        return response()->json([
            'success' => true,
            'status_konfirmasi' => $supply->status_konfirmasi
        ]);
    }

    public function edit($id)
    {
        $supply = Supply::findOrFail($id);
        $jenisSupply = JenisSupply::all();
        $pemasok = Pemasok::all();

        return view('supply.update', compact('supply', 'jenisSupply', 'pemasok'));
    }

    public function update(Request $request, $id)
    {
        $supply = Supply::findOrFail($id);

        $request->validate([
            'id_pemasok' => 'required|exists:pemasok,id_pemasok',
            'id_jenis_supply' => 'required|exists:jenis_supply,id_jenis_supply',
            'nama_supply' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:1',
            'tanggal_supply' => 'required|date',
            'gambar' => 'nullable|image|max:2048', // maksimal 2MB
        ]);

        $supply->id_pemasok = $request->id_pemasok;
        $supply->id_jenis_supply = $request->id_jenis_supply;
        $supply->nama_supply = $request->nama_supply;
        $supply->jumlah = $request->jumlah;
        $supply->tanggal_supply = $request->tanggal_supply;

        // Jika ada file gambar baru
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($supply->gambar && \Storage::exists('public/' . $supply->gambar)) {
                \Storage::delete('public/' . $supply->gambar);
            }

            // Simpan gambar baru
            $supply->gambar = $request->file('gambar')->store('supply', 'public');
        }

        $supply->save();

        return redirect()->route('supply.index')->with('success', 'Data supply berhasil diperbarui.');
    }

    public function pemasokStore(Request $request)
    {
        $validated = $request->validate([
            'nama_pemasok' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'no_telp' => 'required|string|max:20',
        ]);

        Pemasok::create($validated);

        return redirect()->route('supply.index')->with('status', 'Data pemasok berhasil ditambahkan!');
    }

    public function jenisSupplyStore(Request $request)
    {
        JenisSupply::create($request->validate([
            'nama_jenis' => 'required|string'
        ]));

        return redirect()->route('supply.index')->with('status', 'Data Jenis Supply berhasil ditambahkan!');
    }

    public function create()
    {
        $pemasok = Pemasok::all();
        $jenis_supply = JenisSupply::all();

        return view('supply.create', compact('pemasok', 'jenis_supply'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_pemasok' => 'required|exists:pemasok,id_pemasok',
            'id_jenis_supply' => 'required|exists:jenis_supply,id_jenis_supply',
            'nama_supply' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:1',
            'tanggal_supply' => 'required|date',
            'status_konfirmasi' => 'required|in:pending,disetujui',
            'gambar' => 'nullable|image|max:2048', // maksimal 2MB
        ]);

        // Upload gambar jika ada
        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('supply', 'public');
            $validated['gambar'] = $path;
        }

        Supply::create($validated);

        return redirect()->route('supply.index')->with('success', 'Supply berhasil ditambahkan!');
    }

    public function excel(Request $request)
    {
        $start = $request->input('start_date');
        $end = $request->input('end_date');

        return Excel::download(new SupplyExport($start, $end), 'supply.xlsx');
    }
}
