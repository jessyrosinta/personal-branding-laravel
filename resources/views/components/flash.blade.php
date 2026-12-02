{{-- Pesan sukses atau gagal dari redirect()->with('success' | 'error', ...). --}}
@if (session('success') || session('error'))
    <div class="container flash-wrap">
        @if (session('success'))
            <p class="flash flash--success" role="status">{{ session('success') }}</p>
        @endif
        @if (session('error'))
            <p class="flash flash--error" role="alert">{{ session('error') }}</p>
        @endif
    </div>
@endif
