<?php

abstract class Mahasiswa {
    // Properti terenkapsulasi (protected) sesuai kolom database
    protected $id_mahasiswa;
    protected $nama_mahasiswa;
    protected $nim;
    protected $semester;
    protected $tarifUktNominal;

    // Constructor untuk memetakan data saat objek (dari kelas anak) dibuat
    public function __construct($id_mahasiswa, $nama_mahasiswa, $nim, $semester, $tarifUktNominal) {
        $this->id_mahasiswa = $id_mahasiswa;
        $this->nama_mahasiswa = $nama_mahasiswa;
        $this->nim = $nim;
        $this->semester = $semester;
        $this->tarifUktNominal = $tarifUktNominal;
    }

    // Metode abstrak 1: Wajib diimplementasikan anak untuk menghitung tagihan
    abstract public function hitungTagihanSemester();

    // Metode abstrak 2: Wajib diimplementasikan anak untuk menampilkan info spesifik
    abstract public function tampilkanSpesifikasiAkademik();
}

?>
