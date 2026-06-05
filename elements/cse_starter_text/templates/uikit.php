<?php
$headline = (string) ($elementData['headline'] ?? '');
$headlineTag = (string) ($elementData['headline_tag'] ?? 'h2');
$text = (string) ($elementData['text'] ?? '');

$allowedHeadlineTags = ['h1', 'h2', 'h3', 'h4', 'p'];
if (!in_array($headlineTag, $allowedHeadlineTags, true)) {
    $headlineTag = 'h2';
}

$sectionBg = (string) ($elementData['section_bg'] ?? '');
$sectionPadding = (string) ($elementData['section_padding'] ?? '');
$containerWidth = (string) ($elementData['container_width'] ?? 'uk-container');
$sectionLight = !empty($elementData['section_light']);
$enableSection = !empty($elementData['enable_section']);
$enableContainer = !empty($elementData['enable_container']);

if ($headline === '' && trim(strip_tags($text)) === '') {
    return;
}

$wrapper = new rex_fragment();
$wrapper->setVar('enable_section', $enableSection, false);
$wrapper->setVar('enable_container', $enableContainer, false);
$wrapper->setVar('section_bg', $sectionBg, false);
$wrapper->setVar('section_padding', $sectionPadding, false);
$wrapper->setVar('container_width', $containerWidth, false);
$wrapper->setVar('section_light', $sectionLight, false);

$wrapperClose = new rex_fragment();
$wrapperClose->setVar('mode', 'close', false);
$wrapperClose->setVar('enable_section', $enableSection, false);
$wrapperClose->setVar('enable_container', $enableContainer, false);
$wrapperClose->setVar('container_width', $containerWidth, false);
?>
<?= $wrapper->parse('cse_elements/wrapper.php') ?>
        <?php if ($headline !== ''): ?>
            <<?= $headlineTag ?> class="uk-margin-small-bottom"><?= rex_escape($headline) ?></<?= $headlineTag ?>>
        <?php endif; ?>
        <?php if ($text !== ''): ?>
            <div><?= $text ?></div>
        <?php endif; ?>
<?= $wrapperClose->parse('cse_elements/wrapper.php') ?>
