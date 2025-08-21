<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

class JsonDataLoader implements DataLoaderInterface
{
    public function load(string $filePath): array
    {
        if (!file_exists($filePath)) {
            throw new \RuntimeException("Data file not found: {$filePath}");
        }

        $jsonContent = file_get_contents($filePath);
        if ($jsonContent === false) {
            throw new \RuntimeException("Could not read data file: {$filePath}");
        }

        $data = json_decode($jsonContent, true, 512, JSON_THROW_ON_ERROR);
        
        if (!is_array($data)) {
            throw new \RuntimeException("Invalid data format in file: {$filePath}");
        }

        return $data;
    }
}
