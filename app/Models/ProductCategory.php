<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProductCategory extends Model
{
    use HasFactory;
    protected $table = 'product_category'; 
    protected $primaryKey = 'id'; 
    public $timestamps = true;


    protected $fillable = [
        'name',
        'parent_id',
        'status',
    ];
    protected $dates = ['deleted_at']; 

    protected $appends = ['new_name']; 

    public function parent() {
        return $this->belongsTo(ProductCategory::class, 'parent_id');
    }

    public function children() {
        return $this->hasMany(ProductCategory::class, 'parent_id')->with('children');
    }

    public function parentRecursive() {
        return $this->parent()->with('parentRecursive');
    }

    public function descendants()
    {
        return $this->children()->with('descendants');
    }

    // Flattened array of all descendant IDs
    public function getAllDescendantIds()
    {
        $ids = [];

        foreach ($this->children as $child) {
            $ids[] = $child->id;
            $ids = array_merge($ids, $child->getAllDescendantIds());
        }

        return $ids;
    }

    public function getNewNameAttribute() {
        $names = [];
        $current = $this;

        $visitedIds = [];

        while ($current) {
            if (in_array($current->id, $visitedIds)) {
                // Prevent circular parent relationships
                break;
            }

            array_unshift($names, $current->name);
            $visitedIds[] = $current->id;

            $current = $current->parent;
        }

        return implode(' > ', $names);
    }

}
