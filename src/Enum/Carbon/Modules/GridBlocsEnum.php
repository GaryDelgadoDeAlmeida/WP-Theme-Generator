<?php

namespace App\Enum\Carbon\Modules;

abstract class GridBlocsEnum {

    // Module Bloc Grid
    public const CARBON_MODULES_SETUPS = '
        ->add_fields("mod_grid_blocs", "Module Bloc sur colonne", [
            Field::make("text", "title", "Titre"),
            Field::make("radio", "nbr_cols", "Disposition du bloc")
                ->set_options([
                    "two" => "2 colonnes",
                    "three" => "3 colonnes",
                    "four" => "4 colonnes"
                ]),
            Field::make("complex", "blocs_content", "")
                ->add_fields([
                    Field::make("image", "image", "Image"),
                    Field::make("textarea", "content", "Contenu"),
                    Field::make("text", "title", "Titre")
                        ->set_width(50),
                    Field::make("text", "url", "URL")
                        ->set_width(50)
                ])
                ->set_header_template("
                    <% if(title) { %>
                        <%- title %>
                    <% } else { %>
                        Bloc
                    <% } %>
                ")
                ->set_layout("tabbed-vertical")
        ])
    ';

    public const CARBON_MODULES_FILENAME = "libres/4-cols.php";
}
