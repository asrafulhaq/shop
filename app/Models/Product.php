<?php

namespace App\Models;

use App\Models\Tag;
use App\Models\Category;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Product extends Model
{
    
    protected $fillable = [
        "name",
        "slug",
        "subtitle",
        "regular_price", 
        "sale_price", 
        "stock", 
        "rating", 
        "short_desc", 
        "long_desc", 
        "brand_id"
    ];


    public function gallery(){
        return $this -> hasMany(Gallery::class);
    }

    public function brand(){
        return $this -> belongsTo(Brand::class);
    }

    public function categories(){
        return $this -> belongsToMany(Category::class);
    }

     public function tags(){
        return $this -> belongsToMany(Tag::class);
    }





}
