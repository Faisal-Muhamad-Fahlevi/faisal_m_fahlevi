<?php
session_start();
if(!isset($_SESSION['admin'])) header("Location: login.php");
include '../config/db.php';

// Handle DELETE
if(isset($_GET['delete'])){
  $id = $_GET['delete'];
  $file = $conn->query("SELECT file FROM galeri WHERE id='$id'")->fetch_assoc()['file'];
  if($file && file_exists("../uploads/cluster/".$file)) unlink("../uploads/cluster/".$file);
  $conn->query("DELETE FROM galeri WHERE id='$id'");
  header("Location: galeri.php");
  exit;
}

// Handle POST (Create)
if(isset($_POST['tambah'])){
  $cluster = $_POST['cluster_id'];
  
  if(isset($_FILES['file']) && $_FILES['file']['error'] == 0){
    $file = time() . '_' . $_FILES['file']['name'];
    move_uploaded_file($_FILES['file']['tmp_name'], "../uploads/cluster/".$file);
    $conn->query("INSERT INTO galeri (cluster_id,file) VALUES ('$cluster','$file')");
  }
  header("Location: galeri.php");
  exit;
}

$cluster = $conn->query("SELECT * FROM cluster ORDER BY nama_cluster");
$galeri = $conn->query("SELECT g.*, c.nama_cluster FROM galeri g JOIN cluster c ON g.cluster_id=c.id ORDER BY g.id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manajemen Galeri - Admin</title>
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
    .btn-primary { background: linear-gradient(135deg, var(--primary-color), #1d4ed8); border: none; padding: 10px 24px; border-radius: 8px; }
    .form-control, .form-select { border: 2px solid #e2e8f0; border-radius: 8px; padding: 12px; }
    .form-label { font-weight: 600; color: #475569; margin-bottom: 8px; }
    .gallery-item { position: relative; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1); transition: transform 0.3s; }
    .gallery-item:hover { transform: scale(1.05); }
    .gallery-item img { width: 100%; height: 200px; object-fit: cover; }
    .gallery-overlay { position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.6); display: flex; flex-direction: column; align-items: center; justify-content: center; opacity: 0; transition: opacity 0.3s; }
    .gallery-item:hover .gallery-overlay { opacity: 1; }
    .gallery-overlay p { color: white; margin: 10px 0; font-weight: 600; }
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
      <a href="galeri.php" class="active"><i class="fas fa-images"></i><span>Galeri</span></a>
      <a href="minat.php"><i class="fas fa-users"></i><span>Minat Pembeli</span></a>
      <a href="pesan.php"><i class="fas fa-envelope"></i><span>Pesan</span></a>
      <a href="testimoni.php"><i class="fas fa-star"></i><span>Testimoni</span></a>
    </div>
  </div>

  <div class="main-content">
    <div class="top-navbar">
      <h3><i class="fas fa-images"></i> Manajemen Galeri</h3>
      <a href="dashboard.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>

    <div class="content-area">
      <div class="card mb-4">
        <div class="card-header">
          <i class="fas fa-upload"></i> Upload Foto Galeri
        </div>
        <div class="card-body">
          <form method="POST" enctype="multipart/form-data">
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Cluster *</label>
                <select name="cluster_id" class="form-select" required>
                  <option value="">-- Pilih Cluster --</option>
                  <?php while($c=$cluster->fetch_assoc()): ?>
                    <option value="<?= $c['id'] ?>"><?= $c['nama_cluster'] ?></option>
                  <?php endwhile; ?>
                </select>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">File Gambar *</label>
                <input type="file" name="file" class="form-control" accept="image/*" required>
              </div>
            </div>
            <button type="submit" name="tambah" class="btn btn-primary">
              <i class="fas fa-upload"></i> Upload
            </button>
          </form>
        </div>
      </div>

      <div class="card">
        <div class="card-header">
          <i class="fas fa-images"></i> Galeri Foto
        </div>
        <div class="card-body">
          <div class="row g-4">
            <?php 
            if($galeri->num_rows > 0):
              while($g=$galeri->fetch_assoc()): 
            ?>
              <div class="col-md-3">
                <div class="gallery-item">
                  <img src="../uploads/cluster/<?= $g['file'] ?>" alt="Galeri">
                  <div class="gallery-overlay">
                    <p><?= $g['nama_cluster'] ?></p>
                    <a href="?delete=<?= $g['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus foto ini?')">
                      <i class="fas fa-trash"></i> Hapus
                    </a>
                  </div>
                </div>
              </div>
            <?php 
              endwhile;
            else:
            ?>
              <div class="col-12 text-center text-muted py-5">
                <i class="fas fa-images fa-4x mb-3 d-block"></i>
                <p>Belum ada foto di galeri</p>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>