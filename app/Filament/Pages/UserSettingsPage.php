<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Enums\Gender;
use App\Enums\Nationality;
use App\Enums\Region;
use App\Models\NotificationChannel;
use App\Models\NotificationType;
use App\Models\User;
use App\Services\ImpersonationService;
use Auth;
use BackedEnum;
use DanHarrin\LivewireRateLimiting\Exceptions\TooManyRequestsException;
use DanHarrin\LivewireRateLimiting\WithRateLimiting;
use DateTimeInterface;
use Exception;
use Filament\Actions\Action;
use Filament\Auth\Notifications\VerifyEmail;
use Filament\Facades\Filament;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Exceptions\Halt;
use Filament\Support\Facades\FilamentTimezone;
use Illuminate\Support\Carbon;

class UserSettingsPage extends Page implements HasForms
{
    use InteractsWithForms;
    use WithRateLimiting;

    public ?array $data = [];

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-cog';

    protected static ?int $navigationSort = 100;

    protected static ?string $slug = 'benutzer-einstellungen';

    protected string $view = 'filament.pages.user-settings-page';

    protected static string|\UnitEnum|null $navigationGroup = 'Einstellungen';

    protected static ?string $title = 'Einstellungen';

    protected static ?string $discordSupportUrl = 'https://discord.com/channels/1201613873514549392/1201613874034655298';

    private ?User $currentUser;

    /**
     * @throws Halt
     */
    public function mount(): void
    {
        $this->currentUser = Auth::user();
        if (! $this->currentUser) {
            throw new Halt('User nicht gefunden');
        }
        $demoGraphicData = $this->currentUser->getDemographicData() ?? [];
        $notificationSettings = $this->currentUser->getNotificationSettingsForForm();

        $notificationSettings = [
            'notification_settings' => $notificationSettings,
        ];
        $data = array_merge($demoGraphicData, $notificationSettings);
        $data['name'] = $this->currentUser->name;
        $data['email'] = $this->currentUser->email;

        $this->form->fill($data);
    }

