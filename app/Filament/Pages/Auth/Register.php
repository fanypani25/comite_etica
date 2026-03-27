<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\Register as BaseRegister;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;

class Register extends BaseRegister
{
    /**
     * Agrega el campo "Tipo de Usuario" al formulario de registro.
     */
    public function form(Schema $schema): Schema
    {
        return parent::form($schema)->components([
            $this->getNameFormComponent(),
            $this->getEmailFormComponent(),

            Select::make('tipo_usuario')
                ->label('Soy...')
                ->options([
                    'alumno'  => '🎓 Alumno',
                    'docente' => '📚 Docente',
                ])
                ->required()
                ->native(false)
                ->placeholder('Seleccione su tipo de usuario'),

            $this->getPasswordFormComponent(),
            $this->getPasswordConfirmationFormComponent(),
        ]);
    }

    /**
     * Después de crear el usuario, asigna el rol correspondiente según el tipo elegido.
     * Nunca asigna roles de Presidente ni Coordinador.
     */
    protected function handleRegistration(array $data): Model
    {
        /** @var \App\Models\User $user */
        $user = parent::handleRegistration($data);

        // For backward compatibility with legacy policies
        $user->role = 'investigador';
        $user->save();

        $role = match($data['tipo_usuario'] ?? null) {
            'alumno'  => 'alumno investigador',
            'docente' => 'docente investigador',
            default   => 'alumno investigador',
        };

        $user->assignRole($role);

        return $user;
    }
}
