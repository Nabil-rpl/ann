<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran - UPT Diklat PASIM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            padding: 0;
            /* Ubah dari 2rem 0 menjadi 0 */
            margin: 0;
            /* Tambahkan ini */
        }

        .text-maroon {
            color: #800000 !important;
        }

        /* Header Section */
        .registration-header {
            text-align: center;
            margin-bottom: 3rem;
            position: relative;
            padding-top: 2rem;
        }

        .registration-header::before {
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

        .registration-header h1 {
            font-weight: 700;
            color: #800000;
            margin-bottom: 1rem;
        }

        .registration-header p {
            color: #6c757d;
            font-size: 1.1rem;
            max-width: 700px;
            margin: 0 auto;
        }

        /* Tambahkan padding ke container saja */
        .registration-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 2rem 1rem;
            /* Pindahkan padding ke sini */
        }

        /* Form Card */
        .form-daftar {
            background: #fff;
            padding: 3rem;
            border-radius: 1.5rem;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            margin-bottom: 2rem;
            animation: fadeInUp 0.6s ease-out;
        }

        /* Form Steps Progress */
        .form-steps {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3rem;
            position: relative;
        }

        .form-steps::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 0;
            right: 0;
            height: 2px;
            background: #e9ecef;
            z-index: 0;
        }

        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            z-index: 1;
            flex: 1;
        }

        .step-number {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e9ecef;
            color: #6c757d;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            margin-bottom: 0.5rem;
            transition: all 0.3s ease;
        }

        .step.active .step-number {
            background: linear-gradient(135deg, #800000, #a52a2a);
            color: white;
            transform: scale(1.15);
            box-shadow: 0 4px 15px rgba(128, 0, 0, 0.3);
        }

        .step-label {
            font-size: 0.85rem;
            color: #6c757d;
            font-weight: 500;
            text-align: center;
        }

        .step.active .step-label {
            color: #800000;
            font-weight: 600;
        }

        /* Form Groups */
        .form-section {
            margin-bottom: 2.5rem;
        }

        .section-title {
            color: #800000;
            font-weight: 700;
            font-size: 1.25rem;
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid #f0f0f0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .section-icon {
            width: 35px;
            height: 35px;
            background: linear-gradient(135deg, rgba(128, 0, 0, 0.1), rgba(165, 42, 42, 0.1));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #333;
            display: block;
        }

        .required {
            color: #dc3545;
            margin-left: 0.25rem;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 2px solid #e9ecef;
            border-radius: 0.75rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #fff;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #800000;
            box-shadow: 0 0 0 0.2rem rgba(128, 0, 0, 0.1);
            transform: translateY(-2px);
        }

        textarea {
            resize: vertical;
            min-height: 120px;
        }

        /* Radio and Checkbox Custom */
        .radio-group,
        .checkbox-group {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-top: 0.75rem;
        }

        .radio-item,
        .checkbox-item {
            position: relative;
        }

        .radio-item input,
        .checkbox-item input {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }

        .radio-label,
        .checkbox-label {
            display: flex;
            align-items: center;
            padding: 1rem;
            border: 2px solid #e9ecef;
            border-radius: 0.75rem;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #fff;
        }

        .radio-label:hover,
        .checkbox-label:hover {
            border-color: #800000;
            background: rgba(128, 0, 0, 0.02);
        }

        .radio-item input:checked~.radio-label,
        .checkbox-item input:checked~.checkbox-label {
            border-color: #800000;
            background: rgba(128, 0, 0, 0.05);
            font-weight: 600;
        }

        /* Benefits Section */
        .benefits-section {
            background: linear-gradient(135deg, #800000, #a52a2a);
            color: white;
            padding: 2rem;
            border-radius: 1rem;
            margin-bottom: 2rem;
        }

        .benefits-section h3 {
            font-weight: 700;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .benefits-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
        }

        .benefit-item {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            padding: 1rem;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 0.75rem;
            backdrop-filter: blur(10px);
        }

        .benefit-icon {
            font-size: 1.5rem;
            flex-shrink: 0;
        }

        .benefit-text {
            font-size: 0.95rem;
        }

        /* Submit Button */
        .btn-submit {
            width: 100%;
            padding: 1rem 2rem;
            background: linear-gradient(135deg, #800000, #a52a2a);
            color: #fff;
            border: none;
            border-radius: 0.75rem;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(128, 0, 0, 0.2);
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(128, 0, 0, 0.3);
            background: linear-gradient(135deg, #a52a2a, #800000);
        }

        .btn-submit:active {
            transform: translateY(-1px);
        }

        /* Info Box */
        .info-box {
            background: #e7f3ff;
            border-left: 4px solid #0066cc;
            padding: 1.25rem;
            border-radius: 0.5rem;
            margin-bottom: 2rem;
        }

        .info-box-title {
            font-weight: 700;
            color: #0066cc;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .info-box-text {
            color: #555;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        /* FAQ Section */
        .faq-section {
            background: white;
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            margin-top: 2rem;
        }

        .faq-section h3 {
            color: #800000;
            font-weight: 700;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .faq-item {
            margin-bottom: 1rem;
            border: 2px solid #f0f0f0;
            border-radius: 0.75rem;
            overflow: hidden;
        }

        .faq-question {
            padding: 1.25rem;
            background: #f8f9fa;
            cursor: pointer;
            font-weight: 600;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
        }

        .faq-question:hover {
            background: rgba(128, 0, 0, 0.05);
            color: #800000;
        }

        .faq-answer {
            padding: 0 1.25rem;
            max-height: 0;
            overflow: hidden;
            transition: all 0.3s ease;
            background: white;
        }

        .faq-item.active .faq-answer {
            padding: 1.25rem;
            max-height: 500px;
        }

        .faq-toggle {
            font-size: 1.5rem;
            transition: transform 0.3s ease;
        }

        .faq-item.active .faq-toggle {
            transform: rotate(180deg);
        }

        /* Success Modal */
        .modal-success {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 9999;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: white;
            padding: 3rem;
            border-radius: 1.5rem;
            text-align: center;
            max-width: 500px;
            animation: scaleIn 0.3s ease-out;
        }

        .modal-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }

        .modal-content h2 {
            color: #800000;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .modal-content p {
            color: #555;
            margin-bottom: 2rem;
        }

        .btn-close-modal {
            padding: 0.75rem 2rem;
            background: #800000;
            color: white;
            border: none;
            border-radius: 0.5rem;
            cursor: pointer;
            font-weight: 600;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .form-daftar {
                padding: 1.5rem;
            }

            .form-steps {
                flex-direction: column;
                gap: 1rem;
            }

            .form-steps::before {
                display: none;
            }

            .benefits-grid {
                grid-template-columns: 1fr;
            }

            .radio-group,
            .checkbox-group {
                grid-template-columns: 1fr;
            }
        }

        /* Animations */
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

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.8);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }
    </style>
</head>

<body>

    <div class="container registration-container">
        <!-- Header -->
        <div class="registration-header">
            <h1>📋 Formulir Pendaftaran Pelatihan</h1>
            <p>Silakan isi data di bawah ini untuk mendaftar program pelatihan di UPT Diklat PASIM</p>
        </div>

        <!-- Benefits Section -->
        <div class="benefits-section">
            <h3>✨ Keuntungan Bergabung</h3>
            <div class="benefits-grid">
                <div class="benefit-item">
                    <span class="benefit-icon">🎓</span>
                    <span class="benefit-text">Sertifikat Resmi</span>
                </div>
                <div class="benefit-item">
                    <span class="benefit-icon">👨‍🏫</span>
                    <span class="benefit-text">Instruktur Berpengalaman</span>
                </div>
                <div class="benefit-item">
                    <span class="benefit-icon">💼</span>
                    <span class="benefit-text">Job Connection</span>
                </div>
                <div class="benefit-item">
                    <span class="benefit-icon">🔧</span>
                    <span class="benefit-text">Praktik Langsung</span>
                </div>
            </div>
        </div>

        <!-- Form Steps -->
        <div class="form-daftar">
            <div class="form-steps">
                <div class="step active">
                    <div class="step-number">1</div>
                    <div class="step-label">Data Diri</div>
                </div>
                <div class="step">
                    <div class="step-number">2</div>
                    <div class="step-label">Pilih Program</div>
                </div>
                <div class="step">
                    <div class="step-number">3</div>
                    <div class="step-label">Konfirmasi</div>
                </div>
            </div>

            <!-- Info Box -->
            <div class="info-box">
                <div class="info-box-title">
                    <span>ℹ️</span> Informasi Penting
                </div>
                <div class="info-box-text">
                    Pastikan data yang Anda masukkan sudah benar. Tim kami akan menghubungi Anda dalam 1x24 jam setelah pendaftaran.
                </div>
            </div>

            <form id="registrationForm">
                <!-- Section 1: Data Pribadi -->
                <div class="form-section">
                    <div class="section-title">
                        <span class="section-icon">👤</span>
                        Data Pribadi
                    </div>

                    <div class="form-group">
                        <label for="nama">Nama Lengkap <span class="required">*</span></label>
                        <input type="text" id="nama" placeholder="Masukkan nama lengkap" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="email">Email <span class="required">*</span></label>
                                <input type="email" id="email" placeholder="email@example.com" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="whatsapp">Nomor WhatsApp <span class="required">*</span></label>
                                <input type="tel" id="whatsapp" placeholder="08xx-xxxx-xxxx" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="tanggal_lahir">Tanggal Lahir <span class="required">*</span></label>
                                <input type="date" id="tanggal_lahir" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="pendidikan">Pendidikan Terakhir <span class="required">*</span></label>
                                <select id="pendidikan" required>
                                    <option value="">-- Pilih Pendidikan --</option>
                                    <option value="SMA/SMK">SMA/SMK</option>
                                    <option value="D3">D3</option>
                                    <option value="S1">S1</option>
                                    <option value="S2">S2</option>
                                    <option value="S3">S3</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="alamat">Alamat Lengkap <span class="required">*</span></label>
                        <textarea id="alamat" placeholder="Masukkan alamat lengkap Anda" required></textarea>
                    </div>
                </div>

                <!-- Section 2: Pilihan Program -->
                <div class="form-section">
                    <div class="section-title">
                        <span class="section-icon">💻</span>
                        Pilihan Program Pelatihan
                    </div>

                    <div class="form-group">
                        <label for="program">Pilih Program Pelatihan <span class="required">*</span></label>
                        <select id="program" required>
                            <option value="">-- Pilih Program --</option>
                            <option value="Web Development">Web Development</option>
                            <option value="Mobile Development (Flutter)">Mobile Development (Flutter)</option>
                            <option value="Jaringan & Mikrotik">Jaringan & Mikrotik</option>
                            <option value="Internet of Things (IoT)">Internet of Things (IoT)</option>
                            <option value="UI/UX Design">UI/UX Design</option>
                            <option value="Database & SQL">Database & SQL</option>
                            <option value="Administrasi Perkantoran">Administrasi Perkantoran</option>
                            <option value="Leadership & Manajemen">Leadership & Manajemen</option>
                            <option value="Digital Marketing">Digital Marketing</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Jadwal Pelatihan <span class="required">*</span></label>
                        <div class="radio-group">
                            <div class="radio-item">
                                <input type="radio" id="weekday" name="jadwal" value="Weekday (Senin-Jumat)" required>
                                <label for="weekday" class="radio-label">
                                    📅 Weekday (Senin-Jumat)
                                </label>
                            </div>
                            <div class="radio-item">
                                <input type="radio" id="weekend" name="jadwal" value="Weekend (Sabtu-Minggu)">
                                <label for="weekend" class="radio-label">
                                    🎯 Weekend (Sabtu-Minggu)
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Metode Pembelajaran <span class="required">*</span></label>
                        <div class="radio-group">
                            <div class="radio-item">
                                <input type="radio" id="offline" name="metode" value="Offline (Tatap Muka)" required>
                                <label for="offline" class="radio-label">
                                    🏢 Offline (Tatap Muka)
                                </label>
                            </div>
                            <div class="radio-item">
                                <input type="radio" id="online" name="metode" value="Online (Live Class)">
                                <label for="online" class="radio-label">
                                    💻 Online (Live Class)
                                </label>
                            </div>
                            <div class="radio-item">
                                <input type="radio" id="hybrid" name="metode" value="Hybrid (Online & Offline)">
                                <label for="hybrid" class="radio-label">
                                    🔄 Hybrid (Online & Offline)
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 3: Informasi Tambahan -->
                <div class="form-section">
                    <div class="section-title">
                        <span class="section-icon">📝</span>
                        Informasi Tambahan
                    </div>

                    <div class="form-group">
                        <label for="pengalaman">Pengalaman di Bidang Terkait</label>
                        <select id="pengalaman">
                            <option value="">-- Pilih --</option>
                            <option value="Belum Ada">Belum Ada Pengalaman</option>
                            <option value="< 1 Tahun">Kurang dari 1 Tahun</option>
                            <option value="1-3 Tahun">1-3 Tahun</option>
                            <option value="> 3 Tahun">Lebih dari 3 Tahun</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="tujuan">Tujuan Mengikuti Pelatihan</label>
                        <textarea id="tujuan" placeholder="Ceritakan tujuan dan harapan Anda mengikuti pelatihan ini"></textarea>
                    </div>

                    <div class="form-group">
                        <label for="sumber">Dari mana Anda mengetahui program ini?</label>
                        <select id="sumber">
                            <option value="">-- Pilih --</option>
                            <option value="Instagram">Instagram</option>
                            <option value="Facebook">Facebook</option>
                            <option value="Website">Website</option>
                            <option value="Teman/Keluarga">Teman/Keluarga</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="catatan">Catatan Tambahan (Opsional)</label>
                        <textarea id="catatan" placeholder="Tambahkan catatan atau pertanyaan jika ada"></textarea>
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    🚀 Kirim Pendaftaran
                </button>
            </form>
        </div>

        <!-- FAQ Section -->
        <div class="faq-section">
            <h3>❓ Pertanyaan yang Sering Diajukan</h3>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFAQ(this)">
                    <span>Berapa lama durasi pelatihan?</span>
                    <span class="faq-toggle">▼</span>
                </div>
                <div class="faq-answer">
                    Durasi pelatihan bervariasi tergantung program yang dipilih, mulai dari 1 bulan hingga 3 bulan dengan total 48-144 jam pembelajaran.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFAQ(this)">
                    <span>Apakah ada biaya pendaftaran?</span>
                    <span class="faq-toggle">▼</span>
                </div>
                <div class="faq-answer">
                    Biaya pendaftaran akan dikonfirmasi oleh tim kami setelah Anda mendaftar. Kami juga menyediakan program beasiswa untuk peserta berprestasi.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFAQ(this)">
                    <span>Apakah mendapat sertifikat?</span>
                    <span class="faq-toggle">▼</span>
                </div>
                <div class="faq-answer">
                    Ya, setiap peserta yang menyelesaikan program akan mendapatkan sertifikat resmi dari UPT Diklat PASIM yang diakui oleh industri.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFAQ(this)">
                    <span>Kapan pelatihan dimulai?</span>
                    <span class="faq-toggle">▼</span>
                </div>
                <div class="faq-answer">
                    Pelatihan dibuka setiap bulan dengan batch baru. Jadwal pasti akan dikonfirmasi setelah pendaftaran Anda disetujui.
                </div>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div class="modal-success" id="successModal">
        <div class="modal-content">
            <div class="modal-icon">✅</div>
            <h2>Pendaftaran Berhasil!</h2>
            <p>Terima kasih telah mendaftar. Tim kami akan menghubungi Anda dalam 1x24 jam melalui WhatsApp.</p>
            <button class="btn-close-modal" onclick="closeModal()">Tutup</button>
        </div>
    </div>

    <script>
        // Form submission handler
        document.getElementById('registrationForm').addEventListener('submit', function(e) {
            e.preventDefault();

            // Get form data
            const nama = document.getElementById('nama').value;
            const email = document.getElementById('email').value;
            const whatsapp = document.getElementById('whatsapp').value;
            const tanggalLahir = document.getElementById('tanggal_lahir').value;
            const pendidikan = document.getElementById('pendidikan').value;
            const alamat = document.getElementById('alamat').value;
            const program = document.getElementById('program').value;
            const jadwal = document.querySelector('input[name="jadwal"]:checked')?.value || '';
            const metode = document.querySelector('input[name="metode"]:checked')?.value || '';
            const pengalaman = document.getElementById('pengalaman').value;
            const tujuan = document.getElementById('tujuan').value;
            const sumber = document.getElementById('sumber').value;
            const catatan = document.getElementById('catatan').value;

            // Compose WhatsApp message
            const waMessage = `*PENDAFTARAN PELATIHAN PASIM*%0A%0A` +
                `*DATA PRIBADI*%0A` +
                `Nama: ${nama}%0A` +
                `Email: ${email}%0A` +
                `WhatsApp: ${whatsapp}%0A` +
                `Tanggal Lahir: ${tanggalLahir}%0A` +
                `Pendidikan: ${pendidikan}%0A` +
                `Alamat: ${alamat}%0A%0A` +
                `*PROGRAM PILIHAN*%0A` +
                `Program: ${program}%0A` +
                `Jadwal: ${jadwal}%0A` +
                `Metode: ${metode}%0A%0A` +
                `*INFORMASI TAMBAHAN*%0A` +
                `Pengalaman: ${pengalaman}%0A` +
                `Tujuan: ${tujuan}%0A` +
                `Sumber Info: ${sumber}%0A` +
                `Catatan: ${catatan}`;

            // Show success modal
            document.getElementById('successModal').style.display = 'flex';

            // Open WhatsApp after 2 seconds
            setTimeout(() => {
                window.open(`https://wa.me/6289523774772?text=${waMessage}`, '_blank');
            }, 2000);

            // Reset form
            this.reset();
        });

        // Close modal function
        function closeModal() {
            document.getElementById('successModal').style.display = 'none';
        }

        // FAQ Toggle function
        function toggleFAQ(element) {
            const faqItem = element.parentElement;
            const isActive = faqItem.classList.contains('active');

            // Close all FAQ items
            document.querySelectorAll('.faq-item').forEach(item => {
                item.classList.remove('active');
            });

            // Open clicked item if it wasn't active
            if (!isActive) {
                faqItem.classList.add('active');
            }
        }

        // Form step animation
        const form = document.getElementById('registrationForm');
        const steps = document.querySelectorAll('.step');

        // Simulate step progression
        form.addEventListener('input', function(e) {
            const filledInputs = form.querySelectorAll('input:valid, select:valid, textarea:valid').length;
            const totalRequired = form.querySelectorAll('[required]').length;

            if (filledInputs >= totalRequired * 0.3) {
                steps[1].classList.add('active');
            }
            if (filledInputs >= totalRequired * 0.6) {
                steps[2].classList.add('active');
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>