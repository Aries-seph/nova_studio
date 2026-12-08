<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NOVA STUDIO</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        <nav class="navbar">
            <a href="{{ route('home') }}" class="logo">NOVA STUDIO</a>
            <ul>
                <li><a href="{{ route('home') }}">Accueil</a></li>
                <li><a href="{{ route('about') }}">A propos</a></li>
                <li><a href="{{ route('services') }}">Services</a></li>
                <li><a href="{{ route('portfolio') }}">Réalisations</a></li>
                <li><a href="{{ route('contact') }}">Contact</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h1>Bienvenue chez NOVA STUDIO</h1>
        <P>Créativité, innovation et excellence digitale.</P>
    </main>
    <footer>
        <p>&copy; 2026 NOVA STUDIO - Tous droits réservés.</p>
    </footer>
</body>
</html>