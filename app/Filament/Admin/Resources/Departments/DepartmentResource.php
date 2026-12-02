<?php

namespace App\Filament\Admin\Resources\Departments;

use App\Filament\Admin\Resources\Departments\Pages\CreateDepartment;
use App\Filament\Admin\Resources\Departments\Pages\EditDepartment;
use App\Filament\Admin\Resources\Departments\Pages\ListDepartments;
use App\Models\Department;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class DepartmentResource extends Resource
{
    protected static ?string $model = Department::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;

    protected static ?string $navigationLabel = 'Bagian / Bidang';
    protected static ?string $modelLabel = 'Bagian/Bidang';
    protected static ?string $pluralModelLabel = 'Bagian/Bidang';
    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Bagian/Bidang')
                ->schema([
                    TextInput::make('name')
                        ->label('Nama Bagian/Bidang')
                        ->required()
                        ->maxLength(255),
                    TextInput::make('code')
                        ->label('Kode')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->placeholder('Contoh: BAG-UK, BID-PM'),
                    Select::make('level')
                        ->label('Level')
                        ->options([
                            'wakil_direktur' => 'Wakil Direktur',
                            'bagian'         => 'Bagian',
                            'bidang'         => 'Bidang',
                        ])
                        ->required(),
                    Select::make('parent_id')
                        ->label('Di bawah')
                        ->options(Department::whereIn('level', ['wakil_direktur'])->pluck('name', 'id'))
                        ->searchable()
                        ->placeholder('Pilih jika di bawah Wadir...'),
                    TextInput::make('head_name')
                        ->label('Nama Kepala')
                        ->placeholder('Contoh: dr. Irwan Agusda'),
                    TextInput::make('head_title')
                        ->label('Gelar')
                        ->placeholder('Contoh: S.Kep, M.AP'),
                    Textarea::make('description')
                        ->label('Deskripsi')
                        ->rows(2)
                        ->columnSpanFull(),
                    Toggle::make('is_active')
                        ->label('Aktif')
                        ->default(true),
                ])
                ->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')
                    ->label('Kode')
                    ->searchable()
                    ->sortable()
                    ->badge(),
                TextColumn::make('name')
                    ->label('Nama Bagian/Bidang')
                    ->searchable()
                    ->sortable(),
                BadgeColumn::make('level')
                    ->label('Level')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'wakil_direktur' => 'Wakil Direktur',
                        'bagian'         => 'Bagian',
                        'bidang'         => 'Bidang',
                        default          => $state,
                    })
                    ->colors([
                        'danger'  => 'wakil_direktur',
                        'warning' => 'bagian',
                        'success' => 'bidang',
                    ]),
                TextColumn::make('parent.name')
                    ->label('Di bawah')
                    ->limit(25),
                TextColumn::make('head_name')
                    ->label('Kepala')
                    ->searchable(),
                TextColumn::make('users_count')
                    ->label('Jumlah Staff')
                    ->counts('users'),
                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
            ])
            ->filters([
                SelectFilter::make('level')
                    ->label('Level')
                    ->options([
                        'wakil_direktur' => 'Wakil Direktur',
                        'bagian'         => 'Bagian',
                        'bidang'         => 'Bidang',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListDepartments::route('/'),
            'create' => CreateDepartment::route('/create'),
            'edit'   => EditDepartment::route('/{record}/edit'),
        ];
    }
}
