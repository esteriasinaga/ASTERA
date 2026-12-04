{{-- Notifikasi dari session flash: ->with('status', '...') atau ->with('error', '...').
     Data flash hanya hidup untuk 1 request berikutnya, lalu otomatis dihapus Laravel. --}}
@if (session('status') || session('error'))
<div class="flash-toast {{ session('error') ? 'err' : '' }}" id="flashToast" role="{{ session('error') ? 'alert' : 'status' }}">
    <span>{{ session('error') ?? session('status') }}</span>
    <button type="button" aria-label="Tutup" onclick="this.parentElement.remove()">&times;</button>
</div>
<style>
.flash-toast{position:fixed;top:84px;left:50%;transform:translateX(-50%);z-index:10000;display:flex;align-items:center;gap:14px;max-width:min(560px,calc(100% - 32px));padding:12px 18px;border-radius:14px;background:var(--panel2);border:1px solid rgba(142,224,168,.35);color:var(--ok);font:500 .9rem var(--sans);box-shadow:0 12px 34px rgba(0,0,0,.4);animation:flashIn .35s ease both}
.flash-toast.err{border-color:rgba(255,180,173,.4);color:var(--bad)}
.flash-toast button{background:none;border:0;color:inherit;font-size:1.3rem;line-height:1;cursor:pointer}
@keyframes flashIn{from{opacity:0;transform:translate(-50%,-10px)}to{opacity:1;transform:translate(-50%,0)}}
@media (prefers-reduced-motion:reduce){.flash-toast{animation:none}}
</style>
<script>setTimeout(function(){var t=document.getElementById('flashToast');if(t)t.remove();},6000);</script>
@endif
