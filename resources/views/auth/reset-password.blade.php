@extends('layouts/auth-master', ['activePage' => 'formValidation'])
@section('title', 'PGN | Reset Password')

@section('container')
    <div class="d-flex w-100" style="margin: 16px;height: 100vh;width: 100vw;">
        <div class="m-32" style="width: 60%">
            <img src="{{ url('images/login.png') }}" style="border-radius: 20px;height: 100vh;width: 100%;">
        </div>
        <div class="d-flex justify-content-center align-items-center w-50">
            <form action="{{ route('reset.password.post') }}" class="d-flex flex-column w-50 needs-validation"
                  novalidate
                  method="POST">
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
                    Reset Password
                </p>
                <input type="hidden" name="token" value="{{ $token }}">
                <input type="hidden" name="email" value="{{ $email }}">
                <div style="margin: 24px 0px">
                    <label for="password" class="form-label" style="margin-bottom: 12px">Password Baru</label>
                    <div class="input-group input-group-merge">
                        <input name="password" type="password" id="password" data-toggle="password" class="form-control"
                               placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                               required/>
                    </div>
                    @error('password')
                    <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div style="margin: 24px 0px">
                    <label for="password_confirmation" class="form-label" style="margin-bottom: 12px">Konfirmasi
                        Password
                        Baru</label>
                    <div class="input-group input-group-merge">
                        <input name="password_confirmation" type="password" id="password" data-toggle="password"
                               class="form-control"
                               placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                               required/>
                    </div>
                    @error('password')
                    <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="d-grid gap-2">
                    <button class="btn btn-primary" type="submit"
                            style="background-color:  #00CFE8;font-family: 'Inter'; font-style: normal; font-weight: 700; font-size: 16px; border-width: 0px; padding: 12px">
                        Simpan Password Baru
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

<script>
    const togglePassword = document
        .querySelector('#togglePassword');

    const password = document.querySelector('#password');

    togglePassword.addEventListener('click', () => {

        // Toggle the type attribute using
        // getAttribure() method
        const type = password
            .getAttribute('type') === 'password' ?
            'text' : 'password';

        password.setAttribute('type', type);

        // Toggle the eye and bi-eye icon
        this.classList.toggle('bi-eye');
    });
</script>
