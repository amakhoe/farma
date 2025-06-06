<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class ClientModel extends Model
{
    use HasFactory;
    protected $table = 'clientes';

    static public function getAllRecord(){
        return self::get();
    }

    static public function getSingleRecord($id){
        return self::find($id);
    }
     protected static function boot(){
        parent::boot();
        self::creating(function($model) {
        $getUser = self::orderBy('cl_id', 'desc')->first();
        if($getUser) {
            $slateID = intval(substr($getUser->cl_id, 4));
            $nextID = $slateID + 1;
        } else {
            $nextID = 1;
        }
        $model->cl_id = 'CL-' . sprintf("%04s", $nextID);
        while(self::where('cl_id', $model->cl_id)->exists()){
            $nextID++;
            $model->cl_id = 'CL-' . sprintf("%04s", $nextID);
        }

        });

    }
}
?>
