<?php

namespace App\Exports;

use App\Models\ExcelSchema;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ProductExport implements FromCollection, WithHeadings
{
    protected $product;

    public function __construct($product)
    {
        $this->product = $product;
    }

    public function collection()
    {
        return ExcelSchema::where('csv_upload_id', $this->product->id)
                         ->select(['ser_no', 'id_number', 'name', 'address', 'district', 'dnd', 'gnd'])
                         ->get();
    }

    public function headings(): array
    {
        return ['Ser. No', 'ID Number', 'Name', 'Address', 'District', 'DND', 'GND'];
    }
}