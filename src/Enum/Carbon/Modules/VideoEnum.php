<?php

namespace App\Enum\Carbon\Modules;

abstract class VideoEnum {

    // Module Video et vidéo YT
    public const CARBON_MODULES_SETUPS = '
        ->add_fields("mod_video", "Vidéo", [
            Field::make("radio", "video_type", "Type de vidéo")
                ->set_options([
                    "vid" => "Fichier vidéo",
                    "yt_vid" => "Youtube"
                ])
                ->set_default_value("vid"),
            Field::make("file", "video", "Vidéo")
                ->set_conditional_logic([
                    [
                        "field" => "video_type",
                        "value" => "vid"
                    ]
                ])
                ->set_type("video/*"),
            Field::make("text", "youtube_id", "ID de la vidéo Youtube")
                ->set_help_text("ID de la vidéo Youtube. Exemple : https://www.youtube.com/watch?v=fx2Z5ZD_Rbo -> fx2Z5ZD_Rbo")
                ->set_conditional_logic([
                    [
                        "field" => "video_type",
                        "value" => "yt_vid"
                    ]
                ])
        ])
    ';

    public const CARBON_MODULES_FILENAME = "libres/video.php";
}
