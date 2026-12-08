
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réalisations | NOVA STUDIO</title>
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
        <h1>Nos réalisations</h1>
        <p>Quelques exemples de projets que nous pouvons concevoir.</p>
    </section>

    <section class="cards">
        <div class="card">
            <p class="project-number">PROJET 01</p>
            <h2>Site vitrine</h2>
            <p>Une présence professionnelle pour une entreprise de services.</p>
        </div>

        <div class="card">
            <p class="project-number">PROJET 02</p>
            <h2>Identité visuelle</h2>
            <p>Une identité graphique cohérente pour une nouvelle marque.</p>
        </div>

        <div class="card">
            <p class="project-number">PROJET 03</p>
            <h2>Communication digitale</h2>
            <p>Une stratégie de communication pour renforcer une présence en ligne.</p>
        </div>
    </section>
</main>

<footer>
    <p>© 2026 NOVA STUDIO. Tous droits réservés.</p>
</footer>

</body>
</html>
