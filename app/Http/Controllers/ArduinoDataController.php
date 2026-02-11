<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;



class ArduinoDataController{
    public function getData(Request $request)
    {
        // Path absolut Windows ke file data.txt
        $filePath = 'D:\\KULIAH SEMESTER 6\\Tren Teknologi Mobile\\arduino_project_laravel\\data.txt';

        // Membaca isi file data.txt
        $jsonData = file_get_contents($filePath);

        // Mengurai string JSON menjadi array PHP
        $data = json_decode($jsonData, true);

        return response()->json($data);
    }


}
