<?php
class Pesanan
{
    private string $nama;
    private array $item;
    private int $jumlah;
    private string $layanan;

    public function __construct(string $nama, array $item, int $jumlah, string $layanan)
    {
        $this->nama = $nama;
        $this->item = $item;
        $this->jumlah = $jumlah;
        $this->layanan = $layanan;
    }

    public function subtotal(): int
    {
        return $this->item['harga'] * $this->jumlah;
    }

    // Diskon 10% jika belanja minimal Rp50.000
    public function diskon(): int
    {
        if ($this->subtotal() >= 50000) {
            return (int) ($this->subtotal() * 0.10);
        }
        return 0;
    }

    public function biayaLayanan(): int
    {
        switch ($this->layanan) {
            case 'antar':
                return 8000;
            case 'bungkus':
                return 2000;
            default: // makan di tempat
                return 0;
        }
    }

    public function total(): int
    {
        return $this->subtotal() - $this->diskon() + $this->biayaLayanan();
    }

    public function toArray(): array
    {
        return [
            'nama' => $this->nama,
            'menu' => $this->item['nama'],
            'jumlah' => $this->jumlah,
            'layanan' => $this->layanan,
            'diskon' => $this->diskon(),
            'total' => $this->total(),
        ];
    }
}