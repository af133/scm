<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Supply;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ProdukExport;

class Produks extends Controller
{
    public function show(Request $request)
    {
        $query = Produk::with(['supply.pemasok'])->orderBy('created_at', 'desc');

        if ($request->filled('search')) {
            $query->where('nama_produk', 'like', '%' . $request->search . '%');
        }

        $paginatedProduk = $query->paginate(10);

        $rows = $paginatedProduk->map(function ($item) {
            $supply = $item->supply;
            $pemasok = $supply ? $supply->pemasok : null;
            $isTitipan = $pemasok !== null;

            return [
                'nama_produk' => $item->nama_produk,
                'stok' => $isTitipan ? ($supply->jumlah ?? 0) : ($item->stok ?? 0),
                'harga' => $item->harga,
                'nama_pemasok' => $pemasok->nama_pemasok ?? '-',
                'status_konfirmasi' => $item->status_konfirmasi,
                'id_produk' => $item->id_produk,
                'promo' => $item->promo,
                'gambar_url' => $item->gambar ? asset('storage/' . $item->gambar) : null,
            ];
        });

        return view('produk.index', [
            'barang' => $rows,
            'paginatedProduk' => $paginatedProduk,
            'userRole' => auth()->user()->role,
        ]);
    }

    public function created()
    {
        $supply = Supply::with('pemasok')
            ->where('status_konfirmasi', 'disetujui')
            ->get();

        return view('produk.create', compact('supply'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:100',
            'stok' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
            'id_supply' => 'nullable|exists:supply,id_supply',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'promo' => 'nullable|integer|min:0|max:100',
        ]);

        $gambarPath = null;

        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('produk', 'public');
        } elseif ($request->id_supply) {
            $supply = Supply::find($request->id_supply);
            $gambarPath = $supply->gambar;
        }

        Produk::create([
            'nama_produk' => $request->nama_produk,
            'stok' => $request->stok,
            'harga' => $request->harga,
            'id_supply' => $request->id_supply,
            'gambar' => $gambarPath,
            'promo' => $request->promo ?? null,
        ]);

        return redirect()->route('produk.index')->with('status', 'Produk berhasil ditambahkan');
    }

    public function edit($id)
    {
        $produk = Produk::findOrFail($id);
        $supply = Supply::all();

        return view('produk.update', compact('produk', 'supply'));
    }

    public function update(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);

        $request->validate([
            'nama_produk' => 'required|string|max:100',
            'stok' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'id_supply' => 'nullable|exists:supply,id_supply',
            'promo' => 'nullable|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $data = [
            'nama_produk' => $request->nama_produk,
            'stok' => $request->stok,
            'harga' => $request->harga,
            'deskripsi' => $request->deskripsi,
            'promo' => $request->promo ?? null,
            'id_supply' => $request->id_supply,
        ];

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/produk', $filename);
            $data['gambar'] = 'produk/' . $filename;
        } elseif ($request->id_supply) {
            $supply = Supply::find($request->id_supply);
            if ($supply && $supply->gambar) {
                $data['gambar'] = $supply->gambar;
            }
        }

        $produk->update($data);

        return redirect()->route('produk.index')->with('status', 'Produk berhasil diperbarui');
    }

    public function konfirmasi(Request $request, $id)
    {
        try {
            Log::info('Request konfirmasi Produk', [
                'id' => $id,
                'request' => $request->all(),
            ]);

            $produk = Produk::find($id);
            if (!$produk) {
                Log::warning('Produk tidak ditemukan', ['id' => $id]);
                return response()->json([
                    'success' => false,
                    'message' => 'Produk tidak ditemukan',
                ], 404);
            }

            $status = $request->input('status_konfirmasi');
            if (!in_array($status, ['pending', 'disetujui'])) {
                Log::warning('Status konfirmasi tidak valid', [
                    'id' => $id,
                    'status' => $status,
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Status konfirmasi tidak valid',
                ], 400);
            }

            $produk->status_konfirmasi = $status;
            $produk->save();

            Log::info('Produk berhasil dikonfirmasi', [
                'id' => $id,
                'status' => $produk->status_konfirmasi,
            ]);

            return response()->json([
                'success' => true,
                'status_konfirmasi' => $produk->status_konfirmasi,
            ]);
        } catch (\Exception $e) {
            Log::error('Error konfirmasi Produk', [
                'id' => $id,
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan server',
            ], 500);
        }
    }

    public function excel(Request $request)
    {
        $start = $request->input('start_date');
        $end = $request->input('end_date');

        return Excel::download(new ProdukExport($start, $end), 'produk.xlsx');
    }
}
