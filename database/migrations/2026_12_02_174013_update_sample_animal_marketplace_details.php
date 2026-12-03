<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        foreach ($this->hargaPerNama() as $nama => $harga) {
            DB::table('hewans')
                ->whereNull('pemilik_id')
                ->where('nama', $nama)
                ->update([
                    'tipe_iklan' => 'berbayar',
                    'harga' => $harga,
                    'kontak_wa' => '085785008669',
                ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach ($this->hargaPerNama() as $nama => $harga) {
            DB::table('hewans')
                ->whereNull('pemilik_id')
                ->where('nama', $nama)
                ->where('tipe_iklan', 'berbayar')
                ->where('harga', $harga)
                ->where('kontak_wa', '085785008669')
                ->update([
                    'tipe_iklan' => 'gratis',
                    'harga' => null,
                    'kontak_wa' => null,
                ]);
        }
    }

    /**
     * @return array<string, int>
     */
    private function hargaPerNama(): array
    {
        return [
            'Mochi' => 350000,
            'Leo' => 1800000,
            'Nala' => 900000,
            'Simba' => 400000,
            'Bruno' => 3500000,
            'Luna' => 2500000,
            'Rocky' => 250000,
            'Cloud' => 250000,
            'Choco' => 300000,
            'Kiko' => 250000,
            'Pico' => 75000,
            'Max' => 2000000,
            'Poppy' => 300000,
            'Milo' => 1700000,
            'Boba' => 250000,
            'Ciko' => 250000,
            'Daisy' => 1000000,
            'Momo' => 250000,
            'Pipit' => 100000,
            'Oreo' => 75000,
            'Suki' => 1500000,
            'Kuro' => 3500000,
            'Mimi' => 4000000,
            'Taro' => 3500000,
            'Kiki' => 4500000,
            'Sasha' => 4500000,
            'Oyen' => 3500000,
            'Loki' => 700000,
            'Astra' => 3500000,
            'Rex' => 2500000,
            'Coco' => 2500000,
            'Bimo' => 3000000,
            'Toby' => 2500000,
            'Boni' => 3000000,
            'Moka' => 4000000,
            'Maya' => 2500000,
            'Lola' => 300000,
            'Snowy' => 200000,
            'Tofu' => 350000,
            'Pipi' => 300000,
            'Rio' => 1000000,
            'Blue' => 150000,
            'Sunny' => 300000,
            'Peanut' => 100000,
            'Nori' => 100000,
            'Koko' => 100000,
            'Biru' => 100000,
            'Guppy' => 25000,
            'Koi' => 500000,
            'Goldie' => 200000,
        ];
    }
};
