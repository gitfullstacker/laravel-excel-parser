<?php

namespace GitFullStacker\ExcelParser\Contracts;

interface ExcelParserInterface
{
    public static function load(string $filePath, ?string $worksheetName = null): self;
    public static function setWorksheet(?string $name = null): self;
    public static function parseWithHeaders(int $headerRow = 1): array;
    public static function parse(int $startRow = 1): array;
    public static function getSheetNames(): array;
    public static function getRowCount(): int;
    public static function getColumnCount(): int;
}
