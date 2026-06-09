<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>SIG Kuliner Halal Kota Medan</title>

<link
rel="stylesheet"
href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

<script
src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js">
</script>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial,sans-serif;
}

html{
    scroll-behavior:smooth;
}

body{
    background:#f8fafc;
    color:#333;
}

/* NAVBAR */

.navbar{
    position:fixed;
    top:0;
    width:100%;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:18px 50px;
    background:white;
    z-index:9999;
    box-shadow:0 4px 15px rgba(0,0,0,0.08);
}

.logo{
    font-size:24px;
    font-weight:bold;
    color:#ea580c;
}

.menu{
    display:flex;
    gap:25px;
}

.menu a{
    text-decoration:none;
    color:#333;
    font-weight:bold;
}

.menu a:hover{
    color:#ea580c;
}

/* HERO */

.hero{
    width:100%;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    text-align:center;
    color:white;

    background:
    linear-gradient(
    rgba(0,0,0,0.6),
    rgba(0,0,0,0.6)
    ),

    url('https://images.unsplash.com/photo-1504674900247-0877df9cc836?q=80&w=1600&auto=format&fit=crop');

    background-size:cover;
    background-position:center;
}

.hero-content{
    width:90%;
    max-width:850px;
}

.hero-content h1{
    font-size:60px;
    margin-bottom:20px;
}

.hero-content p{
    font-size:20px;
    line-height:1.8;
}

.hero-content button{
    margin-top:30px;
    padding:15px 35px;
    border:none;
    border-radius:12px;
    background:#ea580c;
    color:white;
    font-size:17px;
    font-weight:bold;
    cursor:pointer;
}

/* CONTAINER */

.container{
    width:93%;
    margin:auto;
    padding:50px 0;
}

/* INFO */

.info-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
    margin-bottom:40px;
}

.info-box{
    background:white;
    padding:30px;
    border-radius:20px;
    text-align:center;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
}

.info-box h2{
    color:#ea580c;
    margin-top:10px;
}

/* MAP CARD */

.map-card{
    background:white;
    padding:25px;
    border-radius:25px;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
}

.map-card h2{
    margin-bottom:20px;
}

.tools{
    display:flex;
    gap:15px;
    margin-bottom:25px;
    flex-wrap:wrap;
}

.tools input,
.tools select,
.tools button{
    padding:15px;
    border-radius:12px;
    border:1px solid #ddd;
}

.tools input{
    flex:1;
    min-width:250px;
}

.tools button{
    background:#ea580c;
    color:white;
    border:none;
    font-weight:bold;
    cursor:pointer;
}

#map{
    width:100%;
    height:700px;
    border-radius:20px;
}

.fitur-box{
    margin-top:20px;
    background:#fff7ed;
    padding:20px;
    border-radius:15px;
    line-height:1.9;
}

.judul-daftar{
    margin:45px 0 25px;
}

.kuliner-list{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
    gap:25px;
}

.kuliner-card{
    background:white;
    border-radius:22px;
    overflow:hidden;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
}

.card-img{
    width:100%;
    height:220px;
    object-fit:cover;
}

.card-content{
    padding:20px;
}

.card-content h3{
    margin-bottom:10px;
    color:#ea580c;
}

.card-content p{
    margin-bottom:10px;
    line-height:1.7;
}

.btn-group{
    display:flex;
    gap:10px;
    margin-top:15px;
}

.btn-group button{
    flex:1;
    padding:12px;
    border:none;
    border-radius:10px;
    color:white;
    font-weight:bold;
    cursor:pointer;
}

.btn-lokasi{
    background:#ea580c;
}

.btn-rute{
    background:#16a34a;
}

.popup-content{
    width:250px;
}

.popup-img{
    width:100%;
    height:140px;
    object-fit:cover;
    border-radius:12px;
    margin-bottom:10px;
}

.popup-btn{
    width:100%;
    margin-top:10px;
    padding:12px;
    border:none;
    border-radius:10px;
    background:#16a34a;
    color:white;
    font-weight:bold;
    cursor:pointer;
}

