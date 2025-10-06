<?php

namespace App\Http\Controllers;

use App\Models\Folder;
use Illuminate\Http\Request;
use App\Http\Requests\CreateFolder;
use Illuminate\Support\Facades\Auth;


class FolderController extends Controller
{
  // フォルダ作成画面のメソッド
  // データベースのデータを表示するなどなく、シンプルに画面の表示だけしたい場合は
  // 以下のようにViewに処理を渡す記載のみとなる
  public function showCreateForm()
  {
    // resources/views/folders/create.blade.phpに処理を渡している
    return view('folders/create');
  }

  // フォルダ作成メソッド
  // ユーザーがフォルダ作成画面で入力したものを
  // 引数「Request $request」で受け取っている
  public function create(CreateFolder $request)
  {
    // dd($request);

    // 以下のステップで、入力データをデータベースに格納する
    // ➀ フォルダモデルのインスタンスを作成する
    // これにより、foldersテーブルにアクセスしている状態
    $folder = new Folder();

    // ➁　テーブルの列に入力データをセットする
    // 左：foldersテーブルのtitle列
    // 右：入力データ　(name属性title)
    $folder->title = $request->title;

    // ➂　saveメソッドを実行する
    // $folder->save();

    // 左から「ログインユーザーに紐づく形で　➔　フォルダーを　➔　保存する」
    // usersテーブル = ModelのUser = Auth::user() という関係性になっている
    // folders()は、ModelのUserクラスで作成した１対多のための記述
    // これによって、foldersテーブルのuser_id列には、ログインユーザーのIDが入る
    Auth::user()->folders()->save($folder);

    // ▼redirectメソッド
    // フォルダを作成した後にタスク一覧画面へリダイレクトする
    // これがないと、フォルダ作成後もフォルダ作成画面に留まってしまう(ととまってしまう)
    // ため、アプリの動きとして違和感がある
    // ▼routeメソッド
    // ルーティングに記載している、nameメソッドを記載することで、
    // 対応するルーティングにアクセスできる
    // これによって、フォルダ作成後の処理はルーティングへ行く

    // ▼ルーティングに渡すデータ
    // 「$folder->id」となっているが、これは先ほど作成したフォルダのidになる
    // そうすると、次の処理のルーティングに記載されている
    // 「/folders/{id}/tasks」「{id}」に紐づく
    // ▼ユーザー目線の動き
    // フォルダを作成すると、タスク一覧画面に遷移するが、
    // その際、作成したフォルダが選択された状態になる
    return redirect()->route('tasks.index', [
      'folder' => $folder->id,
    ]);
  }
}
