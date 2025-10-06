{{-- 
親の layout.blade.phpを継承している
これによって、共通部分や＠yieldを使用できる
--}}
@extends('layout')

{{-- layout.blade.phpの　@yield('styles')と紐づいている --}}
@section('styles')
  @include('share.flatpickr.styles')
@endsection

{{-- layout.blade.phpの　@yield('content')と紐づいている --}}
@section('content')
  <div class="container">
    <div class="row">
      <div class="col col-md-offset-3 col-md-6">
        <nav class="panel panel-default">
          <div class="panel-heading">タスクを追加する</div>
          <div class="panel-body">

            <!-- バリデーションメッセージを表示するためのもの  -->
            @if($errors->any())
              <div class="alert alert-danger">
                @foreach($errors->all() as $message)
                  <p>{{ $message }}</p>
                @endforeach
              </div>
            @endif

            <!--
            送信方法：POST
            ▼送信先
            ルーティングのnameメソッド「tasks.create」
            つまり、タスク作成のPOSTのルーティング
            routeメソッドの第二引数「'id' => $folder_id」 は、ルーティングの「{id}」 と
            紐づいており、TaskControllerのshowCreateFormメソッドから渡ってきたフォルダIDを
            ルーティングに渡している状態
            -->
            <form action="{{ route('tasks.create', ['folder' => $folder_id]) }}"
             method="POST">
              {{-- クロスサイトクエストフォジェリ対策 --}}
              @csrf
              <div class="form-group">
                <label for="title">タイトル</label>

                {{--
                 バリデーションメッセージが表示されても入力内容を保持したいので、oldメソッドを使用している
                 --}}
                <input type="text" class="form-control" name="title" id="title"
                value="{{ old('title') }}" />
              </div>
              <div class="form-group">
                <label for="due_date">期限</label>
                <input type="text" class="form-control" name="due_date" id="due_date" value="{{ old('due_date') }}" />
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

{{-- layout.blade.phpの　@yield('scripts')と紐づいている --}}
@section('scripts')
  @include('share.flatpickr.scripts')
@endsection
