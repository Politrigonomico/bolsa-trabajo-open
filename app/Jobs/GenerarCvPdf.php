<?php

namespace App\Jobs;

use App\Models\Postulante;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GenerarCvPdf implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $postulante;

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

            $filename = 'cv_'.$this->postulante->id.'_'.Str::uuid().'.pdf';

            $previous = $this->postulante->cv_pdf;

            // Guardar el PDF
            Storage::disk('private')->put("cvs/{$filename}", $pdf->output());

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
