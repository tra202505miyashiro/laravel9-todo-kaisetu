<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Task extends Model
{
  use HasFactory;

  /**
   * 状態定義
   */
  const STATUS = [
    1 => ['label' => '未着手', 'class' => 'label-danger'],
    2 => ['label' => '着手中', 'class' => 'label-info'],
    3 => ['label' => '完了', 'class' => ''],
  ];

  /**
   * 状態のラベル
   * @return string
   */

  public function getStatusClassAttribute() 
  {
    // 状態値
    $status = $this->attributes['status'];

    //　定義されていなければ空文字を返す
    if (!isset(self::STATUS[$status])) {
      return '';
    }

    return self::STATUS[$status]['class'];
  }

  // アクセスのメソッドは、get〇〇〇Attributeメソッドとする
  // 「〇〇〇」部分は、アッパーキャメルケースであれば好きに命令できる
  public function getStatusLabelAttribute()
  {
    // 状態値
    // tasksテーブルのstatus列のデータを取得して、変数statusに格納している
    $status = $this->attributes['status'];
    
    // 定義されていなければ空文字を返す
    // ▼条件
    // 定数STATUSで用意していない数字がtasksテーブルのstatus列に入っていた場合true
    // 処理は、何も表示しないとしている
    // 本来、status列に「1,2,3」以外の数字が入るのはありえないが
    // なんらかの原因（データベースを直接操作など）で「1,2,3」以外が入ってしまった
    // 時の念の為の条件
    if (!isset(self::STATUS[$status])) {
      return '';
    }

    // self::STATUSで、自分のクラスの定数にアクセスしている
    // status列のデータによって、以下のように表示内容を加工している
    // ・status列「1」: STATUS定数「未着手」「label-danger」
    // ・status列「2」: STATUS定数「着手中」「label-info」
    // ・status列「3」: STATUS定数「完了」「何もしない」
    return self::STATUS[$status]['class'];
  
  }
  
  
  
  
  
  
  
  /*
  * 整形した期限日
  * @return string
  */
  public function getFormattedDueDateAttribute()
  {
    // tasksテーブルのdue_date列のデータを加工している
    // ▼Carbonライブラリ
    // 日付に関する操作をすることができる
    // ▼createFromFormatメソッド
    // 第一引数：どのようにフォーマットのデータを受け取るか「createFromFormat('Y-m-d', $this->attributes['due_date'])の「'Y-m-d'」
    // 第二引数：実際に受け取るデータ 「 $this->attributes['due_date']」
    // ▼formatメソッド
    // createFromFormatメソッドで、受け取ったデータを加工している（年/月/日）
    return Carbon::createFromFormat('Y-m-d', $this->attributes['due_date'])
    ->format('Y/m/d');
  }
}
