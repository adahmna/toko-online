<?php

namespace App\Support;

class AlurStatusPesanan
{
    private const GAGAL = '/batal|cancel|gagal|expire|kedaluwarsa|kadaluarsa|kadaluwarsa/i';

    /**
     * Menentukan status yang boleh dipakai admin.
     * Melempar RuntimeException (ditangkap controller) kalau tidak boleh.
     */
    public static function tentukanStatus($pesanan, ?string $baru, ?string $resi): string
    {
        $lama  = (string) $pesanan->status;
        $lamaN = strtolower(trim($lama));

        if (blank($baru)) {
            return $lama;
        }

        $baruN = strtolower(trim($baru));

        if ($baruN === $lamaN) {
            return $lama;
        }

        // Sudah Dikirim / Tiba / Selesai: diurus otomatis oleh sistem (tracking ekspedisi)
        if (in_array($lamaN, ['dikirim', 'tiba', 'selesai'], true)) {
            throw new \RuntimeException(
                'Status "' . $lama . '" sudah terhubung ke tracking ekspedisi dan diperbarui otomatis. Tidak bisa diubah manual.'
            );
        }

        $boleh = [
            'menunggu pembayaran' => ['proses'],
            'proses'              => ['dikirim'],
        ];

        if (isset($boleh[$lamaN])) {
            $dibatalkan = (bool) preg_match(self::GAGAL, $baru);

            if (!$dibatalkan && !in_array($baruN, $boleh[$lamaN], true)) {
                throw new \RuntimeException("Status tidak boleh diubah dari {$lama} ke {$baru}.");
            }
        }

        if ($baruN === 'dikirim' && blank($resi)) {
            throw new \RuntimeException('No. Resi wajib diisi sebelum status diubah ke Dikirim.');
        }

        return $baru;
    }
}