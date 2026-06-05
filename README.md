# cse_elements

## Voraussetzung

KLXM YFORM Contentbuilder erforderlich.

Kontaktieren Sie die KLXM Crossmedia, sollten Sie Interesse an dieser Loesung haben:
https://klxm.de

Projekt-AddOn fuer eigene YForm Content Builder Elemente.

## Ziel

`cse_elements` stellt projekt-spezifische Elemente bereit, ohne das Original-AddOn `yform_content_builder` direkt zu veraendern.

## Integration

Die Anbindung erfolgt in `boot.php` ueber die Extension Points:

- `YFORM_CONTENT_BUILDER_ELEMENT_PATHS`
- `YFORM_CONTENT_BUILDER_ELEMENT_MODE`

Typisches Verhalten:

- `replace`: Nur CSE-Elemente anzeigen
- `merge`: Original- und CSE-Elemente gemeinsam anzeigen

## Namens- und Label-Konvention

Fuer klare Unterscheidung (vor allem im `merge`-Modus):

- Element-Key immer mit `cse_` praefixen
- Sichtbares Label ebenfalls mit `CSE ` beginnen

Beispiele:

- `cse_starter_text` -> `CSE Text`
- `cse_starter_cards` -> `CSE Cards`
- `cse_gallery` -> `CSE Galerie`
- `cse_headline` -> `CSE Headline`
- `cse_accordion` -> `CSE Accordion`
- `cse_timeline` -> `CSE Timeline`
- `cse_table` -> `CSE Tabelle`

## Template-Strategie

- CSE-Elemente werden bewusst als UIkit-first gepflegt.
- Fuer CSE-Elemente werden nur UIkit-Templates bereitgestellt.
- Der CSE-Modulgenerator erzeugt deshalb nur UIkit-Module.

## Wrapper-/Sektionseinstellungen

Die gemeinsamen Felder kommen zentral aus `lib/CseElementsConfig.php`.

Aufbau:


UX-Hinweis:

- Es gibt keinen separaten Wrapper-Tab.
- Die Wrapper-Toggles liegen im Sektion-Tab und steuern dort direkt die Sichtbarkeit der Detailfelder.

Im Editor werden die Detailfelder dynamisch ein-/ausgeblendet:

- `visible_if` funktioniert nicht nur mit Checkboxen, sondern auch mit Radio- und Select-Feldern.
- Wenn `enable_container` aus ist, wird `container_width` ausgeblendet.

Das geschieht ueber die generische `visible_if`-Konfiguration in den Felddefinitionen.

Beispiel:

```php
'section_bg' => [
	'type' => 'choice',
	'label' => 'Sektions-Hintergrund',
	'visible_if' => ['enable_section' => '1'],
],
'container_width' => [
	'type' => 'choice',
	'label' => 'Container-Breite',
	'visible_if' => ['enable_container' => '1'],
],
```

Hinweis:

- Die gleiche Logik funktioniert in YForm und in Modul-Editoren, solange das Element ueber den Content Builder gerendert wird.

## Wichtige Dateien

- `boot.php`
- `lib/CseElementsConfig.php`
- `fragments/cse_elements/wrapper.php`
- `elements/*/config.php`
