<?php
session_start();
if(!isset($_SESSION['admin'])) header("Location: login.php");
include '../config/db.php';

$jumlah_cluster = $conn->query("SELECT COUNT(*) AS total FROM cluster")->fetch_assoc()['total'];
$jumlah_rumah = $conn->query("SELECT COUNT(*) AS total FROM rumah")->fetch_assoc()['total'];
$jumlah_pesan = $conn->query("SELECT COUNT(*) AS total FROM pesan")->fetch_assoc()['total'];
$jumlah_minat = $conn->query("SELECT COUNT(*) AS total FROM minat")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - Admin Natera Properti</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --sidebar-width: 260px;
      --primary-color: #2563eb;
      --sidebar-bg: #1e293b;
      --sidebar-hover: #334155;
    }
    
    body {
      background: #f1f5f9;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    .sidebar {
      position: fixed;
      top: 0;
      left: 0;
      height: 100vh;
      width: var(--sidebar-width);
      background: var(--sidebar-bg);
      padding: 0;
      z-index: 1000;
      transition: all 0.3s;
    }
    
    .sidebar-header {
      padding: 25px 20px;
      background: linear-gradient(135deg, var(--primary-color), #1d4ed8);
      color: white;
      border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    
    .sidebar-header h4 {
      margin: 0;
      font-size: 1.3rem;
      font-weight: 600;
    }
    
    .sidebar-header small {
      opacity: 0.9;
      font-size: 0.85rem;
    }
    
    .sidebar-menu {
      padding: 20px 0;
    }
    
    .sidebar-menu a {
      display: flex;
      align-items: center;
      padding: 14px 20px;
      color: #cbd5e1;
      text-decoration: none;
      transition: all 0.3s;
      border-left: 3px solid transparent;
    }
    
    .sidebar-menu a:hover,
    .sidebar-menu a.active {
      background: var(--sidebar-hover);
      color: white;
      border-left-color: var(--primary-color);
    }
    
    .sidebar-menu a i {
      width: 24px;
      margin-right: 12px;
      font-size: 1.1rem;
    }
    
    .main-content {
      margin-left: var(--sidebar-width);
      padding: 0;
      min-height: 100vh;
    }
    
    .top-navbar {
      background: white;
      padding: 18px 30px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 100;
    }
    
    .top-navbar h3 {
      margin: 0;
      font-size: 1.5rem;
      color: #1e293b;
      font-weight: 600;
    }
    
    .user-menu {
      display: flex;
      align-items: center;
      gap: 15px;
    }
    
    .user-info {
      text-align: right;
    }
    
    .user-info strong {
      display: block;
      color: #1e293b;
      font-size: 0.95rem;
    }
    
    .user-info small {
      color: #64748b;
      font-size: 0.8rem;
    }
    
    .stats-container {
      padding: 30px;
    }
    
    .stat-card {
      background: white;
      border-radius: 12px;
      padding: 25px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.08);
      border-left: 4px solid;
      transition: transform 0.3s, box-shadow 0.3s;
    }
    
    .stat-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 5px 20px rgba(0,0,0,0.12);
    }
    
    .stat-card.blue { border-left-color: #3b82f6; }
    .stat-card.green { border-left-color: #10b981; }
    .stat-card.orange { border-left-color: #f59e0b; }
    .stat-card.purple { border-left-color: #8b5cf6; }
    
    .stat-icon {
      width: 60px;
      height: 60px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.8rem;
      margin-bottom: 15px;
    }
    
    .stat-card.blue .stat-icon {
      background: rgba(59, 130, 246, 0.1);
      color: #3b82f6;
    }
    
    .stat-card.green .stat-icon {
      background: rgba(16, 185, 129, 0.1);
      color: #10b981;
    }
    
    .stat-card.orange .stat-icon {
      background: rgba(245, 158, 11, 0.1);
      color: #f59e0b;
    }
    
    .stat-card.purple .stat-icon {
      background: rgba(139, 92, 246, 0.1);
      color: #8b5cf6;
    }
    
    .stat-card h3 {
      font-size: 2rem;
      font-weight: 700;
      margin: 0 0 5px 0;
      color: #1e293b;
    }
    
    .stat-card p {
      margin: 0;
      color: #64748b;
      font-size: 0.95rem;
      font-weight: 500;
    }
    
    .btn-logout {
      background: linear-gradient(135deg, #ef4444, #dc2626);
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 8px;
      font-weight: 500;
      transition: all 0.3s;
    }
    
    .btn-logout:hover {
      background: linear-gradient(135deg, #dc2626, #b91c1c);
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
    }
    
    @media (max-width: 768px) {
      .sidebar {
        width: 0;
        overflow: hidden;
      }
      
      .main-content {
        margin-left: 0;
      }
      
      .sidebar.active {
        width: var(--sidebar-width);
      }
    }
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
      <a href="dashboard.php" class="active">
        <i class="fas fa-home"></i>
        <span>Dashboard</span>
      </a>
      <a href="cluster.php">
        <i class="fas fa-layer-group"></i>
        <span>Cluster</span>
      </a>
      <a href="rumah.php">
        <i class="fas fa-house"></i>
        <span>Rumah</span>
      </a>
      <a href="galeri.php">
        <i class="fas fa-images"></i>
        <span>Galeri</span>
      </a>
      <a href="minat.php">
        <i class="fas fa-users"></i>
        <span>Minat Pembeli</span>
      </a>
      <a href="pesan.php">
        <i class="fas fa-envelope"></i>
        <span>Pesan</span>
      </a>
      <a href="testimoni.php">
        <i class="fas fa-star"></i>
        <span>Testimoni</span>
      </a>
    </div>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <!-- Top Navbar -->
    <div class="top-navbar">
      <h3>Dashboard</h3>
      <div class="user-menu">
        <div class="user-info">
          <strong><?= $_SESSION['admin'] ?></strong>
          <small>Administrator</small>
        </div>
        <a href="logout.php" class="btn btn-logout">
          <i class="fas fa-sign-out-alt"></i> Logout
        </a>
      </div>
    </div>

    <!-- Stats -->
    <div class="stats-container">
      <div class="row g-4">
        <div class="col-md-3">
          <div class="stat-card blue">
            <div class="stat-icon">
              <i class="fas fa-layer-group"></i>
            </div>
            <h3><?= $jumlah_cluster ?></h3>
            <p>Total Cluster</p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="stat-card green">
            <div class="stat-icon">
              <i class="fas fa-house"></i>
            </div>
            <h3><?= $jumlah_rumah ?></h3>
            <p>Total Rumah</p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="stat-card orange">
            <div class="stat-icon">
              <i class="fas fa-envelope"></i>
            </div>
            <h3><?= $jumlah_pesan ?></h3>
            <p>Pesan Masuk</p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="stat-card purple">
            <div class="stat-icon">
              <i class="fas fa-users"></i>
            </div>
            <h3><?= $jumlah_minat ?></h3>
            <p>Minat Pembeli</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>