    public static function canAccess(): bool
    {
        return Auth::check();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('delete_account')->requiresConfirmation()->schema([
                TextEntry::make('info')->label('Information')->state('Bist du dir absolut sicher, dass du deinen Account löschen möchtest? Wir löschen alle Daten, die mit dir im Zusammenhang stehen. Diese Aktion kann nicht rückgängig gemacht werden!'),
            ])->hidden(fn (): bool => ImpersonationService::isImpersonating())->action(function () {
                if (ImpersonationService::isImpersonating()) {
                    Notification::make()->danger()->title('Nicht möglich')->body('Während einer Impersonation kann der Account nicht gelöscht werden.')->send();

                    return;
                }

                $user = Auth::user();

                if ($user === null) {
                    throw new Halt;
                }

                // Reihenfolge wichtig: logout() speichert den User (Remember-Token) und würde ihn nach dem Löschen neu anlegen.
                Filament::auth()->logout();
                $user->delete();
                session()->invalidate();
                session()->regenerateToken();

                $this->redirect('/');
            })->label('Account löschen')->color('danger'),
            Action::make('support')
                ->url(self::$discordSupportUrl)->openUrlInNewTab()->label('Ich brauche Hilfe!'),
        ];
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Grid::make(['sm' => 1, 'lg' => 2])->schema([
                Section::make('Demografische Daten')
                    ->description('Werden ausschließlich für die Zielgruppen-Auswahl von Umfragen verwendet.')
                    ->icon('heroicon-o-identification')
                    ->columnSpan(1)
                    ->schema([
                        Grid::make(['sm' => 1, 'md' => 2])->schema([
                            Select::make('gender')
                                ->label('Geschlecht')
                                ->options(Gender::class)
                                ->native(false)
                                ->disabled(fn (): bool => ! Auth::user()->canUpdateDemographicData() || ImpersonationService::isImpersonating()),
                            DatePicker::make('birthday')
                                ->label('Geburtstag')
                                ->nullable()
                                ->before('today')
                                ->displayFormat('d.m.Y')
                                ->disabled(fn (): bool => ! Auth::user()->canUpdateDemographicData() || ImpersonationService::isImpersonating()),
                            Select::make('nationality')
                                ->label('Nationalität')
                                ->searchable()
                                ->options(Nationality::class)
                                ->native(false)
                                ->disabled(fn (): bool => ! Auth::user()->canUpdateDemographicData() || ImpersonationService::isImpersonating()),
                            Select::make('region')
                                ->label('Region')
                                ->searchable()
                                ->options(Region::class)
                                ->native(false)
                                ->disabled(fn (): bool => ! Auth::user()->canUpdateDemographicData() || ImpersonationService::isImpersonating()),
                        ]),
                        Placeholder::make('info')
                            ->hiddenLabel()
                            ->content('Demografische Daten können nur alle 2 Monate geändert werden, um zu verhindern, dass sich Teilnehmer für Umfragen als andere Zielgruppe ausgeben.'),
                        Placeholder::make('next_change')
                            ->hiddenLabel()
                            ->content(function (): string {
                                if (Auth::user()->canUpdateDemographicData()) {
                                    return 'Nächste Änderung möglich: sofort';
                                }

                                $dNextChange = Carbon::make(Auth::user()->last_data_change)->addMonths(2);

                                return sprintf(
                                    'Nächste Änderung möglich %s (%s Uhr)',
                                    $dNextChange->diffForHumans(),
                                    $dNextChange->timezone(FilamentTimezone::get())->format('d.m.Y H:i'),
                                );
                            }),
                    ]),

                Section::make('Benutzerdaten')
                    ->description('Anzeige­name und Kontakt für Benachrichtigungen.')
                    ->icon('heroicon-o-user-circle')
                    ->columnSpan(1)
                    ->schema([
                        TextInput::make('name')
                            ->label('Benutzername')
                            ->disabled(),
                        TextInput::make('email')
                            ->label('E-Mail')
                            ->helperText('Wird ausschließlich für Benachrichtigungen verwendet.')
                            ->unique(table: 'users', column: 'email', ignorable: Auth::user())
                            ->nullable()
                            ->email()
                            ->suffixIcon(fn (): ?string => Auth::user()->hasVerifiedEmail() ? 'heroicon-o-check-badge' : null)
                            ->suffixIconColor(fn (): string => Auth::user()->hasVerifiedEmail() ? 'success' : 'warning'),
                        Actions::make([
                            Action::make('resend_email_verification')
                                ->icon('heroicon-o-check-badge')
                                ->color('warning')
                                ->label('E-Mail-Verifizierung erneut senden')
                                ->action(fn () => $this->resendEmailVerificationEmail()),
                        ])
                            ->fullWidth()
                            ->visible(fn (): bool => Filament::auth()->user()?->email !== null && Filament::auth()->user()?->hasVerifiedEmail() === false),
                    ]),
            ]),

