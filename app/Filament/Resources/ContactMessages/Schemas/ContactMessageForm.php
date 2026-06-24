<?php

namespace App\Filament\Resources\ContactMessages\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ContactMessageForm
{
    public static function configure(Schema $schema): Schema
    {
        // Data pengirim hanya bisa dibaca; admin cuma menandai sudah dibaca.
        return $schema
            ->components([
                TextInput::make('first_name')
                    ->label('Nama Depan')
                    ->disabled(),
                TextInput::make('last_name')
                    ->label('Nama Belakang')
                    ->disabled(),
                TextInput::make('email')
                    ->disabled(),
                TextInput::make('subject')
                    ->label('Subjek')
                    ->disabled(),
                Textarea::make('message')
                    ->label('Pesan')
                    ->rows(6)
                    ->disabled()
                    ->columnSpanFull(),
                Toggle::make('is_read')
                    ->label('Sudah dibaca'),
            ]);
    }
}
