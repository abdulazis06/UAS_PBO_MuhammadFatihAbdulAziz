<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'koneksi.php';
require_once 'Mahasiswa.php';
require_once 'MahasiswaMandiri.php';
require_once 'MahasiswaBidikMisi.php';
require_once 'MahasiswaPrestasi.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'semua';

$sql = "SELECT * FROM tabel_mahasiswa";
$result = $conn->query($sql);

$dataMandiri = [];
$dataBidikmisi = [];
$dataPrestasi = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        if ($row['jenis_pembayaran'] == 'mandiri') {
            $dataMandiri[] = new MahasiswaMandiri($row['id_mahasiswa'], $row['nama_mahasiswa'], $row['nim'], $row['semester'], $row['tarif_ukt_nominal'], $row['golongan_ukt'], $row['nama_wali']);
        } elseif ($row['jenis_pembayaran'] == 'bidikmisi') {
            $dataBidikmisi[] = new MahasiswaBidikMisi($row['id_mahasiswa'], $row['nama_mahasiswa'], $row['nim'], $row['semester'], $row['tarif_ukt_nominal'], $row['nomor_kip_kuliah'], $row['dana_saku_subsidi']);
        } elseif ($row['jenis_pembayaran'] == 'prestasi') {
            $dataPrestasi[] = new MahasiswaPrestasi($row['id_mahasiswa'], $row['nama_mahasiswa'], $row['nim'], $row['semester'], $row['tarif_ukt_nominal'], $row['nama_instansi_beasiswa'], $row['minimal_ipk_syarat']);
        }
    }
}

function renderTable($arrayMhs, $themeClass) {
    echo "<table class='table-custom {$themeClass}'>";
    echo "<thead><tr><th>ID</th><th>Nama</th><th>NIM</th><th>Semester</th><th>Total Tagihan</th><th>Spesifikasi Detail</th></tr></thead>";
    echo "<tbody>";
    
    if (empty($arrayMhs)) {
        echo "<tr><td colspan='6' class='text-center'>Tidak ada data</td></tr>";
    } else {
        foreach ($arrayMhs as $mhs) {
            $reflector = new ReflectionClass($mhs);
            $id = $reflector->getProperty('id_mahasiswa')->getValue($mhs);
            $nama = $reflector->getProperty('nama_mahasiswa')->getValue($mhs);
            $nim = $reflector->getProperty('nim')->getValue($mhs);
            $smt = $reflector->getProperty('semester')->getValue($mhs);
            
            echo "<tr>";
            echo "<td>{$id}</td>";
            echo "<td>{$nama}</td>";
            echo "<td>{$nim}</td>";
            echo "<td>{$smt}</td>";
            echo "<td><strong>Rp " . number_format($mhs->hitungTagihanSemester(), 0, ',', '.') . "</strong></td>";
            echo "<td>"; $mhs->tampilkanSpesifikasiAkademik(); echo "</td>";
            echo "</tr>";
        }
    }
    echo "</tbody></table>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Akademik | Data Pembayaran</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; color: #1f2937; }
        
        /* Sidebar Fixed */
        .sidebar { position: fixed; top: 0; left: 0; width: 260px; height: 100vh; background-color: #111827; color: #f9fafb; display: flex; flex-direction: column; z-index: 100; }
        .sidebar-header { padding: 24px; font-size: 1.25rem; font-weight: 700; border-bottom: 1px solid #374151; letter-spacing: 0.5px;}
        .sidebar-menu { display: flex; flex-direction: column; padding: 15px 0; gap: 5px; }
        .sidebar-menu a {
            color: #d1d5db; text-decoration: none; padding: 14px 24px; font-weight: 500;
            transition: all 0.25s ease; border-left: 4px solid transparent;
        }
        .sidebar-menu a:hover { background-color: #1f2937; color: #fff; padding-left: 32px; border-left-color: #3b82f6; }
        .sidebar-menu a.active { background-color: #1f2937; color: #fff; border-left-color: #3b82f6; font-weight: 600; }
        
        /* Main Content menyesuaikan letak sidebar */
        .main-content { margin-left: 260px; padding: 40px; min-height: 100vh; }
        .page-title { font-size: 1.8rem; font-weight: 700; margin-bottom: 25px; color: #111827; }
        
        /* Table Styling */
        .table-custom { width: 100%; background: #fff; border-collapse: collapse; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06); margin-bottom: 40px; }
        .table-custom th, .table-custom td { padding: 16px; text-align: left; border-bottom: 1px solid #e5e7eb; }
        .table-custom th { font-weight: 600; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.5px; }
        .table-custom tr:last-child td { border-bottom: none; }
        .table-custom tr:hover { background-color: #f9fafb; }
        
        .theme-mandiri th { background-color: #fee2e2; color: #991b1b; }
        .theme-bidikmisi th { background-color: #dcfce7; color: #166534; }
        .theme-prestasi th { background-color: #fef3c7; color: #92400e; }
        
        .section-title { font-size: 1.2rem; font-weight: 600; margin-bottom: 15px; color: #374151;}
        .text-center { text-align: center; }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-header">
            Portal Akademik
        </div>
        <nav class="sidebar-menu">
            <a href="?page=semua" class="<?= $page == 'semua' ? 'active' : '' ?>">Semua Data</a>
            <a href="?page=mandiri" class="<?= $page == 'mandiri' ? 'active' : '' ?>">Mahasiswa Mandiri</a>
            <a href="?page=bidikmisi" class="<?= $page == 'bidikmisi' ? 'active' : '' ?>">Mahasiswa Bidikmisi</a>
            <a href="?page=prestasi" class="<?= $page == 'prestasi' ? 'active' : '' ?>">Mahasiswa Prestasi</a>
        </nav>
    </aside>

    <main class="main-content">
        <h1 class="page-title">Data Registrasi Pembayaran Kuliah</h1>

        <?php
        switch ($page) {
            case 'mandiri':
                echo "<h2 class='section-title'>Daftar Mahasiswa Mandiri</h2>";
                renderTable($dataMandiri, 'theme-mandiri');
                break;
            case 'bidikmisi':
                echo "<h2 class='section-title'>Daftar Mahasiswa Bidikmisi</h2>";
                renderTable($dataBidikmisi, 'theme-bidikmisi');
                break;
            case 'prestasi':
                echo "<h2 class='section-title'>Daftar Mahasiswa Prestasi</h2>";
                renderTable($dataPrestasi, 'theme-prestasi');
                break;
            default:
                echo "<h2 class='section-title'>Daftar Mahasiswa Mandiri</h2>";
                renderTable($dataMandiri, 'theme-mandiri');
                echo "<h2 class='section-title'>Daftar Mahasiswa Bidikmisi</h2>";
                renderTable($dataBidikmisi, 'theme-bidikmisi');
                echo "<h2 class='section-title'>Daftar Mahasiswa Prestasi</h2>";
                renderTable($dataPrestasi, 'theme-prestasi');
                break;
        }
        ?>
    </main>

</body>
</html>
