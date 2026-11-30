"""Integration checks on a disposable MariaDB server, PHP 5.4 and headless Edge.

Never reads lp-config.php or writes to the application's database.
Run: python scripts/tests/namkhoa_integration.py
Optional: --mariadb-bin PATH --php PATH --edge PATH
"""
import argparse
import json
import re
import shutil
import socket
import subprocess
import tempfile
import time
from pathlib import Path

ROOT = Path(__file__).resolve().parents[2]
args = argparse.ArgumentParser()
args.add_argument('--mariadb-bin', default='C:/Program Files/MariaDB 12.3/bin')
args.add_argument('--php', default=str(ROOT / '.runtime/php54/php.exe'))
args.add_argument('--edge', default='C:/Program Files (x86)/Microsoft/Edge/Application/msedge.exe')
args = args.parse_args()
BIN, PHP, EDGE = Path(args.mariadb_bin), Path(args.php), Path(args.edge)
SQL = ROOT / 'scripts/sql/20261130_001_them_cot_phieu_kham_nam_khoa.sql'
SQL_MAU = ROOT / 'scripts/sql/20261130_002_them_cot_mau_phieu_kham_nam_khoa.sql'

def run(cmd, **kwargs):
    result = subprocess.run([str(x) for x in cmd], capture_output=True, encoding='utf-8', **kwargs)
    if result.returncode:
        raise RuntimeError(result.stdout + result.stderr)
    return result.stdout

def text(path):
    return (ROOT / path).read_text(encoding='utf-8-sig')

def strip_php(source):
    return re.sub(r'<\?(?:php|=).*?\?>', '', source, flags=re.S)

