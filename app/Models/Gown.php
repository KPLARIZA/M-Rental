<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gown extends Model
{
    protected $fillable = [
        'gown_name',
        'category',
        'size',
        'color',
        'rental_price',
        'quantity',
        'status',
        'image_path',
        'description',
    ];

    protected $casts = [
        'rental_price' => 'decimal:2',
        'quantity' => 'integer',
    ];

    /**
     * Full image URL for API / views (Supabase URL or legacy local storage path).
     */
    public function resolvedImageUrl(): ?string
    {
        if (! $this->image_path) {
            return null;
        }

        if (filter_var($this->image_path, FILTER_VALIDATE_URL)) {
            return $this->image_path;
        }

        return asset('storage/'.$this->image_path);
    }

    public function isRemoteImage(): bool
    {
        return $this->image_path && filter_var($this->image_path, FILTER_VALIDATE_URL);
    }
}
