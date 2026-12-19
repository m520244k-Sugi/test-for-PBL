<?php
/** 拡張版の共通処理 */
function issue_types(): array {
 return [
  'road_damage'=>['道路の陥没・破損','road'],
  'sidewalk'=>['歩道・タイル破損','road'],
  'streetlight'=>['街灯・設備故障','building'],
  'building_damage'=>['建物・構造物破損','building'],
  'fallen_tree'=>['倒木・枝の落下','nature'],
  'pest'=>['害虫・生き物','nature'],
  'flood'=>['浸水・水たまり','road'],
  'other'=>['その他','other']
 ];
}
function issue_label(string $type): string {return issue_types()[$type][0]??'その他';}
function issue_svg(string $type): string {
 $type=isset(issue_types()[$type])?$type:'other';
 return '<svg class="issue-icon" viewBox="0 0 24 24" role="img" aria-label="'.h(issue_label($type)).'"><use href="/assets/pictograms.svg#'.$type.'"></use></svg>';
}
function upload_image(string $field, int $limitBytes=5242880): ?string {
 if (!isset($_FILES[$field]) || ($_FILES[$field]['error']??UPLOAD_ERR_NO_FILE)===UPLOAD_ERR_NO_FILE) return null;
 $f=$_FILES[$field];
 if ($f['error']!==UPLOAD_ERR_OK || $f['size']>$limitBytes || !is_uploaded_file($f['tmp_name'])) throw new RuntimeException('画像のアップロードに失敗しました（上限5MB）。');
 $mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
 if (!in_array($mime,['image/jpeg','image/png','image/webp'],true)) throw new RuntimeException('JPEG・PNG・WebPの画像を選択してください。');
 $dims=@getimagesize($f['tmp_name']);
 if (!$dims || $dims[0]<1 || $dims[1]<1 || $dims[0]>6000 || $dims[1]>6000 || $dims[0]*$dims[1]>18000000) throw new RuntimeException('画像サイズが大きすぎます。');
 if (!function_exists('imagecreatefromstring')) throw new RuntimeException('サーバにGD拡張が必要です。');
 $bytes=file_get_contents($f['tmp_name']);
 $src=@imagecreatefromstring($bytes);
 if (!$src) throw new RuntimeException('画像を読み込めません。');
 // 再エンコードしてEXIF/GPSメタデータを取り除く。最大1600pxに縮小しJPEGで統一。
 $scale=min(1,1600/max($dims[0],$dims[1]));
 $w=max(1,(int)round($dims[0]*$scale));$h=max(1,(int)round($dims[1]*$scale));
 $out=imagecreatetruecolor($w,$h);
 $white=imagecolorallocate($out,255,255,255);imagefill($out,0,0,$white);
 imagecopyresampled($out,$src,0,0,0,0,$w,$h,$dims[0],$dims[1]);
 $name=bin2hex(random_bytes(16)).'.jpg';
 $target=dirname(__DIR__).'/public/uploads/'.$name;
 $ok=imagejpeg($out,$target,85);
 imagedestroy($src);imagedestroy($out);
 if (!$ok) throw new RuntimeException('画像の保存に失敗しました。');
 chmod($target,0644);
 return '/uploads/'.$name;
}
function unlink_upload(?string $path): void {
 if (!$path || !preg_match('~^/uploads/[a-f0-9]{32}\.jpg$~',$path)) return;
 $f=dirname(__DIR__).'/public'.$path;if(is_file($f))@unlink($f);
}
function remember_cookie_options(int $expires): array {
 return ['expires'=>$expires,'path'=>'/','secure'=>!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off','httponly'=>true,'samesite'=>'Lax'];
}
function remember_login(int $uid): void {
 $selector=bin2hex(random_bytes(12));$validator=bin2hex(random_bytes(32));$expires=time()+30*86400;
 $s=db()->prepare('INSERT INTO remember_tokens(selector,user_id,validator_hash,expires_at) VALUES(?,?,?,FROM_UNIXTIME(?))');
 $s->execute([$selector,$uid,hash('sha256',$validator),$expires]);
 setcookie('kizuki_remember',$selector.':'.$validator,remember_cookie_options($expires));
}
function clear_remember_token(): void {
 $cookie=$_COOKIE['kizuki_remember']??'';
 if (preg_match('/^([a-f0-9]{24}):[a-f0-9]{64}$/D',$cookie,$m)) {
  $s=db()->prepare('DELETE FROM remember_tokens WHERE selector=?');$s->execute([$m[1]]);
 }
 setcookie('kizuki_remember','',remember_cookie_options(time()-3600));
}
function restore_remember_login(): void {
 if (!empty($_SESSION['uid'])) return;
 $cookie=$_COOKIE['kizuki_remember']??'';
 if (!preg_match('/^([a-f0-9]{24}):([a-f0-9]{64})$/D',$cookie,$m)) return;
 $s=db()->prepare('SELECT user_id,validator_hash FROM remember_tokens WHERE selector=? AND expires_at>NOW()');$s->execute([$m[1]]);$row=$s->fetch();
 if (!$row || !hash_equals($row['validator_hash'],hash('sha256',$m[2]))) {clear_remember_token();return;}
 // ローテーション: 使用済みトークンを削除し、新しいトークンを設定。
 $s=db()->prepare('DELETE FROM remember_tokens WHERE selector=?');$s->execute([$m[1]]);
 session_regenerate_id(true);$_SESSION['uid']=(int)$row['user_id'];remember_login((int)$row['user_id']);
}
function reset_link_send(string $email, string $link): bool {
 $config=dirname(__DIR__).'/config/config.php';$c=is_file($config)?require $config:[];
 $mode=$c['reset_delivery']??'mail';
 if ($mode==='log') {
  $path=dirname(__DIR__).'/storage/reset-links.log';
  file_put_contents($path,date('c').' '.$email.' '.$link.PHP_EOL,FILE_APPEND|LOCK_EX);
  chmod($path,0600); return true;
 }
 if ($mode!=='mail') return false;
 $from=$c['mail_from']??'';
 if (!filter_var($from,FILTER_VALIDATE_EMAIL)) return false;
 return mail($email,'Kizuki Map password reset',"Password reset (valid 30 min):\n".$link."\n",'From: '.$from."\r\n".'Content-Type: text/plain; charset=UTF-8');
}
function origin_url(): string {
 $config=dirname(__DIR__).'/config/config.php';
 $c=require $config;
 $origin=rtrim((string)($c['base_url']??''),'/');
 if (!preg_match('~^https?://[a-zA-Z0-9.-]+(?::[0-9]{1,5})?$~D',$origin)) throw new RuntimeException('config の base_url を設定してください。');
 return $origin;
}
