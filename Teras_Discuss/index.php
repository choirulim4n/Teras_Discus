<?php
require_once 'database/koneksi.php';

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
    return 'linear-gradient(135deg, #e2e8f0 0%, #cbd5e1 100%)'; 
}

// Mengambil seluruh data ikan yang tersedia dari database
try {
    // Kolom 'foto' otomatis ikut terambil melalui query SELECT *
    $stmt = $pdo->query("SELECT * FROM ikan_discus WHERE stok > 0 ORDER BY id ASC");
    $daftar_discus = $stmt->fetchAll();
} catch (PDOException $e) {
    $daftar_discus = [];
}

// Memisahkan 4 item pertama untuk halaman utama, sisanya dimasukkan ke modal
$katalog_utama = array_slice($daftar_discus, 0, 4);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teras Discus | Galeri & Budidaya Discus</title>
    <link rel="shortcut icon" href="asset/logo.png" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-blue: #0f2c59;
            --accent-gold: #dfa11e;
            --cream-bg: #f8fafc;
            --dark-slate: #1e293b;
            --aqua-glow: rgba(18, 214, 223, 0.15);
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

        /* PREMIUM PRELOADER STYLING WITH SWIM ANIMATION */
        #preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 99999;
            transition: opacity 0.8s ease, visibility 0.8s;
        }

        .logo-preloader-wrapper {
            width: 150px;
            height: 150px;
            animation: floatEffect 2.5s ease-in-out infinite;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .logo-preloader-wrapper img {
            max-width: 100%;
            max-height: 100%;
            filter: drop-shadow(0px 10px 15px rgba(0,0,0,0.1));
        }

        @keyframes floatEffect {
            0%, 100% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-20px) scale(1.05); }
        }

        .loading-text {
            margin-top: 20px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 600;
            letter-spacing: 2px;
            color: #0f2c59;
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 0.5; }
            50% { opacity: 1; }
        }

        /* AQUARIUM EFFECT STYLING */
        .aquarium-tank {
            position: relative;
            background: #fafbfc;
            border-radius: 20px 20px 0 0;
            overflow: hidden;
        }

        .aquarium-tank::after {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(rgba(18, 214, 223, 0.04), transparent);
            pointer-events: none;
            z-index: 3;
        }

        .bubble-container {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0; left: 0;
            pointer-events: none;
            overflow: hidden;
            z-index: 2;
        }

        .bubble {
            position: absolute;
            bottom: -20px;
            background: rgba(255, 255, 255, 0.4);
            border: 1px solid rgba(18, 214, 223, 0.3);
            border-radius: 50%;
            animation: riseUp 4s infinite ease-in;
        }

        @keyframes riseUp {
            0% { transform: translateY(0) scale(0.5); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 0.7; }
            100% { transform: translateY(-240px) scale(1.2); opacity: 0; }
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
    /* Angka 0.5 dan 0.4 membuat lapisan putih lebih tipis, sehingga gambar latar belakang lebih dominan */
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.5) 0%, rgba(240, 246, 255, 0.4) 100%), 
                url('asset/background.jpg') no-repeat center center/cover;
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

        /* STYLING FOTO PRODUK BARU DARI DATABASE */
        .fish-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
            z-index: 1;
        }

        .catalog-card:hover .fish-image,
        .card:hover .fish-image {
            transform: scale(1.08);
        }

        .fish-avatar-glow {
            width: 130px;
            height: 130px;
            border-radius: 50% 50% 50% 20%;
            transform: rotate(-45deg);
            box-shadow: inset -10px -10px 25px rgba(0,0,0,0.15), 0 10px 25px rgba(0,0,0,0.05);
            position: relative;
            transition: all 0.5s ease;
            z-index: 1;
        }

        .catalog-card:hover .fish-avatar-glow {
            transform: rotate(-45deg) scale(1.08);
        }

        .fish-tail {
            position: absolute;
            width: 38px;
            height: 38px;
            background: inherit;
            bottom: -12px;
            left: -12px;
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
            z-index: 4;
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
            z-index: 4;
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
            z-index: 4;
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
        }

        /* Luxury Modal Styling */
        .modal-fullscreen-custom .modal-content {
            background: rgba(15, 44, 89, 0.85);
            backdrop-filter: blur(25px);
            border: none;
            color: #ffffff;
        }

        .modal-fullscreen-custom .modal-header {
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .calc-panel {
            background-color: #ffffff;
            border-radius: 32px;
            box-shadow: 0 20px 50px rgba(15, 44, 89, 0.04);
        }

        /* Map Section Styling */
        .map-container {
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(15, 44, 89, 0.06);
            border: 1px solid rgba(15, 44, 89, 0.05);
        }
    </style>
</head>
<body>

    <div id="preloader">
        <div class="logo-preloader-wrapper">
            <img src="asset/Logo.png" alt="Teras Discus" onerror="this.src='https://placehold.co/150x150?text=Logo'">
        </div>
        <div class="loading-text text-uppercase">Memuat Data...</div>
    </div>

    <nav class="navbar navbar-expand-lg fixed-top py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="#home">
                <img src="asset/Logo.png" alt="Logo Teras Discus" onerror="this.src='https://placehold.co/150x150?text=Teras+Discus'">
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
                    <li class="nav-item"><a class="nav-link fw-bold px-3 text-dark" href="#about">Motto</a></li>
                    <li class="nav-item"><a class="nav-link fw-bold px-3 text-dark" href="#katalog">Katalog</a></li>
                    <li class="nav-item"><a class="nav-link fw-bold px-3 text-dark" href="#estimasi">Kalkulator Belanja</a></li>
                    <li class="nav-item"><a class="nav-link fw-bold px-3 text-dark" href="#lokasi">Lokasi</a></li>
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-outline-dark rounded-pill px-4" href="database/login.php">
                            <i class="fa-solid fa-user-tie me-2"></i>Admin Panel
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section id="home" class="hero-section d-flex align-items-center min-vh-100">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-7 text-center text-lg-start">
                    <div class="badge bg-warning bg-opacity-25 text-dark fw-bold px-3 py-2 rounded-pill mb-3">
                        <i class="fa-solid fa-crown me-1" style="color: var(--accent-gold);"></i> Galeri  & Budidaya Discus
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
                        <img src="asset/Logo.png" alt="Teras Discus Emblem" class="img-fluid" style="max-height: 380px;" onerror="this.src='https://placehold.co/400x400?text=Logo+Teras+Discus'">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="py-5 bg-white">
        <div class="container py-5">
            <div class="row align-items-center g-5">
                <div class="col-lg-5 text-center">
                    <img src="asset/Logo.png" alt="Teras Discus Badge" class="img-fluid" style="max-height: 300px;" onerror="this.src='https://placehold.co/300x300?text=Logo'">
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

    <section id="katalog" class="py-5">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h5 style="color: var(--accent-gold);" class="text-uppercase fw-bold mb-2">Unggulan Pilihan</h5>
                <h2 class="display-5 serif-font fw-bold text-dark">Katalog Penjualan</h2>
                <div class="mx-auto my-3" style="width: 80px; height: 3px; background-color: var(--accent-gold);"></div>
            </div>

            <div class="row g-4">
                <?php if (!empty($katalog_utama)): ?>
                    <?php foreach ($katalog_utama as $row): 
                        $harga_ikan = hitungHargaBerdasarkanUkuran($row['ukuran']);
                        $gradient = dapatkanSkemaWarna($row['nama_varian']);
                        $text_wa = rawurlencode("Halo Teras Discus, saya tertarik dengan varian:\n- Varian: " . $row['nama_varian'] . "\n- Ukuran: " . $row['ukuran'] . "\n- Lokasi Rak: " . $row['posisi_gambar'] . "\n\nApakah stoknya masih ready?");
                        $link_wa_katalog = "https://wa.me/6289526858286?text=" . $text_wa;
                    ?>
                        <div class="col-md-6 col-lg-3">
                            <div class="card catalog-card h-100">
                                <div class="aquarium-tank img-container">
                                    <div class="bubble-container">
                                        <div class="bubble" style="left:15%; animation-delay:0.5s; width:8px; height:8px;"></div>
                                        <div class="bubble" style="left:45%; animation-delay:1.2s; width:12px; height:12px;"></div>
                                        <div class="bubble" style="left:75%; animation-delay:0.2s; width:6px; height:6px;"></div>
                                    </div>
                                    <span class="badge-posisi">Rak: <?= htmlspecialchars($row['posisi_gambar']) ?></span>
                                    <span class="badge-stok">Stok: <?= htmlspecialchars($row['stok']) ?></span>
                                    
                                    <?php if (!empty($row['foto'])): ?>
                                        <img src="uploads/<?= htmlspecialchars($row['foto']) ?>" alt="<?= htmlspecialchars($row['nama_varian']) ?>" class="fish-image" onerror="this.src='https://placehold.co/400x300?text=<?= urlencode($row['nama_varian']) ?>'">
                                    <?php else: ?>
                                        <div class="fish-avatar-glow" style="background: <?= $gradient ?>;">
                                            <div class="fish-tail"></div>
                                        </div>
                                    <?php endif; ?>

                                    <span class="badge-ukuran"><?= htmlspecialchars($row['ukuran']) ?></span>
                                </div>
                                <div class="card-body p-4 d-flex flex-column">
                                    <span class="text-uppercase text-muted fw-bold mb-1" style="font-size: 0.7rem;"><?= htmlspecialchars($row['jenis']) ?></span>
                                    <h5 class="fw-bold text-dark mb-3"><?= htmlspecialchars($row['nama_varian']) ?></h5>
                                    <div class="mt-auto pt-3 border-top">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <span class="text-muted small">Harga</span>
                                            <span class="fs-6 fw-bold text-success">Rp <?= number_format($harga_ikan, 0, ',', '.') ?></span>
                                        </div>
                                        <a href="<?= $link_wa_katalog ?>" target="_blank" class="btn btn-gold-buy w-100 py-2">Pesan</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    
                    <div class="col-12 text-center mt-5">
                        <button class="btn btn-outline-dark rounded-pill px-5 py-3 fw-bold" data-bs-toggle="modal" data-bs-target="#modalKatalogLengkap">
                            <i class="fa-solid fa-expand-arrows-alt me-2"></i> Lihat Seluruh Koleksi Varian (<?= count($daftar_discus) ?> Strain)
                        </button>
                    </div>
                <?php else: ?>
                    <div class="col-12 text-center py-5">
                        <h4 class="text-secondary">Katalog Sedang Diperbarui</h4>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <div class="modal fade modal-fullscreen-custom" id="modalKatalogLengkap" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header px-4">
                    <div>
                        <h4 class="modal-title serif-font fw-bold" id="exampleModalLabel" style="color: var(--accent-gold);">Galeri Teras Discus</h4>
                        <p class="mb-0 text-white-50 small">Menampilkan Gallery Discuss Di Toko Kami</p>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 bg-dark bg-opacity-25">
                    <div class="row g-4">
                        <?php foreach ($daftar_discus as $row): 
                            $harga_ikan = hitungHargaBerdasarkanUkuran($row['ukuran']);
                            $gradient = dapatkanSkemaWarna($row['nama_varian']);
                            $text_wa_modal = rawurlencode("Halo Teras Discus, saya tertarik dengan varian vault:\n- Varian: " . $row['nama_varian'] . "\n- Ukuran: " . $row['ukuran'] . "\n- Lokasi Rak: " . $row['posisi_gambar'] . "\n\nApakah produk ini masih ready?");
                            $link_wa_modal = "https://wa.me/6289526858286?text=" . $text_wa_modal;
                        ?>
                            <div class="col-md-4 col-lg-3">
                                <div class="card h-100 bg-white border-0 text-dark" style="border-radius:18px;">
                                    <div class="aquarium-tank img-container">
                                        <div class="bubble-container">
                                            <div class="bubble" style="left:30%; animation-delay:0.8s; width:7px; height:7px;"></div>
                                            <div class="bubble" style="left:60%; animation-delay:0.1s; width:10px; height:10px;"></div>
                                        </div>
                                        <span class="badge-posisi"><?= htmlspecialchars($row['posisi_gambar']) ?></span>
                                        
                                        <?php if (!empty($row['foto'])): ?>
                                            <img src="uploads/<?= htmlspecialchars($row['foto']) ?>" alt="<?= htmlspecialchars($row['nama_varian']) ?>" class="fish-image" onerror="this.src='https://placehold.co/400x300?text=<?= urlencode($row['nama_varian']) ?>'">
                                        <?php else: ?>
                                            <div class="fish-avatar-glow" style="background: <?= $gradient ?>;">
                                                <div class="fish-tail"></div>
                                            </div>
                                        <?php endif; ?>

                                        <span class="badge-ukuran"><?= htmlspecialchars($row['ukuran']) ?></span>
                                    </div>
                                    <div class="card-body p-3 d-flex flex-column">
                                        <h6 class="fw-bold mb-2 text-dark"><?= htmlspecialchars($row['nama_varian']) ?></h6>
                                        <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center">
                                            <span class="fw-bold text-success small">Rp <?= number_format($harga_ikan, 0, ',', '.') ?></span>
                                            <a href="<?= $link_wa_modal ?>" target="_blank" class="btn btn-sm btn-success rounded-pill px-3"><i class="fab fa-whatsapp"></i> Beli</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section id="estimasi" class="py-5 bg-white border-top">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="calc-panel p-4 p-md-5">
                        <div class="text-center mb-4">
                            <h5 style="color: var(--accent-gold);" class="text-uppercase fw-bold mb-2">Simulasi Pembelian</h5>
                            <h3 class="serif-font fw-bold text-dark">Kalkulator Harga</h3>
                        </div>
                        
                        <form id="calcForm">
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label fw-bold small text-secondary">Pilih Varian & Jenis Ikan</label>
                                    <select class="form-select py-2.5" id="discusFish" onchange="updateDetailIkan()">
                                        <?php if (!empty($daftar_discus)): ?>
                                            <?php foreach ($daftar_discus as $index => $fish): 
                                                $base_price = hitungHargaBerdasarkanUkuran($fish['ukuran']);
                                            ?>
                                                <option value="<?= $base_price ?>" 
                                                        data-id="<?= $fish['id'] ?>"
                                                        data-name="<?= htmlspecialchars($fish['nama_varian']) ?>" 
                                                        data-type="<?= htmlspecialchars($fish['jenis']) ?>"
                                                        data-size="<?= htmlspecialchars($fish['ukuran']) ?>"
                                                        data-max-stock="<?= $fish['stok'] ?>"
                                                        <?= $index === 0 ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($fish['nama_varian']) ?> (<?= htmlspecialchars($fish['jenis']) ?>) - Ukuran: <?= htmlspecialchars($fish['ukuran']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <option value="0" data-name="Tidak ada stok" data-size="-" data-max-stock="0">Stok Toko Sedang Kosong</option>
                                        <?php endif; ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold small text-secondary">Ukuran</label>
                                    <input type="text" class="form-control py-2.5 bg-light" id="detectedSize" readonly value="-">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold small text-secondary">Harga Satuan</label>
                                    <input type="text" class="form-control py-2.5 bg-light fw-bold text-success" id="detectedPrice" readonly value="Rp 0">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold small text-secondary">Jumlah Beli (Max <span id="lblMaxStock">0</span>)</label>
                                    <input type="number" class="form-control py-2.5" id="quantity" min="1" value="1">
                                </div>
                                <div class="col-md-12">
                                    <div class="p-3 bg-warning bg-opacity-10 border border-warning border-opacity-25 rounded-3">
                                        <div class="d-flex gap-2 align-items-center text-dark fw-semibold small">
                                            <i class="fa-solid fa-truck-fast text-warning"></i>
                                            <span>Informasi Metode & Biaya Pengiriman</span>
                                        </div>
                                        <p class="text-muted small mb-0 mt-1">
                                            *Simulasi harga di bawah **belum termasuk biaya pengiriman**. Metode pengiriman (Sameday, Kereta Pulau Jawa, atau Kargo Udara Resmi) akan langsung dihitung dan ditentukan melalui konfirmasi chat dengan Admin.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="p-3 bg-light rounded-3 mt-4 text-center">
                                <p class="text-muted mb-1 small fw-semibold text-uppercase">Total Simulasi Harga Ikan</p>
                                <h3 class="fw-bold mb-0" style="color: var(--primary-blue);" id="totalEstimate">Rp 0</h3>
                            </div>

                            <div class="text-center mt-4">
                                <button type="button" onclick="sendToWhatsApp()" class="btn btn-success btn-lg px-5 py-3 w-100 rounded-pill fw-bold shadow-sm" style="background-color: #25d366; border: none;">
                                    <i class="fa-brands fa-whatsapp me-2 fs-5"></i>Kirim Simulasi & Cek Ongkir ke WhatsApp
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="lokasi" class="py-5 bg-light border-top">
        <div class="container py-4">
            <div class="row g-4 align-items-center">
                <div class="col-lg-5">
                    <div class="badge bg-primary bg-opacity-10 text-primary fw-bold px-3 py-2 rounded-pill mb-3">
                        <i class="fa-solid fa-location-dot me-1"></i> Lokasi Kami
                    </div>
                    <h2 class="serif-font fw-bold text-dark mb-3">Kunjungi Toko Kami</h2>
                    <p class="text-secondary mb-4" style="line-height: 1.7;">
                        Ingin melihat langsung kualitas genetik dan keindahan corak koleksi premium Teras Discus? Sila berkunjung langsung ke galeri fisik kami. Kami melayani kunjungan harian dengan jaminan sterilisasi area yang aman.
                    </p>
                    <div class="d-flex gap-3 align-items-start mb-3">
                        <div class="fs-4 text-warning mt-1"><i class="fa-solid fa-map-pinned"></i></div>
                        <div>
                            <h6 class="fw-bold mb-1">Alamat Resmi</h6>
                            <p class="text-muted small mb-0">Duta Pakis Residence, Ciseeng, Kab. Bogor, Jawa Barat</p>
                        </div>
                    </div>
                    <div class="d-flex gap-3 align-items-start">
                        <div class="fs-4 text-primary mt-1"><i class="fa-solid fa-compass"></i></div>
                        <div>
                            <h6 class="fw-bold mb-1">Titik Koordinat</h6>
                            <p class="text-muted small mb-0">-6.459443887975312, 106.66081012727581</p>
                        </div>
                    </div>
                    <div class="mt-4">
                        <a href="https://maps.google.com/?q=-6.459443887975312,106.66081012727581" target="_blank" class="btn btn-outline-dark rounded-pill px-4 py-2 small fw-bold">
                            <i class="fa-solid fa-arrow-turn-up me-2"></i>Buka di Google Maps
                        </a>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="map-container">
                        <iframe 
                            src="https://maps.google.com/maps?q=-6.459443887975312,106.66081012727581&hl=id&z=15&output=embed" 
                            width="100%" 
                            height="380" 
                            style="border:0; display:block;" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="py-5" style="background-color: #0c1c33; color: #cbd5e1;">
        <div class="container py-4">
            <div class="text-center text-secondary small">
                <p class="mb-0">© 2026 Teras Discus. Seluruh Hak Cipta Dilindungi.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        window.addEventListener('load', function() {
            const preloader = document.getElementById('preloader');
            preloader.style.opacity = '0';
            setTimeout(function() { preloader.style.visibility = 'hidden'; }, 1500);
            updateDetailIkan(); // Jalankan kalkulasi inisial saat halaman selesai loading
        });

        const discusFish = document.getElementById('discusFish');
        const detectedSize = document.getElementById('detectedSize');
        const detectedPrice = document.getElementById('detectedPrice');
        const lblMaxStock = document.getElementById('lblMaxStock');
        const quantityInput = document.getElementById('quantity');
        const totalEstimate = document.getElementById('totalEstimate');

        function formatRupiah(number) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(number);
        }

        // Fungsi mengubah teks input field ukuran, harga satuan, & stok maksimal
        function updateDetailIkan() {
            const selectedOpt = discusFish.options[discusFish.selectedIndex];
            if (!selectedOpt) return;

            const size = selectedOpt.getAttribute('data-size');
            const price = parseInt(selectedOpt.value) || 0;
            const maxStock = parseInt(selectedOpt.getAttribute('data-max-stock')) || 0;

            detectedSize.value = size;
            detectedPrice.value = formatRupiah(price);
            lblMaxStock.textContent = maxStock;
            quantityInput.setAttribute('max', maxStock);

            // Validasi jumlah beli agar tidak melebihi stok database
            if (parseInt(quantityInput.value) > maxStock) {
                quantityInput.value = maxStock;
            }
            
            hitungTotal();
        }

        function hitungTotal() {
            const hargaUnit = parseInt(discusFish.value) || 0;
            const qty = Math.max(1, parseInt(quantityInput.value) || 1);
            
            const total = hargaUnit * qty;
            totalEstimate.textContent = formatRupiah(total);
        }

        quantityInput.addEventListener('input', function() {
            const maxStock = parseInt(lblMaxStock.textContent) || 0;
            if (parseInt(this.value) > maxStock) this.value = maxStock;
            hitungTotal();
        });

        // Fungsi pengiriman detail integrasi database langsung ke WhatsApp Admin
        function sendToWhatsApp() {
            const nomorWA = "6289526858286";
            const selectedOpt = discusFish.options[discusFish.selectedIndex];
            
            if (selectedOpt.value === "0") {
                alert("Stok kosong, tidak dapat membuat pesanan.");
                return;
            }

            const fishName = selectedOpt.getAttribute('data-name');
            const fishType = selectedOpt.getAttribute('data-type');
            const fishSize = selectedOpt.getAttribute('data-size');
            
            const hargaUnit = parseInt(discusFish.value);
            const qty = Math.max(1, parseInt(quantityInput.value) || 1);
            const total = hargaUnit * qty;

            const pesanText = 
                `*NOTIFIKASI SIMULASI PESANAN - TERAS DISCUS*\n` +
                `========================================\n\n` +
                `Halo Admin Teras Discus, saya merakit rancangan simulasi belanja berikut:\n\n` +
                `• *Nama Varian* : ${fishName}\n` +
                `• *Kategori/Jenis* : ${fishType}\n` +
                `• *Ukuran Ikan* : ${fishSize}\n` +
                `• *Harga Satuan* : ${formatRupiah(hargaUnit)}\n` +
                `• *Jumlah Beli* : ${qty} Ekor\n` +
                `----------------------------------------\n` +
                `• *TOTAL HARGA* : *${formatRupiah(total)}*\n` +
                `_(Belum Termasuk Biaya Pengiriman)_\n\n` +
                `========================================\n` +
                `Mohon bantuannya untuk mengonfirmasi ketersediaan dan menghitung *Metode Pengiriman serta Ongkos Kirim* terbaik ke lokasi saya.`;

            const urlWhatsApp = `https://wa.me/${nomorWA}?text=${encodeURIComponent(pesanText)}`;
            window.open(urlWhatsApp, '_blank');
        }
    </script>
</body>
</html>