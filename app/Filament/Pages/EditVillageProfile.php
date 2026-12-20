<?php

namespace App\Filament\Pages;

use App\Filament\Pages\Concerns\InteractsWithVillageProfile;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EditVillageProfile extends Page implements HasForms
{
    use InteractsWithForms;
    use InteractsWithVillageProfile;

    protected static ?string $slug = 'profil-desa';

    protected static ?string $navigationLabel = 'Profil Desa';

    protected static ?string $title = 'Profil Desa';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-building-office-2';

    protected static string|\UnitEnum|null $navigationGroup = 'Konten Situs';

    protected static ?int $navigationSort = 2;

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
                Section::make('Identitas desa')
                    ->description('Nama dan wilayah menjadi identitas bersama di situs publik.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama desa')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        TextInput::make('district')
                            ->label('Kecamatan')
                            ->maxLength(255),
                        TextInput::make('regency')
                            ->label('Kabupaten')
                            ->maxLength(255),
                        TextInput::make('province')
                            ->label('Provinsi')
                            ->maxLength(255),
                    ]),
                Section::make('Statistik desa')
                    ->description('Angka-angka ini ditampilkan pada beranda.')
                    ->columns(4)
                    ->schema([
                        TextInput::make('area_hectares')
                            ->label('Luas wilayah (ha)')
                            ->numeric()
                            ->minValue(0)
                            ->step('0.01')
                            ->required(),
                        TextInput::make('hamlet_count')
                            ->label('Jumlah dusun')
                            ->integer()
                            ->minValue(0)
                            ->required(),
                        TextInput::make('population_count')
                            ->label('Jumlah penduduk')
                            ->integer()
                            ->minValue(0)
                            ->required(),
                        TextInput::make('family_count')
                            ->label('Jumlah kepala keluarga')
                            ->integer()
                            ->minValue(0)
                            ->required(),
                    ]),
                Section::make('Profil desa')
                    ->columns(2)
                    ->schema([
                        Textarea::make('history')
                            ->label('Sejarah')
                            ->rows(6)
                            ->helperText('Ringkasan sejarah ini ditampilkan pada halaman Profil Desa. Gunakan Enter untuk memisahkan paragraf.'),
                        Textarea::make('vision')
                            ->label('Visi')
                            ->rows(6)
                            ->helperText('Gunakan Enter untuk memisahkan kalimat atau paragraf.'),
                        Textarea::make('mission')
                            ->label('Misi')
                            ->rows(8)
                            ->helperText('Tulis satu misi per baris. Nomor dibuat otomatis; awalan seperti "1." atau "1)" akan diabaikan.'),
                        Textarea::make('geography')
                            ->label('Kondisi geografis')
                            ->rows(8)
                            ->helperText('Isi kondisi wilayah, topografi, dan batas wilayah. Gunakan baris baru untuk memisahkan bagian.'),
                        Repeater::make('potentials')
                            ->label('Potensi desa')
                            ->helperText('Atur nama, deskripsi, dan foto untuk setiap kartu potensi yang ditampilkan di halaman publik.')
                            ->defaultItems(0)
                            ->maxItems(3)
                            ->addActionLabel('Tambah potensi desa')
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['name'] ?: null)
                            ->schema([
                                TextInput::make('name')
                                    ->label('Nama potensi')
                                    ->required()
                                    ->maxLength(255),
                                Textarea::make('description')
                                    ->label('Deskripsi')
                                    ->rows(3),
                                FileUpload::make('image')
                                    ->label('Foto potensi')
                                    ->image()
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                    ->maxSize(2048)
                                    ->disk('public')
                                    ->directory('village-profile/potentials')
                                    ->visibility('public')
                                    ->preventFilePathTampering()
                                    ->helperText('Format JPG, PNG, atau WebP. Maksimal 2 MB.')
                                    ->columnSpanFull(),
                            ])
                            ->columnSpanFull(),
                    ]),
            ])
            ->model($this->profile())
            ->statePath('data');
    }
}
