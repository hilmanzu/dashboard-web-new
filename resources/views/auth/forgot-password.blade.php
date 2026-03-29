@extends('layouts/auth-master', ['activePage' => 'formValidation'])
@section('title', 'PGN | Forgot Pasword')

@section('container')
    <div class="d-flex w-100" style="margin: 16px;height: 100vh;width: 100vw;">
        <div class="m-32" style="width: 60%">
            <img src="{{ url('images/login.png') }}" style="border-radius: 20px;height: 100vh;width: 100%;">
        </div>
        <div class="d-flex justify-content-center align-items-center w-50">

            @if($errors->any())
                {!! implode('', $errors->all('<div>:message</div>')) !!}
            @endif
            <form action="{{ route('forget.password.post') }}" class="d-flex flex-column w-50 needs-validation"
                  novalidate method="POST">
                @csrf
                <div class="d-flex justify-content-center align-items-center flex-column"
                     style="margin-left: auto; margin-right: auto">
                    <img src="{{ url('images/Logo.jpg') }}" alt="profile Pic" style="width: 171px;height: 48px;">
                </div>
                <p
                    style="
                    font-style: normal;
                    font-weight: 500;
                    font-size: 26px;
                    color:  #4B465C;
                    margin-top: 32px">
                    Lupa Password
                </p>
                <p style="
            font-weight: 400;
            font-size: 14px;
            line-height: 22px;">
                    Silahkan masukkan email Anda dan reset password melalui email yang terkirim.
                </p>
                <br/>
                <p>
                    {{ $message ?? '' }}
                </p>
                <div style="margin: 24px 0px">
                    <label for="email" class="form-label">Email</label>
                    <input name="email" type="email" id="bs-validation-email" class="form-control"
                           placeholder="Masukkan email"
                           required/>
                    <div class="invalid-feedback">Please enter a valid email</div>
                </div>
                <div class="d-grid gap-2">
                    <button class="btn btn-primary" type="submit"
                            style="background-color:  #00CFE8;font-family: 'Inter'; font-style: normal; font-weight: 700; font-size: 16px; border-width: 0px; padding: 12px">
                        Kirim Reset Password
                    </button>
                </div>
                <div class="mb-3 text-center" style="margin-top: 32px;">
                    <a href="/login" class="form-check-label text-decoration-underline" for="exampleCheck1"
                       style="color: #003D80;font-weight: 700;">Kembali ke login</a>
                </div>

            </form>
        </div>
    </div>
@endsection
