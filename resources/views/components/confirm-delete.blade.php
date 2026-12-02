{{--
    Tombol hapus dengan konfirmasi tanpa JavaScript: "Hapus" membuka panel kecil berisi
    pertanyaan, dan data baru terhapus setelah "Ya, hapus" ditekan.
--}}
@props(['action', 'label'])
<details class="confirm-delete">
    <summary class="btn btn--danger-ghost btn--small">Hapus</summary>
    <div class="confirm-delete__panel">
        <p>Hapus <strong>{{ $label }}</strong>? Tindakan ini tidak bisa dibatalkan.</p>
        <form method="POST" action="{{ $action }}">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn--danger btn--small">Ya, hapus</button>
        </form>
    </div>
</details>
