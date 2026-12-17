<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

/**
 * Настройки сайта: название, тексты, контакты. Значения подставляются в шапку,
 * подвал, мета-теги и hero главной.
 */
class ManageSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationGroup = 'Система';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Настройки сайта';

    protected static ?string $title = 'Настройки сайта';

    protected static string $view = 'filament.pages.manage-settings';

    /** @var array<string, mixed> */
    public ?array $data = [];

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->isAdmin();
    }

    public function mount(): void
    {
        $this->form->fill(Setting::allValues());
    }

    public function form(Form $form): Form
    {
        return $form
            ->statePath('data')
            ->schema([
                Forms\Components\Section::make('Сайт')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('site_name')->label('Название')->required()->maxLength(60),
                        Forms\Components\TextInput::make('site_tagline')->label('Подзаголовок у логотипа')->maxLength(120),
                        Forms\Components\Textarea::make('site_description')
                            ->label('Описание для поисковиков (meta description)')
                            ->rows(2)
                            ->maxLength(300)
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('hero_lead')
                            ->label('Лид на главной (если у митапа нет короткого описания)')
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),
                Forms\Components\Section::make('Подвал и контакты')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('contact_email')->label('Email')->email()->required(),
                        Forms\Components\TextInput::make('footer_note')->label('Подпись справа внизу'),
                        Forms\Components\Textarea::make('cities')->label('Города (каждая строка — отдельно)')->rows(2),
                        Forms\Components\Textarea::make('footer_about')->label('Текст под логотипом')->rows(2),
                    ]),
            ]);
    }

    public function save(): void
    {
        foreach ($this->form->getState() as $key => $value) {
            if (array_key_exists($key, Setting::DEFAULTS)) {
                Setting::put($key, $value);
            }
        }

        Notification::make()->title('Настройки сохранены')->success()->send();
    }
}
