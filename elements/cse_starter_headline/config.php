<?php
/**
 * Starter Ueberschrift - bewusst minimal
 */

use KLXM\YFormContentBuilder\Helper;
use KLXM\CseElements\CseElementsConfig;

$elementConfig = CseElementsConfig::class;
$_ci = Helper::elementTranslator('cse_starter_headline');

$wrapperControlOverrides = [
    'enable_section' => [
        'label' => $_ci('field_enable_section_label', 'Sektion aktivieren'),
        'notice' => $_ci('field_enable_section_notice', 'Nur aktivieren, wenn dieses Element eine eigene Section-Umhuellung benoetigt.'),
    ],
    'enable_container' => [
        'label' => $_ci('field_enable_container_label', 'Container aktivieren'),
        'notice' => $_ci('field_enable_container_notice', 'Nur aktivieren, wenn ein eigener Container gesetzt werden soll.'),
    ],
];

return [
    'label' => $_ci('label', 'Ueberschrift'),
    'icon' => 'fa fa-header',
    'description' => $_ci('description', 'Semantische Rich-Headline mit einem kombinierten Eingabefeld.'),
    'version' => '1.15.0',
    'category' => 'standards',
    'field_groups' => [
        'content_tab' => [
            'label' => $_ci('group_content_label', 'Inhalt'),
            'icon' => 'fa-header',
            'fields' => ['headline'],
        ],
        'section_tab' => [
            'label' => $_ci('group_section_label', 'Sektion'),
            'icon' => 'fa-columns',
            'fields' => array_merge(
                $elementConfig::getWrapperControlFieldNames(),
                $elementConfig::getSectionFieldNames()
            ),
        ],
    ],
    'fields' => array_merge([
        'headline' => [
            'type' => 'rich_headline',
            'label' => $_ci('field_headline_label', 'Ueberschrift'),
            'notice' => $_ci('field_headline_notice', 'Eyebrow, Highlight, Subline und Tag werden zusammen gepflegt.'),
        ],
    ], $elementConfig::getOptionalSectionFields($wrapperControlOverrides)),
];
