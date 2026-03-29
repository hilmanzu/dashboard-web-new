<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\LoginRequest;
use App\Models\UserInfo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class LoginController extends Controller
{
  /**
   * Display login page.
   *
   * @return Renderable
   */
  public function show()
  {
    if (Auth::check()) {
      return redirect()->intended('/dashboard');
    }
    return view('auth.login');
  }

  /**
   * Handle account login request
   *
   * @param LoginRequest $request
   *
   * @return \Illuminate\Http\Response
   */
  public function login(LoginRequest $request)
  {
    $credentials = $request->getCredentials();

    if (RateLimiter::remaining('login-attempt' . $request->ip(), $perMinute = 3)) {
      RateLimiter::hit('login-attempt' . $request->ip());
    } else {
      return redirect()->to('login')
        ->withErrors(['status' => 'Terlalu banyak melakukan percobaan, coba lagi nanti.']);
    }

    if (!Auth::validate($credentials)) {
      return redirect()->to('login')
        ->withErrors(trans('auth.failed'));
    }

    $user = Auth::getProvider()->retrieveByCredentials($credentials);

    if ($user->userInfo->status == UserInfo::STATUS_INACTIVE) {
      return redirect()->to('login')
        ->withErrors(['status' => 'Account not active, please contact administrator.']);
    }

    Auth::login($user);

    return $this->authenticated($request, $user);
  }

  /**
   * Handle response after user authenticated
   *
   * @param Request $request
   * @param Auth $user
   *
   * @return \Illuminate\Http\Response
   */
  protected function authenticated(Request $request, $user)
  {
    return redirect()->intended('/dashboard');
  }
}
