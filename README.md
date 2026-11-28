Stud.IP Verfügbarkeitsplan
==========================

Das Plugin ergänzt in Veranstaltungen unter **Teilnehmende → Verfügbarkeit** einen Wochenplan.
Er zeigt Lehrenden und Tutor:innen, wie viele Teilnehmende ihrer Veranstaltung zu welcher Zeit
durch andere Veranstaltungen belegt sind. Das hilft zum Beispiel bei der Suche nach einem Termin
für eine Zusatzsitzung, eine Klausur oder eine Exkursion.

Voraussetzungen
---------------

* Stud.IP 6.0 bis 6.1 (entwickelt mit 6.1.2, getestet mit 6.1.2 und 6.1.4)
* Keine weiteren Abhängigkeiten. Die frühere Abhängigkeit von der Osnabrücker `lib/raumplan`
  besteht nicht mehr.

Funktionsweise
--------------

* Berücksichtigt werden alle Teilnehmenden mit dem Status *Studierende* (`autor`/`user`).
* Für das gewählte Semester werden ihre übrigen Veranstaltungen ermittelt, auch unbegrenzte.
  Ein regelmäßiger Termin zählt nur, wenn er in diesem Semester tatsächlich stattfindet.
* Vorausgewählt ist das Startsemester der Veranstaltung, solange es nicht vorbei ist, sonst das
  aktuelle Semester. Wer eine Veranstaltung fürs kommende Semester plant, sieht also gleich die
  Belegung in diesem Semester. Über die Sidebar lässt sich jedes Semester wählen. (Die Osnabrücker
  Version 0.3-os1 zeigte immer das aktuelle Semester.)
* Das Raster zeigt pro Wochentag und Stunde (8 bis 22 Uhr), wie viele **verschiedene**
  Teilnehmende belegt sind, absolut und in Prozent. Ein Termin belegt jede Stunde, die er berührt:
  10:15–11:45 zählt für 10 und 11 Uhr.
* Wahlweise werden auch Einzel- und Blocktermine einbezogen. Samstag und Sonntag erscheinen nur,
  wenn dort Termine liegen.
* Die Liste unter dem Raster nennt pro Zeitfenster die beteiligten Veranstaltungen.

Datenschutz
-----------

* Angezeigt werden nur aggregierte Zahlen, nie Namen von Teilnehmenden.
* Der Plan steht erst ab **mehr als 5** Teilnehmenden zur Verfügung.
* Andere Veranstaltungen werden nur genannt, wenn **mindestens 3** Teilnehmende sie belegen.
  Kleinere werden zusammengefasst, damit sich keine Veranstaltung einer einzelnen Person
  zuordnen lässt.
* Zugriff haben nur Tutor:innen, Lehrende und Admins der Veranstaltung, nicht in Studiengruppen.

Änderungen gegenüber Version 0.3 / 0.3-os1
------------------------------------------

Wer den bisherigen Verfügbarkeitsplan kennt, sieht nach dem Update für dieselbe Veranstaltung
andere Zahlen. Das ist beabsichtigt:

1. **Jede Person zählt einmal.** Bisher wurden die Teilnehmenden pro anderer Veranstaltung
   zusammengezählt. Wer zur gleichen Zeit zwei Veranstaltungen hatte, kam doppelt vor, und die
   Zahl konnte sogar über der Teilnehmerzahl liegen. Jetzt zeigt jedes Feld, wie viele
   Teilnehmende zu dieser Zeit belegt sind, zusätzlich in Prozent. Die Zahlen sind deshalb oft
   niedriger als früher.
2. **Uhrzeiten werden minutengenau berücksichtigt.** Bisher belegte eine Veranstaltung von
   10:15 bis 11:45 nur die Stunde ab 10 Uhr, kurze Termine wie 9:00 bis 9:30 fehlten ganz. Jetzt
   belegt ein Termin jede Stunde, die er berührt. Dadurch sind mehr Stunden als belegt markiert.
