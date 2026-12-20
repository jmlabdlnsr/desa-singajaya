<?php

namespace App\Filament\Pages;

use App\Filament\Pages\Concerns\InteractsWithVillageProfile;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EditContactInfo extends Page implements HasForms
{
    use InteractsWithForms;
    use InteractsWithVillageProfile;

    protected static ?string $slug = 'kontak';

    protected static ?string $navigationLabel = 'Kontak';

    protected static ?string $title = 'Informasi Kontak';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-phone';

    protected static string|\UnitEnum|null $navigationGroup = 'Konten Situs';

    protected static ?int $navigationSort = 6;

    protected string $view = 'filament.pages.village-profile-form';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill($this->profile()->attributesToArray());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Alamat dan layanan')
                    ->description('Data ini juga digunakan di beranda dan footer agar informasinya selalu sama.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('address')
                            ->label('Alamat kantor desa')
                            ->maxLength(255)
                            ->columnSpanFull(),
                        TextInput::make('phone')
                            ->label('Telepon')
                            ->tel()
                            ->maxLength(30),
                        TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->maxLength(255),
                        TextInput::make('map_url')
                            ->label('Tautan Google Maps')
                            ->url()
                            ->maxLength(2048)
                            ->columnSpanFull(),
                        Textarea::make('service_hours')
                            ->label('Jam pelayanan')
                            ->rows(5)
                            ->helperText('Gunakan Enter untuk memisahkan hari atau jam layanan.')
                            ->columnSpanFull(),
                    ]),
            ])
            ->model($this->profile())
            ->statePath('data');
    }
}
