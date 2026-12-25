@extends('admin.layouts.app')
@section('title', 'Pengetahuan Fara')
@section('content')
<div class="panel">
    <div class="mb-4">
        <h5 class="font-semibold text-lg dark:text-white-light">🤖 Pengetahuan Fara</h5>
        <p class="text-sm text-gray-500">
            Ini yang diketahui Fara tentang FAFGEN (cara masuk, belanja, affiliate, verifikasi, komisi, payout).
            Tulis hanya hal yang boleh dibagikan ke pengunjung. Jangan menaruh data pribadi, kata sandi, atau kunci.
            Perubahan berlaku langsung di percakapan berikutnya.
        </p>
        <p class="text-xs mt-2">
            Sumber sekarang:
            <strong>{{ $usingCustom ? 'hasil editanmu' : 'teks bawaan' }}</strong>.
            Tulis <code>@{{LEVELS}}</code> untuk memasukkan aturan level yang berlaku (otomatis dari menu Komisi &amp; Level)
            dan <code>@{{START}}</code> untuk nama level awal.
        </p>
    </div>

    <form action="{{ route('admin.raybot-knowledge.update') }}" method="POST">
        @csrf
        <textarea name="knowledge" rows="26" class="form-textarea w-full font-mono text-sm" required>{{ old('knowledge', $text) }}</textarea>
        @error('knowledge')<div class="text-red-600 text-sm mt-1">{{ $message }}</div>@enderror
        <div class="flex flex-wrap gap-2 mt-3">
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </form>

    @if($usingCustom)
    <form action="{{ route('admin.raybot-knowledge.reset') }}" method="POST" class="mt-2"
          onsubmit="return confirm('Kembalikan ke teks bawaan? Editanmu akan hilang.')">
        @csrf
        <button type="submit" class="btn btn-outline-warning btn-sm">Kembalikan ke teks bawaan</button>
    </form>
    @endif

    <details class="mt-6">
        <summary class="cursor-pointer font-semibold text-sm">Pratinjau yang dibaca Fara (angka level sudah terisi)</summary>
        <pre class="text-xs whitespace-pre-wrap mt-2 p-3 bg-gray-50 rounded">{{ $preview }}</pre>
    </details>
</div>
@endsection
