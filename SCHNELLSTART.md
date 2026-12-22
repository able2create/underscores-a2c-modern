# Schnellstart

Auf dem Server per SSH, im WordPress-Verzeichnis. Voraussetzungen: PHP 8.4+, WordPress 6.7+, `git`, `perl`.

## Schritte

```bash
cd wp-content/themes/
git clone https://github.com/able2create/underscores-a2c-modern.git _s
cd _s
./setup.sh your-theme-slug "Your Theme Name" "Your Name" "https://example.com"
cd .. && mv _s your-theme-slug
wp theme activate your-theme-slug
```

`setup.sh` fragt zweimal nach (weiterfahren, Entwicklungsdateien löschen). Mit `-y` als fünftem Argument werden beide Fragen mit Ja beantwortet. Das Aufräumen entfernt `.git`, `.github`, die Dokumentation, `composer.json`, `phpcs.xml.dist` und die Install-Skripte.

Alles in einem Befehl:

```bash
cd wp-content/themes/ && \
git clone https://github.com/able2create/underscores-a2c-modern.git _s && \
cd _s && \
./setup.sh your-theme-slug "Your Theme Name" "Your Name" "https://example.com" -y && \
cd .. && mv _s your-theme-slug && \
wp theme activate your-theme-slug
```

## Was das Skript ersetzt

- `'_s'` wird zur Text Domain `your-theme-slug`
- `_s_` wird zum Funktionspräfix `your_theme_slug_` (auch bei den Filtern, z. B. `your_theme_slug_features`)
- `_s-` wird zu `your-theme-slug-` (Handles), `_S_` zu `YOUR_THEME_SLUG_` (Konstanten)
- der `style.css`-Header (Theme Name, Author, Author URI, Text Domain)
- `languages/_s.pot` wird zu `languages/your-theme-slug.pot`

Ausführliche Anleitung, auch für die manuelle Installation: [INSTALL.md](INSTALL.md) (nur ohne Aufräumen vorhanden).
