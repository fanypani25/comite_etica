<?php

namespace App\Filament\Resources;

use App\Models\Submission;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Actions\ViewAction;
use App\Models\SubmissionStatus;
use App\Filament\Resources\SubmissionResource\Pages;
use App\Filament\Resources\SubmissionResource\RelationManagers;
use Filament\Schemas\Components\Wizard;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\IconEntry;
use Illuminate\Support\Facades\Storage;
use Filament\Forms\Components\Toggle;

use Filament\Forms\Components\Placeholder;

class SubmissionResource extends Resource
{
    protected static ?int $navigationSort = 2;
    protected static ?string $navigationLabel = 'Solicitudes';
    protected static ?string $modelLabel = 'Solicitud';
    protected static ?string $pluralModelLabel = 'Solicitudes';
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-document-text';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Información del Investigador')
                    ->columns(3)
                    ->schema([
                        TextInput::make('user_form_name')
                            ->label('Nombre / Razón Social')
                            ->afterStateHydrated(function (TextInput $component, $state, $record) {
                                if ($record) $component->state($record->user->name);
                                else $component->state(auth()->user()?->name);
                            })
                            ->required()
                            ->disabledOn('edit'),
                            
                        TextInput::make('user_form_documento_identidad')
                            ->label('Documento de Identidad')
                            ->afterStateHydrated(function (TextInput $component, $state, $record) {
                                if ($record) $component->state($record->user->documento_identidad);
                                else $component->state(auth()->user()?->documento_identidad);
                            })
                            ->required()
                            ->disabledOn('edit'),
                            
                        TextInput::make('user_form_email')
                            ->label('Correo Electrónico')
                            ->email()
                            ->afterStateHydrated(function (TextInput $component, $state, $record) {
                                if ($record) $component->state($record->user->email);
                                else $component->state(auth()->user()?->email);
                            })
                            ->disabled(), // Siempre deshabilitado (el email es la cuenta de usuario)
                            
                        TextInput::make('user_form_tipo_usuario')
                            ->label('Tipo de Usuario')
                            ->afterStateHydrated(function (TextInput $component, $state, $record) {
                                if ($record) $component->state($record->user->tipo_usuario);
                                else $component->state(auth()->user()?->tipo_usuario);
                            })
                            ->disabled(), // Siempre deshabilitado (lo asigna el administrador)
                            
                        TextInput::make('user_form_institucion')
                            ->label('Institución / Categoría')
                            ->placeholder('Ej: Facultad de Ciencias Médicas, Hospital Regional...')
                            ->afterStateHydrated(function (TextInput $component, $state, $record) {
                                if ($record) $component->state($record->user->institucion);
                                else $component->state(auth()->user()?->institucion);
                            })
                            ->required()
                            ->disabledOn('edit'),
                            
                        TextInput::make('user_form_especialidad')
                            ->label('Especialidad / Programa')
                            ->placeholder('Ej: Medicina, Especialización en Cirugía...')
                            ->afterStateHydrated(function (TextInput $component, $state, $record) {
                                if ($record) $component->state($record->user->especialidad);
                                else $component->state(auth()->user()?->especialidad);
                            })
                            ->required()
                            ->disabledOn('edit'),
                    ]),

                Wizard::make([
                    Wizard\Step::make('Información Básica')
                        ->icon('heroicon-o-information-circle')
                        ->description('Datos principales del proyecto')
                        ->schema([
                            TextInput::make('titulo')
                                ->label('Título del Proyecto')
                                ->required()
                                ->maxLength(255)
                                ->columnSpanFull()
                                ->extraInputAttributes(['onkeydown' => 'return event.key != "Enter";']),
                            
                            TextInput::make('titulo_publico')
                                ->label('Título Público')
                                ->maxLength(255)
                                ->helperText('Versión simplificada para público general')
                                ->columnSpanFull(),
                            
                            TextInput::make('acronimo')
                                ->label('Acrónimo')
                                ->maxLength(50),
                            
                            Select::make('area_estudio')
                                ->label('Área de Estudio')
                                ->options([
                                    'Ciencias Exactas y Naturales' => 'Ciencias Exactas y Naturales',
                                    'Ingeniería y Tecnología' => 'Ingeniería y Tecnología',
                                    'Ciencias Médicas' => 'Ciencias Médicas',
                                    'Ciencias Agrícolas' => 'Ciencias Agrícolas',
                                    'Ciencias Sociales' => 'Ciencias Sociales',
                                    'Humanidades' => 'Humanidades',
                                ])
                                ->searchable(),
                            
                            TextInput::make('financiamiento')
                                ->label('Fuente de Financiamiento')
                                ->maxLength(255),
                            
                            TextInput::make('tutor')
                            ->label('Tutor/Asesor')
                            ->maxLength(255)
                            ->extraInputAttributes(['onkeydown' => 'return event.key != "Enter";']),
                            
                            Select::make('dependencia')
                                ->label('Unidad Académica (Facultad / Institución)')
                                ->options(function (callable $get) {
                                    $options = [
                                        'Facultad de Ciencias Médicas' => 'Facultad de Ciencias Médicas',
                                        'Facultad de Ciencias y Tecnologías' => 'Facultad de Ciencias y Tecnologías',
                                        'Facultad de Ciencias Económicas' => 'Facultad de Ciencias Económicas',
                                        'Facultad de Ciencias Sociales y Políticas' => 'Facultad de Ciencias Sociales y Políticas',
                                        'Facultad de Ciencias de la Salud' => 'Facultad de Ciencias de la Salud',
                                        'Facultad de Ciencias de la Producción' => 'Facultad de Ciencias de la Producción',
                                        'Facultad de Odontología' => 'Facultad de Odontología',
                                        'Escuela de Posgrado' => 'Escuela de Posgrado',
                                    ];
                                    
                                    // Fetch unique values from database to make custom creations globally available
                                    $dbOptions = \App\Models\Submission::whereNotNull('dependencia')
                                        ->where('dependencia', '!=', '')
                                        ->distinct()
                                        ->pluck('dependencia', 'dependencia')
                                        ->toArray();
                                        
                                    $options = array_merge($options, $dbOptions);

                                    $current = $get('dependencia');
                                    if ($current && !isset($options[$current])) {
                                        $options[$current] = $current;
                                    }
                                    return $options;
                                })
                                ->searchable()
                                ->live()
                                ->required()
                                ->createOptionForm([
                                    \Filament\Forms\Components\TextInput::make('nueva_dependencia')
                                        ->label('Nombrar Nueva Institución / Facultad')
                                        ->required()
                                        ->maxLength(255),
                                ])
                                ->createOptionUsing(function (array $data) {
                                    return $data['nueva_dependencia'];
                                }),
                            
                            Select::make('postgrado')
                                ->label('Carrera / Programa')
                                ->options(function (callable $get) {
                                    $dep = $get('dependencia');
                                    $options = match ($dep) {
                                        'Facultad de Ciencias Médicas' => ['Medicina' => 'Medicina'],
                                        'Facultad de Ciencias y Tecnologías' => [
                                            'Ingeniería en Informática' => 'Ingeniería en Informática',
                                            'Ingeniería Civil' => 'Ingeniería Civil',
                                            'Ingeniería en Electricidad' => 'Ingeniería en Electricidad',
                                            'Ingeniería en Electrónica' => 'Ingeniería en Electrónica',
                                        ],
                                        'Facultad de Ciencias Económicas' => [
                                            'Contaduría Pública' => 'Contaduría Pública',
                                            'Administración de Empresas' => 'Administración de Empresas',
                                            'Economía' => 'Economía',
                                            'Ingeniería Comercial' => 'Ingeniería Comercial',
                                            'Tributación' => 'Tributación',
                                        ],
                                        'Facultad de Ciencias Sociales y Políticas' => [
                                            'Derecho' => 'Derecho',
                                            'Ciencias Políticas' => 'Ciencias Políticas',
                                        ],
                                        'Facultad de Ciencias de la Salud' => [
                                            'Enfermería' => 'Enfermería',
                                            'Licenciatura en Nutrición' => 'Licenciatura en Nutrición',
                                            'Maestría en Administración Hospitalaria y Sistemas de Salud' => 'Maestría en Administración Hospitalaria y Sistemas de Salud',
                                        ],
                                        'Facultad de Ciencias de la Producción' => [
                                            'Ingeniería Agronómica' => 'Ingeniería Agronómica',
                                            'Ingeniería Zootécnica' => 'Ingeniería Zootécnica',
                                            'Veterinaria' => 'Veterinaria',
                                            'Ingeniería Ambiental' => 'Ingeniería Ambiental',
                                            'Ingeniería en Alimentos' => 'Ingeniería en Alimentos',
                                            'Ingeniería Agroforestal' => 'Ingeniería Agroforestal',
                                        ],
                                        'Facultad de Odontología' => [
                                            'Odontología' => 'Odontología',
                                            'Especialización en Implantología Oral' => 'Especialización en Implantología Oral',
                                        ],
                                        'Escuela de Posgrado' => [
                                            'Maestría en Investigación Educativa' => 'Maestría en Investigación Educativa',
                                            'Maestría en Gestión de la Educación Superior' => 'Maestría en Gestión de la Educación Superior',
                                            'Doctorado en Educación' => 'Doctorado en Educación',
                                            'Especialización en Didáctica Universitaria' => 'Especialización en Didáctica Universitaria',
                                        ],
                                        default => [],
                                    };

                                    // Query custom carreras for the selected dependencia, or global if no dep is selected
                                    $query = \App\Models\Submission::whereNotNull('postgrado')->where('postgrado', '!=', '');
                                    if ($dep) {
                                        $query->where('dependencia', $dep);
                                    }
                                    $dbOptions = $query->distinct()->pluck('postgrado', 'postgrado')->toArray();
                                    
                                    $options = array_merge($options, $dbOptions);

                                    $current = $get('postgrado');
                                    if ($current && !isset($options[$current])) {
                                        $options[$current] = $current;
                                    }
                                    return $options;
                                })
                                ->searchable()
                                ->required()
                                ->createOptionForm([
                                    \Filament\Forms\Components\TextInput::make('nuevo_postgrado')
                                        ->label('Nombrar Nueva Carrera / Programa')
                                        ->required()
                                        ->maxLength(255),
                                ])
                                ->createOptionUsing(function (array $data) {
                                    return $data['nuevo_postgrado'];
                                }),
                            
                            TextInput::make('linea_investigacion')
                                ->label('Línea de Investigación')
                                ->maxLength(255),
                            
                            TextInput::make('telefono_investigador')
                                ->label('Teléfono del Investigador')
                                ->tel()
                                ->maxLength(50),
                            
                            TextInput::make('email_investigador')
                                ->label('Email del Investigador')
                                ->email()
                                ->maxLength(255),

                            // Comité — solo visible para presidente en modo edición
                            Select::make('committee_id')
                                ->label('Comité Asignado')
                                ->relationship('committee', 'nombre')
                                ->searchable()
                                ->preload()
                                ->visible(fn () => auth()->user()->hasRole('presidente') || auth()->user()->role === 'presidente')
                                ->dehydrated(),
                        ])->columns(2),

                    Wizard\Step::make('Documentos Requeridos')
                        ->icon('heroicon-o-paper-clip')
                        ->description('Nota: Para ver/descargar los archivos subidos, use la vista "Ver Detalles" (ícono del ojo) de la solicitud en la tabla principal.')
                        ->schema([
                            // Aviso destacado solo en modo edición
                            Placeholder::make('descarga_aviso')
                                ->label('')
                                ->content(new \Illuminate\Support\HtmlString('
                                    <div class="p-4 bg-blue-50 text-blue-800 rounded-lg flex items-center gap-3 border border-blue-200">
                                        <svg class="w-6 h-6 text-blue-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" /></svg>
                                        <div>
                                            <strong>¿Desea descargar estos documentos?</strong><br>
                                            Aunque aquí puede reemplazarlos, la forma más fácil y rápida de descargarlos es cerrando esta vista de Edición (X) y abriendo la sección <strong>"Ver Detalles"</strong> (el botón con el ícono del ojo) en la lista de solicitudes. Allí encontrará botones grandes para descargar cada archivo.
                                        </div>
                                    </div>
                                '))
                                ->columnSpanFull()
                                ->visible(fn ($record) => $record !== null), // Solo mostrar si ya existe la solicitud (modo edición)

                            Section::make('1. Currículum Vitae')
                                ->description('CV del investigador principal.')
                                ->schema([
                                    TextInput::make('archivo_cv')
                                        ->label('Enlace Perfil CVpy')
                                        ->helperText('Pegue el enlace de su perfil en https://cv.conacyt.gov.py')
                                        ->url()
                                        ->required()
                                        ->placeholder('https://cv.conacyt.gov.py/su-usuario'),
                                ])->columns(1),

                             Section::make('2. Formularios y Constancias')
                                ->schema([
                                    FileUpload::make('formulario_cei')
                                        ->label('Formulario CEI')
                                        ->helperText('Formulario de solicitud inicial del CEI')
                                        ->acceptedFileTypes([
                                            'application/pdf',
                                            'application/msword',
                                            'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
                                        ])
                                        ->maxSize(5120)
                                        ->downloadable()
                                        ->openable()
                                        ->disk('public')
                                        ->directory('submissions/formularios'),

                                    FileUpload::make('fotocopia_dni')
                                        ->label('Fotocopia de DNI')
                                        ->helperText('Cédula de Identidad del investigador')
                                        ->acceptedFileTypes(['application/pdf', 'image/*'])
                                        ->maxSize(2048)
                                        ->downloadable()
                                        ->openable()
                                        ->disk('public')
                                        ->directory('submissions/dni'),

                                    FileUpload::make('constancia_alumno')
                                        ->label('Constancia Investigador')
                                        ->helperText('Emitida por el Rectorado y/o Unidad Académica correspondiente')
                                        ->acceptedFileTypes([
                                            'application/pdf',
                                            'application/msword',
                                            'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
                                        ])
                                        ->maxSize(2048)
                                        ->downloadable()
                                        ->openable()
                                        ->directory('submissions/constancias'),
                                ])->columns(3),

                            Section::make('3. Protocolo y Declaración')
                                ->schema([
                                    FileUpload::make('archivo_trabajo')
                                        ->label('Trabajo de Investigación / Trabajo Final')
                                        ->helperText('El documento completo del trabajo de investigación')
                                        ->acceptedFileTypes(['application/pdf'])
                                        ->helperText('Solo se aceptan archivos en formato PDF.')
                                        ->maxSize(10240)
                                        ->downloadable()
                                        ->openable()
                                        ->disk('public')
                                        ->directory('submissions/trabajos'),

                                    FileUpload::make('protocolo_digital')
                                        ->label('Protocolo en Formato Digital')
                                        ->acceptedFileTypes(['application/pdf'])
                                        ->helperText('Si su documento original está en Word, guárdelo como PDF antes de subirlo.')
                                        ->maxSize(10240)
                                        ->downloadable()
                                        ->openable()
                                        ->disk('public')
                                        ->directory('submissions/protocolos'),

                                    FileUpload::make('declaracion_conflictos')
                                        ->label('Declaración de Conflicto de Intereses y Financiamiento')
                                        ->acceptedFileTypes(['application/pdf'])
                                        ->maxSize(2048)
                                        ->downloadable()
                                        ->openable()
                                        ->disk('public')
                                        ->directory('submissions/declaraciones'),
                                ])->columns(2),
                        ]),
                ])->columnSpanFull(),
            ]);
    }


    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Tabs::make('Detalles del Protocolo')
                    ->tabs([
                        Tabs\Tab::make('Dictamen Final')
                            ->icon('heroicon-m-document-check')
                            ->visible(fn ($record) => $record->dictamen_number !== null)
                            ->schema([
                                Section::make('Resolución Oficial')
                                    ->description('Información del dictamen definitivo emitido por el CEI')
                                    ->schema([
                                        Grid::make(2)
                                            ->schema([
                                                TextEntry::make('dictamen_full')
                                                    ->label('Número de Dictamen')
                                                    ->weight('bold')
                                                    ->size('lg')
                                                    ->color('primary'),
                                                TextEntry::make('dictamen_issued_at')
                                                    ->label('Fecha de Emisión')
                                                    ->dateTime('d/m/Y'),
                                            ]),
                                        TextEntry::make('titulo')
                                            ->label('Nombre del Trabajo')
                                            ->weight('bold'),
                                        TextEntry::make('dictamen_verdict')
                                            ->label('Veredicto y Observaciones Finales')
                                            ->prose(),
                                    ])->columns(1),
                            ]),
                        
                        Tabs\Tab::make('Información General')
                            ->icon('heroicon-m-information-circle')
                            ->schema([
                                Grid::make(3)
                                    ->schema([
                                        TextEntry::make('titulo')->label('Título')->columnSpanFull(),
                                        TextEntry::make('user.name')->label('Investigador'),
                                        TextEntry::make('committee.nombre')->label('Comité'),
                                        TextEntry::make('currentStatus.nombre')
                                            ->label('Estado Actual')
                                            ->badge()
                                            ->color(fn ($state) => match ($state) {
                                                'Aprobado' => 'success',
                                                'Aprobado con Modificaciones' => 'info',
                                                'Rechazado' => 'danger',
                                                'Pendiente' => 'warning',
                                                'En Revisión' => 'primary',
                                                default => 'gray',
                                            })
                                            ->weight('bold')
                                            ->size('lg'),
                                    ]),
                                Section::make('Fechas y Plazos')
                                    ->schema([
                                        TextEntry::make('submitted_at')->label('Fecha de Envío')->dateTime(),
                                        TextEntry::make('deadline_committee_at')->label('Límite del Comité')->dateTime(),
                                        TextEntry::make('deadline_student_at')->label('Límite de Modificaciones')->dateTime(),
                                        TextEntry::make('deadline_president_at')->label('Límite Dictamen Final')->dateTime(),
                                    ])->columns(4),
                            ]),

                        Tabs\Tab::make('Investigador Principal')
                            ->icon('heroicon-m-user')
                            ->schema([
                                Grid::make(3)
                                    ->schema([
                                        TextEntry::make('user.name')->label('Nombre / Razón Social')->weight('bold'),
                                        TextEntry::make('user.documento_identidad')->label('Documento de Identidad'),
                                        TextEntry::make('user.email')->label('Correo Electrónico')->icon('heroicon-m-envelope'),
                                    ]),
                                Grid::make(3)
                                    ->schema([
                                        TextEntry::make('user.tipo_usuario')->label('Tipo de Usuario')->badge(),
                                        TextEntry::make('user.institucion')->label('Institución / Categoría'),
                                        TextEntry::make('user.especialidad')->label('Especialidad / Programa'),
                                    ]),
                                Section::make('Contacto Adicional (Formulario)')
                                    ->schema([
                                        TextEntry::make('telefono_investigador')->label('Teléfono de Contacto (Protocolo)')->icon('heroicon-m-phone'),
                                        TextEntry::make('email_investigador')->label('Email Secundario (Protocolo)')->icon('heroicon-m-envelope'),
                                    ])->columns(2),
                            ]),

                        Tabs\Tab::make('Documentos Adjuntos')
                            ->icon('heroicon-m-paper-clip')
                            ->schema([
                                Grid::make(3)
                                    ->schema([
                                        TextEntry::make('protocolo_digital')
                                            ->label('Protocolo Digital')
                                            ->icon(fn ($state) => $state ? 'heroicon-m-arrow-down-tray' : 'heroicon-m-x-mark')
                                            ->color(fn ($state) => $state ? 'primary' : 'gray')
                                            ->formatStateUsing(fn ($state) => $state ? 'Descargar PDF/Word' : 'No adjunto')
                                            ->default('No adjunto')
                                            ->url(fn ($state) => $state ? asset('storage/' . $state) : null, true)
                                            ->openUrlInNewTab(),
                                            
                                        TextEntry::make('archivo_trabajo')
                                            ->label('Trabajo Completo')
                                            ->icon(fn ($state) => $state ? 'heroicon-m-arrow-down-tray' : 'heroicon-m-x-mark')
                                            ->color(fn ($state) => $state ? 'primary' : 'gray')
                                            ->formatStateUsing(fn ($state) => $state ? 'Descargar Trabajo' : 'No adjunto')
                                            ->default('No adjunto')
                                            ->url(fn ($state) => $state ? asset('storage/' . $state) : null, true)
                                            ->openUrlInNewTab(),
                                            
                                        TextEntry::make('formulario_cei')
                                            ->label('Formulario CEI')
                                            ->icon(fn ($state) => $state ? 'heroicon-m-arrow-down-tray' : 'heroicon-m-x-mark')
                                            ->color(fn ($state) => $state ? 'primary' : 'gray')
                                            ->formatStateUsing(fn ($state) => $state ? 'Descargar Formulario' : 'No adjunto')
                                            ->default('No adjunto')
                                            ->url(fn ($state) => $state ? asset('storage/' . $state) : null, true)
                                            ->openUrlInNewTab(),
                                            
                                        TextEntry::make('archivo_cv')
                                            ->label('Perfil CVpy')
                                            ->icon('heroicon-m-link')
                                            ->color('primary')
                                            ->formatStateUsing(fn ($state) => 'Ver Perfil CVpy')
                                            ->url(fn ($state) => $state, true)
                                            ->openUrlInNewTab(),
                                            
                                        TextEntry::make('constancia_alumno')
                                            ->label('Constancia Investigador')
                                            ->icon(fn ($state) => $state ? 'heroicon-m-arrow-down-tray' : 'heroicon-m-x-mark')
                                            ->color(fn ($state) => $state ? 'primary' : 'gray')
                                            ->formatStateUsing(fn ($state) => $state ? 'Descargar Constancia' : 'No adjunto')
                                            ->default('No adjunto')
                                            ->url(fn ($state) => $state ? asset('storage/' . $state) : null, true)
                                            ->openUrlInNewTab(),
                                            
                                        TextEntry::make('fotocopia_dni')
                                            ->label('DNI')
                                            ->icon(fn ($state) => $state ? 'heroicon-m-arrow-down-tray' : 'heroicon-m-x-mark')
                                            ->color(fn ($state) => $state ? 'primary' : 'gray')
                                            ->formatStateUsing(fn ($state) => $state ? 'Descargar DNI' : 'No adjunto')
                                            ->default('No adjunto')
                                            ->url(fn ($state) => $state ? asset('storage/' . $state) : null, true)
                                            ->openUrlInNewTab(),
                                            
                                        TextEntry::make('declaracion_conflictos')
                                            ->label('Decl. Conflictos')
                                            ->icon(fn ($state) => $state ? 'heroicon-m-arrow-down-tray' : 'heroicon-m-x-mark')
                                            ->color(fn ($state) => $state ? 'primary' : 'gray')
                                            ->formatStateUsing(fn ($state) => $state ? 'Descargar Declaración' : 'No adjunto')
                                            ->default('No adjunto')
                                            ->url(fn ($state) => $state ? asset('storage/' . $state) : null, true)
                                            ->openUrlInNewTab(),
                                    ]),
                            ]),
                            
                        Tabs\Tab::make('Cuerpo del Trabajo')
                            ->icon('heroicon-m-book-open')
                            ->schema([
                                TextEntry::make('resumen')->label('Resumen')->prose(),
                            ]),


                        Tabs\Tab::make('Evaluaciones')
                            ->icon('heroicon-m-clipboard-document-check')
                            ->schema([
                                TextEntry::make('evaluations_count_summary')
                                    ->label('Progreso de Evaluaciones')
                                    ->badge()
                                    ->color('warning'),
                            ])
                            ->visible(fn ($record) => $record->committee_id !== null),
                    ])->columnSpanFull()
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('titulo')
                    ->label('Título')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->limit(50),
                
                TextColumn::make('user.name')
                    ->label('Investigador')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('gray'),
                
                TextColumn::make('committee.nombre')
                    ->label('Comité')
                    ->searchable()
                    ->badge()
                    ->color('info'),
                
                TextColumn::make('evaluations_count_summary')
                    ->label('Evaluaciones')
                    ->badge()
                    ->color(fn ($state) => $state === 'Sin Comité' ? 'gray' : 'warning'),
                
                TextColumn::make('currentStatus.nombre')
                    ->label('Estado')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'Pendiente' => 'warning',
                        'En Revisión' => 'primary',
                        'Dictamen de Aprobación' => 'success',
                        'Aprobación Condicionada' => 'info',
                        'No Aprobación' => 'danger',
                        'No Aplica' => 'gray',
                        default => 'gray',
                    }),
                
                TextColumn::make('submitted_at')
                    ->label('Enviado')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),

                TextColumn::make('deadline_committee_at')
                    ->label('Límite Comité')
                    ->dateTime('d/m/Y')
                    ->color(fn ($record) => $record?->deadline_committee_at && $record->deadline_committee_at->isPast() ? 'danger' : 'gray')
                    ->hidden(fn ($record) => !$record?->deadline_committee_at || $record?->current_status_id != 1),

                TextColumn::make('deadline_student_at')
                    ->label('Límite Investigador')
                    ->dateTime('d/m/Y')
                    ->color(fn ($record) => $record?->deadline_student_at && $record->deadline_student_at->isPast() ? 'danger' : 'warning')
                    ->hidden(fn ($record) => !$record?->deadline_student_at || $record?->currentStatus?->nombre != 'Aprobación Condicionada'),

                TextColumn::make('deadline_president_at')
                    ->label('Límite Dictamen')
                    ->dateTime('d/m/Y')
                    ->color(fn ($record) => $record?->deadline_president_at && $record->deadline_president_at->isPast() ? 'danger' : 'info')
                    ->hidden(fn ($record) => !$record?->deadline_president_at || $record?->current_status_id == 3 || $record?->current_status_id == 5),
            ])
            ->filters([
                SelectFilter::make('current_status_id')
                    ->label('Estado')
                    ->relationship('currentStatus', 'nombre'),
                
                SelectFilter::make('committee_id')
                    ->label('Comité')
                    ->relationship('committee', 'nombre'),
            ])
            ->actions([
                Action::make('evaluar')
                    ->label('Evaluar')
                    ->icon('heroicon-o-clipboard-document-check')
                    ->color('success')
                    ->url(fn ($record) => \App\Filament\Resources\EvaluationResource::getUrl('create', ['submission_id' => $record->id]))
                    ->visible(fn ($record) => 
                        $record->current_status_id != 6 &&
                        ((auth()->user()->hasRole('presidente') || auth()->user()->role === 'presidente') ||
                        ($record->committee_id && (
                            $record->committee->coordinador_id === auth()->id() ||
                            $record->committee->members()->where('users.id', auth()->id())->exists()
                        ))) &&
                        !\App\Models\Evaluation::where('submission_id', $record->id)->where('user_id', auth()->id())->exists()
                    ),

                Action::make('asignar_comite')
                    ->label('Asignar Comité')
                    ->icon('heroicon-o-users')
                    ->color('warning')
                    ->hidden(fn ($record) => 
                        $record->current_status_id == 6 ||
                        (auth()->user()->role !== 'presidente' && !auth()->user()->hasRole('presidente')) || 
                        $record->committee_id !== null
                    )
                    ->form([
                        Select::make('committee_id')
                            ->label('Seleccionar Comité Evaluador')
                            ->options(\App\Models\Committee::where('activo', true)->pluck('nombre', 'id'))
                            ->required(),
                    ])
                    ->action(function ($record, array $data) {
                        $record->update([
                            'committee_id' => $data['committee_id'],
                        ]);

                        // Reload fresh committee with all members
                        $committee = \App\Models\Committee::with(['members', 'coordinador'])->find($data['committee_id']);

                        // Collect all users to notify (members + coordinator)
                        $usersToNotify = collect();
                        if ($committee) {
                            $usersToNotify = $committee->members;
                            if ($committee->coordinador && !$usersToNotify->contains('id', $committee->coordinador->id)) {
                                $usersToNotify->push($committee->coordinador);
                            }
                        }

                        // Send DB notification to every committee member
                        foreach ($usersToNotify as $member) {
                            Notification::make()
                                ->title('Nueva Solicitud Asignada')
                                ->body("Se te ha asignado una nueva solicitud para evaluar: **{$record->titulo}**")
                                ->icon('heroicon-o-document-text')
                                ->iconColor('warning')
                                ->actions([
                                    \Filament\Actions\Action::make('ver')
                                        ->label('Ver Solicitud')
                                        ->url(\App\Filament\Resources\SubmissionResource::getUrl('view', ['record' => $record->id]))
                                        ->button(),
                                ])
                                ->sendToDatabase($member);
                        }

                        Notification::make()
                            ->title('Comité Asignado Exitosamente')
                            ->body("El comité \"{$committee?->nombre}\" fue notificado.")
                            ->success()
                            ->send();
                    }),
                
                Action::make('emitir_dictamen')
                    ->label('Emitir Dictamen')
                    ->icon('heroicon-o-document-check')
                    ->color('success')
                    ->visible(function ($record) {
                        $user = auth()->user();
                        $isPresidente = $user->role === 'presidente' || $user->hasRole('presidente');
                        if (!$isPresidente) return false;

                        // Si ya es Aprobado (3) o No Aprobado (5), ya NO se puede emitir de nuevo
                        if (in_array($record->current_status_id, [3, 5])) return false;

                        // Si es Aprobación Condicionada (4), el presidente PUEDE emitir el dictamen final 
                        // (tras revisar las correcciones del investigador)
                        if ($record->current_status_id == 4) return true;

                        // Para el flujo inicial (Pendiente/Revisión), requiere todas las evaluaciones
                        $committeeMembersCount = $record->committee?->members()->count() ?? 0;
                        $evaluationsCount = $record->evaluations()->count();

                        return $committeeMembersCount > 0 && $evaluationsCount >= $committeeMembersCount;
                    })
                    ->form([
                        Placeholder::make('progress_summary')
                            ->label('Resumen de Evaluaciones')
                            ->content(fn ($record) => "Todas las evaluaciones ({$record->evaluations()->count()}) han sido recibidas.")
                            ->hint('Proceda con el dictamen final.')
                            ->hintColor('success'),

                        Select::make('current_status_id')
                            ->label('Veredicto Final')
                            ->options([
                                3 => 'Dictamen de Aprobación',
                                4 => 'Aprobación Condicionada',
                                5 => 'No Aprobación',
                            ])
                            ->required()
                            ->live()
                            ->afterStateUpdated(function ($state, $set) {
                                $messages = [
                                    3 => 'El estudio cumple con las aspectos éticos y puede iniciar su ejecución.',
                                    4 => 'El investigador debe corregir ciertos aspectos y/o adjuntar documentos para obtener la aprobación.',
                                    5 => 'El estudio no cumple con los aspectos éticos requeridos.',
                                ];
                                if (isset($messages[$state])) {
                                    $set('dictamen_verdict', $messages[$state]);
                                }
                            }),

                        TextInput::make('dictamen_number')
                            ->label('Número de Dictamen')
                            ->default(fn () => Submission::getNextDictamenNumber())
                            ->readOnly()
                            ->required()
                            ->visible(fn ($get) => $get('current_status_id') == 3),
                        TextInput::make('dictamen_year')
                            ->label('Año')
                            ->default(date('Y'))
                            ->readOnly()
                            ->required()
                            ->visible(fn ($get) => $get('current_status_id') == 3),
                        Textarea::make('dictamen_verdict')
                            ->label('Veredicto')
                            ->required()
                            ->rows(5),
                    ])
                    ->action(function ($record, array $data) {
                        $newStatus = SubmissionStatus::find($data['current_status_id']);

                        $isAprobado = $data['current_status_id'] == 3;

                        $record->update([
                            'dictamen_number' => $isAprobado ? $data['dictamen_number'] : null,
                            'dictamen_year' => $isAprobado ? $data['dictamen_year'] : null,
                            'dictamen_verdict' => $data['dictamen_verdict'],
                            'current_status_id' => $data['current_status_id'],
                            'dictamen_issued_at' => now(),
                        ]);

                        // Lógica de plazos adicionales si requiere modificaciones
                        // Lógica de plazos adicionales si requiere modificaciones (Aprobación Condicionada)
                        if ($newStatus && $newStatus->id == 4) {
                            $record->update([
                                'deadline_student_at' => now()->addDays(15),
                            ]);
                        }

                        // 1. Notificación para el investigador (en la base de datos)
                        Notification::make()
                            ->title('Dictamen Emitido')
                            ->body("Se ha emitido el dictamen para su protocolo \"{$record->titulo}\". Estado: {$newStatus?->nombre}.")
                            ->icon('heroicon-o-document-check')
                            ->iconColor(match($newStatus?->nombre) {
                                'Dictamen de Aprobación' => 'success',
                                'Aprobación Condicionada' => 'warning',
                                'No Aprobación' => 'danger',
                                default => 'info',
                            })
                            ->actions([
                                \Filament\Actions\Action::make('ver')
                                    ->label('Ver Detalles')
                                    ->url(\App\Filament\Resources\SubmissionResource::getUrl('view', ['record' => $record->id]))
                                    ->button(),
                            ])
                            ->sendToDatabase($record->user)
                            ->send();

                        // 2. Toast de confirmación para el presidente
                        Notification::make()
                            ->title('Dictamen emitido correctamente')
                            ->body("El investigador {$record->user->name} fue notificado.")
                            ->success()
                            ->send();
                    }),

                Action::make('no_aplica')
                    ->label('No Aplica')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->hidden(fn ($record) => 
                        (auth()->user()->role !== 'presidente' && !auth()->user()->hasRole('presidente')) || 
                        $record->current_status_id != 1
                    )
                    ->form([
                        Textarea::make('comment')
                            ->label('Observación / Comentario')
                            ->placeholder('Explique por qué no aplica esta solicitud...')
                            ->required()
                            ->rows(3),
                    ])
                    ->action(function ($record, array $data) {
                        $record->update([
                            'current_status_id' => 6, // No Aplica
                            'dictamen_verdict' => $data['comment'], // Reutilizamos este campo para la observación
                        ]);

                        Notification::make()
                            ->title('Solicitud marcada como No Aplica')
                            ->body("Se ha notificado al investigador con el comentario adjunto.")
                            ->danger()
                            ->send();
                        
                        // Opcional: Notificar al usuario por base datos
                        Notification::make()
                            ->title('Solicitud No Aplica')
                            ->body("Su solicitud '{$record->titulo}' ha sido marcada como 'No Aplica'. Motivo: {$data['comment']}")
                            ->danger()
                            ->sendToDatabase($record->user);
                    }),


                Action::make('descargar_plantilla_dictamen')
                    ->label('Ver / Imprimir Dictamen')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('gray')
                    ->visible(function ($record) {
                        $user = auth()->user();
                        $isPresidente = $user->role === 'presidente' || $user->hasRole('presidente');
                        return $isPresidente && $record->dictamen_number !== null;
                    })
                    ->url(fn ($record) => route('dictamen.preview', $record->id, false))
                    ->openUrlInNewTab(),

                Action::make('subir_dictamen_firmado')
                    ->label('Subir Dictamen Firmado')
                    ->icon('heroicon-o-arrow-up-tray')
                    ->color('primary')
                    ->visible(function ($record) {
                        $user = auth()->user();
                        $isPresidente = $user->role === 'presidente' || $user->hasRole('presidente');
                        return $isPresidente && $record->dictamen_number !== null;
                    })
                    ->form([
                        FileUpload::make('dictamen_pdf_path')
                            ->label('Archivo del Dictamen Firmado (Solo PDF)')
                            ->disk('public')
                            ->directory('dictamenes_firmados')
                            ->acceptedFileTypes(['application/pdf'])
                            ->maxSize(10240) // 10MB
                            ->required(),
                        Toggle::make('dictamen_is_signed')
                            ->label('¿Confirma que este documento ha sido firmado?')
                            ->required()
                            ->accepted()
                            ->live()
                            ->validationMessages([
                                'accepted' => 'Es obligatorio confirmar que el dictamen ha sido firmado.',
                            ]),
                        Placeholder::make('sign_alert')
                            ->content(new \Illuminate\Support\HtmlString('<div style="color: #c53030; background: #fff5f5; border: 1px solid #feb2b2; padding: 10px; border-radius: 8px; font-weight: 600;">⚠️ Atención: Debe marcar la casilla anterior para confirmar la firma del documento.</div>'))
                            ->hidden(fn ($get) => $get('dictamen_is_signed') === true),
                    ])
                    ->action(function ($record, array $data) {
                        $record->update([
                            'dictamen_pdf_path' => $data['dictamen_pdf_path'],
                            'dictamen_is_signed' => $data['dictamen_is_signed'],
                        ]);

                        Notification::make()
                            ->title('Dictamen Subido')
                            ->body('El dictamen firmado ha sido guardado exitosamente.')
                            ->success()
                            ->send();
                    }),

                Action::make('descargar_dictamen_aprobado')
                    ->label('Descargar Dictamen')
                    ->icon('heroicon-o-document-check')
                    ->color('success')
                    ->visible(function ($record) {
                        // Visible for the owner (student/investigator) if dictamen is signed
                        $user = auth()->user();
                        return $user->id === $record->user_id && $record->dictamen_is_signed && $record->dictamen_pdf_path;
                    })
                    ->action(function ($record) {
                        if (!Storage::disk('public')->exists($record->dictamen_pdf_path)) {
                            Notification::make()
                                ->title('Archivo no encontrado')
                                ->body('El archivo del dictamen no se encuentra en el servidor.')
                                ->danger()
                                ->send();
                            return;
                        }
                        return response()->download(Storage::disk('public')->path($record->dictamen_pdf_path));
                    }),
                
                ViewAction::make(),
                EditAction::make(),
            ])
            ->defaultSort('submitted_at', 'desc');
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $query = parent::getEloquentQuery()
            ->select('submissions.*')
            ->with(['user', 'committee.members', 'currentStatus'])
            ->withCount('evaluations');

        $user = auth()->user();

        // Investigadores y Miembros de comité
        // Si no es presidente ni admin, aplicamos filtros de visibilidad combinados
        if (!$user->hasRole(['presidente', 'admin']) && $user->role !== 'presidente' && $user->role !== 'admin') {
            
            $query->where(function ($q) use ($user) {
                $hasConditions = false;

                // Condición 1: Si es investigador, puede ver sus propias solicitudes
                if ($user->hasRole(['alumno investigador', 'docente investigador', 'investigador']) || $user->role === 'investigador') {
                    $q->where('user_id', $user->id);
                    $hasConditions = true;
                }

                // Condición 2: Si está asignado a un comité (como coordinador o miembro), ve las de su comité
                $committeeIds = $user->committees()->pluck('committees.id');
                $coordinatedIds = $user->coordinatedCommittees()->pluck('committees.id');
                $allMyCommittees = $committeeIds->merge($coordinatedIds)->unique();

                if ($allMyCommittees->isNotEmpty()) {
                    if ($hasConditions) {
                        $q->orWhereIn('committee_id', $allMyCommittees);
                    } else {
                        $q->whereIn('committee_id', $allMyCommittees);
                    }
                    $hasConditions = true;
                }

                // Si no es investigador ni tiene comités asignados, no ve nada
                if (!$hasConditions) {
                    $q->whereNull('id');
                }
            });
        }

        \Illuminate\Support\Facades\Log::info('Filament Query SQL for User ' . $user->id . ': ' . $query->toSql());
        \Illuminate\Support\Facades\Log::info('Bindings: ', $query->getBindings());
        \Illuminate\Support\Facades\Log::info('Roles User: ' . json_encode($user->getRoleNames()));
        \Illuminate\Support\Facades\Log::info('Committees ID: ' . json_encode($user->committees()->pluck('committees.id')));

        return $query;
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\HistoryRelationManager::class,
            RelationManagers\EvaluationsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSubmissions::route('/'),
            'create' => Pages\CreateSubmission::route('/create'),
            'view' => Pages\ViewSubmission::route('/{record}'),
            'edit' => Pages\EditSubmission::route('/{record}/edit'),
        ];
    }
}

