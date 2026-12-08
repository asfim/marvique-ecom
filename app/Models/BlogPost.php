<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogPost extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'slug',
        'summary',
        'body',
        'image',
        'is_active',
        'views',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'views' => 'integer',
        ];
    }

    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        parent::booted();

        static::saving(function (BlogPost $post) {
            if (empty($post->slug) || $post->isDirty('title')) {
                $post->slug = $post->generateUniqueSlug();
            }
        });
    }

    /**
     * Build a unique slug from the title, keeping Bangla and other non-Latin letters.
     */
    public function generateUniqueSlug(): string
    {
        $base = trim(preg_replace('/[^\p{L}\p{M}\p{N}]+/u', '-', mb_strtolower($this->title)), '-') ?: 'post';
        $slug = $base;

        for ($suffix = 2; static::where('slug', $slug)->whereKeyNot($this->getKey())->exists(); $suffix++) {
            $slug = $base.'-'.$suffix;
        }

        return $slug;
    }

    /**
     * Post body ready for display: HTML is kept as written, plain text keeps its line breaks.
     */
    public function bodyHtml(): string
    {
        return $this->body === strip_tags($this->body) ? nl2br(e($this->body)) : $this->body;
    }

    public function readingMinutes(): int
    {
        $words = preg_split('/\s+/u', trim(strip_tags($this->body)), -1, PREG_SPLIT_NO_EMPTY);

        return max(1, (int) ceil(count($words) / 200));
    }

    public function imageUrl(): ?string
    {
        return $this->image ? asset('storage/'.$this->image) : null;
    }
}
