<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $fillable = [
        'title',
        'price',
        'description',
        'category_id',
        'user_id',
        'is_accepted',
        'revisor_id',
        'reviewed_at',
    ];

    protected $casts = [
        'is_accepted' => 'boolean',
        'reviewed_at' => 'datetime',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function revisor()
    {
        return $this->belongsTo(User::class, 'revisor_id');
    }

    public function images()
    {
        return $this->hasMany(AnnouncementImage::class);
    }
}
