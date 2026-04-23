<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductReview extends Model
{
    protected $fillable = ['product_id','reviewer_name','reviewer_tag','rating','review_text'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}