.footer{
    margin-top:50px;
    background:#1e293b;
    color:white;
    text-align:center;
    padding:35px;
}

@media(max-width:768px){

    .navbar{
        flex-direction:column;
        gap:15px;
    }

    .hero-content h1{
        font-size:38px;
    }

    #map{
        height:500px;
    }

    .btn-group{
        flex-direction:column;
    }

}

</style>

</head>

<body>

<div class="navbar">

    <div class="logo">
        🍜 SIG Kuliner Halal Medan
    </div>

    <div class="menu">

        <a href="#home">Home</a>
        <a href="#mapSection">Peta</a>
        <a href="#daftar">Kuliner</a>
        <a href="admin.php">Admin</a>

    </div>

</div>

<section class="hero" id="home">

    <div class="hero-content">

        <h1>
            SIG Kuliner Halal Kota Medan
        </h1>

        <p>
            Sistem Informasi Geografis untuk mencari lokasi kuliner halal,
            menghitung jarak, mencari titik terdekat, dan radius lokasi.
        </p>

        <button onclick="scrollMap()">
            Lihat Peta
        </button>

    </div>

</section>

<div class="container">

    <div class="info-grid">

        <div class="info-box">
            <h3>Insert Titik</h3>
            <h2>✔</h2>
        </div>

        <div class="info-box">
            <h3>Nearest Neighbor</h3>
            <h2>✔</h2>
        </div>

        <div class="info-box">
            <h3>Radius</h3>
            <h2>✔</h2>
        </div>

        <div class="info-box">
            <h3>Jarak Antar Titik</h3>
            <h2>✔</h2>
        </div>

    </div>

    <div class="map-card" id="mapSection">

        <h2>Peta Kuliner Halal Kota Medan</h2>

        <div class="tools">

            <input
            type="text"
            id="searchInput"
            placeholder="Cari kuliner...">

            <select id="radiusSelect">

                <option value="">
                    Pilih Radius
                </option>

                <option value="1">1 KM</option>
                <option value="3">3 KM</option>
                <option value="5">5 KM</option>
                <option value="10">10 KM</option>

            </select>

            <button onclick="cariTerdekat()">
                Cari Terdekat
            </button>

        </div>

        <div class="fitur-box">

            <p>📍 Insert titik lokasi dari PostgreSQL</p>
            <p>📏 Hitung jarak user ke kuliner</p>
            <p>🎯 Nearest Neighbor</p>
            <p>⭕ Radius lokasi</p>
            <p>🚗 Google Maps Navigation</p>

        </div>

        <br>

        <div id="map"></div>

    </div>

    <div class="judul-daftar">

        <h1>Daftar Kuliner Halal</h1>

    </div>

    <div class="kuliner-list" id="daftar"></div>

</div>

<div class="footer">

    <h3>SIG Kuliner Halal Kota Medan</h3>

    <p>
        PHP • PostgreSQL • Leaflet JS
    </p>

</div>

<script>

/* ======================================
   SCROLL
====================================== */

function scrollMap(){

    document
    .getElementById('mapSection')
    .scrollIntoView({
        behavior:'smooth'
    });

}

/* ======================================
   MAP
====================================== */

var map = L.map('map')
.setView([3.5952,98.6722],13);

L.tileLayer(
'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
{
    attribution:'© OpenStreetMap'
}).addTo(map);

/* ======================================
   ICON
====================================== */

var foodIcon = L.icon({

    iconUrl:
    'https://cdn-icons-png.flaticon.com/512/3170/3170733.png',

    iconSize:[45,45],
    iconAnchor:[22,45]

});

var userIcon = L.icon({

    iconUrl:
    'https://cdn-icons-png.flaticon.com/512/149/149071.png',

    iconSize:[38,38],
    iconAnchor:[19,38]

});

/* ======================================
   USER LOCATION
====================================== */

