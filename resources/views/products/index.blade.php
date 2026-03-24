@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1>Produse</h1>
        <div>
            <button class="btn btn-danger me-2" onclick="deleteById()">Șterge produs</button>
            <a href="{{ route('products.create') }}" class="btn btn-primary">Adaugă produs</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success mt-3">{{ session('success') }}</div>
    @endif

    <div class="card card-elegant mt-3">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead>
            <tr>
                <th>Id</th>
                <th>Nume</th>
                <th>Pret</th>
                <th>Imagine</th>
                <th>Cantitate</th>
                <th>Producător</th>
                        <th>Nota</th>
                        <th>Timestamp</th>
                        <th class="text-end">Acțiuni</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $p)
            <tr>
                <td>{{ $p->id }}</td>
                <td>{{ $p->name }}</td>
                <td>{{ number_format($p->price, 2) }}</td>
                <td>
                    @if($p->image)
                        <div>Id: {{ $p->image->id }}</div>
                        <div><img src="/{{ $p->image->filename }}" alt="img" style="max-width:120px"></div>
                        <div>{{ $p->image->created_at }}</div>
                    @else
                        -
                    @endif
                </td>
                <td>{{ $p->quantity }}</td>
                <td>{{ $p->manufacturer }}</td>
                <td>{{ $p->rating }}</td>
                <td>{{ $p->created_at }}</td>
                        <td class="text-end">
                            <form method="POST" action="{{ route('products.destroy', $p->id) }}" onsubmit="return confirm('Sigur doriți ștergerea produsului?');" style="display:inline-block">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Șterge</button>
                            </form>
                        </td>
            </tr>
            @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>


<script>
function deleteById(){
    const id = prompt('Introduceți ID-ul produsului de șters:');
    if(!id) return;
    if(!confirm('Sigur doriți ștergerea produsului cu ID ' + id + '?')) return;
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '/products/' + encodeURIComponent(id);
    const token = '{{ csrf_token() }}';
    const csrf = document.createElement('input'); csrf.type='hidden'; csrf.name='_token'; csrf.value=token; form.appendChild(csrf);
    const method = document.createElement('input'); method.type='hidden'; method.name='_method'; method.value='DELETE'; form.appendChild(method);
    document.body.appendChild(form);
    form.submit();
}
</script>
@endsection
