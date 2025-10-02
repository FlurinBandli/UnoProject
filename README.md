# Online Uno Spiel

Dieses Projekt zielt darauf ab, ein voll funktionsfähiges Online-Uno-Spiel zu entwickeln, das auf dem Laravel-Framework für das Backend und React für das Frontend basiert.

## Ziel

Das Ziel ist es, ein unterhaltsames und benutzerfreundliches Online-Uno-Erlebnis zu schaffen, das es Benutzern ermöglicht, sich zu registrieren, anzumelden, Lobbys zu erstellen und beizutreten sowie die Standardversion von Uno zu spielen.

## Funktionalitäten

- **Benutzerverwaltung:**
  - Benutzerregistrierung und -anmeldung
  - Sichere Authentifizierung
- **Lobby-System:**
  - Erstellung neuer Spiel-Lobbys
  - Beitritt zu bestehenden Lobbys
- **Uno-Spielmechanik:**
  - Implementierung der Standard-Uno-Regeln
  - Gültige Karten basierend auf Farben und Zahlen
  - Karten ziehen, wenn keine spielbare Karte vorhanden ist
  - Wunschkarten-Funktionalität
  - Start mit sieben Karten pro Spieler
  - Zufällige Bestimmung des Startspielers und Spielrichtung im Uhrzeigersinn
  - Automatische Strafkarten bei vergessenem "UNO"
- **Technologie:**
  - Laravel-Framework für das Backend
  - React für das Frontend
  - SQL für die Datenbankverwaltung
- **Zusätzliche Punkte:**
  - Schnelle Reaktionszeiten
  - Übersichtliches Design
  - Deployment-Strategie

## Technologie-Stack

- **Backend:**
  - Laravel
  - SQL
- **Frontend:**
  - React

### Development

#### Voraussetzungen

- **PHP**: ≥ 8.2
- **Node.js**: ≥ 18
- **XAMPP** (Apache & MySQL)

#### Setup

1. Projekt in den htdocs Ordner von XAMPP verschieben.
2. `.env.example` nach `.env` kopieren.
3. Abhängigkeiten installieren:

```bash
composer install
npm install
```

Datenbank vorbereiten:

```bash
php artisan migrate
php artisan db:seed
```

In XAMPP MySQL und Apache Server starten.
Im Projekt Root folgende Prozesse starten:

```bash
php artisan serve
npm run dev
php artisan reverb:start --host=127.0.0.1 --port=6001
```

Im Browser http://127.0.0.1:8000 eingeben, um auf den Startscreen zu gehen.

## Projektstruktur

Das Projekt ist in folgende Phasen unterteilt:

1.  **Brainstorming:**
    - Brainstorming-Meetings
    - ToDo-Board-Erstellung
2.  **Planung:**
    - Erstellung eines Datenbankdiagramms
    - Erstellung eines Klassendiagramms
3.  **Backend-Implementierung:**
    - Datenbankimplementierung (mit Migrationsdateien)
    - Modell- und Controller-Implementierung
    - Implementierung der Benutzerauthentifizierung (Laravel Breeze)
    - Implementierung der Uno-Regeln
    - Echtzeit-Spielzustandsupdates
4.  **Frontend-Implementierung:**
    - Login- und Registrierungsseiten
    - Lobby- und Spielbeitrittsseiten
    - Uno-Spielseite

## IMD-Anforderungen

- Kartendesign (Standard und farbenblind)
- Animierter Hintergrund
- Uno-Namensbanner
- Standard-Profilbilder
- Uno-Animation und -Button
- Kartenanzahlsymbol und Kartenstapeldesign
- Icons für Spielaktionen
- Farbauswahlkreis und Richtungsanzeigepfeile
- Mockups für Login-, Registrierungs-, Lobby- und Spielseiten

## Team

- **BerufsbildnerInnen:** Nataschja van Zanten, Artjan Illi, René Bach, Haris Bjelic
- **IT:** Jonathan Furrer, Flavio Yesildag, Flurin Bandli, Steven Schwarz, Andy Nguyen

## Deployment

- Deployment-Strategie wird noch geklärt.

## Websockets

Für die Websockets reverb installieren und folgende lines in .env einfügen.
Anschliessend php artisan php artisan reverb:start --host=127.0.0.1 --port=6001 in der console eingeben.

