<?php

namespace App\Enum\Carbon\Modules;

abstract class CarouselLogosEnum {

    // Module carousel logos
    public const CARBON_MODULES_SETUPS = '
        ->add_fields("mod_logos", "Carousel de logos", [
            Field::make("text", "title", "Titre"),
            Field::make("media_gallery", "logos", "Logos")
                ->set_type("image/*")
        ])
    ';

    public const CARBON_MODULES_FILENAME = "libres/slider-logos.php";
}
