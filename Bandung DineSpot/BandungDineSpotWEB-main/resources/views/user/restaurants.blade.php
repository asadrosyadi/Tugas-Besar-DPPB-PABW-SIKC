<h1>Daftar Restoran</h1>

@if($restaurants->isEmpty())
    <p>Belum ada restoran tersedia.</p>
@else
    <ul>
        @foreach ($restaurants as $r)
            <li>
                {{ $r->name }} <br>
                {{ $r->address }}
            </li>
        @endforeach
    </ul>
@endif
