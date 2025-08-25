<?php

namespace App\Enum\Carbon\Modules;

abstract class BannersEnum {

    // Module bannières cross content
    public const CARBON_MODULES_SETUPS = '
        ->add_fields("mod_banners", "Module de bannière", [
            Field::make("association", "banners", "Bannières")
                ->set_max(2)
                ->set_types([
                    [
                        "type" => "post",
                        "post_type" => "banners"
                    ]
                ])
        ])
    ';

    public const CARBON_MODULES_FILENAME = "libres/banners.php";
}
