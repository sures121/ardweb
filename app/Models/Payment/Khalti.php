<?php

namespace App\Models\Payment;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;
 

class Khalti extends Model
{
    use HasFactory;

    public static function process() {
        $response = Http::withHeaders([
            'Authorization' => 'foo'
        ])->post(env('KHALTI_API_URL',[
            
        ]));
    }
}
