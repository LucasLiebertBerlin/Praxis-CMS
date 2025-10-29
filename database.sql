-- Praxis Dr. Kleiber - Datenbank Schema
-- Vollständige CMS-Datenbank mit erweiterten Anpassungsmöglichkeiten

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- --------------------------------------------------------
-- Tabelle: users (Benutzerverwaltung)
-- --------------------------------------------------------
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','editor','viewer') DEFAULT 'editor',
  `is_active` tinyint(1) DEFAULT 1,
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Standard Admin-User (Passwort: admin123 - BITTE ÄNDERN!)
INSERT INTO `users` (`username`, `email`, `password_hash`, `role`, `is_active`) VALUES
('admin', 'admin@praxis-kleiber.de', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1);

-- --------------------------------------------------------
-- Tabelle: settings (Globale Einstellungen)
-- --------------------------------------------------------
CREATE TABLE `settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text,
  `setting_type` enum('text','textarea','color','image','number','boolean','select') DEFAULT 'text',
  `category` varchar(50) DEFAULT 'general',
  `description` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Umfangreiche Standard-Einstellungen
INSERT INTO `settings` (`setting_key`, `setting_value`, `setting_type`, `category`, `description`) VALUES
-- Hero-Bereich
('site_title', 'Praxis Dr. Kleiber', 'text', 'hero', 'Haupttitel der Praxis'),
('site_subtitle', 'Ihre Gesundheit ist unser Anliegen', 'text', 'hero', 'Untertitel/Slogan'),
('hero_background_type', 'color', 'select', 'hero', 'Hintergrund-Typ (color/image/gradient)'),
('hero_background_color', '#2C7A7B', 'color', 'hero', 'Hintergrundfarbe Hero'),
('hero_background_image', '', 'image', 'hero', 'Hintergrundbild Hero'),
('hero_text_color', '#FFFFFF', 'color', 'hero', 'Textfarbe Hero'),
('hero_height', '400', 'number', 'hero', 'Höhe Hero-Bereich (px)'),
('hero_alignment', 'center', 'select', 'hero', 'Textausrichtung (left/center/right)'),
('hero_overlay_opacity', '0.3', 'number', 'hero', 'Overlay-Transparenz (0-1)'),
('hero_animation', 'fade', 'select', 'hero', 'Animation (fade/slide/none)'),

-- Info-Box
('infobox_enabled', '1', 'boolean', 'infobox', 'Info-Box anzeigen'),
('infobox_text', 'Wichtiger Hinweis: Diese Woche Mittwoch geschlossen.', 'textarea', 'infobox', 'Info-Box Text'),
('infobox_color', 'blue', 'select', 'infobox', 'Farbe (red/green/blue/yellow/orange/purple)'),
('infobox_icon', '⚕️', 'text', 'infobox', 'Icon/Emoji'),
('infobox_position', 'top', 'select', 'infobox', 'Position (top/bottom/floating)'),
('infobox_dismissible', '0', 'boolean', 'infobox', 'Schließbar'),
('infobox_animation', '1', 'boolean', 'infobox', 'Animation aktivieren'),

-- Kontaktinformationen
('contact_phone', '+49 123 456789', 'text', 'contact', 'Telefonnummer'),
('contact_email', 'info@praxis-kleiber.de', 'text', 'contact', 'E-Mail-Adresse'),
('contact_address', 'Musterstraße 123', 'text', 'contact', 'Straße und Hausnummer'),
('contact_city', '12345 Musterstadt', 'text', 'contact', 'PLZ und Stadt'),
('contact_fax', '', 'text', 'contact', 'Faxnummer'),
('contact_emergency', '', 'text', 'contact', 'Notfallnummer'),

-- Social Media
('social_facebook', '', 'text', 'social', 'Facebook URL'),
('social_instagram', '', 'text', 'social', 'Instagram URL'),
('social_twitter', '', 'text', 'social', 'Twitter URL'),
('social_linkedin', '', 'text', 'social', 'LinkedIn URL'),
('social_youtube', '', 'text', 'social', 'YouTube URL'),
('social_xing', '', 'text', 'social', 'Xing URL'),

-- Google Maps
('maps_enabled', '0', 'boolean', 'maps', 'Google Maps anzeigen'),
('maps_api_key', '', 'text', 'maps', 'Google Maps API Key'),
('maps_latitude', '51.1657', 'text', 'maps', 'Breitengrad'),
('maps_longitude', '10.4515', 'text', 'maps', 'Längengrad'),
('maps_zoom', '15', 'number', 'maps', 'Zoom-Level'),
('maps_style', 'default', 'select', 'maps', 'Karten-Stil'),

-- Design & Layout
('primary_color', '#2C7A7B', 'color', 'design', 'Primärfarbe'),
('secondary_color', '#319795', 'color', 'design', 'Sekundärfarbe'),
('accent_color', '#38B2AC', 'color', 'design', 'Akzentfarbe'),
('text_color', '#2D3748', 'color', 'design', 'Textfarbe'),
('background_color', '#FFFFFF', 'color', 'design', 'Hintergrundfarbe'),
('link_color', '#2C7A7B', 'color', 'design', 'Link-Farbe'),
('link_hover_color', '#234E52', 'color', 'design', 'Link-Hover-Farbe'),

-- Typografie
('font_family', 'system-ui, -apple-system, sans-serif', 'text', 'typography', 'Schriftart'),
('font_size_base', '16', 'number', 'typography', 'Basis-Schriftgröße (px)'),
('font_size_h1', '36', 'number', 'typography', 'H1-Größe (px)'),
('font_size_h2', '30', 'number', 'typography', 'H2-Größe (px)'),
('font_size_h3', '24', 'number', 'typography', 'H3-Größe (px)'),
('line_height', '1.6', 'number', 'typography', 'Zeilenhöhe'),
('letter_spacing', '0', 'number', 'typography', 'Buchstabenabstand (px)'),

-- Layout
('container_width', '1200', 'number', 'layout', 'Container-Breite (px)'),
('section_spacing', '60', 'number', 'layout', 'Abstand zwischen Sektionen (px)'),
('border_radius', '0', 'number', 'layout', 'Ecken-Radius (px)'),
('box_shadow', '0 2px 4px rgba(0,0,0,0.1)', 'text', 'layout', 'Box-Shadow'),

-- Header
('header_style', 'default', 'select', 'header', 'Header-Stil (default/minimal/centered)'),
('header_sticky', '1', 'boolean', 'header', 'Fixierter Header'),
('header_background', '#FFFFFF', 'color', 'header', 'Header-Hintergrund'),
('header_height', '80', 'number', 'header', 'Header-Höhe (px)'),
('logo_image', '', 'image', 'header', 'Logo-Bild'),
('logo_width', '150', 'number', 'header', 'Logo-Breite (px)'),
('logo_position', 'left', 'select', 'header', 'Logo-Position (left/center/right)'),

-- Navigation
('nav_style', 'horizontal', 'select', 'navigation', 'Navigation-Stil (horizontal/vertical)'),
('nav_position', 'right', 'select', 'navigation', 'Navigation-Position (left/center/right)'),
('nav_text_color', '#2D3748', 'color', 'navigation', 'Navigation-Textfarbe'),
('nav_hover_color', '#2C7A7B', 'color', 'navigation', 'Navigation-Hover-Farbe'),
('nav_active_color', '#2C7A7B', 'color', 'navigation', 'Navigation-Aktiv-Farbe'),

-- Footer
('footer_background', '#F7FAFC', 'color', 'footer', 'Footer-Hintergrund'),
('footer_text_color', '#4A5568', 'color', 'footer', 'Footer-Textfarbe'),
('footer_columns', '3', 'number', 'footer', 'Anzahl Spalten'),
('footer_copyright', '© 2024 Praxis Dr. Kleiber. Alle Rechte vorbehalten.', 'text', 'footer', 'Copyright-Text'),
('footer_show_social', '1', 'boolean', 'footer', 'Social Media Icons anzeigen'),

-- SEO
('meta_description', 'Praxis Dr. Kleiber - Ihre Gesundheit ist unser Anliegen', 'textarea', 'seo', 'Meta-Beschreibung'),
('meta_keywords', 'Arzt, Praxis, Gesundheit, Kleiber', 'text', 'seo', 'Meta-Keywords'),
('meta_author', 'Praxis Dr. Kleiber', 'text', 'seo', 'Meta-Author'),
('favicon', '', 'image', 'seo', 'Favicon'),
('og_image', '', 'image', 'seo', 'Open Graph Bild'),

-- Funktionen
('appointment_booking_enabled', '0', 'boolean', 'features', 'Online-Terminbuchung'),
('appointment_booking_url', '', 'text', 'features', 'Terminbuchungs-URL'),
('newsletter_enabled', '0', 'boolean', 'features', 'Newsletter-Anmeldung'),
('contact_form_enabled', '1', 'boolean', 'features', 'Kontaktformular'),
('cookie_consent_enabled', '1', 'boolean', 'features', 'Cookie-Hinweis'),
('maintenance_mode', '0', 'boolean', 'features', 'Wartungsmodus'),
('analytics_code', '', 'textarea', 'features', 'Analytics-Code (Google Analytics, etc.)'),

-- Impressum & Datenschutz
('impressum_content', '<h2>Impressum</h2><p>Hier steht Ihr Impressum...</p>', 'textarea', 'legal', 'Impressum-Inhalt'),
('datenschutz_content', '<h2>Datenschutzerklärung</h2><p>Hier steht Ihre Datenschutzerklärung...</p>', 'textarea', 'legal', 'Datenschutz-Inhalt'),
('agb_content', '', 'textarea', 'legal', 'AGB-Inhalt'),

-- Spracheinstellungen
('site_language', 'de', 'select', 'language', 'Sprache (de/en/fr)'),
('date_format', 'd.m.Y', 'text', 'language', 'Datumsformat'),
('time_format', 'H:i', 'text', 'language', 'Zeitformat'),
('timezone', 'Europe/Berlin', 'text', 'language', 'Zeitzone');

-- --------------------------------------------------------
-- Tabelle: opening_hours (Öffnungszeiten)
-- --------------------------------------------------------
CREATE TABLE `opening_hours` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `weekday` tinyint(1) NOT NULL COMMENT '0=Montag, 6=Sonntag',
  `weekday_name` varchar(20) NOT NULL,
  `is_closed` tinyint(1) DEFAULT 0,
  `open_time_1` time DEFAULT NULL,
  `close_time_1` time DEFAULT NULL,
  `open_time_2` time DEFAULT NULL COMMENT 'Für Mittagspause',
  `close_time_2` time DEFAULT NULL,
  `special_note` varchar(255) DEFAULT NULL,
  `icon` varchar(50) DEFAULT '📅',
  `sort_order` int(11) DEFAULT 0,
  `color` varchar(7) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Standard-Öffnungszeiten
INSERT INTO `opening_hours` (`weekday`, `weekday_name`, `is_closed`, `open_time_1`, `close_time_1`, `open_time_2`, `close_time_2`, `icon`, `sort_order`) VALUES
(0, 'Montag', 0, '08:00:00', '12:00:00', '14:00:00', '18:00:00', '📅', 0),
(1, 'Dienstag', 0, '08:00:00', '12:00:00', '14:00:00', '18:00:00', '📅', 1),
(2, 'Mittwoch', 0, '08:00:00', '12:00:00', NULL, NULL, '📅', 2),
(3, 'Donnerstag', 0, '08:00:00', '12:00:00', '14:00:00', '18:00:00', '📅', 3),
(4, 'Freitag', 0, '08:00:00', '12:00:00', NULL, NULL, '📅', 4),
(5, 'Samstag', 1, NULL, NULL, NULL, NULL, '📅', 5),
(6, 'Sonntag', 1, NULL, NULL, NULL, NULL, '📅', 6);

-- --------------------------------------------------------
-- Tabelle: services (Leistungen/Dienstleistungen)
-- --------------------------------------------------------
CREATE TABLE `services` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `description` text,
  `icon` varchar(100) DEFAULT '⚕️',
  `image` varchar(255) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `color` varchar(7) DEFAULT NULL,
  `link_url` varchar(255) DEFAULT NULL,
  `link_text` varchar(100) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `price` varchar(50) DEFAULT NULL,
  `duration` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Beispiel-Leistungen
INSERT INTO `services` (`title`, `subtitle`, `description`, `icon`, `sort_order`, `is_active`, `category`) VALUES
('Allgemeinmedizin', 'Umfassende medizinische Betreuung', 'Wir bieten Ihnen eine ganzheitliche medizinische Versorgung für die ganze Familie.', '🏥', 1, 1, 'Hauptleistungen'),
('Vorsorgeuntersuchungen', 'Früherkennung für Ihre Gesundheit', 'Regelmäßige Check-ups und Vorsorgeuntersuchungen zur Früherkennung von Krankheiten.', '🔍', 2, 1, 'Hauptleistungen'),
('Impfberatung', 'Schutz durch Impfungen', 'Umfassende Beratung und Durchführung aller empfohlenen Impfungen.', '💉', 3, 1, 'Hauptleistungen'),
('Labordiagnostik', 'Moderne Laboruntersuchungen', 'Schnelle und zuverlässige Laboranalysen direkt in unserer Praxis.', '🧪', 4, 1, 'Diagnostik'),
('EKG & Belastungs-EKG', 'Herzdiagnostik', 'Untersuchung der Herzfunktion in Ruhe und unter Belastung.', '❤️', 5, 1, 'Diagnostik'),
('Ultraschall', 'Sonographie', 'Moderne Ultraschalldiagnostik für verschiedene Organsysteme.', '📡', 6, 1, 'Diagnostik');

-- --------------------------------------------------------
-- Tabelle: news (Aktuelles/Blog)
-- --------------------------------------------------------
CREATE TABLE `news` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `content` text NOT NULL,
  `excerpt` text,
  `image` varchar(255) DEFAULT NULL,
  `author` varchar(100) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `tags` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `is_featured` tinyint(1) DEFAULT 0,
  `published_at` datetime DEFAULT NULL,
  `views` int(11) DEFAULT 0,
  `allow_comments` tinyint(1) DEFAULT 0,
  `meta_description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Beispiel-Beiträge
