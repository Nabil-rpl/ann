<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak - UPT Diklat PASIM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }

        .text-maroon {
            color: #800000 !important;
        }

        /* Header Section */
        .contact-header {
            position: relative;
            padding: 3rem 0 2rem;
        }

        .contact-header::before {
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

        .contact-subtitle {
            color: #6c757d;
            font-size: 1.1rem;
            margin-top: 0.5rem;
        }

        /* Contact Cards Container */
        .kontak-wrapper {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            max-width: 900px;
            margin: 3rem auto;
        }

        /* Contact Card */
        .kontak-item {
            display: flex;
            align-items: center;
            background: #fff;
            padding: 1.5rem;
            border-radius: 1rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            gap: 1.25rem;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
            cursor: pointer;
            border: 2px solid transparent;
        }

        .kontak-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background: linear-gradient(180deg, #800000, #a52a2a);
            transform: scaleY(0);
            transform-origin: bottom;
            transition: transform 0.4s ease;
        }

        .kontak-item:hover::before {
            transform: scaleY(1);
            transform-origin: top;
        }

        .kontak-item:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 30px rgba(128, 0, 0, 0.2);
            border-color: rgba(128, 0, 0, 0.1);
        }

        /* Icon Wrapper */
        .ikon-wrapper {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, rgba(128, 0, 0, 0.1), rgba(165, 42, 42, 0.1));
            border-radius: 50%;
            font-size: 28px;
            flex-shrink: 0;
            transition: all 0.4s ease;
        }

        .kontak-item:hover .ikon-wrapper {
            background: linear-gradient(135deg, #800000, #a52a2a);
            transform: rotate(360deg) scale(1.1);
        }

        .kontak-item:hover .ikon-wrapper .ikon {
            filter: brightness(0) invert(1);
        }

        /* Content */
        .kontak-content {
            flex: 1;
        }

        .kontak-item .label {
            font-weight: 700;
            font-size: 0.85rem;
            color: #800000;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: block;
            margin-bottom: 0.25rem;
        }

        .kontak-item .isi {
            font-size: 1rem;
            color: #333;
            display: block;
            font-weight: 500;
        }

        .kontak-item .copy-btn {
            opacity: 0;
            transition: opacity 0.3s ease;
            font-size: 0.75rem;
            color: #800000;
            text-decoration: none;
            margin-top: 0.25rem;
            display: inline-block;
        }

        .kontak-item:hover .copy-btn {
            opacity: 1;
        }

        /* Contact Form Section */
        .contact-form-section {
            max-width: 600px;
            margin: 4rem auto 2rem;
            background: white;
            padding: 2.5rem;
            border-radius: 1rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        .contact-form-section h3 {
            color: #800000;
            font-weight: 700;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 0.5rem;
        }

        .form-control,
        .form-select {
            border: 2px solid #e9ecef;
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #800000;
            box-shadow: 0 0 0 0.2rem rgba(128, 0, 0, 0.1);
        }

        .btn-submit {
            background: linear-gradient(135deg, #800000, #a52a2a);
            color: white;
            border: none;
            padding: 0.875rem 2.5rem;
            border-radius: 0.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            width: 100%;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(128, 0, 0, 0.3);
            background: linear-gradient(135deg, #a52a2a, #800000);
        }

        /* Map Section */
        .map-section {
            max-width: 900px;
            margin: 3rem auto;
            background: white;
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        .map-section h3 {
            color: #800000;
            font-weight: 700;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .map-container {
            width: 100%;
            height: 350px;
            border-radius: 0.75rem;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .map-container iframe {
            width: 100%;
            height: 100%;
            border: none;
        }

        /* Working Hours */
        .working-hours {
            max-width: 600px;
            margin: 3rem auto;
            background: linear-gradient(135deg, #800000, #a52a2a);
            color: white;
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: 0 4px 20px rgba(128, 0, 0, 0.2);
            text-align: center;
        }

        .working-hours h3 {
            font-weight: 700;
            margin-bottom: 1.5rem;
        }

        .hours-list {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .hours-item {
            display: flex;
            justify-content: space-between;
            padding: 0.75rem 1.5rem;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 0.5rem;
            backdrop-filter: blur(10px);
        }

        .hours-day {
            font-weight: 600;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .kontak-wrapper {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .contact-form-section,
            .map-section {
                padding: 1.5rem;
            }

            .working-hours {
                padding: 1.5rem;
            }

            .hours-item {
                padding: 0.5rem 1rem;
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

        .kontak-item {
            animation: fadeInUp 0.6s ease-out;
        }

        .kontak-item:nth-child(1) { animation-delay: 0.1s; }
        .kontak-item:nth-child(2) { animation-delay: 0.2s; }
        .kontak-item:nth-child(3) { animation-delay: 0.3s; }
        .kontak-item:nth-child(4) { animation-delay: 0.4s; }
    </style>
</head>

<body>

    <section class="container my-5">
        <!-- Header -->
        <div class="text-center contact-header">
            <h1 class="fw-bold text-maroon mb-2">Hubungi Kami</h1>
            <p class="contact-subtitle">Kami siap membantu Anda. Jangan ragu untuk menghubungi kami!</p>
        </div>

        <!-- Contact Cards -->
        <div class="kontak-wrapper">
            <div class="kontak-item" onclick="window.open('https://wa.me/6289523774772', '_blank')">
                <div class="ikon-wrapper">
                    <span class="ikon">📞</span>
                </div>
                <div class="kontak-content">
                    <span class="label">WhatsApp</span>
                    <span class="isi">0895-2377-4772</span>
                    <small class="copy-btn">Klik untuk chat →</small>
                </div>
            </div>

            <div class="kontak-item" onclick="window.open('https://instagram.com/Billlll', '_blank')">
                <div class="ikon-wrapper">
                    <span class="ikon">📸</span>
                </div>
                <div class="kontak-content">
                    <span class="label">Instagram</span>
                    <span class="isi">@Billlll</span>
                    <small class="copy-btn">Klik untuk kunjungi →</small>
                </div>
            </div>

            <div class="kontak-item" onclick="window.location.href='mailto:info@diklatpasim.ac.id'">
                <div class="ikon-wrapper">
                    <span class="ikon">📧</span>
                </div>
                <div class="kontak-content">
                    <span class="label">Email</span>
                    <span class="isi">info@diklatpasim.ac.id</span>
                    <small class="copy-btn">Klik untuk email →</small>
                </div>
            </div>

            <div class="kontak-item" onclick="window.open('https://maps.google.com/?q=Jl.+Pasim+No.+123+Bandung', '_blank')">
                <div class="ikon-wrapper">
                    <span class="ikon">📍</span>
                </div>
                <div class="kontak-content">
                    <span class="label">Alamat</span>
                    <span class="isi">Jl. Pasim No. 123, Bandung</span>
                    <small class="copy-btn">Klik untuk maps →</small>
                </div>
            </div>
        </div>

        <!-- Working Hours -->
        <div class="working-hours">
            <h3>⏰ Jam Operasional</h3>
            <div class="hours-list">
                <div class="hours-item">
                    <span class="hours-day">Senin - Jumat</span>
                    <span>08:00 - 17:00 WIB</span>
                </div>
                <div class="hours-item">
                    <span class="hours-day">Sabtu</span>
                    <span>08:00 - 14:00 WIB</span>
                </div>
                <div class="hours-item">
                    <span class="hours-day">Minggu</span>
                    <span>Tutup</span>
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="contact-form-section">
            <h3>✉️ Kirim Pesan</h3>
            <form id="contactForm">
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" id="nama" placeholder="Masukkan nama Anda" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" placeholder="email@example.com" required>
                </div>
                <div class="mb-3">
                    <label for="telepon" class="form-label">Nomor Telepon</label>
                    <input type="tel" class="form-control" id="telepon" placeholder="08xx-xxxx-xxxx" required>
                </div>
                <div class="mb-3">
                    <label for="topik" class="form-label">Topik</label>
                    <select class="form-select" id="topik" required>
                        <option value="">Pilih topik...</option>
                        <option value="informasi">Informasi Pelatihan</option>
                        <option value="pendaftaran">Pendaftaran</option>
                        <option value="sertifikasi">Sertifikasi</option>
                        <option value="kerjasama">Kerja Sama</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label for="pesan" class="form-label">Pesan</label>
                    <textarea class="form-control" id="pesan" rows="5" placeholder="Tulis pesan Anda di sini..." required></textarea>
                </div>
                <button type="submit" class="btn-submit">Kirim Pesan</button>
            </form>
        </div>

        <!-- Map Section -->
        <div class="map-section">
            <h3>📍 Lokasi Kami</h3>
            <div class="map-container">
                <!-- Ganti dengan embed Google Maps sesuai alamat -->
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.798094346537!2d107.60794!3d-6.914744!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e6398252477f%3A0x146a1f93d3e815b2!2sBandung%2C%20Jawa%20Barat!5e0!3m2!1sid!2sid!4v1234567890"
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>

    </section>

    <script>
        // Form submission handler
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const nama = document.getElementById('nama').value;
            const email = document.getElementById('email').value;
            const telepon = document.getElementById('telepon').value;
            const topik = document.getElementById('topik').value;
            const pesan = document.getElementById('pesan').value;
            
            // Compose WhatsApp message
            const waMessage = `*Pesan dari Website*%0A%0A*Nama:* ${nama}%0A*Email:* ${email}%0A*Telepon:* ${telepon}%0A*Topik:* ${topik}%0A*Pesan:*%0A${pesan}`;
            
            // Open WhatsApp
            window.open(`https://wa.me/6289523774772?text=${waMessage}`, '_blank');
            
            // Reset form
            this.reset();
            alert('Terima kasih! Anda akan diarahkan ke WhatsApp.');
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>