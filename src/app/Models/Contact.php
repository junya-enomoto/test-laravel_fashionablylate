<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'first_name',
        'last_name',
        'gender',
        'email',
        'tel',
        'address',
        'building',
        'detail',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeSearchByKeyword($query, $keyword)
{
    if (empty($keyword)) {
        return $query;
    }
    
    return $query->where(function($q) use ($keyword) {
        $q->where('first_name', 'like', "%$keyword%")
          ->orWhere('last_name', 'like', "%$keyword%")
          ->orWhereRaw("CONCAT(first_name, '', last_name) LIKE ?", ["%$keyword%"])
          ->orWhere('email', 'like', "%$keyword%");
    });
    }

    public function scopeSearchByGender($query, $gender)
    {
        if (is_null($gender) || $gender === '00') {
            return $query;
        }
        return $query->where('gender', (int)$gender);
    }

    public function scopeSearchByCategory($query, $categoryId)
    {
        if (empty($categoryId)) {
            return $query;
        }
        return $query->where('category_id', $categoryId);
    }

    public function scopeSearchByDate($query, $date)
    {
        if (empty($date)) {
            return $query;
        }
        return $query->whereDate('created_at', $date);
    }
}