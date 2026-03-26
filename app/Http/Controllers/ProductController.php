<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CsvUpload;
use App\Models\ExcelSchema; 
use App\Models\Project;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use App\Exports\ProductExport;
use App\Exports\ProductDuplicatesExport;
use App\Exports\ProductHighlightedExport;

class ProductController extends Controller
{
    public function index()
    {
        $products = CsvUpload::with('project')->latest()->get();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        $products = CsvUpload::with('project')->latest()->get();
        $projects = Project::orderBy('name')->get();

        $allBeneficiaries = ExcelSchema::all();

        return view('products.create', compact('products', 'projects', 'allBeneficiaries'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'xlsx_file'  => 'required|file|mimes:xlsx,xls|max:5120',
        ]);

        $project = Project::findOrFail($request->project_id);
        $file    = $request->file('xlsx_file');

        $sheets = Excel::toArray([], $file);
        $sheet0 = $sheets[0] ?? [];

        if (empty($sheet0)) {
            return back()->withErrors(['xlsx_file' => 'Excel file is empty.']);
        }

        $totalRows = count($sheet0);
        $rowCount  = max($totalRows - 1, 0); 

        DB::beginTransaction();

        try {
            $upload = CsvUpload::create([
                'project_id' => $project->id,
                'csv_name'   => $project->name,
                'row_count'  => $rowCount,
            ]);

            foreach (array_slice($sheet0, 1) as $row) {
                $serNo    = isset($row[0]) ? trim((string) $row[0]) : null;
                $nic      = isset($row[1]) ? trim((string) $row[1]) : null;
                $name     = isset($row[2]) ? trim((string) $row[2]) : null;
                $address  = isset($row[3]) ? trim((string) $row[3]) : null;
                $district = isset($row[4]) ? trim((string) $row[4]) : null;
                $dnd      = isset($row[5]) ? trim((string) $row[5]) : null;
                $gnd      = isset($row[6]) ? trim((string) $row[6]) : null;

                if (
                    $serNo === '' && $nic === '' && $name === '' &&
                    $address === '' && $district === '' &&
                    $dnd === '' && $gnd === ''
                ) {
                    continue;
                }

                ExcelSchema::create([
                    'csv_upload_id' => $upload->id,
                    'ser_no'        => $serNo !== '' ? (int) $serNo : null,
                    'id_number'     => $nic,
                    'name'          => $name,
                    'address'       => $address,
                    'district'      => $district,
                    'dnd'           => $dnd,
                    'gnd'           => $gnd,
                ]);
            }

            DB::commit();

            return redirect()
                ->route('product.create')
                ->with('success', 'Excel uploaded and saved as table rows.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()
                ->withErrors(['xlsx_file' => 'Failed to import Excel: '.$e->getMessage()])
                ->withInput();
        }
    }

    public function edit(CsvUpload $product)
    {
        $projects = Project::orderBy('name')->get();
        return view('products.edit', compact('product', 'projects'));
    }

    public function update(Request $request, CsvUpload $product)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'xlsx_file'  => 'nullable|file|mimes:xlsx,xls|max:5120',
        ]);

        $project = Project::findOrFail($request->project_id);

        $rowCount = $product->row_count;

        if ($request->hasFile('xlsx_file')) {
            $file = $request->file('xlsx_file');
            $sheets = Excel::toArray([], $file);
            $sheet0 = $sheets[0] ?? [];
            $totalRows = count($sheet0);
            $rowCount = max($totalRows - 1, 0);
        }

        $product->update([
            'project_id' => $project->id,
            'csv_name'   => $project->name,
            'row_count'  => $rowCount,
        ]);

        return redirect()->route('product.create')->with('success', 'Excel updated successfully!');
    }

    public function destroy(CsvUpload $product)
    {
        $product->delete();
        return redirect()->route('product.create')->with('success', 'Record deleted successfully!');
    }

    public function download(CsvUpload $product)
    {
        $filename = ($product->csv_name ?? 'upload-' . $product->id) . '.xlsx';
        
        return Excel::download(new ProductExport($product), $filename, 'Xlsx');
    }

    public function showNicDuplicates(string $nic)
    {
        $canonical = function (?string $value): ?string {
            $value = trim($value ?? '');
            if ($value === '') return null;

            if (preg_match('/^(\d{2})(\d{3})(\d{4})[VXvx]$/', $value, $m)) {
                return '19' . $m[1] . $m[2] . '0' . $m[3];
            }

            if (preg_match('/^\d{12}$/', $value)) {
                return $value;
            }

            return $value;
        };

        $clickedCanonical = $canonical($nic);

        $allRows = ExcelSchema::with(['upload.project'])->get();

        $matchingRows = $allRows->filter(function ($row) use ($canonical, $clickedCanonical) {
            return $canonical($row->id_number) === $clickedCanonical;
        });

        return view('products.nic-duplicates', [
            'clickedNic'      => $nic,
            'canonicalNic'    => $clickedCanonical,
            'rows'            => $matchingRows,
        ]);
    }

    public function downloadAllDuplicates(CsvUpload $product)
    {
        $csvName = $product->csv_name ?? $product->id;
        $filename = "duplicates-{$csvName}-" . now()->format('Y-m-d') . '.xlsx';
        
        return Excel::download(new ProductDuplicatesExport($product->id), $filename);
    }

    public function downloadHighlighted($id)
    {
        Cache::forget('duplicates_' . $id);
        return Excel::download(new ProductHighlightedExport($id), 'full-with-highlights.xlsx');
    }
    
    public function show(CsvUpload $product)
    {
        $product->load(['project', 'rows']); 
        $rows = $product->rows;
        
        return view('products.show', [
            'product' => $product,
            'rows'    => $rows,
        ]);
    }
}
