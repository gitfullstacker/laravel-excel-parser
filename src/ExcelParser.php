<?php

namespace GitFullStacker\ExcelParser;

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use GitFullStacker\ExcelParser\Contracts\ExcelParserInterface;
use GitFullStacker\ExcelParser\Exceptions\ExcelParserException;

class ExcelParser implements ExcelParserInterface
{
    protected $spreadsheet;
    protected $worksheet;
    protected $headers = [];
    protected $data = [];

    /**
     * Load an Excel file
     *
     * @param string $filePath
     * @param string|null $worksheetName
     * @return self
     * @throws ExcelParserException
     */
    public function load(string $filePath, ?string $worksheetName = null): self
    {
        if (!file_exists($filePath)) {
            throw new ExcelParserException("File not found: {$filePath}");
        }

        try {
            $this->spreadsheet = IOFactory::load($filePath);
            $this->setWorksheet($worksheetName);
        } catch (\Exception $e) {
            throw new ExcelParserException("Failed to load Excel file: " . $e->getMessage());
        }

        return $this;
    }

    /**
     * Set the worksheet to parse
     *
     * @param string|null $name
     * @return self
     * @throws ExcelParserException
     */
    public function setWorksheet(?string $name = null): self
    {
        if ($name) {
            $this->worksheet = $this->spreadsheet->getSheetByName($name);
            if (!$this->worksheet) {
                throw new ExcelParserException("Worksheet '{$name}' not found");
            }
        } else {
            $this->worksheet = $this->spreadsheet->getActiveSheet();
        }

        return $this;
    }

    /**
     * Parse Excel data with headers
     *
     * @param int $headerRow
     * @return array
     */
    public function parseWithHeaders(int $headerRow = 1): array
    {
        $this->extractHeaders($headerRow);
        $this->extractData($headerRow + 1);

        return $this->mapDataWithHeaders();
    }

    /**
     * Parse Excel data without headers
     *
     * @param int $startRow
     * @return array
     */
    public function parse(int $startRow = 1): array
    {
        $highestRow = $this->worksheet->getHighestRow();
        $highestColumn = $this->worksheet->getHighestColumn();
        $highestColumnIndex = Coordinate::columnIndexFromString($highestColumn);

        $data = [];

        for ($row = $startRow; $row <= $highestRow; $row++) {
            $rowData = [];
            for ($col = 1; $col <= $highestColumnIndex; $col++) {
                $cell = $this->worksheet->getCellByColumnAndRow($col, $row);
                $rowData[] = $cell->getValue();
            }
            $data[] = $rowData;
        }

        return $data;
    }

    /**
     * Extract headers from the specified row
     *
     * @param int $headerRow
     * @return void
     */
    protected function extractHeaders(int $headerRow): void
    {
        $highestColumn = $this->worksheet->getHighestColumn();
        $highestColumnIndex = Coordinate::columnIndexFromString($highestColumn);

        $this->headers = [];

        for ($col = 1; $col <= $highestColumnIndex; $col++) {
            $cell = $this->worksheet->getCellByColumnAndRow($col, $headerRow);
            $value = $cell->getValue();
            $this->headers[] = $value !== null ? (string) $value : "column_{$col}";
        }
    }

    /**
     * Extract data starting from the specified row
     *
     * @param int $startRow
     * @return void
     */
    protected function extractData(int $startRow): void
    {
        $highestRow = $this->worksheet->getHighestRow();
        $highestColumn = $this->worksheet->getHighestColumn();
        $highestColumnIndex = Coordinate::columnIndexFromString($highestColumn);

        $this->data = [];

        for ($row = $startRow; $row <= $highestRow; $row++) {
            $rowData = [];
            for ($col = 1; $col <= $highestColumnIndex; $col++) {
                $cell = $this->worksheet->getCellByColumnAndRow($col, $row);
                $rowData[] = $cell->getValue();
            }
            $this->data[] = $rowData;
        }
    }

    /**
     * Map data with headers
     *
     * @return array
     */
    protected function mapDataWithHeaders(): array
    {
        $mappedData = [];

        foreach ($this->data as $row) {
            $mappedRow = [];
            foreach ($this->headers as $index => $header) {
                $mappedRow[$header] = $row[$index] ?? null;
            }
            $mappedData[] = $mappedRow;
        }

        return $mappedData;
    }

    /**
     * Get all sheet names from the loaded file
     *
     * @return array
     */
    public function getSheetNames(): array
    {
        return $this->spreadsheet->getSheetNames();
    }

    /**
     * Get the row count of current worksheet
     *
     * @return int
     */
    public function getRowCount(): int
    {
        return $this->worksheet->getHighestRow();
    }

    /**
     * Get the column count of current worksheet
     *
     * @return int
     */
    public function getColumnCount(): int
    {
        $highestColumn = $this->worksheet->getHighestColumn();
        return Coordinate::columnIndexFromString($highestColumn);
    }

    /**
     * Get the original spreadsheet object for advanced operations
     *
     * @return \PhpOffice\PhpSpreadsheet\Spreadsheet|null
     */
    public function getSpreadsheet(): ?\PhpOffice\PhpSpreadsheet\Spreadsheet
    {
        return $this->spreadsheet;
    }

    /**
     * Get the current worksheet object
     *
     * @return \PhpOffice\PhpSpreadsheet\Worksheet\Worksheet|null
     */
    public function getWorksheet(): ?\PhpOffice\PhpSpreadsheet\Worksheet\Worksheet
    {
        return $this->worksheet;
    }

    /**
     * Get extracted headers
     *
     * @return array
     */
    public function getHeaders(): array
    {
        return $this->headers;
    }

    /**
     * Get extracted raw data
     *
     * @return array
     */
    public function getRawData(): array
    {
        return $this->data;
    }
}
