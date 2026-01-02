<?php

namespace GitFullStacker\ExcelParser;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \GitFullStacker\ExcelParser\ExcelParser load(string $filePath, string|null $worksheetName = null)
 * @method static \GitFullStacker\ExcelParser\ExcelParser setWorksheet(string|null $name = null)
 * @method static array parseWithHeaders(int $headerRow = 1)
 * @method static array parse(int $startRow = 1)
 * @method static array getSheetNames()
 * @method static int getRowCount()
 * @method static int getColumnCount()
 * @method static \PhpOffice\PhpSpreadsheet\Spreadsheet|null getSpreadsheet()
 * @method static \PhpOffice\PhpSpreadsheet\Worksheet\Worksheet|null getWorksheet()
 * @method static array getHeaders()
 * @method static array getRawData()
 */
class ExcelParserFacade extends Facade
{
    protected static function getFacadeAccessor()
    {
        return Contracts\ExcelParserInterface::class;
    }
}
