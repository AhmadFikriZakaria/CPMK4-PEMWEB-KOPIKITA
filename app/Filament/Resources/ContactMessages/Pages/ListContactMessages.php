<?php

namespace App\Filament\Resources\ContactMessages\Pages;

use App\Filament\Resources\ContactMessages\ContactMessageResource;
use Filament\Resources\Pages\ListRecords;

class ListContactMessages extends ListRecords
{
    protected static string $resource = ContactMessageResource::class;

    // Tanpa tombol "Create": pesan hanya datang dari pengunjung web.
    protected function getHeaderActions(): array
    {
        return [];
    }
}
