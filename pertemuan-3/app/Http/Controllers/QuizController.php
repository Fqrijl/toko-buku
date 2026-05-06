<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;    
use Illuminate\View\View;

use App\Models\quiz;

class QuizController extends Controller
{
    public function tampilkan_quiz() : View{
        $nama = "Fiqri";
        $nim = "F1E324009";

        return view('quiz', compact('nama', 'nim'));
    }
    
}
