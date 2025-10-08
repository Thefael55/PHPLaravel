<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class TTSController extends Controller
{
    public function index()
    {
        // Exibe a página com o formulário
        return view('index');
    }

    public function convert(Request $request)
    {
        // Captura o texto enviado pelo formulário
        $text = $request->input('text');

        // Faz a requisição para a API VoiceRSS
        $response = Http::get('https://api.voicerss.org/', [
            'key' => env('VOICERSS_KEY'),  // pegaremos do .env depois
            'hl' => 'pt-br',
            'src' => $text,
            'c' => 'MP3',
            'f' => '44khz_16bit_stereo'
        ]);


        
        // Salva o áudio gerado na pasta public/storage/tts
        $fileName = 'tts_' . time() . '.mp3';
        $filePath = 'tts/' . $fileName;
        Storage::disk('public')->put($filePath, $response->body());

        // Redireciona de volta pra página com o áudio
        return redirect('/')->with('audio', asset('storage/' . $filePath));
    }
}
