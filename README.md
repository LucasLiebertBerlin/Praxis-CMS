# 🏥 Praxis Dr. Kleiber - Umfassendes CMS

Ein vollständiges Content-Management-System für Arztpraxen mit erweiterten Anpassungsmöglichkeiten.

## 📋 Inhaltsverzeichnis

- [Features](#features)
- [Technische Anforderungen](#technische-anforderungen)
- [Installation](#installation)
- [Konfiguration](#konfiguration)
- [Admin-Bereich](#admin-bereich)
- [Sicherheit](#sicherheit)
- [Deployment auf All-Inkl](#deployment-auf-all-inkl)

## ✨ Features

### Frontend (Öffentliche Website)
- **Hero-Bereich**: Vollständig anpassbar (Titel, Untertitel, Hintergrund, Farben, Höhe)
- **Info-Box**: Wichtige Hinweise mit 6 Farbvarianten und Icons
- **Öffnungszeiten**: Tag-für-Tag Verwaltung mit Vormittag/Nachmittag-Zeiten
- **Leistungen**: Unbegrenzte Dienstleistungen mit Icons, Kategorien, Preisen
- **Aktuelles**: Blog-System mit Bildern, Kategorien, Tags
- **Team**: Mitarbeiter-Verwaltung mit Positionen und Beschreibungen
- **Kontakt**: Telefon, E-Mail, Adresse mit Icons
- **Impressum & Datenschutz**: Vollständig editierbar
- **Responsive Design**: Optimiert für alle Geräte

### Admin-Backend
- **Dashboard**: Übersicht mit Statistiken und letzten Aktivitäten
- **Hero-Verwaltung**: Titel, Untertitel, Hintergrund, Farben, Höhe, Ausrichtung
- **Info-Box**: Text, Farbe, Icon, Position, Animation
- **Öffnungszeiten**: Wochenplan mit Vormittag/Nachmittag, Icons, Farben
- **Leistungen**: CRUD mit Sortierung, Kategorien, Preisen, Links
- **Aktuelles**: Blog-Verwaltung mit Bildupload, Kategorien, Tags
- **Team**: Mitarbeiter mit Qualifikationen, Spezialisierungen
- **Bewertungen**: Patientenbewertungen verwalten
- **FAQs**: Häufig gestellte Fragen mit Kategorien
- **Galerie**: Bildergalerie für Praxisräume
- **Design-Einstellungen**: 
  - Farben (Primär, Sekundär, Akzent, Text, Hintergrund, Links)
  - Typografie (Schriftart, Größen, Zeilenhöhe, Buchstabenabstand)
  - Layout (Container-Breite, Abstände, Border-Radius, Schatten)
  - Header (Stil, Sticky, Hintergrund, Höhe, Logo)
  - Navigation (Stil, Position, Farben)
  - Footer (Hintergrund, Farben, Spalten, Copyright)
- **Einstellungen**:
  - Kontaktinformationen (Telefon, E-Mail, Adresse, Fax, Notfall)
  - Social Media (Facebook, Instagram, Twitter, LinkedIn, YouTube, Xing)
  - Google Maps (API-Key, Koordinaten, Zoom, Stil)
  - SEO (Meta-Description, Keywords, Favicon, OG-Image)
  - Funktionen (Terminbuchung, Newsletter, Kontaktformular, Cookie-Hinweis, Wartungsmodus, Analytics)
  - Sprache & Format (Sprache, Datumsformat, Zeitformat, Zeitzone)
- **Nachrichten**: Kontaktformular-Anfragen verwalten
- **Termine**: Terminanfragen verwalten
- **Newsletter**: Abonnenten-Verwaltung
- **Benutzer**: Multi-User-System mit Rollen (Admin, Editor, Viewer)
- **Aktivitätslog**: Alle Änderungen werden protokolliert

### Sicherheitsfeatures
- ✅ CSRF-Schutz bei allen Formularen
- ✅ Prepared Statements (SQL-Injection-Schutz)
- ✅ Password-Hashing (BCRYPT)
- ✅ XSS-Schutz (HTML-Escaping)
- ✅ Dateiupload-Filter (Typ und Größe)
- ✅ Session-Sicherheit (HttpOnly, SameSite)
- ✅ Aktivitätsprotokollierung
- ✅ .htaccess-Sicherheitsheader

## 🔧 Technische Anforderungen

- **PHP**: 8.0 oder höher
- **MySQL/MariaDB**: 5.7 oder höher
- **Apache**: mit mod_rewrite
- **Speicherplatz**: Mindestens 50 MB
- **PHP-Extensions**: PDO, PDO_MySQL, GD (für Bildverarbeitung)

## 📦 Installation

### Lokale Installation (XAMPP)

1. **XAMPP installieren** (falls noch nicht vorhanden)
   - Download: https://www.apachefriends.org/

2. **Dateien kopieren**
   ```
   Kopieren Sie alle Dateien nach:
   C:\xampp\htdocs\praxis-kleiber\
   ```

3. **Datenbank erstellen**
   - Öffnen Sie phpMyAdmin: http://localhost/phpmyadmin
   - Erstellen Sie eine neue Datenbank: `praxis_kleiber`
   - Importieren Sie die Datei `database.sql`

4. **Konfiguration anpassen**
   - Öffnen Sie `config/config.php`
   - Passen Sie die Datenbankzugangsdaten an:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'praxis_kleiber');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```

5. **Website aufrufen**
   - Frontend: http://localhost/praxis-kleiber/
   - Admin: http://localhost/praxis-kleiber/admin/login.php
   - **Standard-Login**:
     - Benutzername: `admin`
     - Passwort: `admin123`
     - ⚠️ **WICHTIG**: Ändern Sie das Passwort sofort nach dem ersten Login!

### Upload-Verzeichnis erstellen

Das System erstellt automatisch das Upload-Verzeichnis. Falls manuell benötigt:
```
mkdir uploads
chmod 755 uploads
```

## ⚙️ Konfiguration

### Erste Schritte nach Installation

1. **Login ändern**
   - Gehen Sie zu Admin → Benutzer
   - Ändern Sie das Admin-Passwort
   - Optional: Erstellen Sie weitere Benutzer

2. **Grundeinstellungen**
   - Admin → Einstellungen
   - Tragen Sie Ihre Kontaktdaten ein
   - Konfigurieren Sie Social Media Links

3. **Design anpassen**
   - Admin → Design
   - Passen Sie Farben, Schriften und Layout an

4. **Inhalte erstellen**
   - Hero-Bereich bearbeiten
   - Öffnungszeiten eintragen
   - Leistungen hinzufügen
   - Team-Mitglieder anlegen

5. **Rechtliches**
   - Admin → Impressum & Datenschutz
   - Fügen Sie Ihr Impressum ein
   - Fügen Sie Ihre Datenschutzerklärung ein
   - Empfohlen: Nutzen Sie Generatoren wie eRecht24

## 🎨 Admin-Bereich

### Zugriff
- URL: `https://ihre-domain.de/admin/login.php`
- Nach Login: Vollzugriff auf alle Module

### Module-Übersicht

| Modul | Beschreibung | Funktionen |
|-------|-------------|-----------|
| Dashboard | Übersicht | Statistiken, letzte Aktivitäten, Schnellzugriff |
| Hero-Bereich | Startseiten-Header | Titel, Untertitel, Hintergrund, Farben |
| Info-Box | Wichtige Hinweise | Text, Farbe, Icon, Ein/Aus |
| Öffnungszeiten | Wochenplan | Tag-für-Tag, Vormittag/Nachmittag, Icons |
| Leistungen | Dienstleistungen | CRUD, Sortierung, Kategorien, Icons |
| Aktuelles | News/Blog | Beiträge mit Bildern, Kategorien, Tags |
| Team | Mitarbeiter | Profile mit Positionen, Qualifikationen |
| Bewertungen | Testimonials | Patientenbewertungen verwalten |
| FAQs | Fragen & Antworten | Kategorisierte FAQs |
| Galerie | Bilder | Praxisbilder mit Kategorien |
| Impressum & Datenschutz | Rechtliches | HTML-Editor für Impressum/Datenschutz |
| Kontakt | Kontaktdaten | Telefon, E-Mail, Adresse, Maps |
| Design | Aussehen | Farben, Typografie, Layout |
| Einstellungen | Konfiguration | Alle Website-Einstellungen |
| SEO | Suchmaschinen | Meta-Tags, Favicon, OG-Image |
| Nachrichten | Kontaktformular | Eingegangene Nachrichten |
| Termine | Terminanfragen | Terminverwaltung |
| Newsletter | Abonnenten | Newsletter-Verwaltung |
| Benutzer | User-Management | Benutzer und Rollen |
| Aktivitätslog | Protokoll | Alle Systemänderungen |

## 🔒 Sicherheit

### Implementierte Sicherheitsmaßnahmen

1. **Authentifizierung**
   - Sichere Passwort-Hashes (BCRYPT)
   - Session-basierte Authentifizierung
   - Session-Timeout nach 1 Stunde

2. **Eingabevalidierung**
   - CSRF-Token bei allen Formularen
   - SQL-Injection-Schutz (Prepared Statements)
   - XSS-Schutz (HTML-Escaping)

3. **Dateiuploads**
   - Dateityp-Validierung
   - Größenbeschränkung (5 MB)
   - MIME-Type-Prüfung

4. **HTTP-Sicherheitsheader**
   - X-XSS-Protection
   - X-Frame-Options
   - X-Content-Type-Options
   - Referrer-Policy

5. **Zugriffskontrolle**
   - Verzeichnis-Listing deaktiviert
   - Config-Verzeichnis geschützt
   - Sensible Dateien blockiert

### Empfohlene Sicherheitsmaßnahmen

1. **HTTPS aktivieren**
   - SSL-Zertifikat installieren (Let's Encrypt kostenlos)
   - In `.htaccess` HTTPS-Weiterleitung aktivieren

2. **Regelmäßige Updates**
   - PHP aktuell halten
   - MySQL/MariaDB aktuell halten

3. **Backups**
   - Regelmäßige Datenbank-Backups
   - Datei-Backups erstellen

4. **Starke Passwörter**
   - Mindestens 12 Zeichen
   - Kombination aus Buchstaben, Zahlen, Sonderzeichen

## 🚀 Deployment auf All-Inkl

### Voraussetzungen
- All-Inkl Hosting-Paket (PrivatPlus oder höher empfohlen)
- FTP-Zugang
- MySQL-Datenbank

### Schritt-für-Schritt Anleitung

1. **Datenbank erstellen**
   - Login: https://kas.all-inkl.com/
   - Datenbank → MySQL-Datenbank anlegen
   - Notieren Sie: Datenbankname, Benutzername, Passwort

2. **Datenbank importieren**
   - phpMyAdmin öffnen (über KAS)
   - Datenbank auswählen
   - Import → `database.sql` hochladen

3. **Dateien hochladen**
   - FTP-Client (z.B. FileZilla) verwenden
   - Alle Dateien nach `/` oder `/praxis/` hochladen
   - Wichtig: `.htaccess` muss mit hochgeladen werden

4. **Konfiguration anpassen**
   - `config/config.php` bearbeiten:
   ```php
   define('DB_HOST', 'localhost'); // oder von All-Inkl bereitgestellt
   define('DB_NAME', 'db123456_1'); // Ihre Datenbank
   define('DB_USER', 'db123456_1'); // Ihr DB-User
   define('DB_PASS', 'IhrPasswort'); // Ihr DB-Passwort
   ```

5. **Berechtigungen setzen**
   - Upload-Verzeichnis: 755
   ```
   chmod 755 uploads
   ```

6. **HTTPS aktivieren**
   - In `.htaccess` auskommentieren:
   ```apache
   RewriteEngine On
   RewriteCond %{HTTPS} off
   RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
   ```

7. **Testen**
   - Website aufrufen: https://ihre-domain.de
   - Admin-Login: https://ihre-domain.de/admin/login.php
   - Passwort ändern!

### All-Inkl Spezifische Einstellungen

**PHP-Version**
- Im KAS unter "Software" → PHP-Version auf 8.0 oder höher setzen

**E-Mail-Versand**
- All-Inkl erlaubt mail() Funktion
- Konfiguration in `config/config.php` anpassen

**Cronjobs** (optional)
- Für automatische Aufgaben im KAS einrichten

## 📊 Datenbank-Struktur

### Haupttabellen

- `users` - Benutzer und Rollen
- `settings` - Alle Einstellungen (100+ Optionen)
- `opening_hours` - Öffnungszeiten
- `services` - Leistungen/Dienstleistungen
- `news` - Blog-Beiträge
- `team_members` - Team-Mitglieder
- `testimonials` - Patientenbewertungen
- `faqs` - Häufig gestellte Fragen
- `gallery` - Bildergalerie
- `appointments` - Terminanfragen
- `contact_messages` - Kontaktformular-Nachrichten
- `newsletter_subscribers` - Newsletter-Abonnenten
- `page_sections` - Dynamische Seitensektionen
- `activity_log` - Aktivitätsprotokoll

## 🎨 Anpassungsmöglichkeiten

### Design-Optionen (über Admin-Panel)

**Farben** (7 Optionen)
- Primärfarbe, Sekundärfarbe, Akzentfarbe
- Textfarbe, Hintergrundfarbe
- Link-Farbe, Link-Hover-Farbe

**Typografie** (7 Optionen)
- Schriftart, Basis-Schriftgröße
- H1/H2/H3-Größen
- Zeilenhöhe, Buchstabenabstand

**Layout** (4 Optionen)
- Container-Breite, Sektions-Abstände
- Border-Radius, Box-Shadow

**Hero-Bereich** (10 Optionen)
- Hintergrund-Typ (Farbe/Bild/Gradient)
- Hintergrundfarbe, Hintergrundbild
- Textfarbe, Höhe, Ausrichtung
- Overlay-Transparenz, Animation

**Header** (7 Optionen)
- Stil, Sticky, Hintergrund, Höhe
- Logo (Bild, Breite, Position)

**Navigation** (5 Optionen)
- Stil, Position
- Textfarbe, Hover-Farbe, Aktiv-Farbe

**Footer** (5 Optionen)
- Hintergrund, Textfarbe, Spalten
- Copyright-Text, Social Media Icons

### Funktionale Optionen

**Kontakt** (6 Felder)
- Telefon, E-Mail, Adresse, Stadt, Fax, Notfall

**Social Media** (6 Plattformen)
- Facebook, Instagram, Twitter, LinkedIn, YouTube, Xing

**Google Maps** (5 Optionen)
- Aktivierung, API-Key, Koordinaten, Zoom, Stil

**SEO** (5 Optionen)
- Meta-Description, Keywords, Author, Favicon, OG-Image

**Features** (7 Funktionen)
- Online-Terminbuchung, Newsletter
- Kontaktformular, Cookie-Hinweis
- Wartungsmodus, Analytics-Code

**Sprache** (4 Optionen)
- Sprache, Datumsformat, Zeitformat, Zeitzone

## 🆘 Troubleshooting

### Häufige Probleme

**Problem**: Weiße Seite / Fehler 500
- **Lösung**: PHP-Fehlerlog prüfen, PHP-Version auf 8.0+ setzen

**Problem**: Datenbankverbindung fehlgeschlagen
- **Lösung**: Zugangsdaten in `config/config.php` prüfen

**Problem**: Bilder können nicht hochgeladen werden
- **Lösung**: Berechtigungen für `uploads/` Verzeichnis prüfen (755)

**Problem**: Admin-Login funktioniert nicht
- **Lösung**: Cookies/Session-Einstellungen prüfen, Browser-Cache leeren

**Problem**: .htaccess funktioniert nicht
- **Lösung**: mod_rewrite aktivieren, AllowOverride prüfen

## 📝 Changelog

### Version 1.0.0 (2024)
- ✅ Vollständiges CMS-System
- ✅ 100+ Anpassungsoptionen
- ✅ Responsive Design
- ✅ Umfassende Sicherheitsfeatures
- ✅ Multi-User-System
- ✅ Aktivitätsprotokollierung
- ✅ All-Inkl kompatibel

## 📄 Lizenz

Dieses Projekt wurde speziell für Praxis Dr. Kleiber entwickelt.

## 🤝 Support

Bei Fragen oder Problemen:
1. README.md durchlesen
2. Troubleshooting-Sektion prüfen
3. Aktivitätslog im Admin-Bereich prüfen

## 🎯 Nächste Schritte

Nach der Installation:
1. ✅ Admin-Passwort ändern
2. ✅ Kontaktdaten eintragen
3. ✅ Design anpassen
4. ✅ Öffnungszeiten eintragen
5. ✅ Leistungen hinzufügen
6. ✅ Team-Mitglieder anlegen
7. ✅ Impressum & Datenschutz erstellen
8. ✅ Erste News-Beiträge veröffentlichen
9. ✅ Website testen
10. ✅ Live schalten!

---

**Viel Erfolg mit Ihrer neuen Praxis-Website! 🏥**
