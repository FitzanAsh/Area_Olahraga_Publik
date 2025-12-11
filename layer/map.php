<?php
// Database configuration
$dbHost = "10.10.1.18";         
$dbUsername = "root";           
$dbPassword = "12345@Polmed";   
$dbName = "area_olahraga_publik";

// Create database connection
$conn = new mysqli($dbHost, $dbUsername, $dbPassword, $dbName);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set UTF-8 charset
mysqli_set_charset($conn, "utf8");

$keyword = isset($_GET['keyword']) ? $conn->real_escape_string($_GET['keyword']) : '';
$kecamatan_filter = isset($_GET['kecamatan']) ? $conn->real_escape_string($_GET['kecamatan']) : '';
$jenis_olahraga_filter = isset($_GET['jenis_olahraga']) ? $conn->real_escape_string($_GET['jenis_olahraga']) : '';
$kategori_filter = isset($_GET['kategori']) ? $conn->real_escape_string($_GET['kategori']) : '';

// Fungsi getPoints dengan filter yang lebih lengkap
function getPoints($conn, $keyword = '', $kecamatan = '', $jenis_olahraga = '', $kategori = '') {
    $query = "SELECT id, nama_area, jenis_olahraga, alamat, kecamatan, fasilitas, jam_operasional, 
              akses_masyarakat, rating, jml_ulasan, kategori_point, 
              ST_AsText(geom) as point_geom 
              FROM area_olahraga_point WHERE 1=1";
    
    if (!empty($keyword)) {
        $keyword = $conn->real_escape_string($keyword);
        $query .= " AND (nama_area LIKE '%$keyword%' 
                    OR jenis_olahraga LIKE '%$keyword%' 
                    OR alamat LIKE '%$keyword%')";
    }
    
    if (!empty($kecamatan)) {
        $kecamatan = $conn->real_escape_string($kecamatan);
        $query .= " AND kecamatan = '$kecamatan'";
    }
    
    if (!empty($jenis_olahraga)) {
        $jenis_olahraga = $conn->real_escape_string($jenis_olahraga);
        $query .= " AND jenis_olahraga = '$jenis_olahraga'";
    }
    
    if (!empty($kategori)) {
        $kategori = $conn->real_escape_string($kategori);
        $query .= " AND kategori_point = '$kategori'";
    }

    $result = $conn->query($query);
    
    $points = [];
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            preg_match('/POINT\(([^ ]+) ([^)]+)\)/', $row['point_geom'], $matches);
            if (count($matches) >= 3) {
                $row['latitude'] = $matches[1];   
                $row['longitude'] = $matches[2];  
                $points[] = $row;
            }
        }
    }
    return $points;
}

// Function to get unique values for filters
function getUniqueKecamatan($conn) {
    $query = "SELECT DISTINCT kecamatan FROM area_olahraga_point WHERE kecamatan IS NOT NULL AND kecamatan != '' ORDER BY kecamatan";
    $result = $conn->query($query);
    $kecamatan = [];
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $kecamatan[] = $row['kecamatan'];
        }
    }
    return $kecamatan;
}

function getUniqueJenisOlahraga($conn) {
    $query = "SELECT DISTINCT jenis_olahraga FROM area_olahraga_point WHERE jenis_olahraga IS NOT NULL AND jenis_olahraga != '' ORDER BY jenis_olahraga";
    $result = $conn->query($query);
    $jenis = [];
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $jenis[] = $row['jenis_olahraga'];
        }
    }
    return $jenis;
}

function getUniqueKategori($conn) {
    $query = "SELECT DISTINCT kategori_point FROM area_olahraga_point WHERE kategori_point IS NOT NULL AND kategori_point != '' ORDER BY kategori_point";
    $result = $conn->query($query);
    $kategori = [];
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $kategori[] = $row['kategori_point'];
        }
    }
    return $kategori;
}

// Function to get lines data
function getLines($conn) {
    $query = "SELECT l.id, l.nama_jalur, l.kategori, l.jenis_jalur, l.panjang_m, 
              ST_AsText(l.geom) as line_geom,
              p1.nama_area as nama_awal, p2.nama_area as nama_akhir,
              p1.kategori_point AS kategori_point_awal,
              p2.kategori_point AS kategori_point_akhir
              FROM area_olahraga_line l
              LEFT JOIN area_olahraga_point p1 ON l.id_point_awal = p1.id
              LEFT JOIN area_olahraga_point p2 ON l.id_point_akhir = p2.id";
    $result = $conn->query($query);
    
    $lines = [];
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $linestring = str_replace('LINESTRING(', '', $row['line_geom']);
            $linestring = str_replace(')', '', $linestring);
            $points = explode(',', $linestring);
            
            $coordinates = [];
            foreach($points as $point) {
                $point = trim($point);
                $latlon = explode(' ', $point);
                if (count($latlon) >= 2) {
                    $coordinates[] = [$latlon[1], $latlon[0]];
                }
            }
            
            $row['coordinates'] = $coordinates;
            $lines[] = $row;
        }
    }
    return $lines;
}

// Function to get polygons data
function getPolygons($conn) {
    $query = "SELECT p.id, p.nama_area, p.luas_m2, p.luas_ha, ST_AsText(p.geom) as poly_geom, 
              pt.nama_area as point_nama
              FROM area_olahraga_polygon p
              LEFT JOIN area_olahraga_point pt ON p.id_point = pt.id";
    $result = $conn->query($query);
    
    $polygons = [];
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $polyText = str_replace('POLYGON((', '', $row['poly_geom']);
            $polyText = str_replace('))', '', $polyText);
            $points = explode(',', $polyText);
            
            $coordinates = [];
            foreach($points as $point) {
                $point = trim($point);
                $latlon = explode(' ', $point);
                if (count($latlon) >= 2) {
                    $coordinates[] = [$latlon[1], $latlon[0]];
                }
            }
            
            $row['coordinates'] = $coordinates;
            $polygons[] = $row;
        }
    }
    return $polygons;
}

// Get data from database
$points = getPoints($conn, $keyword, $kecamatan_filter, $jenis_olahraga_filter, $kategori_filter);
$lines = getLines($conn);
$polygons = getPolygons($conn);

// Get unique values for dropdowns
$kecamatanList = getUniqueKecamatan($conn);
$jenisOlahragaList = getUniqueJenisOlahraga($conn);
$kategoriList = getUniqueKategori($conn);

// Close connection
$conn->close();

// Encode data as JSON for JavaScript
$pointsJson = json_encode($points);
$linesJson = json_encode($lines);
$polygonsJson = json_encode($polygons);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Area Olahraga Publik - Peta Geospasial</title>
    
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
    
    <style>
         * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            height: 98vh;
            display: flex;
            flex-direction: column;
        }
        
        #map {
            flex: 1;
            width: 100%;
            z-index: 1;
        }
        
        .header {
    display: flex;
    align-items: center;
    gap: 12px;
    background-color: #4CAF50;
    color: white; /* berlaku untuk teks dalam header */
    padding: 15px;
    text-align: center;
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
}

.header i {
    font-size: 28px;
    color: white; /* ganti agar terlihat di background hijau */
}

.header h1 {
    font-size: 24px;
    margin: 0;
}


        #searchContainer {
            position: absolute;
            top: 70px;
            left: 60px;
            z-index: 1000;
            display: flex;
            align-items: center;
        }

        input[type="text"] {
            padding: 12px 20px;
            font-size: 16px;
            width: 240px;
            border: 1px solid #ccc;
            border-radius: 25px 0 0 25px;
            outline: none;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        /* Khusus tombol di dalam #searchContainer */
#searchContainer button {
    padding: 12px 16px;
    background-color: #4CAF50;
    color: white;
    border: none;
    border-radius: 0 25px 25px 0;
    cursor: pointer;
    font-size: 18px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}

#searchContainer button:hover {
    background-color: #45a049;
}

#searchContainer button i {
    font-size: 18px;
}

/* Tombol umum lainnya (di luar search) */
body > button {
    padding: 10px 18px;
    background-color: #2196F3;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 16px;
    margin-top: 10px;
}

