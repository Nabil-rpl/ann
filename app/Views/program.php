<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Program Pelatihan UPT Diklat PASIM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .text-maroon {
            color: #800000 !important;
        }

        /* Header Section */
        .program-header {
            position: relative;
            padding: 3rem 0;
        }

        .program-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, #800000, #a52a2a);
            border-radius: 2px;
        }

        /* Program Cards */
        .program-card {
            border: none;
            border-radius: 1rem;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            overflow: hidden;
            height: 100%;
            background: #fff;
            position: relative;
        }

        .program-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #800000, #a52a2a);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.4s ease;
        }

        .program-card:hover::before {
            transform: scaleX(1);
        }

        .program-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 20px 40px rgba(128, 0, 0, 0.2) !important;
        }

        .card-icon {
            width: 70px;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, rgba(128, 0, 0, 0.1), rgba(165, 42, 42, 0.1));
            border-radius: 50%;
            margin: 0 auto 1.5rem;
            transition: all 0.3s ease;
        }

        .program-card:hover .card-icon {
            background: linear-gradient(135deg, #800000, #a52a2a);
            transform: rotateY(360deg) scale(1.1);
        }

        .program-card:hover .card-icon svg {
            fill: white;
        }

        .card-title {
            font-size: 1.25rem;
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 1rem;
        }

        .card-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 50px;
            height: 3px;
            background: linear-gradient(90deg, #800000, #a52a2a);
            border-radius: 2px;
        }

        /* List Styling */
        .program-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .program-list li {
            padding: 0.75rem 0 0.75rem 2rem;
            position: relative;
            color: #555;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }

        .program-list li::before {
            content: '✓';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 24px;
            height: 24px;
            background: linear-gradient(135deg, rgba(128, 0, 0, 0.1), rgba(165, 42, 42, 0.1));
            color: #800000;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 0.75rem;
            transition: all 0.3s ease;
        }

        .program-list li:hover {
            padding-left: 2.5rem;
            color: #800000;
            border-left-color: #800000;
        }

        .program-list li:hover::before {
            background: linear-gradient(135deg, #800000, #a52a2a);
            color: white;
            transform: translateY(-50%) scale(1.2);
        }

        /* Partnership Card */
        .partnership-card {
            background: linear-gradient(135deg, #800000, #a52a2a);
            color: white;
            border: none;
            border-radius: 1rem;
            transition: all 0.4s ease;
        }

        .partnership-card:hover {
            transform: translateY(-15px) scale(1.02);
            box-shadow: 0 20px 40px rgba(128, 0, 0, 0.3) !important;
        }

        .partnership-card .card-title {
            color: white;
        }

        .partnership-card .card-title::after {
            background: white;
        }

        .partnership-card p,
        .partnership-card li {
            color: rgba(255, 255, 255, 0.95);
        }

        .partnership-card .program-list li::before {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }

        .partnership-card .program-list li:hover {
            border-left-color: white;
            color: white;
        }

        .partnership-card .program-list li:hover::before {
            background: white;
            color: #800000;
        }

        /* Badge */
        .feature-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: linear-gradient(135deg, #800000, #a52a2a);
            color: white;
            padding: 0.35rem 0.75rem;
            border-radius: 2rem;
            font-size: 0.75rem;
            font-weight: 600;
            box-shadow: 0 4px 10px rgba(128, 0, 0, 0.3);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .program-card:hover {
                transform: translateY(-10px);
            }
            
            .program-header {
                padding: 2rem 0;
            }
        }

        /* Animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .program-card {
            animation: fadeInUp 0.6s ease-out;
        }

        .col-md-4:nth-child(1) .program-card {
            animation-delay: 0.1s;
        }

        .col-md-4:nth-child(2) .program-card {
            animation-delay: 0.2s;
        }

        .col-md-4:nth-child(3) .program-card {
            animation-delay: 0.3s;
        }
    </style>
</head>
<body>

<!-- PROGRAM DIKLAT PASIM -->
<section class="container my-5" id="program">
  <div class="text-center mb-5 program-header">
    <h1 class="fw-bold text-maroon mb-3">Program Pelatihan UPT Diklat PASIM</h1>
    <p class="lead text-muted px-lg-5">
      Beragam program pelatihan yang dirancang untuk meningkatkan kompetensi 
      dan daya saing peserta sesuai kebutuhan industri.
    </p>
  </div>

  <div class="row g-4">
    <!-- Program Teknologi -->
    <div class="col-md-4">
      <div class="card program-card shadow-sm">
        <span class="feature-badge">Popular</span>
        <div class="card-body text-center p-4">
          <div class="card-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="#800000" viewBox="0 0 16 16">
              <path d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m7.5-6.923c-.67.204-1.335.82-1.887 1.855q-.215.403-.395.872c.705.157 1.472.257 2.282.287zM4.249 3.539q.214-.577.481-1.078a7 7 0 0 1 .597-.933A7 7 0 0 0 3.051 3.05q.544.277 1.198.49zM3.509 7.5c.036-1.07.188-2.087.436-3.008a9 9 0 0 1-1.565-.667A6.96 6.96 0 0 0 1.018 7.5zm1.4-2.741a12.3 12.3 0 0 0-.4 2.741H7.5V5.091c-.91-.03-1.783-.145-2.591-.332M8.5 5.09V7.5h2.99a12.3 12.3 0 0 0-.399-2.741c-.808.187-1.681.301-2.591.332zM4.51 8.5c.035.987.176 1.914.399 2.741A13.6 13.6 0 0 1 7.5 10.91V8.5zm3.99 0v2.409c.91.03 1.783.145 2.591.332.223-.827.364-1.754.4-2.741zm-3.282 3.696q.18.469.395.872c.552 1.035 1.218 1.65 1.887 1.855V11.91c-.81.03-1.577.13-2.282.287zm.11 2.276a7 7 0 0 1-.598-.933 9 9 0 0 1-.481-1.079 8.4 8.4 0 0 0-1.198.49 7 7 0 0 0 2.276 1.522zm-1.383-2.964A13.4 13.4 0 0 1 3.508 8.5h-2.49a6.96 6.96 0 0 0 1.362 3.675c.47-.258.995-.482 1.565-.667m6.728 2.964a7 7 0 0 0 2.275-1.521 8.4 8.4 0 0 0-1.197-.49 9 9 0 0 1-.481 1.078 7 7 0 0 1-.597.933M8.5 11.909v3.014c.67-.204 1.335-.82 1.887-1.855q.216-.403.395-.872A12.6 12.6 0 0 0 8.5 11.91zm3.555-.401c.57.185 1.095.409 1.565.667A6.96 6.96 0 0 0 14.982 8.5h-2.49a13.4 13.4 0 0 1-.437 3.008M14.982 7.5a6.96 6.96 0 0 0-1.362-3.675c-.47.258-.995.482-1.565.667.248.92.4 1.938.437 3.008zM11.27 2.461q.266.502.482 1.078a8.4 8.4 0 0 0 1.196-.49 7 7 0 0 0-2.275-1.52c.218.283.418.597.597.932m-.488 1.343a8 8 0 0 0-.395-.872C9.835 1.897 9.17 1.282 8.5 1.077V4.09c.81-.03 1.577-.13 2.282-.287z"/>
            </svg>
          </div>
          <h5 class="text-maroon fw-bold card-title">Pelatihan Teknologi</h5>
          <ul class="program-list text-start">
            <li>Web Development (HTML, CSS, JS, PHP)</li>
            <li>Mobile Development Flutter</li>
            <li>Jaringan Komputer & Mikrotik</li>
            <li>Internet of Things (IoT)</li>
            <li>Database & SQL</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Program Profesional -->
    <div class="col-md-4">
      <div class="card program-card shadow-sm">
        <span class="feature-badge">Recommended</span>
        <div class="card-body text-center p-4">
          <div class="card-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="#800000" viewBox="0 0 16 16">
              <path d="M15 14s1 0 1-1-1-4-5-4-5 3-5 4 1 1 1 1zm-7.978-1L7 12.996c.001-.264.167-1.03.76-1.72C8.312 10.629 9.282 10 11 10c1.717 0 2.687.63 3.24 1.276.593.69.758 1.457.76 1.72l-.008.002-.014.002zM11 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4m3-2a3 3 0 1 1-6 0 3 3 0 0 1 6 0M6.936 9.28a6 6 0 0 0-1.23-.247A7 7 0 0 0 5 9c-4 0-5 3-5 4q0 1 1 1h4.216A2.24 2.24 0 0 1 5 13c0-1.01.377-2.042 1.09-2.904.243-.294.526-.569.846-.816M4.92 10A5.5 5.5 0 0 0 4 13H1c0-.26.164-1.03.76-1.724.545-.636 1.492-1.256 3.16-1.275ZM1.5 5.5a3 3 0 1 1 6 0 3 3 0 0 1-6 0m3-2a2 2 0 1 0 0 4 2 2 0 0 0 0-4"/>
            </svg>
          </div>
          <h5 class="text-maroon fw-bold card-title">Pengembangan Profesional</h5>
          <ul class="program-list text-start">
            <li>Komunikasi dan Public Speaking</li>
            <li>Kepemimpinan & Manajemen Tim</li>
            <li>Administrasi Perkantoran Modern</li>
            <li>Pelatihan Pelayanan Prima</li>
            <li>Manajemen Waktu & Produktivitas</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Program Sertifikasi -->
    <div class="col-md-4">
      <div class="card program-card shadow-sm">
        <span class="feature-badge">Certified</span>
        <div class="card-body text-center p-4">
          <div class="card-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="#800000" viewBox="0 0 16 16">
              <path d="M9.669.864 8 0 6.331.864l-1.858.282-.842 1.68-1.337 1.32L2.6 6l-.306 1.854 1.337 1.32.842 1.68 1.858.282L8 12l1.669-.864 1.858-.282.842-1.68 1.337-1.32L13.4 6l.306-1.854-1.337-1.32-.842-1.68zm1.196 1.193.684 1.365 1.086 1.072L12.387 6l.248 1.506-1.086 1.072-.684 1.365-1.51.229L8 10.874l-1.355-.702-1.51-.229-.684-1.365-1.086-1.072L3.614 6l-.25-1.506 1.087-1.072.684-1.365 1.51-.229L8 1.126l1.356.702z"/>
              <path d="M4 11.794V16l4-1 4 1v-4.206l-2.018.306L8 13.126 6.018 12.1z"/>
            </svg>
          </div>
          <h5 class="text-maroon fw-bold card-title">Program Sertifikasi</h5>
          <ul class="program-list text-start">
            <li>Sertifikasi Kompetensi IT</li>
            <li>Sertifikasi Administrasi Bisnis</li>
            <li>Sertifikasi Manajemen SDM</li>
            <li>Sertifikasi Digital Marketing</li>
            <li>Sertifikasi Software Engineering</li>
          </ul>
        </div>
      </div>
    </div>
  </div>

  <!-- Baris tambahan -->
  <div class="row g-4 mt-2">
    <!-- Workshop & Bootcamp -->
    <div class="col-md-6">
      <div class="card program-card shadow-sm">
        <span class="feature-badge">Intensive</span>
        <div class="card-body text-center p-4">
          <div class="card-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="#800000" viewBox="0 0 16 16">
              <path d="M8.211 2.047a.5.5 0 0 0-.422 0l-7.5 3.5a.5.5 0 0 0 .025.917l7.5 3a.5.5 0 0 0 .372 0L14 7.14V13a1 1 0 0 0-1 1v2h3v-2a1 1 0 0 0-1-1V6.739l.686-.275a.5.5 0 0 0 .025-.917z"/>
              <path d="M4.176 9.032a.5.5 0 0 0-.656.327l-.5 1.7a.5.5 0 0 0 .294.605l4.5 1.8a.5.5 0 0 0 .372 0l4.5-1.8a.5.5 0 0 0 .294-.605l-.5-1.7a.5.5 0 0 0-.656-.327L8 10.466z"/>
            </svg>
          </div>
          <h5 class="text-maroon fw-bold card-title">Workshop & Bootcamp</h5>
          <ul class="program-list text-start">
            <li>Bootcamp Web Developer 1 Bulan</li>
            <li>Workshop UI/UX Design</li>
            <li>Workshop Editing & Multimedia</li>
            <li>Pelatihan Dasar Komputer</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Pelatihan Industri -->
    <div class="col-md-6">
      <div class="card partnership-card shadow-sm">
        <div class="card-body text-center p-4">
          <div class="card-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="white" viewBox="0 0 16 16">
              <path d="M8.186 1.113a.5.5 0 0 0-.372 0L1.846 3.5 8 5.961 14.154 3.5zM15 4.239l-6.5 2.6v7.922l6.5-2.6V4.24zM7.5 14.762V6.838L1 4.239v7.923zM7.443.184a1.5 1.5 0 0 1 1.114 0l7.129 2.852A.5.5 0 0 1 16 3.5v8.662a1 1 0 0 1-.629.928l-7.185 2.874a.5.5 0 0 1-.372 0L.63 13.09a1 1 0 0 1-.63-.928V3.5a.5.5 0 0 1 .314-.464z"/>
            </svg>
          </div>
          <h5 class="fw-bold card-title">Kerja Sama Industri</h5>
          <p class="mb-3">
            Program pelatihan yang dirancang bersama mitra industri 
            untuk memastikan peserta siap kerja dan sesuai kebutuhan pasar.
          </p>
          <ul class="program-list text-start">
            <li>Pelatihan Magang Industri</li>
            <li>Pelatihan Berbasis Proyek</li>
            <li>Pelatihan Pengembangan Karir</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>