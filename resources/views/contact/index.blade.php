<x-base-layout>

    <div class="mt-10">
        <a href="{{ route('contact.create') }}"
            class="bg-sky-400 text-white font-bold hover:opacity-80 transition rounded-lg py-1.5 px-4 ml-">New
            Contact</a>
    </div>

    <div class="flex flex-col w-full h-full text-gray-700 bg-white shadow-md rounded-lg bg-clip-border mt-12">
        <table class="w-full text-left table-auto min-w-max">
            <thead>
                <tr>
                    <th class="p-4 border-b rounded-lg border-slate-300 bg-slate-50">
                        <p class="block text-md font-normal leading-none text-slate-500">
                            Name
                        </p>
                    </th>
                    <th class="p-4 border-b border-slate-300 bg-slate-50">
                        <p class="block text-md font-normal leading-none text-slate-500">
                            Contact
                        </p>
                    </th>
                    <th class="p-4 border-b border-slate-300 bg-slate-50">
                        <p class="block text-md font-normal leading-none text-slate-500">
                            Email
                        </p>
                    </th>
                    <th class="p-4 border-b border-slate-300 bg-slate-50">
                        <p class="block text-md font-normal leading-none text-slate-500"></p>
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse ($contacts as $contact)
                    <tr class="hover:bg-slate-50 cursor-pointer" onClick="window.location = '{{ route('contact.show', ['contact' => $contact->id]) }}'">
                        <td class="p-4 border-b border-slate-200">
                            <p class="block text-md text-slate-800">
                                {{ $contact->name }}
                            </p>
                        </td>
                        <td class="p-4 border-b border-slate-200">
                            <p class="block text-md text-slate-800">
                                {{ $contact->contact }}
                            </p>
                        </td>
                        <td class="p-4 border-b border-slate-200">
                            <p class="block text-md text-slate-800">
                                {{ $contact->email }}
                            </p>
                        </td>
                        <td class="p-4 border-b border-slate-200">
                            <div class="flex">
                                <a href="{{ route('contact.edit', ['contact' => $contact->id]) }}" class="bg-yellow-500 text-sm font-semibold text-slate-800 py-1.5 px-3 rounded-lg mr-2 hover:opacity-80">
                                    Edit
                                </a>
                                <form action="{{ route('contact.destroy', ['contact' => $contact->id]) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 text-sm font-semibold text-slate-800 py-1.5 px-3 rounded-lg hover:opacity-80">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan=4><h1 class="text-3xl text-center p-3">No contact found</h1></td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>


</x-base-layout>
