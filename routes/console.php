<?php
use Illuminate\Support\Facades\{Artisan,DB,Schema,Validator,Storage};
use App\Models\User;

Artisan::command('nexo:instalar {--demo}',function(){
    if (config('database.default')!=='mysql' || !config('app.key') || Schema::getTables()) {
        $this->error('Se necesita una base MySQL vacía y APP_KEY configurada.');
        return 1;
    }
    if ($this->option('demo') && (!app()->environment('local','testing') || !str_ends_with(DB::connection()->getDatabaseName(),'_demo'))) {
        $this->error('Usá un entorno local para la demostración.');
        return 1;
    }
    $input=['institucion'=>$this->ask('Nombre de la institución'),'name'=>$this->ask('Usuario administrador'),
        'email'=>$this->ask('Correo'),'password'=>getenv('NEXO_INSTALL_PASSWORD') ?: $this->secret('Contraseña, mínimo 12 caracteres'),
        'password_confirmation'=>getenv('NEXO_INSTALL_PASSWORD') ?: $this->secret('Repetir contraseña')];
    $validator=Validator::make($input,['institucion'=>'required|string|max:65','name'=>'required|string|max:60',
        'email'=>'required|email|max:200','password'=>'required|string|min:12|max:72|confirmed']);
    if ($validator->fails()) {
        $this->error($validator->errors()->first());
        return 1;
    }
    if ($this->call('migrate',['--force'=>true]) || $this->call('db:seed',['--force'=>true])) return 1;
    $admin=new User(collect($input)->only('name','email','password')->all());
    $admin->rol='admin';
    $admin->save();
    Storage::disk('private')->put('marca.json',json_encode(['institucion'=>$input['institucion'],'color'=>'#08796e'],JSON_THROW_ON_ERROR));
    if ($this->option('demo') && $this->call('nexo:demo')) return 1;
    $this->info('Instalación completada. Ingresá con tu cuenta de administración.');
});

Artisan::command('nexo:demo',function(){
    if (!app()->environment('local','testing') || !str_ends_with(DB::connection()->getDatabaseName(),'_demo')
        || DB::table('postulantes')->exists() || DB::table('empresas')->exists() || DB::table('actividades')->exists()) {
        $this->error('Solo se admite una base local sin actividad cuyo nombre termine en _demo.');
        return 1;
    }
    DB::transaction(function(){
        (new \Database\Seeders\ComercialSeeder)->run();
        (new \Database\Seeders\PerfilesLocalesSeeder)->run();
    });
    $this->info('Datos ficticios cargados.');
});



