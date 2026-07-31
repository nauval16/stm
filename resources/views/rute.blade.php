<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Rute Cerdas - Smart Traffic Bandung</title>
  
  <!-- Leaflet CSS & JS -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css" />
  <script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>
  
  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  
  <style>
    .leaflet-container { z-index: 10 !important; }
    .fade-in { animation: fadeIn 0.5s ease-in-out; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(-5px); } to { opacity: 1; transform: translateY(0); } }
  </style>
</head>
<body class="bg-gray-50 text-gray-800 font-sans">

{{-- NAVBAR --}}
    @php $activePage = 'cctv'; @endphp
    @include('include.navbar')

<!-- MAIN CONTENT -->
<div class="max-w-screen-xl mx-auto px-4 py-8">
  <!-- TOMBOL KEMBALI KE CCTV -->
  <a href="{{ url('/cctv') }}" class="inline-flex items-center gap-2 mb-6 text-sm font-semibold text-gray-600 hover:text-green-700 transition bg-white border border-gray-200 px-4 py-2 rounded-lg shadow-sm hover:shadow-md w-fit">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
      <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
    </svg>
    Kembali ke Pemantauan CCTV
  </a>

  <div class="mb-6">
    <h2 class="text-2xl md:text-3xl font-extrabold text-gray-900">Rute & Peringatan Dini</h2>
    <p class="text-gray-500 mt-1">Sistem deteksi otomatis area banjir dan kemacetan untuk perjalanan yang lebih aman.</p>
  </div>

  <div class="flex flex-col lg:flex-row gap-6">
    
    <!-- PANEL KIRI -->
    <div class="w-full lg:w-1/3 flex flex-col gap-4">
      <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-200">
        <h3 class="font-bold text-gray-800 flex items-center gap-2 mb-2">📍 Cara Penggunaan</h3>
        <p class="text-sm text-gray-600">
          Klik <strong>dua titik</strong> pada peta di bawah (Titik Awal & Titik Tujuan). Sistem akan menghitung rute paling aman.
        </p>
      </div>

      <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-200 flex-1 flex flex-col">
        <h3 class="font-bold text-gray-800 mb-4 border-b pb-2">Informasi Perjalanan</h3>
        
        <div id="info" class="flex-1 flex flex-col justify-center items-center text-center p-4 bg-gray-50 rounded-xl border border-dashed border-gray-300 min-h-[150px]">
          <span class="text-gray-400 text-sm font-medium">Belum ada rute terpilih.<br>Silakan klik pada peta.</span>
        </div>

        <button onclick="resetMap()" class="mt-4 w-full bg-white text-red-500 border border-red-200 hover:bg-red-50 font-bold py-3 rounded-xl transition shadow-sm flex justify-center items-center gap-2">
          Reset Peta
        </button>
      </div>
    </div>

    <!-- PANEL KANAN (PETA) -->
    <div class="w-full lg:w-2/3 bg-white p-2 rounded-2xl shadow-sm border border-gray-200">
      <div id="map" class="w-full h-[60vh] md:h-[70vh] rounded-xl z-10 relative"></div>
    </div>
    
  </div>
</div>

