<link rel='stylesheet' href='../public/style.css'>
<header><h1>TP Football</h1></header>
<div class='container'>
<p>Bienvenue, <?= $_SESSION['user']['username'] ?? '' ?></p>
<nav>
<a class='btn' href='?action=championnats'>Championnat</a>
<a class='btn' href='?action=equipes'>Équipes</a>
<a class='btn' href='?action=classement'>Classement</a>
<a class='btn' href='logout.php'>Déconnexion</a>
</nav>
</div>