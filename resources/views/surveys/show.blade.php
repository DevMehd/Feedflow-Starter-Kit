<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <a href="{{ route('surveys.index') }}" class="text-gray-500 hover:text-gray-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ $survey->title }}
                </h2>
            </div>
            @if ($canEdit)
                <div class="flex gap-2">
                    <a href="{{ route('surveys.edit', $survey) }}"
                        class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                        {{ __('Edit Survey') }}
                    </a>
                </div>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="rounded-md bg-green-50 border border-green-200 text-green-800 px-4 py-3">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Survey Information -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 space-y-4">
                    <div>
                        <p class="text-sm text-gray-500">{{ __('Description') }}</p>
                        <p class="text-base">{{ $survey->description ?? 'Aucune description' }}</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <p class="text-sm text-gray-500">{{ __('Start Date') }}</p>
                            <p class="text-base">{{ $survey->start_date->format('d/m/Y H:i') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">{{ __('End Date') }}</p>
                            <p class="text-base">{{ $survey->end_date->format('d/m/Y H:i') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">{{ __('Status') }}</p>
                            @if ($survey->isActive())
                                <span class="px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                    {{ __('Active') }}
                                </span>
                            @elseif ($survey->isEnded())
                                <span class="px-2 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-800">
                                    {{ __('Ended') }}
                                </span>
                            @else
                                <span class="px-2 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">
                                    {{ __('Upcoming') }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <input type="checkbox" disabled {{ $survey->is_anonymous ? 'checked' : '' }}
                            class="rounded border-gray-300 text-indigo-600">
                        <span class="text-sm text-gray-700">{{ __('Anonymous Survey') }}</span>
                    </div>
                </div>
            </div>

            <!-- Questions -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h3 class="text-lg font-semibold">{{ __('Questions') }}</h3>
                            <p class="text-sm text-gray-500">
                                {{ $survey->questions->count() }} question{{ $survey->questions->count() > 1 ? 's' : '' }}
                            </p>
                        </div>
                        @if ($canEdit)
                            <a href="{{ route('surveys.questions.create', $survey) }}"
                                class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                                + {{ __('Add Question') }}
                            </a>
                        @endif
                    </div>

                    @if ($survey->questions->isEmpty())
                        <div class="text-center py-8">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <p class="mt-2 text-sm text-gray-500">{{ __('No questions yet.') }}</p>
                            @if ($canEdit)
                                <a href="{{ route('surveys.questions.create', $survey) }}"
                                    class="mt-4 inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                                    {{ __('Add First Question') }}
                                </a>
                            @endif
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach ($survey->questions as $index => $question)
                                <div class="border border-gray-200 rounded-lg p-4 hover:border-gray-300 transition">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <div class="flex items-start gap-3">
                                                <span class="flex-shrink-0 flex items-center justify-center w-8 h-8 rounded-full bg-indigo-100 text-indigo-600 font-semibold text-sm">
                                                    {{ $index + 1 }}
                                                </span>
                                                <div class="flex-1">
                                                    <p class="font-medium text-gray-900">
                                                        {{ $question->title }}
                                                        @if ($question->is_required)
                                                            <span class="text-red-500">*</span>
                                                        @endif
                                                    </p>
                                                    <p class="text-sm text-gray-500 mt-1">
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">
                                                            {{ $question->getTypeLabel() }}
                                                        </span>
                                                    </p>

                                                    @if ($question->needsOptions() && !empty($question->options))
                                                        <ul class="mt-2 space-y-1">
                                                            @foreach ($question->options as $option)
                                                                <li class="text-sm text-gray-600 flex items-center gap-2">
                                                                    @if ($question->question_type === 'single_choice')
                                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                            <circle cx="12" cy="12" r="9" stroke-width="2"/>
                                                                        </svg>
                                                                    @else
                                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                            <rect x="3" y="3" width="18" height="18" rx="2" stroke-width="2"/>
                                                                        </svg>
                                                                    @endif
                                                                    {{ $option }}
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    @endif

                                                    @if ($question->question_type === 'scale')
                                                        <div class="mt-2 flex items-center gap-2 text-sm text-gray-600">
                                                            <span>Échelle : 1</span>
                                                            <div class="flex-1 h-2 bg-gray-200 rounded"></div>
                                                            <span>10</span>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        @if ($canEdit)
                                            <div class="flex items-center gap-2 ml-4">
                                                <a href="{{ route('surveys.questions.edit', [$survey, $question]) }}"
                                                    class="text-indigo-600 hover:text-indigo-900">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                    </svg>
                                                </a>
                                                <form method="POST" action="{{ route('surveys.questions.destroy', [$survey, $question]) }}"
                                                    onsubmit="return confirm('{{ __('Are you sure you want to delete this question?') }}');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                    </button>
                                                </form>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- Danger Zone -->
            @if ($canEdit)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-lg font-semibold text-red-600">{{ __('Danger Zone') }}</h3>
                                <p class="text-sm text-gray-500">
                                    {{ __('Deleting a survey will also delete all its questions and answers.') }}
                                </p>
                            </div>
                            <form method="POST" action="{{ route('surveys.destroy', $survey) }}"
                                onsubmit="return confirm('{{ __('Are you sure you want to delete this survey?') }}');">
                                @csrf
                                @method('DELETE')
                                <x-danger-button>
                                    {{ __('Delete Survey') }}
                                </x-danger-button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
