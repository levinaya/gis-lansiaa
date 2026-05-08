<!DOCTYPE html>
<html>
<head>
<title>Tambah Data Lansia</title>

<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>

<style>
body{
font-family:Arial;
margin:20px;
}

input{
padding:10px;
width:320px;
margin-bottom:10px;
}

button{
padding:10px 15px;
cursor:pointer;
}

#map{
height:400px;
margin-top:20px;
}
</style>

</head>
<body>

<h2>Tambah Data Lansia</h2>

<a href="/lansia">Kembali</a>
<br><br>

<form action="{{ route('lansia.store') }}" method="POST">
@csrf

Nama <br>
<input type="text" name="nama" required><br>

NIK <br>
<input type="text" name="nik" required><br>

Alamat <br>
<input type="text" name="alamat" id="alamat" onkeyup="autoCari()"><br>

Latitude <br>
<input type="text" name="latitude" id="latitude" readonly><br>

Longitude <br>
<input type="text" name="longitude" id="longitude" readonly><br>

Umur <br>
<input type="text" name="umur"><br>

<button type="submit">Simpan</button>

</form>

<div id="map"></div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>

var map = L.map('map').setView([-6.9175,107.6191],10);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{
attribution:'OpenStreetMap'
}).addTo(map);

var marker;

// otomatis cari lokasi
function autoCari(){

let alamat = document.getElementById('alamat').value;

if(alamat.length < 3) return;

fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${alamat}`)
.then(response => response.json())
.then(data => {

if(data.length > 0){

let lat = data[0].lat;
let lon = data[0].lon;

document.getElementById('latitude').value = lat;
document.getElementById('longitude').value = lon;

map.setView([lat,lon],14);

if(marker){
map.removeLayer(marker);
}

marker = L.marker([lat,lon]).addTo(map)
.bindPopup(alamat)
.openPopup();

}

});

}

</script>

</body>
</html>