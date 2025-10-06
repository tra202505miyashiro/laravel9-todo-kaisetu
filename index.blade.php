@extends('layout')

@section('content')
<div class="container">
  <div class="container">
    <div class="row">
      <div class="col col-md-4">
        <nav class="panel panel-default">
          <div class="panel-heading">フォルダ</div>
          <div class="panel-body">
            {{-- フォルダ画面 --}}
          <a href="{{ route('folders.create') }}" class="btn btn-default btn-block">
              フォルダを追加する
          </a>
          </div>

          <div class="list-group">
            {{--
             Viewでは、「＠」から始まるディレクティブというものが使える
             TaskControllerのindexメソッドから渡ってきたデータを
             以下でループして取り出している状態
             --}}
            {{-- @foreach($folders as $folder) --}}
            {{--
            web.phpのnameメソッド「tasks.index」にアクセスしている
            その際、web.phpのURLに記載されている「id」部分にindexメソッドから渡ってきたidを
            紐付けている
            これによって、クリックしたフォルダーを選択している状態できる
            ▼routeメソッド
            第一引数: web.phpにあるnameメソッドを書く
            第二引数: web.phpにある「id」などの部分にデータを入れる
            今回の['id' と web.phpのURLのidは紐づいている
            ▼class属性の中のプログラムについて
            三項演算子 (1行のif文）になっている
            条件: 変数current_folder_id　と　$folder->idが合致していたらtrue
            つまり、「変数current_folder_id」はURLの｛id｝部分のことなので、URLのid番号と
            表示されているフォルダのid番号で合致するものに「active」クラスをつけるというもの
            --}}
              {{-- <a href="{{ route('tasks.index', ['folder' => $folder->id]) }}" --}}
                {{-- class="list-group-item {{ $current_folder_id === $folder->id ? 'active' : '' }}"> --}}
                {{-- {{ $folder->title }} --}}
              </a>
            {{-- @endforeach --}}
            @foreach($folders as $folder)
<a href="{{ route('tasks.index', ['folder' => $folder->id]) }}"
   class="list-group-item {{ $current_folder_id === $folder->id ? 'active' : '' }}">
   {{ $folder->title }}
</a>
@endforeach
          </div>
        </nav>
      </div>
      <div class="column col-md-8">
        <!-- ここにタスクが表示される -->
        <div class="panel panel-default">
          <div class="panel-heading">タスク</div>
          <div class="panel-body">
            <div class="text-right">
              <a href="{{ route('tasks.create', ['folder' => $current_folder_id]) }}" class="btn btn-default btn-block">
                  タスクを追加する
               </a>
            </div>
          </div>
          <table class="table">
            <thead>
              <tr>
                <th>タイトル</th>
                <th>状態</th>
                <th>期限</th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              {{-- 
              TaskControllerから選択中のフォルダに紐づくタスクが渡っているので、
              ループ文で表示している
              --}}
              @foreach($tasks as $task)
              <tr>
                <td>{{ $task->title }}</td>
                <td>
               <span class="label {{ $task->status_class }}">{{ $task->status_label }}</span>
                </td>
                <td>{{ $task->formatted_due_date }}</td>
                <td>
                  <a href="{{ route('tasks.edit', ['folder' => $task->folder_id, 'task' => $task->id]) }}">
                    編集
                  </a>
              </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
@endsection