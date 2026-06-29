<?php
require_once 'koneksi.php';

// Fungsi cerdas memetakan taksiran harga premium berdasarkan ukuran dimensi ikan discus
function hitungHargaBerdasarkanUkuran($ukuran) {
    $clean_size = strtolower(trim($ukuran));
    if (strpos($clean_size, '5') !== false) {
        return 1250000; // 5 Inch (Indukan Besar)
    } elseif (strpos($clean_size, '4.5') !== false) {
        return 850000;  // 4.5 Inch
    } elseif (strpos($clean_size, '4') !== false) {
        return 650000;  // 4 Inch
    } elseif (strpos($clean_size, '3.5') !== false) {
        return 450000;  // 3.5 Inch
    } elseif (strpos($clean_size, '3') !== false) {
        return 300000;  // 3 Inch
    }
    return 250000; // Harga dasar
}

// Fungsi menentukan gradasi warna visual ikan berdasarkan nama varian
function dapatkanSkemaWarna($nama_varian) {
    $nama = strtolower($nama_varian);
    if (strpos($nama, 'yellow') !== false || strpos($nama, 'golden') !== false) {
        return 'linear-gradient(135deg, #FFE07D 0%, #F5AF19 100%)';
    } elseif (strpos($nama, 'red') !== false || strpos($nama, 'strawberry') !== false || strpos($nama, 'malboro') !== false) {
        return 'linear-gradient(135deg, #FF758C 0%, #FF7EB3 100%)';
    } elseif (strpos($nama, 'blue') !== false || strpos($nama, 'turquoise') !== false || strpos($nama, 'green') !== false) {
        return 'linear-gradient(135deg, #1fa2ff 0%, #12d6df 100%)';
    } elseif (strpos($nama, 'leopard') !== false || strpos($nama, 'spotted') !== false || strpos($nama, 'snake') !== false || strpos($nama, 'jaguar') !== false) {
        return 'linear-gradient(135deg, #e0c3fc 0%, #8ec5fc 100%)';
    }
    return 'linear-gradient(135deg, #fdfbf7 0%, #e1dec9 100%)'; // Default premium clean marble
}

