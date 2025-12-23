<x-base-layout>
    <div class="bg-white w-4/5 max-w-[500px] p-5 mx-auto mt-12 rounded shadow-sm">
        <form method="POST" action="{{ $contact->id ? route('contact.update', ['contact' => $contact->id]) : route('contact.store') }}">
            @csrf
            @if ($contact->id)
                @method('PATCH')
            @endif

            <div>
                <x-input-label for="name" value="Name" />
                <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" value="{{ $contact->id ? $contact->name : old('name') }}" required autofocus autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>
            <div class="mt-4">
                <x-input-label for="email" value="Email" />
                <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" value="{{ $contact->id ? $contact->email : old('email') }}" required autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>
            <div class="mt-4">
                <x-input-label for="contact" value="Contact" />
                <x-text-input id="contact" class="block mt-1 w-full" name="contact" minlength="9" maxlength="9" value="{{ $contact->id ? $contact->contact : old('contact') }}" required />
                <x-input-error :messages="$errors->get('contact')" class="mt-2" />
            </div>
            <div class="flex flex-col items-center mt-4">
                <x-primary-button class="w-full flex justify-center mt-4">
                    Register
                </x-primary-button>
            </div>
        </form>
    </div>
</x-base-layout>