var userLat = null;
var userLng = null;
var userMarker = null;

/* ======================================
   ARRAY
====================================== */

var markers = [];
var allData = [];

var daftar =
document.getElementById('daftar');

/* ======================================
   HITUNG JARAK
====================================== */

function hitungJarak(
lat1,
lon1,
lat2,
lon2
){

    lat1 = parseFloat(lat1);
    lon1 = parseFloat(lon1);
    lat2 = parseFloat(lat2);
    lon2 = parseFloat(lon2);

    var R = 6371;

    var dLat =
    (lat2-lat1)
    *
    Math.PI/180;

    var dLon =
    (lon2-lon1)
    *
    Math.PI/180;

    var a =

    Math.sin(dLat/2)
    *
    Math.sin(dLat/2)

    +

    Math.cos(lat1*Math.PI/180)
    *
    Math.cos(lat2*Math.PI/180)

    *

    Math.sin(dLon/2)
    *
    Math.sin(dLon/2);

    var c =
    2 *
    Math.atan2(
        Math.sqrt(a),
        Math.sqrt(1-a)
    );

    return R*c;

}

/* ======================================
   GPS
====================================== */

navigator.geolocation.getCurrentPosition(

function(position){

    userLat = position.coords.latitude;
    userLng = position.coords.longitude;

    userMarker = L.marker(
        [userLat,userLng],
        {
            icon:userIcon
        }
    )
    .addTo(map)
    .bindPopup("📍 Lokasi Anda")
    .openPopup();

    map.flyTo(
        [userLat,userLng],
        14
    );

    tampilkanData(allData);

},

function(){

    alert("GPS gagal diakses");

},

{
    enableHighAccuracy:true
}

);

/* ======================================
   FETCH DATABASE
====================================== */

fetch('getKuliner.php')

.then(response => response.json())

.then(data => {

    allData = data;

    tampilkanData(allData);

})

.catch(function(error){

    console.log(error);

    alert("Data gagal dimuat");

});

/* ======================================
   TAMPILKAN DATA
====================================== */

function tampilkanData(data){

    daftar.innerHTML = '';

    markers.forEach(function(item){

        map.removeLayer(item.marker);

    });

    markers = [];

    data.forEach(function(kuliner,index){

        var lat =
        parseFloat(kuliner.latitude);

        var lng =
        parseFloat(kuliner.longitude);

        if(
            isNaN(lat)
            ||
            isNaN(lng)
        ){

            return;

        }

        /* ======================================
           JARAK USER
        ====================================== */

        var jarakUser = "-";

        if(
            userLat != null
            &&
            userLng != null
        ){

            jarakUser =
            hitungJarak(
                userLat,
                userLng,
                lat,
                lng
            ).toFixed(2)
            + " KM";

        }

        /* ======================================
           JARAK ANTAR KULINER
        ====================================== */

        var jarakKuliner = "-";

        if(index > 0){

            var prevLat =
            parseFloat(
                data[index-1].latitude
            );

            var prevLng =
            parseFloat(
                data[index-1].longitude
            );

            jarakKuliner =
            hitungJarak(
                prevLat,
                prevLng,
                lat,
                lng
            ).toFixed(2)
            + " KM";

        }

        /* ======================================
           GOOGLE MAPS AKURAT
        ====================================== */

        var mapsLink =

        'https://www.google.com/maps/dir/?api=1'

        +

        '&origin='
        + userLat + ',' + userLng

        +

        '&destination='
        + lat + ',' + lng

        +

        '&travelmode=driving';

        /* ======================================
           MARKER
        ====================================== */

        var marker =
        L.marker(
            [lat,lng],
            {
                icon:foodIcon
            }
        )
        .addTo(map);

        /* ======================================
           POPUP
        ====================================== */

        marker.bindPopup(`

        <div class="popup-content">

            <img
                src="images/${kuliner.gambar}"
                    class="popup-img">

            <h3>
                ${kuliner.nama_kuliner}
            </h3>

            <p>
                📍 ${kuliner.alamat}
            </p>

            <p>
                🏙 ${kuliner.nama_kecamatan}
            </p>

            <p>
                📏 Dari User:
                ${jarakUser}
            </p>

            <p>
                📌 Antar Kuliner:
                ${jarakKuliner}
            </p>

            <p>
                🌐 ${lat}, ${lng}
            </p>

            <a
            href="${mapsLink}"
            target="_blank">

                <button class="popup-btn">
                    🚗 Mulai Rute
                </button>

            </a>

        </div>

        `);

        markers.push({

            nama:
            kuliner.nama_kuliner
            .toLowerCase(),

            lat:lat,
            lng:lng,

            marker:marker

        });

        /* ======================================
           CARD
        ====================================== */

        daftar.innerHTML += `

        <div class="kuliner-card">

            <img
                src="images/${kuliner.gambar}"
                    class="card-img">

            <div class="card-content">

                <h3>
                    ${kuliner.nama_kuliner}
                </h3>

                <p>
                    📍 ${kuliner.alamat}
                </p>

                <p>
                    🏙 ${kuliner.nama_kecamatan}
                </p>

                <p>
                    📏 Dari User:
                    ${jarakUser}
                </p>

                <p>
                    📌 Antar Kuliner:
                    ${jarakKuliner}
                </p>

                <div class="btn-group">

                    <button
                    class="btn-lokasi"
                    onclick="
                    focusLokasi(
                    ${lat},
                    ${lng}
                    )">

                        📍 Lihat Lokasi

                    </button>

                    <a
                    href="${mapsLink}"
                    target="_blank"
                    style="flex:1;">

                        <button
                        class="btn-rute"
                        style="width:100%;">

                            🚗 Mulai Rute

                        </button>

                    </a>

                </div>

            </div>

        </div>

        `;

    });

}

