<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
  public function index()
  {
    // resources/views/home.blade.phpへ処理を渡している
    // ログインユーザーを取得する
    $user = Auth::user();

    // ログインユーザーに紐づくフォルダを一つ取得する
    // Auth::user() = ModelのUserクラス = usersテーブル
    // これによって、ModelのUserクラスに作成したfoldersメソッドを使用できている
    // firstメソッドは、id番号が一番小さいデータを一件だけ取得する
    $folder = $user->folders()->first();

    // まだ一つもフォルダを作っていなければホームページをレスポンスする
    // 条件：変数folderがNullであればtrue
    // つまり、ログインユーザーがフォルダを一つも作成していなければ、
    // home.blade.phpへ遷移する
    // ▼is_null関数
    // ()内のものがNullであれば、trueとする
    if (is_null($folder)) {
      return view('home');
    }

    // フォルダがあればそのフォルダのタスク一覧にリダイレクトする
    return redirect()->route('tasks.index', [
      'folder' => $folder->id,
    ]);
  }
}
