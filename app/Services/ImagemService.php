<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ImagemService
{
    /**
     * Guarda a imagem de uma peça e devolve o URL.
     * Usa o Cloudinary se estiver configurado; caso contrário, o disco local.
     */
    public function guardar(UploadedFile $ficheiro): string
    {
        $config = config('services.cloudinary');

        if (empty($config['cloud_name']) || empty($config['api_key']) || empty($config['api_secret'])) {
            return Storage::url($ficheiro->store('pecas', 'public'));
        }

        $parametros = ['folder' => 'loja-pecas', 'timestamp' => time()];

        // Assinatura: parâmetros por ordem alfabética seguidos do segredo
        $assinatura = sha1("folder={$parametros['folder']}&timestamp={$parametros['timestamp']}{$config['api_secret']}");

        // No Windows, o PHP pode não ter a lista de certificados configurada:
        // usa-se a do sistema operativo (a verificação SSL continua ativa).
        $opcoes = [];
        if (PHP_OS_FAMILY === 'Windows' && defined('CURLSSLOPT_NATIVE_CA')) {
            $opcoes['curl'] = [CURLOPT_SSL_OPTIONS => CURLSSLOPT_NATIVE_CA];
        }

        try {
            $resposta = Http::timeout(30)
                ->withOptions($opcoes)
                ->attach('file', file_get_contents($ficheiro->getRealPath()), $ficheiro->getClientOriginalName())
                ->post("https://api.cloudinary.com/v1_1/{$config['cloud_name']}/image/upload", $parametros + [
                    'api_key' => $config['api_key'],
                    'signature' => $assinatura,
                ]);
        } catch (ConnectionException $erro) {
            Log::error('Cloudinary: '.$erro->getMessage());
            $this->falhar();
        }

        if ($resposta->failed() || ! $resposta->json('secure_url')) {
            Log::error('Cloudinary: '.$resposta->body());
            $this->falhar();
        }

        return $resposta->json('secure_url');
    }

    private function falhar(): never
    {
        throw ValidationException::withMessages([
            'imagem' => 'Não foi possível enviar a imagem. Tente novamente.',
        ]);
    }
}
