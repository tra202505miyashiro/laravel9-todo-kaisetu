<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Folder extends Model
{
    use HasFactory;

    // 1対多を表示している
    // １つのフォルダーは多数のタスクを持つことができる
    public function tasks()
    {
      return $this->hasMany(Task::class);
    }
}
