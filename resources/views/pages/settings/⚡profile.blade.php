<?php

use App\Concerns\ProfileValidationRules;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Настройки профиля')] class extends Component
{
    use ProfileValidationRules;

    public string $lastname = '';
    public string $firstname = '';
    public ?string $middlename = null;
    public string $tel = '';
    public string $email = '';

    public function mount(): void
    {
        $user = Auth::user();

        $this->lastname = $user->lastname;
        $this->firstname = $user->firstname;
        $this->middlename = $user->middlename;
        $this->tel = $user->tel;
        $this->email = $user->email;
    }

    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        $this->email = Str::lower($this->email);

        $validated = $this->validate(
            $this->profileRules($user->id)
        );

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        session()->flash('success', 'Профиль успешно обновлён.');
    }
};
?>

<section class="w-full">

    @include('partials.settings-heading')

    <flux:heading level="2" class="sr-only">
        Настройки профиля
    </flux:heading>

    <x-pages::settings.layout
        heading="Профиль"
        subheading="Обновление персональных данных"
    >

        @if (session('success'))
            <div class="mt-4 rounded-xl border border-green-500/30 bg-green-500/10 p-4 text-green-700 dark:text-green-400">
                {{ session('success') }}
            </div>
        @endif

        <form
            wire:submit="updateProfileInformation"
            class="my-6 w-full space-y-6"
        >

            <flux:input
                wire:model="lastname"
                label="Фамилия"
                type="text"
                required
                autocomplete="family-name"
            />

            <flux:input
                wire:model="firstname"
                label="Имя"
                type="text"
                required
                autocomplete="given-name"
            />

            <flux:input
                wire:model="middlename"
                label="Отчество"
                type="text"
                autocomplete="additional-name"
            />

            <flux:input
                wire:model="tel"
                label="Телефон"
                type="tel"
                required
                autocomplete="tel"
            />

            <flux:input
                wire:model="email"
                label="Электронная почта"
                type="email"
                required
                autocomplete="email"
            />

            <div class="flex items-center gap-4">
                <flux:button
                    variant="primary"
                    type="submit"
                    data-test="update-profile-button"
                >
                    Сохранить
                </flux:button>
            </div>

        </form>

        @unless (auth()->user()->isAdmin())
            <livewire:pages::settings.delete-user-form />
        @endunless

    </x-pages::settings.layout>

</section>