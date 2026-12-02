<?php

namespace App\Filament\Admin\Resources\Complaints\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ComplaintForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('complaint_number')
                    ->required(),
                TextInput::make('reporter_name')
                    ->required(),
                TextInput::make('reporter_username'),
                TextInput::make('reporter_nik'),
                DatePicker::make('reporter_birth_date'),
                TextInput::make('reporter_phone')
                    ->tel()
                    ->required(),
                Textarea::make('reporter_address')
                    ->columnSpanFull(),
                TextInput::make('patient_name'),
                TextInput::make('patient_medical_record'),
                TextInput::make('complaint_type')
                    ->required(),
                Textarea::make('complaint_description')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('complaint_location'),
                DateTimePicker::make('incident_date'),
                Textarea::make('attachments')
                    ->columnSpanFull(),
                TextInput::make('status')
                    ->required()
                    ->default('pending'),
                TextInput::make('priority')
                    ->required()
                    ->default('medium'),
                Select::make('assigned_to_department_id')
                    ->relationship('assignedToDepartment', 'name'),
                Select::make('assigned_to_user_id')
                    ->relationship('assignedToUser', 'name'),
                TextInput::make('created_by')
                    ->numeric(),
                Textarea::make('internal_notes')
                    ->columnSpanFull(),
                DateTimePicker::make('resolved_at'),
            ]);
    }
}
