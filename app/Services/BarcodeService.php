<?php

namespace App\Services;

use Zend\Barcode\Barcode;

class BarcodeService
{
    public function generateBarcode($data, $format = 'code128')
    {
        // Generate a barcode with the specified data and format
        $barcodeOptions = ['text' => $data];
        $rendererOptions = ['imageType' => 'png'];

        // Render barcode as an image
        $image = Barcode::render($format, 'image', $barcodeOptions, $rendererOptions);

        return $image;
    }

    public function printMultipleBarcodes(array $dataList, $format = 'code128')
    {
        $barcodes = [];

        foreach ($dataList as $data) {
            $barcodes[] = $this->generateBarcode($data, $format);
        }

        return $barcodes;
    }
}