// Mengambil seluruh data ikan yang tersedia dari database
try {
    $stmt = $pdo->query("SELECT * FROM ikan_discus WHERE stok > 0 ORDER BY id ASC");
    $daftar_discus = $stmt->fetchAll();
} catch (PDOException $e) {
    $daftar_discus = [];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teras Discus | Galeri & Budidaya Discus Premium</title>
    <link rel="shortcut icon" href="../asset/logo.png" type="image/png">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-blue: #0f2c59;
            --accent-gold: #dfa11e;
            --cream-bg: #f8fafc;
            --dark-slate: #1e293b;
        }
        
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--cream-bg);
            color: var(--dark-slate);
            overflow-x: hidden;
        }
        
        .serif-font {
            font-family: 'Playfair Display', serif;
        }

        /* Navbar Custom */
        .navbar {
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(15, 44, 89, 0.08);
            transition: all 0.3s ease;
        }

        .navbar-brand img {
            max-height: 65px;
            object-fit: contain;
        }

        /* Hero */
        .hero-section {
            background: linear-gradient(135deg, rgba(240, 246, 255, 0.95) 0%, rgba(255, 255, 255, 0.9) 100%), 
                        url('https://images.unsplash.com/photo-1544551763-46a013bb70d5?q=80&w=1920') no-repeat center center/cover;
            padding: 170px 0 110px 0;
        }

        /* Premium Dynamic Card */
        .catalog-card {
            background-color: #ffffff;
            border: 1px solid rgba(15, 44, 89, 0.05);
            border-radius: 24px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            box-shadow: 0 8px 30px rgba(15, 44, 89, 0.02);
        }

        .catalog-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(15, 44, 89, 0.08);
            border-color: rgba(223, 161, 30, 0.3);
        }

        .img-container {
            position: relative;
            height: 220px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        /* Abstract fish rendering using pure styling */
        .fish-avatar-glow {
            width: 140px;
            height: 140px;
            border-radius: 50% 50% 50% 20%;
            transform: rotate(-45deg);
            box-shadow: inset -10px -10px 25px rgba(0,0,0,0.15), 0 10px 25px rgba(0,0,0,0.05);
            position: relative;
            transition: all 0.5s ease;
        }

        .catalog-card:hover .fish-avatar-glow {
            transform: rotate(-45deg) scale(1.1);
        }

        .fish-tail {
            position: absolute;
            width: 40px;
            height: 40px;
            background: inherit;
            bottom: -15px;
            left: -15px;
            border-radius: 0% 100% 50% 100%;
            transform: rotate(45deg);
        }

        .badge-posisi {
            position: absolute;
            top: 15px;
            left: 15px;
            background-color: var(--primary-blue);
            color: #ffffff;
            font-size: 0.7rem;
            font-weight: 700;
            padding: 6px 14px;
            border-radius: 30px;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 12px rgba(15, 44, 89, 0.15);
        }

        .badge-stok {
            position: absolute;
            top: 15px;
            right: 15px;
            background-color: #e2e8f0;
            color: var(--dark-slate);
            font-size: 0.7rem;
            font-weight: 700;
            padding: 6px 14px;
            border-radius: 30px;
        }

        .badge-ukuran {
            position: absolute;
            bottom: 15px;
            right: 15px;
            background-color: var(--accent-gold);
            color: #000000;
            font-size: 0.75rem;
            font-weight: 800;
            padding: 5px 12px;
            border-radius: 8px;
        }

        .btn-gold-buy {
            background-color: var(--primary-blue);
            color: #ffffff;
            border: none;
            font-weight: 700;
            border-radius: 30px;
            transition: all 0.3s ease;
        }

        .btn-gold-buy:hover {
            background-color: var(--accent-gold);
            color: #000000;
            box-shadow: 0 8px 20px rgba(223, 161, 30, 0.25);
        }

        /* Calculator UI */
        .calc-panel {
            background-color: #ffffff;
            border-radius: 32px;
            border: 1px solid rgba(15, 44, 89, 0.05);
            box-shadow: 0 20px 50px rgba(15, 44, 89, 0.04);
        }
    </style>
</head>
<body>

    <!-- 1. NAVBAR SECTION -->
    <nav class="navbar navbar-expand-lg fixed-top py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="#home">
                <img src="Logo.png" alt="Logo Teras Discus" onerror="this.src='https://placehold.co/150x150?text=Teras+Discus'">
                <span class="serif-font fs-3 fw-bold text-blue-dark">
                    Teras<span style="color: var(--accent-gold);">Discus</span>
                </span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center gap-2">
                    <li class="nav-item"><a class="nav-link fw-bold px-3 text-dark" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link fw-bold px-3 text-dark" href="#about">Standardisasi</a></li>
                    <li class="nav-item"><a class="nav-link fw-bold px-3 text-dark" href="#katalog">Katalog Live (<?= count($daftar_discus) ?>)</a></li>
                    <li class="nav-item"><a class="nav-link fw-bold px-3 text-dark" href="#estimasi">Kalkulator Belanja</a></li>
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-outline-dark rounded-pill px-4" href="login.php">
                            <i class="fa-solid fa-user-tie me-2"></i>Admin Panel
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- 2. HERO SECTION -->
    <section id="home" class="hero-section d-flex align-items-center min-vh-100">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-7 text-center text-lg-start">
                    <div class="badge bg-warning bg-opacity-25 text-dark fw-bold px-3 py-2 rounded-pill mb-3">
                        <i class="fa-solid fa-crown me-1" style="color: var(--accent-gold);"></i> Galeri Terbesar & Terlengkap Pamulang
                    </div>
                    <h1 class="display-3 fw-bold serif-font mb-4" style="color: var(--primary-blue);">
                        Kemewahan Eksotis <br><span style="color: var(--accent-gold);">Ikan Discus</span> Genetik Juara
                    </h1>
                    <p class="lead text-secondary mb-5" style="line-height: 1.8;">
                        Selamat datang di galeri budidaya <strong>Teras Discus</strong>. Menghadirkan ragam varietas discus kualitas premium yang dipelihara secara ilmiah, steril, dan bergaransi resmi hidup sampai tujuan.
                    </p>
                    <div class="d-flex flex-column flex-sm-row justify-content-center justify-content-lg-start gap-3">
                        <a href="#katalog" class="btn btn-dark btn-lg px-5 py-3 rounded-pill shadow">
                            Lihat Katalog Stok <i class="fa-solid fa-chevron-right ms-2 fs-6"></i>
                        </a>
                        <a href="#estimasi" class="btn btn-outline-dark btn-lg px-5 py-3 rounded-pill">
                            Hitung Simulasi Harga
                        </a>
                    </div>
                </div>
                <div class="col-lg-5 text-center">
                    <div class="p-3 bg-white rounded-circle shadow-lg border border-3 d-inline-block">
                        <img src="Logo.png" alt="Teras Discus Emblem" class="img-fluid" style="max-height: 380px;" onerror="this.src='https://placehold.co/400x400?text=Logo+Teras+Discus'">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. ABOUT SECTION -->
    <section id="about" class="py-5 bg-white">
        <div class="container py-5">
            <div class="row align-items-center g-5">
                <div class="col-lg-5 text-center">
                    <img src="Logo.png" alt="Teras Discus Badge" class="img-fluid" style="max-height: 300px;" onerror="this.src='https://placehold.co/300x300?text=Logo'">
                </div>
                <div class="col-lg-7">
                    <h5 style="color: var(--accent-gold);" class="text-uppercase fw-bold mb-2">Higienitas & Kualitas</h5>
                    <h2 class="display-5 serif-font fw-bold text-dark mb-4">Sistem Budidaya Modern Terintegrasi</h2>
                    <p class="text-secondary mb-4" style="line-height: 1.8;">
                        Di <strong>Teras Discus</strong>, kelangsungan hidup dan keindahan corak ikan hias Anda adalah prioritas utama kami. Kami menerapkan filtrasi biologis berteknologi tinggi untuk menjamin air bebas dari amonia berbahaya.
                    </p>
                    <div class="row g-4">
                        <div class="col-md-6 d-flex gap-3">
                            <div class="fs-2" style="color: var(--accent-gold);"><i class="fa-solid fa-hand-holding-medical"></i></div>
                            <div>
                                <h5 class="fw-bold">Bebas Parasit 100%</h5>
                                <p class="text-muted small">Setiap spesimen melalui tahapan karantina mandiri sebelum dipasarkan secara resmi.</p>
                            </div>
                        </div>
                        <div class="col-md-6 d-flex gap-3">
                            <div class="fs-2" style="color: var(--accent-gold);"><i class="fa-solid fa-dna"></i></div>
                            <div>
                                <h5 class="fw-bold">Asli Garansi Strain</h5>
                                <p class="text-muted small">Menjaga kemurnian garis keturunan genetika ikan tanpa campuran rekayasa zat warna.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. LIVE CATALOG SECTION -->
    <section id="katalog" class="py-5">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h5 style="color: var(--accent-gold);" class="text-uppercase fw-bold mb-2">Live Stok Database</h5>
                <h2 class="display-5 serif-font fw-bold text-dark">Katalog Penjualan Premium</h2>
                <div class="mx-auto my-3" style="width: 80px; height: 3px; background-color: var(--accent-gold);"></div>
                <p class="text-muted max-w-md mx-auto">Menyajikan daftar ikan discus yang saat ini tersedia secara real-time di kolam penangkaran kami.</p>
            </div>

            <div class="row g-4">
                <?php if (!empty($daftar_discus)): ?>
                    <?php foreach ($daftar_discus as $row): 
                        $harga_ikan = hitungHargaBerdasarkanUkuran($row['ukuran']);
                        $gradient = dapatkanSkemaWarna($row['nama_varian']);
                    ?>
                        <div class="col-md-6 col-lg-3">
                            <div class="card catalog-card h-100">
                                <div class="img-container" style="background-color: #fafbfc;">
                                    <!-- Posisi Koordinat dari Database -->
                                    <span class="badge-posisi"><i class="fa-solid fa-location-crosshairs me-1"></i> <?= htmlspecialchars($row['posisi_gambar']) ?></span>
                                    <span class="badge-stok">Stok: <?= htmlspecialchars($row['stok']) ?> ekor</span>
                                    
                                    <!-- Beautiful Dynamic Render of Fish -->
                                    <div class="fish-avatar-glow" style="background: <?= $gradient ?>;">
                                        <div class="fish-tail"></div>
                                    </div>

                                    <span class="badge-ukuran"><?= htmlspecialchars($row['ukuran']) ?></span>
                                </div>
                                <div class="card-body p-4 d-flex flex-column">
                                    <span class="text-uppercase text-muted fw-bold mb-1" style="font-size: 0.7rem; letter-spacing: 1px;"><?= htmlspecialchars($row['jenis']) ?></span>
                                    <h5 class="fw-bold text-dark mb-3"><?= htmlspecialchars($row['nama_varian']) ?></h5>
                                    <div class="mt-auto pt-3 border-top border-light">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <span class="text-muted small">Taksiran Harga</span>
                                            <span class="fs-5 fw-bold text-success">Rp <?= number_format($harga_ikan, 0, ',', '.') ?></span>
                                        </div>
                                        <a href="https://wa.me/6281234567890?text=Halo%20Teras%20Discus,%20saya%20tertarik%20dengan%20<?= urlencode($row['nama_varian']) ?>%20ukuran%20<?= urlencode($row['ukuran']) ?>%20dari%20katalog." target="_blank" class="btn btn-gold-buy w-100 py-2.5">
                                            <i class="fa-brands fa-whatsapp me-2"></i>Pesan Sekarang
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center py-5">
                        <i class="fa-solid fa-fish-fins display-3 text-muted mb-3"></i>
                        <h4 class="text-secondary">Katalog Kosong</h4>
                        <p class="text-muted">Semua varietas discus saat ini sedang dalam proses perawatan berkala.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- 5. INTERACTIVE CALCULATOR SECTION -->
    <section id="estimasi" class="py-5 bg-white border-top">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="calc-panel p-4 p-md-5">
                        <div class="text-center mb-4">
                            <h5 style="color: var(--accent-gold);" class="text-uppercase fw-bold mb-2">Simulasi Belanja</h5>
                            <h3 class="serif-font fw-bold text-dark">Kalkulator Estimasi Harga Transaksi</h3>
                            <p class="text-muted small">Pilih variasi ukuran untuk menghitung biaya pesanan Anda beserta jasa kurir khusus ikan.</p>
                        </div>
                        
                        <form id="calcForm">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-secondary">Ukuran Ikan Discus</label>
                                    <select class="form-select py-2.5" id="discusSize">
                                        <option value="300000" selected>3 Inch (Rp 300.000 / ekor)</option>
                                        <option value="450000">3.5 Inch (Rp 450.000 / ekor)</option>
                                        <option value="650000">4 Inch (Rp 650.000 / ekor)</option>
                                        <option value="850000">4.5 Inch (Rp 850.000 / ekor)</option>
                                        <option value="1250000">5 Inch / Indukan (Rp 1.250.000 / ekor)</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-secondary">Jumlah Pembelian (Ekor)</label>
                                    <input type="number" class="form-control py-2.5" id="quantity" min="1" value="1">
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label fw-bold small text-secondary">Metode Pengiriman</label>
                                    <select class="form-select py-2.5" id="shipping">
                                        <option value="40000" selected>Kurir Instan Jabodetabek (Sameday / Ojek Online - Rp 40.000)</option>
                                        <option value="120000">Ekspedisi Kereta Api - Pulau Jawa (KIB / Herona - Rp 120.000)</option>
                                        <option value="250000">Kargo Udara + Surat Karantina Dinas Resmi (Luar Pulau Jawa - Rp 250.000)</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="p-3 bg-light rounded-3 mt-4 text-center">
                                <p class="text-muted mb-1 small fw-semibold text-uppercase">Total Estimasi Pembayaran</p>
                                <h3 class="fw-bold mb-0" style="color: var(--primary-blue);" id="totalEstimate">Rp 340.000</h3>
                                <span class="text-muted extra-small" style="font-size:0.75rem;">*Sudah termasuk double plastik beroksigen dan box styrofoam kemasan luar</span>
                            </div>

                            <div class="text-center mt-4">
                                <button type="button" onclick="sendToWhatsApp()" class="btn btn-gold-buy btn-lg px-5 py-3 w-100">
                                    <i class="fa-brands fa-whatsapp me-2"></i>Kirim Detail Pesanan ke WhatsApp Admin
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="py-5" style="background-color: #0c1c33; color: #cbd5e1;">
        <div class="container py-4">
            <div class="row g-5 justify-content-between">
                <div class="col-lg-5">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <img src="Logo.png" alt="Teras Discus" class="bg-white p-2 rounded-circle" style="max-height: 80px;" onerror="this.src='https://placehold.co/100x100'">
                        <span class="serif-font fs-3 fw-bold text-white">Teras<span style="color: var(--accent-gold);">Discus</span></span>
                    </div>
                    <p class="small text-secondary" style="line-height: 1.8;">
                        Pusat budidaya terpercaya ikan hias Discus kualitas dunia. Kami selalu konsisten merawat kelestarian strain genetik murni demi memuaskan hobi akuarium mewah Anda.
                    </p>
                </div>
                <div class="col-lg-5">
                    <h5 class="fw-bold text-white mb-4">Lokasi Galeri & Hubungi</h5>
                    <p class="small text-secondary mb-2"><i class="fa-solid fa-location-dot me-2 text-warning"></i> Rt 003/Rw 002 Kel Pondok Benda, Kecamatan Pamulang, Tangerang Selatan</p>
                    <p class="small text-secondary mb-2"><i class="fa-solid fa-phone me-2 text-warning"></i> +62 812-3456-7890</p>
                    <p class="small text-secondary"><i class="fa-solid fa-envelope me-2 text-warning"></i> admin@terasdiscus.com</p>
                </div>
            </div>
            <hr class="border-secondary my-4" style="opacity: 0.15;">
            <div class="text-center text-secondary small">
                <p class="mb-0">&copy; 2026 Teras Discus. Seluruh Hak Cipta Dilindungi.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const discusSize = document.getElementById('discusSize');
        const quantityInput = document.getElementById('quantity');
        const shippingSelect = document.getElementById('shipping');
        const totalEstimate = document.getElementById('totalEstimate');

        function formatRupiah(number) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(number);
        }

        function hitungTotal() {
            const hargaUnit = parseInt(discusSize.value);
            const qty = Math.max(1, parseInt(quantityInput.value) || 1);
            const biayaKirim = parseInt(shippingSelect.value);
            
            quantityInput.value = qty; 
            const total = (hargaUnit * qty) + biayaKirim;
            totalEstimate.textContent = formatRupiah(total);
        }

        discusSize.addEventListener('change', hitungTotal);
        quantityInput.addEventListener('input', hitungTotal);
        shippingSelect.addEventListener('change', hitungTotal);

        function sendToWhatsApp() {
            const selectedText = discusSize.options[discusSize.selectedIndex].text.split(' (')[0];
            const qty = quantityInput.value;
            const shippingText = shippingSelect.options[shippingSelect.selectedIndex].text.split(' (')[0];
            const finalEstimate = totalEstimate.textContent;

            const baseMessage = `Halo Teras Discus, saya tertarik membeli ikan hias discus:\n\n` +
                                `• Varian Ukuran: ${selectedText}\n` +
                                `• Jumlah Pembelian: ${qty} Ekor\n` +
                                `• Metode Pengiriman: ${shippingText}\n\n` +
                                `Estimasi Total Pembayaran: *${finalEstimate}*\n\n` +
                                `Mohon diinformasikan ketersediaan stok aktual dan nomor rekening. Terima kasih!`;
                                
            const encodedMessage = encodeURIComponent(baseMessage);
            window.open(`https://wa.me/6281234567890?text=${encodedMessage}`, '_blank');
        }
    </script>
</body>
</html>