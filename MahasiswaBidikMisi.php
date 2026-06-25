<?php
// File: MahasiswaBidikMisi.php

class MahasiswaBidikMisi extends Mahasiswa {
    protected $nomorKipKuliah;
    protected $danaSakuSubsidi;

    public function __construct($id_mahasiswa, $nama_mahasiswa, $nim, $semester, $tarifUktNominal, $nomorKipKuliah, $danaSakuSubsidi) {
        parent::__construct($id_mahasiswa, $nama_mahasiswa, $nim, $semester, $tarifUktNominal);
        $this->nomorKipKuliah = $nomorKipKuliah;
        $this->danaSakuSubsidi = $danaSakuSubsidi;
    }

    // [TAHAP 5] Overriding: Gratis (0)
    public function hitungTagihanSemester() {
        return 0; 
    }

    public function tampilkanSpesifikasiAkademik() {
        echo "No KIP Kuliah: " . $this->nomorKipKuliah . " | Dana Saku / Bulan: Rp" . number_format($this->danaSakuSubsidi, 0, ',', '.');
    }

    public function AmbilDataBidikmisiMinimalDanaSaku($dbConnection, $nominalMinimal) {
        $sql = "SELECT id_mahasiswa, nama_mahasiswa, nim, nomor_kip_kuliah, dana_saku_subsidi 
                FROM tabel_mahasiswa WHERE jenis_pembayaran = 'bidikmisi' AND dana_saku_subsidi >= ?";
        $stmt = $dbConnection->prepare($sql);
        $stmt->bind_param("i", $nominalMinimal);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}
?>
