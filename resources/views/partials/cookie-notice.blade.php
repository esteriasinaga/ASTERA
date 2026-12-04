{{-- Pemberitahuan cookie: tampil sampai pengunjung menekan "Mengerti" --}}
@unless (request()->cookie('astera_cookie_notice'))
<style>
.cookie-notice{position:fixed;left:16px;right:16px;bottom:16px;z-index:40;max-width:760px;margin:0 auto;background:#fff;border:1px solid var(--line);border-radius:14px;box-shadow:0 14px 40px rgba(0,0,0,.22);padding:16px 20px;display:flex;gap:18px;align-items:center;font-size:14px}
.cookie-notice p{margin:2px 0 6px;color:var(--muted)}
.cookie-notice details{border:0;padding:0}
.cookie-notice ul{margin:6px 0 0;padding-left:18px;color:var(--muted)}
.cookie-notice .btn{white-space:nowrap}
@media (max-width:600px){.cookie-notice{flex-direction:column;align-items:stretch}}
</style>
<aside class="cookie-notice" role="region" aria-label="Pemberitahuan cookie">
    <div>
        <strong>ASTERA memakai cookie</strong>
        <p>Kami hanya memakai cookie yang diperlukan agar kamu tetap masuk dan formulir terlindungi. Tidak ada cookie iklan maupun pelacak.</p>
        <details>
            <summary>Cookie yang dipakai</summary>
            <ul>
                <li><code>astera-session</code>: menjaga sesi login. Berakhir saat kamu keluar atau setelah 120 menit tidak aktif.</li>
                <li><code>XSRF-TOKEN</code>: melindungi formulir dari serangan CSRF.</li>
                <li><code>astera_cookie_notice</code>: mengingat bahwa kamu sudah membaca pemberitahuan ini (1 tahun).</li>
            </ul>
        </details>
    </div>
    <form method="POST" action="{{ route('cookie.setuju') }}">
        @csrf
        <button type="submit" class="btn sm">Mengerti</button>
    </form>
</aside>
@endunless