with tempfile.TemporaryDirectory(prefix='bshong-namkhoa-') as temp:
    base = Path(temp)
    with socket.socket() as sock:
        sock.bind(('127.0.0.1', 0))
        port = sock.getsockname()[1]
    run([BIN / 'mariadb-install-db.exe', '--datadir=' + str(base / 'data'), '--port=' + str(port), '--password=namkhoa_fixture', '--silent'])
    log = (base / 'server.log').open('w')
    server = subprocess.Popen([str(BIN / 'mariadbd.exe'), '--no-defaults', '--datadir=' + str(base / 'data'),
        '--port=' + str(port), '--bind-address=127.0.0.1', '--skip-log-bin', '--innodb-buffer-pool-size=32M', '--console'],
        stdout=log, stderr=log, creationflags=getattr(subprocess, 'CREATE_NO_WINDOW', 0))
    client = [BIN / 'mariadb.exe', '--no-defaults', '--host=127.0.0.1', '--port=' + str(port), '--user=root', '--password=namkhoa_fixture', '--skip-ssl', '--default-character-set=utf8', '--batch', '--skip-column-names']
    try:
        for attempt in range(100):
            probe = subprocess.run([str(x) for x in client] + ['-e', 'SELECT 1'], capture_output=True)
            if probe.returncode == 0:
                break
            if server.poll() is not None:
                raise RuntimeError((base / 'server.log').read_text(errors='replace'))
            time.sleep(0.1)
        else:
            raise RuntimeError('Disposable server did not start: ' + probe.stderr.decode(errors='replace') + (base / 'server.log').read_text(errors='replace'))

        def sql(source):
            return run(client, input=source)

        sql('CREATE DATABASE namkhoa_test CHARACTER SET utf8 COLLATE utf8_unicode_ci;')
        client.append('namkhoa_test')
        sql('''
CREATE TABLE pk_benhnhan (id INT PRIMARY KEY, mabn VARCHAR(20), hotenbn VARCHAR(255), ngaysinh VARCHAR(20), gioitinh INT, diachi TEXT, tiensubenh TEXT, tiensubanthan TEXT, tiensugiadinh TEXT, benhsu TEXT) ENGINE=InnoDB;
CREATE TABLE pk_hoso (id INT NOT NULL AUTO_INCREMENT, mahs VARCHAR(20) PRIMARY KEY, mabn VARCHAR(20), ngaykham DATETIME, ngaytaikham DATETIME NOT NULL, mabs VARCHAR(20), lydokham TEXT, chandoan TEXT, loidan TEXT, mach VARCHAR(50), huyetap VARCHAR(50), nhietdo VARCHAR(50), cannang VARCHAR(50), chieucao VARCHAR(50), bmi VARCHAR(50), nhiptho VARCHAR(50), tinhtrang INT, KEY (id)) ENGINE=InnoDB;
CREATE TABLE pk_phieukhamphusan (id INT NOT NULL AUTO_INCREMENT, mahs VARCHAR(50) PRIMARY KEY, loai VARCHAR(255), huongxutri TEXT, KEY (id)) ENGINE=InnoDB;
CREATE TABLE pk_phieukhamphusan_mau LIKE pk_phieukhamphusan;
ALTER TABLE pk_phieukhamphusan_mau ADD tenmau VARCHAR(255), ADD lydokham TEXT, ADD chandoan TEXT, ADD loidan TEXT,
 ADD mach VARCHAR(50), ADD huyetap VARCHAR(50), ADD nhietdo VARCHAR(50), ADD cannang VARCHAR(50), ADD chieucao VARCHAR(50), ADD bmi VARCHAR(50), ADD nhiptho VARCHAR(50);
CREATE TABLE pk_nguoidung (manguoidung VARCHAR(50) PRIMARY KEY, tennguoidung VARCHAR(255));
CREATE TABLE pk_thongtinphongkham (id INT, tenphongkham VARCHAR(255), diachiphongkham VARCHAR(255), tell VARCHAR(255), icon TEXT, tenbacsi VARCHAR(255), mabs VARCHAR(255));
INSERT INTO pk_benhnhan VALUES (1,'BNCODE','BENH NHAN GIA LAP','1990',1,'DIA CHI GIA LAP','','','','BENH SU HIEN TAI');
INSERT INTO pk_nguoidung VALUES ('BSFIXTURE','BAC SI HO SO');
INSERT INTO pk_thongtinphongkham VALUES (1,'CO SO GIA LAP','DIA CHI CO SO','','','BAC SI CAU HINH','BSOTHER');
INSERT INTO pk_hoso (mahs,mabn,ngaykham,ngaytaikham,mabs) VALUES ('HSFIXTURE','1','2026-11-30 10:15:00','2026-12-07 00:00:00','BSFIXTURE'),('HSEMPTY','1','2026-11-30 10:15:00','2026-12-07 00:00:00','BSFIXTURE'),('HSCONFLICT','1','2026-11-30 10:15:00','2026-12-07 00:00:00','BSFIXTURE');
''')
        for folder in ('classes', 'actions', 'frames'):
            (base / folder).mkdir()
        for file in ['classes/pk_namkhoa.php', 'actions/hoso_capnhat_phieukham.php', 'actions/phieukham_namkhoa.php', 'actions/loaphieukham_chitiet.php',
            'actions/hoso_capnhat_phieukham_mau.php', 'actions/Laydsmau.php', 'actions/Laylistmau.php', 'actions/phieukham_mau_json.php', 'actions/xoaformmau.php',
            'frames/fr_lichsukham.php', 'frames/phieukhamnamkhoa_Inketqua_leo.php']:
            shutil.copyfile(ROOT / file, base / file)
        # Credentials belong only to the disposable test server.
        (base / 'lp-config.php').write_text('''<?php
class SystemConfig {
 function Get_server() { return '127.0.0.1;port=PORT'; }
 function Get_database() { return 'namkhoa_test'; }
 function Get_username() { return 'root'; }
 function Get_password() { return 'namkhoa_fixture'; }
}
'''.replace('PORT', str(port)), encoding='utf-8')
        runner = '''<?php
date_default_timezone_set('Asia/Ho_Chi_Minh');
$_SESSION = array();
$request = json_decode($argv[2], true);
if ($request['auth']) $_SESSION['manguoidung_pkdk'] = 'BSFIXTURE';
$_POST = $request['post']; $_GET = $request['get'];
include $argv[1];
'''
        (base / 'runner.php').write_text(runner, encoding='utf-8')
        (base / 'function.php').write_text('<?php\n', encoding='utf-8')
        # Read-only stand-ins for legacy/Zend dependencies used by the history fragment.
        (base / 'classes/qvDataLaravels.php').write_text('''<?php
class pkphieukhamphusan {
 private $mahs;
 static function where($key,$value) { $q=new self(); $q->mahs=$value; return $q; }
 function first() { $s=new pk_namkhoa(); return (object)$s->trangThai($this->mahs); }
}
class thongtinphongkham {
 function LayDanhSach() { $s=new pk_namkhoa(); return array(array_merge(array('icon'=>''),$s->coSo())); }
}
class pk_hoso {
 private $mahs;
 function Set_mahs($value) { $this->mahs=$value; }
 function LayThongTinDonThuoc() { $s=new pk_namkhoa(); $d=$s->chiTiet($this->mahs); $d['id']=$d['idbn']; $d['songayuong']='7'; $d['sodienthoai']=''; return array($d); }
}
class donthuoc { function Set_mahs($value) {} function LayDanhSachKeDon() { return array(); } }
''', encoding='utf-8')

        def request(path, post=None, get=None, auth=True, as_json=True):
            payload = json.dumps({'auth':auth, 'post':post or {}, 'get':get or {}}, ensure_ascii=True)
            result = run([PHP, '-d', 'display_errors=1', base / 'runner.php', base / path, payload], cwd=base / path.split('/')[0])
            return json.loads(result) if as_json else result

        action = 'actions/hoso_capnhat_phieukham.php'
        read = 'actions/loaphieukham_chitiet.php'
        report = 'frames/phieukhamnamkhoa_Inketqua_leo.php'
        post = {'_loai':'khamnamkhoa', '_mahs':'HSFIXTURE', '_ngaykham':'30/11/2026', '_ngaytaikham':'07/12/2026',
            '_benhsu_namkhoa':'Bệnh sử cũ\nDòng 2', '_tinhhoan_trai_kichthuoc':'1/3 BT', '_tinhhoan_trai_matdo':'chắc',
            '_ongdantinh_trai':'+', '_maotinh_trai':'mềm', '_tinhhoan_phai_kichthuoc':'BT', '_tinhhoan_phai_matdo':'mềm',
            '_ongdantinh_phai':'+', '_maotinh_phai':'BT', '_namkhoa_batthuongkhac':'Không\nDòng 2',
            '_tinhdichdo':'Dòng 1\nDòng 2 <script>alert(1)</script>', '_xetnghiem_khac':'Xét nghiệm\nDòng 2', '_maicd':'N46',
            '_huongxutri':'Theo dõi\nTái khám', '_lydokham':'Lý do khám', '_chandoan':'Chẩn đoán', '_loidan':'Lời dặn\nDòng 2',
            '_mach':'70', '_huyetap':'120/80', '_nhietdo':'37', '_cannang':'60', '_chieucao':'170', '_bmi':'', '_nhiptho':'18',
            '_mabs':'UNTRUSTED', '_id':'999', '_loai_sql':'DELETE'}
        assert request(action, post, auth=False)['code'] == 'AUTH'
        assert request(action, post)['code'] == 'SCHEMA'
        sql(SQL.read_text(encoding='utf-8'))
        sql(SQL.read_text(encoding='utf-8'))  # repeat does not fail or add duplicate columns
        assert sql("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='pk_phieukhamphusan'").strip() == '17'
        assert request(action, post)['ok']
        data = request(read, {'_mahs':'HSFIXTURE'})
        assert data['loai'] == 'khamnamkhoa' and data['benhsu'] == post['_benhsu_namkhoa']
        assert data['tinhhoan_trai_kichthuoc'] == '1/3 BT' and data['tinhhoan_trai_matdo'] == 'chắc'
        assert data['mabs'] == 'BSFIXTURE' and data['ngaykham'] == '30/11/2026'
        assert sql("SELECT ngaykham FROM pk_hoso WHERE mahs='HSFIXTURE'").strip() == '2026-11-30 10:15:00'
        # Template CRUD uses its own code and table, including history snapshot and empty values.
        template_save = 'actions/hoso_capnhat_phieukham_mau.php'
        template_read = 'actions/phieukham_mau_json.php'
        template_post = dict(post, _tenmau="Mẫu nam khoa 'kiểm tra' <b>")
        assert request(template_save, template_post, auth=False)['code'] == 'AUTH'
        assert request(template_save, template_post)['code'] == 'SCHEMA_MAU'
        sql(SQL_MAU.read_text(encoding='utf-8'))
        sql(SQL_MAU.read_text(encoding='utf-8'))
        assert sql("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='pk_phieukhamphusan_mau'").strip() == '28'
        clinical_before = sql('SELECT * FROM pk_hoso ORDER BY mahs') + sql('SELECT * FROM pk_phieukhamphusan ORDER BY mahs')
        saved_template = request(template_save, template_post)
        assert saved_template['ok'] and saved_template['mahs'] != 'HSFIXTURE'
        template_code = saved_template['mahs']
        assert re.fullmatch(r'MNK[0-9a-f]{24}', template_code)
        sample = request(template_read, {'_mahs':template_code, '_loai':'khamnamkhoa'})
        assert sample['ok'] and sample['data']['loai'] == 'khamnamkhoa'
        for field in ('tinhhoan_trai_kichthuoc','tinhhoan_trai_matdo','ongdantinh_trai','maotinh_trai',
            'tinhhoan_phai_kichthuoc','tinhhoan_phai_matdo','ongdantinh_phai','maotinh_phai',
            'namkhoa_batthuongkhac','tinhdichdo','xetnghiem_khac','benhsu_namkhoa','maicd','huongxutri',
            'lydokham','chandoan','loidan','mach','huyetap','nhietdo','cannang','chieucao','bmi','nhiptho','tenmau'):
            assert sample['data'][field] == template_post['_' + field], field
        assert 'mabs' not in sample['data']
        assert request(template_read, {'_mahs':template_code}) == []
        assert request(template_read, {'_mahs':template_code, '_loai':'khamnamkhoa'}, auth=False)['code'] == 'AUTH'
        assert request(template_save, dict(template_post, _tenmau='   '))['code'] == 'TENMAU'
        assert request(template_save, dict(template_post, _maicd='X'*21))['code'] == 'TOO_LONG'
        for index, kind in enumerate(('thai', 'khamphu', 'khamhiemmuon', None)):
            sql("INSERT INTO pk_phieukhamphusan_mau (mahs,loai,tenmau) VALUES ('MAUOLD" + str(index) + "'," + ("'"+kind+"'" if kind else 'NULL') + ",'MAU CU " + str(index) + "')")
        options = request('actions/Laydsmau.php', {'_loai':'khamnamkhoa'}, as_json=False)
        assert template_code in options and 'MAU CU' not in options and '&lt;b&gt;' in options
        old_options = request('actions/Laydsmau.php', {'_loai':'khamphu'}, as_json=False)
        assert template_code not in old_options and all('MAUOLD'+str(i) in old_options for i in range(4))
        assert request(template_read, {'_mahs':'MAUOLD0','_loai':'khamphu'})['loai'] == 'thai'
        assert request(template_read, {'_mahs':'MAUOLD0','_loai':'khamnamkhoa'})['code'] == 'MAU_TYPE'
        table = request('actions/Laylistmau.php', {'_loai':'khamnamkhoa','_tenmau':'kiểm tra'}, as_json=False)
        assert template_code in table and '&lt;b&gt;' in table and "'kiểm tra' <b>" not in table
        assert template_code not in request('actions/Laylistmau.php', {'_loai':'khamnamkhoa','_tenmau':"' OR 1=1 --"}, as_json=False)
        empty_template = request(template_save, dict(template_post, _tenmau='Mẫu trống', _maotinh_trai='', _tinhdichdo='', _maicd=''))
        empty_sample = request(template_read, {'_loai':'khamnamkhoa','_mahs':empty_template['mahs']})['data']
        assert all(empty_sample[field] == '' for field in ('maotinh_trai','tinhdichdo','maicd'))
        assert request('actions/xoaformmau.php', {'_mahs':template_code}, auth=False, as_json=False) == 'ERROR_AUTH'
        assert request('actions/xoaformmau.php', {'_mahs':template_code}, as_json=False) == ''
        assert request(template_read, {'_loai':'khamnamkhoa','_mahs':template_code})['code'] == 'MAU_NOT_FOUND'
        assert request('actions/xoaformmau.php', {'_mahs':"' OR 1=1"}, as_json=False) == 'ERROR'
        assert clinical_before == sql('SELECT * FROM pk_hoso ORDER BY mahs') + sql('SELECT * FROM pk_phieukhamphusan ORDER BY mahs')
        print('PASS: template SQL twice, complete fields/empty values, distinct codes, type filters/search, escaping, auth, deletion; clinical records unchanged.')
        sql("UPDATE pk_benhnhan SET benhsu='BENH SU MOI CUA BENH NHAN' WHERE id=1")
        rendered = request(report, get={'mahs':'HSFIXTURE','in':'0'}, as_json=False)
        assert 'PHIẾU KHÁM NAM KHOA' in rendered and 'Bệnh sử cũ<br' in rendered
        assert 'BENH SU MOI CUA BENH NHAN' not in rendered and 'BAC SI HO SO' in rendered
        assert 'BAC SI CAU HINH' not in rendered and '<script>alert(1)</script>' not in rendered
        assert '&lt;script&gt;alert(1)&lt;/script&gt;' in rendered
        assert 'QRcode' not in rendered and "$(function() { $('#a4').print(); });" not in rendered
        assert '$(function()' in request(report, get={'mahs':'HSFIXTURE'}, as_json=False)
        history = request('frames/fr_lichsukham.php', get={'mahs':'HSFIXTURE'}, as_json=False)
        assert "lichsushow('tab_phieukhamnamkhoa_lichsu')" in history and 'In phiếu nam khoa' in history
        assert 'Warning:' not in history and 'Fatal error:' not in history
        assert 'BENH NHAN GIA LAP' not in request('frames/fr_lichsukham.php', get={'mahs':'HSFIXTURE'}, auth=False, as_json=False)
        assert 'BENH NHAN GIA LAP' not in request(report, get={'mahs':'HSFIXTURE'}, auth=False, as_json=False)
        assert 'BENH NHAN GIA LAP' not in request(report, get={'mahs':"' OR 1=1"}, as_json=False)
        updated = dict(post, _maotinh_trai='', _tinhdichdo='', _huongxutri='', _loidan='', _maicd='', _ngaytaikham='')
        assert request(action, updated)['ok']
        data = request(read, {'_mahs':'HSFIXTURE'})
        assert all(data[field] == '' for field in ('maotinh_trai','tinhdichdo','huongxutri','loidan','maicd','ngaytaikham'))
        assert request(action, dict(post, _mahs='HSEMPTY', **{'_' + key:'' for key in ('benhsu_namkhoa','tinhdichdo','xetnghiem_khac','maicd')}))['ok']
        for kind in ('khamthai','khamphu','khamhiemmuon', ''):
            sql("DELETE FROM pk_phieukhamphusan WHERE mahs='HSCONFLICT'; INSERT INTO pk_phieukhamphusan(mahs,loai,huongxutri) VALUES('HSCONFLICT','" + kind + "','GIU NGUYEN')")
            before = sql("SELECT * FROM pk_hoso WHERE mahs='HSCONFLICT'")
            assert request(action, dict(post, _mahs='HSCONFLICT'))['code'] == 'CONFLICT'
            assert request(read, {'_mahs':'HSCONFLICT','_loai':'khamnamkhoa'})['code'] == 'CONFLICT'
            legacy = request(read, {'_mahs':'HSCONFLICT'})
            assert legacy['mahs'] == 'HSCONFLICT' and legacy['loai'] == kind and legacy['ngaykham'] == '30/11/2026'
            old_history = request('frames/fr_lichsukham.php', get={'mahs':'HSCONFLICT'}, as_json=False)
            assert 'id="tab_phieukhamnamkhoa_lichsu"' in old_history
            assert 'Hồ sơ này chưa có phiếu khám nam khoa đã lưu.' in old_history
            assert 'title="Phiếu khám nam khoa"' not in old_history
            assert 'In phiếu nam khoa' not in old_history
            assert sql("SELECT huongxutri FROM pk_phieukhamphusan WHERE mahs='HSCONFLICT'").strip() == 'GIU NGUYEN'
            assert before == sql("SELECT * FROM pk_hoso WHERE mahs='HSCONFLICT'")
            assert 'BENH NHAN GIA LAP' not in request(report, get={'mahs':'HSCONFLICT'}, as_json=False)
        assert request(action, dict(post, _mahs='MISSING'))['code'] == 'NOT_FOUND'
        assert request(action, dict(post, _mahs="' OR 1=1"))['code'] == 'INVALID'
        assert request(action, dict(post, _maicd='X'*21))['code'] == 'TOO_LONG'
        assert request(action, dict(post, _tinhdichdo=['bad']))['code'] == 'INVALID'
        assert request(action, dict(post, _ngaykham='31/02/2026'))['code'] == 'INVALID_DATE'
        # A failure after writing examination must roll back both examination and record.
        sql("CREATE TRIGGER test_fail BEFORE UPDATE ON pk_hoso FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='fixture failure'")
        before = sql("SELECT * FROM pk_phieukhamphusan WHERE mahs='HSFIXTURE'")
        assert not request(action, dict(post, _maicd='ROLLBACK'))['ok']
        assert before == sql("SELECT * FROM pk_phieukhamphusan WHERE mahs='HSFIXTURE'")
        sql('DROP TRIGGER test_fail')
        print('PASS: isolated MariaDB/PHP 5.4 schema twice, insert/update/clear, snapshots, SQL binding, whitelist, conflicts, auth, print escaping, rollback.')

        # Actual application HTML/JS, with requests intercepted and no clinical server access.
        page = text('frames/fr_khambenh.php')
        script = re.search(r'<script>(.*?)</script>', page, re.S).group(1)
        body = page.split('</script>', 2)[2]
        form = text('frames/fr_kedonthuoc.php').replace("<?php require_once('./fr_phieukhamthai.php'); ?>", text('frames/fr_phieukhamthai.php'))
        form = form.replace("<?php require_once('./fr_phieukhamnamkhoa.php'); ?>", text('frames/fr_phieukhamnamkhoa.php'))
        body = strip_php(body.replace("<?php require_once('./fr_kedonthuoc.php'); ?>", form))
        setup = '''
window.failures=[]; addEventListener('error',function(e){failures.push(e.message)});
var requests=[], prints=[], alerts=[];
$.ajax=function(opts){requests.push(opts);return {}};
window.open=function(path){var p={location:{href:path},close:function(){p.closed=true}};prints.push(p);return p};
window.jAlert=function(msg){alerts.push(msg)};window.errorInfo=function(){alerts.push('network')};
'''
        checks = '''
$(function(){
function ok(value,msg){if(!value)throw Error(msg)}
function last(){return requests[requests.length-1]}
function respond(result){var req=last();req.success(result);if(req.complete)req.complete()}
function shown(sel){return $(sel).css('display')!='none'}
try {
requests=[];$('#tab_phieukhamnamkhoa').click();
ok($('#tab_phieukhamnamkhoa').hasClass('sitebar')&&shown('#phieukhamnamkhoa'),'new tab');
ok(!shown('#phieukhamthai')&&shown('.phieukham_formmau'),'nam khoa includes template controls');
ok($('#btSavephieukhamnamkhoa').prop('disabled'),'no record');
$('#mahs').val('HSFIXTURE');$('#ngaykham').val('30/11/2026');$('#ngaytaikham').val('07/12/2026');namKhoaTai();respond({ok:true,data:null});
$('#tinhhoan_trai_kichthuoc').val('1/3 BT');$('#tinhhoan_trai_matdo').val('chắc');$('#tinhdichdo').val('Dòng 1\\nDòng 2');$('#benhsu').val('Bệnh sử riêng');
$('#tenmau').val('Mẫu nam khoa');requests=[];Luumau();
ok(last().data._loai==='khamnamkhoa'&&last().data._benhsu_namkhoa==='Bệnh sử riêng','template saves full nam khoa payload');
ok(last().url.indexOf('hoso_capnhat_phieukham_mau.php')>=0,'dedicated template action');
respond({ok:true,mahs:'MNKFIXTURE'});ok(last().data._loai==='khamnamkhoa','reload filtered templates');
respond('<option value="MNKFIXTURE">Mẫu nam khoa</option>');
ok($('#formmau').val()==='MNKFIXTURE','new template selected');
Laymauchitiet();respond({ok:true,data:{mahs:'MNKFIXTURE',loai:'khamnamkhoa',tenmau:'Mẫu nam khoa',tinhhoan_trai_kichthuoc:'1/3 BT',tinhhoan_trai_matdo:'chắc',benhsu_namkhoa:'Bệnh sử riêng',tinhdichdo:'Dòng 1\\nDòng 2',maicd:'N46',huongxutri:'Hướng xử trí',ngaykham:'01/01/2000'}});
ok($('#tinhhoan_trai_kichthuoc').val()==='1/3 BT'&&$('#maicd').val()==='N46'&&$('#namkhoa_huongxutri').val()==='Hướng xử trí','template fills nam khoa fields');
ok($('#mahs').val()==='HSFIXTURE'&&$('#ngaykham').val()==='30/11/2026'&&$('#ngaytaikham').val()==='07/12/2026','template keeps clinical ID and dates');
ok(namKhoa.saved===''&&!shown('#btInphieukhamnamkhoa'),'template application does not mark examination saved');
requests=[];$('#btSavephieukhamnamkhoa').click();
ok(requests.length==1&&last().data._loai==='khamnamkhoa','one atomic save request');
ok(last().data._benhsu_namkhoa==='Bệnh sử riêng'&&last().data._tinhhoan_trai_kichthuoc==='1/3 BT','all fields');
respond({ok:true,mahs:'HSFIXTURE'});ok(shown('#btInphieukhamnamkhoa'),'saved print button');
$('#btInphieukhamnamkhoa').click();ok(prints[0].location.href.indexOf('phieukhamnamkhoa_Inketqua_leo.php?mahs=HSFIXTURE')>=0,'print route');
requests=[];prints=[];luuNamKhoa(1);respond({ok:false,code:'CONFLICT',message:'Phiếu khác'});
ok(prints[0].closed&&$('#btSavephieukhamnamkhoa').prop('disabled'),'failed save closes popup and blocks overwrite');
$('#mahs').val('HSCONFLICT');namKhoaTai();respond({ok:false,code:'CONFLICT',message:'Đã có phiếu loại khác'});
ok($('#namkhoa_thongbao').text().indexOf('loại khác')>=0&&$('#btSavephieukhamnamkhoa').prop('disabled'),'visible conflict');
requests=[];luuNamKhoa(0);ok(requests.length==0,'no legacy record write on conflict');
var data={mahs:'HSFIXTURE',loai:'khamnamkhoa',tinhhoan_trai_kichthuoc:'1/3 BT',benhsu_namkhoa:'Bệnh sử cũ',ngaykham:'30/11/2026',ngaytaikham:'07/12/2026'};
requests=[];Layphieukhamchitiet('HSFIXTURE');respond(data);
ok($('#tab_phieukhamnamkhoa').hasClass('sitebar')&&$('#benhsu').val()==='Bệnh sử cũ','history snapshot and active tab');
$('#tab_dichvu').click();ok(!shown('#phieukhamnamkhoa')&&!shown('.nhomluuphieukhamnamkhoa'),'service tab');
$('#tab_donthuoc').click();ok(shown('#tb_ds_thuoc'),'prescription tab');
namKhoaMoi();$('#mahs').val('HSLEGACY');
for(var type of ['khamthai','khamphu','khamhiemmuon']) {
 $('#tab_phieu'+type).click();requests=[];prints=[];luukhamthai(type,1);
 ok(last().url.indexOf('hoso_capnhat.php')>=0,'legacy record save');respond('HSLEGACY');
 ok(last().data._loai===type,'legacy payload');respond('true');ok(prints.length==1,'legacy print');
}
ok(failures.length===0,failures.join(';'));
$('#mahs').val('HSFIXTURE');namKhoaNap(data);$('#tab_phieukhamnamkhoa').click();
document.getElementById('result').textContent='PASS: browser template save/select/apply, clinical ID/dates preserved, input/save/print/history, conflicts, existing tabs.';
}catch(e){document.getElementById('result').textContent='FAIL: '+e.stack+'; '+failures.join(';')}
});
'''
        html = '<!doctype html><html><head><meta charset="utf-8">'
        for js in ('js/jquery-1.11.1.js','js/jquery-ui.js'):
            html += '<script src="' + (ROOT / js).as_uri() + '"></script>'
        html += '<script>'+setup+'</script><script>'+text('js/phieukham_namkhoa.js')+'</script><script>'+re.sub(r'<\?(?:php|=).*?\?>','null',script,flags=re.S)+'</script></head><body>'+body+'<pre id="result">PENDING</pre><script>'+checks+'</script></body></html>'
        fixture = base / 'fixture.html'
        fixture.write_text(html, encoding='utf-8')
        edge = [EDGE,'--headless','--no-sandbox','--disable-gpu','--disable-software-rasterizer','--disable-background-networking','--no-first-run','--allow-file-access-from-files','--user-data-dir='+str(base/'edge-profile'),'--virtual-time-budget=3000']
        output = run(edge+['--dump-dom',fixture.as_uri()], timeout=45)
        result = re.search(r'<pre id="result">(.*?)</pre>',output,re.S)
        assert result and result.group(1).startswith('PASS:'), result.group(1) if result else output[-2000:]
        print(result.group(1))
        # Produce a real A4 PDF and screenshot from the escaped, synthetic report.
        rendered = re.sub(r'(src=")[.][.]/js/',lambda m:m.group(1)+(ROOT/'js').as_uri()+'/',rendered)
        reportfile = base / 'report.html'
        reportfile.write_text(rendered, encoding='utf-8')
        artifacts = ROOT / '.runtime/namkhoa-validation'
        artifacts.mkdir(exist_ok=True)
        run(edge+['--print-to-pdf='+str(artifacts/'namkhoa-a4.pdf'),'--no-pdf-header-footer',reportfile.as_uri()], timeout=45)
        run(edge+['--screenshot='+str(artifacts/'namkhoa-report.png'),'--window-size=900,1300',reportfile.as_uri()], timeout=45)
        print('PASS: synthetic A4 PDF and screenshot in .runtime/namkhoa-validation/. No live database changes.')
    finally:
        server.terminate()
        try:
            server.wait(timeout=15)
        except subprocess.TimeoutExpired:
            server.kill()
            server.wait(timeout=5)
        log.close()
