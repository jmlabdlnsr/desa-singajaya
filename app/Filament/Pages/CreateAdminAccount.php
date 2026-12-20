<?php

namespace App\Filament\Pages;

use App\Models\User;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Validation\Rule;

class CreateAdminAccount extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $slug = 'akun-administrator';

    protected static ?string $navigationLabel = 'Akun Administrator';

    protected static ?string $title = 'Akun Administrator';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedUserPlus;

    protected static string|\UnitEnum|null $navigationGroup = 'Manajemen Pengguna';

    protected static ?int $navigationSort = 1;

    protected string $view = 'filament.pages.create-admin-account';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    protected function getViewData(): array
    {
        return [
            'adminUsers' => User::query()
                ->where('role', 'admin')
                ->orderBy('name')
                ->get(),
        ];
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi akun')
                    ->description('Akun administrator dapat mengakses seluruh panel admin.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->rules([Rule::unique('users', 'email')]),
                        TextInput::make('password')
                            ->label('Password')
                            ->password()
                            ->required()
                            ->minLength(12)
                            ->confirmed()
                            ->helperText('Gunakan minimal 12 karakter.')
                            ->revealable(),
                        TextInput::make('password_confirmation')
                            ->label('Konfirmasi password')
                            ->password()
                            ->required()
                            ->revealable(),
                    ]),
            ])
            ->statePath('data');
    }

    public function createAccount(): void
    {
        if (isset($this->data['email']) && is_string($this->data['email'])) {
            $this->data['email'] = strtolower(trim($this->data['email']));
        }

        $data = $this->form->getState();

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => 'admin',
        ]);

        $this->form->fill();
        $this->dispatch('admin-account-created');

        Notification::make()
            ->success()
            ->title('Akun administrator berhasil dibuat')
            ->send();
    }
}
