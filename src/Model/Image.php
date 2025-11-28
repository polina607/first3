<?php

namespace App\Model;

class Image
{
    private int $id;
    private string $filePath;
    private string $urlPath;

    public function __construct(int $id, string $filePath, string $urlPath)
    {
        $this->id = $id;
        $this->filePath = $filePath;
        $this->urlPath = $urlPath;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getFilePath(): string
    {
        return $this->filePath;
    }

    public function getUrlPath(): string
    {
        return $this->urlPath;
    }
}