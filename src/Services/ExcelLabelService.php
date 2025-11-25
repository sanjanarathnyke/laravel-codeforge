<?php

namespace VertexCore\BarcodeCsvLabels\Services;

use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\ToArray;

class ExcelLabelService
{
    // read Excel and return array of names
    public function extractNamesFromExcel(string $path): array
    {
        $names = [];
        if (!file_exists($path) || !is_readable($path)) {
            return $names;
        }

        // Use Maatwebsite Excel to read the file
        // We'll use a simple anonymous class or just import directly if possible, 
        // but ToArray is easiest for quick extraction.
        $data = Excel::toArray(new class implements ToArray {
            public function array(array $array)
            {
                return $array;
            }
        }, $path);

        if (empty($data) || empty($data[0])) {
            return $names;
        }

        // $data[0] is the first sheet
        $sheet = $data[0];
        $headers = [];

        foreach ($sheet as $index => $row) {
            if (empty($row)) {
                continue;
            }

            // On first row: treat as header
            if ($index === 0) {
                $headers = array_map(function ($h) {
                    return strtolower(trim((string)$h));
                }, $row);

                // If there's no name header, we'll try to fallback
                $nameIndex = array_search('name', $headers);
                if ($nameIndex === false) {
                    // no header 'name' — treat first column as name
                    $nameIndex = 0;
                }
                continue;
            }

            // if header was set, determine index for name again
            if (empty($headers)) {
                $nameIndex = 0;
            } else {
                $nameIndex = array_search('name', $headers);
                if ($nameIndex === false) {
                    $nameIndex = 0;
                }
            }

            $name = $row[$nameIndex] ?? null;
            if ($name) {
                // Check for 'qty' header to allow repeated labels when qty >1:
                $qty = 1;
                $qtyIndex = array_search('qty', $headers);
                if ($qtyIndex !== false) {
                    $rawQty = $row[$qtyIndex] ?? '';
                    if (is_numeric($rawQty) && (int)$rawQty > 0) {
                        $qty = (int)$rawQty;
                    }
                }

                // push name $qty times
                for ($i = 0; $i < $qty; $i++) {
                    $names[] = $name;
                }
            }
        }

        return $names;
    }

    // generate base64 PNGs for names
    public function generateBarcodesForNames(array $names): array
    {
        $generator = new \Picqer\Barcode\BarcodeGeneratorPNG();
        $type = $generator::TYPE_CODE_128; // Default type

        $labels = [];
        foreach ($names as $index => $name) {
            // generate barcode PNG (binary data)
            $barcodeData = $generator->getBarcode($name, $type);

            // Convert to base64
            $img = base64_encode($barcodeData);

            $labels[] = [
                'name' => $name,
                'barcode_base64' => $img,
            ];
        }
        return $labels;
    }
}
