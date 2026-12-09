<?php

namespace App\Console\Commands;

use App\Models\Pesanan;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SelesaikanTerkirim extends Command
{
    protected $signature = 'pesanan:selesaikan-terkirim';
    protected $description = 'Dikirim -> Tiba (kurir DELIVERED), Tiba -> Selesai (3 hari), fallback 7 hari';

    private const HARI_KONFIRMASI = 3;
    private const HARI_MAKSIMAL   = 7;

    public function handle(): int
    {
        // 1. Dikirim -> Tiba (atau Selesai kalau sudah lewat batas maksimal)
        Pesanan::where('status', 'Dikirim')->get()->each(function ($p) {
            $acuan = Carbon::parse($p->dikirim_at ?? $p->updated_at);

            if ($this->sudahDiterimaKurir($p)) {
                $p->forceFill(['status' => 'Tiba', 'tiba_at' => now()])->save();
                $this->info("#{$p->id} -> Tiba");
                return;
            }

            if ($acuan->lte(now()->subDays(self::HARI_MAKSIMAL))) {
                $p->forceFill(['status' => 'Selesai', 'tiba_at' => $p->tiba_at ?? now()])->save();
                $this->info("#{$p->id} -> Selesai (lewat " . self::HARI_MAKSIMAL . " hari)");
            }
        });

        // 2. Tiba -> Selesai setelah masa konfirmasi
        Pesanan::where('status', 'Tiba')
            ->where('tiba_at', '<=', now()->subDays(self::HARI_KONFIRMASI))
            ->get()
            ->each(function ($p) {
                $p->forceFill(['status' => 'Selesai'])->save();
                $this->info("#{$p->id} -> Selesai");
            });

        return self::SUCCESS;
    }

    private function sudahDiterimaKurir($p): bool
    {
        if (blank($p->no_resi) || blank($p->ekspedisi)) {
            return false;
        }

        try {
            $res = Http::timeout(15)->get('https://api.binderbyte.com/v1/track', [
                'api_key' => config('services.binderbyte.key'),
                'courier' => strtolower(trim($p->ekspedisi)),
                'awb'     => $p->no_resi,
            ]);

            return $res->ok()
                && strtoupper((string) $res->json('data.summary.status', '')) === 'DELIVERED';
        } catch (\Throwable $e) {
            Log::warning("Tracking gagal pesanan #{$p->id}: " . $e->getMessage());
            return false;
        }
    }
}