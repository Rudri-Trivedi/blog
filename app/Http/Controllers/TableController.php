<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Middleware\CheckCountry;
class TableController extends Controller
{
    public function index(Request $request){
        $rows = [];

        for($i=1;$i<=10;$i++){
            $rows[] = [
                'sr_no' => $i,
                'er_no' => str_pad($i, 5, '0', STR_PAD_LEFT),
            ];
        }
        return view('table.table', ['rows'=> $rows]);
    }
}
