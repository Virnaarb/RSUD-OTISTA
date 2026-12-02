<?php

namespace App\Filament\Admin\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                DateTimePicker::make('email_verified_at'),
                TextInput::make('password')
                    ->password()
                    ->required(),
                TextInput::make('username'),
                TextInput::make('nik'),
                TextInput::make('phone')
                    ->tel(),
                Select::make('role_id')
                    ->relationship('role', 'name'),
                Select::make('department_id')
                    ->relationship('department', 'name'),
                TextInput::make('position'),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
