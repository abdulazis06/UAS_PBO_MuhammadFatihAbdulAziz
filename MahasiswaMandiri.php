<?php

// 1. Subclass MahasiswaMandiri
class MahasiswaMandiri extends Mahasiswa {
    // Properti tambahan (terenkapsulasi)
    protected $golonganUkt;
    protected $namaWali;

    // Constructor subclass
    public function __construct($id_mahasiswa, $nama_mahasiswa, $nim, $semester, $tarifUktNominal, $golonganUkt, $namaWali) {
        // Memanggil constructor dari kelas induk (Mahasiswa)
        parent::__construct($id_mahasiswa, $nama_mahasiswa, $nim, $semester, $tarifUktNominal);
        $this->golonganUkt = $golonganUkt;
        $this->namaWali = $namaWali;
    }

    // Implementasi metode abstrak dari induk
    public function hitungTagihanSemester() {
        return $this->tarifUktNominal + 100000;
    }

    public function tampilkanSpesifikasiAkademik() {
        echo "Golongan UKT: " . $this->golonganUkt . " | Nama Wali: " . $this->namaWali;
    }

    // Method berisi query SELECT-WHERE untuk mengambil data Mandiri berdasarkan Golongan UKT
    public function AmbilDataMandiriByGolongan($dbConnection, $golongan) {
        $sql = "SELECT id_mahasiswa, nama_mahasiswa, nim, golongan_ukt, nama_wali 
                FROM tabel_mahasiswa 
                WHERE jenis_pembayaran = 'mandiri' AND golongan_ukt = ?";
        
        $stmt = $dbConnection->prepare($sql);
        $stmt->bind_param("i", $golongan);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}


?>
