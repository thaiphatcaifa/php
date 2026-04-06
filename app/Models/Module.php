<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    //khai bao ten bang
    protected $table = 'tbmodule';

    //khai bao khoa chinh
    protected $primaryKey = 'id';

    //khai bao khoa chinh tu dong tang
    public $incrementing = true;

    //khai bao cac truong co the gan gia tri
    protected $fillable = ['name', 'lname', 'hours','fee'];

    //khong su dung cac truong created_at va updated_at
    public $timestamps = false;

}
