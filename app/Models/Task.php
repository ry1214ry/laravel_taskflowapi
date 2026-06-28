<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = ['column_id', 'title', 'description', 'priority', 'due_date', 'position'];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
        ];
    }

    public function column()
    {
        return $this->belongsTo(Column::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function attachments()
    {
        return $this->hasMany(Attachment::class);
    }
}
