<?php

namespace App\Enum\Carbon\Templates;

abstract class TemplateEnum {

    public const CARBON_MODULES_SETUPS = "
        Container::make('post_meta', __('[SECTION_NAME]'))
            ->where('post_template', '=', '[TEMPLATE_NAME]')
            [CARBON_MODULES]
        ;
    ";
}
