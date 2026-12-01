@extends('layouts.front')

@section('title', 'Test de connaissances · ONG TAUF')
@section('meta_description', 'Testez vos connaissances sur l’ONG TAUF, ses programmes et ses actions au Bénin.')

@section('content')
    <x-front.banner
        title="Test de connaissances"
        subtitle="Vous pensez connaître l’ONG TAUF ? Répondez à quelques questions et découvrez votre résultat."
        :crumbs="['Test de connaissances' => null]" />

    <section class="container-tauf py-16">
        @if ($result)
            <div class="mx-auto mb-10 max-w-3xl overflow-hidden rounded-3xl bg-tauf-green-dark text-white shadow-xl">
                <div class="p-8 sm:p-10">
                    <span class="text-xs font-bold uppercase tracking-[0.25em] text-tauf-gold">Votre résultat</span>
                    <h2 class="mt-3 font-serif text-3xl font-bold {{ $result['level']['color'] }} sm:text-4xl">{{ $result['level']['label'] }}</h2>
                    <p class="mt-2 text-white/85">
                        Bravo {{ $result['name'] }} ! Vous avez obtenu
                        <strong class="text-white">{{ $result['score'] }} / {{ $result['total'] }}</strong>
                        bonnes réponses, soit <strong class="text-white">{{ $result['percentage'] }} %</strong>.
                    </p>
                    <div class="mt-6 h-2 w-full overflow-hidden rounded-full bg-white/20">
                        <div class="h-full rounded-full bg-tauf-gold" style="width: {{ $result['percentage'] }}%"></div>
                    </div>
                    <p class="mt-5 text-sm leading-relaxed text-white/85">{{ $result['level']['message'] }}</p>
                    <a href="{{ route('quiz.show') }}" class="btn-outline mt-6 !border-white/40 !text-white">Refaire le test</a>
                </div>
            </div>

            <div class="mx-auto mb-12 max-w-3xl space-y-3">
                @foreach ($result['details'] as $detail)
                    <div class="card flex items-start gap-3 p-4">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-xs font-bold text-white {{ $detail['correct'] ? 'bg-tauf-green' : 'bg-tauf-red' }}">
                            {{ $detail['correct'] ? '✓' : '✕' }}
                        </span>
                        <div class="min-w-0 text-sm">
                            <p class="font-semibold text-tauf-ink">{{ $detail['question'] }}</p>
                            <p class="mt-1 text-tauf-gray">Votre réponse : {{ $detail['chosen'] ?: '—' }}</p>
                            @unless ($detail['correct'])
                                <p class="mt-1 font-medium text-tauf-green">Bonne réponse : {{ $detail['correct_answer'] }}</p>
                            @endunless
                            <p class="mt-1 text-xs text-tauf-gray">{{ $detail['explanation'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="mx-auto max-w-3xl">
            <span class="eyebrow"><span class="h-px w-8 bg-tauf-gold"></span>Quiz<span class="h-px w-8 bg-tauf-gold"></span></span>
            <h2 class="section-title">Testez vos connaissances</h2>
            <p class="mt-4 text-tauf-gray">{{ config('quiz.intro') }}</p>

            <form method="POST" action="{{ route('quiz.store') }}" class="mt-10 space-y-8">
                @csrf

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="quiz-name" class="mb-1.5 block text-sm font-semibold text-tauf-ink">Nom <span class="text-tauf-red">*</span></label>
                        <input id="quiz-name" name="name" type="text" value="{{ old('name') }}" required maxlength="100"
                               class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                        @error('name')<p class="mt-1 text-xs text-tauf-red">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="quiz-email" class="mb-1.5 block text-sm font-semibold text-tauf-ink">E-mail <span class="text-tauf-red">*</span></label>
                        <input id="quiz-email" name="email" type="email" value="{{ old('email') }}" required maxlength="150"
                               class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-tauf-green focus:outline-none">
                        @error('email')<p class="mt-1 text-xs text-tauf-red">{{ $message }}</p>@enderror
                    </div>
                </div>

                @foreach ($questions as $index => $question)
                    @php($questionIndex = $index)
                    <fieldset class="card p-6">
                        <legend class="font-display text-lg font-bold text-tauf-ink">Question {{ $loop->iteration }} — {{ $question['question'] }}</legend>
                        <div class="mt-5 space-y-2.5">
                            @foreach ($question['options'] as $optionIndex => $option)
                                <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-gray-100 px-4 py-3 text-sm transition has-[:checked]:border-tauf-green has-[:checked]:bg-tauf-green-light/60 hover:border-tauf-green">
                                    <input type="radio" name="answers[{{ $questionIndex }}]" value="{{ $optionIndex }}" required
                                           @checked(old("answers.{$questionIndex}") !== null && (int) old("answers.{$questionIndex}") === (int) $optionIndex)
                                           class="h-4 w-4 accent-tauf-green">
                                    <span class="text-tauf-ink">{{ $option }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error("answers.{$questionIndex}")<p class="mt-2 text-xs text-tauf-red">{{ $message }}</p>@enderror
                    </fieldset>
                @endforeach

                <div class="flex flex-wrap items-center gap-4">
                    <button type="submit" class="btn-primary">Voir mon résultat</button>
                    <span class="text-xs text-tauf-gray">Vos réponses sont enregistrées pour nous aider à mieux faire connaître nos actions.</span>
                </div>
            </form>
        </div>
    </section>
@endsection