body > button:hover {
    background-color: #1e88e5;
}

        
        /* Custom Zoom Control */
        .custom-zoom-control {
            position: absolute;
            top: 70px;
            left: 10px;
            z-index: 1000;
            background: white;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        
        .zoom-btn {
            display: block;
            width: 36px;
            height: 36px;
            line-height: 36px;
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            user-select: none;
            color: #333;
        }
        
        .zoom-btn:hover {
            background-color: #f0f0f0;
        }
        
        .zoom-btn:first-child {
            border-bottom: 1px solid #ddd;
            border-radius: 5px 5px 0 0;
        }
        
        .zoom-btn:last-child {
            border-radius: 0 0 5px 5px;
        }
        
        /* Layer Control */
.layer-control {
    position: absolute;
    bottom: 20px;
    left: 20px;
    z-index: 1000;
    background: white;
    border-radius: 5px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.2);
    overflow: hidden;
}

.layer-control-button {
    padding: 10px;
    display: flex;
    align-items: center;
    cursor: pointer;
    font-weight: 500;
}

.layer-icon {
    margin-right: 8px;
    width: 24px;
    text-align: center;
}

.layer-menu-header {
    position: relative;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 14px;
    font-weight: bold;
    border-bottom: 1px solid #ccc;
}

.close-button {
    position: absolute;
    top: 10px;
    right: 14px;
    background: none;
    border: none;
    font-size: 20px;
    cursor: pointer;
    color: #333;
    line-height: 1;
}


input[type="checkbox"] {
    accent-color: #007BFF; /* Biru */
}

.layer-menu {
    display: none;
}


.layer-menu.active {
    display: block;
}

/* Base maps grid */
.base-maps {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 10px;
    padding: 10px;
}

.base-map-option {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 8px;
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 4px;
    cursor: pointer;
    transition: background 0.2s, border-color 0.2s;
    text-align: center;
}

.base-map-option:hover {
    background-color: #f0f0f0;
}

.base-map-option.active {
    background: #e3f2fd;
    border-color: #1976D2;
    color: #1976D2;
}

.map-thumb {
    width: 100%;
    max-width: 100px;
    height: 60px;
    object-fit: cover;
    border-radius: 4px;
    margin-bottom: 5px;
}

/* Layer section */
.layer-section {
    border-top: 1px solid #ddd;
    padding: 10px;
}

.layer-item {
    display: flex;
    align-items: center;
    margin-bottom: 8px;
}

.layer-item label {
    margin-left: 10px;
    cursor: pointer;
    flex: 1;
}

.sub-layer-items {
    padding-left: 30px;
    margin-top: 5px;
    display: none;
}

.sub-layer-items.active {
    display: block;
}

.section-title {
    font-weight: bold;
    display: block; /* agar bisa pakai margin bawah */
    margin-bottom: 10px;
}

        
       /* Sidebar Panel */
        .sidebar {
            position: absolute;
            top: 0;
            right: -400px;
            width: 400px;
            height: 100%;
            background: white;
            z-index: 999;
            box-shadow: -2px 0 10px rgba(0, 0, 0, 0.2);
            transition: right 0.3s ease;
            overflow-y: auto;
        }

        .sidebar.active {
            right: 0;
        }

        .sidebar-header {
            background: #4CAF50;
            color: white;
            padding: 15px;
            font-size: 18px;
            text-align: center;
            font-weight: bold;
        }

        /* Filter Section */
        .filter-section {
            padding: 20px;
            border-bottom: 1px solid #eee;
            background: #f9f9f9;
        }

        .filter-group {
            margin-bottom: 15px;
        }

        .filter-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #333;
        }

        .filter-group select,
        .filter-group input {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            box-sizing: border-box;
        }

        .filter-buttons {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: background-color 0.3s ease;
        }

        .btn-primary {
            background: #4CAF50;
            color: white;
            flex: 1;
        }

        .btn-primary:hover {
            background: #45a049;
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
            flex: 1;
        }

        .btn-secondary:hover {
            background: #5a6268;
        }

        /* Results Section */
        .results-section {
            padding: 15px;
        }

        .results-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }

        .results-count {
            font-size: 14px;
            color: #666;
        }

        /* Location Cards */
        .location-cards {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .location-card {
            background: white;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .location-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            border-color: #4CAF50;
        }

        .card-title {
            font-size: 16px;
            font-weight: bold;
            color: #333;
            margin-bottom: 8px;
        }

        .card-info {
            font-size: 14px;
            color: #666;
            margin-bottom: 4px;
            display: flex;
            align-items: center;
        }

        .card-info i {
            margin-right: 6px;
            width: 12px;
        }

        .card-rating {
            margin-top: 8px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .stars {
            color: #ffc107;
            font-size: 14px;
        }

        .rating-text {
            font-size: 12px;
            color: #888;
        }

        /* Toggle Button */
        /* Toggle Button Default (saat sidebar tertutup) */
.sidebar-toggle {
    position: absolute;
    top: 50%;
    right: 5px;
    z-index: 1000;
    background: #4CAF50;
    color: white;
    border: none;
    padding: 12px;
    border-radius: 50%;
    cursor: pointer;
    font-size: 16px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.2);
    transition: right 0.3s ease, background-color 0.3s ease;
}

/* Saat sidebar aktif, geser tombol toggle ke kiri sejauh lebar sidebar */
.sidebar.active + .sidebar-toggle {
    right: 405px; /* 400px (sidebar) + 5px margin */
}


        .sidebar-toggle:hover {
            background: #45a049;
        }

        /* Close Button */
        .close-btn {
            position: absolute;
            top: 15px;
            right: 15px;
            background: none;
            border: none;
            color: white;
            font-size: 20px;
            cursor: pointer;
            padding: 5px;
        }

        /* Loading overlay */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.9);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .loading-spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #4CAF50;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* No results message */
        .no-results {
            text-align: center;
            padding: 40px 20px;
            color: #666;
        }

        .no-results i {
            font-size: 48px;
            margin-bottom: 15px;
            color: #ccc;
        }

        
        /* Popup Styles */
        .custom-popup {
            max-width: 300px;
        }
        
        .popup-header {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }
        
        .popup-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #1976D2;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            font-size: 18px;
        }
        
        .popup-title {
            font-weight: bold;
            font-size: 16px;
        }
        
        .popup-content {
            margin-bottom: 15px;
        }
        
        .popup-info {
            margin-bottom: 5px;
            display: flex;
            align-items: start;
        }
        
        .popup-info i {
            width: 20px;
            margin-right: 8px;
            color: #666;
        }
        
        .popup-rating {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }
        
        .stars {
            color: #FFC107;
            margin-right: 8px;
        }
        
        .popup-actions {
            text-align: right;
        }
        
        .btn-detail {
            padding: 6px 12px;
            background: transparent;
            color: #1976D2;
            border: 1px solid #1976D2;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s;
        }
        
        .btn-detail:hover {
            background: #1976D2;
            color: white;
        }
        
        /* Detail Panel */
        .detail-panel {
            position: absolute;
            top: 0;
            left: -400px;
            width: 400px;
            height: 100%;
            background: white;
            z-index: 1001;
            box-shadow: 2px 0 10px rgba(0,0,0,0.2);
            transition: left 0.3s ease;
            display: flex;
            flex-direction: column;
        }
        
        .detail-panel.active {
            left: 0;
        }
        
        .detail-header {
            position: relative;
            padding: 20px;
            background: #4CAF50;
            color: white;
        }
        
        .detail-close {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 20px;
            cursor: pointer;
        }
        
        .detail-title {
            font-size: 22px;
            margin-bottom: 5px;
        }
        
        .detail-subtitle {
            font-size: 14px;
            opacity: 0.9;
        }
        
        .detail-rating {
            margin-top: 10px;
            display: flex;
            align-items: center;
        }
        
        .detail-content {
            flex: 1;
            overflow-y: auto;
        }
        
        .detail-tabs {
            display: flex;
            background: #f5f5f5;
            border-bottom: 1px solid #ddd;
        }
        
        .detail-tab {
            flex: 1;
            padding: 15px;
            text-align: center;
            cursor: pointer;
            font-weight: 500;
        }
        
        .detail-tab.active {
            background: white;
            border-bottom: 3px solid #4CAF50;
            color: #4CAF50;
        }
        
        .tab-content {
            display: none;
            padding: 20px;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .info-item {
            margin-bottom: 15px;
        }
        
        .info-label {
            font-weight: 500;
            margin-bottom: 5px;
            color: #666;
        }
        
        .info-value {
            color: #333;
        }
        
        .facility-item {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }
        
        .facility-icon {
            width: 30px;
            height: 30px;
            background: #e3f2fd;
            color: #2196F3;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
        }
        
        /* Review styles */
        .review-list {
            margin-bottom: 20px;
        }
        
        .review-item {
            border-bottom: 1px solid #eee;
            padding-bottom: 15px;
            margin-bottom: 15px;
        }
        
        .review-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
        }
        
        .review-author {
            font-weight: 500;
        }
        
        .review-date {
            color: #888;
            font-size: 13px;
        }
        
        .review-form {
            background: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }
        
        .form-control {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        
        textarea.form-control {
            height: 100px;
            resize: vertical;
        }
        
        .rating-input {
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
        }
        
        .rating-input label {
            cursor: pointer;
            font-size: 25px;
            color: #ddd;
            margin-right: 5px;
        }
        
        .rating-input label:hover,
        .rating-input label:hover ~ label,
        .rating-input input:checked ~ label {
            color: #FFC107;
        }
        
        .rating-input input {
            display: none;
        }
        
        .btn-submit {
            background: #1976D2;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
        }
        
        /* Legend */
        .map-legend {
  position: absolute;
  bottom: 20px;
  right: 360px; /* Geser ke kanan */
  background: white;
  padding: 10px 16px;
  border-radius: 8px;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
  display: flex;
  align-items: center;
  gap: 16px;
  font-size: 14px;
  z-index: 1000;
}

.legend-item {
  display: flex;
  align-items: center;
  gap: 6px;
}

.legend-line {
  width: 30px;
  height: 3px;
  background-color: black;
  border-radius: 2px;
}

.legend-line.dashed {
  background: none;
  border-top: 2px dashed;
  width: 30px;
  margin-top: 1px;
}

        
        /* Loading overlay */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255,255,255,0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }
        
        .loading-spinner {
            border: 5px solid #f3f3f3;
            border-top: 5px solid #1976D2;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .marker-label .label-text {
    font-family: 'Segoe UI', 'Roboto', sans-serif;
    color:#419e45;
    font-size: 13.5px;
    font-weight: 495;
    white-space: nowrap;
    text-shadow: 
        -0.5px -0.5px 0 #fff,  
         1px -1px 0 #fff,
        -1px  1px 0 #fff,
         1px  1px 0 #fff;
    margin-top: -30px;   
    margin-left: 22px;    
    line-height: 1.2;
}