INSERT INTO `news` (`title`, `subtitle`, `content`, `excerpt`, `is_active`, `is_featured`, `published_at`, `category`) VALUES
('Willkommen in unserer neuen Praxis', 'Wir freuen uns auf Sie', '<p>Liebe Patientinnen und Patienten,</p><p>wir freuen uns, Sie in unserer neu gestalteten Praxis begrüßen zu dürfen. Mit modernster Ausstattung und einem erfahrenen Team stehen wir Ihnen zur Verfügung.</p>', 'Wir freuen uns, Sie in unserer neu gestalteten Praxis begrüßen zu dürfen.', 1, 1, NOW(), 'Allgemein'),
('Grippeschutzimpfung jetzt verfügbar', 'Schützen Sie sich rechtzeitig', '<p>Die Grippesaison steht vor der Tür. Vereinbaren Sie jetzt Ihren Termin für die Grippeschutzimpfung.</p><p>Besonders empfohlen für Risikogruppen und Menschen über 60 Jahre.</p>', 'Die Grippesaison steht vor der Tür. Vereinbaren Sie jetzt Ihren Termin.', 1, 1, NOW(), 'Gesundheitstipps');

-- --------------------------------------------------------
-- Tabelle: team_members (Team-Mitglieder)
-- --------------------------------------------------------
CREATE TABLE `team_members` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `position` varchar(255) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `description` text,
  `image` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `specializations` text,
  `qualifications` text,
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `social_linkedin` varchar(255) DEFAULT NULL,
  `social_xing` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Beispiel-Team
