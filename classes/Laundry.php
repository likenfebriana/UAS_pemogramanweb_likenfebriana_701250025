<?php

require_once 'Pesanan.php';

class Laundry
{
    // Array berisi object-object Pesanan
    private array $daftarPesanan = [];

    public function tambahPesanan(Pesanan $pesanan): void
    {
        $this->daftarPesanan[] = $pesanan;
    }

    public function getDaftarPesanan(): array
    {
        return $this->daftarPesanan;
    }

    // PERULANGAN foreach: jumlahkan total semua pesanan
    public function hitungTotalPendapatan(): float
    {
        $total = 0;
        foreach ($this->daftarPesanan as $pesanan) {
            $total += $pesanan->hitungTotal();
        }
        return $total;
    }
}