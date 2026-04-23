<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name','slug','series','category','short_description',
        'long_description','list_description',
        'price','original_price','discount_percent',
        'stock_status','is_hot_sell','is_pre_order','stock_qty',
        'main_image','gallery_images','spec_tags','tech_tags',
        'switch_type','polling_rate','connectivity','backlighting','chassis',
        'feature_1_title','feature_1_desc','feature_2_title','feature_2_desc',
    ];

    protected $casts = [
        'gallery_images' => 'array',
        'tech_tags'      => 'array',
        'spec_tags'      => 'array',
        'price'          => 'decimal:2',
        'original_price' => 'decimal:2',
        'is_hot_sell'    => 'boolean',
        'is_pre_order'   => 'boolean',
    ];

    public function reviews()
    {
        return $this->hasMany(ProductReview::class);
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function getFormattedOriginalPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->original_price, 0, ',', '.');
    }
}