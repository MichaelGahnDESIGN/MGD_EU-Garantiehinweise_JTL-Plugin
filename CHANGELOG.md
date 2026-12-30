# Changelog

## [2.8.3] - 2026-12-30

- Baukasten 1.37.0: Updates kommen jetzt direkt von theme.michael-gahn.de. Automatische Updates sind aus, bis du sie mit deinem Konto einschaltest. Von Hand aktualisieren geht immer ohne Konto.

## [2.8.2] - 2026-12-25

- Baukasten 1.34.0: Updates tragen jetzt ein digitales Wasserzeichen, damit Originaldateien erkennbar bleiben. Dein Plugin läuft wie bisher ohne Konto weiter.

## [2.8.1] - 2026-12-24

- Baukasten 1.33.0: Die freiwillige Integritätsmeldung sendet nur noch einen Gesamt-Wert der Programmdateien (keine Dateinamen). Neu: Hinweise zu Lizenz und Diensten (siehe LICENSE und README). Dein Plugin läuft wie bisher ohne Konto weiter.

## [2.8.0] - 2026-12-18

- Die Bestellbestätigung kann den offiziellen farbigen EU-Gewährleistungshinweis als PDF in Deutsch oder Englisch enthalten. Der Hinweis erscheint im Mailtext. Die Option ist standardmäßig aus.

## [2.7.1] - 2026-12-16

- Neu: Einmal am Tag wird geprüft, ob die Dateien des Plugins noch dem Original entsprechen. Weicht etwas ab, bekommst du einen Hinweis im Admin und eine E-Mail. Es wird nichts abgeschaltet. Baukasten 1.32.0.

## [2.7.0] - 2026-12-13

- Neu im Tab „Einstellungen“: Position des GARAN-Labels wählen (unter dem Produktbild, über oder unter dem Warenkorb-Button, nur im Reiter).
- Neuer Reiter „Herstellergarantie“ nach der Beschreibung, abschaltbar. Vor dem Bestellbutton steht das Label weiterhin immer.

## [2.6.4] - 2026-12-13

- Neuer Baukasten 1.25.0: Wenn der Lizenzserver mal nicht erreichbar ist, bleibt Pro jetzt 7 Tage lang an (vorher 2 Tage). Danach läuft das Plugin mit den Free-Funktionen weiter.
- Klarere Hinweise im Lizenzmenü, zum Beispiel bei zu vielen Domains.

## [2.6.3] - 2026-12-13

- Neues Design für MGD Tools: übersichtlicher Lizenz-Bereich mit „Dein Stand“. Baukasten 1.24.0.

## [2.6.2] - 2026-12-13

- GARAN-Fenster neu gestaltet: Kopfzeile mit Schließen-Knopf, Label auf hellem Feld, Dauer, Marke und Modell als Karten, kurzer Hinweis zu den gesetzlichen Rechten.
- Schrift im Fenster ist in Hell und Dunkel gut lesbar (weißer Grund, dunkle Schrift).

## [2.6.1] - 2026-12-13

- Fehler behoben: Im Dark Mode war im GARAN-Fenster die Überschrift kaum lesbar und der Link rosa auf Weiß. Jetzt ist die Schrift in Hell und Dunkel gut lesbar.
- Der Gewährleistungshinweis hat ebenfalls feste, gut lesbare Farben für Text und Links.

## [2.6.0] - 2026-12-11

- GARAN-Label: Jahre, Marke und Modell stehen jetzt in der Grafik (vorher „XX“ und Platzhalter). Schrift in diesen Feldern: Arial.
- GARAN-Label erscheint auch in der Bestellübersicht direkt vor dem Bestellknopf, mit Produktname.
- Nur noch ganze oder halbe Jahre. „2,5“ aus der Wawi wird erkannt.
- Links zu „Your Europe“ beim Gewährleistungshinweis und im GARAN-Fenster.
- Der Schließen-Knopf im GARAN-Fenster kann kein Formular mehr abschicken.
- Baukasten 1.23.0, Aufräumarbeiten.

