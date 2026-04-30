<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaReport extends Model
{
    use HasFactory;

    public const MEDIA_TYPES = [
        'SIBER / ONLINE',
        'CETAK HARIAN',
        'CETAK MINGGUAN',
        'CETAK BULANAN',
    ];

    protected $fillable = [
        'user_id',
        'slug',
        'reporter_name',
        'media_name',
        'headline',
        'publish_date',
        'media_type',
        'is_published',
        'article_url',
        'preview_title',
        'preview_description',
        'preview_image_url',
        'proof_path',
        'proof_paths',
        'views_count',
    ];

    protected function casts(): array
    {
        return [
            'publish_date' => 'date',
            'is_published' => 'bool',
            'proof_paths' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $report): void {
            if (blank($report->slug)) {
                $report->slug = static::generateUniqueSlug($report->headline);
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function clicks(): HasMany
    {
        return $this->hasMany(ArticleClick::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function getDisplayTitleAttribute(): string
    {
        return $this->preview_title ?: $this->headline;
    }

    public function getDisplayDescriptionAttribute(): string
    {
        if (filled($this->preview_description)) {
            return Str::limit(trim($this->preview_description), 160);
        }

        return 'Laporan media dari '.$this->media_name.' oleh '.$this->reporter_name.'.';
    }

    public function getLeadDescriptionAttribute(): string
    {
        if (filled($this->preview_description)) {
            return trim($this->preview_description);
        }

        return $this->display_description;
    }

    public function getDisplayImageUrlAttribute(): string
    {
        if (filled($this->preview_image_url)) {
            return $this->preview_image_url;
        }

        if (filled($this->primary_proof_path)) {
            $extension = strtolower(pathinfo($this->primary_proof_path, PATHINFO_EXTENSION));

            if (in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
                return route('articles.proof-file', $this);
            }
        }

        return asset('images/baground_login.png');
    }

    public function getCardPreviewTypeAttribute(): string
    {
        if (filled($this->preview_image_url)) {
            return 'image';
        }

        if (filled($this->primary_proof_path)) {
            $extension = strtolower(pathinfo($this->primary_proof_path, PATHINFO_EXTENSION));

            if ($extension === 'pdf') {
                return 'pdf';
            }
        }

        return 'image';
    }

    public function getCardPreviewUrlAttribute(): string
    {
        if ($this->card_preview_type === 'pdf') {
            return route('articles.proof-file', $this).'#toolbar=0&navpanes=0&scrollbar=0&page=1&view=FitH';
        }

        return $this->display_image_url;
    }

    public function getFrontDestinationUrlAttribute(): string
    {
        if (filled($this->article_url) || filled($this->proof_url)) {
            return route('articles.visit', $this);
        }

        return route('articles.show', $this);
    }

    public function getFrontOpensInNewTabAttribute(): bool
    {
        return filled($this->article_url);
    }

    public function getProofUrlAttribute(): ?string
    {
        return filled($this->primary_proof_path)
            ? route('articles.proof', $this)
            : null;
    }

    public function getPrimaryProofPathAttribute(): ?string
    {
        return $this->proof_paths_list[0] ?? ($this->proof_path ?: null);
    }

    public function getProofPathsListAttribute(): array
    {
        $paths = is_array($this->proof_paths) ? $this->proof_paths : [];

        if ($paths === [] && filled($this->proof_path)) {
            $paths = [$this->proof_path];
        }

        return array_values(array_filter($paths, fn ($path) => filled($path)));
    }

    public function getPublicationStatusLabelAttribute(): string
    {
        return $this->is_published ? 'Published' : 'Draft';
    }

    public static function generateUniqueSlug(string $headline): string
    {
        $baseSlug = Str::slug($headline);
        $slug = $baseSlug !== '' ? $baseSlug : 'laporan-media';
        $counter = 1;

        while (static::where('slug', $slug)->exists()) {
            $slug = ($baseSlug !== '' ? $baseSlug : 'laporan-media').'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
