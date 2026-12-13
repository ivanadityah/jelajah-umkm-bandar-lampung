<?php
declare(strict_types=1);
if (PHP_SAPI === 'cli') { $_SESSION = []; } else { session_start(); }

const DB_HOST = '127.0.0.1';
const DB_NAME = 'jelajah_umkm';
const DB_USER = 'root';
const DB_PASS = '';

function db(): ?PDO {
    static $pdo = false;
    if ($pdo !== false) return $pdo;
    try {
        $pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_TIMEOUT => 1,
        ]);
    } catch (Throwable $e) { $pdo = null; }
    return $pdo;
}
function e(?string $s): string { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
function url(string $page, array $query=[]): string { return '?'.http_build_query(['page'=>$page]+$query); }
function categories(): array {
    $p=db(); if (!$p) return fallbackCategories();
    $rows=$p->query('SELECT id,name,slug FROM categories WHERE is_active=1 ORDER BY sort_order,name')->fetchAll();
    return $rows ?: fallbackCategories();
}
function regions(): array {
    $p=db(); if (!$p) return ['Kemiling','Rajabasa','Tanjung Karang','Tanjungkarang Barat'];
    $rows=$p->query("SELECT DISTINCT region FROM umkm WHERE (status='published' OR is_demo=1) AND region<>'' ORDER BY region")->fetchAll(PDO::FETCH_COLUMN);
    return $rows ?: ['Kemiling','Rajabasa','Tanjung Karang','Tanjungkarang Barat'];
}
function fallbackCategories(): array {
    return [
      ['id'=>null,'name'=>'Kuliner & Camilan','slug'=>'kuliner-camilan'],
      ['id'=>null,'name'=>'Kopi & Minuman','slug'=>'kopi-minuman'],
      ['id'=>null,'name'=>'Kue & Jajanan','slug'=>'kue-jajanan'],
      ['id'=>null,'name'=>'Kerajinan','slug'=>'kerajinan'],
      ['id'=>null,'name'=>'Pertanian Segar','slug'=>'pertanian-segar'],
      ['id'=>null,'name'=>'Jasa','slug'=>'jasa'],
      ['id'=>null,'name'=>'Kebutuhan Rumah','slug'=>'kebutuhan-rumah'],
    ];
}
function listingRows(string $q='', string $cat='', string $region=''): array {
    $p=db(); if (!$p) return [];
    $sql="SELECT u.*,c.name category_name FROM umkm u LEFT JOIN categories c ON c.id=u.category_id WHERE (u.status='published' OR u.is_demo=1)";
    $args=[];
    if($q!==''){ $sql.=' AND (u.name LIKE ? OR u.summary LIKE ? OR u.description LIKE ? OR u.products LIKE ?)'; $like='%'.$q.'%'; array_push($args,$like,$like,$like,$like); }
    if($cat!==''){ $sql.=' AND c.slug=?'; $args[]=$cat; }
    if($region!==''){ $sql.=' AND u.region=?'; $args[]=$region; }
    $sql.=' ORDER BY u.is_featured DESC,u.name';
    $s=$p->prepare($sql); $s->execute($args); return $s->fetchAll();
}
function demoFallback(): array {
    return [
      ['name'=>'Keripik Pisang Mahkota Lampung','slug'=>'keripik-pisang-mahkota','category_slug'=>'kuliner-camilan','category_name'=>'Kuliner & Camilan','region'=>'Tanjungkarang Barat','summary'=>'Keripik pisang dengan aneka pilihan rasa, dibuat oleh usaha lokal Lampung.','products'=>'Keripik pisang aneka rasa','is_demo'=>1,'status'=>'draft','cover_emoji'=>'🍌','cover_tone'=>'banana','latitude'=>null,'longitude'=>null],
      ['name'=>'Kopi Robusta Kemiling Harum','slug'=>'kopi-robusta-kemiling','category_slug'=>'kopi-minuman','category_name'=>'Kopi & Minuman','region'=>'Kemiling','summary'=>'Kopi robusta Lampung, dari kebun lokal hingga seduhan di rumah.','products'=>'Kopi robusta sangrai dan bubuk','is_demo'=>1,'status'=>'draft','cover_emoji'=>'☕','cover_tone'=>'coffee','latitude'=>null,'longitude'=>null],
      ['name'=>'Kallista Cookies','slug'=>'kallista-cookies','category_slug'=>'kue-jajanan','category_name'=>'Kue & Jajanan','region'=>'Tanjung Karang','summary'=>'Aneka kue, jajanan pasar, dan snackbox untuk berbagai suasana.','products'=>'Kue, jajanan pasar, snackbox','is_demo'=>1,'status'=>'draft','cover_emoji'=>'🍪','cover_tone'=>'cookie','latitude'=>null,'longitude'=>null],
      ['name'=>'Puspa Home Snack','slug'=>'puspa-home-snack','category_slug'=>'kue-jajanan','category_name'=>'Kue & Jajanan','region'=>'Kemiling','summary'=>'Jajanan pasar dan kue tradisional yang akrab di meja keluarga.','products'=>'Jajanan pasar dan kue tradisional','is_demo'=>1,'status'=>'draft','cover_emoji'=>'🥮','cover_tone'=>'snack','latitude'=>null,'longitude'=>null],
      ['name'=>'Kebun Hidroponik Segar Sejahtera','slug'=>'kebun-hidroponik-segar','category_slug'=>'pertanian-segar','category_name'=>'Pertanian Segar','region'=>'Rajabasa','summary'=>'Sayuran hidroponik segar dari kawasan Rajabasa, Bandar Lampung.','products'=>'Selada, pakcoy, kale, bayam merah','is_demo'=>1,'status'=>'draft','cover_emoji'=>'🥬','cover_tone'=>'greens','latitude'=>null,'longitude'=>null],
    ];
}
$page=$_GET['page']??'home';
$allowed=['home','catalog','detail','apply','about','privacy','correction'];
if(!in_array($page,$allowed,true)) $page='home';
$dbReady=db()!==null;
$q=trim((string)($_GET['q']??'')); $cat=trim((string)($_GET['category']??'')); $region=trim((string)($_GET['region']??''));
$categoryRows=categories(); $regionRows=regions();
$rows=listingRows($q,$cat,$region);
if(!$dbReady) {
  $rows=array_values(array_filter(demoFallback(),function($item) use($q,$cat,$region) {
    $matchesCategory=$cat===''||$item['category_slug']===$cat;
    $matchesRegion=$region===''||$item['region']===$region;
    $haystack=mb_strtolower($item['name'].' '.$item['category_name'].' '.$item['summary'].' '.$item['products'].' '.$item['region']);
    return $matchesCategory&&$matchesRegion&&($q===''||mb_strpos($haystack,mb_strtolower($q))!==false);
  }));
}
elseif(!$rows && $q==='' && $cat==='' && $region==='') $rows=demoFallback();
$detail=null;
if($page==='detail') {
  $pdo=db(); $slug=(string)($_GET['slug']??'');
  if($pdo){$s=$pdo->prepare("SELECT u.*,c.name category_name FROM umkm u LEFT JOIN categories c ON c.id=u.category_id WHERE u.slug=? AND (u.status='published' OR u.is_demo=1) LIMIT 1");$s->execute([$slug]);$detail=$s->fetch()?:null;}
  if(!$detail) foreach(demoFallback() as $d) if($d['slug']===$slug){$detail=$d;break;}
  if(!$detail){http_response_code(404);$page='catalog';}
}
$notice=$_SESSION['notice']??null; unset($_SESSION['notice']);
if(($_SERVER['REQUEST_METHOD']??'GET')==='POST' && isset($_POST['submit_application'])) {
  $name=trim((string)($_POST['business_name']??'')); $owner=trim((string)($_POST['owner_name']??'')); $contact=trim((string)($_POST['contact']??''));
  $errors=[];
  if(mb_strlen($name)<3) $errors[]='Nama usaha minimal 3 karakter.';
  if(mb_strlen($owner)<2) $errors[]='Nama pengelola wajib diisi.';
  if(mb_strlen($contact)<6) $errors[]='Masukkan nomor atau kanal kontak yang bisa dihubungi.';
  if(empty($_POST['consent'])) $errors[]='Persetujuan peninjauan wajib dicentang.';
  $pdo=db();
  if(!$pdo) $errors[]='Database belum tersambung. Periksa konfigurasi MySQL XAMPP dan impor database.sql.';
  if(!$errors){
    $s=$pdo->prepare('INSERT INTO submissions (business_name,owner_name,category_id,products,region,public_address,contact,description,location_permission,status,created_at) VALUES (?,?,?,?,?,?,?,?,?,\'pending\',NOW())');
    $s->execute([$name,$owner,(int)($_POST['category_id']??0)?:null,trim((string)($_POST['products']??'')),trim((string)($_POST['region']??'')),trim((string)($_POST['public_address']??'')),$contact,trim((string)($_POST['description']??'')),(string)($_POST['location_permission']??'area')]);
    $_SESSION['notice']=['type'=>'success','text'=>'Pengajuan berhasil dikirim dan tersimpan. Tim katalog akan meninjau informasi sebelum diterbitkan.']; header('Location: '.url('apply')); exit;
  }
  $notice=['type'=>'error','text'=>implode(' ',$errors)];
}
if(($_SERVER['REQUEST_METHOD']??'GET')==='POST' && isset($_POST['submit_correction'])) {
  $slug=trim((string)($_POST['profile_slug']??'')); $details=trim((string)($_POST['correction_details']??''));
  $contact=trim((string)($_POST['correction_contact']??'')); $errors=[]; $pdo=db();
  if($slug==='') $errors[]='Profil yang dikoreksi tidak ditemukan.';
  if(mb_strlen($details)<10) $errors[]='Jelaskan koreksi dengan sedikit lebih rinci.';
  if(!$pdo) $errors[]='Database belum tersambung. Periksa MySQL XAMPP.';
  if(!$errors){
    $s=$pdo->prepare("INSERT INTO corrections (profile_slug,details,contact,status,created_at) VALUES (?,?,?,'pending',NOW())");
    $s->execute([$slug,$details,$contact?:null]);
    $_SESSION['notice']=['type'=>'success','text'=>'Terima kasih. Koreksi tersimpan untuk ditinjau sebelum perubahan diterapkan.']; header('Location: '.url('correction',['slug'=>$slug])); exit;
  }
  $notice=['type'=>'error','text'=>implode(' ',$errors)];
}
$title=['home'=>'Jelajah UMKM Bandar Lampung','catalog'=>'Jelajahi UMKM lokal','detail'=>$detail['name']??'Profil UMKM','apply'=>'Daftarkan usaha','about'=>'Tentang Jelajah UMKM','privacy'=>'Privasi & kebijakan','correction'=>'Koreksi informasi'][$page];
?>
<!doctype html>
<html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="Temukan usaha, rasa, dan karya lokal di Bandar Lampung.">
<title><?=e($title)?> · Jelajah UMKM</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
<?php if($page==='catalog'): ?><link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""><?php endif; ?>
</head><body class="page-<?=e($page)?>">
<header class="site-header"><a class="brand" href="<?=url('home')?>"><span class="brand-mark">J</span><span>jelajah<span class="brand-light">umkm</span><small>BANDAR LAMPUNG</small></span></a>
<button class="menu-toggle" aria-label="Buka menu" aria-expanded="false">☰</button><nav class="main-nav"><a class="<?= $page==='catalog'?'active':'' ?>" href="<?=url('catalog')?>">Jelajahi</a><a href="<?=url('home')?>#kategori">Kategori</a><a class="<?= $page==='about'?'active':'' ?>" href="<?=url('about')?>">Tentang</a><a class="nav-cta" href="<?=url('apply')?>">Daftarkan usaha <span>↗</span></a></nav></header>
<?php if(!$dbReady): ?><div class="db-banner">Mode pratinjau · Hubungkan MySQL dan impor <code>database.sql</code> untuk menyimpan data.</div><?php endif; ?>
<main>
<?php if($page==='home'): ?>
<section class="hero"><div class="hero-copy"><p class="eyebrow"><i></i> CERITA USAHA DARI KOTA KITA</p><h1>Yang baik tumbuh<br>di <em>sekitar kita.</em></h1><p class="hero-lead">Temukan rasa, karya, dan layanan istimewa dari usaha lokal Bandar Lampung.</p><div class="hero-actions"><a class="btn btn-primary" href="<?=url('catalog')?>">Jelajahi UMKM <span>↗</span></a><a class="text-link" href="<?=url('apply')?>">Saya pemilik usaha <span>→</span></a></div><div class="hero-foot"><span class="avatar-stack"><b>🍌</b><b>☕</b><b>🌿</b></span><span>Usaha lokal, cerita yang dekat.<br><strong>Mulai dari sini.</strong></span></div></div>
<div class="hero-art"><div class="art-sun"></div><div class="art-label">BANDAR LAMPUNG <span>·</span> LAMPUNG</div><div class="art-card art-card-main"><div class="art-splash"></div><span class="art-emoji">☕</span><span class="art-caption">HASIL BUMI · CERITA KITA</span></div><div class="art-card art-card-small"><span>🍌</span><small>renyahnya<br>punya cerita</small></div><div class="art-leaf leaf-one">✳</div><div class="art-leaf leaf-two">✳</div><div class="art-stamp">DARI<br><b>LAMPUNG</b><span>♡</span></div><div class="art-bottom-note">Rasa lokal, langkah lebih dekat.</div></div></section>
<section class="quick-search"><div class="search-kicker">MULAI MENJELAJAH</div><form action="" method="get" class="search-form"><input type="hidden" name="page" value="catalog"><span class="search-icon">⌕</span><input name="q" placeholder="Cari produk, jasa, atau nama usaha..." aria-label="Cari usaha"><button class="btn btn-primary">Cari <span>→</span></button></form><a href="<?=url('catalog')?>">Lihat semua usaha <span>↗</span></a></section>
<section class="section category-section" id="kategori"><div class="section-head"><div><p class="eyebrow">PILIHAN UNTUKMU</p><h2>Mulai dari yang <em>kamu suka.</em></h2></div><a class="text-link" href="<?=url('catalog')?>">Semua kategori <span>→</span></a></div><div class="category-grid"><a class="category-tile cat-food" href="<?=url('catalog',['category'=>'kuliner-camilan'])?>"><span class="category-art">🥭</span><span class="tile-num">01 / RASA</span><strong>Kuliner & camilan</strong><small>Manis, gurih, selalu bikin rindu</small><b class="tile-arrow">↗</b></a><a class="category-tile cat-drink" href="<?=url('catalog',['category'=>'kopi-minuman'])?>"><span class="category-art">☕</span><span class="tile-num">02 / SEDUH</span><strong>Kopi & minuman</strong><small>Dari kebun, untuk harimu</small><b class="tile-arrow">↗</b></a><a class="category-tile cat-craft" href="<?=url('catalog',['category'=>'kerajinan'])?>"><span class="category-art">🧺</span><span class="tile-num">03 / KARYA</span><strong>Kerajinan</strong><small>Buatan tangan penuh cerita</small><b class="tile-arrow">↗</b></a><a class="category-tile cat-fresh" href="<?=url('catalog',['category'=>'pertanian-segar'])?>"><span class="category-art">🌱</span><span class="tile-num">04 / SEGAR</span><strong>Hasil bumi</strong><small>Tumbuh baik di tanah Lampung</small><b class="tile-arrow">↗</b></a></div></section>
<section class="section featured-section"><div class="section-head"><div><p class="eyebrow">KENAL LEBIH DEKAT</p><h2>Yang lokal, <em>punya tempat.</em></h2></div><a class="text-link" href="<?=url('catalog')?>">Lihat semua <span>→</span></a></div><div class="feature-grid"><?php foreach(array_slice($rows,0,3) as $i=>$u): ?><a class="business-card" href="<?=url('detail',['slug'=>$u['slug']])?>"><div class="business-cover tone-<?=e($u['cover_tone']??['coffee','banana','greens'][$i%3])?>"><span class="cover-sticker"><?=e($u['cover_emoji']??'✦')?></span><span class="cover-number">0<?=($i+1)?></span></div><div class="business-info"><div class="meta-row"><span><?=e($u['category_name']??'Usaha lokal')?></span><?php if(!empty($u['is_demo'])): ?><span class="demo-tag">CONTOH</span><?php endif; ?></div><h3><?=e($u['name'])?></h3><p><?=e($u['summary'])?></p><div class="card-bottom"><span>⌖ <?=e($u['region'])?></span><b>Kenali usaha <i>↗</i></b></div></div></a><?php endforeach; ?></div><p class="demo-note">Contoh profil untuk pratinjau desain. Data usaha dan izin publikasi perlu dikonfirmasi sebelum tayang.</p></section>
<section class="story-band"><div class="story-art"><span>🌿</span><small>DITANAM<br>DENGAN HATI</small></div><div class="story-copy"><p class="eyebrow">LEBIH DARI SEKADAR PRODUK</p><h2>Setiap usaha punya<br><em>cerita untuk dibagi.</em></h2><p>Dari dapur rumahan sampai kebun di pinggir kota, ada tangan dan harapan di balik setiap karya lokal. Mari mulai mengenalnya lebih dekat.</p><a class="text-link" href="<?=url('about')?>">Tentang Jelajah UMKM <span>→</span></a></div></section>
<section class="join-band"><div><p class="eyebrow">UNTUK PEMILIK USAHA</p><h2>Punya usaha di Bandar Lampung?</h2><p>Kenalkan produk dan ceritamu ke lebih banyak orang.</p></div><a class="btn btn-light" href="<?=url('apply')?>">Ajukan usaha <span>↗</span></a><span class="join-flower">✳</span></section>
<?php elseif($page==='catalog'): ?>
<section class="catalog-intro"><p class="eyebrow">TEMUKAN YANG DEKAT</p><h1>Jelajahi UMKM <em>lokal.</em></h1><p>Ide baik, rasa baru, dan karya istimewa dari sekitar Bandar Lampung.</p><form class="catalog-search" method="get"><input type="hidden" name="page" value="catalog"><span>⌕</span><input name="q" value="<?=e($q)?>" placeholder="Cari usaha, produk, atau jasa..."><button aria-label="Cari">→</button></form></section>
<section class="catalog-wrap"><div class="catalog-toolbar"><div class="filter-group"><label><span>Kategori</span><select name="category" form="filter-form"><option value="">Semua kategori</option><?php foreach($categoryRows as $c): ?><option value="<?=e($c['slug'])?>" <?=$cat===$c['slug']?'selected':''?>><?=e($c['name'])?></option><?php endforeach; ?></select></label><label><span>Wilayah</span><select name="region" form="filter-form"><option value="">Semua wilayah</option><?php foreach($regionRows as $r): ?><option value="<?=e($r)?>" <?=$region===$r?'selected':''?>><?=e($r)?></option><?php endforeach; ?></select></label><form id="filter-form" method="get"><input type="hidden" name="page" value="catalog"><input type="hidden" name="q" value="<?=e($q)?>"></form><?php if($q||$cat||$region): ?><a class="clear-filter" href="<?=url('catalog')?>">Hapus filter ×</a><?php endif; ?></div><div class="view-switch"><button class="view-btn active" data-view="split">▤ <span>Daftar + peta</span></button><button class="view-btn" data-view="list">☷ <span>Daftar</span></button><button class="view-btn" data-view="map">⌖ <span>Peta</span></button></div></div>
<div class="catalog-layout" id="catalog-layout"><div class="results-panel"><div class="results-heading"><strong><?=count($rows)?> <span>usaha ditemukan</span></strong><span class="sort-label">Bandar Lampung <span>⌄</span></span></div><div class="results-list"><?php if(!$rows): ?><div class="empty-state"><span>⌕</span><h3>Belum ada yang cocok</h3><p>Coba kata kunci atau filter lain untuk menemukan usaha lokal.</p><a class="btn btn-secondary" href="<?=url('catalog')?>">Atur ulang pencarian</a></div><?php else: foreach($rows as $i=>$u): ?><a class="result-card" data-listing="<?=e($u['slug'])?>" href="<?=url('detail',['slug'=>$u['slug']])?>"><div class="result-art tone-<?=e($u['cover_tone']??['coffee','banana','greens','cookie','snack'][$i%5])?>"><span><?=e($u['cover_emoji']??'✦')?></span></div><div class="result-info"><div class="meta-row"><span><?=e($u['category_name']??'Usaha lokal')?></span><?php if(!empty($u['is_demo'])): ?><span class="demo-tag">CONTOH</span><?php endif; ?></div><h3><?=e($u['name'])?></h3><p><?=e($u['products']??$u['summary'])?></p><div class="result-loc">⌖ <?=e($u['region'])?> <span>·</span> Bandar Lampung</div></div><span class="result-arrow">↗</span></a><?php endforeach; endif; ?></div></div>
<div class="map-panel" id="map-panel"><div class="map-heading"><span><i></i> Peta Bandar Lampung</span><span class="map-caption">Lokasi publik yang disetujui</span></div><div id="map" data-items='<?=e(json_encode(array_values(array_filter($rows,fn($u)=>!empty($u['latitude'])&&!empty($u['longitude'])&&!empty($u['location_verified'])&&in_array($u['location_permission']??'', ['exact','service_point'],true)&&empty($u['is_demo']))),JSON_UNESCAPED_UNICODE))?>'><svg class="map-surface" viewBox="0 0 800 700" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><rect width="800" height="700" fill="#efeee5"/><path d="M520 700c25-100 75-150 150-185 50-24 88-36 130-42v227z" fill="#dce6e5"/><path d="M520 700c25-100 75-150 150-185 50-24 88-36 130-42" fill="none" stroke="#c8d6d6" stroke-width="3"/><path d="M20 120C210 190 330 90 760 185M-20 360c230-110 470 80 850-35M130-30c130 170 110 370 300 760M-20 570c210-120 390 30 690-100M390-20c-45 200 75 315 20 690" fill="none" stroke="#fffdf8" stroke-width="13"/><path d="M20 120C210 190 330 90 760 185M-20 360c230-110 470 80 850-35M130-30c130 170 110 370 300 760M-20 570c210-120 390 30 690-100M390-20c-45 200 75 315 20 690" fill="none" stroke="#d7d4c8" stroke-width="2"/><g fill="#8b877d" font-family="Arial,sans-serif" font-size="15" font-weight="700" letter-spacing="2"><text x="465" y="145">RAJABASA</text><text x="128" y="306">KEMILING</text><text x="300" y="430">TANJUNGKARANG</text><text x="605" y="600" fill="#708b8d">TELUK LAMPUNG</text></g></svg></div><div class="map-empty" id="map-empty"><span>⌖</span><strong>Lokasi usaha menunggu konfirmasi</strong><p>Daftar tetap dapat dijelajahi. Pin ditampilkan setelah lokasi diverifikasi dan disetujui pemilik.</p></div><div class="map-credit" id="map-credit">Skema wilayah · bukan untuk navigasi</div></div></div><p class="catalog-footnote">Lokasi mengikuti informasi yang disetujui pemilik usaha. Contoh profil bukan data publik terverifikasi.</p></section>
<?php elseif($page==='detail' && $detail): ?>
<div class="detail-wrap"><a class="breadcrumb" href="<?=url('catalog')?>">← Kembali ke jelajah</a><div class="detail-top"><div><p class="eyebrow"><?=e($detail['category_name']??'USAHA LOKAL')?><?php if(!empty($detail['is_demo'])): ?> · CONTOH TAMPILAN<?php endif; ?></p><h1><?=e($detail['name'])?></h1><p class="detail-region">⌖ <?=e($detail['region'])?>, Bandar Lampung</p></div><?php if(!empty($detail['whatsapp'])): ?><a class="btn btn-primary" target="_blank" rel="noopener" href="https://wa.me/<?=e(preg_replace('/\D/','',$detail['whatsapp']))?>">Hubungi via WhatsApp ↗</a><?php endif; ?></div><div class="detail-hero tone-<?=e($detail['cover_tone']??'coffee')?>"><span><?=e($detail['cover_emoji']??'✦')?></span><small>RASA LOKAL · CERITA KITA</small></div><?php if(!empty($detail['is_demo'])): ?><div class="notice-box">Ini contoh tampilan profil. Informasi dan izin publikasi usaha perlu dikonfirmasi oleh pemilik sebelum dapat ditayangkan sebagai profil publik.</div><?php endif; ?><div class="detail-columns"><article><p class="eyebrow">KENALI USAHANYA</p><h2>Berangkat dari hal yang <em>dekat.</em></h2><p class="detail-description"><?=e($detail['description']??$detail['summary'])?></p><h3>Produk & layanan</h3><div class="product-chip"><?=e($detail['products']??'Informasi produk akan diperbarui.')?></div><a class="text-link correction-link" href="<?=url('correction',['slug'=>$detail['slug']])?>">Ada informasi yang perlu dikoreksi? <span>→</span></a></article><aside class="contact-card"><p class="eyebrow">INFORMASI USAHA</p><div class="contact-item"><span>⌖</span><div><small>AREA USAHA</small><strong><?=e($detail['region'])?>, Bandar Lampung</strong></div></div><?php if(!empty($detail['public_address'])): ?><div class="contact-item"><span>⌂</span><div><small>ALAMAT PUBLIK</small><strong><?=e($detail['public_address'])?></strong></div></div><?php endif; ?><?php if(!empty($detail['hours'])): ?><div class="contact-item"><span>◷</span><div><small>JAM OPERASIONAL</small><strong><?=e($detail['hours'])?></strong></div></div><?php endif; ?><div class="contact-item"><span>↻</span><div><small>STATUS INFORMASI</small><strong><?=!empty($detail['is_demo'])?'Contoh · menunggu konfirmasi':'Profil ditinjau admin'?></strong></div></div><?php if(!empty($detail['map_url'])): ?><a class="btn btn-secondary btn-full" target="_blank" rel="noopener" href="<?=e($detail['map_url'])?>">Petunjuk arah ↗</a><?php endif; ?></aside></div></div>
<?php elseif($page==='apply'): ?>
<section class="form-page"><div class="form-intro"><p class="eyebrow">RUANG UNTUK USAHAMU</p><h1>Setiap cerita baik<br>layak <em>dikenal.</em></h1><p>Kenalkan usaha lokalmu kepada warga dan pengunjung Bandar Lampung. Pengajuan akan ditinjau sebelum profil ditampilkan.</p><div class="form-side-note"><span>✳</span><p>Informasi kontak dan lokasi hanya ditampilkan sesuai persetujuanmu.</p></div></div><form class="application-form" method="post" novalidate><p class="eyebrow">FORMULIR PENGAJUAN</p><h2>Ceritakan tentang usahamu</h2><?php if($notice): ?><div class="notice-box <?=e(is_array($notice)?($notice['type']??'success'):'success')?>"><?=e(is_array($notice)?$notice['text']:$notice)?></div><?php endif; ?><div class="form-grid"><label class="field wide">Nama usaha <b>*</b><input name="business_name" required placeholder="Contoh: Kedai Kopi Senja"></label><label class="field">Nama pemilik / pengelola <b>*</b><input name="owner_name" required placeholder="Nama yang bisa kami hubungi"></label><label class="field">Kategori utama<select name="category_id"><option value="">Pilih kategori</option><?php foreach($categoryRows as $c): ?><option value="<?=e((string)$c['id'])?>"><?=e($c['name'])?></option><?php endforeach; ?></select></label><label class="field wide">Produk atau jasa utama<input name="products" placeholder="Apa yang ditawarkan usahamu?"></label><label class="field">Wilayah usaha<input name="region" placeholder="Contoh: Kemiling"></label><label class="field">Kontak yang bisa dihubungi <b>*</b><input name="contact" required placeholder="WhatsApp / telepon / Instagram"></label><label class="field wide">Alamat atau area publik<textarea name="public_address" rows="2" placeholder="Wilayah umum sudah cukup, alamat rinci opsional"></textarea></label><label class="field wide">Bagaimana lokasi ditampilkan?<select name="location_permission"><option value="area">Wilayah umum saja</option><option value="exact">Alamat lengkap (dengan izin saya)</option><option value="service_point">Titik layanan / pengambilan</option></select></label><label class="field wide">Sedikit cerita tentang usaha<textarea name="description" rows="4" placeholder="Ceritakan produk, proses, atau hal yang membuat usahamu khas"></textarea></label></div><label class="consent"><input type="checkbox" name="consent" value="1" required><span>Saya berwenang mengirim informasi ini dan memahami bahwa pengajuan ditinjau sebelum dipublikasikan.</span></label><button class="btn btn-primary submit-btn" type="submit" name="submit_application">Kirim pengajuan <span>→</span></button><small class="required-note">* Wajib diisi · Data pengajuan disimpan untuk proses peninjauan.</small></form></section>
<?php elseif($page==='correction'): ?><section class="correction-page"><div class="correction-intro"><p class="eyebrow">JAGA INFORMASI TETAP TEPAT</p><h1>Ada yang perlu <em>diperbarui?</em></h1><p>Terima kasih sudah membantu menjaga katalog ini. Koreksi akan ditinjau sebelum perubahan diterapkan.</p></div><form class="application-form correction-form" method="post"><p class="eyebrow">FORMULIR KOREKSI</p><h2>Sampaikan perubahan</h2><?php if($notice): ?><div class="notice-box <?=e(is_array($notice)?($notice['type']??'success'):'success')?>"><?=e(is_array($notice)?$notice['text']:$notice)?></div><?php endif; ?><input type="hidden" name="profile_slug" value="<?=e((string)($_GET['slug']??''))?>"><label class="field">Informasi yang perlu dikoreksi <b>*</b><textarea name="correction_details" rows="5" required placeholder="Sebutkan informasi saat ini dan pembaruan yang benar"></textarea></label><label class="field">Kontak untuk klarifikasi (opsional)<input name="correction_contact" placeholder="Email atau nomor yang bisa dihubungi"></label><button class="btn btn-primary submit-btn" type="submit" name="submit_correction">Kirim koreksi <span>→</span></button></form></section>
<?php elseif($page==='about'): ?><section class="simple-page"><p class="eyebrow">TENTANG KATALOG</p><h1>Yang lokal, terasa <em>lebih dekat.</em></h1><p>Jelajah UMKM Bandar Lampung adalah katalog digital untuk menemukan produk, jasa, dan cerita usaha lokal. Kami ingin membuat informasi usaha lebih mudah ditemukan, sekaligus membantu pengunjung menghubungi pemilik secara langsung.</p><p>Katalog ini berfokus pada penemuan dan promosi. Transaksi tidak diproses di dalam website. Profil dan lokasi hanya ditampilkan setelah informasi ditinjau dan persetujuan publikasi diperoleh.</p><a class="btn btn-primary" href="<?=url('catalog')?>">Mulai menjelajah ↗</a></section>
<?php else: ?><section class="simple-page"><p class="eyebrow">INFORMASI & PRIVASI</p><h1>Informasi yang jelas,<br>rasa aman <em>bersama.</em></h1><p>Data pengajuan digunakan untuk meninjau dan mengelola profil UMKM. Nomor kontak, foto, alamat, dan titik lokasi hanya dipublikasikan sesuai izin pemilik.</p><p>Katalog tidak memproses transaksi atau pembayaran. Untuk meminta koreksi atau penghapusan data, gunakan formulir pengajuan dan cantumkan informasi yang perlu diperbarui.</p><a class="btn btn-secondary" href="<?=url('correction')?>">Minta koreksi data →</a></section><?php endif; ?>
</main><footer class="site-footer"><div class="footer-main"><a class="brand brand-footer" href="<?=url('home')?>"><span class="brand-mark">J</span><span>jelajah<span class="brand-light">umkm</span><small>BANDAR LAMPUNG</small></span></a><p>Menemukan rasa, karya, dan cerita baik dari sekitar kita.</p><div class="footer-links"><a href="<?=url('catalog')?>">Jelajahi</a><a href="<?=url('about')?>">Tentang</a><a href="<?=url('privacy')?>">Privasi</a><a href="<?=url('apply')?>">Daftarkan usaha</a></div></div><div class="footer-bottom"><span>© <?=date('Y')?> Jelajah UMKM Bandar Lampung</span><span>Dibuat untuk merayakan yang tumbuh di sekitar kita <b>✳</b></span></div></footer>
<script src="assets/app.js"></script><?php if($page==='catalog'): ?><script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script><?php endif; ?>
</body></html>
