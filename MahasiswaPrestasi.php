<?php
// File: MahasiswaPrestasi.php

class MahasiswaPrestasi extends Mahasiswa {
    protected $namaInstansiBeasiswa;
    protected $minimalIpkSyarat;

    public function __construct($id_mahasiswa, $nama_mahasiswa, $nim, $semester, $tarifUktNominal, $namaInstansiBeasiswa, $minimalIpkSyarat) {
        parent::__construct($id_mahasiswa, $nama_mahasiswa, $nim, $semester, $tarifUktNominal);
        $this->namaInstansiBeasiswa = $namaInstansiBeasiswa;
        $this->minimalIpkSyarat = $minimalIpkSyarat;
    }

    // [TAHAP 5] Overriding: Bayar 25% dari UKT
    public function hitungTagihanSemester() {
        return $this->tarifUktNominal * 0.25;
    }

    public function tampilkanSpesifikasiAkademik() {
        echo "Instansi Pemberi Beasiswa: " . $this->namaInstansiBeasiswa . " | Syarat Minimal IPK: " . $this->minimalIpkSyarat;
    }

    public function AmbilDataPrestasiByInstansi($dbConnection, $namaInstansi) {
        $sql = "SELECT id_mahasiswa, nama_mahasiswa, nim, nama_instansi_beasiswa, minimal_ipk_syarat 
                FROM tabel_mahasiswa WHERE jenis_pembayaran = 'prestasi' AND nama_instansi_beasiswa LIKE ?";
        $stmt = $dbConnection->prepare($sql);
        $keyword = "%" . $namaInstansi . "%";
        $stmt->bind_param("s", $keyword);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}
?>
