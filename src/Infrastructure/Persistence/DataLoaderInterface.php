<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

interface DataLoaderInterface
{
    /**
     * @return array<string, mixed>
     */
    public function load(string $filePath): array;
}