<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FolderData extends Model
{
     protected $table = 'folder_data';

    protected $fillable = [
        'folder_id',
        'value'
    ];
}
