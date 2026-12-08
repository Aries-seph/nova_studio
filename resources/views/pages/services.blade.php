
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services | NOVA STUDIO</title>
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
    <section class="page-header">
        <h1>Nos services</h1>
        <p>Des solutions adaptées à vos ambitions.</p>
    </section>

    <section class="cards">
        <div class="card">
            <h2>Création web</h2>
            <p>Conception de sites web modernes, fonctionnels et adaptés aux appareils mobiles.</p>
        </div>

        <div class="card">
            <h2>Design graphique</h2>
            <p>Création d'identités visuelles et de supports de communication professionnels.</p>
        </div>

        <div class="card">
            <h2>Communication digitale</h2>
            <p>Développement de votre présence et de votre visibilité sur Internet.</p>
        </div>

        <div class="card">
            <h2>Conseil numérique</h2>
            <p>Accompagnement dans vos projets de transformation digitale.</p>
        </div>
    </section>
</main>

<footer>
    <p>© 2026 NOVA STUDIO. Tous droits réservés.</p>
</footer>

</body>
</html>
