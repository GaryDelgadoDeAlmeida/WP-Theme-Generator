<?php

namespace App\Enum\Carbon\Modules;

abstract class GridPictoEnum {

    public const CARBON_MODULES_SETUPS = '
        ->add_fields("mod_grid_picto", "Module Picto text", [
            Field::make("text", "title", "Titre"),
            Field::make("complex", "blocs_picto_content", "")
                ->add_fields([
                    Field::make("image", "picto", "Picto"),
                    Field::make("text", "title", "Titre"),
                    Field::make("textarea", "content", "Contenu")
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

    public const CARBON_MODULES_FILENAME = "libres/picto-text.php";
}
