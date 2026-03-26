<?php

namespace App\Exports;

use App\Models\ExcelSchema;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use Illuminate\Support\Facades\Cache;

class ProductHighlightedExport implements FromQuery, WithHeadings, WithMapping, WithChunkReading, WithStrictNullComparison
{
    protected $productId;

    public function __construct($productId)
    {
        $this->productId = $productId;
    }

    public function query()
    {
        $cacheKey = 'duplicates_' . $this->productId;
        $duplicateNics = Cache::get($cacheKey);

        if (!$duplicateNics) {
            $nicMap = [];
            
            ExcelSchema::select('id_number')
                ->chunk(1000, function ($rows) use (&$nicMap) {
                    foreach ($rows as $row) {
                        $nic = trim($row->id_number ?? '');
                        if (preg_match('/^(\d{2})(\d{3})(\d{4})[VXvx]$/i', $nic, $matches)) {
                            $converted = '19' . $matches[1] . $matches[2] . '0' . $matches[3];
                            $nicMap[$converted][] = 1;
                        }
                        $nicMap[$nic][] = 1;
                    }
                });

            $duplicateNics = [];
            foreach ($nicMap as $nic => $count) {
                if (count($count) > 1) {
                    $duplicateNics[$nic] = true;
                }
            }

            Cache::put($cacheKey, $duplicateNics, 3600);
        }

        return ExcelSchema::select('id', 'ser_no', 'id_number', 'name', 'address', 'district', 'dnd', 'gnd', 'csv_upload_id')
            ->where('csv_upload_id', $this->productId);
    }

    public function map($row): array
    {
        $nic = trim($row->id_number ?? '');
        $isDuplicate = Cache::get('duplicates_' . $this->productId)[$nic] ?? false;
        
        if (preg_match('/^(\d{2})(\d{3})(\d{4})[VXvx]$/i', $nic, $matches)) {
            $converted = '19' . $matches[1] . $matches[2] . '0' . $matches[3];
            $isDuplicate = $isDuplicate || (Cache::get('duplicates_' . $this->productId)[$converted] ?? false);
        }

        $projectName = ExcelSchema::where('csv_upload_id', $row->csv_upload_id)
            ->with('upload.project:id,name')
            ->first()
            ->upload->project->name ?? 'Unknown';

        return [
            $isDuplicate ? 1 : 0,
            $row->ser_no ?? '-',
            $nic ?: '-',
            $projectName,
            $row->name ?? '-',
            $row->address ?? '-',
            $row->district ?? '-',
            $row->dnd ?? '-',
            $row->gnd ?? '-',
        ];
    }

    public function headings(): array
    {
        return ['', 'Ser. No', 'ID Number (NIC)', 'Location', 'Name', 'Address', 'District', 'DND', 'GND'];
    }

    public function chunkSize(): int
    {
        return 500;
    }
}