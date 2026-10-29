<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ParsedCv extends Model
{
    use HasFactory;

    protected $table = 'parsed_cvs';

    protected $fillable = [
        'job_application_id',
        'raw_text',
        'extracted_data',
        'parsing_status',
        'embedding',
    ];

    protected $casts = [
        'extracted_data' => 'array', // Do NOT cast 'embedding' to 'array'
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(JobApplication::class, 'job_application_id');
    }
}