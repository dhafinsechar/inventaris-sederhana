<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Filters\CreatedAfterFilter;
use Lacodix\LaravelModelFilter\Traits\HasFilters;
use App\Models\Loan;

class Product extends Model
{
    use HasFactory, HasFilters;

    protected $guarded =[];

    public function category(){
        return $this->belongsTo (Category::class);
    }

        public function loans()
    {
        return $this->hasMany(Loan::class, 'item_id');
    }

        protected array $filters = [
        CreatedAfterFilter::class,
    ];
}
