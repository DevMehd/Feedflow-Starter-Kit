<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between w-full">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Créer un sondage') }}</h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form id="create-survey-form">
                    @csrf

                    @if(isset($organization) && $organization)
                        <input type="hidden" name="organization_id" value="{{ $organization->id }}" />
                        <div class="mb-4 text-sm text-gray-700">
                            {{ __('Organisation sélectionnée') }}: <strong>{{ $organization->name }}</strong>
                        </div>
                    @endif

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">{{ __('Titre') }}</label>
                        <input name="title" required type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">{{ __('Description') }}</label>
                        <textarea name="description" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">{{ __('Date de début') }}</label>
                            <input name="start_date" required type="date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">{{ __('Date de fin') }}</label>
                            <input name="end_date" required type="date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
                        </div>
                    </div>

                    <div class="mb-4 flex items-center space-x-2">
                        <input id="is_anonymous" name="is_anonymous" type="checkbox" value="1" class="rounded" />
                        <label for="is_anonymous" class="text-sm text-gray-700">{{ __('Réponses anonymes') }}</label>
                    </div>

                    <div class="flex items-center space-x-3">
                        <button id="submit-btn" type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 rounded-md text-sm">{{ __('Créer') }}</button>
                        <a href="{{ url()->previous() }}" class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-700 rounded-md text-sm">{{ __('Annuler') }}</a>
                    </div>
                    

                    <div id="form-errors" class="mt-4 text-sm text-red-600"></div>
                </form>
            </div>
        </div>
    </div>

    <script>
        (function(){
            const form = document.getElementById('create-survey-form');
            const errorsBox = document.getElementById('form-errors');

            form.addEventListener('submit', async function(e){
                e.preventDefault();
                errorsBox.textContent = '';

                const data = {};
                new FormData(form).forEach((v,k) => {
                    // normalize checkbox for is_anonymous
                    if (k === 'is_anonymous') {
                        data[k] = 1;
                    } else {
                        data[k] = v;
                    }
                });
                if (!('is_anonymous' in data)) data['is_anonymous'] = 0;

                const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                try {
                    const res = await fetch("{{ route('surveys.store') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': token,
                        },
                        body: JSON.stringify(data),
                    });

                    const json = await res.json();

                    if (!res.ok) {
                        // show validation errors
                        if (json?.errors) {
                            errorsBox.textContent = Object.values(json.errors).flat().join('\n');
                        } else if (json?.message) {
                            errorsBox.textContent = json.message;
                        } else {
                            errorsBox.textContent = 'Erreur inconnue';
                        }
                        return;
                    }

                    // Success: redirect to organization page if provided, otherwise to dashboard
                    const orgId = data.organization_id;
                    if (orgId) {
                        window.location.href = `{{ url('/') }}/organizations/${orgId}`;
                    } else {
                        window.location.href = `{{ route('dashboard') }}`;
                    }

                } catch (err) {
                    errorsBox.textContent = err.message || 'Erreur réseau';
                }
            });
        })();
    </script>
</x-app-layout>
