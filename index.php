<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Area Olahraga Publik Kota Medan</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;900&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
   
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('images/banner.jpg');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 150px 0;
            margin-bottom: 30px;
            text-align: center;
            height: 100vh;
        }

        .navbar-brand img {
            height: 40px;
            margin-right: 10px;
        }
        #map {
            height: 500px;
            width: 100%;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .card {
            transition: transform 0.3s ease;
            margin-bottom: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .feature-icon {
            font-size: 40px;
            margin-bottom: 15px;
            color:rgb(34, 59, 83);
        }
        .filter-section {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
        }
        .footer {
            background-color: #343a40;
            color: white;
            padding: 40px 0;
        }
        .sport-icon {
            font-size: 24px;
            margin-right: 10px;
        }
        .rating {
            color: #FFC107;
        }
        .stats-box {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            margin-bottom: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .stats-number {
            font-size: 36px;
            font-weight: bold;
            color:#4CAF50;
        }
        .navbar-custom {
             background-color: #4CAF50 !important;
        }
        .btn-custom-green {
            background-color: #4CAF50;
            color: white;
            border: none;
        }
        .btn-custom-green:hover {
            background-color: #4CAF50; /* sedikit gelap saat hover */
        }
        .star-icon {
        color: #FFC107; /* Warna kuning */
        font-size: 36px; /* Ukuran ikon */
    }
    .card-anggota {
  width: 18rem;
  height: 320px;
  border: none !important;
  box-shadow: none !important;
  background-color: transparent;
}

.card-anggota .card-img-top {
  height: 150px;
  object-fit: cover;
  border-radius: 8px;
  box-shadow: none !important;
}

.card-anggota .card-body {
  padding: 10px;
}

.card-anggota .card-title {
  font-size: 1.1rem;
  margin-bottom: 0.5rem;
}

.card-anggota .card-text {
  font-size: 0.9rem;
  margin: 0;
}
.card-ketua {
  background-color: #f8f9fa; /* abu terang */
  border: 2px solid #007bff; /* biru Bootstrap */
}

.badge-ketua {
  position: absolute;
  top: 8px;
  left: 8px;
  background-color: #007bff;
  color: white;
  padding: 4px 8px;
  font-size: 0.75rem;
  font-weight: bold;
  border-radius: 4px;
  z-index: 1;
}
.carousel-control-prev-icon, .carousel-control-next-icon {
  background-color:rgb(183, 183, 183); /* Warna hijau */
  border-radius: 50%; /* Membulatkan kontrol */
  border: solid 5px rgb(177, 179, 177); /* Membuat tebal dengan border hijau */
}

.carousel-control-prev-icon {
  width: 40px;
  height: 40px;
  background-image: url('data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 fill=%22none%22 viewBox=%22-2 -2 24 24%22%3E%3Cpath fill=%22%23fff%22 d=%22M10.293 5.293a1 1 0 0 1 0 1.414L6.414 10H18a1 1 0 1 1 0 2H6.414l3.879 3.879a1 1 0 0 1-1.414 1.414l-6-6a1 1 0 0 1 0-1.414l6-6a1 1 0 0 1 1.414 0z%22/%3E%3C/svg%3E');
}

.carousel-control-next-icon {
  width: 40px;
  height: 40px;
  background-image: url('data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 fill=%22none%22 viewBox=%22-2 -2 24 24%22%3E%3Cpath fill=%22%23fff%22 d=%22M13.707 5.293a1 1 0 0 0 0 1.414L17.586 10H6a1 1 0 0 0 0 2h11.586l-3.879 3.879a1 1 0 0 0 1.414 1.414l6-6a1 1 0 0 0 0-1.414l-6-6a1 1 0 0 0-1.414 0z%22/%3E%3C/svg%3E');
}
.btn-expand-map {
    display: inline-block;
    background-color: #4CAF50;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 8px;
    text-decoration: none;
    font-size: 16px;
    transition: background-color 0.3s ease;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}

.btn-expand-map:hover {
    background-color: #45a049;
}

.btn-detail {
    display: inline-block;
    padding: 6px 12px;
    border: 1px solid #1976d2;
    color: #1976d2;
    background-color: white;
    border-radius: 6px;
    text-decoration: none;
    font-family: sans-serif;
    font-size: 14px;
    transition: all 0.3s ease;
    margin-top: 10px;
    margin-left: 240px;
}

.btn-detail:hover {
    background-color: #1976d2;
    color: white;
}
.carousel-item > .d-flex {
  height: 360px; /* tinggi container yang memuat kartu */
  justify-content: center;
  align-items: center; /* agar konten vertikal rata tengah */
}

.team-card {
        transition: transform 0.3s ease;
        border: none;
        border-radius: 10px;
        overflow: hidden;
    }
    
    .team-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    
    .team-card img {
        object-fit: cover;
        border: 3px solid #4CAF50;
    }
    
    .team-card .card-header {
        font-weight: bold;
    }
    
    .team-card .btn-outline-danger {
        color: #DB4437;
        border-color: #DB4437;
    }
    
    .team-card .btn-outline-danger:hover {
        background-color: #DB4437;
        color: white;
    }
    
    .team-card .btn-outline-primary {
        color: #E1306C;
        border-color: #E1306C;
    }
    
    .team-card .btn-outline-primary:hover {
        background-color: #E1306C;
        color: white;
    }
    </style>
</head>
<body>
    <!-- PHP Code Section -->
   <?php
// Database connection
$host = "localhost";
$username = "root";
$password = "";
$database = "area_olahraga_publik";

try {
    $conn = new PDO("mysql:host=$host;dbname=$database", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $selectedDetail = null;
if (isset($_GET['id_detail'])) {
    $id = intval($_GET['id_detail']);
    $stmt = $conn->prepare("SELECT * FROM area_olahraga_point WHERE id = ?");
    $stmt->execute([$id]);
    $selectedDetail = $stmt->fetch(PDO::FETCH_ASSOC);
}


    // Jika ada parameter filter di URL, kirim data JSON filtered
    if (isset($_GET['filter']) && $_GET['filter'] == 'true') {
        // Ambil nilai filter dari URL (bisa kosong)
        $sportType = isset($_GET['sportType']) ? strtolower(trim($_GET['sportType'])) : '';
        $district = isset($_GET['district']) ? strtolower(trim($_GET['district'])) : '';
        $access = isset($_GET['access']) ? strtolower(trim($_GET['access'])) : '';

        $sql = "SELECT id, nama_area, jenis_olahraga, alamat, kecamatan, 
                       fasilitas, jam_operasional, akses_masyarakat, rating, jml_ulasan,
                       ST_Y(geom) as latitude, ST_X(geom) as longitude
                FROM area_olahraga_point
                WHERE kategori_point = 'Olahraga' ";

        $params = [];

        if ($sportType !== '') {
            $sql .= " AND LOWER(jenis_olahraga) LIKE :sportType ";
            $params[':sportType'] = "%$sportType%";
        }
        if ($district !== '') {
            $sql .= " AND LOWER(kecamatan) = :district ";
            $params[':district'] = $district;
        }
        if ($access !== '') {
            $sql .= " AND LOWER(akses_masyarakat) = :access ";
            $params[':access'] = $access;
        }

        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
        $filteredData = $stmt->fetchAll(PDO::FETCH_ASSOC);

        header('Content-Type: application/json');
        echo json_encode($filteredData);
        exit; // langsung selesai eksekusi setelah output JSON
    }

    // Jika bukan request filter, jalankan kode lama untuk load data awal dan variabel halaman
    $totalLocations = $conn->query("SELECT COUNT(*) FROM area_olahraga_point WHERE kategori_point = 'Olahraga'")->fetchColumn();
    $totalSportTypes = $conn->query("SELECT COUNT(DISTINCT jenis_olahraga) FROM area_olahraga_point WHERE kategori_point = 'Olahraga'")->fetchColumn();
    $totalDistricts = $conn->query("SELECT COUNT(DISTINCT kecamatan) FROM area_olahraga_point WHERE kategori_point = 'Olahraga'")->fetchColumn();

    $stmt = $conn->prepare("SELECT id, nama_area, jenis_olahraga, alamat, kecamatan, 
                               fasilitas, jam_operasional, akses_masyarakat, rating, jml_ulasan,
                               ST_Y(geom) as latitude, ST_X(geom) as longitude
                        FROM area_olahraga_point
                        WHERE kategori_point = 'Olahraga'");
    $stmt->execute();
    $allMapLocations = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($allMapLocations as &$loc) {
    $temp = $loc['latitude'];
    $loc['latitude'] = $loc['longitude'];
    $loc['longitude'] = $temp;
}
unset($loc);

    $allMapLocationsJSON = json_encode($allMapLocations);

 $isFiltered = isset($_GET['filter']) && $_GET['filter'] == 'true';
$isReset = isset($_GET['reset']) && $_GET['reset'] == 'true';

// Query untuk mengambil 6 area dengan rating terbaik untuk ditampilkan di cards
$stmtTopRated = $conn->prepare("SELECT id, nama_area, jenis_olahraga, alamat, kecamatan, 
                               fasilitas, jam_operasional, akses_masyarakat, rating, jml_ulasan,
                               ST_Y(geom) as latitude, ST_X(geom) as longitude
                        FROM area_olahraga_point
                        WHERE kategori_point = 'Olahraga'
                        ORDER BY rating DESC, jml_ulasan DESC
                        LIMIT 6");
$stmtTopRated->execute();
$topRatedLocations = $stmtTopRated->fetchAll(PDO::FETCH_ASSOC);

foreach ($topRatedLocations as &$loc) {
    $temp = $loc['latitude'];
    $loc['latitude'] = $loc['longitude'];
    $loc['longitude'] = $temp;
}
unset($loc);

if ($isFiltered) {
    $locations = [];
} else {
    $locations = $topRatedLocations; // Tampilkan 6 area dengan rating terbaik
}

    // Get distinct sport types for filter
    $sportRaw = $conn->query("SELECT jenis_olahraga FROM area_olahraga_point WHERE kategori_point = 'Olahraga'")->fetchAll(PDO::FETCH_COLUMN);
    $uniqueSports = [];

    foreach ($sportRaw as $row) {
        $types = explode(',', $row); // Pisahkan berdasarkan koma
        foreach ($types as $type) {
            $cleanType = trim($type);
            if ($cleanType && !in_array($cleanType, $uniqueSports)) {
                $uniqueSports[] = $cleanType;
            }
        }
    }

    sort($uniqueSports); // Urutkan abjad
    $sportTypes = $uniqueSports;

    // Get distinct districts for filter
    $districts = $conn->query("SELECT DISTINCT kecamatan FROM area_olahraga_point ORDER BY kecamatan")->fetchAll(PDO::FETCH_COLUMN);

} catch(PDOException $e) {
    echo "<div class='alert alert-danger'>Connection failed: " . $e->getMessage() . "</div>";
    $locations = [];
    $sportTypes = [];
    $districts = [];
    $totalLocations = 0;
    $totalSportTypes = 0;
    $totalDistricts = 0;
    $locationsJSON = json_encode([]); // Kosongkan JSON jika error
}
?>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-map-marker-alt"></i>
                Area Olahraga Publik Medan
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#home">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#statistik">Statistik</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#peta">Peta</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#area-olahraga">Area Olahraga</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#tentang">Tentang</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
<section class="hero-section text-center" id="home">
    <div class="container">
        <h1 class="display-4 fw-bold mb-4">Pemetaan Area Olahraga Publik Kota Medan</h1>
        <p class="lead mb-5">Temukan lokasi olahraga publik terdekat yang sesuai dengan kebutuhan Anda di Kota Medan</p>
        <a href="#peta" class="btn btn-custom-green btn-lg px-4 me-2">Lihat Peta</a>
        <a href="#area-olahraga" class="btn btn-outline-light btn-lg px-4">Jelajahi Area</a>
    </div>
</section>


    <!-- Stats Section -->
    <section class="container my-5" id="statistik">
        <h2 class="text-center mb-4">Statistik Area Olahraga</h2>
        <div class="row">
            <div class="col-md-4">
                <div class="stats-box">
                    <i class="fas fa-map-marker-alt feature-icon"></i>
                    <div class="stats-number"><?php echo $totalLocations; ?></div>
                    <h4>Lokasi Olahraga</h4>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-box">
                    <i class="fas fa-running feature-icon"></i>
                    <div class="stats-number"><?php echo $totalSportTypes; ?></div>
                    <h4>Jenis Olahraga</h4>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-box">
                    <i class="fas fa-city feature-icon"></i>
                    <div class="stats-number"><?php echo $totalDistricts; ?></div>
                    <h4>Kecamatan</h4>
                </div>
            </div>
        </div>
    </section>

    <!-- Filter Section -->
    <section class="container filter-section" id="filter">
        <h2 class="text-center mb-4">Cari Area Olahraga</h2>
        <form id="filterForm" class="row g-3">
            <div class="col-md-4">
                <label for="sportType" class="form-label">Jenis Olahraga</label>
                <select class="form-select" id="sportType">
                    <option value="">Semua Jenis Olahraga</option>
                    <?php foreach($sportTypes as $sport): ?>
                        <option value="<?php echo htmlspecialchars($sport); ?>">
                            <?php echo htmlspecialchars($sport); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label for="district" class="form-label">Kecamatan</label>
                <select class="form-select" id="district">
                    <option value="">Semua Kecamatan</option>
                    <?php foreach($districts as $district): ?>
                        <option value="<?php echo htmlspecialchars($district); ?>">
                            <?php echo htmlspecialchars($district); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label for="access" class="form-label">Akses</label>
                <select class="form-select" id="access">
                    <option value="">Semua Tipe Akses</option>
                    <option value="Terbuka">Terbuka</option>
                    <option value="Terbatas">Terbatas</option>
                </select>
            </div>
            <div class="col-12 text-center mt-4">
                <button type="button" id="filterButton" class="btn btn-custom-green">Cari</button>
                <button type="button" id="resetButton" class="btn btn-outline-secondary ms-2">Reset</button>
            </div>
        </form>
    </section>

    <!-- Map Section -->
    <section class="container my-5" id="peta">
        <h2 class="text-center mb-4">Peta Area Olahraga Publik</h2>
        <div id="map"></div>
        <div class="text-center mt-4">
    <a href="layer/map.php" class="btn-expand-map">Perluas Peta Interaktif</a>
</div>

    </section>

    <!-- Area Olahraga Section -->
<section class="container my-5" id="area-olahraga">
    <h2 class="text-center mb-4">Daftar Area Olahraga</h2>

    <div class="row" id="locationsList">
        <?php if (empty($locations)): ?>
            <div class="col-12 text-center">
                <p>Tidak ada data area olahraga yang tersedia.</p>
            </div>
        <?php else: ?>
            <?php foreach ($locations as $location): ?>
                <div class="col-md-6 col-lg-4 location-card" 
                     data-sport="<?php echo htmlspecialchars($location['jenis_olahraga']); ?>"
                     data-district="<?php echo htmlspecialchars($location['kecamatan']); ?>"
                     data-access="<?php echo htmlspecialchars($location['akses_masyarakat']); ?>">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">
                                <?php
                                $sportIcon = 'fa-dumbbell'; // default icon
                                $sport = strtolower($location['jenis_olahraga'] ?? '');

                                if (strpos($sport, 'sepak bola') !== false) {
                                    $sportIcon = 'fa-futbol';
                                } elseif (strpos($sport, 'basket') !== false) {
                                    $sportIcon = 'fa-basketball';
                                } elseif (strpos($sport, 'voli') !== false) {
                                    $sportIcon = 'fa-volleyball';
                                } elseif (strpos($sport, 'tennis') !== false || strpos($sport, 'tenis') !== false) {
                                    $sportIcon = 'fa-table-tennis-paddle-ball';
                                } elseif (strpos($sport, 'lari') !== false || strpos($sport, 'jogging') !== false) {
                                    $sportIcon = 'fa-person-running';
                                } elseif (strpos($sport, 'renang') !== false) {
                                    $sportIcon = 'fa-person-swimming';
                                } elseif (strpos($sport, 'badminton') !== false || strpos($sport, 'bulu tangkis') !== false) {
                                    $sportIcon = 'fa-badminton';
                                }
                                ?>
                                <i class="fas <?php echo $sportIcon; ?> sport-icon"></i>
                                <?php echo htmlspecialchars($location['nama_area']); ?>
                            </h5>
                            <h6 class="card-subtitle mb-2 text-muted">
                                <?php echo htmlspecialchars($location['jenis_olahraga']); ?>
                            </h6>
                            <p class="card-text">
                                <i class="fas fa-map-marker-alt me-2"></i> 
                                <?php echo htmlspecialchars($location['alamat'] . ', ' . $location['kecamatan']); ?>
                            </p>
                            <p class="card-text">
                                <i class="fas fa-clock me-2"></i> 
                                <?php echo htmlspecialchars($location['jam_operasional']); ?>
                            </p>
                            <p class="card-text">
                                <i class="fas fa-ticket me-2"></i> 
                                <?php echo htmlspecialchars($location['akses_masyarakat']); ?>
                            </p>
                            <div class="rating mb-2">
                                <?php
                                $rating = round($location['rating']);
                                for ($i = 1; $i <= 5; $i++) {
                                    if ($i <= $rating) {
                                        echo '<i class="fas fa-star"></i>';
                                    } else {
                                        echo '<i class="far fa-star"></i>';
                                    }
                                }
                                ?> 
                                <span class="text-muted ms-1">(<?php echo $location['jml_ulasan']; ?> ulasan)</span>
                            </div>
                            <button class="btn btn-sm btn-primary view-on-map" 
                                    data-lat="<?php echo $location['latitude']; ?>" 
                                    data-lng="<?php echo $location['longitude']; ?>"
                                    data-name="<?php echo htmlspecialchars($location['nama_area']); ?>">
                                Lihat di Peta
                            </button>
                            <a href="index.php?id_detail=<?= $location['id'] ?>" class="btn btn-sm btn-outline-primary">Detail</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<?php if ($selectedDetail): ?>
<div class="modal fade show" id="phpDetailModal" tabindex="-1" aria-modal="true" role="dialog" style="display: block;">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">Detail Area Olahraga</h5>
        <a href="index.php" class="btn-close btn-close-white" aria-label="Tutup"></a>
      </div>
      <div class="modal-body">
        <p><strong>Nama Area:</strong> <?= htmlspecialchars($selectedDetail['nama_area']) ?></p>
        <p><strong>Jenis Olahraga:</strong> <?= htmlspecialchars($selectedDetail['jenis_olahraga']) ?></p>
        <p><strong>Alamat:</strong> <?= htmlspecialchars($selectedDetail['alamat']) ?></p>
        <p><strong>Kecamatan:</strong> <?= htmlspecialchars($selectedDetail['kecamatan']) ?></p>
        <p><strong>Jam Operasional:</strong> <?= htmlspecialchars($selectedDetail['jam_operasional']) ?></p>
        <p><strong>Akses Masyarakat:</strong> <?= htmlspecialchars($selectedDetail['akses_masyarakat']) ?></p>
        <p><strong>Fasilitas:</strong> <?= htmlspecialchars($selectedDetail['fasilitas']) ?></p>
        <p><strong>Rating:</strong> <?= htmlspecialchars($selectedDetail['rating']) ?></p>
        <p><strong>Jumlah Ulasan:</strong> <?= htmlspecialchars($selectedDetail['jml_ulasan']) ?></p>
      </div>
      <div class="modal-footer">
        <a href="index.php" class="btn btn-secondary">Tutup</a>
      </div>
    </div>
  </div>
</div>
<div class="modal-backdrop fade show"></div>
<?php endif; ?>

    <!-- Features Section -->
    <section class="bg-light py-5">
        <div class="container">
            <h2 class="text-center mb-5">Fitur Aplikasi</h2>
            <div class="row">
                <div class="col-md-4 text-center">
                    <div class="feature-icon">
                        <i class="fas fa-map-marked-alt"></i>
                    </div>
                    <h4>Pemetaan Interaktif</h4>
                    <p>Visualisasi lokasi area olahraga publik menggunakan peta interaktif untuk memudahkan pencarian.</p>
                </div>
                <div class="col-md-4 text-center">
                    <div class="feature-icon">
                        <i class="fas fa-filter"></i>
                    </div>
                    <h4>Filter Pencarian</h4>
                    <p>Temukan area olahraga yang sesuai dengan kebutuhan melalui filter jenis olahraga, lokasi, dan akses.</p>
                </div>
                <div class="col-md-4 text-center">
                <div class="feature-icon">
                    <i class="fas fa-star star-icon"></i>
                </div>
                <h4>Ulasan Pengguna</h4>
                <p>Berbagi pengalaman dan membaca ulasan dari pengguna lain tentang area olahraga publik.</p>
            </div>
        </div>
    </section>

    <!-- About App Section -->
<section class="container my-5" id="tentang">
    <h2 class="text-center mb-4">Tentang Aplikasi</h2>
    <div class="row align-items-center">
        <div class="col-md-6">
            <div class="d-flex align-items-center mb-4">
                <i class="fas fa-info-circle me-3" style="font-size: 2rem; color: #4CAF50;"></i>
                <h3>Pemetaan Area Olahraga Publik Kota Medan</h3>
            </div>
            <p>Aplikasi ini dikembangkan untuk membantu masyarakat Kota Medan menemukan area olahraga publik yang tersedia di sekitar mereka. Dengan menggunakan aplikasi ini, masyarakat dapat dengan mudah mencari lokasi olahraga yang sesuai dengan minat dan kebutuhan mereka.</p>
            
            <div class="d-flex align-items-center mb-3">
                <i class="fas fa-map-marked-alt me-3" style="color: #4CAF50;"></i>
                <p class="mb-0">Aplikasi menyediakan informasi lengkap tentang area olahraga publik, termasuk jenis olahraga, fasilitas, jam operasional, dan akses masyarakat.</p>
            </div>
            
            <div class="d-flex align-items-center mb-3">
                <i class="fas fa-star me-3" style="color: #4CAF50;"></i>
                <p class="mb-0">Pengguna dapat melihat penilaian dan ulasan dari pengguna lain untuk membantu memilih area olahraga yang tepat.</p>
            </div>
            
            <div class="d-flex align-items-center">
                <i class="fas fa-bullseye me-3" style="color: #4CAF50;"></i>
                <p class="mb-0">Kami berharap aplikasi ini dapat mendorong masyarakat Kota Medan untuk lebih aktif berolahraga dan memanfaatkan fasilitas olahraga publik.</p>
            </div>
        </div>
        <div class="col-md-6">
            <img src="https://images.unsplash.com/photo-1531854316918-7474eacd8943?q=80&w=1932&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Lapangan Basket" style="max-width:100%; border-radius:5px; box-shadow:0 2px 4px rgba(0,0,0,0.1);"></div>
    </div>
</section>

<!-- Team Members Section -->
<section class="container my-5 py-5" id="anggota-kelompok">
    <h2 class="text-center mb-5">Our Team</h2>
    
    <div class="row justify-content-center">
        <!-- Ketua Kelompok -->
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card team-card text-center h-100 shadow">
                <div class="card-header bg-success text-white py-3">
                    <h5 class="mb-0">Ketua Kelompok</h5>
                </div>
                <div class="card-body">
                    <img src="images/fitzan.jpg" class="rounded-circle mb-3" width="150" height="150" alt="Fitzan Ashari">
                    <h4 class="card-title">Fitzan Ashari</h4>
                    <p class="card-text text-muted">TRPL 6A - 2205181004</p>
                    <div class="d-flex justify-content-center gap-3 mt-3">
                        <a href="mailto:fitzanashari@students.polmed.ac.id" class="btn btn-outline-danger btn-sm">
                            <i class="fas fa-envelope me-1"></i> Gmail
                        </a>
                        <a href="https://www.instagram.com/fitzan.ash46/" target="_blank" class="btn btn-outline-primary btn-sm">
                            <i class="fab fa-instagram me-1"></i> Instagram
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row justify-content-center">
        <!-- Anggota 1 -->
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card team-card text-center h-100 shadow">
                <div class="card-body">
                    <img src="images/rangga.jpg" class="rounded-circle mb-3" width="120" height="120" alt="Rangga Nugraha">
                    <h5 class="card-title">Rangga Nugraha</h5>
                    <p class="card-text text-muted">TRPL 6A - 2205181064</p>
                    <div class="d-flex justify-content-center gap-2 mt-3">
                        <a href="mailto:rangganugraha@students.polmed.ac.id" class="btn btn-outline-danger btn-sm">
                            <i class="fas fa-envelope"></i>
                        </a>
                        <a href="https://www.instagram.com/ranggaaarn/" target="_blank" class="btn btn-outline-primary btn-sm">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Anggota 2 -->
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card team-card text-center h-100 shadow">
                <div class="card-body">
                    <img src="images/fariz.jpg" class="rounded-circle mb-3" width="120" height="120" alt="Fariz Hari">
                    <h5 class="card-title">Fariz Hari</h5>
                    <p class="card-text text-muted">TRPL 6A - 2205181037</p>
                    <div class="d-flex justify-content-center gap-2 mt-3">
                        <a href="mailto:ranggahari@students.polmed.ac.id" class="btn btn-outline-danger btn-sm">
                            <i class="fas fa-envelope"></i>
                        </a>
                        <a href="https://instagram.com/fariz" target="_blank" class="btn btn-outline-primary btn-sm">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Anggota 3 -->
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card team-card text-center h-100 shadow">
                <div class="card-body">
                    <img src="images/Muliani.jpg" class="rounded-circle mb-3" width="120" height="120" alt="Muliani Safitri">
                    <h5 class="card-title">Muliani Safitri</h5>
                    <p class="card-text text-muted">TRPL 6A - 2205181025</p>
                    <div class="d-flex justify-content-center gap-2 mt-3">
                        <a href="mailto:mulianisafitri@students.polmed.ac.id" class="btn btn-outline-danger btn-sm">
                            <i class="fas fa-envelope"></i>
                        </a>
                        <a href="https://www.instagram.com/muliani.safitri/" target="_blank" class="btn btn-outline-primary btn-sm">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Anggota 4 -->
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card team-card text-center h-100 shadow">
                <div class="card-body">
                    <img src="images/Vharel2.jpg" class="rounded-circle mb-3" width="120" height="120" alt="Vharel Dhito">
                    <h5 class="card-title">Vharel Dhito</h5>
                    <p class="card-text text-muted">TRPL 6A - 2205181067</p>
                    <div class="d-flex justify-content-center gap-2 mt-3">
                        <a href="mailto:vahreldhito@students.polmed.ac.id" class="btn btn-outline-danger btn-sm">
                            <i class="fas fa-envelope"></i>
                        </a>
                        <a href="https://www.instagram.com/vharelz/" target="_blank" class="btn btn-outline-primary btn-sm">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Anggota 5 -->
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card team-card text-center h-100 shadow">
                <div class="card-body">
                    <img src="images/rahmi.jpg" class="rounded-circle mb-3" width="120" height="120" alt="Rahmi Sari Hayat">
                    <h5 class="card-title">Rahmi Sari Hayat</h5>
                    <p class="card-text text-muted">TRPL 6A - 2205181029</p>
                    <div class="d-flex justify-content-center gap-2 mt-3">
                        <a href="mailto:rahmisarihayat@students.polmed.ac.id" class="btn btn-outline-danger btn-sm">
                            <i class="fas fa-envelope"></i>
                        </a>
                        <a href="https://www.instagram.com/rahmisarih/" target="_blank" class="btn btn-outline-primary btn-sm">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Anggota 6 -->
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card team-card text-center h-100 shadow">
                <div class="card-body">
                    <img src="images/edar.jpg" class="rounded-circle mb-3" width="120" height="120" alt="Edar Sama Daya">
                    <h5 class="card-title">Edar Sama Daya</h5>
                    <p class="card-text text-muted">TRPL 6A - 2205181076</p>
                    <div class="d-flex justify-content-center gap-2 mt-3">
                        <a href="mailto:edarsamadaya@students.polmed.ac.id" class="btn btn-outline-danger btn-sm">
                            <i class="fas fa-envelope"></i>
                        </a>
                        <a href="https://www.instagram.com/edarz.11/" target="_blank" class="btn btn-outline-primary btn-sm">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

    <!-- Footer -->
    <footer class="footer" id="kontak">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5>Area Olahraga Publik Medan</h5>
                    <p>Aplikasi pemetaan area olahraga publik di Kota Medan untuk membantu masyarakat menemukan fasilitas olahraga terdekat.</p>
                </div>
                <div class="col-md-4">
                    <h5>Tautan</h5>
                    <ul class="list-unstyled">
                        <li><a href="#home" class="text-white">Beranda</a></li>
                        <li><a href="#peta" class="text-white">Peta</a></li>
                        <li><a href="#area-olahraga" class="text-white">Area Olahraga</a></li>
                        <li><a href="#statistik" class="text-white">Statistik</a></li>
                        <li><a href="#tentang" class="text-white">Tentang</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Kontak</h5>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-envelope me-2"></i> info@areaolahraga.medan.id</li>
                        <li><i class="fas fa-phone me-2"></i> (061) 123-4567</li>
                        <li><i class="fas fa-map-marker-alt me-2"></i> Jl. Balai Kota No. 1, Medan</li>
                    </ul>
                    <div class="mt-3">
                        <a href="#" class="text-white me-2"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-white me-2"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white me-2"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
            <hr class="mt-4 mb-4 bg-light">
            <div class="text-center">
                <p>&copy; 2025 Area Olahraga Publik Medan. Hak Cipta Dilindungi.</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
    <script>
        
        // Initialize the map centered on Medan
        const map = L.map('map').setView([3.5952, 98.6722], 13);

        // Add OpenStreetMap tile layer
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        // Create a marker group
        const markers = L.layerGroup().addTo(map);

        const locations = <?php echo json_encode($locations); ?>; // untuk daftar
const allMapLocations = <?php echo $allMapLocationsJSON; ?>; // untuk map

// Ikon custom
    const customIcon = L.divIcon({
    html: `
        <div style="position: relative; width: 28px; height: 36px;">
            <div style="
                background-color: #4CAF50;
                width: 28px;
                height: 28px;
                border-radius: 50% 50% 0 0;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-size: 14px;
                border: 1.8px solid white;
                box-shadow: 0 2px 6px rgba(0,0,0,0.4);
            ">
                <i class="fas fa-running"></i>
            </div>
            <div style="
                position: absolute;
                bottom: 0;
                left: 7px;
                width: 0;
                height: 0;
                border-left: 7px solid transparent;
                border-right: 7px solid transparent;
                border-top: 9px solid white;
            "></div>
        </div>
    `,
    className: '', // hilangkan class default Leaflet
    iconSize: [28, 36],
    iconAnchor: [14, 36],
    popupAnchor: [0, -36]
});

function addMarkersToMap() {
    markers.clearLayers();
    if (allMapLocations && allMapLocations.length > 0) {
        allMapLocations.forEach(location => {
            if (location.latitude && location.longitude) {
                const marker = L.marker([location.latitude, location.longitude], { icon: customIcon })
                    .bindPopup(`
                        <strong>${location.nama_area}</strong><br>
                        ${location.jenis_olahraga}<br>
                        ${location.alamat}<br>
                    `);
                markers.addLayer(marker);
            }
        });
        map.fitBounds(L.featureGroup(markers.getLayers()).getBounds().pad(0.1));
    }
}
        // Initialize markers
        addMarkersToMap();

        // Handle View on Map button clicks
        document.querySelectorAll('.view-on-map').forEach(button => {
            button.addEventListener('click', function() {
                const lat = parseFloat(this.getAttribute('data-lat'));
                const lng = parseFloat(this.getAttribute('data-lng'));
                const name = this.getAttribute('data-name');
                
                if (lat && lng) {
                    map.setView([lat, lng], 16);
                    
                    // Find the marker for this location and open its popup
                    markers.eachLayer(marker => {
                        const markerLatLng = marker.getLatLng();
                        if (markerLatLng.lat === lat && markerLatLng.lng === lng) {
                            marker.openPopup();
                        }
                    });
                    
                    // Scroll to map section
                    document.getElementById('peta').scrollIntoView({behavior: 'smooth'});
                }
            });
        });

        /// Filter functionality
document.getElementById('filterButton').addEventListener('click', filterLocations);
document.getElementById('resetButton').addEventListener('click', resetFilters);

function filterLocations() {
    const sportType = document.getElementById('sportType').value.trim().toLowerCase();
    const district = document.getElementById('district').value.trim().toLowerCase();
    const access = document.getElementById('access').value.trim().toLowerCase();

    // Filter location cards
    document.querySelectorAll('.location-card').forEach(card => {
        const cardSportRaw = card.getAttribute('data-sport').toLowerCase();
        const cardDistrictRaw = card.getAttribute('data-district').toLowerCase();
        const cardAccess = card.getAttribute('data-access').toLowerCase();

        const cardSportArray = cardSportRaw.split(',').map(s => s.trim());
        const cardDistrictArray = cardDistrictRaw.split(',').map(s => s.trim());

        const sportMatch = !sportType || cardSportArray.some(s => s.includes(sportType));
        const districtMatch = !district || cardDistrictArray.some(d => d === district);
        const accessMatch = !access || cardAccess === access;

        card.style.display = (sportMatch && districtMatch && accessMatch) ? 'block' : 'none';
    });

    // Filter map markers
    markers.clearLayers();

    locations.forEach(location => {
        const locationSportRaw = location.jenis_olahraga.toLowerCase();
        const locationDistrictRaw = location.kecamatan.toLowerCase();
        const locationAccess = location.akses_masyarakat.toLowerCase();

        const locationSportArray = locationSportRaw.split(',').map(s => s.trim());
        const locationDistrictArray = locationDistrictRaw.split(',').map(s => s.trim());

        const sportMatch = !sportType || locationSportArray.some(s => s.includes(sportType));
        const districtMatch = !district || locationDistrictArray.some(d => d === district);
        const accessMatch = !access || locationAccess === access;

        if (sportMatch && districtMatch && accessMatch) {
            const marker = L.marker([location.latitude, location.longitude], { icon: customIcon })
                .bindPopup(`
                    <strong>${location.nama_area}</strong><br>
                    ${location.jenis_olahraga}<br>
                    ${location.alamat}<br>
                `);
            markers.addLayer(marker);
        }
    });

    if (markers.getLayers().length > 0) {
        map.fitBounds(L.featureGroup(markers.getLayers()).getBounds().pad(0.1));
    }
}
        function resetFilters() {
            document.getElementById('sportType').value = '';
            document.getElementById('district').value = '';
            document.getElementById('access').value = '';
            
            // Show all location cards
            document.querySelectorAll('.location-card').forEach(card => {
                card.style.display = 'block';
            });
            
            // Reset map markers
            addMarkersToMap();
        }
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>
</html>