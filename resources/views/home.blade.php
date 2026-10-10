<div class="card-body">
    <h5 class="card-title">Formulir Pertanyaan</h5>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('question.store') }}" method="POST">
        @csrf

        <div>
            <label for="nama">Nama</label>
            <input type="text" name="nama">
        </div>

        <div>
            <label for="email">Email</label>
            <input type="text" name="email">
        </div>

        <div>
            <label for="pertanyaan">Pertanyaan</label>
            <textarea name="pertanyaan" rows="4"></textarea>
        </div>

        <button type="submit">Kirim Pertanyaan</button>
    </form>
</div>