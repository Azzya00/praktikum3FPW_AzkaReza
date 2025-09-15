@extends('app')

@section('title', 'Gallery')

@section('content')
    <h1 style="font-size: 28px;">Gallery</h1>
    <p style="font-size: 18px;">Wujud asli sosok Karbiter</p>

    <div style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 15px; margin-top: 20px;">
        @for ($i = 1; $i <= 10; $i++)
            <div style="text-align: center;">
                <img src="{{ asset('images/rover' . $i . '.jpg') }}" 
                     alt="Rover {{ $i }}" 
                     style="width: 150px; height: auto; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.2);">
            </div>
        @endfor
    </div>
@endsection
