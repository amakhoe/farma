<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvoiceModel extends Model
{
    use HasFactory;

    protected $table = 'invoice';

    public function getCustomerName() {
        return $this->belongsTo(ClientModel::class, 'customers_id');
    }

 protected static function boot(){
        parent::boot();
        self::creating(function($model) {
        $getUser = self::orderBy('in_id', 'desc')->first();
        if($getUser) {
            $slateID = intval(substr($getUser->in_id, 4));
            $nextID = $slateID + 1;
        } else {
            $nextID = 1;
        }
        $model->in_id = 'IN-' . sprintf("%04s", $nextID);
        while(self::where('in_id', $model->in_id)->exists()){
            $nextID++;
            $model->in_id = 'IN-' . sprintf("%04s", $nextID);
        }

        });

    }
}
