<?php
session_start();

// Cek apakah admin sudah login
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';

// --- LOGIKA CRUD (CREATE, READ, UPDATE, DELETE) ---
$pesan = '';
$type = ''; 
$data_edit = null;

// 1. DELETE
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    if(mysqli_query($koneksi, "DELETE FROM balita WHERE id = $id")) {
        header("Location: dashboard.php?status=deleted");
    }
    exit;
}

// 2. CREATE & UPDATE
if (isset($_POST['simpan_data'])) {
    $id = $_POST['id'];
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $umur = intval($_POST['umur']);
    $berat = floatval($_POST['berat']);
    $tinggi = floatval($_POST['tinggi']);
    
    // Logika Status Gizi Otomatis
    $status = ($berat < 10) ? 'Kurang' : 'Baik';

    if (empty($id)) {
        // Create
        $sql = "INSERT INTO balita (nama, umur_bulan, berat_badan, tinggi_badan, status_gizi) 
                VALUES ('$nama', '$umur', '$berat', '$tinggi', '$status')";
        $msg = "Ditambahkan";
    } else {
        // Update
        $sql = "UPDATE balita SET nama='$nama', umur_bulan='$umur', berat_badan='$berat', 
                tinggi_badan='$tinggi', status_gizi='$status' WHERE id='$id'";
        $msg = "Diupdate";
    }

    if (mysqli_query($koneksi, $sql)) {
        header("Location: dashboard.php?status=saved&msg=$msg");
    } else {
        header("Location: dashboard.php?status=error");
    }
    exit;
}

// Cek Status untuk Notifikasi Toast
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'saved') {
        $pesan = "Data berhasil " . ($_GET['msg'] ?? 'disimpan');
        $type = 'success';
    } elseif ($_GET['status'] == 'deleted') {
        $pesan = "Data berhasil dihapus";
        $type = 'success';
    } else {
        $pesan = "Terjadi kesalahan sistem";
        $type = 'error';
    }
}

// Ambil Data untuk Mode Edit
if (isset($_GET['edit'])) {
    $id_edit = intval($_GET['edit']);
    $res = mysqli_query($koneksi, "SELECT * FROM balita WHERE id = $id_edit");
    $data_edit = mysqli_fetch_assoc($res);
}

// Statistik Dashboard
$total_balita = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as t FROM balita"))['t'];
$gizi_kurang = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as t FROM balita WHERE status_gizi='Kurang'"))['t'];

// Data untuk Grafik (5 Terakhir)
$chart_labels = []; $chart_data = [];
$grafik = mysqli_query($koneksi, "SELECT nama, berat_badan FROM balita ORDER BY id DESC LIMIT 5");
while($row = mysqli_fetch_assoc($grafik)) {
    $chart_labels[] = $row['nama'];
    $chart_data[] = $row['berat_badan'];
}

