<?php

namespace App\Filament\Pages;

use App\Filament\Pages\Concerns\InteractsWithVillageProfile;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EditGovernment extends Page implements HasForms
{
    use InteractsWithForms;
    use InteractsWithVillageProfile;

    protected static ?string $slug = 'pemerintahan';

    protected static ?string $navigationLabel = 'Pemerintahan';

    protected static ?string $title = 'Pemerintahan Desa';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-building-office';

    protected static string|\UnitEnum|null $navigationGroup = 'Konten Situs';

    protected static ?int $navigationSort = 3;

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
                Section::make('Sekretaris desa')
                    ->columns(2)
                    ->schema([
                        TextInput::make('secretary.position')
                            ->label('Jabatan')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('secretary.name')
                            ->label('Nama')
                            ->required()
                            ->maxLength(255),
                        FileUpload::make('secretary.photo')
                            ->label('Foto sekretaris desa')
                            ->image()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(2048)
                            ->disk('public')
                            ->directory('government/officials')
                            ->visibility('public')
                            ->preventFilePathTampering()
                            ->helperText('Format JPG, PNG, atau WebP. Maksimal 2 MB.')
                            ->columnSpanFull(),
                    ]),
                Section::make('Sekretariat desa')
                    ->description('Kaur dan staf yang berada di bawah Sekretaris Desa.')
                    ->schema([
                        Repeater::make('secretariat_officials')
                            ->label('Perangkat sekretariat')
                            ->columns(2)
                            ->defaultItems(0)
                            ->addActionLabel('Tambah perangkat sekretariat')
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['position'] ?: null)
                            ->schema([
                                TextInput::make('position')
                                    ->label('Jabatan')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('name')
                                    ->label('Nama')
                                    ->required()
                                    ->maxLength(255),
                                FileUpload::make('photo')
                                    ->label('Foto perangkat')
                                    ->image()
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                    ->maxSize(2048)
                                    ->disk('public')
                                    ->directory('government/officials')
                                    ->visibility('public')
                                    ->preventFilePathTampering()
                                    ->helperText('Format JPG, PNG, atau WebP. Maksimal 2 MB.')
                                    ->columnSpanFull(),
                            ]),
                    ]),
                Section::make('Pelaksana teknis')
                    ->description('Kasi dan operator atau staf pendukung yang ditampilkan di bawahnya.')
                    ->schema([
                        Repeater::make('technical_officials')
                            ->label('Perangkat teknis')
                            ->defaultItems(0)
                            ->addActionLabel('Tambah perangkat teknis')
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['position'] ?: null)
                            ->schema([
                                TextInput::make('position')
                                    ->label('Jabatan')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('name')
                                    ->label('Nama')
                                    ->required()
                                    ->maxLength(255),
                                FileUpload::make('photo')
                                    ->label('Foto perangkat teknis')
                                    ->image()
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                    ->maxSize(2048)
                                    ->disk('public')
                                    ->directory('government/officials')
                                    ->visibility('public')
                                    ->preventFilePathTampering()
                                    ->helperText('Format JPG, PNG, atau WebP. Maksimal 2 MB.')
                                    ->columnSpanFull(),
                                Repeater::make('supporting_officials')
                                    ->label('Perangkat pendukung')
                                    ->columns(2)
                                    ->defaultItems(0)
                                    ->addActionLabel('Tambah perangkat pendukung')
                                    ->collapsible()
                                    ->itemLabel(fn (array $state): ?string => $state['position'] ?: null)
                                    ->schema([
                                        TextInput::make('position')
                                            ->label('Jabatan')
                                            ->required()
                                            ->maxLength(255),
                                        TextInput::make('name')
                                            ->label('Nama')
                                            ->required()
                                            ->maxLength(255),
                                        FileUpload::make('photo')
                                            ->label('Foto perangkat pendukung')
                                            ->image()
                                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                            ->maxSize(2048)
                                            ->disk('public')
                                            ->directory('government/officials')
                                            ->visibility('public')
                                            ->preventFilePathTampering()
                                            ->helperText('Format JPG, PNG, atau WebP. Maksimal 2 MB.')
                                            ->columnSpanFull(),
                                    ]),
                            ]),
                    ]),
                Section::make('Pelaksana kewilayahan')
                    ->description('Daftar kepala dusun atau pelaksana kewilayahan desa.')
                    ->schema([
                        Repeater::make('hamlet_heads')
                            ->label('Perangkat kewilayahan')
                            ->columns(2)
                            ->defaultItems(0)
                            ->addActionLabel('Tambah kepala dusun')
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['position'] ?: null)
                            ->schema([
                                TextInput::make('position')
                                    ->label('Jabatan')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('name')
                                    ->label('Nama')
                                    ->required()
                                    ->maxLength(255),
                                FileUpload::make('photo')
                                    ->label('Foto kepala dusun')
                                    ->image()
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                    ->maxSize(2048)
                                    ->disk('public')
                                    ->directory('government/officials')
                                    ->visibility('public')
                                    ->preventFilePathTampering()
                                    ->helperText('Format JPG, PNG, atau WebP. Maksimal 2 MB.')
                                    ->columnSpanFull(),
                            ]),
                    ]),
            ])
            ->model($this->profile())
            ->statePath('data');
    }
}
