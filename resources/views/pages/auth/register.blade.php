<x-layouts::auth :title="('Регистрация')">
    <div class="flex flex-col gap-6">
        <x-auth-header :title="('Создание аккаунта')" :description="('Заполните данные для регистрации')" />

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-6">
            @csrf
            <!-- Name -->
            <flux:input
                name="lastname"
                :label="('Фамилия')"
                :value="old('lastname')"
                type="text"
                required
                autofocus
                autocomplete="name"
                :placeholder="('Иванов')"
            />

            <flux:input
                name="firstname"
                label="Имя"
                :value="old('firstname')"
                type="text"
                required
                autocomplete="given-name"
                placeholder="Иван"
            />

            <flux:input
                name="middlename"
                label="Отчество"
                :value="old('middlename')"
                type="text"
                autocomplete="additional-name"
                placeholder="Иванович"
            />

            <flux:input
                name="tel"
                label="Телефон"
                :value="old('tel')"
                type="tel"
                required
                autocomplete="tel"
                placeholder="+7 (900) 000-00-00"
            />

            <!-- Email Address -->
            <flux:input
                name="email"
                :label="('Электронная почта')"
                :value="old('email')"
                type="email"
                required
                autocomplete="email"
                placeholder="email@example.com"
            />

            <flux:input
                name="login"
                label="Логин"
                :value="old('login')"
                type="text"
                required
                autocomplete="username"
                placeholder="ivanov"
            />

            <!-- Password -->
            <flux:input
                name="password"
                :label="('Пароль')"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="('Пароль')"
                passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                viewable
            />

            <flux:input
                name="password_confirmation"
                label="Подтверждение пароля"
                type="password"
                required
                autocomplete="new-password"
                placeholder="Повторите пароль"
                passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                viewable
            />

            <div class="flex items-center justify-end">
                <flux:button type="submit" variant="primary" class="w-full" data-test="register-user-button">
                    {{ ('Зарегистрироваться') }}
                </flux:button>
            </div>
        </form>

        <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-600 dark:text-zinc-400">
            <span>{{ ('Уже есть аккаунт?') }}</span>
            <flux:link :href="route('login')" wire:navigate>{{ ('Войти') }}</flux:link>
        </div>
    </div>
</x-layouts::auth>
