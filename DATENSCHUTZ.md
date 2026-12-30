# Datenschutz: MGD EU-Garantiehinweise (JTL-Shop 5)

**Entwurf, bitte anwaltlich prüfen lassen.** Grundlage ist nur der Programmcode. Was auf den Gegenstellen (Servern) passiert, wurde nicht geprüft.

## Kurz gesagt

- Das Plugin zeigt Hinweise zur Garantie an. Besucher- und Kundendaten werden laut Code nicht an andere Stellen gesendet.
- Links zu Seiten der EU öffnet der Besucher nur, wenn er sie selbst anklickt.
- Automatische Updates sind **ab Werk aus**. Erst wenn du sie einschaltest, meldet sich das Plugin bei theme.michael-gahn.de.

## Welche Daten werden gespeichert?

| Daten | Wo |
|---|---|
| Deine Einstellungen für die Hinweise | Plugin-Einstellungen in der Shop-Datenbank |
| Zufällige Installations-ID, Schlüssel, Zeitpunkt der letzten Meldung, Zwischenspeicher | Dateien im Ordner `templates_c` |
| Bilder für die Liste „Weitere Plugins“ | Ordner `mediafiles/mgd-kit-catalog` |

## Was passiert beim Deinstallieren?

- Der Eintrag auf der Plattform wird gelöscht (wenn sie erreichbar ist).
- Wählst du „Daten löschen“: Datenordner und Katalogbilder werden entfernt. Die Einstellungen entfernt JTL-Shop (nicht in einem Shop geprüft).
- Wählst du „Daten behalten“: die Daten bleiben im Shop.

## Was geht wohin?

Alle Verbindungen in dieser Tabelle startet der Server deines Shops. Die Gegenstelle sieht dabei technisch bedingt die IP-Adresse des Servers und eine Programmkennung.

| Zweck und Zeitpunkt | Ziel-Adresse | Gesendete Angaben |
|---|---|---|
| Automatische Updates, nur wenn du sie einschaltest: beim Einschalten, Installieren, Aktivieren, Aktualisieren, dann höchstens 1x am Tag in der Verwaltung | `https://theme.michael-gahn.de/api/v1/updates/mgd-eu-garantiehinweise.json` | Installations-ID, Shopsystem, Shop-Domain, Plugin-Version, später zusätzlich der vergebene Schlüssel |
| Abmelden: Schalter aus oder Deinstallation | `https://theme.michael-gahn.de/api/v1/installs` | Produktname, Installations-ID, Schlüssel |
| Klick auf „Jetzt prüfen“ (geht auch mit ausgeschaltetem Schalter) | `https://theme.michael-gahn.de/plugin-updates/mgd-eu-garantiehinweise.json` | keine Shopdaten |
| Update herunterladen, nur auf Klick | `https://theme.michael-gahn.de/download/paket/…`, ersatzweise `github.com` | keine Shopdaten |
| Liste „Weitere Plugins“ samt Bildern | `https://theme.michael-gahn.de/api/v1/recommendations/jtl5.json` | keine Shopdaten |
| Konto verbinden: Statusabfrage in der Übersicht, Verbinden und Trennen | `https://theme.michael-gahn.de/api/connect/…` | Produktname, Installations-ID, Schlüssel. Beim Verbinden ruft die Plattform zur Bestätigung deinen Shop auf. |

- Links zu `europa.eu` und `commission.europa.eu`: Erst beim Anklicken sieht die EU-Seite die IP-Adresse des Besuchers.
- Lizenzprüfung: in diesem Plugin laut Code ausgeschaltet.
- Eine Feedback-Funktion wurde im Code nicht gefunden.
- Schriften oder Skripte von fremden Netzwerken (CDN) wurden im Code nicht gefunden.

**Abschalten:** In der Verwaltung des Plugins den Schalter „Automatische Updates“ ausschalten.

## Cookies und Browser-Speicher

- Shop-Besucher: Im Plugin-Code wurden keine Cookies und kein Browser-Speicher gefunden.
- Verwaltung: Im Browser merken sich die Plugin-Seiten die Hell/Dunkel-Wahl und zuletzt benutzte Farben.

## Textbaustein für die Datenschutzerklärung

> **Garantiehinweise**
> Verantwortlich ist [Name und Anschrift]. Wir zeigen in unserem Shop Hinweise zur gesetzlichen und gewerblichen Garantie an. Diese Anzeige verarbeitet keine zusätzlichen Daten von Ihnen. Einige Hinweise enthalten Links zu Seiten der Europäischen Union. Erst wenn Sie einen solchen Link anklicken, verarbeitet der Betreiber der Zielseite Ihre Daten nach seinen eigenen Regeln.

Für dein Verzeichnis der Verarbeitungen: die Verbindungen zu theme.michael-gahn.de eintragen. Rechtsgrundlage anwaltlich prüfen lassen.

## Nicht geprüft

- Speicherdauer, Protokolle und Empfänger auf theme.michael-gahn.de, github.com und den EU-Seiten.
- Verhalten von JTL-Shop selbst und von anderen Erweiterungen.
