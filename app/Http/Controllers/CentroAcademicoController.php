<?php 
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class CentroAcademicoController extends Controller
{
    public function index() {
        return "Página inicial do Centro Acadêmico";
    }
    public function mostrarMembro($nome = "Membro não identificado") {
        return "Membro: do  CA: ".$nome;
    }
}
?>