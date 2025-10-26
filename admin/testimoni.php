<?php
session_start();
if(!isset($_SESSION['admin'])) header("Location: login.php");
include '../config/db.php';

// Handle DELETE
if(isset($_GET['delete'])){
  $id = $_GET['delete'];
  $conn->query("DELETE FROM testimoni WHERE id='$id'");
  header("Location: testimoni.php");
  exit;
}

// Handle POST (Create)
if(isset($_POST['tambah'])){
  $nama = $conn->real_escape_string($_POST['nama']);
  $komentar = $conn->real_escape_string($_POST['komentar']);
  $rating = $_POST['rating'];
  
  $conn->query("INSERT INTO testimoni (nama,komentar,rating) VALUES ('$nama','$komentar','$rating')");
  header("Location: testimoni.php");
  exit;
}

// Handle PUT (Update)
if(isset($_POST['update'])){
  $id = $_POST['id'];
  $nama = $conn->real_escape_string($_POST['nama']);
  $komentar = $conn->real_escape_string($_POST['komentar']);
  $rating = $_POST['rating'];
  
  $conn->query("UPDATE testimoni SET nama='$nama', komentar='$komentar', rating='$rating' WHERE id='$id'");
  header("Location: testimoni.php");
  exit;
}

// Get data for edit
$edit_data = null;
if(isset($_GET['edit'])){
  $edit_id = $_GET['edit'];
  $edit_data = $conn->query("SELECT * FROM testimoni WHERE id='$edit_id'")->fetch_assoc();
}

$testi = $conn->query("SELECT * FROM testimoni ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Testimoni Pembeli - Admin</title>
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
    .card-header { background: linear-gradient(135deg, #f59e0b, #d97706); color: white; border-radius: 12px 12px 0 0 !important; padding: 20px; font-weight: 600; font-size: 1.1rem; }
    .btn-primary { background: linear-gradient(135deg, var(--primary-color), #1d4ed8); border: none; padding: 10px 24px; border-radius: 8px; }
    .btn-warning { background: #f59e0b; border: none; padding: 8px 16px; border-radius: 6px; color: white; }
    .btn-danger { background: #ef4444; border: none; padding: 8px 16px; border-radius: 6px; }
    .table { background: white; border-radius: 8px; }
    .table thead { background: #f8fafc; }
    .table th { font-weight: 600; color: #1e293b; padding: 15px; border: none; }
    .table td { padding: 15px; vertical-align: middle; border-top: 1px solid #f1f5f9; }
    .form-control, .form-select { border: 2px solid #e2e8f0; border-radius: 8px; padding: 12px; }
    .form-control:focus, .form-select:focus { border-color: #f59e0b; box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1); }
    .form-label { font-weight: 600; color: #475569; margin-bottom: 8px; }
    .rating-stars { color: #fbbf24; }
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
      <a href="minat.php"><i class="fas fa-users"></i><span>Minat Pembeli</span></a>
      <a href="pesan.php"><i class="fas fa-envelope"></i><span>Pesan</span></a>
      <a href="testimoni.php" class="active"><i class="fas fa-star"></i><span>Testimoni</span></a>
    </div>
  </div>

  <div class="main-content">
    <div class="top-navbar">
      <h3><i class="fas fa-star"></i> Testimoni Pembeli</h3>
      <a href="dashboard.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>

    <div class="content-area">
      <div class="card mb-4">
        <div class="card-header">
          <i class="fas fa-plus-circle"></i> <?= $edit_data ? 'Edit Testimoni' : 'Tambah Testimoni Baru' ?>
        </div>
        <div class="card-body">
          <form method="POST">
            <?php if($edit_data): ?>
              <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
            <?php endif; ?>
            
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Nama Pembeli *</label>
                <input type="text" name="nama" class="form-control" value="<?= $edit_data['nama'] ?? '' ?>" required>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Rating (1-5) *</label>
                <select name="rating" class="form-select" required>
                  <option value="">-- Pilih Rating --</option>
                  <?php for($i=1; $i<=5; $i++): ?>
                    <option value="<?= $i ?>" <?= ($edit_data && $edit_data['rating']==$i) ? 'selected' : '' ?>>
                      <?= $i ?> Bintang
                    </option>
                  <?php endfor; ?>
                </select>
              </div>
            </div>
            
            <div class="mb-3">
              <label class="form-label">Komentar *</label>
              <textarea name="komentar" class="form-control" rows="4" required><?= $edit_data['komentar'] ?? '' ?></textarea>
            </div>
            
            <div class="d-flex gap-2">
              <button type="submit" name="<?= $edit_data ? 'update' : 'tambah' ?>" class="btn btn-primary">
                <i class="fas fa-save"></i> <?= $edit_data ? 'Update' : 'Simpan' ?>
              </button>
              <?php if($edit_data): ?>
                <a href="testimoni.php" class="btn btn-secondary">
                  <i class="fas fa-times"></i> Batal
                </a>
              <?php endif; ?>
            </div>
          </form>
        </div>
      </div>

      <div class="card">
        <div class="card-header">
          <i class="fas fa-list"></i> Daftar Testimoni
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-hover">
              <thead>
                <tr>
                  <th width="50">No</th>
                  <th>Nama</th>
                  <th>Komentar</th>
                  <th width="150">Rating</th>
                  <th width="180" class="text-center">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php 
                $no=1; 
                if($testi->num_rows > 0):
                  while($r=$testi->fetch_assoc()): 
                ?>
                  <tr>
                    <td><?= $no++ ?></td>
                    <td><strong><?= htmlspecialchars($r['nama']) ?></strong></td>
                    <td><?= htmlspecialchars($r['komentar']) ?></td>
                    <td>
                      <span class="rating-stars">
                        <?php for($i=1; $i<=5; $i++): ?>
                          <?php if($i <= $r['rating']): ?>
                            <i class="fas fa-star"></i>
                          <?php else: ?>
                            <i class="far fa-star"></i>
                          <?php endif; ?>
                        <?php endfor; ?>
                      </span>
                    </td>
                    <td class="text-center">
                      <a href="?edit=<?= $r['id'] ?>" class="btn btn-sm btn-warning">
                        <i class="fas fa-edit"></i> Edit
                      </a>
                      <a href="?delete=<?= $r['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus testimoni ini?')">
                        <i class="fas fa-trash"></i> Hapus
                      </a>
                    </td>
                  </tr>
                <?php 
                  endwhile;
                else:
                ?>
                  <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                      <i class="fas fa-star fa-3x mb-3 d-block"></i>
                      Belum ada testimoni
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