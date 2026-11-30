<?php

/**
 * File được tạo bởi Đoàn Thanh Vũ - DEV
 * | Email: dtvu.leopardsolutions@gmail.com
 * | Công ty: Công ty Cổ phần Leopard Solutions
 * | Website: leopardjsc.com
 * | Ngày tạo: 26/04/2021 03:51 PM
 */

require_once 'qvLinqDatabase.php';

#region Sử dụng
// require_once '../classes/qvDataLaravels.php';
// dd(collect($service->ExecuteQuery($sql))->where('madv','DVDSA66'));
// $dataLaravel = new DataLaravels(); 
// echo $dataLaravel->LayDanhSachToaNha();
#endregion
new qvLinqDatabase();

class tytFilekemtheomau79a extends Models
{
    protected $table = 'tyt_filekemtheomau79a';
    protected $primaryKey = 'ma';

    public function tytHoSo()
    {
        return $this->belongsTo('tytHoSo', 'mahs', 'mahs');
    }

    public function tytQd917bhxh()
    {
        return $this->belongsTo('tytQd917bhxh', 'mahs', 'mahs');
    }

    public function tytPhieuKham()
    {
        return $this->belongsTo('tytPhieukham', 'mahs', 'mahs');
    }
}

class tytFilekemtheomau80a extends Models
{
    protected $table = 'tyt_filekemtheomau80a';
    protected $primaryKey = 'ma';

    public function tytHoSo()
    {
        return $this->belongsTo('tytHoSo', 'mahs', 'mahs');
    }

    public function tytQd917bhxh()
    {
        return $this->belongsTo('tytQd917bhxh', 'mahs', 'mahs');
    }

    public function tytNhapvien()
    {
        return $this->belongsTo('tytNhapvien', 'manhapvien', 'manhapvien');
    }
}

class tytHoSo extends Models
{
    protected $table = 'tyt_hoso';
    protected $primaryKey = 'mahs';

    public function tytFilekemtheomau79as()
    {
        return $this->hasMany('tytFilekemtheomau79a', 'mahs', 'mahs');
    }

    public function tytNguoiin()
    {
        return $this->belongsTo('tytNguoidung', 'manguoiin', 'manguoidung');
    }

    public function tytBenhnhan()
    {
        return $this->belongsTo('tytBenhnhan', 'mabn', 'mabn');
    }
}

class tytBenhnhan extends Models
{
    protected $table = 'tyt_benhnhan';
    protected $primaryKey = 'mabn';

    public function tytHoSos()
    {
        return $this->hasMany('tytHoSo', 'mabn', 'mabn');
    }
}


class tytNguoidung extends Models
{
    protected $table = 'tyt_nguoidung';
    protected $primaryKey = 'manguoidung';
    
}

class tytQd917bhxh extends Models
{
    protected $table = 'tyt_qd917bhxh';
    protected $primaryKey = 'ma';
}

class tytPhieuKham extends Models
{
    protected $table = 'tyt_phieukham';
    protected $primaryKey = 'mapk';
}

class tytDmcongtybaohiem extends Models
{
    protected $table = 'tyt_dmcongtybaohiem';
    protected $primaryKey = 'macongty';
}

class tytDmnhomdichvu extends Models
{
    protected $table = 'tyt_dmnhomdichvu';
    protected $primaryKey = 'manhomdv';
    protected $fillable = ['manhomdv', 'manhomdv_cha', 'tennhomdv'];

    public function tytloaidichvus()
    {
        return $this->hasMany('tytDmnhomdichvu', 'manhomdv_cha', 'manhomdv');
    }
}

class tytDmkhoa extends Models
{
    protected $table = 'tyt_dmkhoa';
    protected $primaryKey = 'makhoa';
    protected $fillable = ['makhoa', 'tenkhoa', 'anhien'];
    public function tytDmphongs()
    {
        return $this->hasMany('tytDmphong', 'makhoa', 'makhoa');
    }
}

class tytDmphong extends Models
{
    protected $table = 'tyt_dmphong';
    protected $primaryKey = 'maphong';
    protected $fillable = ['maphong', 'makhoa', 'makhu', 'tenphong', 'stt', 'anhien'];

    public function tytDmkhoa()
    {
        return $this->belongsTo('tytDmkhoa', 'makhoa', 'makhoa');
    }
}

class tytCauhinhBangke extends Models
{
    protected $table = 'tyt_cauhinh_bangke';
    protected $primaryKey = 'key';
    protected $fillable = ['key', 'value'];
}

class tytNhapvien extends Models
{
    protected $table = 'tyt_nhapvien';
    protected $primaryKey = 'manhapvien';
    protected $fillable = ['manhapvien', 'mahs', 'benhan_ngoaitru'];
}

class tytTramyte extends Models
{
    protected $table = 'tyt_tramyte';
    protected $primaryKey = 'matramyte';
    // protected $fillable = ['makhoa', 'tenkhoa', 'anhien'];
}
class tytDmbenhvienFull extends Models
{
    protected $table = 'tyt_dmbenhvien_full';
    protected $primaryKey = 'mabv';
    // protected $fillable = ['makhoa', 'tenkhoa', 'anhien'];
}
class tytPhanhe extends Models
{
    protected $table = 'tyt_phanhe';
    protected $primaryKey = 'maphanhe';
    // protected $fillable = ['makhoa', 'tenkhoa', 'anhien'];
    public function tytPhanhes()
    {
        return $this->hasMany('tytPhanhe', 'maphanhe_cha', 'maphanhe');
    }
    public function getTenphanheConvertAttribute()
    {
        $tenphanhe = str_replace('<br/>', '', $this->tenphanhe);
        $tenphanhe = str_replace('\n', '', $tenphanhe);
        $tenphanhe = str_replace('</i>', '', $tenphanhe);
        $tenphanhe = str_replace('<i>', '', $tenphanhe);
        return $tenphanhe;
    }
    public function getMotaConvertAttribute()
    {
        $mota = str_replace('<br/>', '', $this->mota);
        $mota = str_replace('\n', '', $mota);
        $mota = str_replace('</i>', '', $mota);
        $mota = str_replace('<i>', '', $mota);
        return $mota;
    }
}

class pkDmdichvu extends Models
{
	protected $table = 'pk_dmdichvu';
	protected $primaryKey = 'id';

	public $incrementing = true;
}
class pkDichvu extends Models
{
	protected $table = 'pk_dichvu';
	protected $primaryKey = 'id';
	public $incrementing = true;
}

class pkbenhnhan extends Models
{
	protected $table = 'pk_benhnhan';
	protected $primaryKey = 'id';
	public $incrementing = true;
}

class pkgotat extends Models
{
	protected $table = 'pk_gotat';
	protected $primaryKey = 'id';
	public $incrementing = true;
}
class pkphieukhamphusan extends Models
{
	protected $table = 'pk_phieukhamphusan';
	protected $primaryKey = 'id';
	public $incrementing = true;
}
class pkphieukhamphusanmau extends Models
{
	protected $table = 'pk_phieukhamphusan_mau';
	protected $primaryKey = 'id';
	public $incrementing = true;
}
#region dynamic table laravel

/*
 * $productLog = new ProductLog;
 * $productLog->setTable('anotherTableName');
 * $productLog->get(); // select * from anotherTableName
 * $productLog->myTestProp = 'test';
 * $productLog->save(); // now saves into anotherTableName
 */


class dyamicTable extends Models
{
}

#endregion