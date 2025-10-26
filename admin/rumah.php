<?php
session_start();
if(!isset($_SESSION['admin'])) header("Location: login.php");
include '../config/db.php';

// Handle DELETE
if(isset($_GET['delete'])){
  $id = $_GET['delete'];
  $foto = $conn->query("SELECT foto_rumah FROM rumah WHERE id='$id'")->fetch_assoc()['foto_rumah'];
  if($foto && file_exists("../uploads/rumah/".$foto)) unlink("../uploads/rumah/".$foto);
  $conn->query("DELETE FROM rumah WHERE id='$id'");
  header("Location: rumah.php");
  exit;
}

// Handle POST (Create)
if(isset($_POST['tambah'])){
  $cluster = $_POST['cluster_id'];
  $nama = $conn->real_escape_string($_POST['nama_rumah']);
  $tipe = $conn->real_escape_string($_POST['tipe']);
  $lb = $_POST['luas_bangunan'];
  $lt = $_POST['luas_tanah'];
  $kt = $_POST['kamar_tidur'];
  $km = $_POST['kamar_mandi'];
  $harga = $_POST['harga'];
  $status = $_POST['status'];
  
  $foto = '';
  if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0){
    $foto = time() . '_' . $_FILES['foto']['name'];
    move_uploaded_file($_FILES['foto']['tmp_name'], "../uploads/rumah/".$foto);
  }
  
  $conn->query("INSERT INTO rumah (cluster_id,nama_rumah,tipe,luas_bangunan,luas_tanah,kamar_tidur,kamar_mandi,harga,status,foto_rumah) VALUES ('$cluster','$nama','$tipe','$lb','$lt','$kt','$km','$harga','$status','$foto')");
  header("Location: rumah.php");
  exit;
}

// Handle PUT (Update)
if(isset($_POST['update'])){
  $id = $_POST['id'];
  $cluster = $_POST['cluster_id'];
  $nama = $conn->real_escape_string($_POST['nama_rumah']);
  $tipe = $conn->real_escape_string($_POST['tipe']);
  $lb = $_POST['luas_bangunan'];
  $lt = $_POST['luas_tanah'];
  $kt = $_POST['kamar_tidur'];
  $km = $_POST['kamar_mandi'];
  $harga = $_POST['harga'];
  $status = $_POST['status'];
  
  $foto_query = "";
  if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0){
    $old_foto = $conn->query("SELECT foto_rumah FROM rumah WHERE id='$id'")->fetch_assoc()['foto_rumah'];
    if($old_foto && file_exists("../uploads/rumah/".$old_foto)) unlink("../uploads/rumah/".$old_foto);
    
    $foto = time() . '_' . $_FILES['foto']['name'];
    move_uploaded_file($_FILES['foto']['tmp_name'], "../uploads/rumah/".$foto);
    $foto_query = ", foto_rumah='$foto'";
  }
  
  $conn->query("UPDATE rumah SET cluster_id='$cluster', nama_rumah='$nama', tipe='$tipe', luas_bangunan='$lb', luas_tanah='$lt', kamar_tidur='$kt', kamar_mandi='$km', harga='$harga', status='$status' $foto_query WHERE id='$id'");
  header("Location: rumah.php");
  exit;
}

// Get data for edit
$edit_data = null;
if(isset($_GET['edit'])){
  $edit_id = $_GET['edit'];
  $edit_data = $conn->query("SELECT * FROM rumah WHERE id='$edit_id'")->fetch_assoc();
}

