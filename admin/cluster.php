<?php
session_start();
if(!isset($_SESSION['admin'])) header("Location: login.php");
include '../config/db.php';

// Handle DELETE
if(isset($_GET['delete'])){
  $id = $_GET['delete'];
  $foto = $conn->query("SELECT foto_utama FROM cluster WHERE id='$id'")->fetch_assoc()['foto_utama'];
  if($foto && file_exists("../uploads/cluster/".$foto)) unlink("../uploads/cluster/".$foto);
  $conn->query("DELETE FROM cluster WHERE id='$id'");
  header("Location: cluster.php");
  exit;
}

// Handle POST (Create)
if(isset($_POST['tambah'])){
  $nama = $conn->real_escape_string($_POST['nama_cluster']);
  $lokasi = $conn->real_escape_string($_POST['lokasi']);
  $deskripsi = $conn->real_escape_string($_POST['deskripsi']);
  $harga = $_POST['harga_mulai'];
  
  $foto = '';
  if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0){
    $foto = time() . '_' . $_FILES['foto']['name'];
    move_uploaded_file($_FILES['foto']['tmp_name'], "../uploads/cluster/".$foto);
  }
  
  $conn->query("INSERT INTO cluster (nama_cluster,lokasi,deskripsi,harga_mulai,foto_utama) VALUES ('$nama','$lokasi','$deskripsi','$harga','$foto')");
  header("Location: cluster.php");
  exit;
}

// Handle PUT (Update)
if(isset($_POST['update'])){
  $id = $_POST['id'];
  $nama = $conn->real_escape_string($_POST['nama_cluster']);
  $lokasi = $conn->real_escape_string($_POST['lokasi']);
  $deskripsi = $conn->real_escape_string($_POST['deskripsi']);
  $harga = $_POST['harga_mulai'];
  
  $foto_query = "";
  if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0){
    $old_foto = $conn->query("SELECT foto_utama FROM cluster WHERE id='$id'")->fetch_assoc()['foto_utama'];
    if($old_foto && file_exists("../uploads/cluster/".$old_foto)) unlink("../uploads/cluster/".$old_foto);
    
    $foto = time() . '_' . $_FILES['foto']['name'];
    move_uploaded_file($_FILES['foto']['tmp_name'], "../uploads/cluster/".$foto);
    $foto_query = ", foto_utama='$foto'";
  }
  
  $conn->query("UPDATE cluster SET nama_cluster='$nama', lokasi='$lokasi', deskripsi='$deskripsi', harga_mulai='$harga' $foto_query WHERE id='$id'");
  header("Location: cluster.php");
  exit;
}

// Get data for edit
$edit_data = null;
if(isset($_GET['edit'])){
  $edit_id = $_GET['edit'];
  $edit_data = $conn->query("SELECT * FROM cluster WHERE id='$edit_id'")->fetch_assoc();
}

