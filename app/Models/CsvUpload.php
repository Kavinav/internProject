<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CsvUpload extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'csv_name',
        'row_count',
        'file_path'
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function rows()
    {
        return $this->hasMany(ExcelSchema::class, 'csv_upload_id');
    }
}
