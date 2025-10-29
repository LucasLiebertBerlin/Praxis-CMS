<?php
require_once 'config/config.php';

// Wartungsmodus prüfen
if (isMaintenanceMode() && !isLoggedIn()) {
    include 'maintenance.php';
    exit;
}

// Einstellungen laden
$siteTitle = getSetting('site_title', 'Praxis Dr. Kleiber');
$siteSubtitle = getSetting('site_subtitle', 'Ihre Gesundheit ist unser Anliegen');
$metaDescription = getSetting('meta_description', '');

// Hero-Einstellungen
$heroBackgroundType = getSetting('hero_background_type', 'color');
$heroBackgroundColor = getSetting('hero_background_color', '#2C7A7B');
$heroTextColor = getSetting('hero_text_color', '#FFFFFF');
$heroHeight = getSetting('hero_height', '400');

// Info-Box
$infoboxEnabled = getSetting('infobox_enabled', '1');
$infoboxText = getSetting('infobox_text', '');
$infoboxColor = getSetting('infobox_color', 'blue');
$infoboxIcon = getSetting('infobox_icon', '⚕️');

// Design
$primaryColor = getSetting('primary_color', '#2C7A7B');
$secondaryColor = getSetting('secondary_color', '#319795');
$textColor = getSetting('text_color', '#2D3748');
$backgroundColor = getSetting('background_color', '#FFFFFF');
$linkColor = getSetting('link_color', '#2C7A7B');

// Kontakt
$contactPhone = getSetting('contact_phone', '');
$contactEmail = getSetting('contact_email', '');
$contactAddress = getSetting('contact_address', '');
$contactCity = getSetting('contact_city', '');

// Maps
$mapsEnabled = getSetting('maps_enabled', '0');

// Öffnungszeiten laden
$stmt = $pdo->query("SELECT * FROM opening_hours ORDER BY weekday ASC");
$openingHours = $stmt->fetchAll();

// Leistungen laden
$stmt = $pdo->query("SELECT * FROM services WHERE is_active = 1 ORDER BY sort_order ASC, id DESC");
$services = $stmt->fetchAll();

// Aktuelle News laden
$stmt = $pdo->query("SELECT * FROM news WHERE is_active = 1 ORDER BY published_at DESC LIMIT 3");
$news = $stmt->fetchAll();

// Team laden
$stmt = $pdo->query("SELECT * FROM team_members WHERE is_active = 1 ORDER BY sort_order ASC");
$team = $stmt->fetchAll();

// Bewertungen laden
$stmt = $pdo->query("SELECT * FROM testimonials WHERE is_active = 1 ORDER BY is_featured DESC, created_at DESC LIMIT 8");
$testimonials = $stmt->fetchAll();

// FAQs laden
$stmt = $pdo->query("SELECT * FROM faqs WHERE is_active = 1 ORDER BY sort_order ASC, id ASC");
$faqs = $stmt->fetchAll();

