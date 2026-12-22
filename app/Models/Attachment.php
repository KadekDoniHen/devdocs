<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Attachment extends Model
{
    use HasFactory;

    protected $fillable = [
        'token',
        'document_id',
        'uploader_id',
        'original_name',
        'storage_path',
        'mime_type',
        'size_bytes',
        'content_base64',
    ];

    protected $hidden = [
        'content_base64',
    ];

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploader_id');
    }

    /**
     * Generate a unique public-safe token for serving the attachment.
     */
    public static function generateToken(): string
    {
        do {
            $token = Str::random(32);
        } while (self::where('token', $token)->exists());

        return $token;
    }

    /**
     * Get the relative URL to serve this attachment.
     */
    public function url(): string
    {
        return route('attachments.show', ['token' => $this->token], false);
    }

    /**
     * Get the inline data URI representation for standalone exports.
     */
    public function dataUri(): ?string
    {
        if (empty($this->content_base64) || empty($this->mime_type)) {
            return null;
        }

        return 'data:'.$this->mime_type.';base64,'.$this->content_base64;
    }
}
