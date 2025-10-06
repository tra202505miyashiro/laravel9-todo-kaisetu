<?php

namespace App\Http\Controllers;

use App\Models\Folder;
use App\Http\Requests\CreateTask;
use App\Http\Requests\EditTask;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{

  // web.phpの｛id｝部分と引数idが紐づいている
  public function index(Folder $folder)
  {
    // 自分が作成していないフォルダは見せないようにしている
    //　条件：ログインユーザーのid と 取得したフォルダのuser_idが合致しなければtrue
    // 「$folder->user_id」は、取得したfoldersテーブルのuser_id列のことなので、
    // ログインユーザーのidと取得したフォルダの作成者が違えば見せない
    if (Auth::user()->id !== $folder->user_id) {
      abort(403);
    }

    // ➀ユーザーのフォルダを取得する
    // ログインユーザーに紐づく➔　フォルダーを　➔　取得
    $folders = Auth::user()->folders()->get();

    // 選ばれたフォルダを取得する
    // ユーザーが選択したフォルダのid番号は、ルーティングから引数idに渡ってくる
    // findメソッドを使用すると、以下のSQL文を省略して書くことができる
    // SELECT * FROM folders WHERE id = $id
    // これによって、選択中のフォルダのデータが変数current_folderに格納される
    // ORMの記述
    // $current_folder = Folder::find($id);＊ 消すの??
    // // dd($current_folder);

    // ▼is_null関数
    // （）内のものがnullか判定する
    // 条件：変数current_folderがnullだったらtrue
    // つまり、「/folders/99/tasks」のように作成していない
    // フォルダーのidをURLに入力するとtrueになる
    // if (is_null($folders)) {
    // abort(404);
    // }

    // 選ばれたフォルダに紐づくタスクを取得する
    // whereメソッドを使用すると、以下のSQL文を省略して書くことができる
    // SELECT * FROM tasks WHERE folder_id = 選択中のフォルダID
    // これによって、選択中のフォルダのデータが変数current_folderに格納される
    // ORMの記述
    //$tasks = Task::where('folder_id', $current_folder->id)->get();

    // ➁選ばれたフォルダに紐づくタスクを取得する
    // 引数folderに紐づく　➔　タスク　➔取得
    $tasks = $folder->tasks()->get();

    // resources/views/tasks/index.blade.phpへ処理を渡す
    // 同時にデータも渡している
    // 'folders'　＝＞　➀,
    // ’current_folder_id' ＝＞ 引数folderのid,
    //　'tasks'　＝＞　➁,
    return view('tasks/index', [
      'folders' => $folders,
      'current_folder_id' => $folder->id,
      'tasks' => $tasks,
    ]);
  }


  /**
   * タスク作成フォーム
   * @param Folder $folder
   * @return \Illuminate\View\View
   */

  // 以下の「*（アスタリスク）」を記載しているコメントアウトは
  // 実務でよくられるもの
  // メソッドの情報（ルーティングや実行結果など）をまとめて記載するためのもの
  /**
   * GET /folders/{id}tasks/create
   */
  // 引数id、でフォルダのidを受け取っている
  // これによって、どのフォルダに紐付けてタスクを作成するかが決まる
  public function showCreateForm(Folder $folder)
  {
    // resources/views/tasks/create.blade.php に処理を渡している
    // その際、引数id (フォルダID) を渡している
    return view('tasks/create', [
      'folder_id' =>  $folder->id,
    ]);
  }
  /**
   * タスク作成
   * @param Folder $folder
   * @param CreateTask $request
   * @return \Illuminate\Http\RedirectResponse
   */

  // タスク作成メソッド
  // 引数int $id: フォルダIDの取得
  // 引数CreateTask $request：入力内容の取得 と バリデーションチェック
  public function create(Folder $folder, CreateTask $request)
  {
    // $current_folder = Folder::finf($id);が不要になった
    $task = new Task();
    $task->title = $request->title;
    $task->due_date = $request->due_date;

    $folder->tasks()->save($task);

    return redirect()->route('tasks.index', [
      'id' => $folder->id,
    ]);
    // dd($id);

    // ModelのFolderをインスタンス化
    // これによって、foldersテーブルの操作が可能になる
    // ▼findメソッド
    // SELECT * FROM folders WHERE id = ?
    // というidの検索条件を作成できる
    // find(?)がSQL文の?と紐づいている
    // つまり、ユーザーが選択中のフォルダ情報が変化current_folderに格納される
    // $current_folder = Folder::find($id); *消すの？

    // ▼データベースにデータを格納する３ステップ
    // ➀ インスタンス化
    // tasksテーブルにデータを格納したいので、それに紐づくModelのTaskをインスタンス化
    // $task = new Task();

    // ➁ 入力データのセット
    // 左：tasksテーブルの列
    // 右：入力内容のname属性
    // $task->title = $request->title;
    // $task->due_date = $request->due_date;



    // ➂ saveメソッドの実行
    // 左から「選択中のフォルダに紐づく　➔　タスクを　➔　作成」
    // save($task)としている理由は、tasksテーブルにデータを格納したいので
    /// 「$task = new Task();」の時の$taskを指定している
    // tasks()メソッドは、ModelのFolderクラスで作成したもの（hasMany）
    // $current_folder->tasks()->save($task); * 消すの？
    //  $folder->tasks()->save($task);

    // タスク作成後、タスク一覧画面へリダイレクト
    // 選択中のフォルダを再度選択状態にしたいので
    // フォルダIDを渡している
    // return redirect()->route('tasks.index', [
    //   'id' => $folder->id,
    // ]);
  }

  /**
   * タスク編集フォーム
   * @param Folder $folder
   * @param Task $task
   * @return \Illuminate\View\View
   */

  /**
   *  GET /Folders/{id}/tasks/{task_id}/edit
   */
  // タスク編集画面表示メソッド
  // 引数int：選択中のフォルダID　を受け取っている
  // 引数task_id：編集対象のタスクID　を受け取っている
  public function showEditForm(Folder $folder, Task $task)
  {
    $this->checkRelation($folder, $task);
    // findメソッドを使用して、編集対象のタスクをtasksテーブルから
    // 取得して、変数のtaskへ格納している
    // SELECT * FROM tasks WHERE id = 「$task_id」
    //$task = Task::find($task_id); *
    // dd($task);

    // resources/views/tasks/edit.blade.phpに
    // 取得した編集対象のタスクと共に処理を渡している
    return view('tasks/edit', [
      'task' => $task,
    ]);
  }


  /**
   * タスク編集
   * @param Folder $folder
   * @param Task $task
   * @param EditTask $request
   * @return \Illuminate\Http\RedirectResponse
   */

  // タスク編集メソッド
  // ▼引数について
  // ・int $id：選択中のフォルダID　を受け取っている
  // ・int $task_id：編集対象のタスクID　を受け取っている
  // ・EditTask $request：
  // ユーザーが入力した編集内容　を受け取っているのと、バリデーションチェックをしている
  public function edit(Folder $folder, Task $task, EditTask $request)
  {
    // $this->checkRelation($folder, $task);
    // 1.編集対象のタスクを取得
    // $task = Task::find($task_id); *
    //dd($task)

    // 2.tasksテーブルの列に入力内容をセット
    // 左：tasksテーブルの列
    // 右：入力内容
    $task->title = $request->title;
    $task->status = $request->status;
    $task->due_date = $request->due_date;

    // 3.saveメソッドで、データを保存している
    $task->save();

    // タスク一覧画面を表示する際に、元々選択していたフォルダを再度選択状態にしたいので
    // tasksテーブルのfolder_id列（外部キー）を渡している
    return redirect()->route('tasks.index', [
      'id' => $task->folder_id,
    ]);
  }


  // 新しく作成したメソッド
  // 以下のようにフォルダIDはあっていて、タスクIDが間違っている場合の
  // エラーハンドリングはルートモデルバインディングで対策できない
  // /folders/1tasks/99/edit
  private function checkRelation(Folder $folder, Task $task)
  {
    // 条件：選択中のフォルダと選択中のタスクが紐づいていなければtrue
    if ($folder->id !== $task->folder_id) {
      // 404エラー画面を表示してから、以降のプログラムを中断する
      abort(404);
    }
  }
}
