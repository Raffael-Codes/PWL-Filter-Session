<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $data = [
            'title' => 'Beranda',
            'content' => view('default')
        ];
        return view('v_home',$data);
    }

    function produk()
    {
        $produk=[
            [
                'nama' => "laptop",
                'harga' => 10000000,
            ],

            [
                'nama' => "Handphone",
                'harga' => 5000000,
            ]
            ];
            return view('v_produk');
    }

    function keranjang()
    {
        return view('v_Keranjang');
    }
}