// GET all data
$result = $conn->query("SELECT * FROM cluster ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manajemen Cluster - Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --sidebar-width: 260px;
      --primary-color: #2563eb;
      --sidebar-bg: #1e293b;
      --sidebar-hover: #334155;
    }
    body { background: #f1f5f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    .sidebar { position: fixed; top: 0; left: 0; height: 100vh; width: var(--sidebar-width); background: var(--sidebar-bg); padding: 0; z-index: 1000; transition: all 0.3s; }
    .sidebar-header { padding: 25px 20px; background: linear-gradient(135deg, var(--primary-color), #1d4ed8); color: white; border-bottom: 1px solid rgba(255,255,255,0.1); }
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
    .card-header { background: linear-gradient(135deg, var(--primary-color), #1d4ed8); color: white; border-radius: 12px 12px 0 0 !important; padding: 20px; font-weight: 600; font-size: 1.1rem; }
    .btn-primary { background: linear-gradient(135deg, var(--primary-color), #1d4ed8); border: none; padding: 10px 24px; border-radius: 8px; font-weight: 500; }
    .btn-primary:hover { background: linear-gradient(135deg, #1d4ed8, #1e40af); transform: translateY(-2px); box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3); }
    .btn-warning { background: #f59e0b; border: none; padding: 8px 16px; border-radius: 6px; color: white; font-weight: 500; }
    .btn-danger { background: #ef4444; border: none; padding: 8px 16px; border-radius: 6px; font-weight: 500; }
    .table { background: white; border-radius: 8px; overflow: hidden; }
    .table thead { background: #f8fafc; }
    .table th { font-weight: 600; color: #1e293b; padding: 15px; border: none; }
    .table td { padding: 15px; vertical-align: middle; border-top: 1px solid #f1f5f9; }
    .form-control, .form-select { border: 2px solid #e2e8f0; border-radius: 8px; padding: 12px; }
    .form-control:focus, .form-select:focus { border-color: var(--primary-color); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1); }
    .form-label { font-weight: 600; color: #475569; margin-bottom: 8px; }
  </style>
</head>
<body>
  <!-- Sidebar -->
  <div class="sidebar">
    <div class="sidebar-header">
      <h4><i class="fas fa-building"></i> Natera Properti</h4>
      <small>Admin Dashboard</small>
    </div>
    <div class="sidebar-menu">
      <a href="dashboard.php"><i class="fas fa-home"></i><span>Dashboard</span></a>
      <a href="cluster.php" class="active"><i class="fas fa-layer-group"></i><span>Cluster</span></a>
      <a href="rumah.php"><i class="fas fa-house"></i><span>Rumah</span></a>
      <a href="galeri.php"><i class="fas fa-images"></i><span>Galeri</span></a>
      <a href="minat.php"><i class="fas fa-users"></i><span>Minat Pembeli</span></a>
      <a href="pesan.php"><i class="fas fa-envelope"></i><span>Pesan</span></a>
      <a href="testimoni.php"><i class="fas fa-star"></i><span>Testimoni</span></a>
    </div>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <div class="top-navbar">
      <h3><i class="fas fa-layer-group"></i> Manajemen Cluster</h3>
      <a href="dashboard.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>

    <div class="content-area">
      <!-- Form Add/Edit -->
      <div class="card mb-4">
        <div class="card-header">
          <i class="fas fa-plus-circle"></i> <?= $edit_data ? 'Edit Cluster' : 'Tambah Cluster Baru' ?>
        </div>
        <div class="card-body">
          <form method="POST" enctype="multipart/form-data">
            <?php if($edit_data): ?>
              <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
            <?php endif; ?>
            
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Nama Cluster *</label>
                <input type="text" name="nama_cluster" class="form-control" value="<?= $edit_data['nama_cluster'] ?? '' ?>" required>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Lokasi</label>
                <input type="text" name="lokasi" class="form-control" value="<?= $edit_data['lokasi'] ?? '' ?>">
              </div>
            </div>
            
            <div class="mb-3">
              <label class="form-label">Deskripsi</label>
              <textarea name="deskripsi" class="form-control" rows="3"><?= $edit_data['deskripsi'] ?? '' ?></textarea>
            </div>
            
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Harga Mulai (Rp)</label>
                <input type="number" name="harga_mulai" class="form-control" value="<?= $edit_data['harga_mulai'] ?? '' ?>">
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Foto Utama <?= $edit_data ? '(Kosongkan jika tidak ingin mengubah)' : '*' ?></label>
                <input type="file" name="foto" class="form-control" accept="image/*" <?= $edit_data ? '' : 'required' ?>>
                <?php if($edit_data && $edit_data['foto_utama']): ?>
                  <small class="text-muted">Foto saat ini: <?= $edit_data['foto_utama'] ?></small>
                <?php endif; ?>
              </div>
            </div>
            
            <div class="d-flex gap-2">
              <button type="submit" name="<?= $edit_data ? 'update' : 'tambah' ?>" class="btn btn-primary">
                <i class="fas fa-save"></i> <?= $edit_data ? 'Update' : 'Simpan' ?>
              </button>
              <?php if($edit_data): ?>
                <a href="cluster.php" class="btn btn-secondary">
                  <i class="fas fa-times"></i> Batal
                </a>
              <?php endif; ?>
            </div>
          </form>
        </div>
      </div>

      <!-- Data Table -->
      <div class="card">
        <div class="card-header">
          <i class="fas fa-list"></i> Daftar Cluster
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-hover">
              <thead>
                <tr>
                  <th width="50">No</th>
                  <th>Foto</th>
                  <th>Nama Cluster</th>
                  <th>Lokasi</th>
                  <th>Harga Mulai</th>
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
                    <td>
                      <?php if($r['foto_utama']): ?>
                        <img src="../uploads/cluster/<?= $r['foto_utama'] ?>" alt="Foto" style="width: 80px; height: 60px; object-fit: cover; border-radius: 6px;">
                      <?php else: ?>
                        <div style="width: 80px; height: 60px; background: #e2e8f0; border-radius: 6px; display: flex; align-items: center; justify-content: center;">
                          <i class="fas fa-image text-muted"></i>
                        </div>
                      <?php endif; ?>
                    </td>
                    <td><strong><?= htmlspecialchars($r['nama_cluster']) ?></strong></td>
                    <td><?= htmlspecialchars($r['lokasi']) ?></td>
                    <td><strong>Rp <?= number_format($r['harga_mulai'],0,',','.') ?></strong></td>
                    <td class="text-center">
                      <a href="?edit=<?= $r['id'] ?>" class="btn btn-sm btn-warning">
                        <i class="fas fa-edit"></i> Edit
                      </a>
                      <a href="?delete=<?= $r['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus cluster ini?')">
                        <i class="fas fa-trash"></i> Hapus
                      </a>
                    </td>
                  </tr>
                <?php 
                  endwhile;
                else:
                ?>
                  <tr>
                    <td colspan="6" class="text-center text-muted py-4">
                      <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                      Belum ada data cluster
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