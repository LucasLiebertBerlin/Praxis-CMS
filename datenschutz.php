<?php
require_once 'config/config.php';

$siteTitle = getSetting('site_title', 'Praxis Dr. Kleiber');
$datenschutzContent = getSetting('datenschutz_content', '<h2>Datenschutzerklärung</h2><p>Bitte fügen Sie Ihre Datenschutzerklärung im Admin-Bereich hinzu.</p>');
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datenschutz - <?= escape($siteTitle) ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: system-ui, -apple-system, sans-serif;
            line-height: 1.6;
            color: #2D3748;
            background: #F7FAFC;
        }
        
        header {
            background: white;
            padding: 20px 0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .logo {
            font-size: 24px;
            font-weight: 700;
            color: #2C7A7B;
        }
        
        .content {
            background: white;
            padding: 40px;
            margin: 40px auto;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .content h1, .content h2 {
            color: #2C7A7B;
            margin-bottom: 20px;
        }
        
        .content h2 {
            font-size: 24px;
            margin-top: 30px;
        }
        
        .content p {
            margin-bottom: 15px;
        }
        
        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #2C7A7B;
            text-decoration: none;
        }
        
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="logo">⚕️ <?= escape($siteTitle) ?></div>
        </div>
    </header>
    
    <div class="container">
        <div class="content">
            <a href="index.php" class="back-link">← Zurück zur Startseite</a>
            <?= $datenschutzContent ?>
        </div>
    </div>
</body>
</html>
