<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;

class PortfolioController extends Controller
{
   public function index()
{
    // Pastikan file portfolio.json ada di storage/app/
    $path = storage_path('app/portfolio.json');

    if (!file_exists($path)) {
        return "File JSON tidak ditemukan di: " . $path;
    }

    $json = file_get_contents($path);
    $data = json_decode($json, true);

    // Mengirim variabel $data ke view portfolio.blade.php
    return view('portfolio', compact('data'));
}
}