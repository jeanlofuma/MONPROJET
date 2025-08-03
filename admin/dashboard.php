Tableau de Bord
<?php
require_once '../auth/check_auth.php';
require_once '../config.php';

// Total patients
$total_patients = $pdo->query("SELECT COUNT(*) FROM patient")->fetchColumn();

// Total médecins
$total_medecins = $pdo->query("SELECT COUNT(*) FROM medecin")->fetchColumn();

// Total consultations
$total_consultations = $pdo->query("SELECT COUNT(*) FROM consultation")->fetchColumn();

// Total services
$total_services = $pdo->query("SELECT COUNT(*) FROM service")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Tableau de bord</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      background: #ffffff;
      color: #333;
    }
    .sidebar {
      position: fixed;
      top: 0; left: 0;
      width: 220px;
      height: 100vh;
      background: #1f2937;
      color: white;
      padding: 1rem;
    }
    .sidebar h2 {
      font-size: 1.5rem;
      margin-bottom: 2rem;
    }
    .sidebar a {
      display: block;
      color: #cbd5e0;
      padding: 0.75rem 1rem;
      text-decoration: none;
      border-radius: 5px;
      margin-bottom: 0.5rem;
    }
    .sidebar a:hover {
      background: #374151;
      color: white;
    }

    .main {
      margin-left: 220px;
      padding: 2rem;
    }
    .dashboard-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      gap: 1rem;
      margin-top: 2rem;
    }
    .card {
      background: #fff;
      padding: 1.5rem;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    .card h3 {
      font-size: 1.2rem;
      margin-bottom: 0.5rem;
    }
    .card p {
      font-size: 2rem;
      font-weight: bold;
      color: #1d4ed8;
    }
    .chart-container {
      margin-top: 3rem;
      background: #fff;
      padding: 2rem;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>

<div class="sidebar">
  <h2>🏥 Admin</h2>
  <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Tableau de bord</a>
  <a href="../patients/index.php"><i class="fas fa-user-injured"></i> Patients</a>
  <a href="../medecin/index.php"><i class="fas fa-user-md"></i> Médecins</a>
  <a href="../consultation/index.php"><i class="fas fa-calendar-check"></i> Consultations</a>
  <a href="../service/index.php"><i class="fas fa-building"></i> Services</a>
  <a href="../auth/logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
</div>

<div class="main">
  <div class="dashboard-header">
    <h1>Tableau de bord</h1>
    <p>Bienvenue, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong></p>
  </div>

  <div class="cards">
    <div class="card">
      <h3>Patients</h3>
      <p><?= $total_patients ?></p>
    </div>
    <div class="card">
      <h3>Médecins</h3>
      <p><?= $total_medecins ?></p>
    </div>
    <div class="card">
      <h3>Consultations</h3>
      <p><?= $total_consultations ?></p>
    </div>
    <div class="card">
      <h3>Services</h3>
      <p><?= $total_services ?></p>
    </div>
  </div>

  <div class="chart-container">
    <h3>Répartition des données</h3>
    <canvas id="statsChart" width="400" height="200"></canvas>
  </div>
</div>

<script>
const ctx = document.getElementById('statsChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Patients', 'Médecins', 'Consultations', 'Services'],
        datasets: [{
            label: 'Nombre total',
            data: [<?= $total_patients ?>, <?= $total_medecins ?>, <?= $total_consultations ?>, <?= $total_services ?>],
            backgroundColor: ['#1d4ed8', '#10b981', '#f59e0b', '#ef4444'],
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: { beginAtZero: true }
        }
    }
});
</script>

</body>
</html>

