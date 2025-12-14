<?php
$baseUrl = "/intranet";
$version = "v1.0.0"; // Version du système
?>
</div> <!-- Fin container -->

<style>
    /* FOOTER TOUJOURS EN BAS */
    html {
        height: 100%;
    }

    body {
        background: #f4f7fa;
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }

    .container.mt-4 {
        flex: 1;
    }

    .footer-fixed {
        background: #0F7D18; /* Vert Assemblée Nationale */
        color: white;
        padding: 20px 0 5px 0;
        margin-top: auto;
    }

    .footer-fixed h6 {
        color: #ffffff;
        font-weight: bold;
        margin-bottom: 10px;
        font-size: 15px;
    }

    .footer-fixed p,
    .footer-fixed a {
        color: #e6ffe9;
        font-size: 14px;
        margin: 0;
        padding: 2px 0;
        text-decoration: none;
    }

    .footer-fixed a:hover {
        color: #ffffff;
        text-decoration: underline;
    }

    .footer-bottom {
        text-align: center;
        margin-top: 10px;
        border-top: 1px solid rgba(255,255,255,0.3);
        padding-top: 5px;
        font-size: 13px;
    }
</style>

<footer class="footer-fixed">
    <div class="container">
        <div class="row">

            <!-- Colonne 1 : Contact -->
            <div class="col-md-4">
                <h6>Contact</h6>
                <p>Email : support@assemblee.sn</p>
                <p>Téléphone : +221 33 000 00 00</p>
                <p>Adresse : Assemblée Nationale du Sénégal</p>
            </div>

            <!-- Colonne 2 : Sécurité -->
            <div class="col-md-4">
                <h6>Sécurité</h6>
                <p><a href="#">Politique de sécurité</a></p>
                <p><a href="#">Charte informatique</a></p>
                <p><a href="#">Protection des données</a></p>
            </div>

            <!-- Colonne 3 : Support IT -->
            <div class="col-md-4">
                <h6>Support IT</h6>
                <p><a href="#">Ouvrir un ticket</a></p>
                <p><a href="#">FAQ technique</a></p>
                <p><a href="#">Guide utilisateur</a></p>
            </div>

        </div>

        <!-- Ligne Dynamique -->
        <div class="footer-bottom">
            © <?php echo date("Y"); ?> — Intranet Assemblée Nationale  
            | Version : <?php echo $version; ?>
        </div>
    </div>
</footer>

<!-- JS Bootstrap -->
<script src="<?php echo $baseUrl; ?>/assets/js/bootstrap.bundle.min.js"></script>

</body>
</html>
