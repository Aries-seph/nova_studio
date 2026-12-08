
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>À propos | NOVA STUDIO</title>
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
        <h1>Qui sommes-nous ?</h1>
        <p>Découvrez l'univers de NOVA STUDIO.</p>
    </section>

    <section class="content">
        <h2>Notre histoire</h2>
        <p>NOVA STUDIO est une agence digitale fictive créée pour accompagner les entreprises et les entrepreneurs dans leurs projets numériques.</p>

        <h2>Notre mission</h2>
        <p>Proposer des solutions créatives, modernes et accessibles pour répondre aux besoins de nos clients.</p>

        <h2>Nos valeurs</h2>
        <div class="cards">
            <div class="card"><h3>Créativité</h3><p>Imaginer des idées originales.</p></div>
            <div class="card"><h3>Innovation</h3><p>Adopter les nouvelles technologies.</p></div>
            <div class="card"><h3>Excellence</h3><p>Viser la qualité dans chaque projet.</p></div>
        </div>
    </section>
</main>

<footer>
    <p>© 2026 NOVA STUDIO. Tous droits réservés.</p>
</footer>

</body>
</html>
