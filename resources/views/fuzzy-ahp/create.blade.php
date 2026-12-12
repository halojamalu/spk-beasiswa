@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-edit"></i> Input Perbandingan Berpasangan Kriteria</h5>
                </div>

                <div class="card-body">
                    <div class="alert alert-info">
                        <h6 class="alert-heading"><i class="fas fa-info-circle"></i> Petunjuk Pengisian</h6>
                        <ol class="mb-0">
                            <li>Bandingkan setiap pasangan kriteria menggunakan skala perbandingan di bawah</li>
                            <li>Gunakan nilai <strong>1–9</strong> jika <em>Kriteria Baris</em> lebih penting dari <em>Kriteria Kolom</em></li>
                            <li>Gunakan nilai <strong>1/2–1/9 (resiprokal)</strong> jika <em>Kriteria Kolom</em> yang lebih penting — sel kuning akan otomatis terisi kebalikannya</li>
                            <li>Nilai 1 = sama penting &nbsp;|&nbsp; 3 = sedikit lebih penting &nbsp;|&nbsp; 5 = lebih penting &nbsp;|&nbsp; 7 = sangat lebih penting &nbsp;|&nbsp; 9 = mutlak lebih penting</li>
                        </ol>
                    </div>

                    <form action="{{ route('fuzzy-ahp.store') }}" method="POST" id="formPerbandingan">
                        @csrf
                        <input type="hidden" name="periode_id" value="{{ $periodeAktif->id }}">

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th width="15%" class="text-center">Kriteria</th>
                                        @foreach($kriteria as $k)
                                            <th class="text-center">{{ $k->kode_kriteria }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($kriteria as $i => $k1)
                                    <tr>
                                        <td class="table-secondary text-center">
                                            <strong>{{ $k1->kode_kriteria }}</strong><br>
                                            <small>{{ $k1->nama_kriteria }}</small>
                                        </td>
                                        @foreach($kriteria as $j => $k2)
                                            <td class="text-center">
                                                @if($i == $j)
                                                    <input type="number" class="form-control form-control-sm text-center" 
                                                        value="1" readonly style="background-color: #e9ecef;">
                                                @elseif($i < $j)
                                                    <select class="form-select form-select-sm" 
                                                        name="perbandingan[{{ $k1->id }}_{{ $k2->id }}]" 
                                                        required onchange="updateReciprocal({{ $k1->id }}, {{ $k2->id }}, this.value)">
                                                        <option value="">— Pilih —</option>
                                                        <optgroup label="Baris lebih penting">
                                                            <option value="9">9 — Mutlak lebih penting</option>
                                                            <option value="8">8 — Antara 7 dan 9</option>
                                                            <option value="7">7 — Sangat lebih penting</option>
                                                            <option value="6">6 — Antara 5 dan 7</option>
                                                            <option value="5">5 — Lebih penting</option>
                                                            <option value="4">4 — Antara 3 dan 5</option>
                                                            <option value="3">3 — Sedikit lebih penting</option>
                                                            <option value="2">2 — Antara 1 dan 3</option>
                                                            <option value="1">1 — Sama penting</option>
                                                        </optgroup>
                                                        <optgroup label="Kolom lebih penting (Resiprokal)">
                                                            <option value="0.500000">1/2 — Kebalikan antara 1 dan 3</option>
                                                            <option value="0.333333">1/3 — Kebalikan sedikit lebih penting</option>
                                                            <option value="0.250000">1/4 — Kebalikan antara 3 dan 5</option>
                                                            <option value="0.200000">1/5 — Kebalikan lebih penting</option>
                                                            <option value="0.166667">1/6 — Kebalikan antara 5 dan 7</option>
                                                            <option value="0.142857">1/7 — Kebalikan sangat lebih penting</option>
                                                            <option value="0.125000">1/8 — Kebalikan antara 7 dan 9</option>
                                                            <option value="0.111111">1/9 — Kebalikan mutlak lebih penting</option>
                                                        </optgroup>
                                                    </select>
                                                @else
                                                    <input type="text" 
                                                        class="form-control form-control-sm text-center reciprocal" 
                                                        id="reciprocal_{{ $k2->id }}_{{ $k1->id }}"
                                                        value="1" 
                                                        readonly 
                                                        style="background-color: #fff3cd;">
                                                @endif
                                            </td>
                                        @endforeach
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="alert alert-warning mt-3">
                            <strong><i class="fas fa-lightbulb"></i> Catatan:</strong>
                            <ul class="mb-0">
                                <li>Sel <span class="badge bg-secondary">Abu-abu</span> = diagonal, nilai 1 (otomatis)</li>
                                <li>Sel <span class="badge" style="background-color: #fff3cd; color: #000;">Kuning</span> = resiprokal otomatis (1 ÷ nilai sel putih pasangannya) — hanya tampilan, tidak perlu diisi</li>
                                <li>Pilih nilai <strong>1–9</strong> jika baris lebih penting; pilih <strong>1/2–1/9</strong> jika kolom yang lebih penting</li>
                                <li>Pastikan <strong>semua</strong> sel putih sudah dipilih sebelum menyimpan</li>
                            </ul>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('fuzzy-ahp.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save"></i> Simpan Perbandingan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Reference Card -->
            <div class="card mt-3">
                <div class="card-header bg-light">
                    <h6 class="mb-0"><i class="fas fa-book"></i> Referensi Skala Perbandingan</h6>
                </div>
                <div class="card-body">
                    <table class="table table-sm table-bordered mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="10%" class="text-center">Nilai</th>
                                <th>Keterangan</th>
                                <th width="30%">Contoh</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td class="text-center fw-bold">9</td><td>Mutlak lebih penting</td><td>Kriteria baris mutlak lebih penting dari kolom</td></tr>
                            <tr><td class="text-center fw-bold">7</td><td>Sangat lebih penting</td><td>Kriteria baris sangat lebih penting dari kolom</td></tr>
                            <tr><td class="text-center fw-bold">5</td><td>Lebih penting</td><td>Kriteria baris lebih penting dari kolom</td></tr>
                            <tr><td class="text-center fw-bold">3</td><td>Sedikit lebih penting</td><td>Kriteria baris sedikit lebih penting dari kolom</td></tr>
                            <tr><td class="text-center fw-bold">1</td><td>Sama penting</td><td>Kedua kriteria sama pentingnya</td></tr>
                            <tr class="table-warning">
                                <td class="text-center fw-bold">1/3</td>
                                <td>Kebalikan sedikit lebih penting <small class="text-muted">(≈ 0.3333)</small></td>
                                <td>Kriteria kolom sedikit lebih penting dari baris</td>
                            </tr>
                            <tr class="table-warning">
                                <td class="text-center fw-bold">1/5</td>
                                <td>Kebalikan lebih penting <small class="text-muted">(0.2)</small></td>
                                <td>Kriteria kolom lebih penting dari baris</td>
                            </tr>
                            <tr class="table-warning">
                                <td class="text-center fw-bold">1/7</td>
                                <td>Kebalikan sangat lebih penting <small class="text-muted">(≈ 0.1429)</small></td>
                                <td>Kriteria kolom sangat lebih penting dari baris</td>
                            </tr>
                            <tr class="table-warning">
                                <td class="text-center fw-bold">1/9</td>
                                <td>Kebalikan mutlak lebih penting <small class="text-muted">(≈ 0.1111)</small></td>
                                <td>Kriteria kolom mutlak lebih penting dari baris</td>
                            </tr>
                            <tr class="table-secondary">
                                <td class="text-center">2,4,6,8</td>
                                <td colspan="2">Nilai antara (dan resiprokalnya 1/2, 1/4, 1/6, 1/8 tersedia di dropdown)</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function updateReciprocal(id1, id2, value) {
    const reciprocalField = document.getElementById('reciprocal_' + id2 + '_' + id1);
    if (!reciprocalField || !value) return;

    const reciprocal = 1 / parseFloat(value);

    // Jika hasil mendekati bilangan bulat (mis. 1/0.333333 ≈ 3.000009),
    // tampilkan sebagai bulat agar lebih rapi di sel kuning.
    const rounded = Math.round(reciprocal);
    reciprocalField.value = Math.abs(reciprocal - rounded) < 0.01
        ? rounded.toFixed(4)
        : reciprocal.toFixed(4);
}

// Inisialisasi resiprokal saat halaman dimuat (jika ada nilai default)
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('select[name^="perbandingan"]').forEach(function(select) {
        if (select.value) {
            const match = select.name.match(/\[(\d+)_(\d+)\]/);
            if (match) {
                updateReciprocal(match[1], match[2], select.value);
            }
        }
    });
});
</script>
@endsection