## [2.5.7] - 2026-12-03

- Fehler behoben: Das Portlet im OnPage Composer löste einen Serverfehler (500) aus.

## [2.5.6] - 2026-12-03

- Neuer Baukasten 1.22.1: einheitlicher Seitenrahmen, Farben in Schwarz, Weiß, Grau und Rot, neue Lizenzkarte.
- Farben: GARAN-Fenster in Schwarz, Weiß, Rot. Grün bleibt nur bei den Hinweistafeln.
- Das Portlet steht im OnPage Composer jetzt in der Gruppe „MGD Tools“.

## [2.5.5] - 2026-12-03

- Fehler behoben: Artikelseiten liefen mit dem Plugin auf einen Serverfehler (500). Dazu ein Sicherheitsnetz, damit ein Fehler im Hinweis nie mehr die Shopseite stoppt.

## [2.5.3] - 2026-12-03

- Dunkel-Modus: Fokusrahmen im Katalog gut sichtbar (Baukasten 1.21.6).

## [2.5.2] - 2026-12-03

- Dunkel-Modus: Knöpfe auch unter der Maus gut lesbar (Baukasten 1.21.4).

## [2.5.1] - 2026-12-03

- Dunkel-Modus: alle Knöpfe und Schilder gut lesbar, Umschalter größer (Baukasten 1.21.2).

## [2.5.0] - 2026-12-03

- Einheitliches MGD-Design mit Hell/Dunkel und Umschalter, Konto-Karte ganz oben (Baukasten 1.21.1).

## [2.4.0] - 2026-12-02

- Neue Karte Konto: Shop mit dem Kundenkonto auf theme.michael-gahn.de verbinden (Baukasten 1.20.0).

## [2.2.0] - 2026-11-28

- Baukasten 1.17.0: Farbwähler, Updater und Weitere Plugins verbessert.

## [2.1.1] - 2026-11-25

- Aktueller Baukasten, einheitliche Version.

## 1.6.0 – 2026-11-24

- Brückenversion: Das Plugin nutzt jetzt den gemeinsamen MGD-Baukasten (Update, Installation melden, Weitere Plugins).
- Zwei neue Reiter: **Übersicht** (Info, Updates, Weitere Plugins, Installation melden) und **Weitere Plugins** (Liste anderer MGD-Plugins für JTL-Shop, es wird nichts installiert).
- Der alte Reiter **Updates** ist nicht mehr angemeldet. Der alte Code bleibt bis zur Endversion liegen.
- Alte Daten aus 1.5.x (Schalter, Update-Zustand, Installations-ID) werden beim ersten Start automatisch in den neuen Datenordner `templates_c/mgd_eu_garantiehinweise_update` übernommen.
- Beim Deinstallieren meldet sich das Plugin auch bei theme.michael-gahn.de ab. Mit „Daten löschen“ verschwindet der Datenordner.
- README, Sicherheits-Doku und Systemstatus angepasst. Neuer Test `tests/test-kit-bridge.php`.
- Plugin-Funktion (EU-Hinweis, GARAN-Label, Portlet) unverändert.

## 1.5.0 – 2026-11-18

- Neu: Das Plugin meldet sich höchstens einmal am Tag bei theme.michael-gahn.de (Plugin, Version, Shopsystem, Domain, zufällige ID). Beim Installieren, Aktivieren und Updaten sofort, sonst nur im Backend, nie im Shop.
- Schalter **Installation bei Michael Gahn DESIGN melden** im Reiter **Updates**. Ab Werk an, jederzeit abschaltbar. Beim Abschalten wird der Eintrag auf der Plattform gelöscht.
- Das Plugin läuft immer voll weiter, auch ohne Plattform oder mit ausgeschalteter Meldung.
- Kurztext in der Plugin-Beschreibung, README und Sicherheits-Doku angepasst. Neuer Test `tests/test-install-client.php`.
- Install-Client und Update-Client aus dem gemeinsamen MGD-Baukasten neu erzeugt.

## 1.4.0 – 2026-11-14