3. **Veranstaltungsnamen erst ab 3 Personen.** Die Liste unter dem Plan nennt eine andere
   Veranstaltung nur noch, wenn mindestens 3 Teilnehmende sie besuchen. Kleinere erscheinen nur
   als Anzahl („2 weitere Veranstaltungen …“). So lässt sich nicht mehr erkennen, welche einzelne
   Person welche Veranstaltung besucht.
4. **Neu:**
   * Einzel- und Blocktermine lassen sich in der Sidebar zuschalten.
   * 14-tägliche Termine sind in der Liste als „nicht wöchentlich“ gekennzeichnet.
   * Die Zeile 21 bis 22 Uhr wird wieder angezeigt, sie fehlte bisher durch einen Fehler.
   * Die Farbabstufung im Plan zeigt auf einen Blick, wann viele Teilnehmende belegt sind.
   * Vorausgewählt ist das Startsemester der Veranstaltung, solange es nicht vorbei ist.

Alte Links auf den Plan (`plugins.php/availschedule/show?…`) leiten automatisch auf die neue
Seite weiter.

Installation
------------

ZIP bauen (siehe unten) und in Stud.IP unter *Admin → System → Plugins* hochladen.
Als Systemplugin ist es danach in allen Veranstaltungen aktiv.

### Update von Version 0.3 bzw. 0.3-os1 (Stud.IP 5)

Die alten Versionen binden die Osnabrücker Bibliothek `lib/raumplan` per `require_once` ein. Fehlt
sie nach dem Upgrade auf Stud.IP 6, bricht **jede Seite** mit einem Fatal Error ab, weil das Plugin
als Systemplugin überall geladen wird. Stud.IP prüft `studipMaxVersion` nur bei der Installation, ein
installiertes Plugin bleibt nach dem Kern-Upgrade aktiv. Diese Version setzt umgekehrt Stud.IP 6
voraus und lässt sich vorher nicht installieren.

Deshalb in dieser Reihenfolge vorgehen:

1. Vor dem Kern-Upgrade das alte Plugin unter *Admin → System → Plugins* **deaktivieren**, nicht
   deinstallieren. So bleiben Registrierung und Rollenzuordnung erhalten.
2. Stud.IP auf 6.x aktualisieren.
3. Das ZIP dieser Version hochladen. Stud.IP erkennt es am Klassennamen `AvailSchedule` und an
   `origin=elan-ev` als Update, ersetzt den alten Plugin-Ordner vollständig und behält die
   Registrierung bei. Eine Datenbank-Migration ist nicht nötig.
4. Das Plugin wieder aktivieren.

Entwicklung
-----------

```bash
# Unit-Tests (PHPUnit aus einer Stud.IP-Installation)
/pfad/zu/studip/composer/bin/phpunit -c tests/phpunit.xml

# Testdaten (AVS-000 … AVS-008) anlegen, aus dem Stud.IP-Verzeichnis
php public/plugins_packages/elan-ev/AvailSchedule/dev/seed-testdata.php

# Plan einer Veranstaltung als Text ausgeben
php public/plugins_packages/elan-ev/AvailSchedule/dev/dump-plan.php AVS-000 --single

# Release-ZIP aus dem committeten Stand bauen
dev/build-zip.sh
```

`dev/` und `tests/` sind nicht Teil des Pakets (siehe `.gitattributes`). Welche Fälle getestet sind, steht im [Testprotokoll](TESTPROTOKOLL.md).

Lizenz
------

GNU General Public License, Version 2 oder (nach Wahl) jede spätere Version. Der Lizenztext steht in
[LICENSE](LICENSE).

Geschichte
----------

Ursprünglich 2013 von Till Glöggler (ELAN e.V.) auf Basis der Osnabrücker Stud.IP-Anpassungen
entwickelt. 2026 auf Stud.IP 6 portiert.
