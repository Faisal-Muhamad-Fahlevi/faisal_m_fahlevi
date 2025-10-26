<?php
session_start();
if(!isset($_SESSION['admin'])) header("Location: login.php");
include '../config/db.php';

// Handle DELETE
if(isset($_GET['delete'])){
  $id = $_GET['delete'];
  $conn->query("DELETE FROM minat WHERE id='$id'");
  header("Location: minat.php");
  exit;
}

$result = $conn->query("SELECT m.*, r.nama_rumah, c.nama_cluster FROM minat m 
                        JOIN rumah r ON m.rumah_id=r.id 
                        JOIN cluster c ON r.cluster_id=c.id 
                        ORDER BY m.tanggal DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Minat Pembeli - Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root { --sidebar-width: 260px; --primary-color: #2563eb; --sidebar-bg: #1e293b; --sidebar-hover: #334155; }
    body { background: #f1f5f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    .sidebar { position: fixed; top: 0; left: 0; height: 100vh; width: var(--sidebar-width); background: var(--sidebar-bg); padding: 0; z-index: 1000; }
    .sidebar-header { padding: 25px 20px; background: linear-gradient(135deg, var(--primary-color), #1d4ed8); color: white; }
    .sidebar-header h4 { margin: 0; font-size: 1.3rem; font-weight: 600; }
    .sidebar-menu { padding: 20px 0; }
    .sidebar-menu a { display: flex; align-items: center; padding: 14px 20px; color: #cbd5e1; text-decoration: none; transition: all 0.3s; border-left: 3px solid transparent; }
    .sidebar-menu a:hover, .sidebar-menu a.active { background: var(--sidebar-hover); color: white; border-left-color: var(--primary-color); }
    .sidebar-menu a i { width: 24px; margin-right: 12px; font-size: 1.1rem; }
    .main-content { margin-left: var(--sidebar-width); padding: 0; min-height: 100vh; }
    .top-navbar { background: white; padding: 18px 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 100; }
    .top-navbar h3 { margin: 0; font-size: 1.5rem; color: #1e293b; font-weight: 600; }
    .content-area { padding: 30px; }
    .card { border: none; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
    .card-header { background: linear-gradient(135deg, #8b5cf6, #7c3aed); color: white; border-radius: 12px 12px 0 0 !important; padding: 20px; font-weight: 600; font-size: 1.1rem; }
    .table { background: white; border-radius: 8px; }
    .table thead { background: #f8fafc; }
    .table th { font-weight: 600; color: #1e293b; padding: 15px; border: none; }
    .table td { padding: 15px; vertical-align: middle; border-top: 1px solid #f1f5f9; }
    .btn-success { background: #10b981; border: none; padding: 8px 16px; border-radius: 6px; }
    .btn-danger { background: #ef4444; border: none; padding: 8px 16px; border-radius: 6px; }
  </style>
</head>
<body>
  <div class="sidebar">
    <div class="sidebar-header">
      <h4><i class="fas fa-building"></i> Natera Properti</h4>
      <small>Admin Dashboard</small>
    </div>
    <div class="sidebar-menu">
      <a href="dashboard.php"><i class="fas fa-home"></i><span>Dashboard</span></a>
      <a href="cluster.php"><i class="fas fa-layer-group"></i><span>Cluster</span></a>
      <a href="rumah.php"><i class="fas fa-house"></i><span>Rumah</span></a>
      <a href="galeri.php"><i class="fas fa-images"></i><span>Galeri</span></a>
      <a href="minat.php" class="active"><i class="fas fa-users"></i><span>Minat Pembeli</span></a>
      <a href="pesan.php"><i class="fas fa-envelope"></i><span>Pesan</span></a>
      <a href="testimoni.php"><i class="fas fa-star"></i><span>Testimoni</span></a>
    </div>
  </div>

  <div class="main-content">
    <div class="top-navbar">
      <h3><i class="fas fa-users"></i> Data Minat Pembeli</h3>
      <a href="dashboard.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>

    <div class="content-area">
      <div class="card">
        <div class="card-header">
          <i class="fas fa-list"></i> Daftar Calon Pembeli
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-hover">
              <thead>
                <tr>
                  <th width="50">No</th>
                  <th>Nama</th>
                  <th>Cluster</th>
                  <th>Rumah</th>
                  <th>Telepon</th>
                  <th>Email</th>
                  <th>Catatan</th>
                  <th>Tanggal</th>
                  <th width="180" class="text-center">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php 
                $no=1; 
                if($result->num_rows > 0):
                  while($r=$result->fetch_assoc()): 
                ?>
                  <tr>
                    <td><?= $no++ ?></td>
                    <td><strong><?= htmlspecialchars($r['nama']) ?></strong></td>
                    <td><span class="badge bg-primary"><?= htmlspecialchars($r['nama_cluster']) ?></span></td>
                    <td><?= htmlspecialchars($r['nama_rumah']) ?></td>
                    <td><?= htmlspecialchars($r['telepon']) ?></td>
                    <td><?= htmlspecialchars($r['email']) ?></td>
                    <td><?= htmlspecialchars($r['catatan']) ?></td>
                    <td><small><?= date('d/m/Y H:i', strtotime($r['tanggal'])) ?></small></td>
                    <td class="text-center">
                      <a href="https://wa.me/62<?= ltrim($r['telepon'], '0') ?>?text=Halo%20<?= urlencode($r['nama']) ?>,%20terima%20kasih%20atas%20minat%20Anda!" 
                         class="btn btn-sm btn-success" target="_blank">
                        <i class="fab fa-whatsapp"></i> WA
                      </a>
                      <a href="?delete=<?= $r['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">
                        <i class="fas fa-trash"></i>
                      </a>
                    </td>
                  </tr>
                <?php 
                  endwhile;
                else:
                ?>
                  <tr>
                    <td colspan="9" class="text-center text-muted py-4">
                      <i class="fas fa-users fa-3x mb-3 d-block"></i>
                      Belum ada data calon pembeli
                    </td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>