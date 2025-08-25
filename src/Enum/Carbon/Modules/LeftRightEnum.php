<?php

namespace App\Enum\Carbon\Modules;

abstract class LeftRightEnum {

    // Module Gauche-droite
    public const CARBON_MODULES_SETUPS = '
        ->add_fields("mod_left_right", "Contenu gauche droite", [
            Field::make("radio", "position", "Position du contenu")
                ->set_options([
                    "content_image" => "Contenu texte à gauche - Image à droite",
                    "image_content" => "Image à gauche - Contenu texte à droite",
                ]),
            Field::make("image", "image", "Image"),
            Field::make("text", "title", "Titre"),
            Field::make("rich_text", "content", "Description")
                ->set_help_text("Attention, ne pas utiliser d\'images, les titres H1 ou H2")
        ])
    ';

    public const CARBON_MODULES_FILENAME = "libres/text-img-gd.php";
}
