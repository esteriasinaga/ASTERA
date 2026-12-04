
{{-- Popup persetujuan cookie ASTERA --}}
@php
    $sudahPilih = request()->cookie('astera_cookie_notice') !== null;
    $pilihan = json_decode((string) request()->cookie('astera_cookie_notice'), true) ?: [];
    $fungsional = (bool) ($pilihan['functional'] ?? false);
    $performa = (bool) ($pilihan['performance'] ?? false);
@endphp

@if (!$sudahPilih)
<div class="cookie-overlay" id="cookieOverlay">
    <section class="cookie-banner" id="cookieBanner"
             role="dialog" aria-modal="true" aria-labelledby="cookieTitle"
             aria-describedby="cookieDescription">

        <div class="cookie-heading">
            <span class="cookie-brand">ASTERA</span>
            <span class="cookie-leaf" aria-hidden="true">✦</span>
        </div>

        <div id="cookieChoices">
            <h2 id="cookieTitle">Kami Menggunakan Cookie</h2>

            <p id="cookieDescription" class="cookie-description">
                ASTERA menggunakan cookie untuk menjaga keamanan sesi,
                membantu website berfungsi dengan baik, dan meningkatkan
                pengalamanmu saat menjelajahi kegiatan relawan.
                Kamu dapat menentukan pilihan cookie di bawah ini.
            </p>

            <div class="cookie-actions">
                <form method="POST" action="{{ route('cookie.setuju') }}">
                    @csrf
                    <input type="hidden" name="action" value="accept">
                    <button type="submit" class="cookie-btn accept">
                        Terima Semua Cookie
                    </button>
                </form>

                <form method="POST" action="{{ route('cookie.setuju') }}">
                    @csrf
                    <input type="hidden" name="action" value="reject">
                    <button type="submit" class="cookie-btn reject">
                        Tolak Cookie Opsional
                    </button>
                </form>

                <button type="button" class="cookie-btn settings" id="cookieSettingsBtn">
                    Pengaturan Cookie
                </button>
            </div>

            <p class="cookie-footnote">
                Cookie esensial tetap aktif karena diperlukan agar website dapat berjalan.
            </p>
        </div>

        <div class="cookie-settings" id="cookieSettings" hidden>
            <h2>Pengaturan Cookie</h2>

            <p class="cookie-description">
                Pilih kategori cookie opsional yang ingin kamu izinkan.
            </p>

            <form method="POST" action="{{ route('cookie.setuju') }}">
                @csrf
                <input type="hidden" name="action" value="save">

                <label class="cookie-option">
                    <span>
                        <strong>Cookie Esensial</strong>
                        <small>Diperlukan untuk keamanan, formulir, dan sesi login.</small>
                    </span>
                    <input type="checkbox" checked disabled>
                </label>

                <label class="cookie-option">
                    <span>
                        <strong>Cookie Fungsional</strong>
                        <small>Membantu mengingat preferensi pengunjung.</small>
                    </span>
                    <input type="checkbox" name="functional" value="1" @checked($fungsional)>
                </label>

                <label class="cookie-option">
                    <span>
                        <strong>Cookie Performa</strong>
                        <small>Membantu memahami penggunaan website.</small>
                    </span>
                    <input type="checkbox" name="performance" value="1" @checked($performa)>
                </label>

                <div class="cookie-settings-actions">
                    <button type="button" class="cookie-btn reject" id="cookieBackBtn">
                        Kembali
                    </button>

                    <button type="submit" class="cookie-btn accept">
                        Simpan Pengaturan
                    </button>
                </div>
            </form>
        </div>
    </section>
</div>
@endif

<script>
(function () {
    const settingsButton = document.getElementById('cookieSettingsBtn');
    const backButton = document.getElementById('cookieBackBtn');
    const choices = document.getElementById('cookieChoices');
    const settings = document.getElementById('cookieSettings');

    if (!settingsButton || !choices || !settings) return;

    settingsButton.addEventListener('click', function () {
        choices.hidden = true;
        settings.hidden = false;
    });

    if (backButton) {
        backButton.addEventListener('click', function () {
            settings.hidden = true;
            choices.hidden = false;
        });
    }
})();
</script>
