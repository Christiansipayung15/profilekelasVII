<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>{{ $profile['class_name'] }} – Kelas Terbaik Angkatan VIII</title>
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;700&family=DM+Sans:ital,wght@0,400;0,500;0,700;1,400&display=swap" rel="stylesheet">
<style>
:root{--bg:#2b3fb8;--bg2:#1b2a78;--card:#ffffff1f;--line:#ffffff38;--text:#ffffff;--mute:#dbe3ff;--blue:#2f7bff;--cyan:#38d0ff;--pink:#e5379b;--green:#2fd39a;
color-scheme:dark;box-sizing:border-box;padding-top:env(safe-area-inset-top,0px);padding-bottom:env(safe-area-inset-bottom,0px)}
*,*::before,*::after{box-sizing:inherit}
html{scroll-behavior:smooth;scroll-padding-top:calc(70px + env(safe-area-inset-top,0px))}
body{margin:0;color:var(--text);font:400 16px/1.7 "DM Sans",system-ui,sans-serif;background:radial-gradient(650px 420px at 92% 8%,#ff5fd255,transparent),radial-gradient(700px 500px at 4% 55%,#38d0ff44,transparent),radial-gradient(650px 450px at 85% 92%,#8a5cff66,transparent),linear-gradient(160deg,#2b3fb8 0%,#5530b4 38%,#1f5fd1 70%,#2a9be0 100%) fixed}
h1,h2,h3{font-family:Oswald,Impact,sans-serif;text-transform:uppercase;margin:0;line-height:1.05}
a{color:inherit}
:focus-visible{outline:2px solid var(--cyan);outline-offset:3px}
header{position:sticky;top:env(safe-area-inset-top,0px);z-index:20;background:rgba(36,46,150,.78);backdrop-filter:blur(12px);border-bottom:1px solid var(--line)}
body::before{content:"";position:fixed;inset:0 0 auto;height:env(safe-area-inset-top,0px);background:rgba(36,46,150,.78);z-index:21}
.bar{max-width:1120px;margin:auto;padding:12px 20px;display:flex;align-items:center;justify-content:space-between;gap:18px}
.logo{font:700 1.5rem Oswald;text-decoration:none;letter-spacing:.02em;display:flex;align-items:center;gap:10px;white-space:nowrap}
.logo i{width:30px;height:30px;border-radius:9px;background:linear-gradient(135deg,var(--blue),var(--cyan));display:grid;place-items:center;font:700 .85rem Oswald;color:#fff;box-shadow:0 0 18px #2f7bff88;font-style:normal}
.logo em{color:var(--cyan);font-style:normal}
nav{display:flex;gap:2px;overflow-x:auto;scrollbar-width:none}
nav a{font:500 .9rem Oswald;letter-spacing:.06em;text-transform:uppercase;text-decoration:none;padding:7px 13px;color:var(--mute);border-radius:8px;white-space:nowrap}
nav a:hover,nav a.on{color:#fff;background:#16245a}
nav a.on{box-shadow:inset 0 -2px 0 var(--blue)}
/* Efek gerak header saat scroll bawah vs atas */
header{transition:transform .28s ease,background .28s ease,box-shadow .28s ease}
header.is-down{transform:translateY(-2px);box-shadow:0 8px 24px #0006}
header.is-up{transform:translateY(0)}

/* Animasi muncul & gerak elemen saat scroll */
[data-anim]{
  opacity:0;
  transition:opacity 1.05s cubic-bezier(.16,1,.3,1),transform 1.2s cubic-bezier(.16,1,.3,1);
  transition-delay:var(--d,0ms);
  will-change:transform,opacity
}
[data-anim="up"]{transform:translateY(56px)}
[data-anim="down"]{transform:translateY(-56px)}
[data-anim="left"]{transform:translateX(-64px)}
[data-anim="right"]{transform:translateX(64px)}

/* Saat scroll ke atas, arah meluncur terbalik secara halus */
body.scroll-up [data-anim="up"]:not(.show){transform:translateY(-48px)}
body.scroll-up [data-anim="down"]:not(.show){transform:translateY(48px)}
body.scroll-up [data-anim="left"]:not(.show){transform:translateX(54px)}
body.scroll-up [data-anim="right"]:not(.show){transform:translateX(-54px)}

[data-anim].show{
  opacity:1;
  transform:translate3d(0,0,0)
}

@media(prefers-reduced-motion:reduce){
  [data-anim]{opacity:1!important;transform:none!important;transition:none!important}
}

section{max-width:1120px;margin:auto;padding:96px 20px 0}
.head{text-align:center;margin-bottom:44px}
.head h2{font-size:clamp(2rem,5vw,3rem);color:#fff;text-shadow:0 0 26px #ffffff77}
.head h2::after{content:"";display:block;width:64px;height:4px;border-radius:4px;margin:14px auto 16px;background:linear-gradient(90deg,var(--blue),var(--cyan))}
.head p{color:var(--mute);max-width:56ch;margin:auto;font-style:italic}
.hero{min-height:calc(100vh - 60px);padding-top:40px;display:grid;place-items:center;text-align:center;position:relative}
.pill{display:inline-block;padding:7px 20px;border-radius:99px;background:linear-gradient(90deg,#6a3df0,#2f7bff);font:500 .8rem Oswald;letter-spacing:.2em;box-shadow:0 0 24px #4b5cff77}
.hero h1{font-size:clamp(2.6rem,10vw,6.8rem);margin:22px 0 6px;letter-spacing:-.01em}
.hero h1 b{display:block;background:linear-gradient(90deg,#fff3a0,#ff9ee0 50%,#7fe3ff);-webkit-background-clip:text;background-clip:text;color:transparent;filter:drop-shadow(0 0 22px #ff9ee066)}
.hero p{max-width:50ch;margin:12px auto 30px;color:var(--mute);font-style:italic;font-size:1.1rem}
.btn{display:inline-block;padding:13px 28px;border-radius:12px;text-decoration:none;font:500 1rem Oswald;letter-spacing:.08em;text-transform:uppercase;background:linear-gradient(90deg,#ff4fb8,#ff8a4f);box-shadow:0 8px 28px #ff4fb877;margin:6px}
.btn.o{background:none;border:1px solid var(--line);box-shadow:none}
.btn:hover{filter:brightness(1.15)}
.photo{background:linear-gradient(135deg,#1a2f78,#0a1233);border:1px solid var(--line);display:flex;flex-direction:column;align-items:center;justify-content:center;color:#5d73c7;font-size:.85rem;text-align:center;padding:10px}
.photo::before{content:"";width:34px;height:34px;margin-bottom:6px;border:2px solid #3b52a8;border-radius:8px;background:radial-gradient(circle at 70% 30%,#3b52a8 4px,transparent 5px)}
body{overflow-x:hidden}
.photo.has{position:relative;padding:0;overflow:hidden;display:block}
.photo.has::before{display:none}
.photo.has img{width:100%;height:100%;object-fit:cover;display:block}
.photo.has em{position:absolute;left:0;right:0;bottom:0;padding:26px 14px 10px;background:linear-gradient(transparent,#000b);color:#fff;font-style:normal;font-size:.85rem;text-align:left}
.av span{overflow:hidden}
.av img{width:100%;height:100%;object-fit:cover;display:block}
.hbg{position:absolute;top:0;bottom:0;left:calc(50% - 50vw);width:100vw;z-index:-1;opacity:.38;overflow:hidden;-webkit-mask-image:linear-gradient(#000 35%,transparent 95%);mask-image:linear-gradient(#000 35%,transparent 95%)}
.hbg img{width:100%;height:100%;object-fit:cover;object-position:center;display:block}
.about{display:grid;grid-template-columns:1.1fr 1fr;gap:36px;align-items:center}
.about .photo{aspect-ratio:4/3;border-radius:20px}
.about p{color:var(--mute);margin:0 0 14px}
.stats{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-top:22px}
.stat{background:var(--card);border:1px solid var(--line);border-radius:16px;padding:18px;text-align:center}
.stat b{display:block;font:700 2.4rem Oswald;color:#fff}
.stat small{color:var(--mute);letter-spacing:.12em;text-transform:uppercase;font-size:.72rem}
.media{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:18px}
.mc{border-radius:20px;padding:26px;min-height:190px;display:flex;flex-direction:column;justify-content:flex-end;text-decoration:none;border:1px solid #ffffff22;transition:transform .2s,box-shadow .2s}
.mc:hover{transform:translateY(-4px);box-shadow:0 14px 34px #0008}
.mc h3{font-size:1.8rem}.mc span{opacity:.85;font-size:.92rem}
.ig{background:linear-gradient(135deg,#111,#3a1450 55%,#c13584)}
.sp{background:linear-gradient(135deg,#0b3a55,#1db954 140%)}
.tt{background:linear-gradient(135deg,#050816,#0c3d4a 60%,#25f4ee)}
.tree{display:flex;flex-direction:column;align-items:center}
.n{border-radius:14px;padding:12px 22px;text-align:center;min-width:210px;border:1px solid;background:#1b2a78}
.n small{display:block;font:500 .7rem Oswald;letter-spacing:.18em;text-transform:uppercase;opacity:.8}
.n b{font-weight:700}
.n.w{border-color:#7a8cff;box-shadow:0 0 26px #5c6cff77;background:#1a2260}
.n.b{border-color:var(--cyan);box-shadow:0 0 22px #38d0ff55}
.n.g{border-color:var(--green);box-shadow:0 0 22px #2fd39a44}
.n.p{border-color:var(--pink);box-shadow:0 0 22px #e5379b55}
.st{width:2px;height:26px;background:var(--line)}
.lv{display:flex;gap:16px;flex-wrap:wrap;justify-content:center;padding-top:26px;border-top:2px solid var(--line);margin-top:0;width:min(100%,780px)}
.mem{display:grid;grid-template-columns:repeat(auto-fill,minmax(190px,1fr));gap:16px}
.m{background:var(--card);border:1px solid var(--line);border-radius:20px;padding:22px 14px;text-align:center;transition:transform .2s,border-color .2s}
.m:hover{transform:translateY(-4px);border-color:var(--blue)}
.av{width:84px;height:84px;margin:0 auto 12px;border-radius:50%;padding:3px;background:conic-gradient(var(--blue),var(--cyan),#6a3df0,var(--blue))}
.av span{width:100%;height:100%;border-radius:50%;background:var(--bg2);display:grid;place-items:center;font:700 1.5rem Oswald;color:var(--cyan)}
.m b{display:block;font-weight:500;line-height:1.3}
.m small{color:var(--cyan);font-size:.8rem}
.gal{columns:3 230px;column-gap:14px}
.gal .photo{border-radius:16px;margin:0 0 14px;break-inside:avoid;transition:transform .25s}
.gal .photo:hover{transform:scale(1.02)}
.cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:20px}
.pc{background:var(--card);border:1px solid var(--line);border-radius:20px;padding:14px 14px 22px}
.pc .photo{aspect-ratio:16/10;border-radius:14px;margin-bottom:16px}
.pc small{color:var(--cyan);font:500 .85rem Oswald;letter-spacing:.14em}
.pc h3{font-size:1.25rem;color:#fff;margin:2px 0 8px}
.pc p{margin:0;color:var(--mute);font-size:.95rem;font-style:italic}
footer{margin-top:110px;background:linear-gradient(180deg,#1b2a8f,#0f1654);border-top:1px solid var(--line)}
.ft{max-width:1120px;margin:auto;padding:52px 20px 24px;display:grid;grid-template-columns:2fr 1fr;gap:36px}
.ft p{color:var(--mute);font-style:italic;max-width:42ch}
.ft h3{font-size:1.1rem;margin-bottom:14px;padding-bottom:8px;border-bottom:2px solid var(--cyan);display:inline-block}
.ft ul{list-style:none;margin:0;padding:0}.ft li{margin:6px 0}.ft li a{color:var(--mute);text-decoration:none}.ft li a:hover{color:#fff}
.soc{display:flex;gap:10px;margin-top:16px}
.soc a{width:38px;height:38px;border-radius:50%;background:#ffffff26;display:grid;place-items:center;font:700 .8rem Oswald;text-decoration:none}
.soc a:hover{background:var(--blue)}
.cp{border-top:1px solid var(--line);text-align:center;color:var(--mute);font-size:.88rem;padding:18px 20px 26px}
@media(max-width:760px){.about,.ft{grid-template-columns:1fr}.logo span{display:none}.hero{min-height:auto;padding-top:70px}}
@media(prefers-reduced-motion:reduce){html{scroll-behavior:auto}*{transition:none!important}}
@keyframes glow{from{opacity:0;transform:translateY(16px)}to{opacity:1;transform:none}}
.hero>div{animation:glow .9s ease both}
</style>
</head>
<body>
<header><div class="bar">
<a class="logo" href="#home"><i>{{ $profile['brand_short'] }}</i><span>{{ $profile['class_name'] }}</span></a>
<nav aria-label="Menu utama">
<a href="#home" class="on">Home</a><a href="#tentang">Tentang</a><a href="#media">Media</a><a href="#struktur">Struktur</a><a href="#anggota">Anggota</a><a href="#gallery">Gallery</a><a href="#prestasi">Prestasi</a>
</nav></div></header>

<main>
<section id="home" class="hero">
@if(!empty($profile['home_image']))
<div class="hbg"><img src="{{ $profile['home_image'] }}" alt="{{ $profile['home_image_alt'] ?? '' }}"></div>
@endif
<div data-anim="up">
<span class="pill">{{ $profile['badge_label'] }}</span>
<h1>{{ $profile['welcome_prefix'] }}<b>{{ $profile['class_name'] }}</b></h1>
<p>{{ $profile['tagline'] }}</p>
<a class="btn" href="#anggota">Kenali kami</a><a class="btn o" href="#gallery">Lihat gallery</a>
</div></section>

<!-- TENTANG: foto dari kiri, teks/statistik dari kanan -->
<section id="tentang">
<div class="head" data-anim="down"><h2>{{ $profile['about_title'] }}</h2><p>{{ $profile['about_subtitle'] }}</p></div>
<div class="about">
@if(!empty($profile['about_image']))
<div class="photo has" data-anim="left"><img src="{{ $profile['about_image'] }}" alt="{{ $profile['about_image_alt'] ?? '' }}"></div>
@else
<div class="photo" data-anim="left">Foto bersama kelas</div>
@endif
<div data-anim="right">
<p>{{ $profile['about_p1'] }}</p>
<p>{{ $profile['about_p2'] }}</p>
<div class="stats">
<div class="stat"><b data-to="{{ $profile['students_count'] }}">0</b><small>Students</small></div>
<div class="stat"><b data-to="{{ $profile['boys_count'] }}">0</b><small>Boys</small></div>
<div class="stat"><b data-to="{{ $profile['girls_count'] }}">0</b><small>Girls</small></div>
</div></div></div>
</section>

<!-- MEDIA: selang-seling kiri, bawah, kanan -->
<section id="media">
<div class="head" data-anim="down"><h2>Media Sosial</h2><p>{{ $profile['media_subtitle'] }}</p></div>
<div class="media">
@php $mediaDirs = ['left', 'up', 'right']; @endphp
@foreach($profile['social_cards'] as $idx => $card)
<a class="{{ $card['class'] }}" href="{{ $card['url'] }}" data-anim="{{ $mediaDirs[$idx % 3] }}"><h3>{{ $card['title'] }}</h3><span>{{ $card['subtitle'] }}</span></a>
@endforeach
</div>
</section>

<!-- STRUKTUR: wali dari atas, ketua kiri & wakil kanan, bendahara/sekretaris dari bawah -->
<section id="struktur">
<div class="head" data-anim="down"><h2>Struktur Kelas</h2><p>Susunan pengurus kelas periode ini.</p></div>
<div class="tree">
<div class="{{ $structure['wali']['class'] }}" data-anim="down"><small>{{ $structure['wali']['role'] }}</small><b>{{ $structure['wali']['name'] }}</b></div>
<div class="st"></div>
<div class="lv" style="width:min(100%,520px)">
<div class="{{ $structure['ketua']['class'] }}" data-anim="left"><small>{{ $structure['ketua']['role'] }}</small><b>{{ $structure['ketua']['name'] }}</b></div>
<div class="{{ $structure['wakil']['class'] }}" data-anim="right"><small>{{ $structure['wakil']['role'] }}</small><b>{{ $structure['wakil']['name'] }}</b></div>
</div>
<div class="st"></div>
<div class="lv">
@foreach(['bendahara_1', 'bendahara_2', 'sekretaris'] as $pos)
<div class="{{ $structure[$pos]['class'] }}" data-anim="up"><small>{{ $structure[$pos]['role'] }}</small><b>{{ $structure[$pos]['name'] }}</b></div>
@endforeach
</div>
</div>
</section>

<!-- ANGGOTA: selang-seling kiri & kanan tiap kartu -->
<section id="anggota">
<div class="head" data-anim="down"><h2>Anggota Kelas</h2><p>Semua teman seperjuangan di kelas ini.</p></div>
<div class="mem">
@foreach($anggota as $idx => $m)
<div class="m" data-anim="{{ $idx % 2 === 0 ? 'left' : 'right' }}">
<div class="av"><span><img src="{{ $m['photo'] }}" alt="{{ $m['name'] }}"></span></div>
<b>{{ $m['name'] }}</b>
<small>{{ $m['role'] }}</small>
</div>
@endforeach
</div>
</section>

<!-- GALLERY: selang-seling kanan, kiri, atas, bawah -->
<section id="gallery">
<div class="head" data-anim="down"><h2>Gallery</h2><p>Momen spesial dan kegiatan seru kami. Setiap foto menyimpan cerita tentang kebersamaan.</p></div>
<div class="gal">
@php $galDirs = ['right', 'left', 'down', 'up']; @endphp
@foreach($gal as $idx => $g)
<div class="photo has" style="height: {{ $g['height'] }}px" data-anim="{{ $galDirs[$idx % 4] }}">
<img src="{{ $g['image'] }}" alt="{{ $g['title'] }}">
<em>{{ $g['title'] }}</em>
</div>
@endforeach
</div>
</section>

<!-- PRESTASI: selang-seling kiri, bawah, kanan -->
<section id="prestasi">
<div class="head" data-anim="down"><h2>Prestasi</h2><p>Bukti kerja keras, kerja sama, dan dedikasi kami.</p></div>
<div class="cards">
@php $presDirs = ['left', 'up', 'right']; @endphp
@foreach($pres as $idx => $p)
<div class="pc" data-anim="{{ $presDirs[$idx % 3] }}">
<div class="photo has"><img src="{{ $p['image'] }}" alt="{{ $p['title'] }}"></div>
<small>{{ $p['year'] }}</small>
<h3>{{ $p['title'] }}</h3>
<p>{{ $p['description'] }}</p>
</div>
@endforeach
</div>
</section>
</main>

<footer>
<div class="ft">
<div>
<a class="logo" href="#home"><i>{{ $profile['brand_short'] }}</i>{{ $profile['class_name'] }}</a>
<p style="margin-top:14px">{{ $profile['copyright_quote'] }}</p>
<div class="soc"><a href="{{ $profile['instagram_url'] }}" aria-label="Instagram">IG</a><a href="{{ $profile['tiktok_url'] }}" aria-label="TikTok">TT</a><a href="{{ $profile['youtube_url'] }}" aria-label="YouTube">YT</a></div>
</div>
<div><h3>Quick Link</h3>
<ul><li><a href="#home">Home</a></li><li><a href="#tentang">Tentang Kelas</a></li><li><a href="#media">Media Sosial</a></li><li><a href="#struktur">Struktur Kelas</a></li><li><a href="#anggota">Anggota</a></li><li><a href="#gallery">Gallery</a></li><li><a href="#prestasi">Prestasi</a></li></ul></div>
</div>
<div class="cp">© <span id="yr">2026</span> {{ $profile['class_name'] }}. Hak cipta dilindungi. Konten, foto, dan desain tidak boleh digunakan ulang tanpa izin. <br>Created <b>by Christian Sipayung</b></div>
</footer>

<script>
 (function(){
  var lastY = window.scrollY || 0;
  var items = document.querySelectorAll("[data-anim]");

  // Beri jeda berurutan per section agar mengalir halus
  document.querySelectorAll("main section").forEach(function(sec){
    sec.querySelectorAll("[data-anim]").forEach(function(el, i){
      el.style.setProperty("--d", Math.min(i * 90, 450) + "ms");
    });
  });

  var ioAnim = new IntersectionObserver(function(entries){
    entries.forEach(function(entry){
      if(entry.isIntersecting){
        entry.target.classList.add("show");
      } else {
        entry.target.classList.remove("show");
      }
    });
  }, { threshold: 0.15, rootMargin: "0px 0px -40px 0px" });

  items.forEach(function(el){ ioAnim.observe(el); });

  window.addEventListener("scroll", function(){
    var currY = window.scrollY || 0;
    if(Math.abs(currY - lastY) > 4){
      var goingDown = currY > lastY;
      document.body.classList.toggle("scroll-down", goingDown);
      document.body.classList.toggle("scroll-up", !goingDown);
      lastY = currY <= 0 ? 0 : currY;
    }
  }, { passive: true });
})();
document.getElementById("yr").textContent=new Date().getFullYear();
document.querySelectorAll("[data-to]").forEach(function(b){var to=+b.dataset.to,s=null;
function f(ts){if(!s)s=ts;var p=Math.min((ts-s)/1200,1);b.textContent=Math.round(to*p);if(p<1)requestAnimationFrame(f)}
new IntersectionObserver(function(en,o){if(en[0].isIntersecting){requestAnimationFrame(f);o.disconnect()}}).observe(b)});
var links=document.querySelectorAll("nav a");
var io=new IntersectionObserver(function(en){en.forEach(function(e){if(e.isIntersecting){links.forEach(function(a){a.classList.toggle("on",a.getAttribute("href")==="#"+e.target.id)})}})},{rootMargin:"-45% 0px -50% 0px"});
document.querySelectorAll("main section").forEach(function(s){io.observe(s)});
</script>
</body>
</html>