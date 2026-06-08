<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>OCP Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
body {
    margin: 0;
    font-family: 'Inter', sans-serif;
    height: 100vh;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* BACKGROUND */
.bg {
    position: absolute;
    width: 100%;
    height: 100%;
    background: url("https://barlamantoday.com/wp-content/uploads/2024/04/Copie-de-Copie-de-Copie-de-Copie-de-WEB-SITE-PIC22-1024x568.png") center/cover no-repeat;
    filter: brightness(0.6);
    z-index: 0;
}

.overlay {
    position: absolute;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(0,0,0,0.7), rgba(0,80,50,0.6));
    z-index: 1;
}

/* TOP MENU */
.top-menu {
    position: absolute;
    top: 20px;
    left: 50%;
    transform: translateX(-50%);
    width: 85%;
    background: white;
    z-index: 10;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 25px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}

.top-menu .logo {
    color: #1e4d3b;
    font-weight: 800;
}

.top-menu ul {
    list-style: none;
    display: flex;
    gap: 25px;
    margin: 0;
    padding: 0;
}

.top-menu ul li {
    font-weight: 600;
    color: #2f6f55;
}

/* LOGIN BOX */
.login-container {
    position: relative;
    z-index: 2;
    width: 900px;
    height: 520px;
    display: flex;
    border-radius: 25px;
    overflow: hidden;
    backdrop-filter: blur(18px);
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(0,255,150,0.2);
    box-shadow: 0 25px 70px rgba(0,0,0,0.5);
}

/* LEFT */
.left-side {
    flex: 1;
    background: rgba(0,0,0,0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    color: white;
    text-align: center;
}

.left-side h1 {
    font-size: 42px;
    font-weight: 800;
    color: #00ff9d;
    animation: glow 2s infinite alternate;
}

.left-side p {
    color: #cbd5e1;
}

@keyframes glow {
    from { text-shadow: 0 0 10px #00ff9d; }
    to { text-shadow: 0 0 25px #00ff9d; }
}

/* RIGHT */
.right-side {
    flex: 1;
    padding: 60px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

h2 {
    color: #00ff9d;
    font-weight: 700;
}

.subtitle {
    color: #cbd5e1;
    margin-bottom: 25px;
}

/* INPUT */
.form-control {
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(0,255,150,0.2);
    color: white;
    border-radius: 12px;
    padding: 12px;
}

.form-control::placeholder {
    color: #94a3b8;
}

.form-control:focus {
    border-color: #00ff9d;
    box-shadow: 0 0 12px rgba(0,255,157,0.4);
    background: rgba(255,255,255,0.1);
    color: white;
}

/* BUTTON */
.btn-login {
    background: linear-gradient(90deg, #00ff9d, #1dbf73);
    border: none;
    padding: 12px;
    border-radius: 12px;
    font-weight: 700;
    color: #0b1f17;
    transition: 0.3s;
}

.btn-login:hover {
    transform: scale(1.05);
    box-shadow: 0 0 20px rgba(0,255,157,0.5);
}

.small-text {
    text-align: center;
    margin-top: 15px;
    color: #cbd5e1;
    font-size: 12px;
}
</style>

</head>

<body>

<!-- BACKGROUND -->
<div class="bg"></div>
<div class="overlay"></div>

<!-- MENU -->
<div class="top-menu">
    <div class="logo">Engrais TSP MFS/C</div>
    <ul>
        <li><a href="/" style="text-decoration:none; color:#2f6f55;">Home</a></li>
        <li>About</li>
        <li>Services</li>
        <li>Contact</li>
    </ul>
</div>

<!-- LOGIN -->
<div class="login-container">

    <!-- LEFT -->
    <div class="left-side">
        <h1>OCP</h1>
        <p>connexion pilotage System</p>
    </div>

    <!-- RIGHT -->
    <div class="right-side">

        <h2>Connexion</h2>
        <p class="subtitle">Accédez à votre espace sécurisé</p>

        <!-- ERROR -->
        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first('username') }}
            </div>
        @endif

        <form action="/login" method="POST">
            @csrf

            <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>

            <input type="password" name="password" class="form-control mb-3" placeholder="Mot de passe" required>

            <button class="btn-login w-100">Se connecter</button>
        </form>

        <div class="small-text">
         Engrais TSP MFS/C © 2026
        </div>

    </div>

</div>

</body>
</html>