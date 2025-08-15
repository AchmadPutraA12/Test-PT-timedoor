@extends('layout.app')

@section('content')
    <h1 class="mb-6 text-2xl font-bold">Insert Rating</h1>

    <form method="post" action="{{ route('ratings.store') }}" class="max-w-xl space-y-4">
        @csrf

        <div>
            <label class="mb-1 block text-sm">Book Author</label>
            <select id="author_id" name="author_id" class="w-full rounded border p-2" required>
                <option value="">-- choose author --</option>
                @foreach ($authors as $a)
                    <option value="{{ $a->id }}" @selected($authorId == $a->id)>{{ $a->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="mb-1 block text-sm">Book Name</label>
            <select id="book_id" name="book_id" class="w-full rounded border p-2" required>
                <option value="">-- choose book --</option>
                @foreach ($books as $b)
                    <option value="{{ $b->id }}">{{ $b->title }}</option>
                @endforeach
            </select>
            <p class="mt-1 text-xs text-slate-500">Daftar buku terfilter oleh Author di atas.</p>
        </div>

        <div>
            <label class="mb-1 block text-sm">Rating</label>
            <select name="score" class="w-full rounded border p-2" required>
                @for ($i = 1; $i <= 10; $i++)
                    <option value="{{ $i }}">{{ $i }}</option>
                @endfor
            </select>
        </div>

        <button class="rounded bg-blue-600 px-5 py-2 text-white">SUBMIT</button>
    </form>

    <script>
        const a = document.getElementById('author_id');
        const b = document.getElementById('book_id');
        a?.addEventListener('change', async () => {
            b.innerHTML = '<option value="">Loading...</option>';
            if (!a.value) {
                b.innerHTML = '<option value="">-- choose book --</option>';
                return;
            }
            const res = await fetch(`{{ route('api.books.byAuthor') }}?author_id=${a.value}`, {
                cache: 'no-store'
            });
            const data = await res.json();
            b.innerHTML = '<option value="">-- choose book --</option>';
            data.forEach(row => {
                const opt = document.createElement('option');
                opt.value = row.id;
                opt.textContent = row.title;
                b.appendChild(opt);
            });
        });
    </script>
@endsection
