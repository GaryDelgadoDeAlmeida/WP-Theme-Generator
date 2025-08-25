<?php

namespace App\Enum\Carbon;

abstract class ThemeModulesLibreEnum {

    public const CARBON_MODULES_SETUPS = "<?php

    use Carbon_Fields\{Container, Field};

    Container::make('post_meta', __('Modules Libres'))
        ->where('post_type', '=', ['default'])
        ->add_fields([
            Field::make('complex', 'mods', 'Modules')
                ->set_layout('tabbed-vertical')
                [MODULES]
        ])
    ;";

    public const FILE_MODULES_SETUPS = '<?php

    foreach( (carbon_get_the_post_meta("modules") ?? []) as $module ) {
        switch($module["type"]) {
            [MODULES_LIBRES_CASES]

            default:
                break;
        }
    }
    ';
}