.home-button {
    position: fixed;
    top: 70px;
    right: 12px;
    background-color: #f2f2f2;
    border: 1px solid #ccc;
    padding: 10px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    text-decoration: none;
    color: #000;
    z-index: 999;
    transition: background-color 0.3s;
}

.home-button:hover {
    background-color: #e0e0e0;
}

.home-button i {
    font-size: 20px;
}

@media screen and (max-width: 768px) {
    .header h1 {
        font-size: 18px;
    }

    #searchContainer {
        top: 70px;
        left: 5px;
        right: 10px;
        width: calc(100% - 20px);
        flex-direction: row;
        justify-content: center;
    }

    input[type="text"] {
        width: 60%;
        font-size: 14px;
    }

    #searchContainer button {
        font-size: 16px;
        padding: 10px 14px;
    }

    .custom-zoom-control {
        top: 68px;
        left: 10px;
    }

    .layer-control {
        left: 10px;
        bottom: 10px;
        width: 90%;
        max-width: 320px;
    }

    .base-maps {
        grid-template-columns: 1fr;
    }

    .sidebar {
        width: 100%;
        right: -100%;
    }

    .sidebar.active {
        right: 0;
    }

    .detail-panel {
        width: 100%;
        left: -100%;
    }

    .detail-panel.active {
        left: 0;
    }

    .team-container {
        justify-content: center;
        padding: 10px;
    }

    .team-member {
        width: 42%;
        max-width: 160px;
    }

    .map-legend {
        flex-direction: column;
        gap: 8px;
        padding: 8px;
        font-size: 13px;
    }

    .sidebar-toggle {
        width: 24px;
        height: 48px;
    }

    .member-avatar {
        width: 50px;
        height: 50px;
    }

    .popup-title {
        font-size: 14px;
    }

    .popup-content,
    .popup-info,
    .popup-actions {
        font-size: 13px;
    }

    .detail-tabs {
        flex-direction: column;
    }

    .detail-tab {
        padding: 12px;
        font-size: 14px;
    }

    .form-control {
        font-size: 13px;
        padding: 6px 10px;
    }

    .rating-input label {
        font-size: 20px;
    }
}
.home-button {
    top: 70px; /* sesuaikan agar tidak tabrakan dengan zoom/search */
    
}

.filter-title {
    margin: 0 0 10px 0;
    color: #333;
    padding-bottom: 8px;
    border-bottom: 2px solid #ccc;
    font-size: 18px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.results-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 2px solid #ccc;
    padding-bottom: 8px;
    margin-bottom: 12px;
}

