<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DetailsTab extends Controller
{
    public function show($id)
    {
        return "Details for invoice ID: " . $id;
    }
}