/* ======================================
   FOCUS
====================================== */

function focusLokasi(
lat,
lng
){

    map.flyTo(
        [lat,lng],
        18
    );

    markers.forEach(function(item){

        if(
            item.lat == lat
            &&
            item.lng == lng
        ){

            item.marker.openPopup();

        }

    });

}

/* ======================================
   SEARCH
====================================== */

document
.getElementById('searchInput')

.addEventListener(

'keyup',

function(){

    var keyword =
    this.value.toLowerCase();

    var hasil =
    allData.filter(function(item){

        return item
        .nama_kuliner
        .toLowerCase()
        .includes(keyword);

    });

    tampilkanData(hasil);

});

/* ======================================
   RADIUS
====================================== */

document
.getElementById('radiusSelect')

.addEventListener(

'change',

function(){

    var radius =
    parseFloat(this.value);

    if(
        !radius
        ||
        userLat == null
    ){

        tampilkanData(allData);

        return;

    }

    var hasil =
    allData.filter(function(item){

        var jarak =
        hitungJarak(
            userLat,
            userLng,
            item.latitude,
            item.longitude
        );

        return jarak <= radius;

    });

    tampilkanData(hasil);

});

/* ======================================
   NEAREST NEIGHBOR
====================================== */

function cariTerdekat(){

    if(userLat == null){

        alert(
        "Lokasi user belum aktif"
        );

        return;

    }

    var nearest = null;

    var minJarak = 999999;

    markers.forEach(function(item){

        var jarak =
        hitungJarak(
            userLat,
            userLng,
            item.lat,
            item.lng
        );

        if(jarak < minJarak){

            minJarak = jarak;

            nearest = item;

        }

    });

    if(nearest != null){

        map.flyTo(
            [
                nearest.lat,
                nearest.lng
            ],
            18
        );

        nearest.marker.openPopup();

        alert(

        "Kuliner Terdekat:\n\n"

        +

        nearest.nama.toUpperCase()

        +

        "\n\nJarak: "

        +

        minJarak.toFixed(2)

        +

        " KM"

        );

    }

}

</script>

</body>
</html>