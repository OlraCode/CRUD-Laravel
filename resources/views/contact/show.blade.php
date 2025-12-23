<x-base-layout>

    <div class="text-center mt-24 bg-white py-8 px-10 w-[600px] mx-auto rounded-lg shadow">
        <h1 class="text-5xl mb-5">{{ $contact->name }}</h1>
        <h1 class="text-2xl text-left">Contact: {{ $contact->contact }}</h1>
        <h1 class="text-2xl text-left">Email: {{ $contact->email }}</h1>

        <div class="flex gap-2 justify-center mt-8">
            <a href="{{ route('contact.edit', ['contact' => $contact->id]) }}" class="bg-yellow-500 text-lg font-semibold text-slate-800 py-1.5 px-12 rounded-lg mr-2 hover:opacity-80" >Edit</a>
            
            <form action="{{ route('contact.destroy', ['contact' => $contact->id]) }}" method="POST" class="bg-red-500 text-lg font-semibold text-slate-800 py-1.5 px-12 rounded-lg hover:opacity-80">
                @csrf
                @method('DELETE')
                <button type="submit">Delete</button>
            </form>
        </div>
    </div>

</x-base-layout>