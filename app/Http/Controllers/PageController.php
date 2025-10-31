<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about()
    {
        return view('about');
    }
     public function contact()
    {
        return view('contact');
    }
   public function index()
{
    return view('index');
}
   public function projects()
{
    return view('projects.projects');
}
    public function services()
    {
     return view('services.service');
}
    public function solar()
    {
     return view('projects.solar');
}
     public function infrastructure()
    {
     return view('projects.infrastructure');
}
  public function telecomfiber()
    {
     return view('projects.telecomfiber');
}
  public function telecominfra()
    {
     return view('projects.telecominfra');
}

    public function infra()
    {
     return view('services.infra');
}
    public function metering()
    {
     return view('projects.metering');
}
    public function solarenergy()
    {
        return view('services.solarenergy');
    }  
    
      public function ev()
    {
        return view('services.ev');
    }  
        public function webcasting()
    {
        return view('services.webcasting');
    }
          public function gps()
    {
        return view('services.gps');
    }
          public function integrated()
    {
        return view('services.integrated');
    }
    

}