// Ambil nama user dari session
$username_session = $_SESSION['username'] ?? 'Admin';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Posyandu Pro</title>
    <!-- Gunakan style.css Anda atau inline style berikut untuk demo -->
    <link rel="stylesheet" href="style.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        /* Inline CSS dasar jika style.css belum ada */
        :root { --primary: #ff477e; --secondary: #2c3e50; --bg: #f4f6f9; }
        body { margin: 0; font-family: 'Segoe UI', sans-serif; background: var(--bg); display: flex; height: 100vh; overflow: hidden; }
        .sidebar { width: 250px; background: white; padding: 20px; display: flex; flex-direction: column; border-right: 1px solid #eee; }
        .brand { font-size: 1.5rem; font-weight: bold; color: var(--primary); margin-bottom: 30px; display: flex; align-items: center; gap: 10px; }
        .menu-link { display: flex; align-items: center; gap: 10px; padding: 12px; color: #666; text-decoration: none; border-radius: 8px; margin-bottom: 5px; transition: 0.3s; }
        .menu-link:hover, .menu-link.active { background: #fff0f5; color: var(--primary); }
        .logout { color: #dc3545; }
        
        .main-content { flex: 1; padding: 30px; overflow-y: auto; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .text-muted { color: #888; font-size: 0.9rem; }
        
        .dashboard-grid { display: grid; grid-template-columns: 1fr 2fr; gap: 20px; }
        .stats-card { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: relative; overflow: hidden; color: white; }
        .stats-card.pink { background: linear-gradient(45deg, #ff477e, #ff7eb3); }
        .stats-card.orange { background: linear-gradient(45deg, #ffa502, #ffcc00); }
        .stats-card h3 { margin: 0; font-size: 0.9rem; opacity: 0.9; }
        .stats-card h2 { margin: 10px 0 0; font-size: 2rem; }
        .stats-card i { position: absolute; right: 20px; bottom: 20px; font-size: 3rem; opacity: 0.2; }

        .card { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .table-responsive { overflow-x: auto; }
        .custom-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .custom-table th, .custom-table td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        .badge { padding: 5px 10px; border-radius: 20px; font-size: 0.8rem; font-weight: bold; }
        .badge-baik { background: #d4edda; color: #155724; }
        .badge-kurang { background: #f8d7da; color: #721c24; }
        
        .btn-icon { padding: 5px 10px; border-radius: 5px; text-decoration: none; color: white; margin-right: 5px; }
        .edit { background: #ffc107; }
        .delete { background: #dc3545; }
        
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); justify-content: center; align-items: center; z-index: 1000; }
        .modal-content { background: white; padding: 30px; border-radius: 10px; width: 400px; position: relative; }
        .close-btn { position: absolute; right: 20px; top: 15px; cursor: pointer; font-size: 1.5rem; }
        .form-group { margin-bottom: 15px; }
        .form-control { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .btn-submit { background: var(--primary); color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; width: 100%; font-weight: bold; }
        .row-form { display: flex; gap: 10px; }
        
        .toast { position: fixed; top: 20px; right: 20px; padding: 15px 25px; border-radius: 5px; color: white; z-index: 2000; animation: slideIn 0.5s; }
        .success { background: #28a745; }
        .error { background: #dc3545; }
        @keyframes slideIn { from { transform: translateX(100%); } to { transform: translateX(0); } }
    </style>
</head>
<body class="dashboard-container">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="brand"><i class="fas fa-heartbeat"></i> <span>E-Posyandu</span></div>
        <nav>
            <a href="dashboard.php" class="menu-link active"><i class="fas fa-home"></i> <span>Dashboard</span></a>
            <a href="Laporan.php" class="menu-link"><i class="fas fa-file-alt"></i> <span>Cetak Laporan</span></a>
            <a href="logout.php" class="menu-link logout"><i class="fas fa-sign-out-alt"></i> <span>Keluar</span></a>
        </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">
        
        <!-- Header & Actions -->
        <div class="top-bar">
            <div>
                <h2 style="font-size: 1.8rem; font-weight: 700;">Dashboard Kader</h2>
                <p class="text-muted">Halo, <strong><?php echo htmlspecialchars($username_session); ?></strong>! Pantau tumbuh kembang balita secara real-time.</p>
            </div>
            <div class="top-actions">
                <button class="btn-submit" style="width: auto;" onclick="openModal()">
                    <i class="fas fa-plus"></i> Input Data
                </button>
            </div>
        </div>

        <?php if($pesan): ?>
        <div class="toast <?php echo $type; ?>">
            <i class="fas <?php echo $type=='success'?'fa-check-circle':'fa-times-circle'; ?>"></i>
            <span><?php echo $pesan; ?></span>
        </div>
        <script>setTimeout(() => document.querySelector('.toast').remove(), 3000);</script>
        <?php endif; ?>

        <!-- DASHBOARD GRID LAYOUT -->
        <div class="dashboard-grid">
            
            <!-- KOLOM KIRI: Stats & Grafik -->
            <div class="left-column">
                <div class="stats-card pink">
                    <h3>Total Balita</h3>
                    <h2><?php echo $total_balita; ?></h2>
                    <i class="fas fa-users"></i>
                </div>
                <div class="stats-card orange">
                    <h3>Gizi Kurang</h3>
                    <h2><?php echo $gizi_kurang; ?></h2>
                    <i class="fas fa-exclamation-triangle"></i>
                </div>

                <!-- Grafik Chart.js -->
                <div class="card chart-card">
                    <h3>Tren Berat Badan (Terbaru)</h3>
                    <canvas id="myChart"></canvas>
                </div>
            </div>

            <!-- KOLOM KANAN: Tabel Data -->
            <div class="right-column">
                <div class="card table-card">
                    <div class="table-header" style="display:flex; justify-content:space-between; align-items:center;">
                        <h3>Data Balita Terdaftar</h3>
                        <input type="text" id="searchInput" onkeyup="searchTable()" placeholder="Cari nama..." style="padding: 8px; border:1px solid #ddd; border-radius: 5px;">
                    </div>
                    
                    <div class="table-responsive">
                        <table class="custom-table" id="dataTable">
                            <thead>
                                <tr>
                                    <th>Nama Balita</th>
                                    <th>Umur</th>
                                    <th>Berat (Kg)</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $data = mysqli_query($koneksi, "SELECT * FROM balita ORDER BY id DESC");
                                while($d = mysqli_fetch_assoc($data)):
                                ?>
                                <tr>
                                    <td><strong><?php echo $d['nama']; ?></strong></td>
                                    <td><?php echo $d['umur_bulan']; ?> bln</td>
                                    <td><?php echo $d['berat_badan']; ?></td>
                                    <td>
                                        <span class="badge <?php echo $d['status_gizi']=='Baik'?'badge-baik':'badge-kurang'; ?>">
                                            <?php echo $d['status_gizi']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="?edit=<?php echo $d['id']; ?>" class="btn-icon edit" onclick="openModal()"><i class="fas fa-edit"></i></a>
                                        <a href="?hapus=<?php echo $d['id']; ?>" class="btn-icon delete" onclick="return confirm('Yakin ingin menghapus?')"><i class="fas fa-trash"></i></a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- MODAL FORM (POPUP) -->
    <div id="formModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="closeModal()">&times;</span>
            <h3 class="modal-title">
                <i class="fas fa-user-plus" style="color:var(--primary)"></i> <?php echo $data_edit ? 'Edit Data Balita' : 'Tambah Data Baru'; ?>
            </h3>
            <form method="POST" action="">
                <input type="hidden" name="id" value="<?php echo $data_edit ? $data_edit['id'] : ''; ?>">
                
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" required placeholder="Masukkan nama balita" value="<?php echo $data_edit ? $data_edit['nama'] : ''; ?>">
                </div>
                
                <div class="row-form">
                    <div class="form-group">
                        <label>Umur (Bulan)</label>
                        <input type="number" name="umur" class="form-control" required placeholder="Contoh: 24" value="<?php echo $data_edit ? $data_edit['umur_bulan'] : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Berat (Kg)</label>
                        <input type="number" step="0.1" name="berat" class="form-control" required placeholder="0.0" value="<?php echo $data_edit ? $data_edit['berat_badan'] : ''; ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label>Tinggi Badan (cm)</label>
                    <input type="number" step="0.1" name="tinggi" class="form-control" required placeholder="0.0" value="<?php echo $data_edit ? $data_edit['tinggi_badan'] : ''; ?>">
                </div>

                <button type="submit" name="simpan_data" class="btn-submit">Simpan Data</button>
            </form>
        </div>
    </div>

    <!-- JAVASCRIPT LOGIC -->
    <script>
        const modal = document.getElementById('formModal');
        function openModal() { modal.style.display = 'flex'; }
        function closeModal() { modal.style.display = 'none'; }
        
        <?php if($data_edit) echo "window.onload = openModal;"; ?>

        function searchTable() {
            let input = document.getElementById("searchInput").value.toUpperCase();
            let table = document.getElementById("dataTable");
            let tr = table.getElementsByTagName("tr");
            for (let i = 1; i < tr.length; i++) {
                let td = tr[i].getElementsByTagName("td")[0];
                if (td) {
                    let txtValue = td.textContent || td.innerText;
                    tr[i].style.display = txtValue.toUpperCase().indexOf(input) > -1 ? "" : "none";
                }
            }
        }

        const ctx = document.getElementById('myChart');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode(array_reverse($chart_labels)); ?>,
                datasets: [{
                    label: 'Berat Badan (Kg)',
                    data: <?php echo json_encode(array_reverse($chart_data)); ?>,
                    borderColor: '#ff477e',
                    backgroundColor: 'rgba(255, 71, 126, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: { responsive: true, plugins: { legend: { display: false } } }
        });
    </script>
</body>
</html>