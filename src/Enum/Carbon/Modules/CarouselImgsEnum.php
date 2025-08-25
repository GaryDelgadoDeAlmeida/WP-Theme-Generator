<?php

namespace App\Enum\Carbon\Modules;

abstract class CarouselImgsEnum {

    // Module de carrousel d'image
    public const CARBON_MODULES_SETUPS = '
        ->add_fields("mod_carousel", "Carousel d\'images", [
            Field::make("text", "title", "Titre"),
            Field::make("text", "content", "Description"),
            Field::make("checkbox", "btn", "Bouton"),
            Field::make("text", "btn_text", "Texte du bouton")
                ->set_conditional_logic([
                    [

                        "field" => "btn",
                        "operator" => "==",
                        "value" => true
                    ]
                ])
                ->set_width(50),
            Field::make("text", "btn_url", "URL")
                ->set_conditional_logic([
                    [

                        "field" => "btn",
                        "operator" => "==",
                        "value" => true
                    ]
                ])
                ->set_width(50),
            Field::make("media_gallery", "medias", "Carousel")
                ->set_type("image/*")
        ])
    ';

    public const CARBON_MODULES_FILENAME = "libres/slider-images.php";
}
