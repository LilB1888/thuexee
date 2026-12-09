<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class RentalContractController extends Controller
{
    public function index()
    {
        return view('admin.rental-contracts.index');
    }
}
