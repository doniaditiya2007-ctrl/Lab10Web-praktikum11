<?php
class Mobil
{
    private string $warna;
    private string $merk;
    private int $harga;

    public function __construct(string $warna = "Biru", string $merk = "BMW", int $harga = 10000000)
    {
        $this->warna = $warna;
        $this->merk = $merk;
        $this->harga = $harga;
    }

    public function gantiWarna(string $warnaBaru): void
    {
        $this->warna = $warnaBaru;
    }

    public function tampilkanInfo(): string
    {
        return "Merk: " . htmlspecialchars($this->merk) .
            " | Warna: " . htmlspecialchars($this->warna) .
            " | Harga: Rp " . number_format($this->harga, 0, ",", ".");
    }
}
