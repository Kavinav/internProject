<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Excel Data - {{ $product->csv_name }}</title>
    <style>
        body {
            font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: #f3f4f6;
        }
        .container { 
            max-width: 1600px; 
            margin: 0 auto; 
            background: white; 
            padding: 30px; 
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            position: relative;
        }
        h2 {
            margin: 0 0 10px 0;
            color: #111827;
            padding-right: 180px;
        }
        .header-actions {
            position: absolute;
            top: 30px;
            right: 30px;
            display: flex;
            gap: 10px;
        }
        .download-all-dups, .download-highlighted {
            padding: 8px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s ease;
        }
        .download-all-dups {
            background: linear-gradient(135deg, #8b5cf6, #7c3aed);
            color: white;
            box-shadow: 0 2px 8px rgba(139,92,246,0.3);
        }
        .download-all-dups:hover {
            background: linear-gradient(135deg, #7c3aed, #6d28d9);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(139,92,246,0.4);
            color: white;
        }
        .download-highlighted {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            box-shadow: 0 2px 8px rgba(16,185,129,0.3);
            font-size: 11px;
        }
        .download-highlighted:hover {
            background: linear-gradient(135deg, #059669, #047857);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(16,185,129,0.4);
            color: white;
        }
        .stats {
            display: flex;
            gap: 20px;
            margin: 20px 0;
            padding: 15px;
            background: #f9fafb;
            border-radius: 8px;
        }
        .stat-item {
            font-size: 14px;
        }
        .stat-label {
            font-weight: 600;
            color: #6b7280;
        }
        .stat-value {
            color: #111827;
            font-weight: 700;
        }
        .duplicate-badge {
            background: #fecaca;
            color: #991b1b;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            margin-left: 8px;
            text-decoration: none;
            display: inline-block;
        }
        .duplicate-badge:hover {
            background: #dc2626;
            color: white;
        }
        table { 
            border-collapse: collapse; 
            width: 100%; 
            margin-top: 20px; 
        }
        th, td { 
            border: 1px solid #e5e7eb; 
            padding: 10px 12px; 
            font-size: 13px; 
            text-align: left; 
        }
        thead th { 
            background: #111827; 
            color: #f9fafb; 
            font-weight: 600; 
            position: sticky;
            top: 0;
        }
        tbody tr:nth-child(even) { 
            background: #f9fafb; 
        }
        tbody tr:hover { 
            background: #e5e7eb; 
        }
        .duplicate-row {
            background: #fee2e2 !important;
            border-left: 4px solid #dc2626;
        }
        .duplicate-row:hover {
            background: #fecaca !important;
        }
        .nic-cell {
            font-weight: 600;
        }
        .nic-old-format {
            color: #d97706;
            font-weight: 700;
        }
        .nic-converted {
            color: #0891b2;
            font-size: 11px;
            display: block;
            margin-top: 4px;
            font-weight: 600;
        }
        .file-location {
            font-size: 12px;
            line-height: 1.3;
        }
        .current-file {
            background: #dbeafe;
            color: #1e40af;
            padding: 4px 8px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 12px;
            display: inline-block;
        }
        .duplicate-location {
            background: #fef3c7;
            color: #92400e;
            padding: 3px 6px;
            border-radius: 4px;
            font-size: 11px;
            margin-left: 6px;
            display: inline-block;
        }
        .row-badge {
            background: #e0e7ff;
            color: #3730a3;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: 700;
            font-family: monospace;
            display: inline-block;
            margin-left: 4px;
        }
        .back-btn {
            display: inline-block;
            background: #3b82f6;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            margin-top: 30px;
            font-weight: 600;
        }
        .back-btn:hover {
            background: #2563eb;
        }
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin: 20px 0;
            font-weight: 600;
        }
        .alert-warning {
            background: #fef3c7;
            color: #92400e;
            border-left: 4px solid #f59e0b;
        }
        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border-left: 4px solid #10b981;
        }
    </style>
</head>
<body>
<div class="container">
    @php
        $allBeneficiaries = \App\Models\ExcelSchema::with('upload.project')->get();
        $convertedNicMap = [];
        $nicMap = [];
        $duplicateNics = [];
        $nicToUploads = [];
        $nicToRows = [];

        foreach ($allBeneficiaries as $b) {
            $nic = trim($b->id_number ?? '');
            $converted = null;

            if (preg_match('/^(\d{2})(\d{3})(\d{4})[VXvx]$/i', $nic, $matches)) {
                $converted = '19' . $matches[1] . $matches[2] . '0' . $matches[3];
            }

            $nicMap[$nic][] = $b->id;
            if ($converted) {
                $nicMap[$converted][] = $b->id;
                $convertedNicMap[$b->id] = $converted;
            }

            $nicToUploads[$nic][$b->csv_upload_id] = $b->upload->project->name ?? 'Unknown';
            $nicToRows[$nic][$b->csv_upload_id][] = $b->ser_no;
        }

        foreach ($nicMap as $nic => $ids) {
            if (count($ids) > 1) {
                $duplicateNics[$nic] = true;
            }
        }

        $duplicateCountInUpload = 0;
        foreach ($rows as $row) { 
            $nic = trim($row->id_number ?? '');
            $converted = $convertedNicMap[$row->id] ?? null;
            if (isset($duplicateNics[$nic]) || ($converted && isset($duplicateNics[$converted]))) {
                $duplicateCountInUpload++;
            }
        }
    @endphp

    <h2>Excel Data: {{ $product->project->name ?? $product->csv_name }}</h2>

    @if ($duplicateCountInUpload > 0)
    <div class="header-actions">
        <a href="{{ route('product.download-all-duplicates', ['product' => $product->id]) }}" 
           class="download-all-dups"
           title="Download Excel with all {{ $duplicateCountInUpload }} duplicate rows">
           📥 Download {{ $duplicateCountInUpload }} Duplicates
        </a>
        <a href="{{ route('product.download-highlighted', ['product' => $product->id]) }}" 
           class="download-highlighted"
           title="Download full Excel with duplicates highlighted">
           Download Full
        </a>
    </div>
    @endif

    <div class="stats">
        <div class="stat-item">
            <span class="stat-label">Total Rows:</span>
            <span class="stat-value">{{ $product->row_count }}</span>
        </div>
        <div class="stat-item">
            <span class="stat-label">Duplicate NICs:</span>
            <span class="stat-value" style="color: {{ $duplicateCountInUpload > 0 ? '#dc2626' : '#059669' }};">
                {{ $duplicateCountInUpload }}
            </span>
        </div>
    </div>

    @if ($duplicateCountInUpload > 0)
        <div class="alert alert-warning">
            ⚠️ <strong>{{ $duplicateCountInUpload }} duplicate NIC(s)</strong> found in this upload. Click download buttons above 👆
        </div>
    @else
        <div class="alert alert-success">
            ✓ No duplicate NICs detected in this upload.
        </div>
    @endif

    @if ($rows->isEmpty())
        <p style="padding: 20px; text-align: center; color: #6b7280;">
            No data found for this upload.
        </p>
    @else
        <table>
            <thead>
            <tr>
                <th>Ser. No</th>
                <th>ID Number (NIC)</th>
                <th>Location</th>
                <th>Name</th>
                <th>Address</th>
                <th>District</th>
                <th>DND</th>
                <th>GND</th>
            </tr>
            </thead>
            <tbody>
            @foreach($rows as $row) 
                @php
                    $nic = trim($row->id_number ?? '');
                    $converted = $convertedNicMap[$row->id] ?? null; 
                    $isDuplicate = isset($duplicateNics[$nic]) || ($converted && isset($duplicateNics[$converted]));
                    $isOldFormat = preg_match('/^(\d{9})[VXvx]$/i', $nic);
                    $currentUploadId = $row->csv_upload_id;
                    $currentProjectName = $row->upload->project->name ?? $row->upload->csv_name ?? 'Unknown';
                    $otherUploads = [];
                    $currentRowNumbers = isset($nicToRows[$nic][$currentUploadId]) ? $nicToRows[$nic][$currentUploadId] : [];
                    if (isset($nicToUploads[$nic])) {
                        foreach($nicToUploads[$nic] as $uploadId => $projectName) {
                            if ($uploadId != $currentUploadId) {
                                $otherUploads[] = $projectName;
                            }
                        }
                    }
                @endphp
                <tr class="{{ $isDuplicate ? 'duplicate-row' : '' }}">
                    <td>{{ $row->ser_no ?? '-' }}</td>
                    <td class="nic-cell">
                        @if ($isOldFormat)
                            <span class="nic-old-format">{{ $nic }}</span>
                            @if ($isDuplicate)
                                <a href="{{ route('product.nic-duplicates', ['nic' => $nic]) }}" class="duplicate-badge">
                                    DUPLICATE
                                </a>
                            @endif
                            @if ($converted)
                                <span class="nic-converted">→ New format: {{ $converted }}</span>
                            @endif
                        @else
                            <span>{{ $nic ?: '-' }}</span>
                            @if ($isDuplicate)
                                <a href="{{ route('product.nic-duplicates', ['nic' => $nic]) }}" class="duplicate-badge">
                                    DUPLICATE
                                </a>
                            @endif
                        @endif
                    </td>
                    <td class="file-location">
                        <div>
                            <span class="current-file">📁 {{ $currentProjectName }}</span>
                            @if(!empty($currentRowNumbers))
                                @foreach(array_slice($currentRowNumbers, 0, 2) as $rowNum)
                                    <span class="row-badge">R{{ $rowNum }}</span>
                                @endforeach
                                @if(count($currentRowNumbers) > 2)
                                    <span class="row-badge">+{{ count($currentRowNumbers) - 2 }} more</span>
                                @endif
                            @endif
                        </div>
                        @if($isDuplicate && !empty($otherUploads))
                            <div style="margin-top: 3px;">
                                🔍 Also in: 
                                @foreach(array_slice($otherUploads, 0, 2) as $otherProject)
                                    <span class="duplicate-location">{{ $otherProject }}</span>
                                @endforeach
                                @if(count($otherUploads) > 2)
                                    <span class="duplicate-location">+{{ count($otherUploads) - 2 }} more</span>
                                @endif
                            </div>
                        @endif
                    </td>
                    <td>{{ $row->name ?? '-' }}</td>
                    <td>{{ $row->address ?? '-' }}</td>
                    <td>{{ $row->district ?? '-' }}</td>
                    <td>{{ $row->dnd ?? '-' }}</td>
                    <td>{{ $row->gnd ?? '-' }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif

    <a href="{{ route('product.create') }}" class="back-btn">
        ← Back to List
    </a>
</div>
</body>
</html>