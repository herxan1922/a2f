@extends('layouts.app')

@section('content')
{{-- <h1>INI HALAMAN DARI two-factor.blade.php</h1> <!-- TEST BARIS INI --> --}}
<div class="max-w-md mx-auto mt-10 bg-white p-6 rounded shadow">
    <h2 class="text-xl font-bold mb-4">Enter Two Factor Authentication Code</h2>

    @if(session('error'))
        <div class="text-red-500 mb-4">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="text-red-500 mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('two-factor.store') }}">
        @csrf
        <label class="block mb-2">Two Factor Code:</label>
        <input type="text" name="code" class="border p-2 w-full mb-4" required>

        <button type="submit" style="background-color: #28a745; color: white; padding: 10px 20px; border-radius: 4px; border: none;">
    ✅ Submit OTP
</button>

    </form>
</div>
@endsection