// GET all data
$cluster = $conn->query("SELECT * FROM cluster ORDER BY nama_cluster");
$rumah = $conn->query("SELECT r.*, c.nama_cluster FROM rumah r JOIN cluster c ON r.cluster_id=c.id ORDER BY r.id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manajemen Rumah - Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root { --sidebar-width: 260px; --primary-color: #2563eb; --sidebar-bg: #1e293b; --sidebar-hover: #334155; }
    body { background: #f1f5f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    .sidebar { position: fixed; top: 0; left: 0; height: 100vh; width: var(--sidebar-width); background: var(--sidebar-bg); padding: 0; z-index: 1000; }
    .sidebar-header { padding: 25px 20px; background: linear-gradient(135deg, var(--primary-color), #1d4ed8); color: white; }
    .sidebar-header h4 { margin: 0; font-size: 1.3rem; font-weight: 600; }
    .sidebar-header small { opacity: 0.9; font-size: 0.85rem; }
    .sidebar-menu { padding: 20px 0; }
    .sidebar-menu a { display: flex; align-items: center; padding: 14px 20px; color: #cbd5e1; text-decoration: none; transition: all 0.3s; border-left: 3px solid transparent; }
    .sidebar-menu a:hover, .sidebar-menu a.active { background: var(--sidebar-hover); color: white; border-left-color: var(--primary-color); }
    .sidebar-menu a i { width: 24px; margin-right: 12px; font-size: 1.1rem; }
    .main-content { margin-left: var(--sidebar-width); padding: 0; min-height: 100vh; }
    .top-navbar { background: white; padding: 18px 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 100; }
    .top-navbar h3 { margin: 0; font-size: 1.5rem; color: #1e293b; font-weight: 600; }
    .content-area { padding: 30px; }
    .card { border: none; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
    .card-header { background: linear-gradient(135deg, #10b981, #059669); color: white; border-radius: 12px 12px 0 0 !important; padding: 20px; font-weight: 600; font-size: 1.1rem; }
    .btn-primary { background: linear-gradient(135deg, var(--primary-color), #1d4ed8); border: none; padding: 10px 24px; border-radius: 8px; font-weight: 500; }
    .btn-primary:hover { background: linear-gradient(135deg, #1d4ed8, #1e40af); transform: translateY(-2px); }
    .btn-warning { background: #f59e0b; border: none; padding: 8px 16px; border-radius: 6px; color: white; font-weight: 500; }
    .btn-danger { background: #ef4444; border: none; padding: 8px 16px; border-radius: 6px; font-weight: 500; }
    .table { background: white; border-radius: 8px; }
    .table thead { background: #f8fafc; }
    .table th { font-weight: 600; color: #1e293b; padding: 15px; border: none; }
    .table td { padding: 15px; vertical-align: middle; border-top: 1px solid #f1f5f9; }
    .form-control, .form-select { border: 2px solid #e2e8f0; border-radius: 8px; padding: 12px; }
    .form-control:focus, .form-select:focus { border-color: #10b981; box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1); }
    .form-label { font-weight: 600; color: #475569; margin-bottom: 8px; }
    .badge { padding: 8px 14px; border-radius: 6px; font-weight: 500; }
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
      <a href="rumah.php" class="active"><i class="fas fa-house"></i><span>Rumah</span></a>
      <a href="galeri.php"><i class="fas fa-images"></i><span>Galeri</span></a>
      <a href="minat.php"><i class="fas fa-users"></i><span>Minat Pembeli</span></a>
      <a href="pesan.php"><i class="fas fa-envelope"></i><span>Pesan</span></a>
      <a href="testimoni.php"><i class="fas fa-star"></i><span>Testimoni</span></a>
    </div>
  </div>

  <div class="main-content">
    <div class="top-navbar">
      <h3><i class="fas fa-house"></i> Manajemen Rumah</h3>
      <a href="dashboard.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>

    <div class="content-area">
      <div class="card mb-4">
        <div class="card-header">
          <i class="fas fa-plus-circle"></i> <?= $edit_data ? 'Edit Rumah' : 'Tambah Rumah Baru' ?>
        </div>
        <div class="card-body">
          <form method="POST" enctype="multipart/form-data">
            <?php if($edit_data): ?>
              <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
            <?php endif; ?>
            
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Cluster *</label>
                <select name="cluster_id" class="form-select" required>
                  <option value="">-- Pilih Cluster --</option>
                  <?php 
                  $cluster->data_seek(0);
                  while($c=$cluster->fetch_assoc()): 
                  ?>
                    <option value="<?= $c['id'] ?>" <?= ($edit_data && $edit_data['cluster_id']==$c['id']) ? 'selected' : '' ?>>
                      <?= $c['nama_cluster'] ?>
                    </option>
                  <?php endwhile; ?>
                </select>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Nama Rumah *</label>
                <input type="text" name="nama_rumah" class="form-control" value="<?= $edit_data['nama_rumah'] ?? '' ?>" required>
              </div>
            </div>

            <div class="row">
              <div class="col-md-4 mb-3">
                <label class="form-label">Tipe</label>
                <input type="text" name="tipe" class="form-control" value="<?= $edit_data['tipe'] ?? '' ?>" placeholder="Contoh: 36/72">
              </div>
              <div class="col-md-4 mb-3">
                <label class="form-label">Luas Bangunan (m²)</label>
                <input type="number" step="0.01" name="luas_bangunan" class="form-control" value="<?= $edit_data['luas_bangunan'] ?? '' ?>">
              </div>
              <div class="col-md-4 mb-3">
                <label class="form-label">Luas Tanah (m²)</label>
                <input type="number" step="0.01" name="luas_tanah" class="form-control" value="<?= $edit_data['luas_tanah'] ?? '' ?>">
              </div>
            </div>

            <div class="row">
              <div class="col-md-3 mb-3">
                <label class="form-label">Kamar Tidur</label>
                <input type="number" name="kamar_tidur" class="form-control" value="<?= $edit_data['kamar_tidur'] ?? '' ?>">
              </div>
              <div class="col-md-3 mb-3">
                <label class="form-label">Kamar Mandi</label>
                <input type="number" name="kamar_mandi" class="form-control" value="<?= $edit_data['kamar_mandi'] ?? '' ?>">
              </div>
              <div class="col-md-3 mb-3">
                <label class="form-label">Harga (Rp) *</label>
                <input type="number" name="harga" class="form-control" value="<?= $edit_data['harga'] ?? '' ?>" required>
              </div>
              <div class="col-md-3 mb-3">
                <label class="form-label">Status *</label>
                <select name="status" class="form-select" required>
                  <option value="tersedia" <?= ($edit_data && $edit_data['status']=='tersedia') ? 'selected' : '' ?>>Tersedia</option>
                  <option value="terjual" <?= ($edit_data && $edit_data['status']=='terjual') ? 'selected' : '' ?>>Terjual</option>
                </select>
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label">Foto Rumah <?= $edit_data ? '(Kosongkan jika tidak ingin mengubah)' : '' ?></label>
              <input type="file" name="foto" class="form-control" accept="image/*">
              <?php if($edit_data && $edit_data['foto_rumah']): ?>
                <small class="text-muted">Foto saat ini: <?= $edit_data['foto_rumah'] ?></small>
              <?php endif; ?>
            </div>
            
            <div class="d-flex gap-2">
              <button type="submit" name="<?= $edit_data ? 'update' : 'tambah' ?>" class="btn btn-primary">
                <i class="fas fa-save"></i> <?= $edit_data ? 'Update' : 'Simpan' ?>
              </button>
              <?php if($edit_data): ?>
                <a href="rumah.php" class="btn btn-secondary"><i class="fas fa-times"></i> Batal</a>
              <?php endif; ?>
            </div>
          </form>
        </div>
      </div>

      <div class="card">
        <div class="card-header">
          <i class="fas fa-list"></i> Daftar Rumah
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-hover">
              <thead>
                <tr>
                  <th width="50">No</th>
                  <th>Foto</th>
                  <th>Nama Rumah</th>
                  <th>Cluster</th>
                  <th>Tipe</th>
                  <th>Harga</th>
                  <th>Status</th>
                  <th width="180" class="text-center">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php 
                $no=1; 
                if($rumah->num_rows > 0):
                  while($r=$rumah->fetch_assoc()): 
                ?>
                  <tr>
                    <td><?= $no++ ?></td>
                    <td>
                      <?php if($r['foto_rumah']): ?>
                        <img src="../uploads/rumah/<?= $r['foto_rumah'] ?>" style="width: 80px; height: 60px; object-fit: cover; border-radius: 6px;">
                      <?php else: ?>
                        <div style="width: 80px; height: 60px; background: #e2e8f0; border-radius: 6px; display: flex; align-items: center; justify-content: center;">
                          <i class="fas fa-image text-muted"></i>
                        </div>
                      <?php endif; ?>
                    </td>
                    <td><strong><?= htmlspecialchars($r['nama_rumah']) ?></strong></td>
                    <td><?= htmlspecialchars($r['nama_cluster']) ?></td>
                    <td><?= htmlspecialchars($r['tipe']) ?></td>
                    <td><strong>Rp <?= number_format($r['harga'],0,',','.') ?></strong></td>
                    <td>
                      <?php if($r['status']=='tersedia'): ?>
                        <span class="badge bg-success">Tersedia</span>
                      <?php else: ?>
                        <span class="badge bg-danger">Terjual</span>
                      <?php endif; ?>
                    </td>
                    <td class="text-center">
                      <a href="?edit=<?= $r['id'] ?>" class="btn btn-sm btn-warning">
                        <i class="fas fa-edit"></i> Edit
                      </a>
                      <a href="?delete=<?= $r['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus rumah ini?')">
                        <i class="fas fa-trash"></i> Hapus
                      </a>
                    </td>
                  </tr>
                <?php 
                  endwhile;
                else:
                ?>
                  <tr>
                    <td colspan="8" class="text-center text-muted py-4">
                      <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                      Belum ada data rumah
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