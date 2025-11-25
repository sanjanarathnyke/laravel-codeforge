<?php

namespace VertexCore\BarcodeCsvLabels\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use VertexCore\BarcodeCsvLabels\Services\ExcelLabelService;
use Illuminate\Support\Facades\Validator;

class LabelController extends Controller
{
    protected $excelService;

    public function __construct(ExcelLabelService $excelService)
    {
        $this->excelService = $excelService;
    }

    // Show the upload form
    public function showUploadForm()
    {
        return view('barcodecsvlabels::upload');
    }

    // Handle uploaded CSV
    public function handleUpload(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'csv_file' => 'required|file|mimes:xlsx,xls,csv,txt'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $file = $request->file('csv_file');

        // parse Excel and return array of names (preserving order)
        $names = $this->excelService->extractNamesFromExcel($file->getRealPath());

        // generate base64 images for each name
        $labels = $this->excelService->generateBarcodesForNames($names);

        // pass labels to printable view
        return view('barcodecsvlabels::print', [
            'labels' => $labels,
            'labelsPerRow' => config('barcode_labels.labels_per_row', 2),
            'fontSize' => config('barcode_labels.font_size_px', 12),
            'labelPadding' => config('barcode_labels.label_padding_mm', 4)
        ]);
    }
}