// Galerie laden
$stmt = $pdo->query("SELECT * FROM gallery WHERE is_active = 1 ORDER BY sort_order ASC, created_at DESC");
$galleryItems = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= escape($siteTitle) ?> - <?= escape($siteSubtitle) ?></title>
    <meta name="description" content="<?= escape($metaDescription) ?>">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: <?= getSetting('font_family', 'system-ui, -apple-system, sans-serif') ?>;
            font-size: <?= getSetting('font_size_base', '16') ?>px;
            line-height: <?= getSetting('line_height', '1.6') ?>;
            color: <?= $textColor ?>;
            background: <?= $backgroundColor ?>;
        }
        
        a {
            color: <?= $linkColor ?>;
            text-decoration: none;
        }
        
        a:hover {
            color: <?= getSetting('link_hover_color', '#234E52') ?>;
        }
        
        .container {
            max-width: <?= getSetting('container_width', '1200') ?>px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* Header */
        header {
            background: <?= getSetting('header_background', '#FFFFFF') ?>;
            padding: 20px 0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            <?= getSetting('header_sticky', '1') == '1' ? 'position: sticky; top: 0; z-index: 1000;' : '' ?>
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            font-size: 24px;
            font-weight: 700;
            color: <?= $primaryColor ?>;
        }
        
        nav ul {
            display: flex;
            list-style: none;
            gap: 30px;
        }
        
        nav a {
            color: <?= getSetting('nav_text_color', '#2D3748') ?>;
            font-weight: 500;
            transition: color 0.3s;
        }
        
        nav a:hover {
            color: <?= getSetting('nav_hover_color', '#2C7A7B') ?>;
        }
        
        /* Hero */
        .hero {
            background: <?= $heroBackgroundColor ?>;
            color: <?= $heroTextColor ?>;
            padding: <?= $heroHeight / 4 ?>px 0;
            text-align: <?= getSetting('hero_alignment', 'center') ?>;
        }
        
        .hero h1 {
            font-size: <?= getSetting('font_size_h1', '36') ?>px;
            margin-bottom: 15px;
        }
        
        .hero p {
            font-size: 20px;
            opacity: 0.9;
        }
        
        /* Info-Box */
        .infobox {
            padding: 15px 20px;
            margin: 20px 0;
            display: flex;
            align-items: center;
            gap: 15px;
            font-weight: 500;
        }
        
        .infobox.blue { background: #BEE3F8; color: #2C5282; }
        .infobox.red { background: #FED7D7; color: #C53030; }
        .infobox.green { background: #C6F6D5; color: #22543D; }
        .infobox.yellow { background: #FEEBC8; color: #744210; }
        .infobox.orange { background: #FED7AA; color: #7C2D12; }
        .infobox.purple { background: #E9D8FD; color: #553C9A; }
        
        .infobox-icon {
            font-size: 24px;
        }
        
        /* Section */
        section {
            padding: <?= getSetting('section_spacing', '60') ?>px 0;
        }
        
        .section-header {
            text-align: center;
            margin-bottom: 50px;
        }
        
        .section-header h2 {
            font-size: <?= getSetting('font_size_h2', '30') ?>px;
            color: <?= $primaryColor ?>;
            margin-bottom: 10px;
        }
        
        .section-header p {
            color: #718096;
            font-size: 18px;
        }
        
        /* Opening Hours */
        .opening-hours-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .opening-day {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            background: #F7FAFC;
            border-left: 4px solid <?= $primaryColor ?>;
        }
        
        .opening-day.closed {
            opacity: 0.6;
            border-left-color: #CBD5E0;
        }
        
        .day-name {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
        }
        
        .day-icon {
            font-size: 20px;
        }
        
        .day-times {
            text-align: right;
            color: #4A5568;
        }
        
        /* Services */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }
        
        .service-card {
            background: white;
            padding: 30px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        
        .service-icon {
            font-size: 48px;
            margin-bottom: 15px;
        }
        
        .service-card h3 {
            font-size: 22px;
            color: <?= $primaryColor ?>;
            margin-bottom: 10px;
        }
        
        .service-card .subtitle {
            color: #718096;
            font-size: 14px;
            margin-bottom: 15px;
        }
        
        .service-card p {
            color: #4A5568;
            line-height: 1.6;
        }
        
        /* News */
        .news-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }
        
        .news-card {
            background: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .news-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        
        .news-content {
            padding: 20px;
        }
        
        .news-card h3 {
            font-size: 20px;
            color: <?= $primaryColor ?>;
            margin-bottom: 10px;
        }
        
        .news-meta {
            font-size: 13px;
            color: #718096;
            margin-bottom: 10px;
        }
        
        .news-card p {
            color: #4A5568;
            line-height: 1.6;
        }
        
        /* Team */
        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }
        
        .team-card {
            background: white;
            padding: 30px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .team-avatar {
            width: 120px;
            height: 120px;
            background: <?= $primaryColor ?>;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            font-weight: bold;
            margin: 0 auto 20px;
        }
        
        .team-card h3 {
            font-size: 20px;
            color: <?= $primaryColor ?>;
            margin-bottom: 5px;
        }
        
        .team-position {
            color: #718096;
            font-size: 14px;
            margin-bottom: 15px;
        }
        
        .team-card p {
            color: #4A5568;
            font-size: 14px;
            line-height: 1.6;
        }
        
        /* Testimonials */
        .testimonials-wrapper {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }

        .testimonial-card {
            background: white;
            padding: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            position: relative;
        }

        .testimonial-quote {
            font-size: 40px;
            color: <?= $secondaryColor ?>;
            position: absolute;
            top: 10px;
            left: 20px;
        }

        .testimonial-comment {
            margin-top: 30px;
            color: #4A5568;
            line-height: 1.7;
        }

        .testimonial-author {
            margin-top: 20px;
            font-weight: 600;
            color: <?= $primaryColor ?>;
        }

        .testimonial-rating {
            color: #ECC94B;
            margin-top: 15px;
            letter-spacing: 3px;
        }

        /* FAQs */
        .faq-list {
            max-width: 900px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .faq-item {
            background: white;
            border-left: 4px solid <?= $primaryColor ?>;
            padding: 20px 25px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        }

        .faq-question {
            font-weight: 600;
            margin-bottom: 10px;
            color: <?= $primaryColor ?>;
        }

        .faq-answer {
            color: #4A5568;
            line-height: 1.6;
        }

        /* Gallery */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .gallery-item {
            position: relative;
            overflow: hidden;
            border-radius: 6px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .gallery-item img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            display: block;
        }

        .gallery-caption {
            position: absolute;
            left: 0;
            bottom: 0;
            width: 100%;
            background: rgba(0,0,0,0.6);
            color: white;
            padding: 12px 15px;
            font-size: 14px;
        }
        
        /* Contact */
        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            max-width: 900px;
            margin: 0 auto;
        }
        
        .contact-item {
            background: white;
            padding: 30px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .contact-icon {
            font-size: 40px;
            margin-bottom: 15px;
        }
        
        .contact-item h3 {
            font-size: 18px;
            color: <?= $primaryColor ?>;
            margin-bottom: 10px;
        }
        
        .contact-item p {
            color: #4A5568;
        }
        
        /* Footer */
        footer {
            background: <?= getSetting('footer_background', '#F7FAFC') ?>;
            color: <?= getSetting('footer_text_color', '#4A5568') ?>;
            padding: 40px 0 20px;
            margin-top: 60px;
        }
        
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 30px;
        }
        
        .footer-section h3 {
            color: <?= $primaryColor ?>;
            margin-bottom: 15px;
        }
        
        .footer-section ul {
            list-style: none;
        }
        
        .footer-section ul li {
            margin-bottom: 10px;
        }
        
        .footer-bottom {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #E2E8F0;
            font-size: 14px;
        }
        
        /* Buttons */
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: <?= $primaryColor ?>;
            color: white;
            font-weight: 500;
            transition: background 0.3s;
            border: none;
            cursor: pointer;
        }
        
        .btn:hover {
            background: <?= $secondaryColor ?>;
            color: white;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            nav ul {
                flex-direction: column;
                gap: 15px;
            }
            
            .hero h1 {
                font-size: 28px;
            }
            
            .services-grid,
            .news-grid,
            .team-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">⚕️ <?= escape($siteTitle) ?></div>
                <nav>
                    <ul>
                        <li><a href="#home">Startseite</a></li>
                        <?php if (!empty($services)): ?>
                            <li><a href="#leistungen">Leistungen</a></li>
                        <?php endif; ?>
                        <?php if (!empty($news)): ?>
                            <li><a href="#aktuelles">Aktuelles</a></li>
                        <?php endif; ?>
                        <?php if (!empty($testimonials)): ?>
                            <li><a href="#bewertungen">Bewertungen</a></li>
                        <?php endif; ?>
                        <?php if (!empty($team)): ?>
                            <li><a href="#team">Team</a></li>
                        <?php endif; ?>
                        <?php if (!empty($galleryItems)): ?>
                            <li><a href="#galerie">Galerie</a></li>
                        <?php endif; ?>
                        <?php if (!empty($faqs)): ?>
                            <li><a href="#faq">FAQ</a></li>
                        <?php endif; ?>
                        <li><a href="#kontakt">Kontakt</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>
    
    <div class="hero" id="home">
        <div class="container">
            <h1><?= escape($siteTitle) ?></h1>
            <p><?= escape($siteSubtitle) ?></p>
        </div>
    </div>
    
    <?php if ($infoboxEnabled == '1' && $infoboxText): ?>
        <div class="container">
            <div class="infobox <?= escape($infoboxColor) ?>">
                <div class="infobox-icon"><?= escape($infoboxIcon) ?></div>
                <div><?= escape($infoboxText) ?></div>
            </div>
        </div>
    <?php endif; ?>
    
    <section id="oeffnungszeiten">
        <div class="container">
            <div class="section-header">
                <h2>🕐 Öffnungszeiten</h2>
                <p>Wir sind für Sie da</p>
            </div>
            
            <div class="opening-hours-grid">
                <?php foreach ($openingHours as $hours): ?>
                    <div class="opening-day <?= $hours['is_closed'] ? 'closed' : '' ?>">
                        <div class="day-name">
                            <span class="day-icon"><?= escape($hours['icon']) ?></span>
                            <strong><?= escape($hours['weekday_name']) ?></strong>
                        </div>
                        <div class="day-times">
                            <?php if ($hours['is_closed']): ?>
                                Geschlossen
                            <?php else: ?>
                                <?php if ($hours['open_time_1']): ?>
                                    <?= formatTime($hours['open_time_1']) ?> - <?= formatTime($hours['close_time_1']) ?>
                                <?php endif; ?>
                                <?php if ($hours['open_time_2']): ?>
                                    <br><?= formatTime($hours['open_time_2']) ?> - <?= formatTime($hours['close_time_2']) ?>
                                <?php endif; ?>
                            <?php endif; ?>
                            <?php if ($hours['special_note']): ?>
                                <br><small><?= escape($hours['special_note']) ?></small>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    
    <?php if (!empty($services)): ?>
        <section id="leistungen" style="background: #F7FAFC;">
            <div class="container">
                <div class="section-header">
                    <h2>⚕️ Unsere Leistungen</h2>
                    <p>Umfassende medizinische Versorgung</p>
                </div>
                
                <div class="services-grid">
                    <?php foreach ($services as $service): ?>
                        <div class="service-card">
                            <div class="service-icon"><?= escape($service['icon']) ?></div>
                            <h3><?= escape($service['title']) ?></h3>
                            <?php if ($service['subtitle']): ?>
                                <div class="subtitle"><?= escape($service['subtitle']) ?></div>
                            <?php endif; ?>
                            <p><?= escape($service['description']) ?></p>
                            <?php if ($service['link_url']): ?>
                                <p style="margin-top: 15px;">
                                    <a href="<?= escape($service['link_url']) ?>" class="btn">
                                        <?= escape($service['link_text'] ?: 'Mehr erfahren') ?>
                                    </a>
                                </p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>
    
    <?php if (!empty($news)): ?>
        <section id="aktuelles">
            <div class="container">
                <div class="section-header">
                    <h2>📰 Aktuelles</h2>
                    <p>Neuigkeiten aus unserer Praxis</p>
                </div>
                
                <div class="news-grid">
                    <?php foreach ($news as $item): ?>
                        <div class="news-card">
                            <?php if ($item['image']): ?>
                                <img src="<?= escape($item['image']) ?>" alt="<?= escape($item['title']) ?>">
                            <?php endif; ?>
                            <div class="news-content">
                                <h3><?= escape($item['title']) ?></h3>
                                <div class="news-meta">
                                    <?= formatDate($item['published_at']) ?>
                                    <?php if ($item['category']): ?>
                                        • <?= escape($item['category']) ?>
                                    <?php endif; ?>
                                </div>
                                <p><?= escape($item['excerpt'] ?: substr(strip_tags($item['content']), 0, 150)) ?>...</p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>
    
    <?php if (!empty($team)): ?>
        <section id="team" style="background: #F7FAFC;">
            <div class="container">
                <div class="section-header">
                    <h2>👥 Unser Team</h2>
                    <p>Lernen Sie uns kennen</p>
                </div>
                
                <div class="team-grid">
                    <?php foreach ($team as $member): ?>
                        <div class="team-card">
                            <div class="team-avatar">
                                <?= strtoupper(substr($member['name'], 0, 1)) ?>
                            </div>
                            <h3><?= escape($member['title'] ? $member['title'] . ' ' : '') ?><?= escape($member['name']) ?></h3>
                            <div class="team-position"><?= escape($member['position']) ?></div>
                            <?php if ($member['description']): ?>
                                <p><?= escape($member['description']) ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>
    
    <?php if (!empty($testimonials)): ?>
        <section id="bewertungen">
            <div class="container">
                <div class="section-header">
                    <h2>⭐ Bewertungen</h2>
                    <p>Das sagen unsere Patientinnen und Patienten</p>
                </div>

                <div class="testimonials-wrapper">
                    <?php foreach ($testimonials as $testimonial): ?>
                        <div class="testimonial-card">
                            <div class="testimonial-quote">"</div>
                            <div class="testimonial-comment"><?= nl2br(escape($testimonial['comment'])) ?></div>
                            <div class="testimonial-rating">
                                <?= str_repeat('★', (int)$testimonial['rating']) ?><?= str_repeat('☆', max(0, 5 - (int)$testimonial['rating'])) ?>
                            </div>
                            <div class="testimonial-author">
                                <?= escape($testimonial['patient_name'] ?: $testimonial['patient_initials'] ?: 'Anonym') ?>
                            </div>
                            <?php if (!empty($testimonial['patient_initials']) && !empty($testimonial['patient_name'])): ?>
                                <div style="color: #718096; font-size: 13px;">(<?= escape($testimonial['patient_initials']) ?>)</div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?php if (!empty($galleryItems)): ?>
        <section id="galerie" style="background: #F7FAFC;">
            <div class="container">
                <div class="section-header">
                    <h2>🖼️ Galerie</h2>
                    <p>Einblicke in unsere Praxis</p>
                </div>

                <div class="gallery-grid">
                    <?php foreach ($galleryItems as $gallery): ?>
                        <div class="gallery-item">
                            <img src="<?= escape($gallery['image']) ?>" alt="<?= escape($gallery['title']) ?>" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22250%22 height=%22220%22%3E%3Crect fill=%22%23f0f0f0%22 width=%22250%22 height=%22220%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 fill=%22%23999%22%3EBild nicht gefunden%3C/text%3E%3C/svg%3E'">
                            <?php if ($gallery['title'] || $gallery['description']): ?>
                                <div class="gallery-caption">
                                    <strong><?= escape($gallery['title']) ?></strong>
                                    <?php if ($gallery['description']): ?>
                                        <br><?= escape($gallery['description']) ?>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?php if (!empty($faqs)): ?>
        <section id="faq">
            <div class="container">
                <div class="section-header">
                    <h2>❓ Häufige Fragen</h2>
                    <p>Antworten auf häufige Anliegen</p>
                </div>

                <div class="faq-list">
                    <?php foreach ($faqs as $faq): ?>
                        <div class="faq-item">
                            <div class="faq-question"><?= escape($faq['question']) ?></div>
                            <div class="faq-answer"><?= nl2br(escape($faq['answer'])) ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>
    
    <section id="kontakt">
        <div class="container">
            <div class="section-header">
                <h2>📧 Kontakt</h2>
                <p>Wir sind für Sie erreichbar</p>
            </div>
            
            <div class="contact-grid">
                <?php if ($contactPhone): ?>
                    <div class="contact-item">
                        <div class="contact-icon">📞</div>
                        <h3>Telefon</h3>
                        <p><a href="tel:<?= escape($contactPhone) ?>"><?= escape($contactPhone) ?></a></p>
                    </div>
                <?php endif; ?>
                
                <?php if ($contactEmail): ?>
                    <div class="contact-item">
                        <div class="contact-icon">✉️</div>
                        <h3>E-Mail</h3>
                        <p><a href="mailto:<?= escape($contactEmail) ?>"><?= escape($contactEmail) ?></a></p>
                    </div>
                <?php endif; ?>
                
                <?php if ($contactAddress): ?>
                    <div class="contact-item">
                        <div class="contact-icon">📍</div>
                        <h3>Adresse</h3>
                        <p><?= escape($contactAddress) ?><br><?= escape($contactCity) ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
    
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3><?= escape($siteTitle) ?></h3>
                    <p><?= escape($siteSubtitle) ?></p>
                </div>
                
                <div class="footer-section">
                    <h3>Kontakt</h3>
                    <ul>
                        <?php if ($contactPhone): ?>
                            <li>📞 <?= escape($contactPhone) ?></li>
                        <?php endif; ?>
                        <?php if ($contactEmail): ?>
                            <li>✉️ <?= escape($contactEmail) ?></li>
                        <?php endif; ?>
                        <?php if ($contactAddress): ?>
                            <li>📍 <?= escape($contactAddress) ?>, <?= escape($contactCity) ?></li>
                        <?php endif; ?>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>Rechtliches</h3>
                    <ul>
                        <li><a href="impressum.php">Impressum</a></li>
                        <li><a href="datenschutz.php">Datenschutz</a></li>
                        <?php if (getSetting('agb_content')): ?>
                            <li><a href="agb.php">AGB</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <?= escape(getSetting('footer_copyright', '© 2024 Praxis Dr. Kleiber. Alle Rechte vorbehalten.')) ?>
                <?php if (isLoggedIn()): ?>
                    <br><a href="admin/index.php" style="margin-top: 10px; display: inline-block;">🔧 Admin-Bereich</a>
                <?php endif; ?>
            </div>
        </div>
    </footer>
</body>
</html>
