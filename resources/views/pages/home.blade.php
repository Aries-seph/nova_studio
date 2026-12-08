
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil | NOVA STUDIO</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<header>
    <nav>
        <a href="{{ route('home') }}" class="logo">NOVA STUDIO.</a>
        <ul>
            <li><a href="{{ route('home') }}">Accueil</a></li>
            <li><a href="{{ route('about') }}">À propos</a></li>
            <li><a href="{{ route('services') }}">Services</a></li>
            <li><a href="{{ route('portfolio') }}">Réalisations</a></li>
            <li><a href="{{ route('contact') }}">Contact</a></li>
        </ul>
    </nav>
</header>

<main>
    <section class="hero">
        <p class="subtitle">BIENVENUE CHEZ NOVA STUDIO</p>
        <h1>Nous donnons vie à vos <span>idées digitales.</span></h1>
        <p>Nous accompagnons les entreprises dans leur développement numérique grâce à la créativité et à l'innovation.</p>
        <a href="{{ route('services') }}" class="btn">Découvrir nos services</a>
    </section>

    <section class="intro">
        <h2>Créativité sans limites</h2>
        <p>Nous imaginons des solutions digitales modernes pour faire grandir vos projets et valoriser votre identité.</p>
    </section>
</main>

<footer>
    <p>© 2026 NOVA STUDIO. Tous droits réservés.</p>
</footer>

</body>
</html>
