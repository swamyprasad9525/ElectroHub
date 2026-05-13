<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use MongoDB\Laravel\Eloquent\Model;
use Illuminate\Support\Str;

class Brand extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'logo',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // ─── Relationships ────────────────────────────────────────────────────────

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // ─── Mutators/Accessors ───────────────────────────────────────────────────

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($brand) {
            if (empty($brand->slug)) {
                $brand->slug = Str::slug($brand->name);
            }
        });
    }

    public function getLogoUrlAttribute(): string
    {
        if ($this->logo) {
            if (filter_var($this->logo, FILTER_VALIDATE_URL)) {
                return $this->logo;
            }
            return asset('storage/' . $this->logo);
        }

        // ─── Elite Direct Logo Resolution ──────────────────────────────
        // Official high-res URLs for major partners
        $famousBrands = [
            'apple' => 'https://upload.wikimedia.org/wikipedia/commons/f/fa/Apple_logo_black.svg',
            'samsung' => 'https://upload.wikimedia.org/wikipedia/commons/2/24/Samsung_Logo.svg',
            'sony' => 'https://upload.wikimedia.org/wikipedia/commons/c/c8/Sony_logo.svg',
            'lg' => 'https://upload.wikimedia.org/wikipedia/commons/b/bf/LG_logo_%282015%29.svg',
            'xiaomi' => 'https://upload.wikimedia.org/wikipedia/commons/a/ae/Xiaomi_logo_%282021-%29.svg',
            'oneplus' => 'https://upload.wikimedia.org/wikipedia/commons/2/25/OnePlus_Logo.svg',
            'dell' => 'https://upload.wikimedia.org/wikipedia/commons/1/18/Dell_logo_2016.svg',
            'hp' => 'https://upload.wikimedia.org/wikipedia/commons/a/ad/HP_logo_2012.svg',
            'lenovo' => 'https://upload.wikimedia.org/wikipedia/commons/b/b8/Lenovo_logo_2015.svg',
            'asus' => 'https://upload.wikimedia.org/wikipedia/commons/d/de/Asus_Logo.svg',
            'bose' => 'https://upload.wikimedia.org/wikipedia/commons/2/2f/Bose_logo.svg',
            'jbl' => 'https://upload.wikimedia.org/wikipedia/commons/b/be/JBL-Logo.svg',
            'microsoft' => 'https://upload.wikimedia.org/wikipedia/commons/4/44/Microsoft_logo.svg',
            'google' => 'https://upload.wikimedia.org/wikipedia/commons/2/2f/Google_2015_logo.svg',
            'intel' => 'https://upload.wikimedia.org/wikipedia/commons/7/7d/Intel_logo_%282020%29.svg',
            'nvidia' => 'https://upload.wikimedia.org/wikipedia/commons/2/21/Nvidia_logo.svg'
        ];

        $nameLower = strtolower($this->name);
        foreach ($famousBrands as $key => $url) {
            if (str_contains($nameLower, $key)) {
                return $url;
            }
        }

        return asset('images/brand-placeholder.png');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Support both ID and Slug in routes.
     */
    public function resolveRouteBinding($value, $field = null)
    {
        return $this->where('_id', $value)
            ->orWhere('slug', $value)
            ->firstOrFail();
    }
}
