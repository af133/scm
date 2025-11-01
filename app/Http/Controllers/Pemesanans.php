<?php

namespace App\Http\Controllers;

use App\Models\EventHariBesar;
use Illuminate\Http\Request;
use App\Models\Pemesanan;
use App\Models\Produk;
use App\Models\DetailPemesanan;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PemesananExport;

class Pemesanans extends Controller
{
    public function index(Request $request)
    {
        $query = Pemesanan::with(['detail.produk'])
            ->orderBy('tanggal_pemesanan', 'desc');

        if ($request->filled('search')) {
            $query->where('nama_pelanggan', 'like', '%' . $request->search . '%');
        }

        $paginatedPemesanan = $query->paginate(10);

        $rows = $paginatedPemesanan->map(function ($item) {
            $barang = $item->detail->map(function ($d) {
                return $d->produk->nama_produk . ' × ' . $d->jumlah;
            })->join(', ');

            return [
                'nama_pelanggan' => $item->nama_pelanggan,
                'no_telp' => $item->no_telp,
                'alamat' => $item->alamat,
                'tanggal_pemesanan' => $item->tanggal_pemesanan->format('d-m-Y H:i'),
                'barang_dibeli' => $barang,
                'total_harga' => number_format($item->detail->first()->total_harga ?? 0, 0, ',', '.'),
                'status_pemesanan' => $item->status_pemesanan,
                'id_pemesanan' => $item->id_pemesanan,
            ];
        });

        return view('pemesanan.index', [
            'barang' => $rows,
            'paginatedPemesanan' => $paginatedPemesanan,
            'userRole' => auth()->user()->role,
        ]);
    }

    public function create()
    {
        $produk = Produk::where('status_konfirmasi', 'disetujui')->get();
        return view('pemesanan.create', compact('produk'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:100',
            'alamat' => 'required|string|max:255',
            'no_telp' => 'required|string|max:20',
            'produk_id' => 'required|array',
            'produk_id.*' => 'required|exists:produk,id_produk',
            'jumlah' => 'required|array',
            'jumlah.*' => 'required|integer|min:1',
        ]);

        $event = EventHariBesar::whereDate('tanggal', now()->toDateString())->first();
        $idEvent = $event ? $event->id_event : null;

        $pemesanan = Pemesanan::create([
            'nama_pelanggan' => $request->nama_pelanggan,
            'alamat' => $request->alamat,
            'no_telp' => $request->no_telp,
            'tanggal_pemesanan' => now(),
            'status_pemesanan' => 'menunggu',
        ]);

        foreach ($request->produk_id as $index => $idProduk) {
            $produk = Produk::findOrFail($idProduk);
            $jumlah = $request->jumlah[$index];

            $hargaFinal = $produk->promo
                ? $produk->harga * (1 - $produk->promo / 100)
                : $produk->harga;

            $subtotal = $hargaFinal * $jumlah;

            DetailPemesanan::create([
                'id_pemesanan' => $pemesanan->id_pemesanan,
                'id_produk' => $produk->id_produk,
                'jumlah' => $jumlah,
                'total_harga' => $subtotal,
                'promo' => $produk->promo ?? null,
                'id_event' => $idEvent,
            ]);

            $produk->decrement('stok', $jumlah);
        }

        return redirect()->route('pemesanan.index')->with('status', 'Pemesanan berhasil dibuat!');
    }

    public function ubahStatus(Request $request, $id)
    {
        $request->validate([
            'status_pemesanan' => 'required|in:menunggu,diproses,dikirim,selesai',
        ]);

        $pemesanan = Pemesanan::findOrFail($id);
        $pemesanan->update(['status_pemesanan' => $request->status_pemesanan]);

        return response()->json([
            'success' => true,
            'status_pemesanan' => $pemesanan->status_pemesanan,
            'message' => 'Status pemesanan berhasil diperbarui.',
        ]);
    }

    public function excel()
    {
        $filename = 'data_pemesanan_' . date('Y_m_d_His') . '.xlsx';
        return Excel::download(new PemesananExport, $filename);
    }
}
