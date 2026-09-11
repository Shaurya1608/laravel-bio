<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Session;

class BulkEmailController extends Controller
{
    public function index(Request $request)
    {
        $title='Email dashboard';

        return view('admin.bulk_email.index',compact('title'));
    }
}
