<?php

namespace GitFullStacker\ExcelParser\Contracts;

interface ExcelParserInterface
{
    public function load(string $filePath, ?string $worksheetName = null): self;
    public function setWorksheet(?string $name = null): self;
    public function parseWithHeaders(int $headerRow = 1): array;
    public function parse(int $startRow = 1): array;
    public function getSheetNames(): array;
    public function getRowCount(): int;
    public function getColumnCount(): int;

    // Optional: Add these if you want them in the interface
    public function getSpreadsheet(): ?\PhpOffice\PhpSpreadsheet\Spreadsheet;
    public function getWorksheet(): ?\PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
    public function getHeaders(): array;
    public function getRawData(): array;
}
