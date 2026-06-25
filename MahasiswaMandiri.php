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
        return $this->tarifUktNominal;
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

// 2. Subclass MahasiswaBidikMisi
class MahasiswaBidikMisi extends Mahasiswa {
    // Properti tambahan (terenkapsulasi)
    protected $nomorKipKuliah;
    protected $danaSakuSubsidi;

    // Constructor subclass
    public function __construct($id_mahasiswa, $nama_mahasiswa, $nim, $semester, $tarifUktNominal, $nomorKipKuliah, $danaSakuSubsidi) {
        parent::__construct($id_mahasiswa, $nama_mahasiswa, $nim, $semester, $tarifUktNominal);
        $this->nomorKipKuliah = $nomorKipKuliah;
        $this->danaSakuSubsidi = $danaSakuSubsidi;
    }

    // Implementasi metode abstrak dari induk (Bidikmisi biasanya UKT 0 karena gratis)
    public function hitungTagihanSemester() {
        return 0; 
    }

    public function tampilkanSpesifikasiAkademik() {
        echo "No KIP Kuliah: " . $this->nomorKipKuliah . " | Dana Saku / Bulan: Rp" . number_format($this->danaSakuSubsidi, 0, ',', '.');
    }

    // Method berisi query SELECT-WHERE untuk mengambil data Bidikmisi berdasarkan batasan Dana Saku
    public function AmbilDataBidikmisiMinimalDanaSaku($dbConnection, $nominalMinimal) {
        $sql = "SELECT id_mahasiswa, nama_mahasiswa, nim, nomor_kip_kuliah, dana_saku_subsidi 
                FROM tabel_mahasiswa 
                WHERE jenis_pembayaran = 'bidikmisi' AND dana_saku_subsidi >= ?";
        
        $stmt = $dbConnection->prepare($sql);
        $stmt->bind_param("i", $nominalMinimal);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}

// 3. Subclass MahasiswaPrestasi
class MahasiswaPrestasi extends Mahasiswa {
    // Properti tambahan (terenkapsulasi)
    protected $namaInstansiBeasiswa;
    protected $minimalIpkSyarat;

    // Constructor subclass
    public function __construct($id_mahasiswa, $nama_mahasiswa, $nim, $semester, $tarifUktNominal, $namaInstansiBeasiswa, $minimalIpkSyarat) {
        parent::__construct($id_mahasiswa, $nama_mahasiswa, $nim, $semester, $tarifUktNominal);
        $this->namaInstansiBeasiswa = $namaInstansiBeasiswa;
        $this->minimalIpkSyarat = $minimalIpkSyarat;
    }

    // Implementasi metode abstrak dari induk
    public function hitungTagihanSemester() {
        return $this->tarifUktNominal;
    }

    public function tampilkanSpesifikasiAkademik() {
        echo "Instansi Pemberi Beasiswa: " . $this->namaInstansiBeasiswa . " | Syarat Minimal IPK: " . $this->minimalIpkSyarat;
    }

    // Method berisi query SELECT-WHERE untuk mengambil data Mahasiswa Prestasi berdasarkan Instansi
    public function AmbilDataPrestasiByInstansi($dbConnection, $namaInstansi) {
        $sql = "SELECT id_mahasiswa, nama_mahasiswa, nim, nama_instansi_beasiswa, minimal_ipk_syarat 
                FROM tabel_mahasiswa 
                WHERE jenis_pembayaran = 'prestasi' AND nama_instansi_beasiswa LIKE ?";
        
        $stmt = $dbConnection->prepare($sql);
        $keyword = "%" . $namaInstansi . "%";
        $stmt->bind_param("s", $keyword);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}

?>
