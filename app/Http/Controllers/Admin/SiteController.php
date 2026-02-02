<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function index(){
        return view("welcome");
    }

    public function about(){
        return view("about");
    }
    public function portfolio(){
        return view("portfolio");
    } 
    public function clients(){
        return view("clients");
    } 
    public function services(){
        return view("services");
    } 
    public function sileder(){
        return view("sileder");
    } 
    public function contact(){
        return view("contact");
    } 
    public function alert(){
        $regions=['Namangan','Andijon','Fargona','Toshkent'];
        return view('alert', compact('regions'));
    } 
    public function component(){
        $regions=['Namangan','Andijon','Fargona','Toshkent'];
        return view('component', compact('regions'));
    }
}
