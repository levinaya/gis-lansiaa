<!DOCTYPE html>
<html>
<head>
<title>GIS Lansia Pro Max</title>

<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>

<style>
body{
font-family:Arial;
margin:20px;
background:#f5f5f5;
}

.box{
background:white;
padding:20px;
border-radius:12px;
box-shadow:0 0 10px rgba(0,0,0,0.1);
}

#map{
height:550px;
width:100%;
margin-top:15px;
border-radius:12px;
}

input{
padding:10px;
width:320px;
border:1px solid #ccc;
border-radius:8px;
}

button{
padding:10px 15px;
border:none;
border-radius:8px;
cursor:pointer;
background:#2d89ef;
color:white;
margin-left:5px;
}

button:hover{
opacity:.9;
}

.info{
margin-top:10px;
font-size:14px;
color:#555;
}
</style>

</head>
<body>

<div class="box">

<h2>🗺️ GIS Persebaran Lansia</h2>

<a href="/lansia">← Kembali</a>

<br><br>

<input type="text" id="cari" placeholder="Cari kota / nama pasien">
<button onclick="smartSearch()">Cari</button>
<button onclick="resetMap()">Reset</button>

<div class="info">
</div>

<div id="map"></div>

</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>

var map = L.map('map').setView([-6.9175,107.6191],10);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{
attribution:'© OpenStreetMap'
}).addTo(map);

var lansias = {!! json_encode($lansias) !!};

var markers = [];
var bounds = [];

// =======================
// LOAD DATA PASIEN
// =======================
function loadPatients(data){

markers.forEach(function(m){
map.removeLayer(m);
});

markers = [];
bounds = [];

data.forEach(function(l){

if(l.latitude && l.longitude){

let marker = L.marker([l.latitude,l.longitude])
.addTo(map)
.bindPopup(
"<b>"+l.nama+"</b><br>" +
"NIK: "+(l.nik ?? '-')+"<br>" +
"Umur: "+(l.umur ?? '-')+"<br>" +
"Alamat: "+(l.alamat ?? '-')
);

markers.push(marker);
bounds.push([l.latitude,l.longitude]);

}

});

if(bounds.length > 0){
map.fitBounds(bounds);
}

}

loadPatients(lansias);

// =======================
// SMART SEARCH
// =======================
function smartSearch(){

let keyword = document.getElementById('cari').value.toLowerCase().trim();

if(keyword == ''){
alert('Isi pencarian dulu');
return;
}

// cari pasien database
let pasien = lansias.filter(function(l){

return (
(l.nama && l.nama.toLowerCase().includes(keyword)) ||
(l.alamat && l.alamat.toLowerCase().includes(keyword))
);

});

if(pasien.length > 0){

loadPatients(pasien);
return;

}

// kalau bukan pasien -> cari kota
fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${keyword}`)
.then(response => response.json())
.then(data => {

if(data.length > 0){

let lat = data[0].lat;
let lon = data[0].lon;

map.setView([lat,lon],13);

let marker = L.marker([lat,lon])
.addTo(map)
.bindPopup("Lokasi: "+keyword)
.openPopup();

markers.push(marker);

}else{

alert("Data pasien / lokasi tidak ditemukan");

}

});

}

// =======================
// RESET
// =======================
function resetMap(){

document.getElementById('cari').value = '';
loadPatients(lansias);

}

// =======================
// KLIK MAP TAMPIL KOORDINAT
// =======================
map.on('click', function(e){

L.popup()
.setLatLng(e.latlng)
.setContent(
"Latitude: "+e.latlng.lat.toFixed(6)+
"<br>Longitude: "+e.latlng.lng.toFixed(6)
)
.openOn(map);

});

</script>

</body>
</html>