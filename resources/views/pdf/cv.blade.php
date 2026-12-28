<!doctype html>
<html lang="es"><head><meta charset="utf-8">
<title>Currículum · {{ $postulante->nombre }} {{ $postulante->apellido }}</title>
<style>
@page{margin:19mm 20mm 21mm}
body{margin:0;color:#212121;font:10.5pt/1.52 "DejaVu Sans";word-wrap:break-word}
header{border-top:2pt solid #222;padding-top:14pt;border-bottom:.7pt solid #666;padding-bottom:15pt}
h1{font-size:25pt;line-height:1.18;letter-spacing:-.8pt;margin:0 0 6pt}
.role{font-size:13.5pt;color:#444}
.contact{margin-top:13pt;font-size:9pt;color:#333}
h2{letter-spacing:1.7pt;text-transform:uppercase;font-size:9pt;color:#333;border-bottom:.5pt solid #bbb;padding-bottom:5pt;margin:21pt 0 9pt;page-break-after:avoid}
p{margin:0 0 6pt}
footer{position:fixed;bottom:-11mm;left:0;right:0;font-size:7.5pt;letter-spacing:.4pt;color:#666;border-top:.5pt solid #bbb;padding-top:5pt}
footer span{float:right}
.page:after{content:counter(page)}
img{float:right;width:68pt;height:68pt;margin-left:12pt}
</style></head><body>
@php
$p=$postulante;
$photo=null;
if($p->foto && Storage::disk('private')->exists('fotos/'.$p->foto)){
    $path=Storage::disk('private')->path('fotos/'.$p->foto);
    $size=@getimagesize($path);
    if($size && $size[0]*$size[1]<=12000000 && ($src=@imagecreatefromstring(file_get_contents($path)))){
        $edge=min($size[0],$size[1]);
        $thumb=imagecreatetruecolor(320,320);
        imagefill($thumb,0,0,imagecolorallocate($thumb,255,255,255));
        imagecopyresampled($thumb,$src,0,0,intdiv($size[0]-$edge,2),intdiv($size[1]-$edge,2),320,320,$edge,$edge);
        ob_start();
        imagejpeg($thumb,null,88);
        $photo=base64_encode(ob_get_clean());
    }
}
$contact=implode('   ·   ',array_filter([$p->localidad,$p->telefono,$p->email]));
$level=$p->nivelEducativoMasAlto();
$other=$p->todasLasProfesiones()->skip(1);
$skills=array_filter([$p->movilidad_propia?'Movilidad propia':null,$p->certificado_check?'Certificado de manipulación de alimentos':null,
$p->carnets->count()?'Licencias de conducir · '.$p->carnets->pluck('carnetTipo')->join(', '):($p->carnet_check?'Licencia de conducir':null)]);
@endphp
<footer><span class="page">Pág. </span>Oficina de Empleo · {{ config('municipio.institucion') }}</footer>
<header>
@if($photo)<img src="data:image/jpeg;base64,{{ $photo }}">@endif
<div style="{{ $photo?'margin-right:86pt;min-height:68pt':'' }}">
<h1>{{ $p->nombre }} {{ $p->apellido }}</h1><div class="role">{{ $p->rubro?->rubro }}</div>
</div>
@if($contact)<div class="contact">{{ $contact }}</div>@endif
</header>
@if($p->experiencia_laboral)
<h2>Experiencia laboral</h2>
@foreach(preg_split('/\R/u',$p->experiencia_laboral) as $line)
<p>{{ $line }}</p>
@endforeach
@endif
@if($level || $p->estudios_cursados)
<h2>Formación académica</h2>
@if($level)<p><b>{{ $level }}</b> · {{ $p->{'cursando_'.strtolower($level)}?'En curso':'Nivel completo' }}</p>@endif
@if($p->estudios_cursados)<p>{!! nl2br(e($p->estudios_cursados)) !!}</p>@endif
@endif
@if($other->count())<h2>Otras áreas de trabajo</h2><p>{{ $other->join(' · ') }}</p>@endif
@if($skills)<h2>Información complementaria</h2>@foreach($skills as $item)<p>{{ $item }}</p>@endforeach @endif
</body></html>
