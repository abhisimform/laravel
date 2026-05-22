<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Attachment extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'journey_id',
        'file_name',
        'file_path',
        'mime_type',
        'file_size',
    ];

    protected static function booted(): void
    {
        static::deleting(function (Attachment $attachment) {
            if ($attachment->file_path) {
                Storage::disk('public')->delete($attachment->file_path);
            }
        });
    }

    public function journey()
    {
        return $this->belongsTo(Journey::class);
    }

    public function getReadableFileSizeAttribute(): ?string
    {
        if (! $this->file_size) {
            return null;
        }

        if ($this->file_size < 1024) {
            return $this->file_size . ' B';
        }

        if ($this->file_size < 1024 * 1024) {
            return number_format($this->file_size / 1024, 1) . ' KB';
        }

        return number_format($this->file_size / (1024 * 1024), 1) . ' MB';
    }
}
