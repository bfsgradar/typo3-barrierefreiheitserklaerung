# Barrierefreiheitserklärung für TYPO3 (BFSG und BITV 2.0)

Für Unternehmen, die über ihre TYPO3-Website Verträge mit Verbrauchern anbahnen oder schließen, zum Beispiel Shops, Buchungen, Kurse oder Tarife: ein Inhaltselement für die Erklärung mit den Angaben nach Anlage 3 BFSG und ein Footer-Link. Wahlweise für Österreich (BaFG) und seit Version 1.1.0 für öffentliche Stellen in Deutschland (§ 12b BGG, BITV 2.0 oder Landesrecht). Für TYPO3 13.4 und 14.3, PHP ab 8.2, GPL-2.0-or-later.

*English: accessibility statement for businesses in Germany (BFSG) and Austria (BaFG), the national laws implementing the European Accessibility Act. Since 1.1.0 also for public bodies in Germany (Web Accessibility Directive, model statement of Decision (EU) 2018/1523). Content element plus footer link, frontend and backend texts in German and English. The setup below works the same way for both.*

## Welche Auswahl passt?

| Rechtsgrundlage im Element | Für wen | Besonderheit |
|---|---|---|
| Deutschland: BFSG | Unternehmen | Dienstleistung, Marktüberwachung (MLBF) |
| Österreich: BaFG | Unternehmen | Behörde: Sozialministeriumservice |
| Öffentliche Stelle des Bundes | Bundesbehörden, Einrichtungen des Bundes | Schlichtungsstelle nach § 16 BGG ist eingetragen |
| Öffentliche Stelle eines Landes oder einer Kommune | Länder, Städte, Hochschulen usw. | Rechtsgrundlage und Durchsetzungsstelle Ihres Landes tragen Sie selbst ein |

Die Erklärung für öffentliche Stellen folgt den Pflichtinhalten der Mustererklärung im [Durchführungsbeschluss (EU) 2018/1523](https://eur-lex.europa.eu/eli/dec_impl/2018/1523/oj?locale=de): Stand der Vereinbarkeit, nicht barrierefreie Inhalte nach drei Gründen, Datum und Methode der Bewertung, Feedback, Durchsetzungsverfahren. Manche Länder verlangen mehr, prüfen Sie das bitte vorher. Erläuterungen in Leichter Sprache und Gebärdensprache (§ 4 BITV 2.0) sind nicht enthalten.

![Fertige Erklärung mit Beschreibung der Dienstleistung, Stand der Vereinbarkeit, bekannten Barrieren, Kontakt und Marktüberwachungsbehörde](docs/erklaerung.png)

## Einbauen

```sh
composer require bfsgradar/typo3-barrierefreiheitserklaerung
vendor/bin/typo3 extension:setup
```

1. **Site-Set einbinden:** In der `config.yaml` Ihrer Site unter `dependencies` den Eintrag `bfsgradar/barrierefreiheitserklaerung` ergänzen, oder im Backend in der Site-Konfiguration auswählen.
2. **Seite anlegen:** Neue Seite „Barrierefreiheit“ mit dem Inhaltselement „Barrierefreiheitserklärung (BFSG/BITV)“ (Gruppe Spezial). Geben Sie dem Element eine Überschrift und wählen Sie als Typ H1, falls Ihr Layout den Seitentitel nicht selbst als H1 ausgibt. Die Abschnitte liegen immer eine Ebene darunter.
3. **Rechtsgrundlage wählen**, Angaben ausfüllen und speichern. Bei einem Wechsel fragt TYPO3 nach dem Speichern, damit die passenden Felder erscheinen. Pflichtfelder sind markiert.
4. **Einstellung der Site** (Kategorie „Barrierefreiheitserklärung“): UID der Seite.
5. **Footer-Link auf jeder Seite ausgeben**, im Fluid-Template:

```html
<f:cObject typoscriptObjectPath="lib.erklaerungslink" />
```

Steht die Seite schon in Ihrem Footer-Menü, brauchen Sie Schritt 4 und 5 nicht.

## Entscheidungen im Code

- **Keine halbe Erklärung.** Fehlt eine Pflichtangabe, zeigt die Website nichts statt einer unvollständigen Erklärung. Bei öffentlichen Stellen gilt das auch, wenn „teilweise“ oder „nicht vereinbar“ gewählt ist, aber keine Inhalte genannt sind.
- **Kein Widerspruch.** Stehen bekannte Barrieren in der Liste, erscheint nie „vollständig vereinbar“, sondern „teilweise vereinbar“.
- **Sie bestimmen das Datum.** Es ändert sich nicht von selbst, denn es soll sagen, wann Sie die Angaben zuletzt geprüft haben.
- **Link zu uns nur, wenn Sie wollen.** Der Schalter ist ab Werk aus.
- **Keine Verbindung nach außen,** keine Cookies, kein Skript, keine eigene Datenbanktabelle. Die Angaben liegen im Inhaltselement.

## Geprüft

Version 1.1.0 am 31.12.2026 mit TYPO3 13.4.42 und 14.3.14 (Composer, PHP 8.3, SQLite): im Backend anlegen, Rechtsgrundlage wechseln, ausfüllen und speichern, deutsche und englische Ausgabe aller vier Varianten, unvollständige Angaben, HTML in den Eingaben. Das Inhaltselement selbst bei 320 und 1280 px mit axe ohne Fund. Nicht geprüft: andere Datenbanken, Installation ohne Composer, Arbeitsumgebungen (Workspaces).

## Welche Barrieren gehören in die Liste?

Einen Teil findet der kostenlose [BFSG-Check](https://bfsgradar.de/?utm_source=github) (5 Seiten, ohne Anmeldung). Automatische Tests erkennen nicht alles, prüfen Sie zusätzlich von Hand mit Tastatur und Screenreader. Die fertige Seite prüft der [Erklärungs-Prüfer](https://bfsgradar.de/tools/barrierefreiheitserklaerung-pruefen?utm_source=github) auf fehlende Angaben, für Unternehmen und öffentliche Stellen (Auswahl im Formular).

## Verwandt

- [Bilder ohne Alternativtext](https://github.com/bfsgradar/typo3-alternativtexte): Dashboard-Widget für TYPO3
- [Widerrufsbutton für TYPO3](https://github.com/bfsgradar/typo3-widerrufsbutton) (§ 356a BGB)
- [Kündigungsbutton für TYPO3](https://github.com/bfsgradar/typo3-kuendigungsbutton) (§ 312k BGB)
- Mehrere Kunden-Websites? Der kostenlose [Referenz-Check](https://bfsgradar.de/agenturen/referenz-check?utm_source=github) prüft bis zu 10 auf einmal.

## Hinweis

Muster ohne Gewähr und keine Rechtsberatung. Ob das BFSG für Sie gilt, klärt eine erste Einschätzung mit dem [Betroffenheits-Check](https://bfsgradar.de/tools/bfsg-betroffen-check?utm_source=github). Die Variante für öffentliche Stellen ist kein amtliches Muster. Für den Inhalt der Erklärung sind Sie verantwortlich.

Gepflegt von [BFSG-Radar](https://bfsgradar.de/?utm_source=github). Fehler bitte als Issue melden.
