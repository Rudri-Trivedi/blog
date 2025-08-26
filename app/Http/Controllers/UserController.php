<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;

use stdClass;

class UserController extends Controller
{
    public function index(){
        return 'Index part';
    }
    public function test(){
        return 'Test part';
    }
    public function alertComponent(){
        return \view('invalid');
    }
        public function showTable(){
        return \view('table.table');
    }

     public function arrayHelpers(){
        $arr =[
            'Advance PHP',
            'Core Php',
            'Laravel',
            'Python',
            'DJango'
        ];
        $str = 'Welcome to laravel.';
        $obj = new \stdClass();
        $collaction = new Collection;
        $accessible = Arr::accessible($arr);

        echo "<pre>";
        print_r($accessible);
        var_dump($accessible);
        exit;
     }

     public function custamHelpers(){
        $date = '2025-8-21 13:15:00';
        $format = 'd-m-Y';
        $date = formatDate($date, $format);
        echo "<pre>";
        print_r($date);

        //example-2
        $startdate = '2020-8-11';
        $enddate = '2020-10-12';
        $datearray = getDateBetweenGivenDate($startdate,$enddate);
        echo "<pre>";
        print_r($datearray);
        exit;
    }

    public function httpClient()
    {
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => "https://reqres.in/api/users?page=10&per_page=10",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_TIMEOUT => 1000,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        ]);
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);
        if ($err) {
            return ["error" => true, "msg" => $err];
        }
        $response = json_decode($response, true);
        return $response;
    }   
}