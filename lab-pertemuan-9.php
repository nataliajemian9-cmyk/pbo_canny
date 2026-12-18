<?php
// LAB 10 — Dari class diagram ke kode (agregasi)
// Diagram: Kelas "1" ◇—— "0..*" Siswa
// Spesifikasi:
//  - Siswa(string $nis, string $nama), getNama(): string
//  - Kelas(string $nama): tambahSiswa(Siswa $s): void, jumlahSiswa(): int, daftarNama(): array
// Kirim juga tautan file diagram (.png/.drawio) kelompok di kolom tautan.

class Siswa
{
    // TODO
    private string $nis;
    private string $nama;

    public function __construct(string $nis, string $nama)
    {
        $this->nis = $nis;
        $this->nama = $nama;
    }

    public function getNama(): string
    {
        return $this->nama;
    }
}


class Kelas
{
    // TODO
    private string $nama;
    private array $siswaList = [];

    public function __construct(string $nama)
    {
        $this->nama = $nama;
    }

    public function tambahSiswa(Siswa $siswa): void
    {
        $this->siswaList[] = $siswa;
    }

    public function jumlahSiswa(): int
    {
        return count($this->siswaList);
    }

    public function daftarNama(): array
    {
        $daftar = [];
        foreach ($this->siswaList as $siswa) {
            $daftar[] = $siswa->getNama();
        }
        return $daftar;
    }
}
    $siswa1 = new Siswa("204", "Canny");
    $kelas = new Kelas("12 RPL");
    $kelas->tambahSiswa($siswa1);
    echo "Jumlah siswa: " . $kelas->jumlahSiswa() . "\n";
    echo "Daftar nama: " . implode(', ', $kelas->daftarNama()) . "\n";