<?php
class Menu
{
    private array $daftar = [
        'M1' => ['nama' => 'Nasi Goreng', 'harga' => 15000],
        'M2' => ['nama' => 'Mie Ayam',    'harga' => 12000],
        'M3' => ['nama' => 'Ayam Geprek', 'harga' => 18000],
        'M4' => ['nama' => 'Es Teh',      'harga' => 5000],
    ];

    public function getDaftar(): array
    {
        return $this->daftar;
    }

    public function cari(string $kode): ?array
    {
        return $this->daftar[$kode] ?? null;
    }
}git add classes/Menu.php
git commit -m "Perbaiki isi class Menu"