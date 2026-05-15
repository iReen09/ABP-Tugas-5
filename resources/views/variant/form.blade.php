@extends('template')

@section('title', $title)

@section('content')
<div class="col-md-6">
    <h4>{{ $title }} - {{ $product->name }}</h4>
    <form class="border p-4" method="POST" action="{{ route('variants.store', $product->id) }}">
        @csrf
        
        <div class="mb-3">
            <label for="name" class="form-label">Nama Varian</label>
            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="mb-3">
            <label for="description" class="form-label">Deskripsi</label>
            <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="processor" class="form-label">Prosesor</label>
            <input type="text" name="processor" id="processor" class="form-control @error('processor') is-invalid @enderror" value="{{ old('processor') }}">
            @error('processor')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="memory" class="form-label">Memori (RAM)</label>
            <input type="text" name="memory" id="memory" class="form-control @error('memory') is-invalid @enderror" value="{{ old('memory') }}">
            @error('memory')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="storage" class="form-label">Penyimpanan (Storage)</label>
            <input type="text" name="storage" id="storage" class="form-control @error('storage') is-invalid @enderror" value="{{ old('storage') }}">
            @error('storage')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="text-center">
            <button type="submit" class="btn btn-success">Simpan Varian</button>
            <a href="{{ route('products.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection
