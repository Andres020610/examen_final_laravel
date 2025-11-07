<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class role extends Model
{
    protected $fillable = [
        'name'
    ];



    public function users ()
    {
        return $this->hasMany(User::class, 'id_role');
    }

    protected $allowIncluded = [
        'users'
    ];

        protected $allowFilter = [
        'id',
        'name'
    ];

    protected $allowSort = [
        'id',
        'name'
    ];
    

}
