<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class PrivatizarDocumentos extends Command
{
    protected $signature = 'security:privatize-documents {--remove-public : Retirar originales después de verificar todos los hashes}';

    protected $description = 'Copia CV y fotos al disco privado, verifica SHA-256 y opcionalmente retira originales';

    public function handle(): int
    {
        $public = Storage::disk('public');
        $private = Storage::disk('private');
        $verified = [];
        foreach (['cvs', 'fotos'] as $directory) {
            foreach ($public->allFiles($directory) as $path) {
                $sourceHash = hash_file('sha256', $public->path($path));
                if (! $private->exists($path)) {
                    $stream = $public->readStream($path);
                    try {
                        $private->put($path, $stream);
                    } finally {
                        if (is_resource($stream)) {
                            fclose($stream);
                        }
                    }
                }
                if (! hash_equals($sourceHash, hash_file('sha256', $private->path($path)))) {
                    $this->error('Integridad incorrecta; no se retiraron originales.');

                    return self::FAILURE;
                }
                $verified[] = $path;
            }
        }
        if ($this->option('remove-public')) {
            foreach ($verified as $path) {
                if (! $public->delete($path)) {
                    $this->error('No se pudo retirar un original público.');

                    return self::FAILURE;
                }
            }
        }
        $this->info('Archivos verificados: '.count($verified));

        return self::SUCCESS;
    }
}
