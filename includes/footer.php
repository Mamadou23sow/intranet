<?php
$baseUrl = "/intranet";
$version = "v1.0.0";
?>
</div> <!-- Fin container -->

<style>
html { height: 100%; }

body {
    background: #f4f7fa;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

.container.mt-4 { flex: 1; }

.footer-fixed {
    background: #0F7D18;
    color: white;
    padding: 20px 0 5px 0;
    margin-top: auto;
}

.footer-fixed h6 {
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

            <!-- Contact -->
            <div class="col-md-4">
                <h6>Contact</h6>
                <p>Email : support@assemblee.sn</p>
                <p>Téléphone : +221 33 000 00 00</p>
                <p>Adresse : Assemblée Nationale du Sénégal</p>
            </div>

            <!-- Sécurité -->
            <div class="col-md-4">
                <h6>Sécurité</h6>
                <p><a href="<?= $baseUrl; ?>/pages/security.php">Politique de sécurité</a></p>
                <p><a href="<?= $baseUrl; ?>/pages/charte.php">Charte informatique</a></p>
                <p><a href="<?= $baseUrl; ?>/pages/privacy.php">Protection des données</a></p>
            </div>

            <!-- Support IT -->
            <div class="col-md-4">
              <h6>Support IT</h6>

              <p>
                  <a href="<?php echo $baseUrl; ?>/modules/tickets/index.php">
                     Ouvrir un ticket
                  </a>
              </p>

               <?php if (!empty($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
               <!-- ADMIN -->
               <p>
                  <a href="<?php echo $baseUrl; ?>/modules/admin/faq_admin.php">
                    Gestion FAQ
                  </a>
               </p>
               <?php else: ?>
               <!-- UTILISATEUR -->
               <p>
                  <a href="<?php echo $baseUrl; ?>/pages/faq.php">
                        FAQ technique
                  </a>
               </p>
              <?php endif; ?>

              <p>
                   <a href="<?php echo $baseUrl; ?>/pages/guide.php">
                    Guide utilisateur
                  </a>
               </p>
            </div>

        </div>

        <div class="footer-bottom">
            © <?= date("Y"); ?> — Intranet Assemblée Nationale  
            | Version : <?= $version; ?>
        </div>
    </div>
</footer>

<script src="<?= $baseUrl; ?>/assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
