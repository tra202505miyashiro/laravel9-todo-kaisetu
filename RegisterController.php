<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
  /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

  use RegistersUsers;

  /**
   * Where to redirect users after registration.
   *
   * @var string
   */
  // ユーザー登録後にリダイレクトする画面を選択する
  // これによって、ホーム画面に行く
  protected $redirectTo = '/';

  /**
   * Create a new controller instance.
   *
   * @return void
   */
  public function __construct()
  {
    $this->middleware('guest');
  }

  /**
   * Get a validator for an incoming registration request.
   *
   * @param  array  $data
   * @return \Illuminate\Contracts\Validation\Validator
   */

  // ユーザー登録のバリデーションをしている
  // FormRequestクラス以外にもバリデーションをする方法はいくつかあり、
  // 今回は、「validator」という方法をlaravel/uiが使用している
  // FormRequestクラスとの違いは、バリデーションチェックなどをControllerに記載すること
  protected function validator(array $data)
  {
    // Validatorクラスの中のmakeメソッド
    // 第一引数：ユーザー登録時に入力した、チェックしたいもの（引数部分）
    // 第二引数：チェックしたいname属性とname属性に対してのルール
    // 第三引数：バリデーションメッセージを記載（今回は空の状態)
       // バリデーションメッセージは、変わらず　lang/jp/validation.php
    // 第四引数：バリデーションメッセージのname属性をわかりやすいテキストにしている
    // unique:users : 重複チェック（usersテーブルのemail列をしたにチェックしている）
    // confirmed : パスワードの入力確認
    // string :　文字列型のチェック（文字列した入れちゃダメ）
    // email :　メールアドレスの形式がチェック（＠が記載されているかなど）
    return Validator::make($data, [
      'name' => 'required|string|max:255',
      'email' => 'required|string|email|max:255|unique:users',
      'password' => 'required|string|min:6|confirmed',
    ], [], [
      'name' => 'ユーザー名',
      'email' => 'メールアドレス',
      'password' => 'パスワード',
    ]);
  }

  /**
   * Create a new user instance after a valid registration.
   *
   * @param  array  $data
   * @return \App\Models\User
   */
  protected function create(array $data)
  {
    return User::create([
      'name' => $data['name'],
      'email' => $data['email'],
      'password' => Hash::make($data['password']),
    ]);
  }
}
