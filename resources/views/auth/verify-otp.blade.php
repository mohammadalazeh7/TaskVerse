@extends('layouts.auth')

@section('title', 'Verify OTP')

@section('content')
<div class="min-h-screen flex items-center justify-center w-full p-4">
    <div class="bg-white p-10 rounded-3xl shadow-xl w-full max-w-md text-center">
        <h2 class="text-2xl font-bold text-slate-800">Verify Identity</h2>
        <p class="text-slate-500 text-sm mt-2 mb-8">We sent a 6-digit code to your email.</p>

        <form action="{{ route('verify.otp.submit') }}" method="POST" id="otp-form">
            @csrf
            <input type="hidden" name="email" value="{{ $email }}">
            <input type="hidden" name="code" id="otp_code">
            
            <div class="flex justify-between gap-2 mb-8" id="otp-inputs">
                @foreach(range(1, 6) as $i)
                    <input type="text" maxlength="1" class="otp-digit w-12 h-14 text-center text-xl font-bold border-2 border-slate-100 rounded-xl focus:border-blue-500 focus:ring-0 outline-none bg-slate-50 transition-all" oninput="handleInput(this)" onkeydown="handleKeyDown(event, this)">
                @endforeach
            </div>
            
            <button type="submit" class="w-full bg-slate-900 text-white font-bold py-3 rounded-xl hover:bg-slate-800 transition mb-4">
                Verify & Proceed
            </button>
        </form>

        <p class="text-sm text-slate-500">
            Didn't receive a code? 
            <form action="{{ route('resend.otp') }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="email" value="{{ $email }}">
                <button type="submit" class="text-blue-600 font-bold hover:underline">Resend Code</button>
            </form>
        </p>
    </div>
</div>

<script>
    function handleInput(el) {
        el.value = el.value.replace(/[^0-9]/g, '');
        if (el.value.length === 1) {
            const next = el.nextElementSibling;
            if (next && next.tagName === 'INPUT') {
                next.focus();
            }
        }
        updateCode();
    }

    function handleKeyDown(e, el) {
        if (e.key === 'Backspace' && el.value.length === 0) {
            const prev = el.previousElementSibling;
            if (prev && prev.tagName === 'INPUT') {
                prev.focus();
            }
        }
    }

    function updateCode() {
        const inputs = document.querySelectorAll('.otp-digit');
        let code = '';
        inputs.forEach(input => code += input.value);
        document.getElementById('otp_code').value = code;
    }
</script>
@endsection
