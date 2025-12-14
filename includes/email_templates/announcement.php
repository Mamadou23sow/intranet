<?php
// Helper to generate HTML for announcement emails
function generate_announcement_email($title, $content, $author = '', $date = '') {
    $safeTitle = htmlspecialchars($title);
    $safeContent = nl2br(htmlspecialchars($content));
    $safeAuthor = htmlspecialchars($author);
    $safeDate = htmlspecialchars($date);

    ob_start();
    ?>
    <!doctype html>
    <html>
    <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width,initial-scale=1">
      <style>
        body {font-family: Arial, Helvetica, sans-serif; color:#222;}
        .container {max-width:600px;margin:0 auto;padding:20px;border:1px solid #eee;background:#fff}
        .header {border-bottom:1px solid #eee;padding-bottom:10px;margin-bottom:15px}
        .title {font-size:18px;font-weight:700;color:#111}
        .meta {color:#666;font-size:12px;margin-top:6px}
        .content {margin-top:15px;font-size:14px;line-height:1.45;color:#333}
        .footer {margin-top:20px;color:#888;font-size:12px;border-top:1px solid #eee;padding-top:10px}
        a.btn {display:inline-block;padding:8px 12px;background:#0d6efd;color:#fff;text-decoration:none;border-radius:4px}
      </style>
    </head>
    <body>
      <div class="container">
        <div class="header">
          <div class="title"><?php echo $safeTitle; ?></div>
          <div class="meta">Par <?php echo $safeAuthor ?: 'Direction'; ?> — <?php echo $safeDate; ?></div>
        </div>
        <div class="content"><?php echo $safeContent; ?></div>
        <div class="footer">Cette annonce a été publiée sur l'intranet. <br>Connectez-vous pour plus de détails.</div>
      </div>
    </body>
    </html>
    <?php
    $html = ob_get_clean();
    return $html;
}
