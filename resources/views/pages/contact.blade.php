
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact | NOVA STUDIO</title>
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
        <h1>Contactez-nous</h1>
        <p>Parlons ensemble de votre prochain projet.</p>
    </section>

    <section class="contact-content">
        <div class="contact-info">
            <h2>Restons en contact</h2>
            <p>Email : contact@novastudio.com</p>
            <p>Téléphone : +242 06 143 19 37</p>
            <p>Adresse : Pointe-Noire, Congo</p>
        </div>

        <div class="contact-form">
            <h2>Envoyez-nous un message</h2>

            <form>
                <label>Nom complet</label>
                <input type="text" placeholder="Votre nom">

                <label>Adresse email</label>
                <input type="email" placeholder="Votre adresse email">

                <label>Sujet</label>
                <input type="text" placeholder="Sujet de votre message">

                <label>Message</label>
                <textarea rows="5" placeholder="Votre message"></textarea>

                <button type="button">Envoyer</button>
            </form>
        </div>
    </section>
</main>

<footer>
    <p>© 2026 NOVA STUDIO. Tous droits réservés.</p>
</footer>

</body>
</html>
