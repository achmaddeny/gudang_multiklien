<x-guest-layout>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="mt-3">
            <x-input-label for="name" :value="__('Name')" class="text-white" />
            <x-text-input 
                id="name" 
                class="modern-input" 
                type="text" 
                name="name"
                :value="old('name')" 
                required 
                autofocus 
                autocomplete="name"
            />
            <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-300" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" class="text-white" />
            <x-text-input 
                id="email" 
                class="modern-input" 
                type="email" 
                name="email"
                :value="old('email')" 
                required 
                autocomplete="username"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-300" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" class="text-white" />

            <x-text-input 
                id="password" 
                class="modern-input"
                type="password"
                name="password"
                required 
                autocomplete="new-password"
            />

            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-300" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-white" />

            <x-text-input 
                id="password_confirmation" 
                class="modern-input"
                type="password"
                name="password_confirmation" 
                required 
                autocomplete="new-password"
            />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-300" />
        </div>

        <div class="flex items-center justify-between mt-6">
            <a class="underline text-sm text-gray-300 hover:text-white" 
               href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="px-6 py-2 bg-white text-black rounded-lg shadow-md hover:bg-gray-100">
                {{ __('REGISTER') }}
            </x-primary-button>
        </div>

    </form>

</x-guest-layout>
