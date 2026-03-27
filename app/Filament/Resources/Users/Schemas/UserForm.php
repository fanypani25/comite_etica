<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DateTimePicker;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Información de Acceso')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nombre Completo')
                            ->required()
                            ->maxLength(255),
                        
                        TextInput::make('email')
                            ->label('Correo Electrónico')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        
                        TextInput::make('password')
                            ->label('Contraseña')
                            ->password()
                            ->dehydrated(fn ($state) => filled($state))
                            ->required(fn (string $context): bool => $context === 'create')
                            ->helperText('Dejar en blanco para mantener la contraseña actual'),
                    ])->columns(2),

                Section::make('Rol y Perfil')
                    ->description('Información del usuario en el sistema')
                    ->schema([
                        Select::make('role')
                            ->label('Rol')
                            ->options([
                                'presidente' => 'presidente',
                                'investigador' => 'Investigador (Estudiante/Tutor/Docente)',
                                'miembro_comite' => 'Miembro de Comité',
                            ])
                            ->required()
                            ->default('investigador')
                            ->native(false),
                        
                        TextInput::make('documento_identidad')
                            ->label('Documento de Identidad')
                            ->maxLength(50),
                        
                        TextInput::make('especialidad')
                            ->label('Especialidad')
                            ->maxLength(255),
                        
                        TextInput::make('institucion')
                            ->label('Institución')
                            ->maxLength(255),
                        
                        TextInput::make('curriculo_url')
                            ->label('URL del CV (Lattes u otro)')
                            ->url()
                            ->maxLength(255)
                            ->placeholder('https://...'),
                    ])->columns(2),

                Section::make('Metadatos')
                    ->schema([
                        DateTimePicker::make('email_verified_at')
                            ->label('Correo verificado el')
                            ->displayFormat('d/m/Y H:i'),
                    ])
                    ->collapsible()
                    ->collapsed(),
            ]);
    }
}
