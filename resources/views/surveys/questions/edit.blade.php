<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('surveys.show', $survey) }}" class="text-gray-500 hover:text-gray-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Edit Question') }} - {{ $survey->title }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('surveys.questions.update', [$survey, $question]) }}" x-data="questionForm()">
                        @csrf
                        @method('PUT')

                        <div class="space-y-6">
                            <!-- Question Title -->
                            <div>
                                <x-input-label for="title" :value="__('Question')" />
                                <x-text-input id="title" name="title" type="text" class="block mt-1 w-full"
                                    :value="old('title', $question->title)" required autofocus />
                                <x-input-error :messages="$errors->get('title')" class="mt-2" />
                            </div>

                            <!-- Question Type -->
                            <div>
                                <x-input-label for="question_type" :value="__('Type de question')" />
                                <select id="question_type" name="question_type" x-model="questionType"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    required>
                                    <option value="">{{ __('Sélectionner un type') }}</option>
                                    @foreach ($questionTypes as $value => $label)
                                        <option value="{{ $value }}" {{ old('question_type', $question->question_type) === $value ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('question_type')" class="mt-2" />
                            </div>

                            <!-- Options (for choice questions) -->
                            <div x-show="needsOptions" x-cloak>
                                <x-input-label :value="__('Options de réponse')" />
                                <div class="mt-2 space-y-2">
                                    <template x-for="(option, index) in options" :key="index">
                                        <div class="flex gap-2">
                                            <x-text-input type="text" :name="`options[${index}]`" x-model="options[index]"
                                                class="flex-1" placeholder="Option..." />
                                            <button type="button" @click="removeOption(index)"
                                                x-show="options.length > 2"
                                                class="px-3 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>
                                        </div>
                                    </template>
                                </div>
                                <button type="button" @click="addOption"
                                    class="mt-2 inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300">
                                    + {{ __('Add option') }}
                                </button>
                                <x-input-error :messages="$errors->get('options')" class="mt-2" />
                            </div>

                            <!-- Scale info (for scale questions) -->
                            <div x-show="questionType === 'scale'" x-cloak>
                                <div class="p-4 bg-blue-50 border border-blue-200 rounded-md">
                                    <p class="text-sm text-blue-800">
                                        <strong>Échelle de notation :</strong> Les répondants pourront choisir une valeur de 1 à 10.
                                    </p>
                                </div>
                            </div>

                            <!-- Text info -->
                            <div x-show="questionType === 'text'" x-cloak>
                                <div class="p-4 bg-blue-50 border border-blue-200 rounded-md">
                                    <p class="text-sm text-blue-800">
                                        <strong>Texte libre :</strong> Les répondants pourront saisir leur réponse en texte libre.
                                    </p>
                                </div>
                            </div>

                            <!-- Is Required -->
                            <div class="flex items-center">
                                <input type="checkbox" id="is_required" name="is_required" value="1"
                                    {{ old('is_required', $question->is_required) ? 'checked' : '' }}
                                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                <label for="is_required" class="ml-2 text-sm text-gray-700">
                                    {{ __('Question obligatoire') }}
                                </label>
                            </div>

                            <div class="flex items-center justify-end gap-4">
                                <a href="{{ route('surveys.show', $survey) }}"
                                    class="text-sm text-gray-600 hover:text-gray-900">
                                    {{ __('Cancel') }}
                                </a>
                                <x-primary-button>
                                    {{ __('Save Changes') }}
                                </x-primary-button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function questionForm() {
            return {
                questionType: '{{ old('question_type', $question->question_type) }}',
                options: @json(old('options', $question->options ?? ['', ''])),
                
                get needsOptions() {
                    return ['single_choice', 'multiple_choice'].includes(this.questionType);
                },

                addOption() {
                    this.options.push('');
                },

                removeOption(index) {
                    if (this.options.length > 2) {
                        this.options.splice(index, 1);
                    }
                }
            }
        }
    </script>
    @endpush
</x-app-layout>
