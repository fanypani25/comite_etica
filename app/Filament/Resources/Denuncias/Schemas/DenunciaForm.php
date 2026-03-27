<?php

namespace App\Filament\Resources\Denuncias\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class DenunciaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('titulo')
                    ->label('Título')
                    ->required(),
                Textarea::make('descripcion')
                    ->label('Descripción')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('denunciante_nombre')
                    ->label('Nombre del denunciante')
                    ->default(null),
                TextInput::make('denunciante_email')
                    ->label('Correo electrónico del denunciante')
                    ->email()
                    ->default(null),
                Select::make('estado')
                    ->label('Estado')
                    ->options([
                        'pendiente' => 'Pendiente',
                        'en_proceso' => 'En proceso',
                        'resuelto' => 'Resuelto',
                        'rechazado' => 'Rechazado',
                    ])
                    ->default('pendiente')
                    ->required(),
                DatePicker::make('fecha_incidente')
                    ->label('Fecha del incidente'),
            ]);
    }
}
