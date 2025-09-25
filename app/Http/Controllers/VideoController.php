<?php

namespace App\Http\Controllers;

use App\Models\Video;

class VideoController extends Controller
{
    public function index()
    {
        $videos = Video::all();
        
        return $videos;
    } 

    public function best()
    {
        echo "Hello from best method :)";
    }
}