.results-title {
    margin: 0;
    color: #333;
    font-size: 18px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.results-count {
    color: #555;
    font-size: 14px;
}


    </style>
</head>
<body>
    <div class="header">
    <i class="fas fa-map-marker-alt"></i>
        <h1>Area Olahraga Publik Kota Medan- Peta Geospasial</h1>
    </div>

    <div id="map"></div>

    <!-- Tombol Home -->
<a href="../index.php" class="home-button">
    <i class="fas fa-home"></i>
</a>

    
    <!-- Custom zoom control -->
    <div class="custom-zoom-control">
        <div class="zoom-btn" id="zoom-in">+</div>
        <div class="zoom-btn" id="zoom-out">−</div>
    </div>


<!-- Form Pencarian -->
<div id="searchContainer">
    <input type="text" id="searchInput" placeholder="Cari area olahraga...">
    <button id="searchButton">
        <i class="fas fa-search"></i>
    </button>
</div>

<div id="resultCards" style="margin-top: 10px;"></div>

    
    <!-- Layer control -->
<div class="layer-control">
    <div class="layer-control-button" id="toggle-layer-menu">
        <div class="layer-icon"><i class="fas fa-layer-group"></i></div>
        <span>Lapisan</span>
    </div>

    <div class="layer-menu" id="layer-menu">
        <!-- Tombol Close -->
        <div class="layer-menu-header">
            <span>Pilih Lapisan</span>
            <button id="close-layer-menu" class="close-button">&times;</button>
        </div>

        <div class="base-maps">
    <div class="base-map-option active" data-map="openstreet">
        <img src="https://tile.openstreetmap.org/5/15/10.png" alt="OpenStreet" class="map-thumb">
        <span>Medan</span>
    </div>
    <div class="base-map-option" data-map="positron">
        <img src="https://basemaps.cartocdn.com/light_all/5/15/10.png" alt="Positron" class="map-thumb">
        <span>Positron</span>
    </div>
    <div class="base-map-option" data-map="dark">
        <img src="https://basemaps.cartocdn.com/dark_all/5/15/10.png" alt="Dark" class="map-thumb">
        <span>Dark</span>
    </div>
    <div class="base-map-option" data-map="satellite">
        <img src="https://services.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/5/15/10" alt="Satellite" class="map-thumb">
        <span>Satelit</span>
    </div>
</div>

        <div class="layer-section">
        <span class="section-title">Pilih Jenis Vector</span>
            <div class="layer-item">
                <input type="checkbox" id="layer-point" checked>
                <label for="layer-point">Titik Olahraga</label>
            </div>
            <div class="layer-item">
                <input type="checkbox" id="layer-line" checked>
                <label for="layer-line">Jalan Akses</label>
            </div>

            <div class="sub-layer-items" id="line-categories">
                <div class="layer-item">
                    <input type="checkbox" id="line-category-umum" checked>
                    <label for="line-category-umum">Umum</label>
                </div>
                <div class="layer-item">
                    <input type="checkbox" id="line-category-olahraga">
                    <label for="line-category-olahraga">Track Lari</label>
                </div>
            </div>

            <div class="layer-item">
                <input type="checkbox" id="layer-polygon">
                <label for="layer-polygon">Area Olahraga</label>
            </div>
        </div>
    </div>
</div>

    
    <!-- Sidebar toggle button -->
    <div class="sidebar-toggle" id="sidebar-toggle">
        <i class="fas fa-chevron-left"></i>
    </div>
    
    <!-- Sidebar panel -->
<div class="sidebar" id="sidebar">
   <div class="sidebar-header">
            Pencarian Lokasi Olahraga
        </div>

        <!-- Filter Section -->
        <div class="filter-section">
    <form id="filterForm" method="GET">
        <h3 class="filter-title">
            <i class="fas fa-filter"></i> Filter Pencarian
        </h3>

                <div class="filter-group">
                    <label for="kecamatan">Kecamatan:</label>
                    <select id="kecamatan" name="kecamatan">
                        <option value="">Semua Kecamatan</option>
                        <?php foreach($kecamatanList as $kec): ?>
                            <option value="<?php echo htmlspecialchars($kec); ?>" 
                                    <?php echo ($kecamatan_filter == $kec) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($kec); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="filter-group">
                    <label for="jenis_olahraga">Jenis Olahraga:</label>
                    <select id="jenis_olahraga" name="jenis_olahraga">
                        <option value="">Semua Jenis</option>
                        <?php foreach($jenisOlahragaList as $jenis): ?>
                            <option value="<?php echo htmlspecialchars($jenis); ?>" 
                                    <?php echo ($jenis_olahraga_filter == $jenis) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($jenis); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="filter-group">
                    <label for="kategori">Kategori:</label>
                    <select id="kategori" name="kategori">
                        <option value="">Semua Kategori</option>
                        <?php foreach($kategoriList as $kat): ?>
                            <option value="<?php echo htmlspecialchars($kat); ?>" 
                                    <?php echo ($kategori_filter == $kat) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($kat); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="filter-buttons">
                    <button type="submit" class="btn btn-primary">Cari</button>
                    <button type="button" class="btn btn-secondary" onclick="resetFilters()">Reset</button>
                </div>
            </form>
        </div>

        <!-- Results Section -->
        <!-- Pastikan sudah ada Font Awesome di <head> -->
<div class="results-section">
    <div class="results-header">
        <h3 class="results-title">
            <i class="fas fa-map-marker-alt"></i> Hasil Pencarian
        </h3>
        <span class="results-count">
            <?php echo count($points); ?> lokasi ditemukan
        </span>
    </div>
</div>


            <div class="location-cards" id="locationCards">
                <?php if (count($points) > 0): ?>
                    <?php foreach($points as $point): ?>
            <div class="location-card" 
                 data-lat="<?php echo $point['longitude']; ?>" 
                 data-lng="<?php echo $point['latitude']; ?>"
                 onclick="zoomToLocation(<?php echo $point['longitude']; ?>, <?php echo $point['latitude']; ?>)">
                            
                            <div class="card-title"><?php echo htmlspecialchars($point['nama_area']); ?></div>
                            
                            <div class="card-info">
                                <i>🏃</i>
                                <?php echo htmlspecialchars($point['jenis_olahraga']); ?>
                            </div>
                            
                            <div class="card-info">
                                <i>📍</i>
                                <?php echo htmlspecialchars($point['kecamatan']); ?>
                            </div>
                            
                            <div class="card-info">
                                <i>📍</i>
                                <?php echo htmlspecialchars($point['alamat']); ?>
                            </div>
                            
                            <?php if($point['rating'] && $point['jml_ulasan']): ?>
                                <div class="card-rating">
                                    <span class="stars">
                                        <?php 
                                        $rating = floatval($point['rating']);
                                        $fullStars = floor($rating);
                                        $halfStar = ($rating - $fullStars) >= 0.5;
                                        
                                        for($i = 0; $i < $fullStars; $i++) echo '★';
                                        if($halfStar) echo '☆';
                                        for($i = $fullStars + ($halfStar ? 1 : 0); $i < 5; $i++) echo '☆';
                                        ?>
                                    </span>
                                    <span class="rating-text">(<?php echo $point['jml_ulasan']; ?> ulasan)</span>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="no-results">
                        <div style="font-size: 48px; margin-bottom: 15px;">🔍</div>
                        <h3>Tidak ada hasil ditemukan</h3>
                        <p>Coba ubah kriteria pencarian Anda</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>


    
    <!-- Detail panel -->
    <div class="detail-panel" id="detail-panel">
        <div class="detail-header">
            <div class="detail-close" id="detail-close"><i class="fas fa-times"></i></div>
            <h2 class="detail-title" id="detail-title">Nama Area</h2>
            <div class="detail-subtitle" id="detail-subtitle">Jenis Olahraga</div>
            <div class="detail-rating">
                <div class="stars" id="detail-stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="far fa-star"></i>
                </div>
                <span id="detail-review-count">(120 ulasan)</span>
            </div>
        </div>
        <div class="detail-tabs">
            <div class="detail-tab active" data-tab="summary">Ringkasan</div>
            <div class="detail-tab" data-tab="reviews">Ulasan</div>
            <div class="detail-tab" data-tab="about">Tentang</div>
        </div>
        <div class="detail-content">
            <div class="tab-content active" id="tab-summary">
                <div class="info-item">
                    <div class="info-label">Alamat</div>
                    <div class="info-value" id="detail-alamat">-</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Kecamatan</div>
                    <div class="info-value" id="detail-kecamatan">-</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Jam Operasional</div>
                    <div class="info-value" id="detail-jam">-</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Akses Masyarakat</div>
                    <div class="info-value" id="detail-akses">-</div>
                </div>
            </div>
            <div class="tab-content" id="tab-reviews">
                <div class="review-list" id="review-list">
                    <div class="review-item">
                        <div class="review-header">
                            <div class="review-author">John Doe</div>
                            <div class="review-date">10 Mei 2023</div>
                        </div>
                        <div class="stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="far fa-star"></i>
                        </div>
                        <div class="review-text">
                            Tempatnya sangat bagus dan terawat. Cocok untuk berolahraga.
                        </div>
                    </div>
                </div>
                <div class="review-form">
                    <h3>Tulis Ulasan Anda</h3>
                    <form id="review-form">
                        <input type="hidden" id="review-point-id" value="">
                        <div class="form-group">
                            <label class="form-label">Nama</label>
                            <input type="text" class="form-control" id="review-name" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Rating</label>
                            <div class="rating-input">
                                <input type="radio" id="star5" name="rating" value="5" required>
                                <label for="star5"><i class="fas fa-star"></i></label>
                                <input type="radio" id="star4" name="rating" value="4">
                                <label for="star4"><i class="fas fa-star"></i></label>
                                <input type="radio" id="star3" name="rating" value="3">
                                <label for="star3"><i class="fas fa-star"></i></label>
                                <input type="radio" id="star2" name="rating" value="2">
                                <label for="star2"><i class="fas fa-star"></i></label>
                                <input type="radio" id="star1" name="rating" value="1">
                                <label for="star1"><i class="fas fa-star"></i></label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Komentar</label>
                            <textarea class="form-control" id="review-comment" required></textarea>
                        </div>
                        <button type="submit" class="btn-submit">Kirim Ulasan</button>
                    </form>
                </div>
            </div>
            <div class="tab-content" id="tab-about">
                <div class="info-item">
                    <div class="info-label">Fasilitas</div>
                    <div class="facility-list" id="detail-fasilitas">
                        <!-- Facilities will be added here dynamically -->
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">Luas Area</div>
                    <div class="info-value">
                        <span id="detail-luas-m2">-</span> m² (<span id="detail-luas-ha">-</span> ha)
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="custom-buttons" style="position: absolute; bottom: 20px; left: 230px; z-index: 1000;">
  <div style="display: flex; gap: 10px;">
    <button id="btnTerminal" style="padding: 8px 12px; background-color: #607D8B; color: white; border: none; border-radius: 6px; cursor: pointer;">
      <i class="fas fa-bus"></i> Terminal
    </button>
    <button id="btnPendidikan" style="padding: 8px 12px; background-color: #7E57C2; color: white; border: none; border-radius: 6px; cursor: pointer;">
      <i class="fas fa-graduation-cap"></i> Pendidikan
    </button>
  </div>
</div>
    
    <!-- Map legend -->
    <div class="map-legend">
  <div class="legend-item">
    <div class="legend-line" style="background-color:rgb(5, 91, 220);"></div>
    <span>Jalan Raya</span>
  </div>
  <div class="legend-item">
    <div class="legend-line" style="background-color:rgb(246, 213, 0);"></div>
    <span>Jalan Lingkungan</span>
  </div>
  <div class="legend-item">
    <div class="legend-line dashed" style="border-top-color: #C41515;"></div>
    <span>Jalan Setapak</span>
  </div>
</div>

    <!-- Loading overlay -->
    <div class="loading-overlay" id="loading-overlay">
        <div class="loading-spinner"></div>
    </div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fuse.js/dist/fuse.min.js"></script>
    <script>
const lineLayer = L.layerGroup();

const connectedLines = {
    'Terminal': [],
    'Pendidikan': []
};

    // Kamus sinonim
    const sinonim = {
    "lari": "jogging",
    "bola": "sepak bola",
    "futsal": "sepak bola mini",
    "renang": "berenang",
    "bulu tangkis": "badminton",
    "volley": "voli",
    "basket": "bola basket",
    "lapangan futsal": "futsal court",
    "gim": "gymnasium",
    "lapangan sepak bola": "lapangan bola",
    "fitness center": "pusat kebugaran",
    "stamina": "daya tahan tubuh",
    "snowboarding": "ski",
    "hoki": "hockey",
    "karate": "beladiri karate",
    "taekwondo": "beladiri taekwondo",
    "kolam renang": "swimming pool",
    "tenis meja": "pingpong",
    "lapangan bulu tangkis": "badminton court",
    "park": "taman",
    "stadium": "stadion",
    "arena": "sports complex",
    "outdoor activities": "aktivitas luar ruangan",
    "indoor sports": "olahraga dalam ruangan",
    "water sports": "olahraga air",
    "recreational sports": "olahraga rekreasi",
    "open 24 hours": "buka 24 jam",
    "whistle": "peluit",
    "running shoes": "sepatu lari",
    "soccer ball": "bola sepak",
    "basketball": "bola basket",
    "badminton racket": "raket bulu tangkis",
    "well-maintained": "terawat",
    "affordable price": "harga terjangkau",
    "open space": "terbuka",
    "parking area": "tempat parkir",
    "accessibility": "aksesibilitas",
    "lapangan": "area",
    "jogging": "olahraga",
    "area": "tempat"
};

    // Fungsi ganti kata sesuai sinonim
    function gantiSinonim(keyword) {
        const kata = keyword.toLowerCase().split(" ");
        return kata.map(k => sinonim[k] || k).join(" ");
    }

    // Fungsi untuk menyembunyikan semua garis dan uncheck checkbox-nya
function hideAllLines() {
    // Hapus semua layer polyline
    lineLayerUmum.clearLayers();
    lineLayerOlahraga.clearLayers();

    // Remove layer dari peta (jika masih aktif)
    if (map.hasLayer(lineLayerUmum)) map.removeLayer(lineLayerUmum);
    if (map.hasLayer(lineLayerOlahraga)) map.removeLayer(lineLayerOlahraga);

    // Uncheck semua checkbox line
    const lineMainCheckbox = document.getElementById('layer-line');
    const lineUmumCheckbox = document.getElementById('line-category-umum');
    const lineOlahragaCheckbox = document.getElementById('line-category-olahraga');

    if (lineMainCheckbox) lineMainCheckbox.checked = false;
    if (lineUmumCheckbox) lineUmumCheckbox.checked = false;
    if (lineOlahragaCheckbox) lineOlahragaCheckbox.checked = false;

    // Reset status toggle terminal & pendidikan jika ada
    terminalShown = false;
    pendidikanShown = false;
}

document.getElementById('searchButton').addEventListener('click', function () {
    let keyword = document.getElementById('searchInput').value.toLowerCase().trim();
    keyword = gantiSinonim(keyword);

    pointLayer.clearLayers();

    if (!keyword) {
        lineLayerUmum.clearLayers();
        if (!map.hasLayer(lineLayerUmum)) map.addLayer(lineLayerUmum);
        createPoints(points);
        createLines();
        return;
    }

    hideAllLines();

    const fuse = new Fuse(points, {
        keys: ['nama_area', 'jenis_olahraga', 'kecamatan', 'alamat'],
        threshold: 0.5
    });

    const results = fuse.search(keyword);
    const filteredPoints = results.map(result => result.item);

    if (filteredPoints.length === 0) {
        alert("Tidak ditemukan hasil untuk: " + keyword);
    } else {
        createPoints(filteredPoints);

        const first = filteredPoints[0];
        if (first.latitude && first.longitude) {
            if (!map.hasLayer(pointLayer)) {
                map.addLayer(pointLayer);
            }

            // Animasi zoom halus ke titik yang ditemukan
            map.flyTo([first.latitude, first.longitude], 17, {
                duration: 1, // Durasi animasi dalam detik
                easeLinearity: 0.25, // Tingkat kelancaran animasi
                noMoveStart: false // Memulai animasi segera
            });

            // Buka popup setelah animasi selesai
            setTimeout(() => {
                pointLayer.eachLayer(marker => {
                    const latlng = marker.getLatLng();
                    if (Math.abs(latlng.lat - first.latitude) < 0.0001 && 
                        Math.abs(latlng.lng - first.longitude) < 0.0001) {
                        marker.openPopup();
                    }
                });
            }, 1000); // Sesuaikan waktu dengan durasi animasi
        }
    }
});

        // Data from PHP
        const points = <?php echo $pointsJson; ?>;
        const lines = <?php echo $linesJson; ?>;
        const polygons = <?php echo $polygonsJson; ?>;

        function resetFilters() {
            // Clear all form inputs
            document.getElementById('keyword').value = '';
            document.getElementById('kecamatan').selectedIndex = 0;
            document.getElementById('jenis_olahraga').selectedIndex = 0;
            document.getElementById('kategori').selectedIndex = 0;
            
            // Submit form to reload with no filters
            window.location.href = window.location.pathname;
        }

        function zoomToLocation(lat, lng) {
            // Convert coordinates and zoom to location
            map.setView([parseFloat(lng), parseFloat(lat)], 16);
            
            // Close sidebar on mobile
            if (window.innerWidth < 768) {
                toggleSidebar();
            }
        }
        
        // Marker icon classes
            const markerIcons = {
    'Olahraga': L.divIcon({
        className: 'custom-marker',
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
                color:rgb(255, 255, 255);
                font-size: 14px;
                border: 1.8px solid rgb(255, 255, 255);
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
                border-top: 9px solid rgb(255, 255, 255);
            "></div>
        </div>
        `,
        iconSize: [28, 36],
        iconAnchor: [14, 36],
        popupAnchor: [0, -36]
    }),
    'Terminal': L.divIcon({
        className: 'custom-marker',
        html: `
        <div style="position: relative; width: 28px; height: 36px;">
            <div style="
                background-color: #607D8B;
                width: 28px;
                height: 28px;
                border-radius: 50% 50% 0 0;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-size: 14px;
                box-shadow: 0 2px 6px rgba(0,0,0,0.4); /* shadow lembut */
                outline: 1.3px solid white; 
            ">
                <i class="fas fa-bus"></i>
            </div>
            <div style="
                position: absolute;
                bottom: 0;
                left: 7px;
                width: 0;
                height: 0;
                border-left: 7px solid transparent;
                border-right: 7px solid transparent;
                border-top: 9px solid #607D8B;
            "></div>
        </div>
        `,
        iconSize: [28, 36],
        iconAnchor: [14, 36],
        popupAnchor: [0, -36]
    }),
    'Pendidikan': L.divIcon({
        className: 'custom-marker',
        html: `
        <div style="position: relative; width: 28px; height: 36px;">
            <div style="
                background-color: #7E57C2;
                width: 28px;
                height: 28px;
                border-radius: 50% 50% 0 0;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-size: 14px;
                box-shadow: 0 2px 6px rgba(0,0,0,0.4); /* shadow lembut */
                outline: 1.3px solid white; 
            ">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <div style="
                position: absolute;
                bottom: 0;
                left: 7px;
                width: 0;
                height: 0;
                border-left: 7px solid transparent;
                border-right: 7px solid transparent;
                border-top: 9px solid #7E57C2;
            "></div>
        </div>
        `,
        iconSize: [28, 36],
        iconAnchor: [14, 36],
        popupAnchor: [0, -36]
    }),
    'default': L.divIcon({
        className: 'custom-marker',
        html: `
        <div style="position: relative; width: 28px; height: 36px;">
            <div style="
                background-color: #F44336;
                width: 28px;
                height: 28px;
                border-radius: 50% 50% 0 0;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-size: 14px;
                box-shadow: 0 2px 6px rgba(0,0,0,0.4); /* shadow lembut */
                outline: 1.3px solid white; 
            ">
                <i class="fas fa-map-marker-alt"></i>
            </div>
            <div style="
                position: absolute;
                bottom: 0;
                left: 7px;
                width: 0;
                height: 0;
                border-left: 7px solid transparent;
                border-right: 7px solid transparent;
                border-top: 9px solid #F44336;
            "></div>
        </div>
        `,
        iconSize: [28, 36],
        iconAnchor: [14, 36],
        popupAnchor: [0, -36]
    })
};

        // Line styles
        const lineStyles = {
            'jalan raya': {
                color: 'rgb(5, 91, 220)',
                weight: 4.5,
                opacity: 1
            },
            'jalan lingkungan': {
                color: 'rgb(246, 189, 0)',
                weight: 4,
                opacity: 1
            },
            'jalan setapak': {
                color: '#F44336',
                weight: 3,
                opacity: 0.8,
                dashArray: '5, 5'
            }
        };
        
        // Category colors
        const categoryColors = {
            //'Umum': '#FF9800',
            //'Olahraga': '#9C27B0'
        };
        
        // Initialize map
        const map = L.map('map').setView([3.5952, 98.6722], 12); // Medan center coordinates
        
        // Base layers
        const baseLayers = {
            'openstreet': L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }),
            'positron': L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors, &copy; <a href="https://carto.com/attribution">CARTO</a>'
            }),
            'dark': L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors, &copy; <a href="https://carto.com/attribution">CARTO</a>'
            }),
            'satellite': L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                attribution: 'Tiles &copy; Esri &mdash; Source: Esri, i-cubed, USDA, USGS, AEX, GeoEye, Getmapping, Aerogrid, IGN, IGP, UPR-EGP, and the GIS User Community'
            })
        };
        
        // Add default base layer
        baseLayers['openstreet'].addTo(map);

        
        // Create layer groups
        const pointLayer = L.layerGroup().addTo(map);
        const lineLayerUmum = L.layerGroup().addTo(map);
        const lineLayerOlahraga = L.layerGroup();
        const polygonLayer = L.layerGroup();
        
        // Active point ID
        let activePointId = null;
        
        // Function to create a star rating display
        function getStarRating(rating) {
            let stars = '';
            for (let i = 1; i <= 5; i++) {
                if (i <= rating) {
                    stars += '<i class="fas fa-star"></i>';
                } else if (i - rating < 1) {
                    stars += '<i class="fas fa-star-half-alt"></i>';
                } else {
                    stars += '<i class="far fa-star"></i>';
                }
            }
            return stars;
        }

        function createPoints(data = points) {
    pointLayer.clearLayers();
    data.forEach(point => {
        const lat = parseFloat(point.latitude);
        const lon = parseFloat(point.longitude);
        if (isNaN(lat) || isNaN(lon)) return;

        const kategori = point.kategori_point;
        const icon = markerIcons[kategori] || markerIcons.default;
        const marker = L.marker([lat, lon], { icon });

        // Buat popup
        const popupContent = `
            <div class="custom-popup">
                <div class="popup-header">
                    <div class="popup-icon">
                        <i class="${kategori === 'Olahraga' ? 'fas fa-running' :
                                    kategori === 'Terminal' ? 'fas fa-bus' :
                                    kategori === 'Pendidikan' ? 'fas fa-graduation-cap' :
                                    'fas fa-map-marker-alt'}"></i>
                    </div>
                    <div class="popup-title">${point.nama_area}</div>
                </div>
                <div class="popup-content">
                    <div class="popup-info"><i class="fas fa-map-signs"></i> <span>${point.jenis_olahraga || 'Lokasi'}</span></div>
                    <div class="popup-info"><i class="fas fa-map-marker-alt"></i> <span>${point.alamat || '-'}</span></div>
                    <div class="popup-info"><i class="far fa-clock"></i> <span>${point.jam_operasional || '-'}</span></div>
                    <div class="popup-info"><i class="fas fa-door-open"></i> <span>${point.akses_masyarakat || '-'}</span></div>
                </div>
                <div class="popup-rating">
                    <div class="stars">${getStarRating(point.rating)}</div>
                    <span>(${point.jml_ulasan || 0} ulasan)</span>
                </div>
                <div class="popup-actions">
                    <button class="btn-detail" data-id="${point.id}">Detail</button>
                </div>
            </div>
        `;
        marker.bindPopup(popupContent);

        // Label nama area
        const label = L.marker([lat, lon], {
            icon: L.divIcon({
                className: 'marker-label',
                html: `<div class="label-text">${point.nama_area}</div>`,
                iconAnchor: [0, 0]
            }),
            interactive: false
        });

        // Gabungkan marker dan label
        const markerWithLabel = L.layerGroup([marker, label]);

        // Event klik marker: munculkan label sementara jika zoom > 13
        marker.on('click', () => {
            if (map.getZoom() > 13) {
                const labelZoom = L.divIcon({
                    className: 'marker-label',
                    html: `<div style="background-color: rgba(255,255,255,0.8); padding: 3px 6px; border-radius: 3px; font-weight: bold; font-size: 12px; white-space: nowrap;">${point.nama_area}</div>`,
                    iconSize: [100, 20],
                    iconAnchor: [0, 30]
                });

                const labelMarker = L.marker([lat, lon], { icon: labelZoom, zIndexOffset: -1000 });
                pointLayer.addLayer(labelMarker);

                setTimeout(() => {
                    pointLayer.removeLayer(labelMarker);
                }, 5000);
            }
        });

        // Tambahkan marker ke layer sesuai kategori
        if (kategori === "Terminal") {
            terminalLayer.addLayer(markerWithLabel); // Simpan marker dalam layer, tapi jangan langsung tampilkan
        } else if (kategori === "Pendidikan") {
            pendidikanLayer.addLayer(markerWithLabel); // Simpan marker dalam layer, tapi jangan langsung tampilkan
        } else {
            markerWithLabel.addTo(map);               // Langsung tampilkan di peta
            pointLayer.addLayer(markerWithLabel);     // Hanya tambahkan yang ditampilkan
        }
    });
}
const terminalLayer = L.layerGroup();
const pendidikanLayer = L.layerGroup();

let terminalShown = false;
let pendidikanShown = false;
   
// Ambil data lines dari PHP yang di-encode menjadi JSON
const linesData = <?php echo $linesJson; ?>;


// Fungsi untuk mengonversi data garis menjadi polyline dan menambahkannya ke peta
function convertToPolyline(coordinates) {
    return L.polyline(coordinates, { color: 'blue' }); // Ganti warna sesuai kebutuhan
}

// Fungsi untuk menampilkan atau menyembunyikan garis dan marker berdasarkan kategori
function filterCategory(category) {
    const lines = linesData.filter(line => line.kategori === category); // Filter data berdasarkan kategori

    if (category === 'Terminal') {
        terminalShown = !terminalShown; // Toggle status

        if (terminalShown) {
            // Menambahkan garis ke peta
            lines.forEach(lineData => {
                const line = convertToPolyline(lineData.coordinates);
                line.addTo(map); // Menambahkan polyline ke map
                connectedLines['Terminal'].push(line); // Simpan polyline
            });
            // Menambahkan marker ke peta
            if (!map.hasLayer(terminalLayer)) {
                terminalLayer.addTo(map);  // Menambahkan layer marker Terminal
            }
        } else {
            // Menghapus garis dari peta
            connectedLines['Terminal'].forEach(line => line.remove());
            connectedLines['Terminal'] = []; // Kosongkan array
            // Menghapus marker dari peta
            terminalLayer.clearLayers();  // Hapus semua marker di layer terminal
            map.removeLayer(terminalLayer); // Hapus layer dari peta
        }
    } else if (category === 'Pendidikan') {
        pendidikanShown = !pendidikanShown; // Toggle status

        if (pendidikanShown) {
            // Menambahkan garis ke peta
            lines.forEach(lineData => {
                const line = convertToPolyline(lineData.coordinates);
                line.addTo(map); // Menambahkan polyline ke map
                connectedLines['Pendidikan'].push(line); // Simpan polyline
            });
            // Menambahkan marker ke peta
            if (!map.hasLayer(pendidikanLayer)) {
                pendidikanLayer.addTo(map);  // Menambahkan layer marker Pendidikan
            }
        } else {
            // Menghapus garis dari peta
            connectedLines['Pendidikan'].forEach(line => line.remove());
            connectedLines['Pendidikan'] = []; // Kosongkan array
            // Menghapus marker dari peta
            pendidikanLayer.clearLayers();  // Hapus semua marker di layer pendidikan
            map.removeLayer(pendidikanLayer); // Hapus layer dari peta
        }
    }

    showCategory(category); // Update tampilan kategori yang dipilih
}

// Fungsi untuk menampilkan kategori yang dipilih (hanya satu kategori yang tampil)
function showCategory(category) {
    if (category === "Terminal") {
        if (!map.hasLayer(terminalLayer)) map.addLayer(terminalLayer); // Tampilkan layer terminal
        if (map.hasLayer(pendidikanLayer)) map.removeLayer(pendidikanLayer); // Sembunyikan layer pendidikan
    } else if (category === "Pendidikan") {
        if (!map.hasLayer(pendidikanLayer)) map.addLayer(pendidikanLayer); // Tampilkan layer pendidikan
        if (map.hasLayer(terminalLayer)) map.removeLayer(terminalLayer); // Sembunyikan layer terminal
    }
}

// Event listener untuk tombol Terminal
document.getElementById('btnTerminal').addEventListener('click', () => {
    filterCategory('Terminal');
});

// Event listener untuk tombol Pendidikan
document.getElementById('btnPendidikan').addEventListener('click', () => {
    filterCategory('Pendidikan');
});


function createLines() {
    lineLayerUmum.clearLayers();
    lineLayerOlahraga.clearLayers();

    lines.forEach(line => {
        // ⛔ Skip garis jika melibatkan Terminal atau Pendidikan
        const skipCategories = ['Terminal', 'Pendidikan'];
        if (
            skipCategories.includes(line.kategori_point_awal) ||
            skipCategories.includes(line.kategori_point_akhir)
        ) {
            return;
        }

        const coordinates = line.coordinates.map(coord => [parseFloat(coord[1]), parseFloat(coord[0])]);
        if (coordinates.length < 2) return;

        const styleBase = lineStyles[line.jenis_jalur.toLowerCase()] || {
            color: '#999',
            weight: 3,
            opacity: 0.8
        };

        const style = {
            ...styleBase,
            color: categoryColors[line.kategori] || styleBase.color
        };

        const polyline = L.polyline(coordinates, style);

        if (line.kategori === 'Umum') {
            lineLayerUmum.addLayer(polyline);
        } else if (line.kategori === 'Olahraga') {
            lineLayerOlahraga.addLayer(polyline);
        }

        polyline.bindPopup(`
            <div>
                <strong>${line.nama_jalur || 'Jalur'}</strong><br>
                Panjang: ${line.panjang_m || '-'} m<br>
            </div>
        `);
    });
}

        
        // Create polygons
        function createPolygons() {
            polygonLayer.clearLayers();
            
            polygons.forEach(poly => {
                const coordinates = poly.coordinates.map(coord => [parseFloat(coord[1]), parseFloat(coord[0])]);
                
                // Skip if coordinates are invalid
                if (coordinates.length < 3) return;
                
                const polygon = L.polygon(coordinates, {
                    color: '#4CAF50',
                    weight: 2,
                    opacity: 0.7,
                    fillColor: '#8BC34A',
                    fillOpacity: 0.4
                });
                
                polygon.bindPopup(`
                    <div>
                        <strong>${poly.nama_area || 'Area'}</strong><br>
                        Luas: ${poly.luas_m2 || '-'} m² (${poly.luas_ha || '-'} ha)<br>
                        Lokasi: ${poly.point_nama || '-'}
                    </div>
                `);
                
                polygonLayer.addLayer(polygon);
            });
        }
        
        // Filter lines for specific point
        function filterLinesForPoint(pointId) {
            lineLayerUmum.clearLayers();
            lineLayerOlahraga.clearLayers();
            
            lines.forEach(line => {
                if (line.id_point_awal == pointId || line.id_point_akhir == pointId) {
                    const coordinates = line.coordinates.map(coord => [parseFloat(coord[1]), parseFloat(coord[0])]);
                    
                    // Skip if coordinates are invalid
                    if (coordinates.length < 2) return;
                    
                    // Get line style based on jenis_jalur
                    const styleBase = lineStyles[line.jenis_jalur.toLowerCase()] || {
                        color: '#999',
                        weight: 3,
                        opacity: 0.8
                    };
                    
                    // Add color based on category
                    const style = {
                        ...styleBase,
                        color: categoryColors[line.kategori] || styleBase.color
                    };
                    
                    const polyline = L.polyline(coordinates, style);
                    
                    // Add to the appropriate layer based on category
                    if (line.kategori === 'Umum') {
                        lineLayerUmum.addLayer(polyline);
                    } else if (line.kategori === 'Olahraga') {
                        lineLayerOlahraga.addLayer(polyline);
                    }
                }
            });
        }
        
        // Get point details
        function getPointDetails(pointId) {
            return points.find(p => p.id == pointId);
        }
        
        // Get polygon details for a point
        function getPolygonForPoint(pointId) {
            return polygons.find(p => p.id_point == pointId);
        }
        
        // Load reviews for a point
        function loadReviews(pointId) {
            const reviewList = document.getElementById('review-list');
            reviewList.innerHTML = '<div class="loading-spinner" style="margin: 20px auto;"></div>';
            
            // AJAX request to get reviews
            const xhr = new XMLHttpRequest();
            xhr.open('GET', `get_reviews.php?point_id=${pointId}`, true);
            
            xhr.onload = function() {
                if (this.status === 200) {
                    try {
                        const reviews = JSON.parse(this.responseText);
                        if (reviews.length > 0) {
                            let reviewsHtml = '';
                            reviews.forEach(review => {
                                const date = new Date(review.tanggal);
                                const formattedDate = date.toLocaleDateString('id-ID', { 
                                    day: 'numeric', 
                                    month: 'long', 
                                    year: 'numeric' 
                                });
                                
                                reviewsHtml += `
                                    <div class="review-item">
                                        <div class="review-header">
                                            <div class="review-author">${review.nama_pengguna}</div>
                                            <div class="review-date">${formattedDate}</div>
                                        </div>
                                        <div class="stars">
                                            ${getStarRating(review.rating)}
                                        </div>
                                        <div class="review-text">
                                            ${review.komentar}
                                        </div>
                                    </div>
                                `;
                            });
                            reviewList.innerHTML = reviewsHtml;
                        } else {
                            reviewList.innerHTML = '<p class="text-center">Belum ada ulasan untuk lokasi ini.</p>';
                        }
                    } catch (e) {
                        reviewList.innerHTML = '<p class="text-center">Gagal memuat ulasan.</p>';
                    }
                } else {
                    reviewList.innerHTML = '<p class="text-center">Gagal memuat ulasan.</p>';
                }
            };
            
            xhr.onerror = function() {
                reviewList.innerHTML = '<p class="text-center">Gagal memuat ulasan. Periksa koneksi Anda.</p>';
            };
            
            xhr.send();
        }
        
        // Populate detail panel with point data
        function showDetailPanel(pointId) {
            const point = getPointDetails(pointId);
            if (!point) return;
            
            // Set the active point ID
            activePointId = pointId;
            
            // Set review form point ID
            document.getElementById('review-point-id').value = pointId;
            
            // Populate detail panel
            document.getElementById('detail-title').textContent = point.nama_area;
            document.getElementById('detail-subtitle').textContent = point.jenis_olahraga || 'Lokasi';
            document.getElementById('detail-stars').innerHTML = getStarRating(point.rating);
            document.getElementById('detail-review-count').textContent = `(${point.jml_ulasan || 0} ulasan)`;
            
            document.getElementById('detail-alamat').textContent = point.alamat || '-';
            document.getElementById('detail-kecamatan').textContent = point.kecamatan || '-';
            document.getElementById('detail-jam').textContent = point.jam_operasional || '-';
            document.getElementById('detail-akses').textContent = point.akses_masyarakat || '-';
            
            // Load reviews
            loadReviews(pointId);
            
            // Process facilities
            const facilitiesContainer = document.getElementById('detail-fasilitas');
            facilitiesContainer.innerHTML = '';
            
            if (point.fasilitas) {
                const facilities = point.fasilitas.split(',');
                facilities.forEach(facility => {
                    const facilityItem = document.createElement('div');
                    facilityItem.className = 'facility-item';
                    facilityItem.innerHTML = `
                        <div class="facility-icon">
                            <i class="fas fa-check"></i>
                        </div>
                        <div>${facility.trim()}</div>
                    `;
                    facilitiesContainer.appendChild(facilityItem);
                });
            } else {
                facilitiesContainer.innerHTML = '<p>Tidak ada informasi fasilitas</p>';
            }
            
            // Get polygon data for this point
            const polygon = getPolygonForPoint(pointId);
            if (polygon) {
                document.getElementById('detail-luas-m2').textContent = polygon.luas_m2 || '-';
                document.getElementById('detail-luas-ha').textContent = polygon.luas_ha || '-';
            } else {
                document.getElementById('detail-luas-m2').textContent = '-';
                document.getElementById('detail-luas-ha').textContent = '-';
            }
            
            // Filter lines for this point
            filterLinesForPoint(pointId);
            
            // Show panel
            document.getElementById('detail-panel').classList.add('active');
        }
        
        // Initialize map data
        function initMap() {
            createPoints();
            createLines();
            createPolygons();
            
            // Hide loading overlay
            document.getElementById('loading-overlay').style.display = 'none';
        }
        
        // Events
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize map
            initMap();
            
            // Custom zoom control
            document.getElementById('zoom-in').addEventListener('click', function() {
                map.zoomIn();
            });
            
            document.getElementById('zoom-out').addEventListener('click', function() {
                map.zoomOut();
            });
            
            // Layer control
            document.getElementById('toggle-layer-menu').addEventListener('click', function() {
                document.getElementById('layer-menu').classList.toggle('active');
            });
            
            // Base map selection
            document.querySelectorAll('.base-map-option').forEach(function(element) {
                element.addEventListener('click', function() {
                    const mapType = this.getAttribute('data-map');
                    
                    // Remove all base layers
                    Object.values(baseLayers).forEach(layer => {
                        if (map.hasLayer(layer)) {
                            map.removeLayer(layer);
                        }
                    });
                    
                    // Add selected base layer
                    baseLayers[mapType].addTo(map);
                    
                    // Update active class
                    document.querySelectorAll('.base-map-option').forEach(el => {
                        el.classList.remove('active');
                    });
                    this.classList.add('active');
                });
            });
            
            // Layer visibility toggles
            document.getElementById('layer-point').addEventListener('change', function() {
                if (this.checked) {
                    map.addLayer(pointLayer);
                } else {
                    map.removeLayer(pointLayer);
                }
            });
            
            document.getElementById('layer-line').addEventListener('change', function() {
                if (this.checked) {
                    document.getElementById('line-categories').classList.add('active');
                    
                    // Check sub-categories
                    const umumChecked = document.getElementById('line-category-umum').checked;
                    const olahragaChecked = document.getElementById('line-category-olahraga').checked;
                    
                    if (umumChecked) map.addLayer(lineLayerUmum);
                    if (olahragaChecked) map.addLayer(lineLayerOlahraga);
                } else {
                    document.getElementById('line-categories').classList.remove('active');
                    map.removeLayer(lineLayerUmum);
                    map.removeLayer(lineLayerOlahraga);
                }
            });
            
            document.getElementById('line-category-umum').addEventListener('change', function() {
                if (this.checked) {
                    map.addLayer(lineLayerUmum);
                } else {
                    map.removeLayer(lineLayerUmum);
                }
            });
            
            document.getElementById('line-category-olahraga').addEventListener('change', function() {
                if (this.checked) {
                    map.addLayer(lineLayerOlahraga);
                } else {
                    map.removeLayer(lineLayerOlahraga);
                }
            });
            
            document.getElementById('layer-polygon').addEventListener('change', function() {
                if (this.checked) {
                    map.addLayer(polygonLayer);
                } else {
                    map.removeLayer(polygonLayer);
                }
            });
            
            // Sidebar toggle
            document.getElementById('sidebar-toggle').addEventListener('click', function () {
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.getElementById('sidebar-toggle');

    sidebar.classList.toggle('active');

    if (sidebar.classList.contains('active')) {
        this.innerHTML = '<i class="fas fa-chevron-right"></i>';
        toggleBtn.style.right = '405px'; // geser toggle button
    } else {
        this.innerHTML = '<i class="fas fa-chevron-left"></i>';
        toggleBtn.style.right = '5px'; // kembalikan ke posisi awal
    }
});

            
            // Detail panel close
            document.getElementById('detail-close').addEventListener('click', function() {
                document.getElementById('detail-panel').classList.remove('active');
                activePointId = null;
                
                // Reset lines
                createLines();
            });
            
            // Detail panel tabs
            document.querySelectorAll('.detail-tab').forEach(function(tab) {
                tab.addEventListener('click', function() {
                    // Remove active class from all tabs
                    document.querySelectorAll('.detail-tab').forEach(t => {
                        t.classList.remove('active');
                    });
                    
                    // Add active class to clicked tab
                    this.classList.add('active');
                    
                    // Hide all tab content
                    document.querySelectorAll('.tab-content').forEach(content => {
                        content.classList.remove('active');
                    });
                    
                    // Show selected tab content
                    const tabId = this.getAttribute('data-tab');
                    document.getElementById('tab-' + tabId).classList.add('active');
                });
            });
            
            // Detail button click in popups
            document.addEventListener('click', function(e) {
                if (e.target && e.target.classList.contains('btn-detail')) {
                    const pointId = e.target.getAttribute('data-id');
                    showDetailPanel(pointId);
                }
            });
            
            // Review form submission
            document.getElementById('review-form').addEventListener('submit', function(e) {
                e.preventDefault();
                
                const pointId = document.getElementById('review-point-id').value;
                const name = document.getElementById('review-name').value;
                const rating = document.querySelector('input[name="rating"]:checked').value;
                const comment = document.getElementById('review-comment').value;
                
                // Create form data
                const formData = new FormData();
                formData.append('point_id', pointId);
                formData.append('name', name);
                formData.append('rating', rating);
                formData.append('comment', comment);
                
                // AJAX request to submit review
                const xhr = new XMLHttpRequest();
                xhr.open('POST', 'submit_review.php', true);
                
                xhr.onload = function() {
                    if (this.status === 200) {
                        const response = JSON.parse(this.responseText);
                        if (response.success) {
                            // Reset form
                            document.getElementById('review-form').reset();
                            
                            // Reload reviews
                            loadReviews(pointId);
                            
                            // Update point rating in memory
                            const point = getPointDetails(pointId);
                            if (point) {
                                point.rating = response.new_rating;
                                point.jml_ulasan = response.new_count;
                                
                                // Update UI
                                document.getElementById('detail-stars').innerHTML = getStarRating(response.new_rating);
                                document.getElementById('detail-review-count').textContent = `(${response.new_count} ulasan)`;
                            }
                            
                            alert('Terima kasih atas ulasan Anda!');
                        } else {
                            alert(response.message || 'Gagal mengirim ulasan.');
                        }
                    } else {
                        alert('Gagal mengirim ulasan. Silakan coba lagi.');
                    }
                };
                
                xhr.onerror = function() {
                    alert('Gagal mengirim ulasan. Periksa koneksi Anda.');
                };
                
                xhr.send(formData);
            });
        });

        map.on('zoomend', () => {
    const currentZoom = map.getZoom();
    document.querySelectorAll('.marker-label').forEach(el => {
        el.style.display = currentZoom >= 14 ? 'block' : 'none';
    });
});

document.getElementById('toggle-layer-menu').addEventListener('click', function () {
        document.getElementById('layer-menu').style.display = 'block';
    });

    document.getElementById('close-layer-menu').addEventListener('click', function () {
        document.getElementById('layer-menu').style.display = 'none';
    });


    </script>
</body>
</html>