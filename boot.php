<?php

if (!rex_addon::get('yform_content_builder')->isAvailable()) {
    return;
}

if (rex::isBackend() && rex_be_controller::getCurrentPage() === 'yform_content_builder/modules') {
    rex_response::sendRedirect(rex_url::backendPage('cse_elements/modules'));
}

rex_extension::register(
    'YFORM_CONTENT_BUILDER_ELEMENT_PATHS',
    static function (rex_extension_point $ep): array {
        return [rex_path::addon('cse_elements', 'elements/')];
    },
    rex_extension::EARLY
);

rex_extension::register(
    'YFORM_CONTENT_BUILDER_ELEMENT_MODE',
    static function (rex_extension_point $ep): string {
        return 'replace';
    },
    rex_extension::EARLY
);
