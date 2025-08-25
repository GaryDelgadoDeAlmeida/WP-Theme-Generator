<?php

namespace App\Manager;

use Symfony\Component\HttpKernel\KernelInterface;

class FileManager {

    private KernelInterface $kernel;

    function __construct(KernelInterface $kernel) {
        $this->kernel = $kernel;
    }

    /**
     * Generate File
     *
     * @param string $directory
     * @param string $fileName
     * @param string $fileContent
     * @return string|array
     */
    public function generateFile(string $directory, string $fileName, string $fileContent = "") {
        // Create repos if don't exist
        if(!file_exists("{$this->kernel->getProjectDir()}/{$directory}")) {
            mkdir("{$this->kernel->getProjectDir()}/{$directory}", 0777, true);
        }

        // Remove file if already exist
        if(file_exists("{$this->kernel->getProjectDir()}/{$directory}/{$fileName}")){
            unlink("{$this->kernel->getProjectDir()}/{$directory}/{$fileName}");
        }

        try {
            $file = fopen("{$this->kernel->getProjectDir()}/{$directory}/{$fileName}", "w");
            fwrite($file, $fileContent);
            fclose($file);

            if(!file_exists("{$this->kernel->getProjectDir()}/{$directory}/{$fileName}")) {
                throw new \Exception("An error has been encountered with the file");
            }
        } catch(\Exception $e) {
            return [
                "error" => $e->getCode(),
                "message" => $e->getMessage()
            ];
        }

        return "{$this->kernel->getProjectDir()}/{$directory}/{$fileName}";
    }
}
