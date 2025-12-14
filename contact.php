<?php
$page_title = 'Contactez-nous';
include __DIR__ . '/includes/header.php';
?>

<div class="container mt-4">
    <h3>Contactez-nous</h3>
    <p>Pour toute demande, envoyez un e-mail à <a href="mailto:admin@example.com">admin@example.com</a> ou utilisez le formulaire ci-dessous.</p>

    <form class="card p-3 mt-3" method="post" action="#">
        <label>Votre nom</label>
        <input type="text" name="name" class="form-control mb-2">

        <label>Votre email</label>
        <input type="email" name="email" class="form-control mb-2">

        <label>Message</label>
        <textarea name="message" class="form-control mb-2"></textarea>

        <button class="btn btn-primary">Envoyer</button>
    </form>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>