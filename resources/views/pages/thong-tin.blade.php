@extends('layouts.app')

@section('title', $tieuDe)

@section('content')
    <h1 class="page-title">{{ $tieuDe }}</h1>
    <p class="page-subtitle">{{ $noiDung }}</p>

    @if (!empty($lienKet))
        <div class="card-box">
            <ul class="list-group">
                @foreach ($lienKet as $tenLienKet => $url)
                    <li class="list-group-item">
                        <a href="{{ $url }}">{{ $tenLienKet }}</a>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
@endsection
