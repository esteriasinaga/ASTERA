@php
    $jumlahTerisi = (int) ($terisi[$k->id] ?? 0);
    $sisa = max(0, (int) $k->kuota - $jumlahTerisi);
    $persen = $k->kuota > 0 ? min(100, (int) round(($jumlahTerisi / $k->kuota) * 100)) : 0;
    $penuh = $k->status === 'dibuka' && $sisa === 0;
    $labelStatus = $penuh ? 'Kuota penuh' : match ($k->status) {
        'dibuka' => 'Tersedia', 'ditutup' => 'Pendaftaran ditutup', 'selesai' => 'Selesai', default => ucfirst($k->status)
    };
    $kelasStatus = $penuh ? 'full' : ($k->status === 'selesai' ? 'done' : ($k->status === 'ditutup' ? 'closed' : ''));
@endphp
<article class="kg-card">
  <div class="kg-card-top">
    <div>
      <span class="kg-field">{{ $k->bidang ?? 'Kegiatan sosial' }}</span>
      <h2>{{ $k->nama }}</h2>
      <p class="kg-by">Diselenggarakan oleh {{ $k->penyelenggara }}</p>
    </div>
    <span class="kg-badge {{ $kelasStatus }}">{{ $labelStatus }}</span>
  </div>
  <p class="kg-desc">{{ \Illuminate\Support\Str::limit($k->deskripsi, 145) }}</p>
  <ul class="kg-meta">
    <li><b>Tanggal</b> {{ \Carbon\Carbon::parse($k->tanggal)->locale('id')->translatedFormat('d F Y') }}</li>
    <li><b>Lokasi</b> {{ $k->lokasi }}</li>
    <li><b>Kuota</b> {{ $jumlahTerisi }} / {{ $k->kuota }} relawan diterima</li>
  </ul>
  <div class="kg-quota">
    <small><span>{{ $penuh ? 'Kuota telah terpenuhi' : ($k->status === 'selesai' ? 'Kegiatan telah berakhir' : 'Sisa kuota') }}</span><strong>{{ $sisa }} tersisa</strong></small>
    <div class="kg-bar"><i class="{{ $penuh ? 'full' : '' }}" style="width:{{ $persen }}%"></i></div>
  </div>
</article>