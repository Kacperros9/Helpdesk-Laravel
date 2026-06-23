<!DOCTYPE html>
<html lang="pl">
@include('partials.head')
<body>
    @include('partials.navi')

    <main>
    <div class="hero-container">
        <svg class="hero-deco hero-deco-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 18v-6a9 9 0 0 1 18 0v6"></path>
            <path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"></path>
        </svg>
        <svg class="hero-deco hero-deco-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path>
            <rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect>
        </svg>
        <svg class="hero-deco hero-deco-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
        </svg>
        <svg class="hero-deco hero-deco-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
            <polyline points="22 4 12 14.01 9 9.01"></polyline>
        </svg>
        <svg class="hero-deco hero-deco-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
        </svg>
        <svg class="hero-deco hero-deco-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
            <line x1="8" y1="21" x2="16" y2="21"></line>
            <line x1="12" y1="17" x2="12" y2="21"></line>
        </svg>
        <svg class="hero-deco hero-deco-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
            <polyline points="22,6 12,13 2,6"></polyline>
        </svg>
        <svg class="hero-deco hero-deco-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
            <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
        </svg>

        <div class="hero-content">
            <h1 class="hero-title">Helpdesk IT</h1>
            <p class="hero-subtitle">Witamy w systemie pomocy i zgłoszeń.</p>

            <hr class="hero-divider">

            <p class="hero-description" id="hero-typewriter">
                Potrzebujesz pomocy technicznej? Nasz zespół specjalistów jest gotowy do wsparcia.
                Zaloguj się, aby wysłać zgłoszenie lub sprawdzić status swoich spraw.
            </p>

            @auth
                @php
                    $heroPanelRoute = Auth::user()->role === 'ADMIN' ? route('admin.dashboard') : route('tickets.index');
                @endphp
                <div class="cta-buttons hero-cta">
                    <a href="{{ $heroPanelRoute }}" class="cta-btn cta-btn-primary">Kliknij, aby przejść do panelu</a>
                </div>
            @endauth

            @guest
                <div class="cta-buttons hero-cta">
                    <a href="{{ route('register') }}" class="cta-btn cta-btn-primary">Załóż zgłoszenie</a>
                    <a href="{{ route('login') }}" class="cta-btn cta-btn-secondary">Zaloguj się</a>
                </div>
            @endguest
        </div>
    </div>

    <section class="home-section" id="o-nas">
        <h2 class="section-title">O nas</h2>
        <p class="section-subtitle">Jedno miejsce na wszystkie zgłoszenia do działu IT.</p>

        <p class="about-text">
            Helpdesk IT to wewnętrzny system zgłoszeń, który łączy pracowników z zespołem
            wsparcia technicznego w jednym miejscu - bez przekładania spraw między mailami,
            telefonami i karteczkami na biurku. Zgłaszasz problem, widzisz jego status
            i rozmawiasz z osobą, która się nim zajmuje, aż do zamknięcia sprawy.
        </p>

        <div class="about-grid">
            <div class="about-row">
                <span class="about-number">01</span>
                <div class="about-row-content">
                    <div class="about-row-header">
                        <span class="about-icon-wrap">
                            <svg class="about-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
                            </svg>
                        </span>
                        <h3>Szybkość</h3>
                    </div>
                    <p>Zgłoszenie trafia od razu do zespołu wsparcia, bez czekania na odpowiedź mailową.</p>
                </div>
            </div>
            <div class="about-row">
                <span class="about-number">02</span>
                <div class="about-row-content">
                    <div class="about-row-header">
                        <span class="about-icon-wrap">
                            <svg class="about-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </span>
                        <h3>Przejrzystość</h3>
                    </div>
                    <p>Zawsze wiesz, na jakim etapie jest Twoje zgłoszenie i kto się nim zajmuje.</p>
                </div>
            </div>
            <div class="about-row">
                <span class="about-number">03</span>
                <div class="about-row-content">
                    <div class="about-row-header">
                        <span class="about-icon-wrap">
                            <svg class="about-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                            </svg>
                        </span>
                        <h3>Bezpieczeństwo</h3>
                    </div>
                    <p>Dostęp do zgłoszenia mają tylko Ty, przypisany pracownik i administrator.</p>
                </div>
            </div>
        </div>
    </section>

    @if($categories->count())
        <section class="home-section" id="kategorie">
            <h2 class="section-title">W czym możemy pomóc?</h2>
            <p class="section-subtitle">Zgłoszenie możesz przypisać do jednej z poniższych kategorii.</p>

            <div class="category-marquees">
                <div class="category-marquee" data-direction="left">
                    <div class="category-track">
                        @foreach($categories as $category)
                            <span class="category-item">{{ $category->name }}</span>
                        @endforeach
                        @foreach($categories as $category)
                            <span class="category-item">{{ $category->name }}</span>
                        @endforeach
                    </div>
                </div>

                <div class="category-marquee" data-direction="right">
                    <div class="category-track">
                        @foreach($categories as $category)
                            <span class="category-item">{{ $category->name }}</span>
                        @endforeach
                        @foreach($categories as $category)
                            <span class="category-item">{{ $category->name }}</span>
                        @endforeach
                    </div>
                </div>
            </div>

        </section>
    @endif

    @if($team->count())
        <div class="team-scroller" id="zespol" style="height: {{ $team->count() * 85 }}vh;">
            <div class="team-sticky">
                <div class="team-intro">
                    <h2 class="section-title">Nasz zespół</h2>
                    <p class="section-subtitle">Ludzie, którzy faktycznie odpowiadają na Twoje zgłoszenia.</p>
                </div>

                <div class="team-slides">
                    @foreach($team as $member)
                        <div class="team-slide">
                            @if($member->avatar_url)
                                <img class="team-avatar" src="{{ $member->avatar_url }}" alt="{{ $member->name }}">
                            @else
                                <span class="team-avatar">{{ $member->initials }}</span>
                            @endif
                            <h3 class="team-name">{{ $member->name }}</h3>
                            <p class="team-description">{{ $member->description ?? 'Pomaga rozwiązywać zgłoszenia klientów.' }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <section class="home-section" id="statystyki">
        <div class="stats-inner">
            <h2 class="section-title">Liczby, które mówią same za siebie</h2>
            <p class="section-subtitle">Tak wygląda nasz system w praktyce.</p>

            <div class="stats-grid">
                <div class="stat-item">
                    <span class="stat-number" data-count="{{ $resolvedTicketsCount }}">0</span>
                    <span class="stat-label">Rozwiązanych zgłoszeń</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number" data-count="98" data-suffix="%">0</span>
                    <span class="stat-label">Zadowolonych użytkowników</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number" data-count="{{ $categories->count() }}">0</span>
                    <span class="stat-label">Kategorii wsparcia</span>
                </div>
            </div>
        </div>
    </section>

    <section class="home-section" id="faq">
        <h2 class="section-title">Najczęściej zadawane pytania</h2>

        <div class="faq-list">
            <details class="faq-item">
                <summary>Jak zgłosić problem techniczny?</summary>
                <p>Załóż konto lub zaloguj się, przejdź do "Stwórz zgłoszenie", wybierz kategorię i priorytet, a następnie opisz swój problem. Trafi ono prosto do zespołu helpdesku.</p>
            </details>

            <details class="faq-item">
                <summary>Jak sprawdzić status mojego zgłoszenia?</summary>
                <p>W zakładce "Moje Zgłoszenia" widzisz aktualny status każdej sprawy: otwarte, w trakcie realizacji lub zamknięte.</p>
            </details>

            <details class="faq-item">
                <summary>Kto zajmuje się moim zgłoszeniem?</summary>
                <p>Gdy pracownik helpdesku przyjmie zgłoszenie, zobaczysz jego imię i nazwisko przy szczegółach sprawy.</p>
            </details>

            <details class="faq-item">
                <summary>Czy mogę dopytać o szczegóły w trakcie obsługi?</summary>
                <p>Tak - w widoku zgłoszenia dostępny jest czat, w którym możesz wymieniać wiadomości z przypisanym pracownikiem do momentu zamknięcia zgłoszenia.</p>
            </details>

            <details class="faq-item">
                <summary>Jak szybko otrzymam odpowiedź?</summary>
                <p>Czas reakcji zależy od priorytetu zgłoszenia - sprawy o wysokim priorytecie są obsługiwane w pierwszej kolejności.</p>
            </details>
        </div>
    </section>

    <section class="home-section" id="kontakt">
        <h2 class="section-title">Kontakt</h2>
        <p class="section-subtitle">Wolisz napisać bezpośrednio? Jesteśmy też dostępni poza systemem.</p>

        <div class="contact-grid">
            <div class="contact-info">
                <p class="contact-line"><strong>E-mail działu IT:</strong> wsparcie@helpdesk.test</p>
                <p class="contact-line"><strong>Godziny pracy:</strong> Pon &ndash; Pt, 8:00 &ndash; 16:00</p>
                <p class="contact-line"><strong>Najszybsza droga:</strong> zgłoszenie przez system powyżej</p>
            </div>

            <form action="{{ route('contact.store') }}" method="POST" class="contact-form" novalidate>
                @csrf

                <div class="form-group">
                    <label>Imię i nazwisko</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Jan Kowalski" required>
                    <div class="error-text">@error('name'){{ $message }}@enderror</div>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="np. jan.kowalski@email.com" required>
                    <div class="error-text">@error('email'){{ $message }}@enderror</div>
                </div>

                <div class="form-group">
                    <label>Wiadomość</label>
                    <textarea name="message" class="form-control @error('message') is-invalid @enderror" rows="4" placeholder="W czym możemy pomóc?" required>{{ old('message') }}</textarea>
                    <div class="error-text">@error('message'){{ $message }}@enderror</div>
                </div>

                <button type="submit" class="contact-form-submit">Wyślij wiadomość</button>
            </form>
        </div>
    </section>
    </main>

    @include('partials.footer')

    <script src="{{ asset('js/navbar.js') }}"></script>
    <script src="{{ asset('js/home.js') }}"></script>

    @include('partials.toast')
</body>
</html>