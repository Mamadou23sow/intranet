<?php
$page_title = 'À propos';
include __DIR__ . '/includes/header.php';
?>

<div class="container mt-4">
    <h2>À propos de l'Intranet</h2>
    
    <h4 class="mt-4">Bienvenue sur l'Intranet de l'Assemblée Nationale</h4>
    <p>
        L'Intranet de l'Assemblée Nationale est une plateforme collaborative et sécurisée conçue pour 
        faciliter la communication et la coordination entre les membres de l'institution. Elle offre un espace 
        centralisé pour accéder aux informations, documents et outils essentiels.
    </p>

    <h4 class="mt-4">Nos objectifs</h4>
    <ul>
        <li><strong>Centraliser l'information :</strong> Un accès facile à tous les documents et données officiels</li>
        <li><strong>Faciliter la collaboration :</strong> Outils pour le travail d'équipe et la coordination</li>
        <li><strong>Améliorer l'efficacité :</strong> Processus modernisés et automatisés pour gagner du temps</li>
        <li><strong>Sécuriser les données :</strong> Protection rigoureuse des informations sensibles</li>
    </ul>

    <h4 class="mt-4">Fonctionnalités principales</h4>
    <div class="row">
        <div class="col-md-6">
            <div class="card p-3 mb-3">
                <h5>📁 Gestion documentaire</h5>
                <p>Accédez et gérez facilement tous vos documents officiels en un seul endroit.</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card p-3 mb-3">
                <h5>🗓️ Agenda partagé</h5>
                <p>Coordonnez vos réunions et événements avec tous les membres.</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card p-3 mb-3">
                <h5>🎫 Tickets de support IT</h5>
                <p>Signalez les problèmes techniques et suivez leur résolution en temps réel.</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card p-3 mb-3">
                <h5>🔄 Workflows automatisés</h5>
                <p>Optimisez les processus administratifs grâce à l'automatisation.</p>
            </div>
        </div>
    </div>

    <h4 class="mt-4">Sécurité et confidentialité</h4>
    <p>
        La sécurité de vos données est notre priorité absolue. L'Intranet utilise un système d'authentification robuste 
        et des protocoles de chiffrage avancés pour protéger toutes les informations sensibles. Seul le personnel autorisé 
        peut accéder aux données correspondant à ses droits.
    </p>

    <h4 class="mt-4">Support technique</h4>
    <p>
        Vous avez des questions ou rencontrez un problème ? Notre équipe IT est à votre disposition pour vous aider.
        <br>
        <strong>Email :</strong> <a href="mailto:support@assemblee.sn">support@assemblee.sn</a><br>
        <strong>Téléphone :</strong> +221 33 000 00 00
    </p>

    <hr class="my-4">
    <p class="text-muted">
        <small>Dernière mise à jour : <?php echo date("d/m/Y"); ?></small>
    </p>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>