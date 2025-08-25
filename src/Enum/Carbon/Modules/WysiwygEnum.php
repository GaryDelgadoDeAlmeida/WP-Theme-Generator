<?php

namespace App\Enum\Carbon\Modules;

abstract class WysiwygEnum {

    // Module WYSIWYG
    public const CARBON_MODULES_SETUPS = '
        ->add_fields("mod_wysiwyg", "Wysiwyg", [
            Field::make("text", "title", "Titre"),
            Field::make("rich_text", "content", "Contenu")
        ])
    ';

    public const CARBON_MODULES_FILENAME = "libres/wysiwyg.php";
}
