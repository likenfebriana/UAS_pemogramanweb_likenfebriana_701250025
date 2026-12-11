<?php

class Pesanan
{
    // PROPERTY private = ENCAPSULATION
    private string $nama;
    private string $noHp;
    private string $layanan;
    private float $berat;
    private bool $express;

    // CONSTRUCTOR: jalan otomatis saat "new Pesanan(...)"
    public function __construct(string $nama, string $noHp, string $layanan, float $berat, bool $express = false)
    {
        $this->setNama($nama);
        $this->setNoHp($noHp);
        $this->setLayanan($layanan);
        $this->setBerat($berat);
        $this->express = $express;
    }

    // ===== GETTER =====
    public function getNama(): string { return $this->nama; }
    public function getNoHp(): string { return $this->noHp; }
    public function getLayanan(): string { return $this->layanan; }
    public function getBerat(): float { return $this->berat; }
    public function isExpress(): bool { return $this->express; }

    // ===== SETTER + VALIDASI =====

    // Validasi 1: nama tidak boleh kosong
    public function setNama(string $nama): void
    {
        if (trim($nama) === '') {
            throw new InvalidArgumentException('Nama pelanggan tidak boleh kosong.');
        }
        $this->nama = trim($nama);
    }

    public function setNoHp(string $noHp): void
    {
        $noHp = trim($noHp);

        if (!ctype_digit($noHp)) {
            throw new InvalidArgumentException('No. HP harus berupa angka.');
        }
        if (strlen($noHp) < 10 || strlen($noHp) > 13) {
            throw new InvalidArgumentException('No. HP harus sampai 10 sampai 13 digit.');
        }
        $this->noHp = $noHp;
    }

    // Validasi 2: layanan harus ada di daftar
    public function setLayanan(string $layanan): void
    {
        $daftar = ['cuci_kering', 'cuci_setrika', 'setrika', 'dry_clean'];
        if (!in_array($layanan, $daftar)) {
            throw new InvalidArgumentException('Jenis layanan tidak valid.');
        }
        $this->layanan = $layanan;
    }

    // Validasi 3: berat harus lebih dari 0
    public function setBerat(float $berat): void
    {
        if ($berat <= 0) {
            throw new InvalidArgumentException('Berat harus lebih dari 0 kg.');
        }
        $this->berat = $berat;
    }

    // ===== METHOD PROSES =====

    // switch-case: nama layanan
    public function getNamaLayanan(): string
    {
        switch ($this->layanan) {
            case 'cuci_kering':  return 'Cuci Kering';
            case 'cuci_setrika': return 'Cuci Setrika';
            case 'setrika':      return 'Setrika Saja';
            case 'dry_clean':    return 'Dry Clean';
            default:             return 'Tidak diketahui';
        }
    }

    // switch-case: harga per kg
    public function getHargaPerKg(): int
    {
        switch ($this->layanan) {
            case 'cuci_kering':  return 6000;
            case 'cuci_setrika': return 8000;
            case 'setrika':      return 5000;
            case 'dry_clean':    return 15000;
            default:             return 0;
        }
    }

    // Subtotal = harga x berat, +50% kalau express (if)
    public function hitungSubtotal(): float
    {
        $subtotal = $this->getHargaPerKg() * $this->berat;

        if ($this->express) {
            $subtotal += $subtotal * 0.5;
        }
        return $subtotal;
    }

    // Diskon 10% kalau berat >= 10 kg (if)
    public function hitungDiskon(): float
    {
        if ($this->berat >= 10) {
            return $this->hitungSubtotal() * 0.1;
        }
        return 0;
    }

    public function hitungTotal(): float
    {
        return $this->hitungSubtotal() - $this->hitungDiskon();
    }
}