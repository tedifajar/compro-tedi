<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BelajarController extends Controller
{
    // oop : Object Oriented Programming
    // properties (kepunyaan) --> Dapat mengatur visibillity

    public function index() {
        return "Halo saya sedang belajar laravel";
    }

    public function create(){
        return view('create');
    }

    public function tambah(){
        return view('tambah');
    }
    
    public function kurang(){
        return view('kurang');
    }

    public function bagi(){
        return view('bagi');
    }

    public function kali(){
        return view('kali');
    }

    public function tambahAction(Request $request){
        $angka1 = $request->angka1;
        $angka2 = $request->post('angka2');

        $jumlah = $angka1 + $angka2;

        return view('tambah', compact('jumlah'));
    }

    public function kurangAction(Request $request){
        $angka3 = $request->angka3;
        $angka4 = $request->post('angka4');

        $hasilKurang = $angka3 - $angka4;

        return view('kurang', compact('hasilKurang'));
    }

    public function bagiAction(Request $request)  {
        $angka5 = $request->angka5;        
        $angka6 = $request->angka6;
        
        $hasilBagi = $angka5 / $angka6;

        return view('bagi', compact('hasilBagi'));
    }

    public function kaliAction(Request $request)  {
        $angka7 = $request->angka7;        
        $angka8 = $request->angka8;
        
        $hasilKali = $angka7 * $angka8;

        return view('kali', compact('hasilKali'));
    }
}
