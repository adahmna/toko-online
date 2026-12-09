<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pesanan;
use App\Models\ProductReview;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RiwayatController extends Controller
{
    public function index()
    {
        $pesanan = Pesanan::with(['details', 'fotoBukti'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        // penanda produk yang sudah diulas: "pesananId-produkId" => true
        $sudahUlas = ProductReview::where('user_id', Auth::id())
            ->whereIn('pesanan_id', $pesanan->pluck('id'))
            ->get(['pesanan_id', 'produk_id'])
            ->mapWithKeys(fn ($r) => [$r->pesanan_id . '-' . $r->produk_id => true])
            ->all();

        return view('customer.riwayat.index', compact('pesanan', 'sudahUlas'));
    }

    public function simpanUlasan(Request $request, $id)
    {
        $request->validate([
            'produk_id' => 'required|integer',
            'rating'    => 'required|integer|min:1|max:5',
            'komentar'  => 'required|string|min:10|max:1000',
            'foto'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ], [
            'rating.required' => 'Pilih jumlah bintang dulu.',
            'komentar.required' => 'Tulis ulasanmu dulu.',
            'komentar.min'      => 'Ulasan minimal 10 karakter.',
            'rating.min'      => 'Pilih jumlah bintang dulu.',
            'foto.image'      => 'File harus berupa gambar.',
            'foto.max'        => 'Ukuran foto maksimal 3 MB.',
        ]);

        $pesanan = Pesanan::with('details')
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if (strtolower(trim((string) $pesanan->status)) !== 'selesai') {
            return response()->json(['message' => 'Ulasan hanya bisa diberikan setelah pesanan selesai.'], 422);
        }

        $produkId = (int) $request->produk_id;

        if (!$pesanan->details->contains('produk_id', $produkId)) {
            return response()->json(['message' => 'Produk tidak ditemukan di pesanan ini.'], 422);
        }

        $sudah = ProductReview::where('user_id', Auth::id())
            ->where('pesanan_id', $pesanan->id)
            ->where('produk_id', $produkId)
            ->exists();

        if ($sudah) {
            return response()->json(['message' => 'Produk ini sudah kamu ulas.'], 422);
        }

        $path = $request->hasFile('foto')
            ? $request->file('foto')->store('ulasan', 'public')
            : null;

        ProductReview::create([
            'produk_id'  => $produkId,
            'user_id'    => Auth::id(),
            'pesanan_id' => $pesanan->id,
            'rating'     => (int) $request->rating,
            'komentar'   => $request->komentar,
            'foto'       => $path,
        ]);

        return response()->json(['ok' => true]);
    }

    public function batalkan($id)
    {
        $berhasil = DB::transaction(function () use ($id) {
            $pesanan = Pesanan::with('details')
                ->where('id', $id)
                ->where('user_id', Auth::id())
                ->lockForUpdate()
                ->firstOrFail();

            // hanya pesanan yang belum dibayar yang boleh dibatalkan customer
            if (strtolower(trim((string) $pesanan->status)) !== 'menunggu pembayaran') {
                return false;
            }

            // kembalikan stok tiap item
            foreach ($pesanan->details as $d) {
                if ($d->produk_id) {
                    \App\Models\Produk::where('id', $d->produk_id)->increment('stok', (int) $d->jumlah);
                }
            }
            $pesanan->status = 'dibatalkan';
            $pesanan->save();

            return true;
        });

        if (!$berhasil) {
            return back()->with('error', 'Pesanan ini sudah tidak bisa dibatalkan.');
        }

        return back()->with('success', 'Pesanan berhasil dibatalkan.');
    }}
