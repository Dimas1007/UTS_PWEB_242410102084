<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function login() {
        return view('login');
    }

    public function dashboard(Request $request) {
        $username = $request->query('username');
        return view('dashboard', compact('username'));
    }

    public function pengelolaan() {
        $produk = [
            [
                'nama' => 'Choco Toast',
                'png' => 'uploads\Choco Toast.png',
                'jenis' => 'Makanan',
                'harga' => '8.000',
                'deskripsi' => 'Roti hangat dengan lapisan topping cokelat yang renyah di bagian atas. Nikmati sensasi garing di luar berpadu dengan roti super lembut dan isian mentega gurih di dalamnya.',
                
            ],
            [
                'nama' => 'Coffee Toast',
                'png' => 'uploads\Coffee Toast.png',
                'jenis' => 'Makanan',
                'harga' => '8.000',
                'deskripsi' => 'Roti hangat dengan lapisan kopi krispi di bagian atas dan isian mentega gurih yang lumer di dalamnya. Rasakan sensasi renyah di luar dan super lembut di dalam.',
            ],
            [
                'nama' => 'Choco Drink',
                'png' => 'uploads\Choco Drink.png',
                'jenis' => 'Minuman',
                'harga' => '7.000',
                'deskripsi' => 'Kelezatan cokelat klasik dalam segelas kesegaran. Kaya rasa, creamy, dan selalu jadi pilihan yang tepat.',
            ],
            [
                'nama' => 'Coffee Drink',
                'png' => 'uploads\Coffee Drink.png',
                'jenis' => 'Minuman',
                'harga' => '7.000',
                'deskripsi' => 'Kesegaran klasik untuk semangat barumu. Rasa kopi yang kuat berpadu sempurna dengan lembutnya susu.',
            ],
        ];
        return view('pengelolaan', compact('produk'));
    }

    public function profile(Request $request) {
        $username = $request->query('username');
        return view('profile', compact('username'));
    }
}