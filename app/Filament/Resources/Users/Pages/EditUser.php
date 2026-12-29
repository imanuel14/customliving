<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->hidden(fn () => $this->record->getKey() === auth()->id() || $this->record->adalahAdminTerakhir()),
        ];
    }

    protected function beforeSave(): void
    {
        $akanDinonaktifkan = ! ($this->data['aktif'] ?? true);

        if ($akanDinonaktifkan && $this->record->adalahAdminTerakhir()) {
            Notification::make()
                ->title('Tidak bisa menonaktifkan admin terakhir')
                ->body('Harus selalu ada minimal satu admin aktif.')
                ->danger()
                ->send();

            $this->halt();
        }
    }
}