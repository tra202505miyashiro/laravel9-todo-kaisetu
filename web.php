<?php

// TaskControllerクラスをインポートする
use App\Http\Controllers\TaskController;
use App\Http\Controllers\FolderController;
use App\Http\Controllers\HomeController;

use Illuminate\Support\Facades\Route;

// ミドルウェアのauthの{}内に記載されているルーティングは
// ログインしていないとアクセスできないということ
// laravel/uiの「Auth::routes();」は、ログイン処理などが入っているため、
// authのミドルウェアの中に入れてはいけない
// また、ミドルウェアはauth以外にもいろいろな種類がある
Route::middleware('auth')->group(function () {

  // URL「/」にアクセスしたら、HomeControllerのindexメソッドを実行
  Route::get('/', [HomeController::class, 'index'])->name('home');

  // ユーザーURL「folders/id/tasks」にアクセスしたら、TaskControllerのindexメソッド
  // を実行する
  // 今回は画面の表示機能を作成するので「get」を使用している
  // URLの「id」には、数字が入る（foldersテーブルのid番号）
  // 変数や引数と同じような意味があるので、idとしておくと、動的に格納する数字に変えることができる
  // nameメソッドは、このルーティングに名前をつけている
  // 名前をつけることで、Viewなどでこの動画に遷移するためのパスを作成するときに
  // <a href:"{{ tasks.index }}">　フォルダ一覧画面</a>
  // と省略することができる
  // Route::get('/folders/{id}/tasks',[
  //   TaskController::class, 'index'])->name('tasks.index');
  Route::get('/folders/{folder}/tasks', 'TaskController@index')
    ->name('tasks.index');

  // フォルダ作成画面表示のためのルーティング
  // ユーザーがURL「folders/create」にアクセスしたら、FolderControllerの
  // showCreateFormメソッドを実行する 
  // nameメソッドを指定することで、Viewなどでリンクを作成するときに便利
  Route::get('/folders/create', [
    FolderController::class,
    'showCreateForm'
  ])
    ->name('folders.create');

  // フォルダ作成画面から送信ボタンを押した時のルーティング
  // ユーザーがURL「folders/create」の画面でPOST送信したら、 FolderControllerの
  // createメソッドを実行する
  Route::post('/folders/create', [
    FolderController::class,
    'create'
  ])->name('create');

  Route::middleware('can:view,folder')->group(function () {
    Route::get('/folders/{folder}/tasks', [TaskController::class, 'index'])->name('tasks.index');





    // ミドルウェアのcanを使用すると、ポリシーを使用することができる
    //　canの｛｝の中に記載したルーティングに対して、ポリシーのルールを適用する
    Route::middleware('can:view,folder')->group(function () {
      
      Route::get('/folders/{folder}/tasks', [TaskController::class, 'index'])->name('tasks.index');
    });
    // タスク作成画面表示
    // ▼URLの見方
    // フォルダの/id～番に紐づく/タスクを/作成
    Route::get('/folders/{folder}/tasks/create', [
      TaskController::class,
      'showCreateForm'
    ])->name('tasks.create');

    // タスク作成
    Route::post('/folders/{folder}/tasks/create', [
      TaskController::class,
      'create'
    ]);

    // タスク編集画面表示
    // ▼URLの見方
    // フォルダの/id～番に紐づく/タスクの/id～番号を/編集する
    Route::get('/folders/{folder}/tasks/{task}/edit', [
      TaskController::class,
      'showEditForm'
    ])->name('tasks.edit');

    // タスク編集
    Route::post('/folders/{folder}/tasks/{task
}/edit', [
      TaskController::class,
      'edit'
    ]);
  });
});



// laravel/uiをインストールすると、以下のルーティングが自動で作成される 
// 必要なので、残しておく
Auth::routes();

// laravel/uiをインストールすると、以下のルーティングが自動で作成される 
// 必要ないので、削除する
// Route::get('/', [HomeController::class, 'index'])->name('home');