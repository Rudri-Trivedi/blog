<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Session\Store;

class RequestController extends Controller
{
  public function httpMethods(Request $request)
  {
    $requestDataAll = $request->all();
    echo "<pre>";
    print_r($requestDataAll);
    exit;
  }

  public function sessionMethod(Request $request)
  {
    //Store Data in session
    //Request instance
    $request->session()->put('Course', 'Laravel');

    //Globalhelper
    session(['Course_using_globale_helper' => 'Advance PHP']);

    //Retrive data wih key
    $date = $request->session()->get('Course', 'No Data Found');

    //Retrive with spesific using globale helper
    $data1 = session('Course_using_globale_helper', 'No data Found in GLoable');

    if ($request->session()->has('Course')) {
      echo "Course key exist";
    } else {
      echo "\n Course Key Can't exist by has";
    }
    if ($request->session()->exists('Course')) {
      echo "Course key exist";
    } else {
      echo "Course Key Can't exist by exist";
    }
    // if(!$request->session()->missing('Course')){
    //   echo "Course key exist";
    // }else{
    //   echo "Course Key Can't exist by missing";
    // }


    // Push to array
    //$request->session()->push('Cource Version','8.0'); 
    session()->push('course_version', '8.0');

    //Delete session data
    $request->session()->forget('Course');

    //Increment/decrement session (Khali num ma j chale)
    $request->session()->put('userCount', 0);
    session()->increment('userCount');
    session()->increment('userCount', $incrementBy = 3);

    //Delete all Data.
    //$request->session()->flush();
    // $request->session()->invalidate();

    //Regenrating Session
    $request->session()->regenerate();
    $allData = $request->session()->all();

  }
  public function flashMethod(Request $request)
  {
    session()->push('course_version_1', value: '1.0');

    //Flash Method
    session()->flash('warning', 'Welcome to learn');
    $allData = $request->session()->all();

//Retrive all data
    $allData = $request->session()->all();
    echo "<pre>";
    print_r($allData);
    
    // return redirect('flash-data');


  }

  public function flashData(Request $request)
  {


    return view('components.flash_session');
  }

}
