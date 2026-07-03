<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Posyandu Sejahtera - Sehat Bersama</title>
    <!-- Icon & Font -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* Reset & Base Styles */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background-color: #f9f9f9; color: #333; }
        
        /* Navbar */
        header { background: #fff; box-shadow: 0 2px 10px rgba(0,0,0,0.1); position: sticky; top: 0; z-index: 999; }
        .container-nav { max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; padding: 15px 20px; }
        .logo { font-size: 24px; font-weight: 700; color: #78df7d; display: flex; align-items: center; gap: 10px; }
        .nav-links { list-style: none; display: flex; gap: 20px; }
        .nav-links a { text-decoration: none; color: #555; font-weight: 500; transition: 0.3s; }
        .nav-links a:hover { color: #78df7d; }
        .btn-login { background: #78df7d; color: white; padding: 8px 20px; border-radius: 20px; text-decoration: none; font-weight: 600; transition: 0.3s; }
        .btn-login:hover { background: #e05585; }

        /* Hero Section */
        .hero { padding: 80px 20px; background: linear-gradient(135deg, #fff0f5 0%, #fff 100%); }
        .container-hero { max-width: 1200px; margin: 0 auto; display: flex; align-items: center; gap: 50px; flex-wrap: wrap; }
        .hero-text { flex: 1; }
        .hero-text h1 { font-size: 48px; line-height: 1.2; margin-bottom: 20px; color: #2c3e50; }
        .text-pink { color: #78df7d; }
        .hero-buttons { margin-top: 30px; display: flex; gap: 15px; }
        .btn-primary { background: #78df7d; color: white; padding: 12px 30px; border-radius: 30px; text-decoration: none; font-weight: 600; transition: 0.3s; }
        .btn-secondary { border: 2px solid #78df7d; color: #78df7d; padding: 10px 28px; border-radius: 30px; text-decoration: none; font-weight: 600; transition: 0.3s; }
        .hero-image img { max-width: 100%; height: auto; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.1); }

        /* Section General */
        .section-header { text-align: center; margin-bottom: 50px; }
        .section-header h2 { font-size: 32px; color: #2c3e50; margin-bottom: 10px; }
        .container-section { max-width: 1200px; margin: 0 auto; padding: 80px 20px; }

        /* JADWAL SECTION (Updated) */
        .slider-wrapper { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; }
        
        .card-jadwal {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            position: relative;
            overflow: hidden;
            cursor: pointer; /* Indikasi bisa diklik */
            transition: all 0.3s ease;
            border: 1px solid #eee;
        }

        .card-jadwal:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(255, 107, 157, 0.15);
            border-color: #78df7d;
        }

        .date-badge {
            background: #78df7d;
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 700;
            display: inline-block;
            margin-bottom: 20px;
        }

        .card-jadwal h3 { font-size: 20px; margin-bottom: 15px; color: #333; }
        .card-jadwal p { color: #666; font-size: 14px; margin-bottom: 8px; display: flex; align-items: center; gap: 10px; }
        .card-jadwal i { color: #78df7d; width: 20px; }

        /* LAYANAN SECTION */
        .grid-layanan { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; }
        .card-layanan {
            background: white;
            padding: 40px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            cursor: pointer;
            transition: 0.3s;
        }
        .card-layanan:hover { transform: translateY(-10px); }
        .icon-box { font-size: 40px; color: #78df7d; margin-bottom: 20px; }

        /* MODAL STYLES */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            animation: fadeIn 0.3s ease;
            backdrop-filter: blur(5px);
        }

        .modal-content {
            background-color: #fff;
            margin: 5% auto;
            padding: 40px;
            border-radius: 20px;
            width: 90%;
            max-width: 600px;
            position: relative;
            animation: slideDown 0.4s ease;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);
        }

        .close-btn {
            position: absolute;
            right: 25px;
            top: 20px;
            font-size: 28px;
            font-weight: bold;
            color: #999;
            cursor: pointer;
            transition: color 0.3s;
        }
        .close-btn:hover { color: #78df7d; }

        .modal-icon { font-size: 50px; color: #78df7d; margin-bottom: 20px; text-align: center; }
        .modal-title { font-size: 26px; font-weight: 700; color: #333; margin-bottom: 15px; text-align: center; }
        .modal-description { font-size: 16px; line-height: 1.6; color: #666; margin-bottom: 25px; text-align: center; }
        
        .modal-details {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
        }
        
        .detail-item {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 10px;
            color: #555;
        }
        .detail-item i { color: #78df7d; font-size: 18px; }

        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes slideDown { from { opacity: 0; transform: translateY(-50px); } to { opacity: 1; transform: translateY(0); } }

        /* Footer */
        footer { background: #2c3e50; color: white; padding: 60px 20px 20px; }
        .container-footer { max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 40px; }
        .footer-col h3 { margin-bottom: 20px; color: #78df7d; }
        .footer-col p { margin-bottom: 10px; color: #bdc3c7; }
        .social-icons a { color: white; margin-right: 15px; text-decoration: none; }
        .copyright { text-align: center; margin-top: 50px; padding-top: 20px; border-top: 1px solid #34495e; color: #7f8c8d; }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <header>
        <nav class="container-nav">
            <div class="logo"><i class="fas fa-heartbeat"></i> POSYANDU SEJAHTERA</div>
            <ul class="nav-links">
                <li><a href="#beranda">Beranda</a></li>
                <li><a href="#jadwal">Jadwal</a></li>
                <li><a href="#layanan">Layanan</a></li>
            </ul>
            <a href="dashboard.php" class="btn-login">Input Data</a>
        </nav>
    </header>

    <!-- HERO SECTION -->
    <section id="beranda" class="hero">
        <div class="container-hero">
            <div class="hero-text">
                <h1>Mewujudkan Generasi <span class="text-pink">Sehat & Cerdas</span></h1>
                <p>Pusat layanan kesehatan terpadu untuk ibu dan anak. Pantau tumbuh kembang buah hati Anda secara rutin dan mudah.</p>
                <div class="hero-buttons">
                    <a href="#jadwal" class="btn-primary">Lihat Jadwal</a>
                    <a href="#layanan" class="btn-secondary">Pelajari Layanan</a>
                </div>
            </div>
            <div class="hero-image">
                <img src="images.JPG" alt="Ilustrasi Kesehatan" class="gambar">
            </div>
        </div>
    </section>

    <!-- SLIDER JADWAL (INTERAKTIF) -->
    <section id="jadwal" class="section-jadwal">
        <div class="container-section">
            <div class="section-header">
                <h2><i class="far fa-calendar-alt"></i> Jadwal Kegiatan</h2>
                <p>Klik pada kartu untuk melihat detail kegiatan</p>
            </div>
            
            <div class="slider-wrapper">
                <!-- Card 1 -->
                <div class="card-jadwal" onclick="openJadwalModal('imunisasi')">
                    <div class="date-badge">25 MEI</div>
                    <h3>Imunisasi Bayi</h3>
                    <p><i class="fas fa-clock"></i> 08.00 - 11.00 WIB</p>
                    <p><i class="fas fa-map-marker-alt"></i> Aula RW 05</p>
                </div>
                <!-- Card 2 -->
                <div class="card-jadwal" onclick="openJadwalModal('timbang')">
                    <div class="date-badge">27 MEI</div>
                    <h3>Penimbangan Balita</h3>
                    <p><i class="fas fa-clock"></i> 09.00 - 12.00 WIB</p>
                    <p><i class="fas fa-map-marker-alt"></i> Balai Warga</p>
                </div>
                <!-- Card 3 -->
                <div class="card-jadwal" onclick="openJadwalModal('senam')">
                    <div class="date-badge">29 MEI</div>
                    <h3>setiap hari minggu pagi jm 07</h3>
                    <p><i class="fas fa-clock"></i> 07.00 - 08.30 WIB</p>
                    <p><i class="fas fa-map-marker-alt"></i> Lapangan RT 02</p>
                    <p><i class="fas fa-map-fa-clock"></i> setiap hari sabtu jam 06 pagi                </div>
                <!-- Card 4 -->
                <div class="card-jadwal" onclick="openJadwalModal('gizi')">
                    <div class="date-badge">30 MEI</div>
                    <h3>Penyuluhan Gizi</h3>
                    <p><i class="fas fa-clock"></i> 10.00 - Selesai</p>
                    <p><i class="fas fa-map-marker-alt"></i> Posyandu Melati</p>
                </div>
            </div>
        </div>
    </section>

    <!-- LAYANAN SECTION -->
    <section id="layanan" class="section-layanan">
        <div class="container-section">
            <div class="section-header">
                <h2>Layanan Kami</h2>
                <p>Klik pada layanan untuk melihat detail lengkap</p>
            </div>
            
            <div class="grid-layanan">
                <div class="card-layanan" onclick="openModal('anak')">
                    <div class="icon-box"><i class="fas fa-baby"></i></div>
                    <h3>Kesehatan Anak</h3>
                    <p>Imunisasi, penimbangan, dan pemantauan tumbuh kembang rutin.</p>
                </div>
                
                <div class="card-layanan" onclick="openModal('ibu')">
                    <div class="icon-box"><i class="fas fa-female"></i></div>
                    <h3>Kesehatan Ibu</h3>
                    <p>Pemeriksaan kehamilan, konsultasi menyusui, dan KB.</p>
                </div>
                
                <div class="card-layanan" onclick="openModal('gizi')">
                    <div class="icon-box"><i class="fas fa-carrot"></i></div>
                    <h3>Gizi & Makanan</h3>
                    <p>Edukasi MPASI, pembagian vitamin A, dan konsultasi gizi.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- MODAL POPUP UMUM (LAYANAN) -->
    <div id="serviceModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="closeModal()">&times;</span>
            <div id="modalIcon" class="modal-icon"></div>
            <h2 id="modalTitle" class="modal-title"></h2>
            <p id="modalDescription" class="modal-description"></p>
            <ul id="modalFeatures" class="modal-features" style="list-style: none; padding: 0;"></ul>
        </div>
    </div>

    <!-- MODAL POPUP KHUSUS JADWAL -->
    <div id="jadwalModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="closeJadwalModal()">&times;</span>
            <div id="jadwalModalIcon" class="modal-icon"></div>
            <h2 id="jadwalModalTitle" class="modal-title"></h2>
            
            <div class="modal-details">
                <div class="detail-item">
                    <i class="fas fa-calendar-day"></i>
                    <span id="jadwalDate"></span>
                </div>
                <div class="detail-item">
                    <i class="fas fa-clock"></i>
                    <span id="jadwalTime"></span>
                </div>
                <div class="detail-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <span id="jadwalLocation"></span>
                </div>
            </div>

            <p id="jadwalDesc" class="modal-description"></p>
        </div>
    </div>

    <!-- FOOTER -->
    <footer>
        <div class="container-footer">
            <div class="footer-col">
                <h3>Posyandu Anggrek</h3>
                <p>Melayani dengan hati untuk masyarakat yang lebih sehat.</p>
            </div>
            <div class="footer-col">
                <h3>Kontak</h3>
                <p><i class="fas fa-map-marker-alt"></i> Kotakan Tengah Rw 05, Situbondo</p>
                <p><i class="fas fa-phone"></i> +62 838-9344-0987</p>
            </div>
            <div class="footer-col">
                <h3>Sosial Media</h3>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook"></i> Posyandu Anggrek</a><br><br>
                    <a href="#"><i class="fab fa-instagram"></i> Posyandu Anggrek Kotakan</a><br><br>
                    <a href="https://api.whatsapp.com/send/?phone=%2B6283892440987"><i class="fab fa-whatsapp"></i> 083892440987</a>
                </div>
            </div>
        </div>
        <div class="copyright">
            &copy; 2026 Posyandu Anggrek. All rights reserved.
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        // --- DATA LAYANAN ---
        const serviceData = {
            anak: {
                icon: '<i class="fas fa-baby"></i>',
                title: 'Kesehatan Anak',
                description: 'Layanan kesehatan komprehensif untuk bayi dan balita.',
                features: ['Imunisasi lengkap', 'Penimbangan rutin', 'Vitamin A']
            },
            ibu: {
                icon: '<i class="fas fa-female"></i>',
                title: 'Kesehatan Ibu',
                description: 'Layanan khusus untuk ibu hamil dan menyusui.',
                features: ['Pemeriksaan kehamilan', 'Konsultasi ASI', 'KB']
            },
            gizi: {
                icon: '<i class="fas fa-carrot"></i>',
                title: 'Gizi & Makanan',
                description: 'Edukasi gizi untuk mencegah stunting.',
                features: ['Penyuluhan gizi', 'Demo MPASI', 'Tablet tambah darah']
            }
        };

        // --- DATA JADWAL ---
        const jadwalData = {
            imunisasi: {
                icon: '<i class="fas fa-syringe"></i>',
                title: 'Imunisasi Bayi',
                date: '25 Mei 2026',
                time: '08.00 - 11.00 WIB',
                location: 'Aula RW 05',
                desc: 'Jadwal imunisasi rutin untuk bayi usia 0-12 bulan. Harap membawa buku KIA.'
            },
            timbang: {
                icon: '<i class="fas fa-weight"></i>',
                title: 'Penimbangan Balita',
                date: '27 Mei 2026',
                time: '09.00 - 12.00 WIB',
                location: 'Balai Warga',
                desc: 'Pemantauan tumbuh kembang melalui penimbangan berat badan dan pengukuran tinggi badan.'
            },
            senam: {
                icon: '<i class="fas fa-running"></i>',
                title: 'Senam Ibu Hamil',
                date: '29 Mei 2026',
                time: '07.00 - 08.30 WIB',
                location: 'Lapangan RT 02',
                desc: 'Olahraga ringan untuk menjaga kebugaran ibu hamil dan mempersiapkan proses persalinan.'
            },
            gizi: {
                icon: '<i class="fas fa-apple-alt"></i>',
                title: 'Penyuluhan Gizi',
                date: '30 Mei 2026',
                time: '10.00 - Selesai',
                location: 'Posyandu Melati',
                desc: 'Sesi edukasi tentang pentingnya gizi seimbang bagi keluarga dan demo memasak makanan sehat.'
            }
        };

        // --- FUNGSI MODAL LAYANAN ---
        function openModal(serviceType) {
            const modal = document.getElementById('serviceModal');
            const data = serviceData[serviceType];
            document.getElementById('modalIcon').innerHTML = data.icon;
            document.getElementById('modalTitle').textContent = data.title;
            document.getElementById('modalDescription').textContent = data.description;
            
            const featuresList = document.getElementById('modalFeatures');
            featuresList.innerHTML = '';
            data.features.forEach(feature => {
                const li = document.createElement('li');
                li.innerHTML = `<i class="fas fa-check-circle" style="color:#78df7d; margin-right:10px;"></i> ${feature}`;
                li.style.padding = "8px 0";
                featuresList.appendChild(li);
            });
            
            modal.style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            document.getElementById('serviceModal').style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        // --- FUNGSI MODAL JADWAL ---
        function openJadwalModal(jadwalType) {
            const modal = document.getElementById('jadwalModal');
            const data = jadwalData[jadwalType];
            
            document.getElementById('jadwalModalIcon').innerHTML = data.icon;
            document.getElementById('jadwalModalTitle').textContent = data.title;
            document.getElementById('jadwalDate').textContent = data.date;
            document.getElementById('jadwalTime').textContent = data.time;
            document.getElementById('jadwalLocation').textContent = data.location;
            document.getElementById('jadwalDesc').textContent = data.desc;
            
            modal.style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        function closeJadwalModal() {
            document.getElementById('jadwalModal').style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        // Tutup modal jika klik di luar area konten
        window.onclick = function(event) {
            if (event.target == document.getElementById('serviceModal')) closeModal();
            if (event.target == document.getElementById('jadwalModal')) closeJadwalModal();
        }
    </script>

</body>
</html>