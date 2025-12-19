<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>PT. SAMUDERA SELANG</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="icon" type="image/png" href="logo_ss.png">

  <style>
    body {
      background: linear-gradient(135deg, #001f3f, #004080, #007bff);
      color: #ffffff;
      font-family: 'Segoe UI', sans-serif;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      text-align: center;
    }

    .card-custom {
      background-color: rgba(0, 0, 30, 0.5);
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 20px;
      padding: 40px;
      max-width: 600px;
      box-shadow: 0 0 20px rgba(0, 150, 255, 0.4);
      backdrop-filter: blur(10px);
      animation: fadeIn 1.5s ease-in-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .logo {
      width: 100px;
      height: auto;
      margin-bottom: 20px;
      filter: drop-shadow(0 0 10px rgba(0, 150, 255, 0.8));
    }

    .btn-custom {
      background: linear-gradient(90deg, #007bff, #00bfff);
      border: none;
      color: white;
      font-size: 1.1rem;
      padding: 12px 25px;
      border-radius: 30px;
      transition: all 0.3s ease;
      box-shadow: 0 0 10px rgba(0, 123, 255, 0.5);
    }

    .btn-custom:hover {
      background: linear-gradient(90deg, #00bfff, #007bff);
      box-shadow: 0 0 20px rgba(0, 150, 255, 0.8);
      transform: scale(1.05);
    }

    footer {
      position: absolute;
      bottom: 10px;
      font-size: 0.9rem;
      color: #a0c4ff;
    }
  </style>
</head>
<body>

  <div class="card-custom">
    <img src="logo_ss.png" alt="Logo PT. Samudera Selang" class="logo">
    <h1 class="fw-bold mb-3">PT. SAMUDERA SELANG</h1>
    <p class="lead mb-4">
      Link Aplikasi <strong>Point of Sale</strong> telah <span class="text-info">dialihkan ke server baru https://pos.samuderaselang.co.id</span>.<br>
      Silakan klik tombol di bawah ini untuk melanjutkan.
    </p>
    <a href="https://pos.samuderaselang.co.id" class="btn btn-custom">Buka Aplikasi</a>
  </div>

  <footer>
    &copy; 2025 PT. Samudera Selang. :: pos.samderaselang.co.id All rights reserved.
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
