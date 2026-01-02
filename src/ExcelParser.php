<?php

namespace GitFullStacker\ExcelParser;

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use GitFullStacker\ExcelParser\Contracts\ExcelParserInterface;
use GitFullStacker\ExcelParser\Exceptions\ExcelParserException;

class ExcelParser implements ExcelParserInterface
{
    protected static $spreadsheet;
    protected static $worksheet;
    protected static $headers = [];
    protected static $data = [];

    /**
     * Load an Excel file
     */
    public static function load(string $filePath, ?string $worksheetName = null): self
    {
        if (!file_exists($filePath)) {
            throw new ExcelParserException("File not found: {$filePath}");
        }

        try {
            self::$spreadsheet = IOFactory::load($filePath);
            self::setWorksheet($worksheetName);
        } catch (\Exception $e) {
            throw new ExcelParserException("Failed to load Excel file: " . $e->getMessage());
        }

        return new self();
    }

    /**
     * Set the worksheet to parse
     */
    public static function setWorksheet(?string $name = null): self
    {
        if ($name) {
            self::$worksheet = self::$spreadsheet->getSheetByName($name);
            if (!self::$worksheet) {
                throw new ExcelParserException("Worksheet '{$name}' not found");
            }
        } else {
            self::$worksheet = self::$spreadsheet->getActiveSheet();
        }

        return new self();
    }

    /**
     * Parse Excel data with headers
     */
    public static function parseWithHeaders(int $headerRow = 1): array
    {
        self::extractHeaders($headerRow);
        self::extractData($headerRow + 1);

        return self::mapDataWithHeaders();
    }

    /**
     * Parse Excel data without headers
     */
    public static function parse(int $startRow = 1): array
    {
        $highestRow = self::$worksheet->getHighestRow();
        $highestColumn = self::$worksheet->getHighestColumn();
        $highestColumnIndex = Coordinate::columnIndexFromString($highestColumn);

        $data = [];

        for ($row = $startRow; $row <= $highestRow; $row++) {
            $rowData = [];
            for ($col = 1; $col <= $highestColumnIndex; $col++) {
                $cell = self::$worksheet->getCellByColumnAndRow($col, $row);
                $rowData[] = $cell->getValue();
            }
            $data[] = $rowData;
        }

        return $data;
    }

    /**
     * Extract headers from the specified row
     */
    protected static function extractHeaders(int $headerRow): void
    {
        $highestColumn = self::$worksheet->getHighestColumn();
        $highestColumnIndex = Coordinate::columnIndexFromString($highestColumn);

        self::$headers = [];

        for ($col = 1; $col <= $highestColumnIndex; $col++) {
            $cell = self::$worksheet->getCellByColumnAndRow($col, $headerRow);
            $value = $cell->getValue();
            self::$headers[] = $value !== null ? (string) $value : "column_{$col}";
        }
    }

    /**
     * Extract data starting from the specified row
     */
    protected static function extractData(int $startRow): void
    {
        $highestRow = self::$worksheet->getHighestRow();
        $highestColumn = self::$worksheet->getHighestColumn();
        $highestColumnIndex = Coordinate::columnIndexFromString($highestColumn);

        self::$data = [];

        for ($row = $startRow; $row <= $highestRow; $row++) {
            $rowData = [];
            for ($col = 1; $col <= $highestColumnIndex; $col++) {
                $cell = self::$worksheet->getCellByColumnAndRow($col, $row);
                $rowData[] = $cell->getValue();
            }
            self::$data[] = $rowData;
        }
    }

    /**
     * Map data with headers
     */
    protected static function mapDataWithHeaders(): array
    {
        $mappedData = [];

        foreach (self::$data as $row) {
            $mappedRow = [];
            foreach (self::$headers as $index => $header) {
                $mappedRow[$header] = $row[$index] ?? null;
            }
            $mappedData[] = $mappedRow;
        }

        return $mappedData;
    }

    /**
     * Get all sheet names from the loaded file
     */
    public static function getSheetNames(): array
    {
        return self::$spreadsheet->getSheetNames();
    }

    /**
     * Get the row count of current worksheet
     */
    public static function getRowCount(): int
    {
        return self::$worksheet->getHighestRow();
    }

    /**
     * Get the column count of current worksheet
     */
    public static function getColumnCount(): int
    {
        $highestColumn = self::$worksheet->getHighestColumn();
        return Coordinate::columnIndexFromString($highestColumn);
    }
}
