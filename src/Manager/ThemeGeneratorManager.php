<?php

namespace App\Manager;

use App\Enum\MessageEnum;
use App\Enum\ThemeModulesEnum;
use App\Enum\ThemeGeneratorEnum;
use App\Enum\Carbon\ThemeModulesLibreEnum;
use App\Enum\Carbon\Modules\BannersEnum;
use App\Enum\Carbon\Modules\CarouselImgsEnum;
use App\Enum\Carbon\Modules\CarouselLogosEnum;
use App\Enum\Carbon\Modules\FaqsEnum;
use App\Enum\Carbon\Modules\GridBlocsEnum;
use App\Enum\Carbon\Modules\GridPictoEnum;
use App\Enum\Carbon\Modules\LeftRightEnum;
use App\Enum\Carbon\Modules\TwoTxtColEnum;
use App\Enum\Carbon\Modules\VideoEnum;
use App\Enum\Carbon\Modules\WysiwygEnum;
use Symfony\Component\Finder\Finder;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\Response;
use ZipArchive;

class ThemeGeneratorManager {

    /**
     * Check sended fields
     *
     * @param array $jsonContent
     * @return array
     */
    public function checkFields(array $jsonContent) : array {
        $fields = [];
        $allowedFields = ThemeGeneratorEnum::getAvailableChoices();

        foreach($jsonContent as $fieldName => $fieldValue) {
            if(!in_array($fieldName, $allowedFields)) {
                continue;
            }

            if($fieldName == ThemeGeneratorEnum::THEMES_NAME) {
                if(!is_string($fieldValue)) {
                    throw new \Exception("Theme name must be a string !");
                }

                if(strlen($fieldValue) > 100) {
                    throw new \Exception("Theme name can't exceed 100 caracters length");
                }

                $fieldValue = str_replace([" ", "-"], "_", strtolower(trim($fieldValue)));
            } elseif($fieldName == ThemeGeneratorEnum::THEME_MODULES) {
                if(in_array(false, array_filter($fieldValue, function($element) {
                    if(!in_array($element, ThemeModulesEnum::getAvailableChoices())) {
                        return false;
                    }
                }))) {
                    throw new \Exception(
                        MessageEnum::FORM_MESSAGE_BAD_SELECTION,
                        Response::HTTP_INTERNAL_SERVER_ERROR
                    );
                }
            }

            $fields[$fieldName] = $fieldValue;
        }

        return $fields;
    }

