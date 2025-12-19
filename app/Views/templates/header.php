<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>UPT Diklat PASIM</title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 0;
    }

    /* Navbar Styling */
    .navbar {
      background-color: #800000;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
      padding: 1rem 0;
      margin: 0; /* Tambahkan ini */
    }

    /* Hilangkan margin default dari container */
    .navbar .container {
      margin: 0 auto;
      padding: 0 15px;
    }

    .navbar-brand {
      color: #fff !important;
      font-weight: 600;
      font-size: 1.25rem;
      letter-spacing: 0.5px;
    }

    .nav-link {
      color: rgba(255, 255, 255, 0.85) !important;
      font-weight: 500;
      padding: 0.5rem 1rem !important;
      transition: all 0.3s ease;
      position: relative;
    }

    .nav-link:hover {
      color: #fff !important;
      transform: translateY(-2px);
    }

    .nav-link::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 50%;
      width: 0;
      height: 2px;
      background-color: #fff;
      transition: all 0.3s ease;
      transform: translateX(-50%);
    }

    .nav-link:hover::after {
      width: 80%;
    }

    .navbar-toggler {
      border-color: rgba(255, 255, 255, 0.5);
    }

    .navbar-toggler:focus {
      box-shadow: 0 0 0 0.2rem rgba(255, 255, 255, 0.25);
    }

    /* Footer Styling */
    footer {
      background-color: #800000;
      color: white;
      padding: 2rem 0;
      text-align: center;
      margin-top: 3rem;
      box-shadow: 0 -2px 4px rgba(0,0,0,0.1);
    }

    /* Responsive Adjustments */
    @media (max-width: 991px) {
      .navbar-nav {
        padding-top: 1rem;
      }

      .nav-link {
        padding: 0.75rem 0 !important;
      }

      .nav-link::after {
        display: none;
      }
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
      <a class="navbar-brand" href="/">
        UPT Diklat PASIM
      </a>
      
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link" href="/">Beranda</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?= base_url('ann/profile'); ?>">Profil</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?= base_url('ann/program'); ?>">Program</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?= base_url('ann/kontak'); ?>">Kontak</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?= base_url('ann/pendaftaran'); ?>">Pendaftaran</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Bootstrap 5 JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>