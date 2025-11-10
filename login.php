<?php
session_start();
include "db.php";

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') $error = 'Veuillez renseigner tous les champs.';
    else {
        $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username=? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res && $res->num_rows === 1) {
            $user = $res->fetch_assoc();
            $stored = $user['password'];
            $ok = (password_verify($password, $stored) || $password === $stored);
            if ($ok) {
                unset($user['password']);
                $_SESSION['user'] = $user;
                header('Location: dashboard.php');
                exit();
            } else $error = 'Nom d\'utilisateur ou mot de passe incorrect.';
        } else $error = 'Nom d\'utilisateur ou mot de passe incorrect.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Connexion - Mini Inventaire</title>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
<style>
*{box-sizing:border-box;margin:0;padding:0;font-family:'Roboto',sans-serif;}
body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    position:relative;
    overflow:hidden;
}
body::before{
    content:"";
    position:absolute;
    top:0; left:0; right:0; bottom:0;
    background:url('images/background.jpg') no-repeat center center fixed;
    background-size:cover;
    filter:blur(1px) brightness(0.8);
    z-index:-1;
}
.login-container{
    background:rgba(255,255,255,0.95);
    padding:40px 30px;
    border-radius:15px;
    box-shadow:0 12px 35px rgba(0,0,0,0.18);
    width:360px;
    text-align:center;
    transition:transform 0.2s;
    position:relative;
    z-index:1;
}
.login-container:hover{ transform: translateY(-4px); }

h1{ font-size:24px; color:#2c3e50; margin-bottom:8px; font-weight:700; }
p.subtitle{ font-size:14px; color:#6c7a89; margin-bottom:20px; }
.input-group{ position:relative; margin-bottom:15px; }
.input-group input{
    width:100%;
    padding:12px 40px;
    border:1px solid #d1d9e0;
    border-radius:8px;
    font-size:14px;
    outline:none;
    transition:0.2s;
}
.input-group input:focus{ border-color:#3498db; box-shadow:0 4px 12px rgba(52,152,219,0.1); }
.input-group i{ position:absolute; left:12px; top:50%; transform:translateY(-50%); color:#3498db; font-size:16px; }
.input-group .toggle-pass{ right:12px; left:auto; cursor:pointer; }
button{
    width:100%;
    padding:12px;
    background:linear-gradient(90deg,#3498db,#2c3e50);
    border:none;
    border-radius:8px;
    color:white;
    font-weight:600;
    cursor:pointer;
    transition:0.2s;
}
button:hover{ background:linear-gradient(90deg,#2c3e50,#3498db); }
.error{
    background:#fff0f0;
    color:#c0392b;
    padding:10px;
    border-radius:8px;
    margin-bottom:15px;
    font-size:13px;
}
.footer{ margin-top:15px; font-size:12px; color:#7f8c8d; }
</style>
</head>
<body>

<div class="login-container">
    <!-- Logo officiel -->
   

    <h1>Mini Inventaire</h1>
    <p class="subtitle">Gestion du matériel de bureau</p>

    <?php if($error) echo "<div class='error'>$error</div>"; ?>

    <form method="post" autocomplete="off">
        <div class="input-group">
            <i class="fas fa-user"></i>
            <input type="text" name="username" placeholder="Nom d'utilisateur" required>
        </div>
        <div class="input-group">
            <i class="fas fa-lock"></i>
            <input type="password" id="password" name="password" placeholder="Mot de passe" required>
            <i class="fas fa-eye toggle-pass" onclick="togglePassword()"></i>
        </div>
        <button type="submit">Se connecter</button>
    </form>

    <div class="footer">
        Comptes tests: admin / user
    </div>
</div>

<script>
function togglePassword(){
    const pass = document.getElementById('password');
    pass.type = (pass.type === 'password') ? 'text' : 'password';
}
</script>

</body>
</html>