- Gemeinsame Versionsnummer: Alle MGD-Themes und -Plugins tragen jetzt Version 1.4.0.
- Update-Bereich auf dem aktuellen Stand des gemeinsamen MGD Update Client (keine Änderung nötig).
- Plugin-Funktion unverändert. Es gibt nur die kostenlose Version, ohne Lizenz.

## 1.0.6 – 2026-11-12

- Reiter **Updates**: Die Meldung nach dem Download nennt jetzt nur, was wirklich geprüft wurde. Im einfachen Modus steht dort „SHA-256-Prüfsumme, Inhalt“ statt fälschlich „Signatur“.
- Update-Bereich neu aus dem gemeinsamen MGD Update Client erzeugt. Neuer Test für die Meldung.
- Plugin-Funktion unverändert. Plugin-Version ist jetzt 1.0.6.

## 1.0.5 – 2026-11-11

- Update-Bereich neu aus dem gemeinsamen MGD Update Client erzeugt: keine Warnung „veraltete Funktion“ (`curl_close`) mehr unter PHP 8.5.
- Plugin-Funktion unverändert. Plugin-Version ist jetzt 1.0.5.

## 1.0.4 – 2026-11-11

- README aufgeräumt: veraltete Beschreibung der alten GitHub-Abfrage im Reiter **Systemstatus** entfernt. Der Reiter **Updates** ist der einzige Update-Weg.
- README sagt jetzt richtig, dass im einfachen Modus eine Prüfsumme geprüft wird (keine Signatur).
- Plugin-Funktion unverändert. Plugin-Version ist jetzt 1.0.4.

## 1.0.3 – 2026-11-10

- Neuer Backend-Reiter **Updates** mit dem gemeinsamen MGD Update Client (signierte Update-Prüfung, Paket herunterladen und prüfen).
- Update-Prüfung nur auf Wunsch (Opt-in). Keine Ein-Klick-Installation, kein Datei-Austausch, keine automatische Aktivierung. Installiert wird nur in der JTL-Pluginverwaltung.
- Der Update-Kanal arbeitet im einfachen Modus: Eine kleine Textdatei auf theme.michael-gahn.de (`plugin-updates/mgd-eu-garantiehinweise.json`) nennt Version und SHA-256-Prüfsumme, das ZIP kommt von GitHub, die Prüfsumme wird beim Download nachgerechnet. Das ist eine Prüfsumme, keine Signatur.
- Neuer Smoke-Test `tests/test-update-client.php` (Rechte, CSRF, kein stiller Netzabruf, Ausgabe escaped).
- Alte GitHub-Abfrage und Einstellung „GitHub-Updatehinweise“ entfernt (ersetzt durch den Update Client).
- Plugin-Version ist jetzt 1.0.3.

## 1.0.2 - 2026-09-30

- Release-Prüfung verarbeitet einen bereits veröffentlichten Entwurf ohne doppeltes Release.
- ZIP-Inhalte werden unabhängig von ZIP-Zeitstempeln verglichen; jede SHA-256-Datei bestätigt ihr eigenes Paket.
- Plugin-Funktion unverändert. Ein produktiver JTL-Update-Test steht weiterhin aus.

## 1.0.1 - 2026-09-30

- Optionale GitHub-Release-Erkennung im JTL-Backend mit stündlichem Cache.
- Verifizierter Release-Link und ZIP-Download für den JTL-Plugin-Manager.
- Paketversion, Plugin-Identität und Release-Tag werden beim Bau abgeglichen.
- Keine automatische Installation oder Veränderung produktiver Shop-Dateien.

## 1.0.0 - 2026-08-12

- Automatische Hinweise für Produktseite, Warenkorb und Bestellabschluss.
- Artikelabhängiges GARAN-Label über fünf Wawi-Funktionsattribute.
- Offizielle EU-Dateien auf Deutsch und Englisch lokal eingebunden.
- Bearbeitbares OPC-Portlet und vier informative Backend-Reiter ergänzt.
- Integritäts-, Sprach-, URL-, Eligibility- und Renderer-Tests ergänzt.
