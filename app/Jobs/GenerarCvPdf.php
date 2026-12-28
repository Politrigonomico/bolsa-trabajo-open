<?php

namespace App\Jobs;

use App\Models\Postulante;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class GenerarCvPdf implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private const PREFIX = 'cv_color_';
    public $postulante;

    public static function ensureCurrent(Postulante $profile): void
    {
        if (!str_starts_with($profile->cv_pdf ?? '', self::PREFIX)
            || !Storage::disk('private')->exists('cvs/'.$profile->cv_pdf)) {
            self::dispatchSync($profile);
            $profile->refresh();
        }
    }

    // Recibimos al postulante cuando despachamos el trabajo
    public function __construct(Postulante $postulante)
    {
        $this->postulante = $postulante;
    }

    public function handle(): void
    {
        try {
            // Cargar las relaciones necesarias para el CV
            $this->postulante->load(['rubro', 'rubros', 'carnets']);
            
            $pdf = Pdf::loadView('pdf.cv', ['postulante' => $this->postulante]);
            $pdf->setPaper('A4', 'portrait');
            
            $filename = self::PREFIX . $this->postulante->id . '_' . \Illuminate\Support\Str::uuid() . '.pdf';
            
            $previous = $this->postulante->cv_pdf;
            
            // Guardar el PDF
            if (!Storage::disk('private')->put("cvs/{$filename}", $pdf->output())) throw new \RuntimeException("No se pudo guardar el CV");
            
            // Actualizar el registro con el nombre del archivo
            $this->postulante->cv_pdf = $filename;
            $this->postulante->save();
            if ($previous && $previous !== $filename) {
                Storage::disk('private')->delete("cvs/{$previous}");
            }

        } catch (\Exception $e) {
            Log::error('Error al generar CV en segundo plano', ['postulante_id' => $this->postulante->id]);
            throw $e;
        }
    }
}
