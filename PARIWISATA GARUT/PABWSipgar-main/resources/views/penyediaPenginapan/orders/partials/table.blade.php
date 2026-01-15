<table class="table table-hover align-middle">
    <thead class="table-light">
        <tr>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($penginapans as $p)
        <tr>
            <td>{{ $p->name }}</td>
            <td>{{ $p->category }}</td>
            <td>{{ $p->is_active ? 'Aktif' : 'Tidak Aktif' }}</td>
            <td>
                <a href="{{ route('penyediaPenginapan.penginapans.show', $p->id) }}" class="btn btn-sm btn-info">Detail</a>
                <a href="{{ route('penyediaPenginapan.penginapans.edit', $p->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('penyediaPenginapan.penginapans.destroy', $p->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus penginapan ini?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
