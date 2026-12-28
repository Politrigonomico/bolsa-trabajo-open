<?php
namespace App\Console\Commands;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CrearAdministrador extends Command
{
    protected $signature = 'sigel:admin';
    protected $description = 'Crear una cuenta administrativa';

    public function handle(): int
    {
        $name = trim((string) $this->ask('Nombre'));
        $email = trim((string) $this->ask('Correo'));
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || User::where('email', $email)->orWhere('name', $name)->exists()) {
            $this->error('Nombre o correo inválido, o cuenta ya registrada.');
            return self::FAILURE;
        }
        $password = (string) $this->secret('Contraseña');
        $confirm = (string) $this->secret('Confirmar contraseña');
        if (strlen($password) < 12 || $password !== $confirm) {
            $this->error('Se requieren al menos 12 caracteres y confirmación coincidente.');
            return self::FAILURE;
        }
        $user = new User;
        $user->forceFill(['name' => $name, 'email' => $email, 'password' => Hash::make($password), 'rol' => 'admin', 'activo' => true])->save();
        $this->info('Administrador creado.');
        return self::SUCCESS;
    }
}
