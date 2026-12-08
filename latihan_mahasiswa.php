<?php
class Mahasiswa
{
    private string $nim;
    private string $nama;
    private string $programStudi;

    public function __construct(string $nim, string $nama, string $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function ubahProgramStudi(string $prodi): void { $this->programStudi = $prodi; }

    public function tampilkanData(): string
    {
        return htmlspecialchars($this->nim . " - " . $this->nama . " - " . $this->programStudi);
    }
}
$mahasiswa = [
    new Mahasiswa("TI001", "Andi", "Teknik Informatika"),
    new Mahasiswa("TI002", "Budi", "Sistem Informasi"),
    new Mahasiswa("TI003", "Citra", "Manajemen Informatika")
];
$mahasiswa[0]->ubahProgramStudi("Teknik Informatika (S1)");
?>
<!doctype html><html lang="id"><meta charset="utf-8"><title>Latihan Mahasiswa</title><body>
<h2>Tiga Object Mahasiswa</h2><?php foreach ($mahasiswa as $m) echo "<p>" . $m->tampilkanData() . "</p>"; ?>
</body></html>
