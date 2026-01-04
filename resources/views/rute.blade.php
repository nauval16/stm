<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Rute Cerdas - Smart Traffic Bandung</title>
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css" />
  <script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    #map { height: 80vh; }
    .reset-btn {
      position: absolute;
      top: 100px;
      right: 20px;
      z-index: 1000;
      background-color: #f87171;
      color: white;
      border: none;
      padding: 10px 16px;
      font-weight: bold;
      border-radius: 8px;
      cursor: pointer;
    }
    .alert-box {
      background: #fee2e2;
      color: #991b1b;
      padding: 10px 16px;
      border-radius: 8px;
      margin-top: 10px;
      text-align: center;
      font-weight: bold;
    }
  </style>
</head>
<body class="bg-gray-100">

<!-- NAVBAR -->
<nav class="bg-white border-b shadow-md sticky top-0 w-full z-50">
  <div class="max-w-screen-xl mx-auto flex items-center justify-between px-6 py-4">
    <a href="index.php" class="flex items-center gap-3">
      <img src="img/logo.jpg" alt="Logo" class="h-10">
      <span class="text-2xl font-bold text-green-800">Smart Traffic - Bandung</span>
    </a>
    <ul class="hidden md:flex gap-6 text-gray-800 font-medium">
      <li><a href="index.php" class="hover:text-green-700 transition">Beranda</a></li>
      <li><a href="layanan.php" class="hover:text-green-700 transition">Layanan</a></li>
      <li><a href="cctv.php" class="hover:text-green-700 transition">CCTV</a></li>
      <li><a href="pengaduan.php" class="hover:text-green-700 transition">Pengaduan</a></li>
    </ul>
    <div class="hidden md:flex items-center gap-4">
      <?php if (isset($_SESSION['user'])): ?>
        <div class="flex items-center gap-2">
          <img src="uploads/<?= $_SESSION['user']['foto_profil'] ?>" class="w-10 h-10 rounded-full object-cover border">
          <span class="font-medium text-gray-700"><?= $_SESSION['user']['nama'] ?></span>
          <a href="fungsi/logout.php" class="bg-red-500 hover:bg-red-600 text-white text-sm px-4 py-2 rounded-lg">Logout</a>
        </div>
      <?php else: ?>
        <a href="login.php" class="px-4 py-2 text-sm border border-green-700 rounded-lg text-green-700 hover:bg-green-100">Login</a>
        <a href="register.php" class="px-4 py-2 text-sm bg-green-700 text-white rounded-lg hover:bg-green-800">Register</a>
      <?php endif; ?>
    </div>
  </div>
</nav>

<!-- JUDUL -->
<h2 class="text-center text-3xl font-bold mt-8 text-green-700">Rute & Titik Rawan Banjir - Kab. Bandung</h2>

<div class="max-w-7xl mx-auto px-6 py-8">
    <h2 class="text-center text-3xl font-bold mt-4 text-green-700">
        Rute & Titik Rawan Banjir / Macet - Kabupaten Bandung
    </h2>

    <div class="relative mt-6">
        <div id="map" class="rounded-lg shadow-md border h-[80vh]"></div>

        <div class="info-panel absolute top-24 right-6 z-50 bg-white p-4 rounded-xl shadow-md font-medium w-72 text-center" id="info">
            Klik dua titik untuk melihat rute
        </div>

        <button class="reset-btn absolute top-6 right-6 z-50 bg-red-500 text-white px-4 py-2 rounded-lg font-bold" onclick="resetMap()">
            Reset
        </button>
    </div>
</div>

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>
<script>
    const map = L.map('map').setView([-6.9848, 107.5895], 11);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
    }).addTo(map);

    const titikRawan = @json($titikRawan);

    const areaBanjir = [];

    titikRawan.forEach(titik => {
        const color = titik.tipe.toLowerCase().includes('banjir') ? 'red' : 'orange';

        const marker = L.circleMarker(titik.koordinat, {
            radius: 8,
            fillColor: color,
            color: color,
            fillOpacity: 0.9
        }).addTo(map);

        marker.bindPopup(`<strong>${titik.nama}</strong><br>Status: ${titik.tipe.toUpperCase()}`);

        if (titik.tipe.toLowerCase().includes('banjir')) {
            const circle = L.circle(titik.koordinat, {
                radius: 200,
                color: 'red',
                fillColor: '#f87171',
                fillOpacity: 0.2
            }).addTo(map);
            areaBanjir.push(circle);
        }
    });

    let markers = [];
    let routeLayer;

    function drawRoute(from, to) {
        const url = `https://router.project-osrm.org/route/v1/driving/${from.lng},${from.lat};${to.lng},${to.lat}?overview=full&geometries=geojson`;

        fetch(url)
        .then(res => res.json())
        .then(data => {
            const coords = data.routes[0].geometry.coordinates.map(c => [c[1], c[0]]);
            const distance = (data.routes[0].distance / 1000).toFixed(2);
            const duration = (data.routes[0].duration / 60).toFixed(1);

            if (routeLayer) map.removeLayer(routeLayer);
            routeLayer = L.polyline(coords, { color: 'blue', weight: 5 }).addTo(map);
            map.fitBounds(routeLayer.getBounds());

            const infoDiv = document.getElementById('info');
            infoDiv.innerHTML = `<div class="font-bold">Rute: ${distance} km – estimasi ${duration} menit.</div>`;

            const warning = areaBanjir.some(area =>
                coords.some(coord => area.getBounds().contains(coord))
            );

            if (warning) {
                const box = document.createElement('div');
                box.className = "alert-box";
                box.innerText = "⚠️ Rute melewati jalan yang banjir. Pertimbangkan rute alternatif!";
                infoDiv.appendChild(box);
            }
        });
    }

    map.on('click', function(e) {
        if (markers.length >= 2) resetMap();

        const marker = L.marker(e.latlng).addTo(map);
        markers.push(marker);

        if (markers.length === 2) {
            drawRoute(markers[0].getLatLng(), markers[1].getLatLng());
        }
    });

    function resetMap() {
        markers.forEach(m => map.removeLayer(m));
        markers = [];
        if (routeLayer) map.removeLayer(routeLayer);
        routeLayer = null;
        document.getElementById('info').innerHTML = "Klik dua titik untuk melihat rute";
    }
</script>

</body>
</html>
