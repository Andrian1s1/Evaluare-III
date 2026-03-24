@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card card-elegant">
        <div class="card-body">
            <h3 class="mb-3">Adaugă produs</h3>
            <a href="{{ route('products.index') }}" class="btn btn-secondary mb-3">Înapoi</a>

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nume</label>
                        <input name="name" value="{{ old('name') }}" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Preț</label>
                        <input name="price" type="number" step="0.01" value="{{ old('price', 0) }}" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Cantitate</label>
                        <input name="quantity" type="number" value="{{ old('quantity', 0) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Producător</label>
                        <input name="manufacturer" value="{{ old('manufacturer') }}" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Notă (1-5)</label>
                        <input name="rating" type="number" min="1" max="5" value="{{ old('rating', 1) }}" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Imagine</label>
                        <input name="image" type="file" class="form-control">
                    </div>
                </div>

                <div class="mt-4">
                    <button class="btn btn-primary">Salvează</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
