<x-layout>
    <x-page-heading>Login</x-page-heading>

    <x-forms.form action="{{ route('login') }}" method="POST">
        <x-forms.input name="email" type="email" label="Email" required />
        <x-forms.input name="password" type="password" label="Password" required />

        <x-forms.button>Login</x-forms.button>
        
    </x-forms.form>
</x-layout>
