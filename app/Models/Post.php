<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    //kolom yang boleh di isi massal
    protected $fillable = ['title','author','article','image'];
}
