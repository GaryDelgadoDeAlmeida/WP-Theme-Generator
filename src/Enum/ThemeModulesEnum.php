<?php

namespace App\Enum;

abstract class ThemeModulesEnum {

    public const MODULE_WYSIWYG = "mod_wysiwyg";
    public const MODULE_VIDEO = "mod_video";
    public const MODULE_CARROUSEL_IMGS = "mod_carousel";
    public const MODULE_LOGOS = "mod_logos";
    public const MODULE_LEFT_RIGHT = "mod_left_right";
    public const MODULE_FAQS = "mod_faqs";
    public const MODULE_BANNERS = "mod_banners";
    public const MODULE_2_TXT_COL = "mod_2_txt_col";
    public const MODULE_GRID_BLOCS = "mod_grid_blocs";
    public const MODULE_GRID_PICTO = "mod_grid_picto";

    protected static array $typeName = [
        self::MODULE_WYSIWYG => "Module WYSIWYG",
        self::MODULE_VIDEO => "Module Vidéo",
        self::MODULE_CARROUSEL_IMGS => "Carousel d'images",
        self::MODULE_LOGOS => "Carousel de logos",
        self::MODULE_LEFT_RIGHT => "Module Gauche-Droite",
        self::MODULE_FAQS => "Module FAQs",
        self::MODULE_BANNERS => "Module Bannière",
        self::MODULE_2_TXT_COL => "Module textes sur 2 colonnes",
        self::MODULE_GRID_BLOCS => "Module Bloc sur colonne",
        self::MODULE_GRID_PICTO => "Module Picto text sur colonne",
    ];

    public static function getAvailableChoices() : array {
        return [
            self::MODULE_WYSIWYG,
            self::MODULE_VIDEO,
            self::MODULE_CARROUSEL_IMGS,
            self::MODULE_LOGOS,
            self::MODULE_LEFT_RIGHT,
            self::MODULE_FAQS,
            self::MODULE_BANNERS,
            self::MODULE_2_TXT_COL,
            self::MODULE_GRID_BLOCS,
            self::MODULE_GRID_PICTO
        ];
    }

    public static function getChoices() : array {
        $choices = [];

        foreach(self::getAvailableChoices() as $choice) {
            $choices[] = [
                "key" => $choice,
                "value" => self::$typeName[$choice]
            ];
        }

        return $choices;
    }
}
