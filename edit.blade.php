{{-- 親のlayout.blade.phpを継承している --}}
@extends('layout')

{{-- 親の＠yields（'styles'）と紐づいている --}}
@section('styles')
{{-- @includeをいれることで、子どもになっている --}}
 @include('share.flatpickr.styles')
@endsection

{{-- 親の＠yields（'content'）と紐づいている --}}
@section('content')
<div class="container">
  <div class="row">
    <div class="col col-md-offset-3 col-md-6">
      <nav class="panel panel-default">
        <div class="panel-heading">タスクを編集する</div>
        <div class="panel-body">

          {{--  --}}
          @if($errors->any())
          <div class="alert alert-danger">
            @foreach($errors->all() as $message)
            <p>{{ $message }}</p>
            @endforeach
          </div>
          @endif

          {{--
          送信方法：POST
          ▼送信先
          web.phpのnameメソッド「tasks.edit」
          合わせて、｛id｝と｛task_id｝にTaskCOntrollerのshowEditFormメソッド
          から渡ってきたデータを渡している
           --}}
          <form
          action="{{ route('tasks.edit', [
          'folder' => $task->folder_id,
          'task_id' => $task->id]) }}"
          method="POST">
          {{-- クロスサイトクエストフォージェリ対策 --}}
            @csrf
            <div class="form-group">
              <label for="title">タイトル</label>
              {{-- 
              「??」は、NULL合体演算子と呼ばれる
              「 NULLかどうかの条件かつ、表示するもの ?? NULL だったら表示される」
              ・左側：バリデーションメッセージ表示時に入力内容を保持する
              ・右側：TaskControllerから渡ってきたデータ
              編集画面を開いた段階では、入力されているので右側が表示される
              --}}
              <input type="text" 
              class="form-control" 
              name="title" 
              id="title"
              value="{{ old('title') ?? $task->title }}" />
            </div>
            <div class="form-group">
              <label for="status">状態</label>
              <select name="status" id="status" class="form-control">
                {{-- 
                状態を以下のような選択形式にしたいため、foreachでループしている
                ・未着手
                ・着手中
                ・完了
                この際、データベースには「1、2、3」の数字しか入力入っていないため、
                ModelのTaskクラスに記載した状態に関するアクセサをループしている

                こういった選択形式の入力欄を作成する際、selectタグの中にoptionタグを記載する
                optionタグの中に選択内容を記載するが、value属性には、データ職別するためのものが必要
                ▼value="{{ $key }}"
                ユーザーが選択したものを職別するためのもの
                今回は、１，２，３のいずれかが入る
                ユーザーが「着手中」を選択したら「２」が入る
                この数字をControllerなどで使うことで、「着手中」にアクセスできる

                ▼$key==old('status', $task->status) ? 'selected' : ''
                三項演算子になっている
                条件
                元々ユーザーが選択していたもの (1,2,3 のいずれか) と表示しているもの（1,2,3のいずれか）
                が合致していればtrue
                trueの場合：selected属性を付与する
                falseの場合:何もしない
                selected属性が付与されていると、選択状態となる
                --}}
                @foreach(\App\Models\Task::STATUS as $key => $val)
                <option value="{{ $key }}" {{ $key==old('status', $task->status) ? 'selected' : '' }}
                  >
                  {{ $val['label'] }}
                </option>
                @endforeach
              </select>
            </div>
            <div class="form-group">
              <label for="due_date">期限</label>
              {{--
              ▼value属性について
              NULL合体演算子を使用している
              また、日付のフォーマットは、デフォルトの状態だと「2025-9-2」のようになっているが
              アクセサを作成して「2025/9/2」にしたので、「$task->formatted_due_date」では、
              アクセサのgetFormattedDueDateAttributeメソッドを使用している
              --}}
              <input type="text" class="form-control" name="due_date" id="due_date"
                value="{{ old('due_date') ?? $task->formatted_due_date }}" />
            </div>
            <div class="text-right">
              <button type="submit" class="btn btn-primary">送信</button>
            </div>
          </form>
        </div>
      </nav>
    </div>
  </div>
</div>
@endsection

@section('scripts')
 @include('share.flatpickr.scripts')
@endsection