<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Medicinas;
class MedStock extends Model
{
    use HasFactory;
    protected $table = 'medicamentos_stock';

    static public function getAllRecord(){
        return self::get();
    }

    static public function getSingleRecord($id){
        return self::find($id);
    }

    public function getMedicineName(){
        return $this->belongsTo(Medicinas::class, 'medicinas_id');
    }


 protected static function boot(){
        parent::boot();
        self::creating(function($model) {
        $getUser = self::orderBy('mds_id', 'desc')->first();
        if($getUser) {
            $slateID = intval(substr($getUser->mds_id, 4));
            $nextID = $slateID + 1;
        } else {
            $nextID = 1;
        }
        $model->mds_id = 'MDS-' . sprintf("%04s", $nextID);
        while(self::where('mds_id', $model->mds_id)->exists()){
            $nextID++;
            $model->mds_id = 'MDS-' . sprintf("%04s", $nextID);
        }

        });

    }
}
?>
