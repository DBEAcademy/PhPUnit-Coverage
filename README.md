# PHPUnit mit Code-Coverage in Docker

Ein komplett lauffähiges Beispiel, um PHPUnit-Tests inklusive Code-Coverage in
einem Docker-Container auszuführen — ohne PHP/Composer lokal installieren zu
müssen.

## Inhalt

```
dock_php_unit/
├── Dockerfile             # php:8.3-cli + Xdebug (coverage) + Composer
├── run.sh                 # Build + composer install + PHPUnit + Coverage
├── composer.json          # PHPUnit 11, PSR-4 Autoloading
├── phpunit.xml            # Testsuite-Konfiguration + Coverage-Source
├── .gitignore
├── src/
│   └── Calculator.php     # Beispielklasse (add/subtract/multiply/divide)
└── tests/
    └── CalculatorTest.php # Tests inkl. DataProvider + Exception-Test
```

## Voraussetzungen

- [Docker](https://www.docker.com/) ist installiert und läuft.

## Ausführen

Aus diesem Ordner heraus starten (wichtig, weil `run.sh` das aktuelle
Verzeichnis per `$(pwd)` in den Container mountet):

```bash
cd dock_php_unit
bash run.sh
```

Das Skript führt nacheinander aus:

1. `docker build` → erzeugt das Image `phpunit-coverage`.
2. `composer install` → installiert PHPUnit nach `vendor/`.
3. `phpunit` → führt die Tests aus, erzeugt einen HTML-Report unter
   `coverage/index.html` und gibt eine Coverage-Zusammenfassung im Terminal aus.

## Coverage-Report ansehen

Nach dem Lauf liegt der HTML-Report unter:

```
dock_php_unit/coverage/index.html
```

Einfach im Browser öffnen.

## Wie die Coverage funktioniert

- Das [Dockerfile](Dockerfile) installiert Xdebug und setzt
  `xdebug.mode=coverage`. Ohne diesen Modus kann PHPUnit keine Coverage messen.
- In [phpunit.xml](phpunit.xml) legt die `<source>`-Sektion fest, welche Dateien
  in die Coverage einbezogen werden (hier: alles unter `src/`). Das ist der
  PHPUnit-11-Weg; in älteren Versionen hieß das `<coverage><include>`.

## Eigenen Code testen

1. Eigene Klassen unter `src/` ablegen (Namespace `App\`, siehe
   [composer.json](composer.json) → `autoload.psr-4`).
2. Passende Tests unter `tests/` anlegen (Namespace `App\Tests\`).
3. `bash run.sh` erneut ausführen.

Sollen Klassen aus einem anderen Projektverzeichnis getestet werden, den
Autoload-Pfad in `composer.json` und ggf. den Mount-Pfad in `run.sh` anpassen.
