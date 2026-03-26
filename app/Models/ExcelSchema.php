<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExcelSchema extends Model
{
    protected $fillable = [
        'csv_upload_id',
        'ser_no',
        'id_number',
        'name',
        'address',
        'district',
        'dnd',
        'gnd',
    ];

    public function upload()
    {
        return $this->belongsTo(CsvUpload::class, 'csv_upload_id');
    }
}
