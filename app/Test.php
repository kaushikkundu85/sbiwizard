<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Test extends Model
{
    protected $guarded=[];
    protected $dates = ['reg_start','reg_end','test_start','test_end'];
}
