# 🚀 Schnellstart-Anleitung

## Lokale Installation (XAMPP)

### 1. XAMPP starten
- Starten Sie Apache und MySQL

### 2. Datenbank erstellen
1. Öffnen Sie: http://localhost/phpmyadmin
2. Klicken Sie auf "Neu"
3. Datenbankname: `praxis_kleiber`
4. Zeichensatz: `utf8mb4_unicode_ci`
5. Klicken Sie auf "Anlegen"

### 3. Datenbank importieren
1. Wählen Sie die Datenbank `praxis_kleiber`
2. Klicken Sie auf "Importieren"
3. Wählen Sie die Datei `database.sql`
4. Klicken Sie auf "OK"

### 4. Dateien kopieren
Kopieren Sie alle Projektdateien nach:
```
C:\xampp\htdocs\praxis-kleiber\
```

### 5. Konfiguration prüfen
Die Datei `config/config.php` sollte bereits korrekt konfiguriert sein:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'praxis_kleiber');
define('DB_USER', 'root');
define('DB_PASS', '');
```

### 6. Website aufrufen
- **Frontend**: http://localhost/praxis-kleiber/
- **Admin-Login**: http://localhost/praxis-kleiber/admin/login.php

### 7. Erster Login
```
Benutzername: admin
Passwort: admin123
```

⚠️ **WICHTIG**: Ändern Sie das Passwort sofort nach dem ersten Login!

---

## Erste Schritte nach Installation

### 1. Passwort ändern
- Gehen Sie zu: Admin → Benutzer
- Bearbeiten Sie den Admin-Benutzer
- Setzen Sie ein neues, sicheres Passwort

### 2. Grundeinstellungen
- **Admin → Einstellungen**
  - Tragen Sie Ihre Kontaktdaten ein (Telefon, E-Mail, Adresse)
  - Fügen Sie Social Media Links hinzu (optional)

### 3. Design anpassen
- **Admin → Design**
  - Wählen Sie Ihre Farben (Primär, Sekundär, Akzent)
  - Passen Sie Schriftgrößen an
  - Konfigurieren Sie Header und Footer

### 4. Hero-Bereich bearbeiten
- **Admin → Hero-Bereich** (oder direkt in Einstellungen)
  - Ändern Sie den Praxisnamen
  - Passen Sie den Untertitel an
  - Wählen Sie Hintergrundfarbe

### 5. Öffnungszeiten eintragen
- **Admin → Öffnungszeiten**
  - Tragen Sie für jeden Wochentag die Zeiten ein
  - Markieren Sie geschlossene Tage
  - Fügen Sie besondere Hinweise hinzu (z.B. Urlaub)

### 6. Leistungen hinzufügen
- **Admin → Leistungen**
  - Fügen Sie Ihre medizinischen Leistungen hinzu
  - Wählen Sie passende Icons/Emojis
  - Ordnen Sie nach Kategorien

### 7. Team-Mitglieder anlegen
- **Admin → Team**
  - Fügen Sie Ärzte und Mitarbeiter hinzu
  - Tragen Sie Positionen und Qualifikationen ein

### 8. Impressum & Datenschutz
- **Admin → Impressum & Datenschutz**
  - Fügen Sie Ihr Impressum ein
  - Fügen Sie Ihre Datenschutzerklärung ein
  - Nutzen Sie Generatoren wie eRecht24

### 9. Erste News-Beiträge
- **Admin → Aktuelles**
  - Erstellen Sie einen Willkommens-Beitrag
  - Fügen Sie aktuelle Informationen hinzu

### 10. Website testen
- Öffnen Sie die Frontend-Seite
- Prüfen Sie alle Bereiche
- Testen Sie auf verschiedenen Geräten

---

## Deployment auf All-Inkl

### 1. Datenbank auf All-Inkl erstellen
1. Login: https://kas.all-inkl.com/
2. Datenbank → MySQL-Datenbank anlegen
3. Notieren Sie: Datenbankname, Benutzername, Passwort

### 2. Datenbank importieren
1. phpMyAdmin öffnen (über KAS)
2. Datenbank auswählen
3. Import → `database.sql` hochladen

### 3. Dateien hochladen
1. FTP-Verbindung herstellen (z.B. mit FileZilla)
   - Host: Ihre Domain oder FTP-Server von All-Inkl
   - Benutzername: Ihr FTP-User
   - Passwort: Ihr FTP-Passwort
2. Alle Dateien hochladen nach `/` oder `/praxis/`
3. **Wichtig**: `.htaccess` Datei muss mit hochgeladen werden

### 4. Konfiguration anpassen
Bearbeiten Sie `config/config.php` auf dem Server:
```php
define('DB_HOST', 'localhost'); // oder von All-Inkl bereitgestellt
define('DB_NAME', 'db123456_1'); // Ihre Datenbank
define('DB_USER', 'db123456_1'); // Ihr DB-User
define('DB_PASS', 'IhrPasswort'); // Ihr DB-Passwort
```

### 5. Berechtigungen setzen
Setzen Sie Berechtigungen für das Upload-Verzeichnis:
```
uploads/ → 755
```

### 6. PHP-Version einstellen
1. Im KAS unter "Software"
2. PHP-Version auf 8.0 oder höher setzen

### 7. HTTPS aktivieren
Bearbeiten Sie `.htaccess` und entfernen Sie die Kommentare:
```apache
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

### 8. Website testen
1. Rufen Sie Ihre Domain auf
2. Testen Sie den Admin-Login
3. Ändern Sie sofort das Passwort!

---

## Häufige Probleme

### Problem: Weiße Seite
**Lösung**: 
- PHP-Version auf 8.0+ setzen
- Fehlerlog prüfen
- `display_errors` in `config.php` aktivieren

### Problem: Datenbankverbindung fehlgeschlagen
**Lösung**:
- Zugangsdaten in `config/config.php` prüfen
- Datenbank existiert?
- Benutzer hat Rechte?

### Problem: Bilder können nicht hochgeladen werden
**Lösung**:
- Berechtigungen für `uploads/` Verzeichnis: 755
- PHP `upload_max_filesize` prüfen

### Problem: Admin-Login funktioniert nicht
**Lösung**:
- Cookies aktiviert?
- Browser-Cache leeren
- Session-Einstellungen in PHP prüfen

---

## Checkliste vor Live-Gang

- [ ] Admin-Passwort geändert
- [ ] Alle Kontaktdaten eingetragen
- [ ] Öffnungszeiten korrekt
- [ ] Leistungen hinzugefügt
- [ ] Team-Mitglieder angelegt
- [ ] Impressum vollständig
- [ ] Datenschutzerklärung vollständig
- [ ] Design angepasst
- [ ] Alle Seiten getestet
- [ ] HTTPS aktiviert
- [ ] Google Analytics eingerichtet (optional)
- [ ] Backup erstellt

---

## Support & Hilfe

Bei Fragen:
1. Lesen Sie die `README.md`
2. Prüfen Sie die Troubleshooting-Sektion
3. Schauen Sie ins Aktivitätslog (Admin → Aktivitätslog)

---

**Viel Erfolg mit Ihrer Praxis-Website! 🏥**
