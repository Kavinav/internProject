<?php

namespace App\Exports;

use App\Models\ExcelSchema;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Contracts\Queue\ShouldQueue;

class ProductDuplicatesExport implements FromCollection, WithHeadings, ShouldQueue
{
    protected $productId;

    public function __construct($productId)
    {
        $this->productId = $productId;
    }

    public function collection()
    {
        $nicMap = [];
        $nicToUploads = [];
        
        ExcelSchema::select('id_number', 'csv_upload_id', 'ser_no')
            ->with(['upload.project' => function($q) {
                $q->select('id', 'name');
            }])
            ->chunk(1000, function ($beneficiaries) use (&$nicMap, &$nicToUploads) {
                foreach ($beneficiaries as $b) {
                    $nic = trim($b->id_number ?? '');
                    if (preg_match('/^(\d{2})(\d{3})(\d{4})[VXvx]$/i', $nic, $matches)) {
                        $converted = '19' . $matches[1] . $matches[2] . '0' . $matches[3];
                        $nicMap[$converted][$b->csv_upload_id][] = $b->ser_no;
                        $nicToUploads[$converted][$b->csv_upload_id] = $b->upload->project->name ?? 'Unknown';
                    }
                    $nicMap[$nic][$b->csv_upload_id][] = $b->ser_no;
                    $nicToUploads[$nic][$b->csv_upload_id] = $b->upload->project->name ?? 'Unknown';
                }
            });

        $duplicateRows = collect();
        
        ExcelSchema::with(['upload.project' => function($q) {
            $q->select('id', 'name');
        }])
            ->where('csv_upload_id', $this->productId)
            ->chunk(500, function ($rows) use ($nicMap, $nicToUploads, &$duplicateRows) {
                foreach ($rows as $row) {
                    $nic = trim($row->id_number ?? '');
                    $isDuplicate = isset($nicMap[$nic]) && (
                        count($nicMap[$nic][$row->csv_upload_id] ?? []) > 1 ||
                        array_sum(array_map('count', $nicMap[$nic])) > 1
                    );
                    
                    if (preg_match('/^(\d{2})(\d{3})(\d{4})[VXvx]$/i', $nic, $matches)) {
                        $converted = '19' . $matches[1] . $matches[2] . '0' . $matches[3];
                        $isDuplicate = $isDuplicate || (isset($nicMap[$converted]) && (
                            count($nicMap[$converted][$row->csv_upload_id] ?? []) > 1 ||
                            array_sum(array_map('count', $nicMap[$converted])) > 1
                        ));
                    }
                    
                    if ($isDuplicate) {
                        $currentUploadId = $row->csv_upload_id;
                        $currentProjectName = $row->upload->project->name ?? 'Unknown';
                        $currentRowNumbers = $nicMap[$nic][$currentUploadId] ?? [];
                        $otherUploads = [];
                        
                        foreach ($nicToUploads[$nic] ?? [] as $uploadId => $projectName) {
                            if ($uploadId != $currentUploadId) {
                                $otherUploads[] = $projectName;
                            }
                        }
                        
                        $rowInfo = count($currentRowNumbers) > 0 
                            ? implode(', ', array_slice($currentRowNumbers, 0, 2)) 
                            : '';
                        if (count($currentRowNumbers) > 2) {
                            $rowInfo .= ' +' . (count($currentRowNumbers) - 2) . ' more';
                        }
                        
                        $otherInfo = count($otherUploads) > 0 
                            ? implode(', ', array_slice(array_unique($otherUploads), 0, 2))
                            : '';
                        if (count($otherUploads) > 2) {
                            $otherInfo .= ' +' . (count(array_unique($otherUploads)) - 2) . ' more';
                        }
                        
                        $location = $currentProjectName;
                        if ($rowInfo) $location .= "\nRows: " . $rowInfo;
                        if ($otherInfo) $location .= "\nAlso in: " . $otherInfo;
                        
                        $duplicateRows->push([
                            $row->ser_no ?? '-',
                            $nic ?: '-',
                            $location,
                            $row->name ?? '-',
                            $row->address ?? '-',
                            $row->district ?? '-',
                            $row->dnd ?? '-',
                            $row->gnd ?? '-',
                        ]);
                    }
                }
            });

        return $duplicateRows;
    }

    public function headings(): array
    {
        return [
            'Ser. No',
            'ID Number (NIC)',
            'Location',
            'Name',
            'Address',
            'District',
            'DND',
            'GND',
        ];
    }
}