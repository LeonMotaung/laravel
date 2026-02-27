<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ComplaintEvidence extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;

    // Table name if not automatically matched
    protected $table = 'complaint_evidence';

    protected $fillable = [
        'complaint_id',
        'uploaded_by',
        'file_path',
        'file_type',
        'stage'
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
