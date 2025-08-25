<?php

namespace App\Enum;

abstract class ThemeGeneratorEnum {

    public const THEMES_NAME = "name";
    public const THEME_MODULES = "modules";
    public const THEMES_PAGES = "pages";

    private array $typeName = [
        self::THEMES_NAME => "Name",
        self::THEME_MODULES => "Modules",
        self::THEMES_PAGES => "Pages"
    ];

    public static function getAvailableChoices() : array {
        return [
            self::THEMES_NAME,
            self::THEME_MODULES,
            self::THEMES_PAGES
        ];
    }

    public static function getChoices() : array {
        $choices = [];

        foreach(self::getAvailableChoices() as $choice) {
            $choices[self::$typeName[$choice]] = $choice;
        }

        return $choices;
    }
}
