<?php
/**
 * SimpleXLSX - Simple Excel reader for XLSX files
 * Lightweight XLSX parser for PHP
 */

class SimpleXLSX {
    private $sheets = [];
    private $sheetNames = [];
    private $currentSheet = 0;
    
    public static function parse($filename) {
        $xlsx = new self($filename);
        return $xlsx;
    }
    
    public function __construct($filename) {
        if (!file_exists($filename)) {
            throw new Exception('File not found: ' . $filename);
        }
        
        $this->parseXlsx($filename);
    }
    
    private function parseXlsx($filename) {
        // Create ZIP archive
        $zip = new ZipArchive();
        $result = $zip->open($filename);
        
        if ($result !== true) {
            throw new Exception('Failed to open XLSX file: ' . $result);
        }
        
        // Read shared strings
        $sharedStrings = [];
        if ($zip->locateName('xl/sharedStrings.xml') !== false) {
            $sharedStringsXml = $zip->getFromName('xl/sharedStrings.xml');
            $sharedStrings = $this->parseSharedStrings($sharedStringsXml);
        }
        
        // Read workbook to get sheet names
        if ($zip->locateName('xl/workbook.xml') !== false) {
            $workbookXml = $zip->getFromName('xl/workbook.xml');
            $this->sheetNames = $this->parseSheetNames($workbookXml);
        }
        
        // Read each sheet
        for ($i = 0; $i < count($this->sheetNames); $i++) {
            $sheetPath = 'xl/worksheets/sheet' . ($i + 1) . '.xml';
            if ($zip->locateName($sheetPath) !== false) {
                $sheetXml = $zip->getFromName($sheetPath);
                $this->sheets[$i] = $this->parseSheet($sheetXml, $sharedStrings);
            }
        }
        
        $zip->close();
    }
    
    private function parseSharedStrings($xml) {
        $strings = [];
        $xml = simplexml_load_string($xml);
        
        if ($xml && isset($xml->si)) {
            foreach ($xml->si as $si) {
                $text = '';
                if (isset($si->t)) {
                    $text = (string)$si->t;
                } elseif (isset($si->r)) {
                    foreach ($si->r as $r) {
                        if (isset($r->t)) {
                            $text .= (string)$r->t;
                        }
                    }
                }
                $strings[] = $text;
            }
        }
        
        return $strings;
    }
    
    private function parseSheetNames($xml) {
        $names = [];
        $xml = simplexml_load_string($xml);
        
        if ($xml && isset($xml->sheets)) {
            foreach ($xml->sheets->sheet as $sheet) {
                $attributes = $sheet->attributes();
                if (isset($attributes['name'])) {
                    $names[] = (string)$attributes['name'];
                }
            }
        }
        
        return $names;
    }
    
    private function parseSheet($xml, $sharedStrings) {
        $rows = [];
        $xml = simplexml_load_string($xml);
        
        if ($xml && isset($xml->sheetData)) {
            foreach ($xml->sheetData->row as $row) {
                $rowData = [];
                $attributes = $row->attributes();
                $rowNum = isset($attributes['r']) ? (int)$attributes['r'] : count($rows) + 1;
                
                foreach ($row->c as $cell) {
                    $cellAttributes = $cell->attributes();
                    $cellRef = (string)$cellAttributes['r'];
                    $cellType = isset($cellAttributes['t']) ? (string)$cellAttributes['t'] : 'n';
                    
                    $value = '';
                    if (isset($cell->v)) {
                        $cellValue = (string)$cell->v;
                        
                        if ($cellType === 's') {
                            // Shared string
                            $index = (int)$cellValue;
                            if (isset($sharedStrings[$index])) {
                                $value = $sharedStrings[$index];
                            }
                        } elseif ($cellType === 'str') {
                            // String
                            $value = $cellValue;
                        } elseif ($cellType === 'n') {
                            // Number
                            $value = is_numeric($cellValue) ? $cellValue : $cellValue;
                        } else {
                            // Default
                            $value = $cellValue;
                        }
                    }
                    
                    $rowData[] = $value;
                }
                
                // Ensure row has at least one column
                if (!empty($rowData)) {
                    $rows[] = $rowData;
                }
            }
        }
        
        return $rows;
    }
    
    public function rows($sheetIndex = 0) {
        if (!isset($this->sheets[$sheetIndex])) {
            throw new Exception('Sheet not found: ' . $sheetIndex);
        }
        
        return $this->sheets[$sheetIndex];
    }
    
    public function sheetNames() {
        return $this->sheetNames;
    }
    
    public function sheetCount() {
        return count($this->sheets);
    }
}
?>
