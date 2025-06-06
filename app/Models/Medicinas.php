<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medicinas extends Model
{
    use HasFactory;

    protected $table = 'medicamentos';

    static public function getAllRecord(){
        return self::get();
    }

    static public function getSingleRecord($id){
        return self::find($id);
    }

 protected static function boot(){
        parent::boot();
        self::creating(function($model) {
        $getUser = self::orderBy('md_id', 'desc')->first();
        if($getUser) {
            $slateID = intval(substr($getUser->md_id, 4));
            $nextID = $slateID + 1;
        } else {
            $nextID = 1;
        }
        $model->md_id = 'MD-' . sprintf("%04s", $nextID);
        while(self::where('md_id', $model->md_id)->exists()){
            $nextID++;
            $model->md_id = 'MD-' . sprintf("%04s", $nextID);
        }

        });

    }
}
