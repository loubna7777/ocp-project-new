<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>OCP & TSP</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
body{
    margin:0;
    font-family:'Poppins',sans-serif;
    background:#0f172a;
    color:white;
}

/* NAVBAR (ALL IN ONE SIDE RIGHT STYLE) */
.navbar{
    position:fixed;
    top:0;
    width:100%;
    background:white;
    display:flex;
    justify-content:flex-end; /* كلشي لليمين */
    align-items:center;
    padding:12px 40px;
    gap:25px;
    box-shadow:0 5px 15px rgba(0,0,0,0.08);
    z-index:100;
    border-bottom:1px solid #e5e5e5;
}

/* LOGO (RIGHT TOO) */
.logo{
    margin-right:auto; /* يخليها فليسار ولكن باقي layout يمشي لليمين */
}

.logo img{
    height:38px;
}

/* MENU */
.navbar ul{
    list-style:none;
    display:flex;
    gap:25px;
    margin:0;
    padding:0;
}

.navbar ul li a{
    text-decoration:none;
    color:#198754;
    font-weight:600;
    font-size:14px;
    transition:0.3s;
}

.navbar ul li a:hover{
    color:#145c3a;
}

/* LOGIN BUTTON */
.btn-login{
    background:#198754;
    color:white;
    padding:8px 18px;
    border-radius:8px;
    text-decoration:none;
    font-weight:600;
    transition:0.3s;
}

.btn-login:hover{
    background:#145c3a;
    transform:scale(1.05);
}

/* HERO */
.hero{
    margin-top:70px;
    height:100vh;
    display:flex;
    align-items:center;
    padding:60px;
    background:
    linear-gradient(120deg, rgba(0,0,0,0.75), rgba(0,0,0,0.4)),
    url('https://cdn.magzter.com/1611327473/1715831925/articles/-InBuVo5V1715845053995/CULTIVATING-SUSTAINABILITY.jpg');
    background-size:cover;
    background-position:center;
}

/* animation */
.hero-text{
    max-width:650px;
    animation:fadeIn 1.5s ease;
}

@keyframes fadeIn{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}

.hero h1{
    font-size:52px;
    margin:0;
}

.hero span{
    color:#00ffae;
}

.hero p{
    line-height:1.8;
    color:#ddd;
}

/* BUTTONS */
.buttons{
    margin-top:25px;
}

.buttons a{
    padding:12px 22px;
    border-radius:10px;
    text-decoration:none;
    margin-right:10px;
    font-weight:600;
    transition:0.3s;
}

.btn-main{
    background:#00ffae;
    color:#0f172a;
}

.btn-main:hover{
    transform:scale(1.05);
}

.btn-light{
    background:rgba(255,255,255,0.1);
    color:white;
    border:1px solid rgba(255,255,255,0.2);
}

.btn-light:hover{
    background:white;
    color:#0f172a;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">

    <div class="logo">
        <img src="https://tse3.mm.bing.net/th/id/OIP.4mmYWjzOGroRawMZ39_NjgHaHa?rs=1&pid=ImgDetMain&o=7&rm=3">
    </div>

    <ul>
        <li><a href="#">Home</a></li>
        <li><a href="#ocp">OCP</a></li>
        <li><a href="#tsp">TSP</a></li>
    </ul>

    <a href="/login" class="btn-login">Login</a>

</div>

<!-- HERO -->
<div class="hero">
    <div class="hero-text">
        <h1>Engrais TSP MFS/C </h1>

        <p>le piratage de la qualité des engrais</p>

        <p>
Cette plateforme centralise
les analyses et données laboratoires et
process des M.P. et P.F
des lignes engrais de Safi
        </p>

        <div class="buttons">
            <a href="/login" class="btn-main">Login</a>
            <a href="#ocp" class="btn-light">Découvrir</a>
        </div>
    </div>
</div>

</body>
</html> 