- BROADCAST_DRIVER=reverb
- BROADCAST_CONNECTION=reverb
- REVERB_APP_ID=568347
- REVERB_APP_KEY=q8majdjuc9iabypqn4y9
- REVERB_APP_SECRET=0tearbeeavukfik6e0oq
- REVERB_SERVER_HOST=127.0.0.1
- REVERB_SERVER_PORT=6001
- REVERB_HOST=127.0.0.1
- REVERB_PORT=6001
- REVERB_SCHEME=http

- VITE_REVERB_APP_KEY="${REVERB_APP_KEY}"
- VITE_REVERB_HOST="${REVERB_HOST}"
- VITE_REVERB_PORT="${REVERB_PORT}"
- VITE_REVERB_SCHEME="${REVERB_SCHEME}"

## Docker

Es besteht die Option, das Uno Project lokal auch in Docker-Containern laufen zu lassen
Der Vorteil ist, dass Du weder PHP, MySQL noch NodeJS lokal auf dem Rechner installieren musst. Auf eine laufende XAMPP Instanz kann verzichtet werden.

**Voraussetzung:**

Docker muss auf Deinem Rechner installiert sein. Wie das geht, erfährst du auf diesen Seiten: [https://docs.docker.com/desktop/setup/install/windows-install/](https://docs.docker.com/desktop/setup/install/windows-install/) [https://docs.docker.com/desktop/setup/install/mac-install/](https://docs.docker.com/desktop/setup/install/mac-install/)

**Ubuntu installieren und starten**

Mithilfe von Ubuntu wird Docker um ein Vielfaches schneller

Achtung: Wenn du Ubuntu wieder deinstallieren möchtest, vergewissere dich , dass dein Projekt in Docker Desktop nicht mehr läuft.

```powershell
wsl --install -d Ubuntu
```

Neuen Account mit Passwort erstellen

In Docker Desktop unter Settings -> Resources -> WSL integration -> Enable integration with additional distros: Ubuntu einschalten

Im File Explorer Uno Projekt kopieren und in Linux Ubuntu Home Account einfügen. Fehlermeldung von vite kann ignoriert werden,
solange Datei gleichen Inhalt wie im anderen Uno Projekt enthält.

Im VS Code den neuen unoproject Ordner öffnen.

Im Startmenü Ubuntu starten um dir Berechtigungen für das Ändern von Dateien zu geben (Benötigt das Ubuntu Passwort)

```bash
sudo chown -R $(whoami):$(whoami) ~/unoproject
```

Wenn Änderungen am Code nicht im Source Control Panel angezeigt werden:
CTRL+SHIFT+P Developer: Reload Window

**Container bauen und starten**

1. Environment Variablen (nur initial notwendig!)

Kopiere die Datei `.env.testing` nach `.env` und setzen folgende Werte:

```bash
# .env
DB_CONNECTION=mysql
DB_HOST=mysql     # muss angepasst werden
...
UID={DEINE_UID}  # tippe `id -u` in deinem Ubuntu Terminal um die UID zu erfahren
GID={DEINE_GID}  # tippe `id -g` in deinem Ubuntu Terminal um die GID zu erfahren
```

2. Öffne ein Terminal und wechsle in das Rootverzeichnis des Uno Projekts (da, wo die Datei `compose.dev.yaml` liegt)

3. Baue und starte die Docker Container mit diesem Befehl:

```bash
docker compose -f compose.dev.yaml up -d
```

# Nur nötig, wenn du UID/GID falsch gesetzt hattest oder Permission-Fehler bekommst:

4. Erteile Berechtigungen für Laravel Dependencies

```bash
docker compose -f compose.dev.yaml exec --user root workspace bash
chown -R www-data:www-data /var/www
exit
```

5. Installiere die Laravel Dependencies

```bash
docker compose -f compose.dev.yaml exec workspace bash
composer install    # muss nur beim ersten Mal gemacht werden
npm install         # muss nur beim ersten Mal gemacht werden
npm run dev
# Achtung: Du befindest dich gerade per bash auf dem Container. Wenn du zurück willst, beende das npm script (strg + c) und danach das container terminal (exit)
```

6. Führe die Migrationsscripte aus

```bash
# muss nur beim ersten Mal gemacht werden
docker compose -f compose.dev.yaml exec workspace php artisan migrate
```

7. Projekt und phpMyAdmin sind im Browser aufrufbar

- Uno Projekt: http://localhost
- phpMyAdmin: http://localhost:8080

8. Container stoppen

```bash
docker compose -f compose.dev.yaml down
```

## Troubleshooting
