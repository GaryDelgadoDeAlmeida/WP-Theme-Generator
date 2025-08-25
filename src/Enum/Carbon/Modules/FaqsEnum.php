<?php

namespace App\Enum\Carbon\Modules;

abstract class FaqsEnum {

    public const CARBON_MODULES_SETUPS = '
        ->add_fields("mod_faqs", "Module Drawer type FAQs", [
            Field::make("text", "title", "Titre"),
            Field::make("complex", "faqs_list", "FAQ")
                ->add_fields([
                    Field::make("checkbox", "force_open", "Ouvert par défaut"),
                    Field::make("text", "title", "Titre du drawer"),
                    Field::make("rich_text", "content", "Contenu")
                ])
                ->set_layout("tabbed-horizontal")
                ->set_header_template("
                    <% if (title) { %>
                        <%- title %>
                    <% } else { %>
                        FAQ
                    <% } %>
                ")
        ])
    ';

    public const CARBON_MODULES_FILENAME = "libres/faqs.php";
}
