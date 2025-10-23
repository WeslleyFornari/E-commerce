<?php

namespace App\Http\Controllers;

use App\Models\DadoPessoal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class DadoPessoalController extends Controller
{

    public function update(Request $request)
    {
       

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }
}