INSERT INTO `team_members` (`name`, `position`, `title`, `description`, `sort_order`, `is_active`) VALUES
('Dr. med. Maria Kleiber', 'Fachärztin für Allgemeinmedizin', 'Dr. med.', 'Langjährige Erfahrung in der hausärztlichen Versorgung mit Schwerpunkt Präventivmedizin.', 1, 1),
('Anna Schmidt', 'Medizinische Fachangestellte', '', 'Ansprechpartnerin für Terminvereinbarungen und Verwaltung.', 2, 1);

-- --------------------------------------------------------
-- Tabelle: testimonials (Patientenbewertungen)
-- --------------------------------------------------------
CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `patient_name` varchar(255) NOT NULL,
  `patient_initials` varchar(10) DEFAULT NULL,
  `rating` tinyint(1) DEFAULT 5,
  `comment` text NOT NULL,
  `is_active` tinyint(1) DEFAULT 0,
  `is_featured` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Tabelle: faqs (Häufig gestellte Fragen)
-- --------------------------------------------------------
CREATE TABLE `faqs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `question` varchar(255) NOT NULL,
  `answer` text NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `views` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Beispiel-FAQs
INSERT INTO `faqs` (`question`, `answer`, `category`, `sort_order`, `is_active`) VALUES
('Wie vereinbare ich einen Termin?', 'Sie können telefonisch unter +49 123 456789 oder per E-Mail einen Termin vereinbaren. Notfalltermine vergeben wir nach Verfügbarkeit.', 'Termine', 1, 1),
('Welche Versicherungen werden akzeptiert?', 'Wir sind Vertragsarzt aller gesetzlichen Krankenkassen und behandeln auch Privatpatienten und Selbstzahler.', 'Allgemein', 2, 1),
('Was muss ich zum ersten Termin mitbringen?', 'Bitte bringen Sie Ihre Versichertenkarte, einen Lichtbildausweis und falls vorhanden Vorbefunde oder Medikamentenlisten mit.', 'Termine', 3, 1);

-- --------------------------------------------------------
-- Tabelle: gallery (Bildergalerie)
-- --------------------------------------------------------
CREATE TABLE `gallery` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text,
  `image` varchar(255) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Tabelle: appointments (Terminanfragen)
-- --------------------------------------------------------
CREATE TABLE `appointments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `patient_name` varchar(255) NOT NULL,
  `patient_email` varchar(255) NOT NULL,
  `patient_phone` varchar(50) NOT NULL,
  `preferred_date` date NOT NULL,
  `preferred_time` time DEFAULT NULL,
  `reason` text,
  `status` enum('pending','confirmed','cancelled','completed') DEFAULT 'pending',
  `notes` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Tabelle: contact_messages (Kontaktformular-Nachrichten)
-- --------------------------------------------------------
CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `status` enum('new','read','replied','archived') DEFAULT 'new',
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Tabelle: newsletter_subscribers (Newsletter-Abonnenten)
-- --------------------------------------------------------
CREATE TABLE `newsletter_subscribers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `verification_token` varchar(100) DEFAULT NULL,
  `verified_at` datetime DEFAULT NULL,
  `subscribed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Tabelle: page_sections (Dynamische Seitensektionen)
-- --------------------------------------------------------
CREATE TABLE `page_sections` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `section_key` varchar(100) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `content` text,
  `background_color` varchar(7) DEFAULT NULL,
  `text_color` varchar(7) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `section_key` (`section_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Tabelle: activity_log (Aktivitätsprotokoll)
-- --------------------------------------------------------
CREATE TABLE `activity_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `description` text,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

COMMIT;
