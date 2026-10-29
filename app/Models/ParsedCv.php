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
        'application_id',
        'raw_text',
        'parsed_json',
        'embedding',
    ];

    protected $casts = [
        'parsed_json' => 'array',
        'embedding' => 'array',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(JobApplication::class, 'application_id');
    }
}