            Section::make('Benachrichtigungs-Einstellungen')
                ->description('Wähle pro Kanal, welche Ereignisse dich erreichen sollen.')
                ->icon('heroicon-o-bell')
                ->collapsible()
                ->schema([
                    Tabs::make('notification_channels')
                        ->tabs(function (): array {
                            return NotificationChannel::all()->map(function (NotificationChannel $notificationChannel): Tab {
                                return Tab::make($notificationChannel->title)
                                    ->label($notificationChannel->title)
                                    ->icon($notificationChannel->icon)
                                    ->schema(function () use ($notificationChannel): array {
                                        return NotificationType::all()->map(function (NotificationType $notificationType) use ($notificationChannel): Toggle {
                                            return Toggle::make('notification_settings.'.$notificationChannel->getKey().'.'.$notificationType->getKey())
                                                ->label($notificationType->title)
                                                ->helperText($notificationType->description);
                                        })->all();
                                    });
                            })->all();
                        }),
                ]),
        ])->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            $this->getSaveFormAction(),
        ];
    }

    public function save(): void
    {
        try {
            $user = Auth::user();
            if ($user === null) {
                throw new Halt('User nicht gefunden');
            }

            $data = $this->form->getState();
            $aOriginalDemographicData = $this->normalizeDemographicData($user->getDemographicData());
            // Deaktivierte Felder fehlen im State und gelten deshalb als unverändert.
            $aDemographicData = $this->normalizeDemographicData(array_intersect_key($data, $aOriginalDemographicData));

            if ($user->canUpdateDemographicData() && array_diff_assoc($aDemographicData, $aOriginalDemographicData) !== []) {
                if (ImpersonationService::isImpersonating()) {
                    Notification::make()->danger()->title('Nicht möglich')->body('Demografische Daten können während einer Impersonation nicht geändert werden.')->send();

                    return;
                }

                $user->update([
                    ...$aDemographicData,
                    // Die Spalte ist nicht nullable.
                    'gender' => $aDemographicData['gender'] ?? User::GENDER_UNKNOWN,
                    'last_data_change' => Carbon::now(),
                ]);
            }
            if ($user->email !== $data['email']) {
                $user->update([
                    'email_verified_at' => null,
                ]);
                $user->update([
                    'email' => $data['email'],
                ]);
                if ($user->email !== null) {
                    $notification = new VerifyEmail;
                    $notification->url = Filament::getVerifyEmailUrl($user);

                    $user->notify($notification);
                    Notification::make('email_verification_needed')->warning()->title('E-Mail bestätigen')->body('Bevor Benachrichtigungen an diese Adresse gesendet werden musst du deine E-Mail bestätigen.')->send();
                }
            }

            // Update notification settings
            $user->updateNotificationSettings($data['notification_settings'] ?? []);
            Notification::make('saved_successfully')->success()->title('Erfolgreich gespeichert')->send();
        } catch (Halt $exception) {
            return;
        }
    }

    /**
     * Formular (Enums, Datums-Strings) und Model (Strings, Carbon) liefern unterschiedliche Typen für dieselben Werte.
     *
     * @return array<string, ?string>
     */
    private function normalizeDemographicData(array $aData): array
    {
        return array_map(static fn (mixed $value): ?string => match (true) {
            blank($value), $value === User::GENDER_UNKNOWN => null,
            $value instanceof BackedEnum => (string) $value->value,
            $value instanceof DateTimeInterface => $value->format('Y-m-d'),
            default => (string) $value,
        }, $aData);
    }

    /**
     * @throws Exception
     */
    protected function resendEmailVerificationEmail(): void
    {
        try {
            $this->rateLimit(2);
        } catch (TooManyRequestsException $exception) {
            Notification::make()
                ->title(__('filament-panels::pages/auth/email-verification/email-verification-prompt.notifications.notification_resend_throttled.title', [
                    'seconds' => $exception->secondsUntilAvailable,
                    'minutes' => ceil($exception->secondsUntilAvailable / 60),
                ]))
                ->body(array_key_exists('body', __('filament-panels::pages/auth/email-verification/email-verification-prompt.notifications.notification_resend_throttled') ?: []) ? __('filament-panels::pages/auth/email-verification/email-verification-prompt.notifications.notification_resend_throttled.body', [
                    'seconds' => $exception->secondsUntilAvailable,
                    'minutes' => ceil($exception->secondsUntilAvailable / 60),
                ]) : null)
                ->danger()
                ->send();

            return;
        }

        $user = Filament::auth()->user();

        if (! method_exists($user, 'notify')) {
            $userClass = $user::class;

            throw new Exception("Model [{$userClass}] does not have a [notify()] method.");
        }

        $notification = new VerifyEmail;
        $notification->url = Filament::getVerifyEmailUrl($user);

        $user->notify($notification);

        Notification::make()
            ->title(__('filament-panels::pages/auth/email-verification/email-verification-prompt.notifications.notification_resent.title'))
            ->success()
            ->send();
    }

    protected function getSaveFormAction(): Action
    {
        return Action::make('save')
            ->label(__('filament-panels::resources/pages/edit-record.form.actions.save.label'))
            ->requiresConfirmation()
            ->submit('save')
            ->keyBindings(['mod+s']);
    }
}
