<?php
class Pegawai {
    private string $nip;
    private string $nama;
    protected int $gajiPokok = 6573000;

    public function __construct(string $nip, string $nama) {
        $this->nip = $nip;
        $this->setNama($nama);
    }

    final public function getNip(): string {
        return $this->nip;
    }

    public function getNama(): string {
        return $this->nama;
    }

    public function setNama(string $nama): void {
        $this->nama = $nama;
    }

    public function jenis(): string {
        return "Umum";
    }

    public function hitungGaji(): int {
        return $this->gajiPokok;
    }
}

class PegawaiTetap extends Pegawai {
    public function jenis(): string {
        return "Tetap";
    }

    public function hitungGaji(): int {
        return 6573000;
    }
}

class PegawaiKontrak extends Pegawai {
    public function jenis(): string {
        return "Kontrak";
    }

    public function hitungGaji(): int {
        return 6456000;
    }
}

final class LaporanPegawai {
    public function tampilkan(Pegawai $pgw): void {
        echo "NIP : " . $pgw->getNip() . "<br>";
        echo "Nama : " . $pgw->getNama() . "<br>";
        echo "Jenis : " . $pgw->jenis() . "<br>";
        echo "Gaji : Rp " . number_format($pgw->hitungGaji(), 0, ',', '.');
        echo "<hr>";
    }
}

$daftarPegawai = [
    new PegawaiTetap("P001", "rizki"),
    new PegawaiKontrak("P002", "pluto"),
    new PegawaiTetap("P003", "robert")
];

$laporan = new LaporanPegawai();
foreach ($daftarPegawai as $pgw) {
    $laporan->tampilkan($pgw);
}
