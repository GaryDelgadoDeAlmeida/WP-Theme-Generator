<?php

namespace App\Enum\Carbon\Modules;

abstract class TwoTxtColEnum {

    // Module de texte sur 2 colonnes
    public const CARBON_MODULES_SETUPS = '
        ->add_fields("mod_txt_two_col", "Module textes sur 2 colonnes", [
            Field::make("rich_text", "left_content", "Contenu à gauche")
                ->set_help_text("Attention, ne pas utiliser d\'images, les titres H1 ou H2")
                ->set_width(50),
            Field::make("rich_text", "right_content", "Contenu à droite")
                ->set_help_text("Attention, ne pas utiliser d\'images, les titres H1 ou H2")
                ->set_width(50),
        ])
    ';

    public const CARBON_MODULES_FILENAME = "libres/text-2-cols.php";
}
