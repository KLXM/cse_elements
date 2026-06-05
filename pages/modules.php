<?php

$addon = rex_addon::get('cse_elements');
$elementsDir = rex_path::addon('cse_elements', 'elements');
$elements = [];

if (is_dir($elementsDir)) {
    $dirs = scandir($elementsDir);
    if (is_array($dirs)) {
        foreach ($dirs as $dir) {
            if ($dir === '.' || $dir === '..') {
                continue;
            }

            if (strpos($dir, 'cse_') !== 0) {
                continue;
            }

            $configPath = $elementsDir . '/' . $dir . '/config.php';
            if (!file_exists($configPath)) {
                continue;
            }

            $config = include $configPath;
            if (!is_array($config)) {
                continue;
            }

            $label = isset($config['label']) ? (string) $config['label'] : ucfirst($dir);
            $elements[$dir] = $label;
        }
    }
}

asort($elements);

$csrf = rex_csrf_token::factory('cse_elements_modules');

$generateInputCode = static function (string $elementKey, string $framework, int $valueId): string {
    $allowedElementsCode = var_export([$elementKey], true);

    return <<<PHP
<?php
use KLXM\YFormContentBuilder\Module;




\$builder = Module::createWithValue({$valueId}, null, [
    'framework' => '{$framework}',
    'label' => '',
    'description' => '',
    'allowed_elements' => {$allowedElementsCode},
]);

echo \$builder->getEditor();
?>
PHP;
};

$generateOutputCode = static function (string $elementKey, string $framework, int $valueId): string {
    $allowedElementsCode = var_export([$elementKey], true);

    return <<<PHP
<?php
use KLXM\YFormContentBuilder\Module;

\$rawValue = 'REX_VALUE[id={$valueId} output=html]';
try {
    \$slice = \$this->getCurrentSlice();
    if (\$slice) {
        \$rawValue = (string) \$slice->getValue({$valueId});
    }
} catch (\rex_exception \$exception) {
}

\$builder = Module::createWithValue({$valueId}, \$rawValue, [
    'framework' => '{$framework}',
    'allowed_elements' => {$allowedElementsCode},
]);

echo \$builder->renderOutput();
?>
PHP;
};

if (rex_post('cse_create_modules', 'bool')) {
    if (!$csrf->isValid()) {
        echo rex_view::error('Ungueltiger CSRF-Token. Bitte erneut versuchen.');
        return;
    }

    $framework = rex_post('framework', 'string', 'uikit');
    $valueId = rex_post('value_id', 'int', 1);
    $selectedElements = rex_post('elements', 'array', []);

    if ($valueId < 1 || $valueId > 20) {
        $valueId = 1;
    }

    $allowedFrameworks = ['uikit'];
    if (!in_array($framework, $allowedFrameworks, true)) {
        $framework = 'uikit';
    }

    $createdModules = [];

    foreach ($selectedElements as $elementKey) {
        $elementKey = trim((string) $elementKey);
        if ($elementKey === '' || !isset($elements[$elementKey])) {
            continue;
        }

        $moduleKey = 'yfcb_' . $elementKey;
        $moduleName = 'CSE: ' . $elements[$elementKey];

        $inputCode = $generateInputCode($elementKey, $framework, $valueId);
        $outputCode = $generateOutputCode($elementKey, $framework, $valueId);

        $existsSql = rex_sql::factory();
        $existsSql->setQuery('SELECT id FROM ' . rex::getTable('module') . ' WHERE `key` = :key', [':key' => $moduleKey]);

        if ($existsSql->getRows() > 0) {
            $updateSql = rex_sql::factory();
            $updateSql->setQuery(
                'UPDATE ' . rex::getTable('module') . ' SET `name` = :name, `input` = :input, `output` = :output WHERE `key` = :key',
                [
                    ':name' => $moduleName,
                    ':input' => $inputCode,
                    ':output' => $outputCode,
                    ':key' => $moduleKey,
                ]
            );
            $createdModules[] = $moduleName . ' (aktualisiert)';
        } else {
            $insertSql = rex_sql::factory();
            $insertSql->setQuery(
                'INSERT INTO ' . rex::getTable('module') . ' (`key`, `name`, `input`, `output`) VALUES (:key, :name, :input, :output)',
                [
                    ':key' => $moduleKey,
                    ':name' => $moduleName,
                    ':input' => $inputCode,
                    ':output' => $outputCode,
                ]
            );
            $createdModules[] = $moduleName . ' (neu erstellt)';
        }
    }

    if ($createdModules !== []) {
        $message = '<ul>';
        foreach ($createdModules as $module) {
            $message .= '<li>' . rex_escape($module) . '</li>';
        }
        $message .= '</ul>';
        echo rex_view::success('CSE-Module erstellt/aktualisiert: ' . $message);
    } else {
        echo rex_view::warning('Keine CSE-Elemente ausgewaehlt.');
    }
}

$content = '';
$content .= '<form method="post" action="' . rex_url::currentBackendPage() . '">';
$content .= $csrf->getHiddenField();
$content .= '<input type="hidden" name="cse_create_modules" value="1">';

$content .= '<div class="row">';
$content .= '<div class="col-md-4">';
$content .= '<div class="form-group">';
$content .= '<label>Framework</label>';
$content .= '<select class="form-control" name="framework">';
$content .= '<option value="uikit" selected>UIkit</option>';
$content .= '</select>';
$content .= '</div>';
$content .= '</div>';

$content .= '<div class="col-md-4">';
$content .= '<div class="form-group">';
$content .= '<label>REX_VALUE Feld</label>';
$content .= '<input class="form-control" type="number" min="1" max="20" name="value_id" value="1">';
$content .= '</div>';
$content .= '</div>';
$content .= '</div>';

if ($elements === []) {
    $content .= '<div class="alert alert-warning">Keine CSE-Elemente gefunden.</div>';
} else {
    $content .= '<h4>CSE-Elemente (nur mit Prefix cse_)</h4>';
    $content .= '<div class="checkbox">';
    foreach ($elements as $key => $label) {
        $content .= '<label style="display:block;margin-bottom:6px;">';
        $content .= '<input type="checkbox" name="elements[]" value="' . rex_escape($key) . '" checked> ';
        $content .= rex_escape($label) . ' <small class="text-muted">(' . rex_escape($key) . ')</small>';
        $content .= '</label>';
    }
    $content .= '</div>';

    $content .= '<button class="btn btn-primary" type="submit">CSE-Module erstellen/aktualisieren</button>';
}

$content .= '</form>';

echo rex_view::info('Diese Seite erstellt nur Module fuer cse_* Elemente.');

$fragment = new rex_fragment();
$fragment->setVar('title', 'CSE Modul-Installation', false);
$fragment->setVar('body', $content, false);
echo $fragment->parse('core/page/section.php');
