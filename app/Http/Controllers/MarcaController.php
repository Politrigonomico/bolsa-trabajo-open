<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\{File, Storage};

class MarcaController extends Controller
{
    public function logo()
    {
        $disk = Storage::disk('private');
        abort_unless($disk->exists('marca/logo.png'), 404);
        return response($disk->get('marca/logo.png'), 200, [
            'Content-Type' => 'image/png',
            'Cache-Control' => 'no-cache',
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'institucion'=>'required|string|max:65',
            'color'=>['required','regex:/^#[a-fA-F0-9]{6}$/'],
            'logo'=>'nullable|file|mimes:png,jpg,jpeg|max:2048|dimensions:max_width=2500,max_height=2500',
        ]);
        if ($file = $request->file('logo')) {
            $image = imagecreatefromstring(file_get_contents($file->path()));
            ob_start();
            imagepng($image);
            Storage::disk('private')->put('marca/logo.png', ob_get_clean());
        }
        unset($data['logo']);
        File::replace(storage_path('app/private/marca.json'),json_encode($data,JSON_THROW_ON_ERROR));
        return back()->with('success','Identidad institucional actualizada.');
    }
}
