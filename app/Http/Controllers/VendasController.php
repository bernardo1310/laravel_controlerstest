<?php 
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class VendasController extends Controller
{
    public function parcelamento($vezes = 12, $valor = 1000) {
        return "parcelamento em até ".$vezes."x de R$".($valor/$vezes);
    }
}   

?>