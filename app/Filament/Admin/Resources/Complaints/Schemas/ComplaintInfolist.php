<?php

namespace App\Filament\Admin\Resources\Complaints\Schemas;

use App\Models\Complaint;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ComplaintInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('complaint_number'),
                TextEntry::make('reporter_name'),
                TextEntry::make('reporter_username')
                    ->placeholder('-'),
                TextEntry::make('reporter_nik')
                    ->placeholder('-'),
                TextEntry::make('reporter_birth_date')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('reporter_phone'),
                TextEntry::make('reporter_address')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('patient_name')
                    ->placeholder('-'),
                TextEntry::make('patient_medical_record')
                    ->placeholder('-'),
                TextEntry::make('complaint_type'),
                TextEntry::make('complaint_description')
                    ->columnSpanFull(),
                TextEntry::make('complaint_location')
                    ->placeholder('-'),
                TextEntry::make('incident_date')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('attachments')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('status'),
                TextEntry::make('priority'),
                TextEntry::make('assignedToDepartment.name')
                    ->label('Assigned to department')
                    ->placeholder('-'),
                TextEntry::make('assignedToUser.name')
                    ->label('Assigned to user')
                    ->placeholder('-'),
                TextEntry::make('created_by')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('internal_notes')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('resolved_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('deleted_at')
                    ->dateTime()
                    ->visible(fn (Complaint $record): bool => $record->trashed()),
            ]);
    }
}
