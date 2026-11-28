<x-layouts.guest title="Create account">
    <div class="sm:rounded-3xl sm:border sm:border-slate-200 sm:bg-white sm:p-10 sm:shadow-xl sm:shadow-slate-900/5">

        <header>
            <h1 class="text-3xl font-bold tracking-tight text-slate-900">Create your account</h1>
            <p class="mt-2 text-slate-500">Get started in less than a minute.</p>
        </header>

        {{-- Session status message --}}
        @if (session('status'))
            <div role="status" class="anim-rise mt-6 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
                <svg class="mt-0.5 size-5 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.7-9.3a1 1 0 0 0-1.4-1.4L9 10.6 7.7 9.3a1 1 0 0 0-1.4 1.4l2 2a1 1 0 0 0 1.4 0l4-4Z" clip-rule="evenodd"/></svg>
                <p class="font-medium">{{ session('status') }}</p>
            </div>
        @endif

        {{-- Error summary --}}
        @if ($errors->any())
            <div role="alert" class="anim-rise mt-6 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <svg class="mt-0.5 size-5 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M8.3 3.2a2 2 0 0 1 3.4 0l6 10.4A2 2 0 0 1 16 16.6H4a2 2 0 0 1-1.7-3L8.3 3.2ZM10 7a1 1 0 0 1 1 1v2.5a1 1 0 1 1-2 0V8a1 1 0 0 1 1-1Zm0 7a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd"/></svg>
                <p class="font-medium">We couldn’t create your account. Please review the highlighted fields below.</p>
            </div>
        @endif

        <form id="register-form" method="POST" action="{{ route('register.store') }}" class="mt-8 space-y-5" novalidate>
            @csrf

            <x-auth.input label="Full name" name="name" type="text"
                          placeholder="Jane Doe" autocomplete="name" required autofocus />

            <x-auth.input label="Email address" name="email" type="email"
                          placeholder="you@example.com" autocomplete="email"
                          inputmode="email" autocapitalize="none" spellcheck="false" required />

            <x-auth.password-input label="Password" name="password"
                                   placeholder="Create a strong password"
                                   autocomplete="new-password"
                                   aria-describedby="password-requirements" required>
                <div id="password-requirements" class="mt-3">
                    <div class="flex gap-1.5" aria-hidden="true">
                        @for ($i = 0; $i < 4; $i++)
                            <span data-bar class="h-1.5 flex-1 rounded-full bg-slate-200 transition-colors duration-300"></span>
                        @endfor
                    </div>
                    <p id="password-strength-label" aria-live="polite" class="mt-1.5 min-h-4 text-xs font-medium text-slate-600"></p>

                    <ul class="mt-2 grid gap-1 text-xs text-slate-500 sm:grid-cols-2">
                        @foreach ([
                            'length' => 'At least 8 characters',
                            'case'   => 'Upper and lowercase letters',
                            'number' => 'At least one number',
                            'symbol' => 'At least one symbol',
                        ] as $rule => $text)
                            <li data-rule="{{ $rule }}" data-met="false"
                                class="group flex items-center gap-1.5 transition-colors data-[met=true]:text-emerald-600">
                                <svg class="size-3.5 shrink-0 group-data-[met=true]:hidden" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="10" cy="10" r="6.5"/></svg>
                                <svg class="hidden size-3.5 shrink-0 group-data-[met=true]:block" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.7-9.3a1 1 0 0 0-1.4-1.4L9 10.6 7.7 9.3a1 1 0 0 0-1.4 1.4l2 2a1 1 0 0 0 1.4 0l4-4Z" clip-rule="evenodd"/></svg>
                                <span>{{ $text }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </x-auth.password-input>

            <x-auth.password-input label="Confirm password" name="password_confirmation"
                                   placeholder="Re-enter your password"
                                   autocomplete="new-password" required>
                <p id="password-match" aria-live="polite" class="mt-1.5 hidden text-sm font-medium"></p>
            </x-auth.password-input>

            {{-- Terms (plain text until real pages exist) --}}
            <div>
                <label class="flex cursor-pointer items-start gap-3 text-sm leading-relaxed text-slate-600">
                    <input type="checkbox" name="terms" value="1" required
                           @checked(old('terms'))
                           @if ($errors->has('terms')) aria-invalid="true" aria-describedby="terms-error" @endif
                           class="mt-0.5 size-4.5 shrink-0 cursor-pointer rounded-sm border-slate-300 accent-indigo-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                    <span>I agree to the Terms of Service and Privacy Policy.</span>
                </label>
                <x-auth.error :message="$errors->first('terms')" id="terms-error" />
            </div>

            <x-auth.button data-submit loading-text="Creating your account…">Create account</x-auth.button>
        </form>

        {{-- Renders only once a route named "login" exists (Feature 2). Nothing is invented here. --}}
        @if (Route::has('login'))
            <p class="mt-8 text-center text-sm text-slate-500">
                Already have an account?
                <a href="{{ route('login') }}" class="font-semibold text-indigo-600 transition hover:text-indigo-700 hover:underline">Sign in</a>
            </p>
        @endif
    </div>

    @push('scripts')
        <script>
            (() => {
                const form = document.getElementById('register-form');
                const password = document.getElementById('password');
                const confirm = document.getElementById('password_confirmation');
                if (!form || !password || !confirm) return;

                /* ---- Live password requirements (a usability hint; the server is the authority) ---- */
                const rules = {
                    length: (v) => v.length >= 8,
                    case:   (v) => /\p{Ll}/u.test(v) && /\p{Lu}/u.test(v),
                    number: (v) => /\p{N}/u.test(v),
                    symbol: (v) => /[\p{Z}\p{S}\p{P}]/u.test(v),
                };
                const levels = [
                    { text: 'Weak',   bar: 'bg-red-500' },
                    { text: 'Fair',   bar: 'bg-amber-500' },
                    { text: 'Good',   bar: 'bg-emerald-500' },
                    { text: 'Strong', bar: 'bg-emerald-600' },
                ];
                const barColors = [...levels.map((l) => l.bar), 'bg-slate-200'];
                const bars = form.querySelectorAll('[data-bar]');
                const strengthLabel = document.getElementById('password-strength-label');
                const items = form.querySelectorAll('[data-rule]');

                const updateStrength = () => {
                    const value = password.value;
                    let met = 0;

                    items.forEach((item) => {
                        const ok = rules[item.dataset.rule](value);
                        item.dataset.met = String(ok);
                        if (ok) met++;
                    });

                    let level = 0;
                    if (value !== '') level = rules.length(value) ? Math.max(met, 1) : 1;

                    bars.forEach((bar, index) => {
                        bar.classList.remove(...barColors);
                        bar.classList.add(index < level ? levels[level - 1].bar : 'bg-slate-200');
                    });
                    strengthLabel.textContent = level ? `Password strength: ${levels[level - 1].text}` : '';
                };

                /* ---- Live "passwords match" feedback ---- */
                const match = document.getElementById('password-match');
                const updateMatch = () => {
                    if (confirm.value === '') {
                        match.classList.add('hidden');
                        match.textContent = '';
                        return;
                    }
                    const ok = confirm.value === password.value;
                    match.classList.remove('hidden');
                    match.textContent = ok ? 'Passwords match.' : 'Passwords do not match yet.';
                    match.classList.toggle('text-emerald-600', ok);
                    match.classList.toggle('text-amber-600', !ok);
                };

                password.addEventListener('input', () => { updateStrength(); updateMatch(); });
                confirm.addEventListener('input', updateMatch);
                updateStrength();

                /* ---- Loading state + double-submit protection ---- */
                const button = form.querySelector('[data-submit]');
                let submitting = false;

                form.addEventListener('submit', (event) => {
                    if (submitting) {
                        event.preventDefault();
                        return;
                    }
                    submitting = true;
                    button.dataset.loading = 'true';
                    button.setAttribute('aria-busy', 'true');
                });

                // Restore the button if the user returns via the back/forward cache.
                window.addEventListener('pageshow', (event) => {
                    if (!event.persisted) return;
                    submitting = false;
                    delete button.dataset.loading;
                    button.removeAttribute('aria-busy');
                });

                /* ---- After a failed submit, move focus to the first invalid field ---- */
                form.querySelector('[aria-invalid="true"]')?.focus();
            })();
        </script>
    @endpush
</x-layouts.guest>