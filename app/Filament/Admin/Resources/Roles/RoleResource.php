<?php

namespace App\Filament\Admin\Resources\Roles;

use App\Filament\Admin\Resources\Roles\Pages\CreateRole;
use App\Filament\Admin\Resources\Roles\Pages\EditRole;
use App\Filament\Admin\Resources\Roles\Pages\ListRoles;
use App\Models\Role;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RoleResource extends Resource
{
    protected static ?string $model = Role::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldCheck;

    protected static ?string $navigationLabel = 'Role & Akses';
    protected static ?string $modelLabel = 'Role';
    protected static ?string $pluralModelLabel = 'Role & Akses';
    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Role')
                ->schema([
                    TextInput::make('name')
                        ->label('Nama Role')
                        ->required()
                        ->maxLength(255),
                    TextInput::make('slug')
                        ->label('Slug')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->placeholder('Contoh: kepala-bagian'),
                    Textarea::make('description')
                        ->label('Deskripsi')
                        ->rows(2)
                        ->columnSpanFull(),
                ])
                ->columns(2),

            Section::make('Permissions / Hak Akses')
                ->schema([
                    CheckboxList::make('permissions')
                        ->label('Pilih Hak Akses')
                        ->options([
                            '*'                            => '🔑 Super Admin (Semua Akses)',
                            'view_all_complaints'          => '👁 Lihat Semua Keluhan',
                            'receive_complaints'           => '📥 Terima & Input Keluhan',
                            'assign_complaints'            => '📤 Assign Keluhan ke Bagian',
                            'forward_complaints'           => '➡ Teruskan Keluhan',
                            'view_department_complaints'   => '🏢 Lihat Keluhan Departemen',
                            'manage_department_complaints' => '✏ Kelola Keluhan Departemen',
                            'respond_complaints'           => '💬 Beri Tanggapan',
                            'respond_to_humas'             => '📨 Kirim Balasan ke Humas',
                            'view_reports'                 => '📊 Lihat Laporan',
                            'view_statistics'              => '📈 Lihat Statistik',
                            'view_all_departments'         => '🏛 Lihat Semua Departemen',
                            'assign_to_staff'              => '👤 Assign ke Staff',
                            'update_complaint_status'      => '🔄 Update Status Keluhan',
                            'view_assigned_complaints'     => '📋 Lihat Keluhan yang Ditugaskan',
                        ])
                        ->columns(2)
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Role')
                    ->searchable()
                    ->sortable()
                    ->badge(),
                TextColumn::make('slug')
                    ->label('Slug')
                    ->searchable(),
                TextColumn::make('description')
                    ->label('Deskripsi')
                    ->limit(40),
                TextColumn::make('users_count')
                    ->label('Jumlah User')
                    ->counts('users'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListRoles::route('/'),
            'create' => CreateRole::route('/create'),
            'edit'   => EditRole::route('/{record}/edit'),
        ];
    }
}
