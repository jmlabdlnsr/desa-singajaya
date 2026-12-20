<?php

namespace App\Filament\Pages;

use App\Filament\Pages\Concerns\InteractsWithVillageProfile;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EditHomePage extends Page implements HasForms
{
    use InteractsWithForms;
    use InteractsWithVillageProfile;

    protected static ?string $slug = 'beranda';

    protected static ?string $navigationLabel = 'Beranda';

    protected static ?string $title = 'Konten Beranda';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-home';

    protected static string|\UnitEnum|null $navigationGroup = 'Konten Situs';

    protected static ?int $navigationSort = 1;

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
                Section::make('Latar Hero Beranda')
                    ->description('Gambar ini menjadi latar utama di bagian atas halaman Beranda.')
                    ->schema([
                        FileUpload::make('hero_background')
                            ->label('Gambar latar hero')
                            ->image()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(2048)
                            ->disk('public')
                            ->directory('homepage/hero')
                            ->visibility('public')
                            ->preventFilePathTampering()
                            ->helperText('Gunakan foto horizontal. Format JPG, PNG, atau WebP, maksimal 2 MB.'),
                    ]),
                Section::make('Sambutan di Beranda')
                    ->description('Data kepala desa ini juga dapat digunakan pada halaman Pemerintahan.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('headman_name')
                            ->label('Nama kepala desa')
                            ->maxLength(255),
                        TextInput::make('headman_position')
                            ->label('Jabatan')
                            ->maxLength(255),
                        TextInput::make('headman_period')
                            ->label('Periode jabatan')
                            ->maxLength(255),
                        FileUpload::make('headman_photo')
                            ->label('Foto kepala desa')
                            ->image()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(2048)
                            ->disk('public')
                            ->directory('village-profile')
                            ->visibility('public')
                            ->preventFilePathTampering()
                            ->helperText('Format JPG, PNG, atau WebP. Maksimal 2 MB; kompres atau perkecil foto agar unggahan lebih cepat.')
                            ->columnSpanFull(),
                        Textarea::make('headman_greeting')
                            ->label('Sambutan kepala desa')
                            ->rows(8)
                            ->helperText('Gunakan Enter untuk memisahkan baris atau paragraf; pemisah akan ditampilkan di situs.')
                            ->columnSpanFull(),
                    ]),
            ])
            ->model($this->profile())
            ->statePath('data');
    }
}
