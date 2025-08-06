<?php

namespace App\Models\Payment;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Esewa extends Model
{
    use HasFactory;

    public static function process($productId = 100, $amount=10)
    {

        $htmlForm = '<form method="POST" action="' . env('ESEWA_API_URL') . '" id="esewa-form">';
        $htmlForm .= '<input name="tAmt" type="hidden" value="40" >';
        $htmlForm .= '<input name="amt" type="hidden" value="'.$amount.'" >';
        $htmlForm .= '<input name="txAmt" type="hidden" value="'.$amount.'" >';
        $htmlForm .= '<input name="psc" type="hidden" value="'.$amount.'" >';
        $htmlForm .= '<input name="pdc" type="hidden" value="'.$amount.'" >';
        $htmlForm .= '<input name="pid" type="hidden" value="'.$productId.'" >';
        $htmlForm .= '<input name="scd" type="hidden" value="'.env('ESEWA_MERCHANT_CODE').'" >';
        $htmlForm .= '<input name="su" type="hidden" value="'.env('ESEWA_SUCCESS_URL').'" >';
        $htmlForm .= '<input name="fu" type="hidden" value="'.env('ESEWA_FAILURE_URL').'" >';
        $htmlForm .= '</form><script type="text/javascript">document.getElementById("esewa-form").submit();</script>';

        // output the form
        die($htmlForm);
    }
}
