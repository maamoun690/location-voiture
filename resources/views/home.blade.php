<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ \App\Support\Param::get('seo_titre', 'Location de voitures') }}</title>
<meta name="description" content="{{ \App\Support\Param::get('seo_description', 'Louez une voiture au meilleur prix : choisissez vos dates et r&eacute;servez en ligne ou par t&eacute;l&eacute;phone.') }}">
<style>
 :root{--n:#0f2a3d;--n2:#173b54;--o:#ff6a13;--o2:#e25a0a;--ink:#1f2933;--mut:#667085;--bg:#f3f5f7;--line:#e4e7ec}
 *{box-sizing:border-box}[hidden]{display:none!important}
 html{scroll-behavior:smooth}
 body{margin:0;font-family:"Segoe UI",system-ui,Arial,sans-serif;color:var(--ink);background:var(--bg);line-height:1.5}
 a{color:inherit}.wrap{max-width:1120px;margin:0 auto;padding:0 20px}
 .btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;padding:11px 20px;border-radius:8px;border:0;font:700 15px inherit;font-family:inherit;text-decoration:none;cursor:pointer;transition:.15s}
 .b-o{background:var(--o);color:#fff}.b-o:hover{background:var(--o2)}
 .b-n{background:var(--n);color:#fff}.b-n:hover{background:var(--n2)}
 .b-g{background:#16a34a;color:#fff}.b-l{background:#fff;color:var(--n);border:2px solid var(--n)}
 header{background:var(--n);color:#fff;position:sticky;top:0;z-index:50}
 .bar{display:flex;align-items:center;justify-content:space-between;height:62px;gap:14px}
 .brand{font-weight:800;font-size:20px;text-decoration:none}.brand b{color:var(--o)}
 nav{display:flex;gap:20px;align-items:center}nav a{text-decoration:none;font-size:14px;font-weight:600;opacity:.9}nav a:hover{opacity:1}
 nav .btn{padding:8px 14px;font-size:14px}
 .hero{color:#fff;padding:54px 0 70px;background:linear-gradient(135deg,#0f2a3d,#1d4a6b) center/cover}
 .hero h1{font-size:38px;line-height:1.15;margin:0 0 8px}.hero p{margin:0 0 22px;font-size:18px;opacity:.92}
 .sbox{background:#fff;color:var(--ink);border-radius:12px;padding:16px;display:grid;grid-template-columns:1.5fr 1fr 1fr auto;gap:12px;align-items:end;box-shadow:0 12px 34px rgba(0,0,0,.28)}
 .sbox label{display:block;font-size:12px;font-weight:700;color:var(--mut);margin-bottom:4px;text-transform:uppercase}
 .sbox input,.sort select{width:100%;padding:11px;border:1px solid #cbd5e1;border-radius:8px;font:15px inherit;font-family:inherit}
 .chips{display:flex;gap:10px;flex-wrap:wrap;margin-top:16px;font-size:14px}
 .chips span{background:rgba(255,255,255,.14);padding:5px 12px;border-radius:99px}
 main{padding:34px 0 10px}
 .top{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:16px}
 .top h2{margin:0;font-size:24px}.top small{color:var(--mut)}.sort{width:200px}
 .list{display:flex;flex-direction:column;gap:14px}
 .car{background:#fff;border:1px solid var(--line);border-radius:12px;display:flex;overflow:hidden;cursor:pointer;transition:.18s}
 .car:hover,.car:focus-visible{box-shadow:0 8px 24px rgba(15,42,61,.16);outline:none;border-color:#c9d3dc}
 .car.off{opacity:.55;cursor:not-allowed}
 .ci{width:260px;flex:none;background:#e9eef2;position:relative;min-height:150px}
 .ci img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
 .ph{position:absolute;left:15%;top:50%;width:70%;transform:translateY(-50%);color:#9fb0bd}
 .cb{flex:1;padding:18px 20px;display:flex;flex-direction:column;gap:4px;justify-content:center}
 .cb h3{margin:0;font-size:20px}.tag{color:#15803d;font-weight:700;font-size:13px}.off .tag{color:#b91c1c}
 .cb a{font-size:13px;color:var(--mut)}
 .cp{width:230px;flex:none;border-left:1px solid var(--line);padding:18px;display:flex;flex-direction:column;justify-content:center;align-items:flex-end;gap:6px;text-align:right}
 .pr b{font-size:28px;color:var(--n)}.pr small{color:var(--mut)}.estl{font-size:13px;color:var(--mut)}.estl strong{color:var(--ink)}
 .empty{text-align:center;color:var(--mut);padding:30px}
 section.blk{padding:40px 0}
 .h2{font-size:24px;margin:0 0 18px}
 .tiers,.facts{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px}
 .box{background:#fff;border:1px solid var(--line);border-radius:12px;padding:20px;text-align:center}
 .box .big{font-size:34px;font-weight:800;color:var(--o)}.box p{margin:4px 0 0;color:var(--mut)}
 .tips{display:grid;grid-template-columns:1fr 1fr;gap:24px}
 .tips ul{margin:0;padding-left:18px;color:#344054}.tips li{margin-bottom:8px}
 details{background:#fff;border:1px solid var(--line);border-radius:10px;padding:14px 16px;margin-bottom:10px}
 summary{font-weight:700;cursor:pointer}details p{margin:8px 0 0;color:#475467}
 .contact{background:var(--n);color:#fff;text-align:center;padding:44px 0}
 .contact h2{margin:0 0 6px}.contact .tel{display:block;font-size:30px;font-weight:800;margin:8px 0 18px;text-decoration:none}
 .contact .row{display:flex;gap:12px;justify-content:center;flex-wrap:wrap}
 footer{background:#0b2030;color:#98a8b6;padding:30px 0 20px;font-size:14px}
 .fc{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:20px}.fc h4{color:#fff;margin:0 0 8px}.fc a{display:block;text-decoration:none;margin-bottom:5px}.fc a:hover{color:#fff}
 .copy{text-align:center;margin-top:20px;border-top:1px solid #1d3a50;padding-top:14px}
 .toast{position:fixed;top:72px;left:50%;transform:translateX(-50%);z-index:90;background:#16a34a;color:#fff;padding:13px 22px;border-radius:10px;box-shadow:0 10px 30px rgba(0,0,0,.25);max-width:92vw;font-weight:600}
 dialog{border:0;border-radius:14px;padding:0;width:min(560px,94vw);max-height:92vh;overflow:auto;box-shadow:0 24px 70px rgba(0,0,0,.4)}
 dialog::backdrop{background:rgba(15,42,61,.7)}
 .mi{height:190px;background:#e9eef2;position:relative}.mi img{width:100%;height:100%;object-fit:cover;display:block}.mi .ph{width:60%;left:20%}
 .mx{position:absolute;top:10px;right:10px;width:36px;height:36px;border-radius:50%;border:0;background:rgba(15,42,61,.75);color:#fff;font-size:22px;cursor:pointer}
 .mb{padding:18px 22px 22px}.mb h3{margin:0;font-size:22px}.mp{margin:2px 0 10px;color:var(--mut)}.mp strong{color:var(--n);font-size:20px}
 .mb label{display:block;margin-top:10px;font-weight:700;font-size:14px}
 .mb input,.mb textarea{width:100%;padding:10px;margin-top:4px;border:1px solid #cbd5e1;border-radius:8px;font:15px inherit;font-family:inherit}
 .est{margin-top:12px;padding:12px;background:#f1f5f9;border-radius:8px;font-size:14px;line-height:1.7}.est .tot{display:block;font-size:23px;font-weight:800;color:var(--n)}
 .err{background:#fee2e2;color:#991b1b;padding:10px 14px;border-radius:8px;margin:8px 0;font-size:14px}
 .hp{position:absolute;left:-9999px;opacity:0}.alts{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:10px}.note{font-size:12px;color:var(--mut);text-align:center;margin:10px 0 0}
 .cal{margin-top:6px;border:1px solid #cbd5e1;border-radius:10px;padding:10px;user-select:none}
 .cal-h{display:flex;align-items:center;justify-content:space-between;margin-bottom:6px}
 .cal-h button{width:34px;height:34px;border:0;border-radius:8px;background:#f1f5f9;font-size:20px;cursor:pointer}.cal-h button:disabled{opacity:.35;cursor:default}
 .cw,.cg{display:grid;grid-template-columns:repeat(7,1fr);gap:3px;text-align:center}.cw span{font-size:12px;color:var(--mut);font-weight:700;padding:4px 0}
 .day{border:0;background:#fff;border-radius:8px;height:36px;font:14px inherit;font-family:inherit;cursor:pointer}
 .day:hover:not(:disabled){background:#ffe8d9}.day.past{color:#cbd5e1;cursor:default}
 .day.busy{background:#fee2e2;color:#b91c1c;text-decoration:line-through;cursor:not-allowed}
 .day.mid{background:#ffe8d9}.day.sel,.day.sel:hover{background:var(--o);color:#fff;font-weight:700}
 .leg{display:flex;gap:14px;justify-content:center;font-size:12px;color:var(--mut);margin-top:8px;flex-wrap:wrap}
 .leg i{display:inline-block;width:12px;height:12px;border-radius:3px;margin-right:4px;vertical-align:-1px}
 .csum{margin:8px 0 0;font-size:14px;font-weight:600;color:var(--n);text-align:center}
 .mbar{display:none}
 @media(max-width:860px){.sbox{grid-template-columns:1fr 1fr}.sbox .f1,.sbox .btn{grid-column:1/-1}.tips{grid-template-columns:1fr}nav a.lk{display:none}.hero h1{font-size:30px}}
 @media(max-width:700px){.car{flex-direction:column}.ci{width:100%;min-height:180px}.cp{width:100%;border-left:0;border-top:1px solid var(--line);align-items:stretch;text-align:left}
  body{padding-bottom:64px}.mbar{display:grid;grid-template-columns:1fr 1fr;gap:8px;position:fixed;left:0;right:0;bottom:0;z-index:60;background:#fff;padding:10px;border-top:1px solid var(--line)}}
 /*EASYRENT*/
 :root{--o:#d46a0a;--o2:#b85a07}
 .hero{position:relative;text-align:center;min-height:560px;padding:90px 0 150px;display:flex;align-items:center}
 .hero .wrap{width:100%}.hero h1{font-size:50px;max-width:820px;margin:0 auto 12px}.hero p{max-width:620px;margin:0 auto 24px}
 .hero .cta{font-size:17px;padding:14px 38px}.hero .chips{display:none}
 .hero .sbox{position:absolute;left:50%;bottom:-70px;transform:translateX(-50%);width:min(940px,92vw);text-align:left}
 main{padding-top:120px}
 @media(max-width:860px){.hero{min-height:0;padding:50px 0 34px}.hero h1{font-size:30px}.hero .sbox{position:relative;left:0;bottom:0;transform:none;margin:24px auto 0;width:100%}main{padding-top:26px}}
 .specs{font-size:13px;color:var(--mut)}
 .etat{display:inline-block;padding:2px 10px;border-radius:99px;font-size:12px;font-weight:700}
 .e-excellent{background:#dcfce7;color:#166534}.e-tres_bon{background:#d1fae5;color:#065f46}.e-bon{background:#dbeafe;color:#1e40af}.e-correct{background:#fef3c7;color:#92400e}
 .tag.now{color:#b45309}
 details.fiche{margin:6px 0 12px;padding:0;border:1px solid var(--line);border-radius:10px}.fiche summary{padding:10px 14px;cursor:pointer;font-weight:700}
 .fg{display:grid;grid-template-columns:1fr 1fr;gap:8px 14px;padding:0 14px 10px}.fg small{display:block;color:var(--mut);font-size:12px}.fg b{font-size:14px}
 .chs{display:flex;flex-wrap:wrap;gap:6px;padding:0 14px}.chs span{background:#f1f5f9;border-radius:99px;padding:3px 10px;font-size:13px}
 .etatl,.ot,.desc{padding:0 14px;margin:8px 0}.ot{font-weight:700;font-size:14px}.desc{color:#475467;font-size:14px;padding-bottom:12px}
 /*VERT*/
 :root{--n:#0b3d2e;--n2:#14573f;--o:#16a34a;--o2:#15803d}
 body{font-size:15px}
 header{background:rgba(11,61,46,.97);backdrop-filter:blur(8px)}
 .brand{font-size:18px}.brand b{color:#4ade80}
 .btn{font-size:14px;padding:10px 18px;border-radius:10px}
 .b-o{background:linear-gradient(135deg,#22c55e,#15803d);box-shadow:0 6px 16px rgba(21,128,61,.28)}.b-o:hover{background:linear-gradient(135deg,#16a34a,#166534);transform:translateY(-1px)}
 .hero{background-image:linear-gradient(135deg,#0b3d2e,#15803d)}
 .hero h1{font-size:40px;letter-spacing:-.5px}.hero p{font-size:16px}.hero .cta{font-size:15px;padding:12px 32px}
 .sbox{border-radius:18px;box-shadow:0 18px 44px rgba(0,0,0,.28)}.sbox label{font-size:11px}.sbox input,.sort select{font-size:14px}
 .top h2,.h2{font-size:22px}.h2::after{content:"";display:block;width:44px;height:4px;border-radius:4px;background:var(--o);margin-top:6px}
 .car{border-radius:18px;box-shadow:0 2px 10px rgba(16,24,40,.06)}.car:hover,.car:focus-visible{transform:translateY(-3px);box-shadow:0 14px 32px rgba(11,61,46,.18)}
 .ci img{transition:transform .4s}.car:hover .ci img{transform:scale(1.05)}
 .cb h3{font-size:18px}.pr b{font-size:24px;color:var(--n)}.tag{font-size:12px}
 .box{border-radius:18px;box-shadow:0 2px 10px rgba(16,24,40,.05)}.box .big{font-size:30px}
 details{border-radius:12px}summary{font-size:14px}
 .contact{background:linear-gradient(135deg,#0b3d2e,#15803d)}.contact h2{font-size:26px}.contact .tel{font-size:26px}
 footer{background:#071f17;color:#9db5a9}.fc a{color:#9db5a9}.copy{border-top-color:#14573f}
 .day:hover:not(:disabled),.day.mid{background:#dcfce7}.etat{font-size:11px}
 dialog{border-radius:18px}.mb h3{font-size:20px}.mp strong{font-size:18px}
 @media(max-width:860px){.hero h1{font-size:28px}.top h2,.h2{font-size:20px}}
 /*SVGI*/
 .si{width:1.1em;height:1.1em;vertical-align:-.17em;flex:none}
 .btn .si{width:1.05em;height:1.05em}
 /*GRID*/
 body{font-size:14px}
 .bar{height:54px}.brand{font-size:17px}nav a{font-size:13px}nav .btn{padding:7px 12px;font-size:13px}
 .btn{font-size:13px;padding:8px 14px;border-radius:9px}
 .list{display:grid;grid-template-columns:repeat(auto-fill,minmax(205px,1fr));gap:14px}
 .car{flex-direction:column;border-radius:14px}
 .ci{width:100%;height:136px;min-height:0}.ph{width:62%;left:19%}
 .etl{position:absolute;top:8px;left:8px;font-size:10px;padding:2px 8px;box-shadow:0 1px 4px rgba(0,0,0,.15)}
 .cb{padding:10px 12px 0;gap:2px}.cb h3{font-size:14.5px;line-height:1.25}
 .sub{margin:0;font-size:12px;color:var(--mut)}
 .ics{display:flex;gap:12px;font-size:12px;font-weight:600;margin:3px 0;flex-wrap:wrap}
 .ics span{display:inline-flex;align-items:center;gap:3px}.ic{width:13px;height:13px;color:#475467}
 .tag{font-size:11px}.estl{font-size:11px;color:var(--mut);min-height:0}
 .cp{width:auto;border:0;padding:6px 12px 12px;flex-direction:row;align-items:center;justify-content:space-between;text-align:left;gap:8px}
 .pr b{font-size:18px}.pr small{font-size:11px}.car .btn{padding:7px 12px;font-size:12px}
 main{padding:24px 0 0}.top h2,.h2{font-size:19px}.top small{font-size:12px}.sort{width:170px}.sort select{padding:8px;font-size:13px}
 section.blk{padding:26px 0}.box{padding:14px;border-radius:14px}.box .big{font-size:24px}.box p{font-size:13px}
 .tips ul,details p,.fc{font-size:13px}summary{font-size:13px}details{padding:11px 14px}
 .contact{padding:30px 0}.contact h2{font-size:21px}.contact .tel{font-size:22px;margin:6px 0 14px}
 footer{font-size:12px;padding:22px 0 14px}
 dialog{border-radius:16px}.mi{height:150px}.mb{padding:14px 18px 18px}.mb h3{font-size:18px}.mp{font-size:13px}.mp strong{font-size:16px}
 .mb label{font-size:12.5px;margin-top:8px}.mb input,.mb textarea{padding:8px 10px;font-size:13.5px}.est{font-size:12.5px}.est .tot{font-size:19px}
 .day{height:31px;font-size:12.5px}.cal-h button{width:30px;height:30px}
 .sbox input,.sort select{font-size:13px;padding:9px}.sbox label{font-size:10.5px}
 @media(min-width:861px){
  .hero{min-height:360px;padding:44px 0 96px;border-radius:0 0 30px 30px}
  .hero h1{font-size:32px;margin:0 auto 8px;text-shadow:0 2px 14px rgba(0,0,0,.35)}.hero p{font-size:15px;margin-bottom:18px}.hero .cta{font-size:14px;padding:10px 26px}
  .hero .sbox{bottom:-46px;padding:12px;gap:10px;border-radius:16px;box-shadow:0 14px 34px rgba(0,0,0,.25)}
  main{padding-top:84px}
 }
 @media(max-width:860px){.hero{border-radius:0 0 22px 22px;padding:34px 0 24px}.hero h1{font-size:24px}.hero p{font-size:14px}.hero .cta{font-size:14px;padding:10px 24px}}
 @media(max-width:700px){
  .list{grid-template-columns:repeat(2,1fr);gap:10px}.ci{height:100px}
  .cb{padding:8px 9px 0}.cb h3{font-size:13px}.sub,.ics{font-size:11px}
  .cp{flex-direction:column;align-items:stretch;padding:6px 9px 10px;gap:6px}.pr b{font-size:16px}.car .btn{width:100%}
 }
 @media(max-width:380px){.list{grid-template-columns:1fr}}
 /*LOGO*/
 .brand img{height:38px;width:auto;display:block;background:#fff;border-radius:10px;padding:3px 10px}
 @media(max-width:700px){.brand img{height:32px}}
</style>
@php $cs = \App\Support\Param::get('couleur') ? \App\Support\Param::couleurs() : null; @endphp
@if($cs)<style>/*PARAM*/:root{--o:{{ $cs[0] }};--o2:{{ $cs[1] }};--n:{{ $cs[2] }};--n2:{{ $cs[3] }}}header,footer{background:{{ $cs[2] }}}.b-o{background:linear-gradient(135deg,{{ $cs[0] }},{{ $cs[1] }})}.hero,.contact{background-image:linear-gradient(135deg,{{ $cs[2] }},{{ $cs[1] }})}.contact{background-color:{{ $cs[2] }}}</style>@endif
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Fraunces:opsz,wght@9..144,500;9..144,600&display=swap" rel="stylesheet">
<style>
 /*DESIGN*/
 :root{--paper:#f5f1e8;--card:#fffdf8;--ink:#1b2a24;--mut:#6c7066;--ln:#e2dac7}
 body{background:var(--paper);color:var(--ink);font-family:"DM Sans",system-ui,sans-serif;font-size:15px}
 h1,h2,h3,.brand,.pr b,.box .big,.contact .tel,.step::before{font-family:Fraunces,Georgia,serif}
 .btn{border-radius:6px;box-shadow:none!important;transform:none!important;filter:none!important;font-weight:600;letter-spacing:.01em}
 .b-o{background:var(--n);color:#fff}.b-o:hover{background:var(--n2)}
 header{background:var(--paper);color:var(--ink);border-bottom:1px solid var(--ln);backdrop-filter:none}
 .brand{color:var(--ink);font-weight:600;font-size:20px}.brand b{color:var(--o)}
 .brand img{background:none;padding:0;border-radius:0;height:36px}
 nav a{color:var(--ink);opacity:.8}nav .btn{color:#fff;opacity:1}
 .hero{text-align:left;background-color:var(--n);background-image:none;background-size:cover;background-position:center;color:#fff;min-height:0;display:block;padding:40px 0 30px;border-radius:0}
 .hero h1{font-size:32px;line-height:1.1;font-weight:600;letter-spacing:-.6px;max-width:620px;margin:0 0 12px;text-shadow:none}
 .hero p{font-size:15px;max-width:500px;margin:0 0 20px;color:#e8efe9}
 .hero .cta,.hero .chips{display:none}
 .sbox{background:var(--card);border:1px solid var(--ln);border-radius:8px;box-shadow:none;padding:14px;gap:12px}
 .sbox label{color:var(--mut);letter-spacing:.06em}.sbox input{border:1px solid var(--ln);border-radius:6px;background:#fff}
 .top h2,.h2{font-size:26px;font-weight:600;letter-spacing:-.4px}.h2::after{display:none}
 .list{gap:18px;grid-template-columns:repeat(auto-fill,minmax(230px,1fr))}
 .car{background:var(--card);border:1px solid var(--ln);border-radius:8px;box-shadow:none}
 .car:hover,.car:focus-visible{transform:none;box-shadow:none;border-color:var(--n)}
 .ci{height:auto;aspect-ratio:4/3;background:#e8e1cf}
 .cb h3{font-size:18px;font-weight:600}.pr b{font-size:24px;color:var(--ink);font-weight:600}
 .car .btn{padding:7px 14px}
 section.blk{padding:52px 0}.alt{background:#efe9db}
 section.blk:has(.facts){display:none}
 .box{background:none;border:0;border-top:2px solid var(--ink);border-radius:0;box-shadow:none;text-align:left;padding:12px 0 0}
 .box .big{color:var(--ink);font-size:38px;font-weight:600}.box p{color:var(--mut)}
 .step{text-align:left;padding:0 18px 0 0}
 .step::before{width:auto;height:auto;border-radius:0;background:none;color:var(--ink);font-size:40px;font-weight:600;justify-content:flex-start;margin:0 0 4px}
 details{background:none;border:0;border-top:1px solid var(--ln);border-radius:0;padding:14px 0;margin:0}
 details:last-child{border-bottom:1px solid var(--ln)}
 .contact{background:var(--n);background-image:none;text-align:left;padding:46px 0}
 .contact .row{justify-content:flex-start}.contact .tel{font-size:34px;font-weight:600}
 footer{background:var(--paper);color:var(--mut);border-top:1px solid var(--ln)}
 .fc h4{color:var(--ink)}.fc a{color:var(--mut)}.fc a:hover{color:var(--ink)}.copy{border-top-color:var(--ln)}
 dialog{border-radius:10px}.day.sel,.day.sel:hover{background:var(--n)}.day:hover:not(:disabled),.day.mid{background:#e7efe9}
 @media(min-width:861px){
  .hero{padding:64px 0 108px}.hero h1{font-size:46px;letter-spacing:-.8px}.hero p{font-size:16px}
  .hero .sbox{position:absolute;left:50%;bottom:-38px;transform:translateX(-50%);width:min(1080px,calc(100% - 40px));margin:0}
  main{padding-top:84px}
 }
</style>
</head>
<body>
<svg width="0" height="0" style="position:absolute" aria-hidden="true"><symbol id="car" viewBox="0 0 400 160"><path fill="currentColor" d="M20 112 L42 82 Q62 50 112 48 L250 48 Q302 52 332 82 L376 94 Q390 98 390 112 L390 124 L20 124 Z"/><path fill="#dbe7f0" d="M92 82 L122 58 L202 58 L202 82 Z M212 82 L212 58 L254 58 L290 82 Z"/><circle cx="102" cy="126" r="23" fill="#0f172a"/><circle cx="318" cy="126" r="23" fill="#0f172a"/></symbol></svg>
@php
 $tel = preg_replace('/[^\d+]/', '', $telephone);
 $bg = $voitures->first(fn ($v) => $v->photo_url);
 $nb = $voitures->count();
@endphp
@if(session('demande_ok'))<div class="toast" id="toast">{{ session('demande_ok') }}</div>@endif

<svg width="0" height="0" style="position:absolute" aria-hidden="true"><symbol id="i-ph" viewBox="0 0 24 24"><path fill="currentColor" d="M6.6 10.8c1.4 2.8 3.8 5.2 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1C10.6 21 3 13.4 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1z"/></symbol><symbol id="i-ck" viewBox="0 0 24 24"><path fill="currentColor" d="M9 16.2 4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4z"/></symbol><symbol id="i-sn" viewBox="0 0 24 24"><path fill="currentColor" d="M22 11h-4.17l3.24-3.24-1.41-1.42L15 11h-2V9l4.66-4.66-1.42-1.41L13 6.17V2h-2v4.17L7.76 2.93 6.34 4.34 11 9v2H9L4.34 6.34 2.93 7.76 6.17 11H2v2h4.17l-3.24 3.24 1.41 1.42L9 13h2v2l-4.66 4.66 1.42 1.41L11 17.83V22h2v-4.17l3.24 3.24 1.42-1.41L13 15v-2h2l4.66 4.66 1.41-1.42L17.83 13H22z"/></symbol><symbol id="i-wa" viewBox="0 0 24 24"><path fill="currentColor" d="M20 2H4a2 2 0 0 0-2 2v18l4-4h14a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2zM7 9h10v2H7zm0 4h7v2H7z"/></symbol></svg>
<svg width="0" height="0" style="position:absolute" aria-hidden="true"><symbol id="i-u" viewBox="0 0 24 24"><circle cx="12" cy="7" r="4" fill="currentColor"/><path fill="currentColor" d="M4 21c0-4.4 3.6-8 8-8s8 3.6 8 8z"/></symbol><symbol id="i-b" viewBox="0 0 24 24"><path fill="currentColor" d="M8 4h8v3h3a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2h3zm2 1.5V7h4V5.5z"/></symbol><symbol id="i-d" viewBox="0 0 24 24"><path fill="currentColor" d="M5 3h10l4 5v13H5zm2 2v14h10V9.2L14 5z"/></symbol></svg>
<header><div class="wrap bar">
 <a class="brand" href="{{ route('home') }}">@if($logo = \App\Support\Logo::url())<img src="{{ $logo }}" alt="LocationAuto TN">@else {!! ($nm = \App\Support\Param::get('nom')) ? e($nm) : 'Location<b>Auto</b>' !!}@endif</a>
 <nav><a class="lk" href="#voitures">Voitures</a><a class="lk" href="#remises">Remises</a><a class="lk" href="#conseils">Conseils</a><a class="lk" href="#contact">Contact</a>
  @auth<a class="lk" href="{{ route('reservations.index') }}">Admin</a>@endauth
  <a class="btn b-o" href="tel:{{ $tel }}"><svg class="si"><use href="#i-ph"/></svg> {{ $telephone }}</a></nav>
</div></header>

<div class="hero" @if($banniere ?? ($bg ? $bg->photo_url : null)) style="background-image:linear-gradient(rgba(6,40,28,.72),rgba(6,40,28,.72)),url('{{ $banniere ?? $bg->photo_url }}')" @endif>
 <div class="wrap">
  <h1>{!! ($t1 = \App\Support\Param::get('titre_banniere')) ? e($t1) : 'Une voiture pour vos dates, au prix affich&eacute;.' !!}</h1>
  <p>{!! ($t2 = \App\Support\Param::get('sous_titre')) ? e($t2) : 'Indiquez vos dates : le total s&rsquo;affiche tout de suite. Nous vous rappelons pour confirmer.' !!}</p>
  <a class="btn b-o cta" href="#voitures">R&eacute;server maintenant</a>
  <div class="sbox">
   <div class="f1"><label for="q">Marque ou mod&egrave;le</label><input id="q" type="search" placeholder="Ex : Renault, Clio..."></div>
   <div><label for="s1">Du</label><input id="s1" type="date"></div>
   <div><label for="s2">Au</label><input id="s2" type="date"></div>
   <button class="btn b-o" id="go" type="button">Rechercher</button>
  </div>
  <div class="chips"><span><svg class="si"><use href="#i-ck"/></svg> Prix clairs</span><span><svg class="si"><use href="#i-ck"/></svg> Jusqu'&agrave; -{{ $paliers ? max($paliers) : 0 }} % sur les longues locations</span><span><svg class="si"><use href="#i-ck"/></svg> Confirmation par t&eacute;l&eacute;phone</span></div>
 </div>
</div>

<main id="voitures"><div class="wrap">
 <div class="top"><div><h2>Voitures disponibles</h2><small id="info"></small></div>
  <div class="sort"><select id="sort" aria-label="Trier"><option value="asc">Prix croissant</option><option value="desc">Prix d&eacute;croissant</option></select></div></div>
 @if($nb === 0)
  <p class="empty">Aucune voiture disponible pour le moment. Appelez-nous.</p>
 @else
 <div class="list" id="list">
  @foreach($voitures as $v)
  <article class="car" tabindex="0" data-id="{{ $v->id }}" data-nom="{{ $v->marque }} {{ $v->modele }}" data-prix="{{ $v->prix_par_jour }}" data-photo="{{ $v->photo_url }}" data-fiche="{{ json_encode($v->fiche(), JSON_UNESCAPED_UNICODE) }}">
   @php $f = $v->fiche(); $sub = array_filter([$v->carburant, $v->boite, $v->annee]); @endphp
   <div class="ci">@if($v->photo_url)<img src="{{ $v->photo_url }}" alt="{{ $v->marque }} {{ $v->modele }}" loading="lazy">@else<svg class="ph" viewBox="0 0 400 160"><use href="#car"/></svg>@endif
    @if($f['etat'])<span class="etat etl e-{{ $f['etat_cle'] }}">{{ $f['etat'] }}</span>@endif</div>
   <div class="cb">
    <h3>{{ $v->marque }} {{ $v->modele }}</h3>
    <p class="sub">{!! $sub ? implode(' &middot; ', array_map('e', $sub)) : '&nbsp;' !!}</p>
    <div class="ics">
     @if($v->places)<span><svg class="ic"><use href="#i-u"/></svg>{{ $v->places }}</span>@endif
     @if($v->bagages !== null)<span><svg class="ic"><use href="#i-b"/></svg>{{ $v->bagages }}</span>@endif
     @if($v->portes)<span><svg class="ic"><use href="#i-d"/></svg>{{ $v->portes }}</span>@endif
     @if($v->climatisation)<span>&#10052; Clim</span>@endif
    </div>
    <span class="tag">Disponible</span>
    <div class="estl"></div>
   </div>
   <div class="cp"><div class="pr"><b>{{ number_format($v->prix_par_jour, 0, ',', ' ') }}</b> <small>DT / jour</small></div><button type="button" class="btn b-o rb">R&eacute;server</button></div>
  </article>
  @endforeach
 </div>
 @endif
</div></main>

<section class="blk" id="remises"><div class="wrap">
 <h2 class="h2">Remises sur les longues locations</h2>
 <div class="tiers">@foreach(array_reverse($paliers, true) as $j => $t)<div class="box"><div class="big">-{{ $t }} %</div><p>&agrave; partir de {{ $j }} jours</p></div>@endforeach</div>
</div></section>

<section class="blk" style="padding-top:0"><div class="wrap">
 <h2 class="h2">Bon &agrave; savoir</h2>
 <div class="facts">
  <div class="box"><div class="big">{{ $nb }}</div><p>voiture(s) disponible(s)</p></div>
  @if($nb)<div class="box"><div class="big">{{ number_format($voitures->min('prix_par_jour'), 0, ',', ' ') }} DT</div><p>prix le plus bas par jour</p></div>
  <div class="box"><div class="big">{{ number_format($voitures->avg('prix_par_jour'), 0, ',', ' ') }} DT</div><p>prix moyen par jour</p></div>@endif
 </div>
</div></section>

<section class="blk" id="conseils" style="padding-top:0"><div class="wrap tips">
 <div><h2 class="h2">Conseils pour bien louer</h2><ul>
  <li>R&eacute;servez t&ocirc;t pour les p&eacute;riodes de vacances.</li>
  <li>Pr&eacute;voyez votre permis de conduire et une pi&egrave;ce d'identit&eacute;.</li>
  <li>V&eacute;rifiez l'&eacute;tat du v&eacute;hicule avant le d&eacute;part.</li>
  <li>Attachez toujours votre ceinture et respectez les limitations de vitesse.</li>
  <li>&Eacute;vitez de rouler de nuit hors des grands axes.</li></ul></div>
 <div><h2 class="h2">Questions fr&eacute;quentes</h2>
  <details><summary>Comment r&eacute;server ?</summary><p>Cliquez sur une voiture, choisissez vos dates dans le calendrier et envoyez votre demande. Vous pouvez aussi nous appeler ou nous &eacute;crire sur WhatsApp.</p></details>
  <details><summary>Comment le prix est-il calcul&eacute; ?</summary><p>Le prix par jour multipli&eacute; par le nombre de jours (jour de d&eacute;but et de fin inclus), avec la remise correspondant &agrave; la dur&eacute;e.</p></details>
  <details><summary>Quand ma r&eacute;servation est-elle confirm&eacute;e ?</summary><p>Apr&egrave;s votre demande, nous vous rappelons pour confirmer la disponibilit&eacute; et les d&eacute;tails. Aucun paiement en ligne.</p></details>
  <details><summary>Pourquoi certaines dates sont-elles rouges ?</summary><p>Ces jours sont d&eacute;j&agrave; r&eacute;serv&eacute;s par un autre client pour cette voiture.</p></details></div>
</div></section>

<section class="contact" id="contact"><div class="wrap">
 <h2>Nous joindre</h2><a class="tel" href="tel:{{ $tel }}">{{ $telephone }}</a>
 <div class="row"><a class="btn b-o" href="tel:{{ $tel }}"><svg class="si"><use href="#i-ph"/></svg> Appeler</a><a class="btn b-g" href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener"><svg class="si"><use href="#i-wa"/></svg> WhatsApp</a></div>
</div></section>

<footer><div class="wrap">
 <div class="fc"><div><h4>{{ \App\Support\Param::get('nom', 'LocationAuto') }}</h4>Location de voitures, r&eacute;servation simple et prix clairs.</div>
  <div><h4>Navigation</h4><a href="#voitures">Voitures</a><a href="#remises">Remises</a><a href="#conseils">Conseils</a></div>
  <div><h4>Contact</h4>
  @if($em = \App\Support\Param::get('email'))<a href="mailto:{{ $em }}">{{ $em }}</a>@endif
  @if($ad = \App\Support\Param::get('adresse'))<span style="display:block;margin-bottom:5px">{{ $ad }}</span>@endif
  @if($hr = \App\Support\Param::get('horaires'))<span style="display:block;margin-bottom:5px">{{ $hr }}</span>@endif<a href="tel:{{ $tel }}">{{ $telephone }}</a><a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener"><svg class="si"><use href="#i-wa"/></svg> WhatsApp</a>@foreach(['facebook' => 'Facebook', 'instagram' => 'Instagram', 'tiktok' => 'TikTok'] as $sk => $sl)@if($su = \App\Support\Param::get($sk))<a href="{{ $su }}" target="_blank" rel="noopener">{{ $sl }}</a>@endif @endforeach
@guest<a href="{{ route('login') }}">Connexion admin</a>@endguest</div></div>
 <div class="copy">&copy; {{ date('Y') }} {{ \App\Support\Param::get('nom', 'LocationAuto') }}</div>
</div></footer>
<div class="mbar"><a class="btn b-o" href="tel:{{ $tel }}"><svg class="si"><use href="#i-ph"/></svg> Appeler</a><a class="btn b-g" href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener"><svg class="si"><use href="#i-wa"/></svg> WhatsApp</a></div>

<dialog id="resa">
 <div class="mi"><img id="mPhoto" alt="" hidden><svg id="mPh" class="ph" viewBox="0 0 400 160" hidden><use href="#car"/></svg><button type="button" class="mx" id="mClose" aria-label="Fermer">&times;</button></div>
 <div class="mb">
  <h3 id="mTitle"></h3><p class="mp"><strong id="mPrice"></strong> DT / jour</p>
  <details class="fiche" id="mDet" open><summary>Fiche technique et &eacute;tat du v&eacute;hicule</summary><div id="mFiche"></div></details>
  @if($errors->any())<div class="err">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
  <form method="POST" action="{{ route('reserver') }}">@csrf
   <input type="hidden" name="voiture_id" id="mId" value="{{ old('voiture_id') }}">
   <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
   <label for="nom">Votre nom</label><input type="text" id="nom" name="nom" value="{{ old('nom') }}" required>
   <label for="tel">Votre t&eacute;l&eacute;phone</label><input type="tel" id="tel" name="telephone" value="{{ old('telephone') }}" placeholder="Ex : 20 123 456" required>
   <label for="cin">Votre num&eacute;ro de CIN (ou passeport)</label><input type="text" id="cin" name="cin" value="{{ old('cin') }}" maxlength="20" required>
   <label>Choisissez vos dates</label>
   <input type="hidden" id="d1" name="date_debut" value="{{ old('date_debut') }}"><input type="hidden" id="d2" name="date_fin" value="{{ old('date_fin') }}">
   <div class="cal"><div class="cal-h"><button type="button" id="cPrev" aria-label="Mois pr&eacute;c&eacute;dent">&lsaquo;</button><strong id="cTitle"></strong><button type="button" id="cNext" aria-label="Mois suivant">&rsaquo;</button></div>
    <div class="cw"><span>L</span><span>M</span><span>M</span><span>J</span><span>V</span><span>S</span><span>D</span></div><div class="cg" id="cGrid"></div>
    <div class="leg"><span><i style="background:#fff;border:1px solid #cbd5e1"></i>Libre</span><span><i style="background:#fee2e2"></i>D&eacute;j&agrave; r&eacute;serv&eacute;</span><span><i style="background:var(--o)"></i>Votre choix</span></div></div>
   <p class="csum" id="cSum"></p>
   <label for="msg">Message (facultatif)</label><textarea id="msg" name="message" rows="2" maxlength="500">{{ old('message') }}</textarea>
   <div class="est" id="est">Choisissez vos dates pour voir le prix.</div>
   <div style="margin-top:12px"><button class="btn b-o" style="width:100%">Envoyer ma demande de r&eacute;servation</button></div>
   <div class="alts"><a class="btn b-l" href="tel:{{ $tel }}"><svg class="si"><use href="#i-ph"/></svg> Appeler</a><a class="btn b-g" id="mWa" href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener"><svg class="si"><use href="#i-wa"/></svg> WhatsApp</a></div>
   <p class="note">Aucun paiement en ligne. Nous vous rappelons pour confirmer.</p>
  </form>
 </div>
</dialog>

<script>
 const $ = id => document.getElementById(id);
 const PAL = Object.entries(@json($paliers)).map(([s, t]) => [+s, +t]).sort((a, b) => b[0] - a[0]);
 const WA = @json($whatsapp), BOOKED = @json($occupees ?? []);
 const MOIS = ['Janvier','F\u00e9vrier','Mars','Avril','Mai','Juin','Juillet','Ao\u00fbt','Septembre','Octobre','Novembre','D\u00e9cembre'];
 const p2 = n => String(n).padStart(2, '0'), ymd = (y, m, d) => y + '-' + p2(m + 1) + '-' + p2(d);
 const t0 = new Date(), TODAY = ymd(t0.getFullYear(), t0.getMonth(), t0.getDate());
 const taux = j => { for (const [s, t] of PAL) if (j >= s) return t; return 0; };
 const fmt = n => n.toLocaleString('fr-FR', {minimumFractionDigits: 2, maximumFractionDigits: 2});
 const fr = v => v.split('-').reverse().join('/');
 const nbj = (a, b) => Math.round((new Date(b) - new Date(a)) / 864e5) + 1;
 const rangeBusy = (id, a, b) => (BOOKED[id] || []).some(r => a <= r[1] && b >= r[0]);
 const busyOn = (id, d) => (BOOKED[id] || []).some(r => d >= r[0] && d <= r[1]);
 const dlg = $('resa'), d1 = $('d1'), d2 = $('d2'), s1 = $('s1'), s2 = $('s2'), est = $('est');
 const cards = [...document.querySelectorAll('.car')];
 let cur = null, vy = 0, vm = 0;
 s1.min = TODAY; s2.min = TODAY;

 function statutCar(id) {
  const r = (BOOKED[id] || []).slice().sort((a, b) => a[0] < b[0] ? -1 : 1);
  const cur = r.find(x => TODAY >= x[0] && TODAY <= x[1]);
  if (cur) return {t: 'Lou\u00e9e jusqu\u2019au ' + fr(cur[1]), now: true};
  const nx = r.find(x => x[0] > TODAY);
  return {t: nx ? 'Libre aujourd\u2019hui (prochaine location le ' + fr(nx[0]) + ')' : 'Disponible', now: false};
 }
 function renderFiche(c) {
  let f = {}; try { f = JSON.parse(c.dataset.fiche || '{}'); } catch (e) {}
  const box = $('mFiche'); box.textContent = '';
  const mk = (t, cl, txt) => { const e = document.createElement(t); if (cl) e.className = cl; if (txt !== undefined) e.textContent = txt; return e; };
  if (f.etat) { const p = mk('p', 'etatl'); p.append('\u00c9tat g\u00e9n\u00e9ral : ', mk('span', 'etat e-' + f.etat_cle, f.etat)); box.append(p); }
  const lignes = Object.entries(f.lignes || {});
  if (lignes.length) { const g = mk('div', 'fg'); lignes.forEach(([k, v]) => { const d = mk('div'); d.append(mk('small', '', k), mk('b', '', String(v))); g.append(d); }); box.append(g); }
  if ((f.options || []).length) { box.append(mk('p', 'ot', '\u00c9quipements')); const w = mk('div', 'chs'); f.options.forEach(o => w.append(mk('span', '', o))); box.append(w); }
  if (f.description) box.append(mk('p', 'desc', f.description));
  $('mDet').hidden = !box.childNodes.length;
 }
 function price(prix, j) { const t = taux(j), b = j * prix; return {t, b, tot: b * (1 - t / 100)}; }
 function apply() {
  const q = $('q').value.trim().toLowerCase(), a = s1.value, b = s2.value, ok = a && b && nbj(a, b) >= 1, asc = $('sort').value === 'asc';
  let shown = 0, free = 0;
  cards.map(c => ({c, p: +c.dataset.prix})).sort((x, y) => asc ? x.p - y.p : y.p - x.p).forEach((o, i) => {
   const c = o.c, match = !q || c.dataset.nom.toLowerCase().includes(q), isFree = !ok || !rangeBusy(c.dataset.id, a, b);
   c.hidden = !match; c.classList.toggle('off', !isFree); c.style.order = i + (isFree ? 0 : 1000);
   const tg = c.querySelector('.tag'), sc = statutCar(c.dataset.id);
   tg.textContent = isFree ? sc.t : 'Indisponible sur ces dates'; tg.classList.toggle('now', !isFree || sc.now);
   c.querySelector('.rb').disabled = !isFree;
   const e = c.querySelector('.estl');
   if (ok && isFree) { const r = price(o.p, nbj(a, b)); e.innerHTML = '<strong>' + fmt(r.tot) + ' DT</strong> pour ' + nbj(a, b) + ' jour(s)' + (r.t ? ' (-' + r.t + ' %)' : ''); } else e.innerHTML = '';
   if (match) { shown++; if (isFree) free++; }
  });
  $('info').textContent = ok ? free + ' voiture(s) libre(s) du ' + fr(a) + ' au ' + fr(b) : shown + ' voiture(s)';
 }
 s1.addEventListener('change', () => { if (s2.value && s2.value < s1.value) s2.value = s1.value; s2.min = s1.value || TODAY; apply(); });
 s2.addEventListener('change', apply); $('q').addEventListener('input', apply); $('sort').addEventListener('change', apply); $('go').addEventListener('click', () => { apply(); $('voitures').scrollIntoView(); });

 function sum(m) {
  $('cSum').textContent = m || (d1.value && d2.value ? 'Du ' + fr(d1.value) + ' au ' + fr(d2.value) : d1.value ? 'D\u00e9but : ' + fr(d1.value) + '. Cliquez sur la date de fin.' : 'Cliquez sur la date de d\u00e9but, puis sur la date de fin.');
 }
 function calc() {
  let m = 'Bonjour, je souhaite reserver : ' + (cur ? cur.nom : '');
  if (d1.value && d2.value) m += ' du ' + fr(d1.value) + ' au ' + fr(d2.value);
  $('mWa').href = 'https://wa.me/' + WA + '?text=' + encodeURIComponent(m + '.');
  if (!cur || !d1.value || !d2.value) { est.innerHTML = 'Choisissez vos dates pour voir le prix.'; return; }
  const j = nbj(d1.value, d2.value), r = price(cur.prix, j);
  est.innerHTML = 'Dur&eacute;e : <strong>' + j + ' jour(s)</strong><br>Prix sans remise : ' + fmt(r.b) + ' DT<br>' +
   (r.t ? 'Remise : <strong style="color:#16a34a">-' + r.t + ' %</strong><br>' : 'Remise : aucune<br>') + '<span class="tot">Total : ' + fmt(r.tot) + ' DT</span>';
 }
 function render() {
  $('cTitle').textContent = MOIS[vm] + ' ' + vy;
  const lead = (new Date(vy, vm, 1).getDay() + 6) % 7, n = new Date(vy, vm + 1, 0).getDate();
  let h = '<span></span>'.repeat(lead);
  for (let d = 1; d <= n; d++) {
   const s = ymd(vy, vm, d), past = s < TODAY, b = busyOn(cur.id, s);
   let c = 'day' + (b ? ' busy' : past ? ' past' : '') + (s === d1.value || s === d2.value ? ' sel' : '') + (d1.value && d2.value && s > d1.value && s < d2.value ? ' mid' : '');
   h += '<button type="button" class="' + c + '" data-d="' + s + '"' + (b || past ? ' disabled' : '') + '>' + d + '</button>';
  }
  $('cGrid').innerHTML = h;
  $('cPrev').disabled = vy * 12 + vm <= t0.getFullYear() * 12 + t0.getMonth();
 }
 function calInit() {
  if (d1.value && d1.value < TODAY) { d1.value = ''; d2.value = ''; }
  if (d1.value && d2.value && rangeBusy(cur.id, d1.value, d2.value)) { d1.value = ''; d2.value = ''; }
  const b = d1.value ? d1.value.split('-').map(Number) : null;
  vy = b ? b[0] : t0.getFullYear(); vm = b ? b[1] - 1 : t0.getMonth();
  render(); sum(); calc();
 }
 $('cGrid').addEventListener('click', e => {
  const b = e.target.closest('button.day'); if (!b || b.disabled) return;
  const s = b.dataset.d;
  if (!d1.value || d2.value || s < d1.value) { d1.value = s; d2.value = ''; render(); sum(); calc(); return; }
  if (rangeBusy(cur.id, d1.value, s)) { d1.value = s; d2.value = ''; render(); sum('Cette p\u00e9riode contient des dates d\u00e9j\u00e0 r\u00e9serv\u00e9es. Choisissez un autre d\u00e9but.'); calc(); return; }
  d2.value = s; render(); sum(); calc();
 });
 $('cPrev').addEventListener('click', () => { if (--vm < 0) { vm = 11; vy--; } render(); });
 $('cNext').addEventListener('click', () => { if (++vm > 11) { vm = 0; vy++; } render(); });
 dlg.querySelector('form').addEventListener('submit', e => { if (!d1.value || !d2.value) { e.preventDefault(); sum('Veuillez choisir la date de d\u00e9but et la date de fin.'); } });

 function openCar(c) {
  if (c.classList.contains('off')) return;
  cur = {id: c.dataset.id, nom: c.dataset.nom, prix: parseFloat(c.dataset.prix), photo: c.dataset.photo};
  $('mId').value = cur.id; $('mTitle').textContent = cur.nom; $('mPrice').textContent = cur.prix.toLocaleString('fr-FR');
  const im = $('mPhoto'), ph = $('mPh');
  if (cur.photo) { im.src = cur.photo; im.alt = cur.nom; im.hidden = false; ph.hidden = true; } else { im.hidden = true; ph.hidden = false; }
  if (!d1.value && s1.value && s2.value && !rangeBusy(cur.id, s1.value, s2.value)) { d1.value = s1.value; d2.value = s2.value; }
  renderFiche(c); calInit(); if (!dlg.open) dlg.showModal();
 }
 cards.forEach(c => { c.addEventListener('click', e => { if (!e.target.closest('a')) openCar(c); }); c.addEventListener('keydown', e => { if (e.key === 'Enter') openCar(c); }); });
 $('mClose').addEventListener('click', () => dlg.close());
 dlg.addEventListener('click', e => { if (e.target === dlg) dlg.close(); });
 const toast = $('toast'); if (toast) setTimeout(() => toast.remove(), 8000);
 apply();
</script>
@if($errors->any() && old('voiture_id'))
<script>(function () { const c = document.querySelector('.car[data-id="{{ old('voiture_id') }}"]'); if (c) openCar(c); })();</script>
@endif
</body>
</html>