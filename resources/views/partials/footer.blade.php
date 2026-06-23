<footer class="site-footer">
    <div class="footer-columns">
        <div class="footer-col footer-col-brand">
            <p class="footer-tagline">System zgłoszeń i wsparcia IT - jedno miejsce na wszystkie problemy techniczne w firmie.</p>
        </div>

        <div class="footer-col">
            <h4 class="footer-col-title">Nawigacja</h4>
            <a href="{{ url('/') }}">Strona główna</a>
            <a href="{{ url('/') }}#o-nas">O nas</a>
            <a href="{{ url('/') }}#kategorie">Kategorie</a>
            <a href="{{ url('/') }}#zespol">Nasz zespół</a>
            <a href="{{ url('/') }}#faq">FAQ</a>
            <a href="{{ url('/') }}#kontakt">Kontakt</a>
        </div>

        <div class="footer-col">
            <h4 class="footer-col-title">Kontakt</h4>
            <p class="footer-line">wsparcie@helpdesk.test</p>
            <p class="footer-line">Pon&ndash;Pt, 8:00&ndash;16:00</p>
        </div>

        <div class="footer-col">
            <h4 class="footer-col-title">Konto</h4>
            <a href="{{ route('login') }}">Zaloguj się</a>
            <a href="{{ route('register') }}">Zarejestruj się</a>
        </div>
    </div>

    <div class="footer-bottom">
        <p class="footer-copy">&copy; {{ date('Y') }} Helpdesk IT. Wszelkie prawa zastrzeżone.</p><br>
        <p class="footer-copy">Twórca: Kacper Gromala</p>
    </div>
</footer>