    /**
     * Generate all modules libre carbon and file
     *
     * @param array $modules
     * @return array
     */
    public function generateModulesLibreCarbon(array $modules) : array {
        $carbon = "";
        $modulesLibres = "";

        foreach($modules as $index => $module) {
            if($module == ThemeModulesEnum::MODULE_WYSIWYG) {
                $carbon .= WysiwygEnum::CARBON_MODULES_SETUPS;
                $modulesLibres .= "\n
                    case '{$module}':
                        include get_template_dir() . '/modules/" . WysiwygEnum::CARBON_MODULES_FILENAME ."';
                        break;
                ";
            } elseif($module == ThemeModulesEnum::MODULE_VIDEO) {
                $carbon .= VideoEnum::CARBON_MODULES_SETUPS;
                $modulesLibres .= "\n
                    case '{$module}':
                        include get_template_dir() . '/modules/" . VideoEnum::CARBON_MODULES_FILENAME ."';
                        break;
                ";
            } elseif($module == ThemeModulesEnum::MODULE_2_TXT_COL) {
                $carbon .= TwoTxtColEnum::CARBON_MODULES_SETUPS;
                $modulesLibres .= "\n
                    case '{$module}':
                        include get_template_dir() . '/modules/" . TwoTxtColEnum::CARBON_MODULES_FILENAME ."';
                        break;
                ";
            } elseif($module == ThemeModulesEnum::MODULE_BANNERS) {
                $carbon .= BannersEnum::CARBON_MODULES_SETUPS;
                $modulesLibres .= "\n
                    case '{$module}':
                        include get_template_dir() . '/modules/" . BannersEnum::CARBON_MODULES_FILENAME ."';
                        break;
                ";
            } elseif($module == ThemeModulesEnum::MODULE_CARROUSEL_IMGS) {
                $carbon .= CarouselImgsEnum::CARBON_MODULES_SETUPS;
                $modulesLibres .= "\n
                    case '{$module}':
                        include get_template_dir() . '/modules/" . CarouselImgsEnum::CARBON_MODULES_FILENAME ."';
                        break;
                ";
            } elseif($module == ThemeModulesEnum::MODULE_FAQS) {
                $carbon .= FaqsEnum::CARBON_MODULES_SETUPS;
                $modulesLibres .= "\n
                    case '{$module}':
                        include get_template_dir() . '/modules/" . FaqsEnum::CARBON_MODULES_FILENAME ."';
                        break;
                ";
            } elseif($module == ThemeModulesEnum::MODULE_GRID_BLOCS) {
                $carbon .= GridBlocsEnum::CARBON_MODULES_SETUPS;
                $modulesLibres .= "\n
                    case '{$module}':
                        include get_template_dir() . '/modules/" . GridBlocsEnum::CARBON_MODULES_FILENAME ."';
                        break;
                ";
            } elseif($module == ThemeModulesEnum::MODULE_GRID_PICTO) {
                $carbon .= GridPictoEnum::CARBON_MODULES_SETUPS;
                $modulesLibres .= "\n
                    case '{$module}':
                        include get_template_dir() . '/modules/" . GridPictoEnum::CARBON_MODULES_FILENAME ."';
                        break;
                ";
            } elseif($module == ThemeModulesEnum::MODULE_LEFT_RIGHT) {
                $carbon .= LeftRightEnum::CARBON_MODULES_SETUPS;
                $modulesLibres .= "\n
                    case '{$module}':
                        include get_template_dir() . '/modules/" . LeftRightEnum::CARBON_MODULES_FILENAME ."';
                        break;
                ";
            } elseif($module == ThemeModulesEnum::MODULE_LOGOS) {
                $carbon .= CarouselLogosEnum::CARBON_MODULES_SETUPS;
                $modulesLibres .= "\n
                    case '{$module}':
                        include get_template_dir() . '/modules/" . CarouselLogosEnum::CARBON_MODULES_FILENAME ."';
                        break;
                ";
            }
        }

        return [
            str_replace("[MODULES]", $carbon, ThemeModulesLibreEnum::CARBON_MODULES_SETUPS),
            str_replace("[MODULES_LIBRES_CASES]", $modulesLibres, ThemeModulesLibreEnum::FILE_MODULES_SETUPS)
        ];
    }

    public function generateTemplatePages(array $pages) : string {
        return "";
    }

    /*public function generateZipArchive(string $directoryForZip, string $zipName, string $diretoryToCopy) : ZipArchive|string {
        if(file_exists($directoryForZip . "/" . $zipName)) {
            unlink($directoryForZip . "/" . $zipName);
        }

        $zipFile = new ZipArchive();

        $finder = new Finder();
        $finder->files()->in($diretoryToCopy);

        try {
            if(!$zipFile->open("{$directoryForZip}/{$zipName}", ZipArchive::CREATE)) {
                throw new FileException('Zip file could not be created/opened.');
            }

            // Add theme stored in public/generator
            $zipFile->addEmptyDir($diretoryToCopy);

            foreach($finder as $file) {
                // Add modules one by one with SASS style
                if($file->isDir()) {
                    dd(
                        $file->getRealPath(),
                        $zipFile->addGlob($file->getRealPath())
                    );
                    $this->addDirectoryFiles($zipFile, $zipFile->addGlob($file->getRealPath()));
                } else {
                    $zipFile->addFile($file->getRealPath(), basename($file->getRealPath()));
                }
            }

            // In the end, close zip
            if(!$zipFile->close()) {
                throw new FileException('Zip file could not be closed.');
            }
        } catch(\Exception $e) {
            return $e->getMessage();
        }

        return $zipFile;
    }*/

    public function generateZipArchive(string $resultsDirectory, string $archiveFileName) {
        system('cd ' . escapeshellarg($resultsDirectory) . ' && zip -r ' . escapeshellarg("{$resultsDirectory}/{$archiveFileName}.zip") . " " . escapeshellarg("themes"), $retval);
        if($retval !== 0) {
            throw new \Exception("The Zip archive of the kitstart couldn't be created");
        }

        ob_end_clean();
    }

    /**
     * Summary of addDirectoryFiles
     * @param \ZipArchive $zipFile
     * @param array $globFiles
     * @return void
     */
    public function addDirectoryFiles(ZipArchive $zipFile, array $globFiles = []) {
        if(empty($globFiles)) {
            return;
        }

        foreach($globFiles as $file) {
            $zipFile->addFile($file);
        }
    }
}
