<?php

namespace App\Filament\Admin\Resources\Complaints;

use App\Filament\Admin\Resources\Complaints\Pages\ManageComplaints;
use App\Models\Complaint;
use App\Models\Department;
use BackedEnum;
use Filament\Actions\DeleteBulkAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class ComplaintResource extends Resource
{
    protected static ?string $model = Complaint::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedExclamationTriangle;

    protected static ?string $navigationLabel = 'Keluhan';
    protected static ?string $modelLabel = 'Keluhan';
    protected static ?string $pluralModelLabel = 'Keluhan';
    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Sumber Keluhan')
                ->schema([
                    Select::make('source')
                        ->label('Sumber Keluhan')
                        ->options([
                            'direct'         => 'Direct / Komplain Langsung',
                            'call_center'    => 'Call Center',
                            'google_form'    => 'Formulir Google Form',
                            'google_review'  => 'Google Review',
                            'instagram_dm'   => 'DM Sosial Media',
                            'sosmed_comment' => 'Komentar di Sosial Media',
                            'mobile_jkn'     => 'Aplikasi Mobile JKN',
                            'elapor'         => 'e-Lapor',
                            'kotak_saran'    => 'Kotak Saran',
                            'lainnya'        => 'Lain-lain',
                        ])
                        ->required(),
                    Textarea::make('source_details')
                        ->label('Detail Sumber')
                        ->rows(2),
                ])
                ->columns(2),

            Section::make('Data Pelapor')
                ->schema([
                    TextInput::make('reporter_name')->label('Nama Pelapor')->required(),
                    TextInput::make('reporter_phone')->label('No. HP')->tel()->required(),
                    TextInput::make('reporter_username')->label('Username'),
                    TextInput::make('reporter_nik')->label('NIK'),
                    DatePicker::make('reporter_birth_date')->label('Tanggal Lahir'),
                    Textarea::make('reporter_address')->label('Alamat')->rows(2),
                ])
                ->columns(2),

            Section::make('Detail Keluhan')
                ->schema([
                    Select::make('complaint_type')
                        ->label('Jenis Keluhan')
                        ->options([
                            'pelayanan'    => 'Pelayanan',
                            'fasilitas'    => 'Fasilitas',
                            'administrasi' => 'Administrasi',
                            'lainnya'      => 'Lainnya',
                        ])
                        ->required(),
                    Select::make('complaint_location')
                        ->label('Lokasi Kejadian')
                        ->options([
                            'Tidak Spesifik' => 'Tidak Spesifik',
                            'Klinik' => [
                                'Klinik Anak'                                    => 'Klinik Anak',
                                'Klinik Bedah Anak'                              => 'Klinik Bedah Anak',
                                'Klinik Bedah'                                   => 'Klinik Bedah',
                                'Klinik Bedah Mulut'                             => 'Klinik Bedah Mulut',
                                'Klinik Bedah Saraf'                             => 'Klinik Bedah Saraf',
                                'Klinik Obgyn (Kandungan)'                       => 'Klinik Obgyn (Kandungan)',
                                'Klinik Gigi dan Mulut'                          => 'Klinik Gigi dan Mulut',
                                'Klinik Gizi'                                    => 'Klinik Gizi',
                                'Klinik Hemato Onkologi (Kemoterapi)'            => 'Klinik Hemato Onkologi (Kemoterapi)',
                                'Klinik Jantung'                                 => 'Klinik Jantung',
                                'Klinik Kardiologi Anak (Jantung Anak)'          => 'Klinik Kardiologi Anak (Jantung Anak)',
                                'Klinik Kemuning'                                => 'Klinik Kemuning',
                                'Klinik Kulit dan Kelamin'                       => 'Klinik Kulit dan Kelamin',
                                'Klinik Mata'                                    => 'Klinik Mata',
                                'Klinik Orthopedi'                               => 'Klinik Orthopedi',
                                'Klinik Penyakit Dalam'                          => 'Klinik Penyakit Dalam',
                                'Klinik Psikiatri'                               => 'Klinik Psikiatri',
                                'Klinik Saraf'                                   => 'Klinik Saraf',
                                'Klinik THT'                                     => 'Klinik THT',
                                'Klinik Eksekutif'                               => 'Klinik Eksekutif',
                            ],
                            'Rawat Inap' => [
                                'Rawat Inap Mawar'                               => 'Rawat Inap Mawar',
                                'Rawat Inap Melati'                              => 'Rawat Inap Melati',
                                'Rawat Inap Kenanga'                             => 'Rawat Inap Kenanga',
                                'Rawat Inap Anyelir'                             => 'Rawat Inap Anyelir',
                                'Rawat Inap Dahlia'                              => 'Rawat Inap Dahlia',
                                'Rawat Inap Camelia'                             => 'Rawat Inap Camelia',
                                'Rawat Inap Bougenville'                         => 'Rawat Inap Bougenville',
                                'Rawat Inap Lavender/Wijaya Kusuma'              => 'Rawat Inap Lavender/Wijaya Kusuma',
                                'Rawat Inap Rosella'                             => 'Rawat Inap Rosella',
                                'Rawat Inap Anggrek'                             => 'Rawat Inap Anggrek',
                                'Rawat Inap Flamboyan'                           => 'Rawat Inap Flamboyan',
                            ],
                            'Instalasi / Unit' => [
                                'Ruang Intensif (ICU / NICU / PICU)'             => 'Ruang Intensif (ICU / NICU / PICU)',
                                'Instalasi Gawat Darurat (IGD)'                  => 'Instalasi Gawat Darurat (IGD)',
                                'PONEK IGD'                                      => 'PONEK IGD',
                                'Laboratorium'                                   => 'Laboratorium',
                                'Lab. Patologi Anatomi'                          => 'Lab. Patologi Anatomi',
                                'Ruang Hemodialisa'                              => 'Ruang Hemodialisa',
                                'Ruang Operasi (OK)'                             => 'Ruang Operasi (OK)',
                                'Radiologi'                                      => 'Radiologi',
                                'Instalasi Farmasi'                              => 'Instalasi Farmasi',
                            ],
                            'Pendaftaran / Umum' => [
                                'Pendaftaran IGD'                                => 'Pendaftaran IGD',
                                'Pendaftaran Rawat Jalan'                        => 'Pendaftaran Rawat Jalan',
                                'Tempat Pendaftaran Pasien Rawat Inap (TPPRI)'   => 'Tempat Pendaftaran Pasien Rawat Inap (TPPRI)',
                                'Lobby Utama/Pusat Informasi'                    => 'Lobby Utama/Pusat Informasi',
                                'Parkir'                                         => 'Parkir',
                                'Masjid Al-Ikhlas RSUD Oto Iskandar Di Nata'    => 'Masjid Al-Ikhlas RSUD Oto Iskandar Di Nata',
                                'Basement'                                       => 'Basement',
                                'Management (Lantai 4)'                          => 'Management (Lantai 4)',
                            ],
                        ])
                        ->searchable(),
                    DateTimePicker::make('incident_date')->label('Tanggal Kejadian'),
                    Textarea::make('complaint_description')
                        ->label('Uraian Keluhan')
                        ->required()
                        ->rows(4)
                        ->columnSpanFull(),
                ])
                ->columns(2),

            Section::make('Penugasan')
                ->schema([
                    Select::make('assigned_to_department_id')
                        ->label('Ditugaskan ke')
                        ->options(Department::pluck('name', 'id'))
                        ->searchable(),
                    Select::make('priority')
                        ->label('Prioritas')
                        ->options([
                            'low'    => 'Rendah',
                            'medium' => 'Sedang',
                            'high'   => 'Tinggi',
                            'urgent' => 'Mendesak',
                        ])
                        ->default('medium'),
                    Select::make('status')
                        ->label('Status')
                        ->options([
                            'pending'     => 'Menunggu',
                            'in_progress' => 'Diproses',
                            'resolved'    => 'Selesai',
                            'rejected'    => 'Ditolak',
                        ])
                        ->default('pending'),
                    Textarea::make('internal_notes')->label('Catatan Internal')->rows(3),
                ])
                ->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('complaint_number')
                    ->label('No. Keluhan')
                    ->searchable()
                    ->sortable(),

                BadgeColumn::make('source')
                    ->label('Sumber')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'direct'         => 'Direct',
                        'call_center'    => 'Call Center',
                        'google_form'    => 'Google Form',
                        'google_review'  => 'Google Review',
                        'instagram_dm'   => 'DM Sosmed',
                        'sosmed_comment' => 'Komentar Sosmed',
                        'mobile_jkn'     => 'Mobile JKN',
                        'elapor'         => 'e-Lapor',
                        'kotak_saran'    => 'Kotak Saran',
                        'lainnya'        => 'Lain-lain',
                        default          => $state,
                    })
                    ->colors([
                        'success' => 'google_review',
                        'warning' => fn ($state) => in_array($state, ['instagram_dm', 'sosmed_comment']),
                        'primary' => fn ($state) => in_array($state, ['call_center', 'direct']),
                        'info'    => fn ($state) => in_array($state, ['mobile_jkn', 'elapor', 'google_form']),
                        'secondary' => fn ($state) => in_array($state, ['kotak_saran', 'lainnya']),
                    ]),

                TextColumn::make('reporter_name')
                    ->label('Pelapor')
                    ->searchable()
                    ->limit(20),

                BadgeColumn::make('complaint_type')
                    ->label('Jenis')
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),

                TextColumn::make('complaint_description')
                    ->label('Keluhan')
                    ->limit(35),

                TextColumn::make('assignedToDepartment.name')
                    ->label('Ditugaskan ke')
                    ->limit(25),

                BadgeColumn::make('status')
                    ->label('Status')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending'     => 'Menunggu',
                        'in_progress' => 'Diproses',
                        'resolved'    => 'Selesai',
                        'rejected'    => 'Ditolak',
                        default       => $state,
                    })
                    ->colors([
                        'warning' => 'pending',
                        'primary' => 'in_progress',
                        'success' => 'resolved',
                        'danger'  => 'rejected',
                    ]),

                TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->dateTime('d/m/Y')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('source')
                    ->label('Sumber')
                    ->options([
                        'direct'         => 'Direct / Langsung',
                        'call_center'    => 'Call Center',
                        'google_form'    => 'Formulir Google Form',
                        'google_review'  => 'Google Review',
                        'instagram_dm'   => 'DM Sosial Media',
                        'sosmed_comment' => 'Komentar Sosial Media',
                        'mobile_jkn'     => 'Aplikasi Mobile JKN',
                        'elapor'         => 'e-Lapor',
                        'kotak_saran'    => 'Kotak Saran',
                        'lainnya'        => 'Lain-lain',
                    ]),
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'pending'     => 'Menunggu',
                        'in_progress' => 'Diproses',
                        'resolved'    => 'Selesai',
                        'rejected'    => 'Ditolak',
                    ]),
                SelectFilter::make('assigned_to_department_id')
                    ->label('Bagian/Bidang')
                    ->options(Department::pluck('name', 'id')),
            ])
            ->recordActions([
                // View action dihapus — detail keluhan ada di SIPEKA (/keluhan/{id})
            ])
            ->toolbarActions([
                DeleteBulkAction::make(),
            ])
            ->modifyQueryUsing(function (Builder $query) {
                $user = Auth::user();
                if ($user->hasPermission('*') || $user->hasPermission('view_all_complaints')) {
                    return $query;
                }
                if ($user->hasPermission('view_department_complaints')) {
                    return $query->where('assigned_to_department_id', $user->department_id);
                }
                return $query->where('assigned_to_user_id', $user->id);
            });
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageComplaints::route('/'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([SoftDeletingScope::class]);
    }
}
