<?php

namespace App\Controller\API;

use App\Enum\MessageEnum;
use App\Enum\ThemeGeneratorEnum;
use App\Enum\ThemeModulesEnum;
use App\Manager\FileManager;
use App\Manager\ThemeGeneratorManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api', name: 'app_')]
final class ThemeGeneratorController extends AbstractController
{
    private FileManager $fileManager;
    private ThemeGeneratorManager $themeGeneratorManager;

    function __construct(
        FileManager $fileManager,
        ThemeGeneratorManager $themeGeneratorManager
    ) {
        $this->fileManager = $fileManager;
        $this->themeGeneratorManager = $themeGeneratorManager;
    }

    #[Route('/theme-modules', name: 'get_theme_modules', methods: ["GET"])]
    public function get_theme_modules() : JsonResponse {
        return $this->json([
            "results" => ThemeModulesEnum::getChoices()
        ]);
    }

    #[Route('/theme-generator', name: 'post_theme_generator', methods: ["POST"])]
    public function post_theme_generator(Request $request): JsonResponse|BinaryFileResponse {
        $jsonContent = json_decode($request->getContent(), true);
        if(empty($jsonContent)) {
            return $this->json([
                "message" => MessageEnum::MESSAGE_PRECONDITION_FAILED
            ], Response::HTTP_PRECONDITION_FAILED);
        }

        try {
            $fields = $this->themeGeneratorManager->checkFields($jsonContent);
            if(empty($fields)) {
                throw new \Exception(MessageEnum::MESSAGE_PRECONDITION_FAILED);
            }

            if(!file_exists($this->getParameter("generator_origin_directory"))) {
                throw new \Exception("The directory '{$this->getParameter("generator_origin_directory")}' don't exist. The must WP kitstarter must be stored in this directory in order to process the themes generation");
            }

            // If results repo already exist, remove it (that's mean, a generation repo already occured)
            // if(file_exists($this->getParameter("generator_results_directory"))) {
            //     // rmdir($this->getParameter("generator_results_directory"));
            //     system('rm -rf -- ' . escapeshellarg($this->getParameter("generator_results_directory")), $retval);

            //     // UNIX commands return zero on success
            //     if($retval !== 0) {
            //         throw new \Exception("The directory '{$this->getParameter("generator_results_directory")}' couldn't be removed");
            //     }
            // }

            // Create repo if don't exist
            if(!file_exists("{$this->getParameter("generator_results_directory")}/themes")) {
                mkdir("{$this->getParameter("generator_results_directory")}/themes", 0777, true);
            }

            // Copy Theme Kitstart in results destination
            system('cp -R ' . escapeshellarg("{$this->getParameter("generator_origin_directory")}/.") . ' ' . escapeshellarg("{$this->getParameter("generator_results_directory")}/themes"), $retval);
            if($retval !== 0) {
                throw new \Exception("The directory '{$this->getParameter("generator_origin_directory")}' containing the kitstart couldn't be copied");
            }

            // Rename theme folder to the project ject name
            system('mv ' . escapeshellarg("{$this->getParameter("generator_results_directory")}/themes/theme") . " " . escapeshellarg("{$this->getParameter("generator_results_directory")}/themes/{$fields[ThemeGeneratorEnum::THEMES_NAME]}"), $retval);
            if($retval !== 0) {
                throw new \Exception("The directory '{$this->getParameter("generator_results_directory")}/themes/theme' containing the kitstart couldn't be renamed");
            }

            // Generate Carbon
            [$modulesLibreCarbon, $modulesLibreFile] = $this->themeGeneratorManager->generateModulesLibreCarbon($fields[ThemeGeneratorEnum::THEME_MODULES]);
            if(!empty($modulesLibreCarbon)) {
                $this->fileManager->generateFile("public/generator/results/themes/{$fields[ThemeGeneratorEnum::THEMES_NAME]}/carbon", "carbon.php", $modulesLibreCarbon);
            }

            // Generate Modules + add it to theme
            if(!empty($modulesLibreFile)) {
                $this->fileManager->generateFile("public/generator/results/themes/{$fields[ThemeGeneratorEnum::THEMES_NAME]}/modules", "modules.php", $modulesLibreFile);
            }

            // Generate ZipArchive
            // dd("Test");
            // $response = $this->themeGeneratorManager->generateZipArchive(
            //     $this->getParameter("generator_directory"),
            //     "{$fields[ThemeGeneratorEnum::THEMES_NAME]}.zip",
            //     "{$this->getParameter("generator_results_directory")}/themes"
            // );
            // if(is_string($response)) {
            //     throw new \Exception($response);
            // }

            // $this->themeGeneratorManager->generateZipArchive($this->getParameter("generator_results_directory"), $fields[ThemeGeneratorEnum::THEMES_NAME]);
            // if(!file_exists("{$this->getParameter("generator_results_directory")}/{$fields[ThemeGeneratorEnum::THEMES_NAME]}.zip")) {
            //     throw new \Exception("Le fichier '{$fields[ThemeGeneratorEnum::THEMES_NAME]}.zip' est introuvable dans le dossier de destination.");
            // }
        } catch(\Exception $e) {
            $code = $e->getCode();

            return $this->json([
                "message" => $e->getMessage()
            ], isset(Response::$statusTexts[$code]) && $code != Response::HTTP_OK ? $code : Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        // Send results to client
        return $this->file(
            "{$this->getParameter("generator_results_directory")}/{$fields[ThemeGeneratorEnum::THEMES_NAME]}.zip",
            $fields[ThemeGeneratorEnum::THEMES_NAME]
        );
    }
}
