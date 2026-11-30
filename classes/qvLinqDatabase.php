<?php

use Illuminate\Database\Capsule\Manager as Capsule;
use Illuminate\Events\Dispatcher;
use Illuminate\Container\Container;
use Illuminate\Database\Eloquent\Model as Eloquent;
use Illuminate\Support\Debug\Dumper;

require_once dirname(__DIR__) .'/lp-config.php';

// require_once '../classes/qvLinqDatabase.php';
// new qvLinqDatabase();
// Capsule::select($sql)
/**
 * File được tạo bởi Đoàn Thanh Vũ - DEV
 * | Email: dtvu.leopardsolutions@gmail.com
 * | Công ty: Công ty Cổ phần Leopard Solutions
 * | Website: leopardjsc.com
 * | Ngày tạo: 26/04/2021 03:51 PM
 */
class qvLinqDatabase
{
 
  public function __construct()
  {
    $systemConfig = new SystemConfig();
    $capsule = new Capsule;
    $capsule->addConnection([
      'driver'    => 'mysql',
      'host'      =>  $systemConfig->Get_server(),
      'database'  => $systemConfig->Get_database(),
      'username'  => $systemConfig->Get_username(),
      'password'  => $systemConfig->Get_password(),
      'charset'   => 'utf8',
      'collation' => 'utf8_unicode_ci',
      'prefix'    => '',
    ]);
    $capsule->setEventDispatcher(new Dispatcher(new Container));
    // Make this Capsule instance available globally via static methods... (optional)
    $capsule->setAsGlobal();
    // Setup the Eloquent ORM... (optional; unless you've used setEventDispatcher())
    $capsule->bootEloquent();
  }
}

class Models extends Eloquent
{
  protected $guarded = [];
  protected $dates = []; //các trường CSDL có kiểu dữ liệu là Datetime thì thêm vào đây
  //protected $primaryKey = 'id'; //dùng cho Id là kiểu String
  //public $incrementing = false; //kịch hoạt khi dùng Id là kiểu String
  public $timestamps = false;
}

function dd()
{
    array_map(function ($x) {
        (new Dumper)->dump($x);
    }, func_get_args());

    die(1);
}

?>