<script>
  // 1. Inisialisasi Peta (Berpusat di sekitar wilayah Kab. Bandung / Kopo / Baleendah)
  const map = L.map('map').setView([-7.0050, 107.5750], 12);

  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '© OpenStreetMap'
  }).addTo(map);

  // 2. INTEGRASI DATABASE: Ambil data dari variabel $dataJalan (Controller) dan ubah ke format JSON
  const dataJalanDb = @json($dataJalan);

  // 3. Mapping data dari database ke format yang dibutuhkan peta
  const titikRawan = dataJalanDb.map(jalan => {
      // Default tipe kondisi adalah macet
      let tipeKondisi = 'macet'; 
      
      // Jika relasi kondisi ada, dan nama kondisinya mengandung kata "banjir"
      if (jalan.kondisi && jalan.kondisi.kondisi.toLowerCase().includes('banjir')) {
          tipeKondisi = 'banjir';
      }

      return {
          nama: jalan.nama_jalan + ', ' + (jalan.kecamatan || ''),
          koordinat: [parseFloat(jalan.latitude), parseFloat(jalan.longitude)], // Pastikan berupa float/angka
          tipe: tipeKondisi
      };
  });

  // 4. Proses render marker dan area peringatan (Danger Zones)
  const dangerZones = [];

  titikRawan.forEach(titik => {
      const isBanjir = titik.tipe === 'banjir';
      const color = isBanjir ? '#ef4444' : '#f59e0b'; // Merah (Banjir) atau Oranye (Macet)

      // Marker Titik
      L.circleMarker(titik.koordinat, {
          radius: 8, fillColor: color, color: '#fff', weight: 2, fillOpacity: 1
      }).addTo(map).bindPopup(`
          <div class="text-center">
            <strong class="text-gray-800">${titik.nama}</strong><br>
            <span class="px-2 py-1 bg-gray-100 rounded-md text-xs font-bold" style="color:${color};">${titik.tipe.toUpperCase()}</span>
          </div>
      `);

      // Lingkaran Peringatan Radius 200m
      const circle = L.circle(titik.koordinat, {
          radius: 200, color: color, fillColor: color, fillOpacity: 0.15, weight: 1
      }).addTo(map);

      // Simpan koordinat area ke dalam array dangerZones untuk dihitung saat routing
      dangerZones.push({ bounds: circle.getBounds(), tipe: titik.tipe });
  });

  // Sisa kode routing tetap sama...
  let markers = [];
  let routeLayer;

  const createIcon = (color) => L.divIcon({
      className: 'custom-div-icon',
      html: `<div style="background-color:${color}; width:24px; height:24px; border-radius:50%; border:3px solid white; box-shadow: 0 2px 5px rgba(0,0,0,0.3);"></div>`,
      iconSize: [24, 24], iconAnchor: [12, 12]
  });

  function drawRoute(from, to) {
      const url = `https://router.project-osrm.org/route/v1/driving/${from.lng},${from.lat};${to.lng},${to.lat}?overview=full&geometries=geojson&alternatives=true`;
      
      document.getElementById('info').innerHTML = `<span class="text-gray-500 font-medium animate-pulse">Menghitung rute terbaik...</span>`;

      fetch(url)
      .then(res => res.json())
      .then(data => {
          if (!data.routes || data.routes.length === 0) {
              document.getElementById('info').innerHTML = `<span class="text-red-500 font-medium fade-in">Rute tidak ditemukan!</span>`;
              return;
          }

          let bestRouteIndex = 0;
          let isRouteSafe = false;
          let primaryRouteWarnings = [];

          for (let i = 0; i < data.routes.length; i++) {
              const coords = data.routes[i].geometry.coordinates.map(c => [c[1], c[0]]);
              let hitBanjir = false;
              let hitMacet = false;

              coords.forEach(coord => {
                  dangerZones.forEach(zone => {
                      if (zone.bounds.contains(coord)) {
                          if (zone.tipe === 'banjir') hitBanjir = true;
                          if (zone.tipe === 'macet') hitMacet = true;
                      }
                  });
              });

              if (!hitBanjir && !hitMacet) {
                  bestRouteIndex = i; isRouteSafe = true; break; 
              } else if (i === 0) {
                  if (hitBanjir) primaryRouteWarnings.push("Banjir");
                  if (hitMacet) primaryRouteWarnings.push("Macet");
              }
          }

          const selectedRoute = data.routes[bestRouteIndex];
          const coords = selectedRoute.geometry.coordinates.map(c => [c[1], c[0]]);
          const distance = (selectedRoute.distance / 1000).toFixed(2);
          const duration = (selectedRoute.duration / 60).toFixed(0);

          if (routeLayer) map.removeLayer(routeLayer);

          let routeColor = '#3b82f6'; 
          if (!isRouteSafe) { routeColor = primaryRouteWarnings.includes("Banjir") ? '#ef4444' : '#f59e0b'; } 
          else if (bestRouteIndex > 0) { routeColor = '#10b981'; }

          routeLayer = L.polyline(coords, { color: routeColor, weight: 6, opacity: 0.9, lineCap: 'round' }).addTo(map);
          map.fitBounds(routeLayer.getBounds(), { padding: [50, 50] });

          const infoDiv = document.getElementById('info');
          let statusBox = '';
          if (!isRouteSafe) {
              statusBox = `<div class="mt-4 p-3 bg-red-50 border border-red-200 rounded-lg text-red-700 text-sm text-left"><strong>⚠️ Bahaya Didepan!</strong><br>Rute ini melewati area ${primaryRouteWarnings.join(" & ")}. Tidak ada jalur alternatif yang sepenuhnya aman.</div>`;
          } else if (bestRouteIndex > 0) {
              statusBox = `<div class="mt-4 p-3 bg-emerald-50 border border-emerald-200 rounded-lg text-emerald-700 text-sm text-left"><strong>✅ Rute Dialihkan!</strong><br>Sistem menemukan jalur memutar untuk menghindari area macet/banjir.</div>`;
          } else {
               statusBox = `<div class="mt-4 p-3 bg-blue-50 border border-blue-200 rounded-lg text-blue-700 text-sm text-left"><strong>🚗 Jalur Aman</strong><br>Tidak terdeteksi titik banjir atau macet parah di rute utama.</div>`;
          }

          infoDiv.innerHTML = `
              <div class="w-full fade-in">
                  <div class="flex justify-between items-center bg-gray-100 p-3 rounded-lg mb-2">
                      <div class="text-left">
                          <span class="block text-xs text-gray-500 font-bold uppercase tracking-wider">Estimasi Waktu</span>
                          <span class="text-2xl font-black text-gray-800">${duration} <span class="text-lg font-bold">Mnt</span></span>
                      </div>
                      <div class="text-right">
                          <span class="block text-xs text-gray-500 font-bold uppercase tracking-wider">Jarak</span>
                          <span class="text-xl font-bold text-gray-800">${distance} km</span>
                      </div>
                  </div>
                  ${statusBox}
              </div>
          `;
      });
  }

  map.on('click', function(e) {
      if (markers.length >= 2) resetMap();

      const markerColor = markers.length === 0 ? '#3b82f6' : '#10b981'; 
      const marker = L.marker(e.latlng, { icon: createIcon(markerColor) }).addTo(map);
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
      document.getElementById('info').innerHTML = `<span class="text-gray-400 text-sm font-medium fade-in">Belum ada rute terpilih.<br>Silakan klik pada peta.</span>`;
  }
</script>

</body>
</html>