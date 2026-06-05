<?php

$addon = rex_addon::get('cse_elements');
echo rex_view::title($addon->i18n('name'));
rex_be_controller::includeCurrentPageSubPath();
