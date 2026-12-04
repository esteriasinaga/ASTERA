{{-- Pop up persetujuan cookie (gaya Frisian Flag).
     - Belum ada pilihan tersimpan: pop up muncul di setiap halaman dan setiap refresh.
     - Setelah menekan Terima Semua / Tolak Cookie Opsional / Simpan Pengaturan: pilihan
       tersimpan 1 tahun di cookie "astera_cookie_notice" dan pop up TIDAK muncul lagi
       (juga di tab/jendela baru). Hanya tombol kecil "Pengaturan Cookie" di kiri bawah
       yang tersisa untuk mengubah pilihan.
     - Tombol "Pengaturan" di pop up membuka panel pilihan cookie. --}}
@php
    $sudahPilih = request()->cookie('astera_cookie_notice') !== null;
    $pilihan    = json_decode((string) request()->cookie('astera_cookie_notice'), true) ?: [];
    $fungsional = (bool) ($pilihan['functional'] ?? false);
    $performa   = (bool) ($pilihan['performance'] ?? false);
@endphp

<div class="cookie-banner" id="cookieBanner" role="dialog" aria-label="Pemberitahuan cookie" @if($sudahPilih) hidden @endif>
    <div class="cookie-content">
        <div class="cookie-text">
            <strong>ASTERA menggunakan cookie</strong>
            <p>
                Kami menggunakan cookie untuk menjaga sesi masuk dan meningkatkan
                kenyamanan Anda saat menjelajahi kegiatan relawan.
            </p>
        </div>

        <div class="cookie-actions">
            <form method="POST" action="{{ route('cookie.setuju') }}">
                @csrf
                <input type="hidden" name="action" value="accept">
                <button type="submit" class="cookie-btn accept">Terima Semua</button>
            </form>

            <form method="POST" action="{{ route('cookie.setuju') }}">
                @csrf
                <input type="hidden" name="action" value="reject">
                <button type="submit" class="cookie-btn reject">Tolak Cookie Opsional</button>
            </form>

            <button type="button" class="cookie-btn settings" id="cookieSettingsBtn" aria-expanded="false">Pengaturan</button>
        </div>
    </div>

    <div class="cookie-settings" id="cookieSettings" hidden>
        <form method="POST" action="{{ route('cookie.setuju') }}">
            @csrf
            <input type="hidden" name="action" value="save">

            <h4>Pengaturan Cookie</h4>
            <p>Pilih jenis cookie yang ingin kamu izinkan.</p>

            <div class="cookie-option">
                <div>
                    <strong>Cookie Esensial</strong>
                    <small>Diperlukan agar website dapat berfungsi (sesi login, keamanan formulir).</small>
                </div>
                <input type="checkbox" checked disabled>
            </div>

            <div class="cookie-option">
                <div>
                    <strong>Cookie Fungsional</strong>
                    <small>Membantu mengingat preferensi pengunjung.</small>
                </div>
                <input type="checkbox" name="functional" value="1" @checked($fungsional)>
            </div>

            <div class="cookie-option">
                <div>
                    <strong>Cookie Performa</strong>
                    <small>Membantu memahami penggunaan website.</small>
                </div>
                <input type="checkbox" name="performance" value="1" @checked($performa)>
            </div>

            <button type="submit" class="cookie-btn accept" style="margin-top:14px">Simpan Pengaturan</button>
        </form>
    </div>
</div>

<button type="button" class="cookie-reopen" id="cookieReopen" @unless($sudahPilih) hidden @endunless>
    Pengaturan Cookie
</button>

<script>
(function () {
    var banner   = document.getElementById('cookieBanner');
    var settings = document.getElementById('cookieSettings');
    var btnSet   = document.getElementById('cookieSettingsBtn');
    var reopen   = document.getElementById('cookieReopen');
    if (!banner) return;

    var SUDAH_PILIH = {{ $sudahPilih ? 'true' : 'false' }};
    // false = (bawaan) pop up hilang selamanya setelah pengunjung memilih.
    // true  = khusus demo/pengujian: pop up muncul lagi di setiap tab/jendela baru
    //         walau pilihan sudah tersimpan, sampai pengunjung memilih lagi di tab itu.
    var TAMPIL_TIAP_KUNJUNGAN = false;
    var KUNCI = 'astera_cookie_dipilih';

    function bukaPengaturan(buka) {
        settings.hidden = !buka;
        btnSet.setAttribute('aria-expanded', String(buka));
    }

    btnSet.addEventListener('click', function () {
        bukaPengaturan(settings.hidden);
    });

    reopen.addEventListener('click', function () {
        banner.hidden = false;
        bukaPengaturan(true);
        reopen.hidden = true;
    });

    // Tandai "sudah memilih di kunjungan ini" saat salah satu form di pop up dikirim
    var storageBisa = true;
    try { sessionStorage.getItem(KUNCI); } catch (e) { storageBisa = false; }

    banner.addEventListener('submit', function () {
        try { sessionStorage.setItem(KUNCI, '1'); } catch (e) {}
    });

    // Refresh sebelum memilih: pop up tetap tampil
    if (SUDAH_PILIH && TAMPIL_TIAP_KUNJUNGAN && storageBisa) {
        var sudahMemilihDiSini = sessionStorage.getItem(KUNCI) === '1';
        if (!sudahMemilihDiSini) {
            banner.hidden = false;
            reopen.hidden = true;
        }
    }
})();
</script>
