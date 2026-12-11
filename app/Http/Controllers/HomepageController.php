<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomepageController 
{  
   public function home()          // ← you create this function
    {
        return view('home');
    }
}
