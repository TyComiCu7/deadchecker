<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="#07040a">
<title>DEAD CHECKER</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap');
:root{--purple:#b65cff;--purple-bright:#df9eff;--red:#ff1e38}
*{box-sizing:border-box}
body{
  margin:0;min-height:100vh;padding:22px;color:#f9f2ff;
  background:
    radial-gradient(ellipse at 22% 0%,#260942 0%,transparent 52%),
    radial-gradient(ellipse at 78% 100%,#36060d 0%,transparent 54%),
    linear-gradient(180deg,#07040a,#020202);
  font-family:'Press Start 2P',monospace;display:grid;place-items:center;
}
body:before{content:"";position:fixed;inset:0;pointer-events:none;opacity:.13;background:repeating-linear-gradient(0deg,transparent 0 3px,#ffffff12 4px)}

.gate-overlay{position:fixed;inset:0;z-index:50;padding:20px;
  background:
    radial-gradient(ellipse at 25% 15%,#2b084a 0%,transparent 55%),
    radial-gradient(ellipse at 75% 85%,#3d060e 0%,transparent 55%),
    rgba(3,2,5,.96);
  display:grid;place-items:center;}
.gate-overlay.hidden{display:none;}
.gate-box{width:min(520px,100%);padding:clamp(20px,4vw,32px);border:1.5px solid #9b42f5;border-radius:12px;
  background:linear-gradient(145deg,#12091be8,#080407f2);
  box-shadow:-8px -6px 32px #b65cff30,8px 6px 36px #ff1e3833,inset 0 0 24px #b65cff18;text-align:center;}
.gate-title{margin:0 0 10px;font-size:clamp(13px,2.8vw,18px);line-height:1.7;
  background:linear-gradient(90deg,var(--purple),#ff7be5,var(--red));
  -webkit-background-clip:text;background-clip:text;color:transparent;
  filter:drop-shadow(0 0 10px #b65cff77);animation:tinyPixelHop .62s steps(2,end) infinite;}
.gate-sub{margin:0 0 18px;color:#dfb4ff;font-size:9px;line-height:1.75;letter-spacing:1px;animation:tinyPixelHop .72s steps(2,end) infinite;}
.key-input{width:100%;padding:13px 14px;border-radius:8px;border:1.5px solid #8a38d6;background:#07040a;color:#f9e8ff;
  font-family:'Press Start 2P',monospace;font-size:10px;line-height:1.6;outline:none;text-align:center;letter-spacing:1px;margin-bottom:10px;}
.key-input::placeholder{color:#8f68ad;}
.key-input:focus{border-color:#d28cff;box-shadow:0 0 16px #b65cff55;}
.gate-actions{display:grid;grid-template-columns:1fr auto;gap:10px;}
.gate-btn{padding:13px 14px;border-radius:8px;border:1.5px solid #b65cff;background:#140921;color:#f3d8ff;
  font-family:'Press Start 2P',monospace;font-size:10px;line-height:1.5;cursor:pointer;text-shadow:0 0 8px #b65cff88;
  animation:tinyPixelHop .65s steps(2,end) infinite;}
.gate-btn:hover{filter:brightness(1.22);}
.gate-btn.lock-btn{border-color:#d41e35;color:#ff8594;text-shadow:0 0 8px #ff1e3888;}
.gate-msg{min-height:24px;margin:14px 0 0;font-size:9px;line-height:1.7;color:#ff5b6e;text-shadow:0 0 8px #ff1e3877;}
.gate-msg.ok{color:#d99cff;text-shadow:0 0 8px #b65cff88;}

@keyframes tinyPixelHop{0%,100%{transform:translateY(0)}50%{transform:translateY(-3px)}}
@keyframes blink{to{opacity:.2}}
@keyframes pixelJump{0%,100%{transform:translateY(0)}50%{transform:translateY(-5px)}}

.panel{width:min(900px,100%);padding:clamp(18px,4vw,38px);border:1.5px solid #8a38d6;border-radius:12px;
  background:linear-gradient(145deg,#100817ee,#080407f5);
  box-shadow:-8px -6px 32px #b65cff2b,8px 6px 36px #ff1e3830,inset 0 0 24px #b65cff16,inset 0 0 28px #ff1e3814;
  position:relative;overflow:visible;}

.blood-edge{position:absolute;left:0;right:0;pointer-events:none;z-index:5;overflow:visible;}
.blood-edge.top{top:-2px;height:48px;}
.blood-edge.bottom{bottom:-46px;height:48px;}
.blood-svg{width:100%;height:100%;display:block;filter:drop-shadow(0 2px 7px #ff1e38bb);}
@keyframes streamFlow{0%,100%{transform:scaleY(1)}50%{transform:scaleY(1.18)}}
@keyframes dropFallTop{0%{transform:translateY(0px) scale(1);opacity:1}75%{transform:translateY(16px) scale(1.08);opacity:1}100%{transform:translateY(22px) scale(.65);opacity:0}}
@keyframes dropFallBottom{0%{transform:translateY(0px) scale(1);opacity:1}75%{transform:translateY(15px) scale(1.08);opacity:1}100%{transform:translateY(21px) scale(.65);opacity:0}}
.stream-anim{transform-origin:top center;animation:streamFlow 2.6s ease-in-out infinite;}
.stream-anim.s2{animation-delay:.7s}.stream-anim.s3{animation-delay:1.4s}.stream-anim.s4{animation-delay:2.1s}
.ping-top{animation:dropFallTop 1.75s linear infinite;}
.ping-top.p2{animation-delay:.42s}.ping-top.p3{animation-delay:.88s}.ping-top.p4{animation-delay:1.32s}
.ping-bottom{animation:dropFallBottom 1.85s linear infinite;}
.ping-bottom.p2{animation-delay:.5s}.ping-bottom.p3{animation-delay:1.05s}.ping-bottom.p4{animation-delay:1.5s}

.topline{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;
  color:#e2b8ff;font-size:10px;letter-spacing:1.5px;text-shadow:0 0 8px #b65cff77, 0 2px 0 #1d0833;}
.topline > span{animation:tinyPixelHop .7s steps(2,end) infinite;}
.topline > span:last-child{color:#ff7a8a;text-shadow:0 0 8px #ff1e3866, 0 2px 0 #260409;animation-delay:.25s;}
.mini-lock-btn{background:#140921;color:#e5b8ff;border:1px solid #9b42f5;border-radius:5px;padding:6px 9px;
  font-family:'Press Start 2P',monospace;font-size:8px;cursor:pointer;}
.mini-lock-btn:hover{filter:brightness(1.25);}
.dot-neon{display:inline-block;width:7px;height:7px;border-radius:50%;background:var(--purple);
  box-shadow:0 0 10px var(--purple),0 0 16px var(--red);margin-right:7px}

.title-wrap{position:relative;margin:24px 0 10px;padding-top:46px;overflow:hidden;}
.pixel-stage{position:absolute;top:0;left:0;right:0;height:44px;pointer-events:none;z-index:2;}
.bunny-runner{position:absolute;bottom:2px;left:-44px;width:32px;height:26px;animation:bunnyLoop 8s linear infinite;}
.bunny-sprite{width:100%;height:100%;image-rendering:pixelated;animation:bunnyHop .3s steps(2,end) infinite;}
.splat-sprite{position:absolute;bottom:0;left:calc(50% - 22px);width:44px;height:14px;image-rendering:pixelated;opacity:0;animation:splatLoop 8s steps(1,end) infinite;}
.hammer-arm{position:absolute;top:-4px;left:calc(50% - 14px);width:48px;height:46px;transform-origin:85% 20%;opacity:0;animation:hammerLoop 8s linear infinite;}
.hammer-sprite{width:100%;height:100%;image-rendering:pixelated;}
@keyframes bunnyLoop{0%{left:-44px;opacity:1}33%{left:calc(50% - 16px);opacity:1}33.5%{left:calc(50% - 16px);opacity:0}99%{left:calc(50% - 16px);opacity:0}100%{left:-44px;opacity:1}}
@keyframes bunnyHop{0%,100%{transform:translateY(0)}50%{transform:translateY(-5px)}}
@keyframes hammerLoop{0%,21%{opacity:0;transform:rotate(38deg) translateY(-14px)}23%{opacity:1;transform:rotate(42deg) translateY(-10px)}30%{opacity:1;transform:rotate(52deg) translateY(-12px)}33.5%{opacity:1;transform:rotate(-24deg) translateY(8px)}38%{opacity:1;transform:rotate(-24deg) translateY(8px)}44%{opacity:0;transform:rotate(32deg) translateY(-16px)}100%{opacity:0;transform:rotate(38deg) translateY(-14px)}}
@keyframes splatLoop{0%,33%{opacity:0}33.5%,96%{opacity:1}97%,100%{opacity:0}}

h1{margin:0;text-align:center;font-family:'Press Start 2P',monospace;font-size:clamp(15px,3.8vw,29px);line-height:1.75;
  background:linear-gradient(90deg,var(--purple) 0%,#e6a8ff 38%,#ff3d54 68%,var(--red) 100%);
  -webkit-background-clip:text;background-clip:text;color:transparent;
  filter:drop-shadow(0 0 12px #b65cff88) drop-shadow(0 0 12px #ff1e3855) drop-shadow(0 3px 0 #4d0812);
  animation:tinyPixelHop .62s steps(2,end) infinite;}
.subtitle{text-align:center;color:#e8c4ff;font-size:10px;letter-spacing:3px;margin-top:10px;margin-bottom:14px;
  text-shadow:0 0 10px #b65cff77, 0 2px 0 #1f0936;animation:tinyPixelHop .72s steps(2,end) infinite;animation-delay:.15s;}
.pixel-tag{text-align:center;font-family:'Press Start 2P',monospace;font-size:clamp(9px,1.9vw,12px);line-height:1.75;letter-spacing:1px;margin-bottom:20px;
  background:linear-gradient(90deg,var(--purple),#ff7be5,var(--red));
  -webkit-background-clip:text;background-clip:text;color:transparent;
  filter:drop-shadow(0 0 8px #b65cff77) drop-shadow(0 2px 0 #1b0b24);animation:tinyPixelHop .6s steps(2,end) infinite;animation-delay:.25s;}

.tabs{display:flex;gap:10px;margin-bottom:20px;justify-content:center;flex-wrap:wrap;}
.tab-btn{background:#0c0712;color:#8f68ad;border:1.5px solid #3c2254;border-radius:6px;padding:10px 20px;font-family:'Press Start 2P',monospace;font-size:10px;cursor:pointer;transition:.2s;}
.tab-btn.active{background:#140921;color:#e3b8ff;border-color:var(--purple);box-shadow:0 0 12px #b65cff44;}
.tab-content{display:none;}
.tab-content.active{display:block;}

.rule{height:1px;background:linear-gradient(90deg,transparent,var(--purple),var(--red),transparent);margin:22px 0;opacity:.85;}

.paste-box{position:relative;border:1.5px solid #b65cff99;background:#0c0712;border-radius:9px;padding:16px;
  box-shadow:inset 0 0 22px #b65cff1f, 0 0 20px #ff1e3824;}
.section-title{display:flex;align-items:center;gap:10px;color:#e3b8ff;font-size:12px;line-height:1.6;letter-spacing:1.5px;margin-bottom:12px;
  text-shadow:0 0 10px #b65cff77, 0 2px 0 #1d0833;animation:tinyPixelHop .68s steps(2,end) infinite;}
.purple-light{width:11px;height:11px;flex:0 0 11px;border-radius:50%;background:var(--purple);
  box-shadow:0 0 8px var(--purple),0 0 17px var(--red);animation:blink .9s steps(2,start) infinite}

.textarea-wrap{position:relative;border-radius:6px;overflow:hidden;}
textarea{display:block;width:100%;min-height:112px;resize:vertical;background:#07040a;border:1.5px solid #7633b8;border-radius:6px;
  padding:13px 13px 34px;color:#f2dcff;font-family:'Press Start 2P',monospace;font-size:10px;line-height:1.75;outline:none;text-shadow:0 0 6px #b65cff44;}
textarea::placeholder{color:#9c75ba;animation:tinyPixelHop .75s steps(2,end) infinite;}
textarea:focus{border-color:var(--purple);box-shadow:0 0 14px #b65cff55}

.chucky-scene{position:absolute;left:4px;right:4px;bottom:3px;height:24px;pointer-events:none;overflow:hidden;}
.chucky-track{position:absolute;bottom:1px;left:-68px;display:flex;align-items:flex-end;gap:14px;animation:chuckyChase 7s linear infinite;}
.mini-sprite{height:18px;image-rendering:pixelated;animation:miniRun .24s steps(2,end) infinite;}
.mini-sprite.chucky{width:18px;}
.mini-sprite.victim{width:14px;animation-delay:.12s;}
@keyframes chuckyChase{0%{left:-64px;transform:scaleX(1)}48%{left:calc(100% + 10px);transform:scaleX(1)}50%{left:calc(100% + 10px);transform:scaleX(-1)}98%{left:-64px;transform:scaleX(-1)}100%{left:-64px;transform:scaleX(1)}}
@keyframes miniRun{0%,100%{transform:translateY(0)}50%{transform:translateY(-3px)}}

.hint{color:#ddb5fa;font-size:9px;line-height:1.75;margin:10px 0 0;text-shadow:0 0 8px #b65cff55, 0 2px 0 #1b0730;animation:tinyPixelHop .72s steps(2,end) infinite;animation-delay:.2s;}

.control-keys{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-top:18px;}
.key-btn{width:100%;padding:13px 10px;border-radius:8px;background:#0c0712;font-family:'Press Start 2P',monospace;font-size:10px;line-height:1.6;
  letter-spacing:1px;cursor:pointer;outline:none;animation:tinyPixelHop .65s steps(2,end) infinite;}
.key-btn.pause-key{color:#ff7a8a;border:1.5px solid #d41e35;box-shadow:0 0 16px #ff1e382e, inset 0 0 12px #ff1e3818;text-shadow:0 0 8px #ff1e3888, 0 2px 0 #2b050a;}
.key-btn.start-key{color:#e2b0ff;border:1.5px solid #b65cff;box-shadow:0 0 16px #b65cff38, inset 0 0 12px #b65cff1c;text-shadow:0 0 8px #b65cff99, 0 2px 0 #21093b;animation-delay:.15s;}
.key-btn.clear-key{color:#f9e8ff;border:1.5px solid #9e47f5;box-shadow:0 0 16px #b65cff29, 0 0 14px #ff1e3824, inset 0 0 12px #b65cff16;text-shadow:0 0 8px #b65cff77, 0 2px 0 #1b050a;animation-delay:.3s;}
.key-btn:hover{filter:brightness(1.22);}
.key-btn:active{transform:translateY(2px);}

.api-area{margin-top:18px}
.api-grid{display:grid;grid-template-columns:1fr;gap:12px}
.api-slot{border:1.5px solid #7534b8;background:#0c0712;border-radius:8px;padding:12px;box-shadow:inset 0 0 14px #b65cff19, 0 0 12px #ff1e3818;}
.api-slot label{display:block;color:#e2b8ff;font-size:10px;line-height:1.6;letter-spacing:1px;margin-bottom:8px;text-shadow:0 0 8px #b65cff77, 0 2px 0 #1d0833;animation:tinyPixelHop .66s steps(2,end) infinite;}
select{width:100%;background:#130b1c;color:#f0d6ff;border:1.5px solid #8a3ed6;border-radius:5px;padding:11px;
  font-family:'Press Start 2P',monospace;font-size:9px;line-height:1.6;text-shadow:0 0 6px #b65cff55;animation:tinyPixelHop .74s steps(2,end) infinite;animation-delay:.18s;}

.status-grid,.lists{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.status{border:1.5px solid #292929;background:#0c0810;border-radius:9px;padding:17px 12px;text-align:center;}
.status.approved{border-color:#a84cf5;box-shadow:0 0 20px #b65cff33}
.status.rejected{border-color:#d41e35;box-shadow:0 0 20px #ff1e3830}
.light{display:block;width:11px;height:11px;border-radius:50%;margin:0 auto 10px;animation:blink 1.1s steps(2,start) infinite}
.approved .light{background:var(--purple);box-shadow:0 0 8px var(--purple),0 0 20px #b65cffcc}
.rejected .light{background:var(--red);box-shadow:0 0 8px var(--red),0 0 20px #ff1e38cc;animation-delay:.2s}
.status-label{display:inline-block;font-size:12px;line-height:1.6;letter-spacing:1.5px;animation:tinyPixelHop .64s steps(2,end) infinite;}
.approved .status-label{color:#d99cff;text-shadow:0 0 10px #b65cff99, 0 2px 0 #23093d;}
.rejected .status-label{color:#ff4d62;text-shadow:0 0 10px #ff1e3888, 0 2px 0 #33050b;animation-delay:.2s;}
.count{display:block;font-size:20px;line-height:1.5;margin-top:10px;color:#ffffff;text-shadow:0 0 10px #b65cff66, 0 3px 0 #181818;animation:tinyPixelHop .7s steps(2,end) infinite;animation-delay:.1s;}

.lists{margin-top:14px}
.list-box{border:1.5px solid #3c2254;background:#0b070f;border-radius:9px;overflow:hidden;min-height:170px}
.list-box:first-child{border-color:#9b42f5;box-shadow:0 0 18px #b65cff26}
.list-box:last-child{border-color:#c21b30;box-shadow:0 0 18px #ff1e3824}
.list-head{padding:12px 14px;background:#120b1a;border-bottom:1.5px solid #351d4a;font-size:10px;line-height:1.6;letter-spacing:1px;animation:tinyPixelHop .68s steps(2,end) infinite;}
.list-head.purple{color:#d899ff;text-shadow:0 0 10px #b65cff88, 0 2px 0 #21083b;}
.list-head.red{color:#ff475c;text-shadow:0 0 10px #ff1e3877, 0 2px 0 #2b050a;animation-delay:.22s;}
ul{list-style:none;margin:0;padding:8px 13px;max-height:230px;overflow:auto}
li{padding:9px 4px;border-bottom:1px solid #241533;color:#edd6ff;font-size:10px;line-height:1.7;overflow-wrap:anywhere}
.empty{font-family:'Press Start 2P',monospace;font-size:9px;line-height:1.65;color:#e2adff;
  text-shadow:0 0 10px #b65cff99, 0 0 14px #ff1e3888, 0 2px 0 #1b050a;text-align:center;padding:22px 6px;border-bottom:none;animation:pixelJump .62s steps(2,end) infinite;}

.tag-scene{margin-top:18px;height:32px;position:relative;overflow:hidden;border-top:1.5px dashed #7a36bd;}
.tag-track{position:absolute;bottom:3px;left:-70px;display:flex;align-items:flex-end;gap:16px;animation:tagChase 8s linear infinite;}
.kid{width:16px;height:20px;image-rendering:pixelated;animation:kidStep .28s steps(2,end) infinite;}
.kid.boy{animation-delay:.14s;}
@keyframes tagChase{0%{left:-64px;transform:scaleX(1)}48%{left:calc(100% + 10px);transform:scaleX(1)}50%{left:calc(100% + 10px);transform:scaleX(-1)}98%{left:-64px;transform:scaleX(-1)}100%{left:-64px;transform:scaleX(1)}}
@keyframes kidStep{0%,100%{transform:translateY(0)}50%{transform:translateY(-3px)}}

.admin-area{margin-top:6px}
.admin-form{display:grid;grid-template-columns:1fr 1fr auto;gap:10px;align-items:start}
.admin-form .key-input{margin-bottom:0}
.loading{opacity:0.5;pointer-events:none}

.gen-row-2{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:12px;}
.gen-row-2 .key-input{margin-bottom:0;}
.cvv-toggle{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:12px;}
.cvv-opt-btn{padding:11px 10px;border-radius:8px;border:1.5px solid #3c2254;background:#07040a;color:#8f68ad;
  font-family:'Press Start 2P',monospace;font-size:9px;line-height:1.5;cursor:pointer;}
.cvv-opt-btn.active{border-color:#b65cff;background:#140921;color:#f3d8ff;box-shadow:0 0 12px #b65cff44;}

@media(max-width:620px){.status-grid,.lists,.api-grid,.control-keys,.gate-actions,.admin-form,.gen-row-2,.cvv-toggle{grid-template-columns:1fr}.topline{font-size:8px}}
</style>
</head>
<body>
<div class="gate-overlay" id="keyGate" role="dialog" aria-modal="true">
  <div class="gate-box">
    <h2 class="gate-title" id="gateTitle">ACESSO POR KEY</h2>
    <p class="gate-sub">DIGITE SUA KEY E SENHA PARA LIBERAR O PAINEL</p>
    <input type="text" class="key-input" id="keyInput" placeholder="KEY" autocomplete="off">
    <input type="password" class="key-input" id="keyPass" placeholder="SENHA" autocomplete="off">
    <div class="gate-actions">
      <button type="button" class="gate-btn" id="btnUnlock">ENTRAR</button>
      <button type="button" class="gate-btn lock-btn" id="btnResetKey">SAIR</button>
    </div>
    <p class="gate-msg" id="gateMsg"></p>
  </div>
</div>

<main class="panel">
  <div class="blood-edge top" aria-hidden="true">
    <svg class="blood-svg" viewBox="0 0 900 48" preserveAspectRatio="none">
      <defs>
        <linearGradient id="bloodGrad" x1="0" y1="0" x2="0" y2="1">
          <stop offset="0%" stop-color="#8a0412"/>
          <stop offset="55%" stop-color="#d90b24"/>
          <stop offset="100%" stop-color="#ff1e38"/>
        </linearGradient>
      </defs>
      <path fill="url(#bloodGrad)" d="M0,0 L900,0 L900,6 C875,6 868,14 862,14 C856,14 850,5 832,5 C812,5 808,22 802,22 C796,22 792,6 765,6 C735,6 728,12 710,12 C692,12 686,4 655,4 C630,4 624,26 618,26 C612,26 607,6 580,6 C550,6 544,15 526,15 C508,15 502,5 470,5 C446,5 442,30 436,30 C430,30 426,6 398,6 C366,6 360,13 340,13 C320,13 314,5 282,5 C258,5 253,24 247,24 C241,24 236,6 206,6 C176,6 168,14 148,14 C128,14 122,5 94,5 C74,5 69,20 63,20 C57,20 52,6 24,6 C10,6 4,4 0,4 Z"/>
      <path class="stream-anim" d="M245,20 C244,26 245,30 247,30 C249,30 250,26 249,20 Z" fill="#ff1e38"/>
      <path class="stream-anim s2" d="M434,25 C433,31 434,35 436,35 C438,35 439,31 438,25 Z" fill="#ff1e38"/>
      <path class="stream-anim s3" d="M616,22 C615,28 616,32 618,32 C620,32 621,28 620,22 Z" fill="#ff1e38"/>
      <path class="stream-anim s4" d="M800,19 C799,24 800,28 802,28 C804,28 805,24 804,19 Z" fill="#ff1e38"/>
      <circle class="ping-top" cx="247" cy="27" r="3" fill="#ff1e38"/>
      <circle class="ping-top p2" cx="436" cy="30" r="3.4" fill="#ff1e38"/>
      <circle class="ping-top p3" cx="618" cy="28" r="2.9" fill="#ff1e38"/>
      <circle class="ping-top p4" cx="802" cy="25" r="2.7" fill="#ff1e38"/>
    </svg>
  </div>

  <div class="topline">
    <span><i class="dot-neon"></i>PAINEL VISUAL</span>
    <span><button type="button" class="mini-lock-btn" id="btnLockPanel">BLOQUEAR</button> <span id="userLabel">001</span></span>
  </div>

  <div class="title-wrap">
    <div class="pixel-stage" aria-hidden="true">
      <div class="bunny-runner">
        <svg class="bunny-sprite" viewBox="0 0 16 14" shape-rendering="crispEdges">
          <rect x="7" y="0" width="2" height="5" fill="#f4f4f6"/>
          <rect x="10" y="1" width="2" height="4" fill="#d9d9e0"/>
          <rect x="8" y="1" width="1" height="3" fill="#ff8fb1"/>
          <rect x="7" y="5" width="6" height="4" fill="#ffffff"/>
          <rect x="11" y="6" width="1" height="1" fill="#ff1e38"/>
          <rect x="13" y="7" width="1" height="1" fill="#ff8fb1"/>
          <rect x="3" y="7" width="7" height="4" fill="#ffffff"/>
          <rect x="1" y="8" width="2" height="2" fill="#e5e5ec"/>
          <rect x="3" y="11" width="2" height="2" fill="#d9d9e0"/>
          <rect x="9" y="11" width="3" height="2" fill="#ffffff"/>
        </svg>
      </div>

      <svg class="splat-sprite" viewBox="0 0 22 7" shape-rendering="crispEdges">
        <rect x="3" y="4" width="16" height="2" fill="#990911"/>
        <rect x="1" y="5" width="20" height="2" fill="#e0111e"/>
        <rect x="5" y="3" width="12" height="2" fill="#ff1e38"/>
        <rect x="8" y="2" width="6" height="1" fill="#ff4d63"/>
        <rect x="2" y="3" width="2" height="1" fill="#ff1e38"/>
        <rect x="18" y="3" width="2" height="1" fill="#e0111e"/>
        <rect x="6" y="1" width="1" height="1" fill="#ff1e38"/>
        <rect x="14" y="1" width="1" height="1" fill="#ff1e38"/>
        <rect x="10" y="0" width="2" height="1" fill="#ff4d63"/>
      </svg>

      <div class="hammer-arm">
        <svg class="hammer-sprite" viewBox="0 0 24 22" shape-rendering="crispEdges">
          <rect x="1" y="6" width="9" height="6" fill="#6b7280"/>
          <rect x="2" y="7" width="7" height="2" fill="#9ca3af"/>
          <rect x="0" y="7" width="1" height="4" fill="#4b5563"/>
          <rect x="10" y="7" width="1" height="4" fill="#4b5563"/>
          <rect x="10" y="8" width="11" height="2" fill="#92400e"/>
          <rect x="10" y="9" width="11" height="1" fill="#78350f"/>
          <rect x="16" y="6" width="5" height="6" fill="#f1c29b"/>
          <rect x="17" y="7" width="3" height="1" fill="#d99b6c"/>
          <rect x="17" y="9" width="3" height="1" fill="#d99b6c"/>
          <rect x="21" y="6" width="3" height="6" fill="#27272a"/>
        </svg>
      </div>
    </div>
    <h1>DEAD CHECKER</h1>
  </div>

  <div class="subtitle">STATUS ON-LINE</div>
  <div class="pixel-tag">@TyComicu7</div>

  <div class="rule"></div>

  <div class="tabs">
    <button class="tab-btn active" id="tabCheckBtn">CHECKER</button>
    <button class="tab-btn" id="tabGenBtn">GERADOR BIN</button>
    <button class="tab-btn" id="tabAdminBtn" style="display:none;">GERENCIAR KEYS</button>
  </div>

  <div class="tab-content active" id="contentCheck">
    <section class="paste-box">
      <div class="section-title"><span class="purple-light"></span>COLE SUA LISTA</div>
      <div class="textarea-wrap">
        <textarea id="demoList" placeholder="Cole aqui os itens de teste, um por linha..."></textarea>
        <div class="chucky-scene" aria-hidden="true">
          <div class="chucky-track">
            <svg class="mini-sprite chucky" viewBox="0 0 12 12" shape-rendering="crispEdges">
              <rect x="2" y="0" width="5" height="1" fill="#ff2a44"/>
              <rect x="1" y="1" width="6" height="2" fill="#d9162e"/>
              <rect x="2" y="2" width="4" height="3" fill="#ffd2a6"/>
              <rect x="5" y="3" width="1" height="1" fill="#2563eb"/>
              <rect x="2" y="5" width="4" height="1" fill="#ef4444"/>
              <rect x="2" y="6" width="4" height="3" fill="#2563eb"/>
              <rect x="3" y="6" width="1" height="1" fill="#b65cff"/>
              <rect x="6" y="5" width="2" height="1" fill="#ffd2a6"/>
              <rect x="8" y="4" width="1" height="2" fill="#78350f"/>
              <rect x="9" y="4" width="3" height="1" fill="#e5e7eb"/>
              <rect x="9" y="5" width="2" height="1" fill="#9ca3af"/>
              <rect x="1" y="9" width="2" height="2" fill="#dc2626"/>
              <rect x="5" y="9" width="2" height="2" fill="#dc2626"/>
            </svg>

            <svg class="mini-sprite victim" viewBox="0 0 10 12" shape-rendering="crispEdges">
              <rect x="2" y="0" width="5" height="2" fill="#b65cff"/>
              <rect x="1" y="2" width="2" height="3" fill="#8b3dff"/>
              <rect x="3" y="1" width="4" height="3" fill="#ffd2a6"/>
              <rect x="6" y="2" width="1" height="1" fill="#111"/>
              <rect x="3" y="4" width="4" height="3" fill="#a855f7"/>
              <rect x="2" y="7" width="6" height="2" fill="#c084fc"/>
              <rect x="3" y="9" width="1" height="3" fill="#ffd2a6"/>
              <rect x="6" y="9" width="1" height="3" fill="#ffd2a6"/>
            </svg>
          </div>
        </div>
      </div>
      <p class="hint">Área para colar sua lista de teste, um item por linha.</p>
    </section>

    <div class="control-keys">
      <button type="button" class="key-btn pause-key" id="btnPause">PAUSAR</button>
      <button type="button" class="key-btn start-key" id="btnStart">INICIAR</button>
      <button type="button" class="key-btn clear-key" id="btnClear">LIMPAR</button>
    </div>

    <section class="api-area">
      <div class="api-grid">
        <div class="api-slot">
          <label for="apiMode">MODO DE CHECK</label>
          <select id="apiMode">
            <option value="cc">CHECKER CC</option>
            <option value="zero">ZERO AUTH</option>
          </select>
        </div>
      </div>
    </section>

    <div class="rule"></div>
    <section class="status-grid">
      <div class="status approved"><span class="light"></span><span class="status-label">APROVADAS</span><span class="count" id="approvedCount">00</span></div>
      <div class="status rejected"><span class="light"></span><span class="status-label">REPROVADAS</span><span class="count" id="rejectedCount">00</span></div>
    </section>
    <section class="lists">
      <div class="list-box"><div class="list-head purple">● LISTA DE APROVADAS</div><ul id="approvedList"><li class="empty">resultado puta</li></ul></div>
      <div class="list-box"><div class="list-head red">● LISTA DE REPROVADAS</div><ul id="rejectedList"><li class="empty">resultado puta</li></ul></div>
    </section>
  </div>

  <div class="tab-content" id="contentGen">
    <section class="paste-box">
      <div class="section-title"><span class="purple-light"></span>GERADOR POR MATRIZ (LUHN)</div>

      <input type="text" id="genMatriz" class="key-input" placeholder="MATRIZ (Ex: 511122xxxxxxxxxx|12|2028 ou 453201xxxxxx|05|27)" autocomplete="off">

      <div class="gen-row-2">
        <input type="number" id="genQtd" class="key-input" placeholder="QTD (Max 50)" value="10" min="1" max="50">
        <div class="cvv-toggle" role="group" aria-label="Modo de CVV">
          <button type="button" class="cvv-opt-btn active" id="btnCvvManual">CVV MANUAL</button>
          <button type="button" class="cvv-opt-btn" id="btnCvvAuto">CVV AUTOMÁTICO</button>
        </div>
      </div>

      <div id="cvvManualWrap" style="margin-bottom:12px;">
        <input type="text" id="genCvv" class="key-input" style="margin-bottom:0;" placeholder="CVV (Ex: 123 ou 1234)" maxlength="4" value="123">
      </div>

      <div class="cvv-toggle" role="group" aria-label="Modo de Data">
        <button type="button" class="cvv-opt-btn active" id="btnDataManual">DATA MANUAL</button>
        <button type="button" class="cvv-opt-btn" id="btnDataAuto">DATA AUTOMÁTICA</button>
      </div>

      <div id="dataManualWrap" style="margin-bottom:12px; display:grid; grid-template-columns:1fr 1fr; gap:10px;">
        <input type="text" id="genMes" class="key-input" placeholder="MÊS" maxlength="2" value="12" style="margin-bottom:0;">
        <input type="text" id="genAno" class="key-input" placeholder="ANO" maxlength="4" value="2030" style="margin-bottom:0;">
      </div>

      <div class="control-keys" style="grid-template-columns:1fr;margin-bottom:10px;">
        <button type="button" class="key-btn start-key" id="btnGenCards">GERAR CARTÕES</button>
      </div>

      <div class="textarea-wrap">
        <textarea id="genResult" placeholder="Cartões gerados vão aparecer aqui..."></textarea>
      </div>
      <p class="hint">Matriz aceita dígitos e 'x'/'X' para preencher.</p>
      <button type="button" class="key-btn clear-key" id="btnCopyGen" style="margin-top:10px;">COPIAR PARA O CHECKER</button>
    </section>
  </div>

  <div class="tab-content" id="contentAdmin">
    <section class="admin-area" id="adminArea">
      <div class="rule"></div>
      <div class="section-title"><span class="purple-light"></span>GERENCIAR KEYS</div>
      
      <div class="gen-row-2" style="grid-template-columns: 1fr; margin-bottom: 10px;">
        <button type="button" class="key-btn start-key" id="btnCreateKey1D">GERAR KEY DE 1 DIA</button>
        <button type="button" class="key-btn start-key" id="btnCreateKey3D">GERAR KEY DE 3 DIAS</button>
        <button type="button" class="key-btn start-key" id="btnCreateKey7D">GERAR KEY DE 7 DIAS</button>
        <button type="button" class="key-btn start-key" id="btnCreateKey30D">GERAR KEY DE 30 DIAS</button>
      </div>
      <p class="gate-msg ok" id="adminMsg"></p>

      <div class="list-box" style="margin-top:12px">
        <div class="list-head purple">● KEYS ATIVAS</div>
        <ul id="tempKeyList"><li class="empty">carregando...</li></ul>
      </div>

      <div class="rule"></div>
      <div class="section-title"><span class="purple-light"></span>BROADCAST NO TELEGRAM</div>

      <div class="textarea-wrap" style="margin-bottom:10px;">
        <textarea id="broadcastMsg" placeholder="Digite a mensagem que vai ser enviada pro canal... (aceita HTML: <b>, <i>, <code>, <a href=''>)" style="min-height:120px; padding-bottom:13px;"></textarea>
      </div>

      <div class="gen-row-2" style="grid-template-columns: 1fr 1fr;">
        <input type="text" id="broadcastChatId" class="key-input" placeholder="CHAT ID DO CANAL (ex: -1005656144322)" value="-1005656144322">
        <button type="button" class="key-btn start-key" id="btnBroadcast">ENVIAR PARA O CANAL</button>
      </div>

      <p class="gate-msg ok" id="broadcastStatus"></p>
    </section>
  </div>

  <div class="tag-scene" aria-hidden="true">
    <div class="tag-track">
      <svg class="kid boy" viewBox="0 0 10 12" shape-rendering="crispEdges">
        <rect x="3" y="0" width="4" height="1" fill="#4a2e16"/>
        <rect x="3" y="1" width="4" height="3" fill="#ffd2a6"/>
        <rect x="6" y="2" width="1" height="1" fill="#111"/>
        <rect x="3" y="4" width="4" height="4" fill="#b65cff"/>
        <rect x="7" y="5" width="2" height="1" fill="#ffd2a6"/>
        <rect x="3" y="8" width="4" height="2" fill="#1e293b"/>
        <rect x="2" y="10" width="2" height="2" fill="#eee"/>
        <rect x="6" y="10" width="2" height="2" fill="#eee"/>
      </svg>
      <svg class="kid girl" viewBox="0 0 10 12" shape-rendering="crispEdges">
        <rect x="2" y="0" width="5" height="2" fill="#9333ea"/>
        <rect x="1" y="2" width="2" height="3" fill="#9333ea"/>
        <rect x="3" y="1" width="4" height="3" fill="#ffd2a6"/>
        <rect x="6" y="2" width="1" height="1" fill="#111"/>
        <rect x="3" y="4" width="4" height="3" fill="#ff1e38"/>
        <rect x="2" y="7" width="6" height="2" fill="#ff5268"/>
        <rect x="3" y="9" width="1" height="3" fill="#ffd2a6"/>
        <rect x="6" y="9" width="1" height="3" fill="#ffd2a6"/>
      </svg>
    </div>
  </div>

  <div class="blood-edge bottom" aria-hidden="true">
    <svg class="blood-svg" viewBox="0 0 900 48" preserveAspectRatio="none">
      <path fill="url(#bloodGrad)" d="M18,0 L882,0 L882,4 C850,4 844,18 838,18 C832,18 826,4 795,4 C760,4 755,11 735,11 C715,11 708,3 676,3 C650,3 644,25 638,25 C632,25 626,4 596,4 C560,4 552,12 530,12 C508,12 500,3 466,3 C442,3 436,28 430,28 C424,28 418,4 388,4 C350,4 344,11 322,11 C300,11 292,3 258,3 C232,3 226,22 220,22 C214,22 208,4 176,4 C140,4 134,12 112,12 C90,12 82,3 52,3 C34,3 26,4 18,4 Z"/>
      <path class="stream-anim s2" d="M218,19 C217,24 218,28 220,28 C222,28 223,24 222,19 Z" fill="#ff1e38"/>
      <path class="stream-anim" d="M428,24 C427,30 428,34 430,34 C432,34 433,30 432,24 Z" fill="#ff1e38"/>
      <path class="stream-anim s4" d="M636,21 C635,26 636,30 638,30 C640,30 641,26 640,21 Z" fill="#ff1e38"/>
      <path class="stream-anim s3" d="M836,15 C835,20 836,24 838,24 C840,24 841,20 840,15 Z" fill="#ff1e38"/>
      <circle class="ping-bottom p2" cx="220" cy="26" r="2.9" fill="#ff1e38"/>
      <circle class="ping-bottom" cx="430" cy="30" r="3.4" fill="#ff1e38"/>
      <circle class="ping-bottom p4" cx="638" cy="27" r="3" fill="#ff1e38"/>
      <circle class="ping-bottom p3" cx="838" cy="22" r="2.7" fill="#ff1e38"/>
    </svg>
  </div>
</main>

<script type="module">
  import { initializeApp } from "https://www.gstatic.com/firebasejs/10.8.0/firebase-app.js";
  import { getFirestore, collection, getDocs, addDoc, deleteDoc, doc, query, where } from "https://www.gstatic.com/firebasejs/10.8.0/firebase-firestore.js";

  const firebaseConfig = {
    apiKey: "AIzaSyBabcDDQRVP8TpQTRxN9t8w9T6FLZeTw8s",
    authDomain: "dead-checker.firebaseapp.com",
    projectId: "dead-checker",
    storageBucket: "dead-checker.firebasestorage.app",
    messagingSenderId: "380952174862",
    appId: "1:380952174862:web:79613474f4867915ff375f",
    measurementId: "G-PRKL6HS7W1"
  };

  const app = initializeApp(firebaseConfig);
  const db = getFirestore(app);
  const keysCollection = collection(db, "keys");

  const ADMINS = [
    { key: "TYCOMICU7", pass: "8428600" }
  ];

  const STORAGE_AUTH = 'mah_auth_v2';
  const gateEl = document.getElementById('keyGate');
  const keyInput = document.getElementById('keyInput');
  const keyPass = document.getElementById('keyPass');
  const gateMsg = document.getElementById('gateMsg');
  const btnUnlock = document.getElementById('btnUnlock');
  const btnResetKey = document.getElementById('btnResetKey');
  const btnLockPanel = document.getElementById('btnLockPanel');
  const userLabel = document.getElementById('userLabel');
  
  function setGateMessage(text, ok = false) {
    gateMsg.textContent = text;
    gateMsg.className = ok ? 'gate-msg ok' : 'gate-msg';
  }

  async function tryLogin() {
    const user = keyInput.value.trim().toUpperCase();
    const pass = keyPass.value.trim();
    if (!user) { setGateMessage('DIGITE UMA KEY!'); return; }
    setGateMessage('VERIFICANDO...', true);

    const isAdmin = ADMINS.find(a => a.key === user && a.pass === pass);
    if (isAdmin) {
        unlockPanel(user, true);
        return;
    }

    try {
      const q = query(keysCollection, where("name", "==", user));
      const querySnapshot = await getDocs(q);
      let found = false;
      querySnapshot.forEach((d) => { if (d.data().expires > Date.now()) found = true; });
      if (found) unlockPanel(user, false);
      else setGateMessage('KEY INVÁLIDA OU EXPIRADA!');
    } catch (e) { setGateMessage('ERRO AO CONECTAR NO SERVIDOR!'); }
  }

  function unlockPanel(user, isAdmin) {
    localStorage.setItem(STORAGE_AUTH, JSON.stringify({ user, isAdmin, exp: Infinity }));
    gateEl.classList.add('hidden');
    keyInput.value = ''; keyPass.value = ''; setGateMessage('');
    applySession({ user, isAdmin, exp: Infinity });
  }

  function lockPanel() {
    localStorage.removeItem(STORAGE_AUTH);
    gateEl.classList.remove('hidden');
    document.getElementById('tabAdminBtn').style.display = 'none';
    setGateMessage('PAINEL BLOQUEADO.');
    setTimeout(() => keyInput.focus(), 50);
  }

  function applySession(session) {
    if (!session) return;
    userLabel.textContent = session.user + (session.isAdmin ? ' // ADMIN' : ' // TEMP');
    
    if (session.isAdmin) { 
        document.getElementById('tabAdminBtn').style.display = 'block'; 
        renderTempKeys(); 
    } else { 
        document.getElementById('tabAdminBtn').style.display = 'none'; 
    }
  }

  btnUnlock.addEventListener('click', tryLogin);
  keyInput.addEventListener('keydown', e => { if (e.key === 'Enter') tryLogin(); });
  keyPass.addEventListener('keydown', e => { if (e.key === 'Enter') tryLogin(); });
  btnResetKey.addEventListener('click', () => { keyInput.value = ''; keyPass.value = ''; setGateMessage(''); });
  btnLockPanel.addEventListener('click', lockPanel);

  (function restoreSession(){
    try {
      const s = JSON.parse(localStorage.getItem(STORAGE_AUTH) || 'null');
      if (s && (s.exp === Infinity || Date.now() < s.exp)) { gateEl.classList.add('hidden'); applySession(s); }
      else localStorage.removeItem(STORAGE_AUTH);
    } catch { localStorage.removeItem(STORAGE_AUTH); }
  })();

  setInterval(async () => {
    const sessionJson = localStorage.getItem(STORAGE_AUTH);
    if (!sessionJson) return;
    try {
        const session = JSON.parse(sessionJson);
        if (session.isAdmin) return;

        const q = query(keysCollection, where("name", "==", session.user));
        const snap = await getDocs(q);
        
        let valid = false;
        snap.forEach((doc) => {
            if (doc.data().expires > Date.now()) valid = true;
        });

        if (!valid) {
            alert("Sua KEY foi revogada ou expirou. O painel será bloqueado.");
            lockPanel();
        }
    } catch (e) {}
  }, 30000);

  async function generateKey(days, prefix) {
    const adminMsg = document.getElementById('adminMsg');
    adminMsg.textContent = 'CRIANDO...'; adminMsg.className = 'gate-msg';

    try {
        const q = query(keysCollection);
        const snap = await getDocs(q);
        
        let maxNumber = 0;
        snap.forEach((doc) => {
            const name = doc.data().name;
            if (name.startsWith(prefix)) {
                const parts = name.split('-N');
                if (parts.length > 1) {
                    const num = parseInt(parts[1]);
                    if (num > maxNumber) maxNumber = num;
                }
            }
        });

        const newNumber = maxNumber + 1;
        const newKeyName = `${prefix}-N${newNumber}`;

        const entry = { 
            name: newKeyName, 
            expires: Date.now() + (days * 24 * 60 * 60 * 1000), 
            created: Date.now() 
        };
        
        await addDoc(keysCollection, entry);
        
        adminMsg.textContent = `KEY GERADA: ${newKeyName}`; 
        adminMsg.className = 'gate-msg ok';
        
        renderTempKeys();

    } catch (e) {
        adminMsg.textContent = 'ERRO AO CRIAR KEY.'; 
        adminMsg.className = 'gate-msg';
    }
  }

  document.getElementById('btnCreateKey1D').addEventListener('click', () => generateKey(1, 'DEAD-1D'));
  document.getElementById('btnCreateKey3D').addEventListener('click', () => generateKey(3, 'DEAD-3D'));
  document.getElementById('btnCreateKey7D').addEventListener('click', () => generateKey(7, 'DEAD-7D'));
  document.getElementById('btnCreateKey30D').addEventListener('click', () => generateKey(30, 'DEAD-30D'));

  async function renderTempKeys() {
    const ul = document.getElementById('tempKeyList');
    ul.innerHTML = '<li class="empty">buscando na nuvem...</li>';
    const now = Date.now();
    try {
      const querySnapshot = await getDocs(keysCollection);
      const list = [];
      querySnapshot.forEach((d) => { if (d.data().expires > now) list.push({ id: d.id, ...d.data() }); });
      ul.replaceChildren();
      if (!list.length) { const li = document.createElement('li'); li.className = 'empty'; li.textContent = 'nenhuma key ativa'; ul.append(li); return; }
      
      list.sort((a,b)=>a.expires-b.expires).forEach((t,i) => {
        const li = document.createElement('li');
        const dias = Math.ceil((t.expires - now) / 86400000);
        li.textContent = `${String(i+1).padStart(2,'0')} — ${t.name} — ${dias} dia(s)`;
        const btn = document.createElement('button');
        btn.textContent = ' X'; btn.className = 'mini-lock-btn'; btn.style.marginLeft = '8px';
        btn.addEventListener('click', async () => {
          if(confirm(`Apagar a key ${t.name}?`)) { await deleteDoc(doc(db, "keys", t.id)); renderTempKeys(); }
        });
        li.append(btn); ul.append(li);
      });
    } catch (e) { ul.innerHTML = '<li class="empty">Erro ao buscar.</li>'; }
  }

  // =========================================================
  // BROADCAST NO TELEGRAM
  // =========================================================
  const btnBroadcast = document.getElementById('btnBroadcast');
  const broadcastMsg = document.getElementById('broadcastMsg');
  const broadcastChatId = document.getElementById('broadcastChatId');
  const broadcastStatus = document.getElementById('broadcastStatus');

  btnBroadcast.addEventListener('click', async () => {
    const msg = broadcastMsg.value.trim();
    const chatId = broadcastChatId.value.trim();
    if (!msg) { broadcastStatus.textContent = 'DIGITE A MENSAGEM!'; return; }
    if (!chatId) { broadcastStatus.textContent = 'DIGITE O CHAT ID DO CANAL!'; return; }

    broadcastStatus.textContent = 'ENVIANDO...';
    broadcastStatus.className = 'gate-msg ok';

    try {
      const resp = await fetch('enviar_canal.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ mensagem: msg, chat_id: chatId })
      });
      const data = await resp.json();
      if (data.success) {
        broadcastStatus.textContent = '✅ MENSAGEM ENVIADA PARA O CANAL!';
        broadcastStatus.className = 'gate-msg ok';
        broadcastMsg.value = '';
      } else {
        broadcastStatus.textContent = '❌ ERRO: ' + (data.erro || 'Desconhecido');
        broadcastStatus.className = 'gate-msg';
      }
    } catch (e) {
      broadcastStatus.textContent = '❌ ERRO DE CONEXÃO';
      broadcastStatus.className = 'gate-msg';
    }
  });

  const tabCheckBtn = document.getElementById('tabCheckBtn');
  const tabGenBtn = document.getElementById('tabGenBtn');
  const tabAdminBtn = document.getElementById('tabAdminBtn');
  const contentCheck = document.getElementById('contentCheck');
  const contentGen = document.getElementById('contentGen');
  const contentAdmin = document.getElementById('contentAdmin');

  function activeTab(tab) {
    [tabCheckBtn, tabGenBtn, tabAdminBtn].forEach(t => t.classList.remove('active'));
    [contentCheck, contentGen, contentAdmin].forEach(c => c.classList.remove('active'));
    
    if (tab === 'check') { tabCheckBtn.classList.add('active'); contentCheck.classList.add('active'); }
    if (tab === 'gen') { tabGenBtn.classList.add('active'); contentGen.classList.add('active'); }
    if (tab === 'admin') { tabAdminBtn.classList.add('active'); contentAdmin.classList.add('active'); }
  }

  tabCheckBtn.addEventListener('click', () => activeTab('check'));
  tabGenBtn.addEventListener('click', () => activeTab('gen'));
  tabAdminBtn.addEventListener('click', () => activeTab('admin'));

  let cvvAuto = false;
  const btnCvvManual = document.getElementById('btnCvvManual');
  const btnCvvAuto = document.getElementById('btnCvvAuto');
  const cvvManualWrap = document.getElementById('cvvManualWrap');

  btnCvvManual.addEventListener('click', () => {
    cvvAuto = false;
    btnCvvManual.classList.add('active');
    btnCvvAuto.classList.remove('active');
    cvvManualWrap.style.display = 'block';
  });

  btnCvvAuto.addEventListener('click', () => {
    cvvAuto = true;
    btnCvvAuto.classList.add('active');
    btnCvvManual.classList.remove('active');
    cvvManualWrap.style.display = 'none';
  });

  let dataAuto = false;
  const btnDataManual = document.getElementById('btnDataManual');
  const btnDataAuto = document.getElementById('btnDataAuto');
  const dataManualWrap = document.getElementById('dataManualWrap');

  btnDataManual.addEventListener('click', () => {
    dataAuto = false;
    btnDataManual.classList.add('active');
    btnDataAuto.classList.remove('active');
    dataManualWrap.style.display = 'grid';
  });

  btnDataAuto.addEventListener('click', () => {
    dataAuto = true;
    btnDataAuto.classList.add('active');
    btnDataManual.classList.remove('active');
    dataManualWrap.style.display = 'none';
  });

  function calcularLuhn(parcial) {
    let soma = 0; let alternar = true;
    for (let i = parcial.length - 1; i >= 0; i--) {
      let n = parseInt(parcial.charAt(i), 10);
      if (alternar) { n *= 2; if (n > 9) n -= 9; }
      soma += n; alternar = !alternar;
    }
    return (10 - (soma % 10)) % 10;
  }

  function gerarCvvAuto() {
    const tamanho = 3;
    let code = '';
    for (let i = 0; i < tamanho; i++) {
      code += Math.floor(Math.random() * 10);
    }
    return code;
  }

  document.getElementById('btnGenCards').addEventListener('click', () => {
    const matrizRaw = document.getElementById('genMatriz').value.trim();
    const qtd = parseInt(document.getElementById('genQtd').value, 10) || 10;
    const cvvManual = document.getElementById('genCvv').value.replace(/\D/g, '');
    const mesManual = document.getElementById('genMes').value.replace(/\D/g, '').padStart(2, '0');
    const anoManual = document.getElementById('genAno').value.replace(/\D/g, '');

    if (!matrizRaw) { alert("Digite a matriz (Ex: 511122xxxxxxxxxx)."); return; }
    if (qtd > 50) { alert("Máximo de 50 cartões por vez."); return; }
    if (!cvvAuto && cvvManual.length < 3) { alert("Digite um CVV manual de 3 dígitos."); return; }
    if (!dataAuto && (mesManual === '00' || anoManual.length < 2)) { alert("Preencha a data manual corretamente."); return; }

    const partesMatriz = matrizRaw.split('|');
    const mascara = (partesMatriz[0] || '').replace(/[^0-9xX]/g, '');

    const digitosMascara = mascara.replace(/[xX]/g, '').length;
    if (digitosMascara < 6 || mascara.length < 13) {
      alert("A matriz precisa ter no mínimo 6 dígitos fixos e 13+ caracteres.");
      return;
    }

    const resultados = [];
    for (let i = 0; i < qtd; i++) {
      let corpo = '';
      for (let j = 0; j < mascara.length - 1; j++) {
        const ch = mascara[j];
        corpo += (ch === 'x' || ch === 'X') ? String(Math.floor(Math.random() * 10)) : ch;
      }
      const luhn = calcularLuhn(corpo);
      const numeroFinal = corpo + luhn;
      const cvvFinal = cvvAuto ? gerarCvvAuto() : cvvManual;
      
      let mesFinal, anoFinal;
      if (dataAuto) {
        mesFinal = String(Math.floor(Math.random() * 12) + 1).padStart(2, '0');
        anoFinal = String(Math.floor(Math.random() * 9) + 2025);
      } else {
        mesFinal = mesManual;
        anoFinal = anoManual.length === 2 ? '20' + anoManual : anoManual;
      }

      resultados.push(`${numeroFinal}|${mesFinal}|${anoFinal}|${cvvFinal}`);
    }

    document.getElementById('genResult').value = resultados.join('\n');
  });

  document.getElementById('btnCopyGen').addEventListener('click', () => {
    const res = document.getElementById('genResult').value;
    if (!res) return;
    document.getElementById('demoList').value = res;
    tabCheckBtn.click();
  });

  const approved = [], rejected = [];
  let running = false, paused = false;
  const listEl = document.getElementById('demoList');

  const ENDPOINT_MAP = {
    cc: 'api.php',
    zero: 'zeroauth.php'
  };

  function renderCheck(data, id, count) {
    const ul = document.getElementById(id); ul.replaceChildren();
    if (!data.length) { const li = document.createElement('li'); li.className = 'empty'; li.textContent = 'resultado puta'; ul.append(li); }
    data.forEach((name, i) => { const li = document.createElement('li'); li.textContent = String(i + 1).padStart(2, '0') + ' — ' + name; ul.append(li); });
    document.getElementById(count).textContent = String(data.length).padStart(2, '0');
  }

  const btnStart = document.getElementById('btnStart');
  const btnPause = document.getElementById('btnPause');
  const apiMode = document.getElementById('apiMode');

  btnStart.addEventListener('click', async () => {
    if (running) return;
    const text = listEl.value.trim();
    if (!text) { alert("Cole a lista de cartões primeiro."); return; }
    startQueue();
  });

  async function startQueue() {
    if (running) return;
    const text = listEl.value.trim();
    if (!text) { alert("Cole a lista de cartões primeiro."); return; }

    const endpoint = ENDPOINT_MAP[apiMode.value] || 'api.php';
    const linhas = text.split('\n').filter(l => l.trim().length > 0);
    running = true; paused = false; btnStart.classList.add('loading');
    approved.length = 0; rejected.length = 0;
    renderCheck(approved, 'approvedList', 'approvedCount');
    renderCheck(rejected, 'rejectedList', 'rejectedCount');

    for (let i = 0; i < linhas.length; i++) {
      if (!running) break;
      while (paused) { await new Promise(r => setTimeout(r, 1000)); }
      const linha = linhas[i].trim();
      const partes = linha.split('|');

      if (partes.length < 4) {
        rejected.push(`${linha} -> ERRO DE FORMATO`);
        renderCheck(rejected, 'rejectedList', 'rejectedCount'); continue;
      }

      const payload = { 
        numero: partes[0].trim(), 
        mes: partes[1].trim(), 
        ano: partes[2].trim(), 
        cvv: partes[3].trim()
      };
      
      try {
        const response = await fetch(endpoint, {
          method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload)
        });
        const data = await response.json();
        
        if (data.success) { 
            approved.push(linha + " -> " + (data.mensagem || "APROVADA")); 
            renderCheck(approved, 'approvedList', 'approvedCount'); 
        }
        else { 
            let motivo = data.erro || "RECUSADA";
            if (data.raw_payu) {
                try {
                    const p = JSON.parse(data.raw_payu);
                    motivo += " -> " + (p.message || p.error?.message || data.raw_payu);
                } catch(e) {
                    motivo += " -> " + data.raw_payu;
                }
            } else if (data.detalhe) {
                motivo += " -> " + data.detalhe;
            } else if (data.motivo) {
                motivo += " -> " + data.motivo;
            }

            const low = motivo.toLowerCase();
            if (low.includes('insufficient_funds') || low.includes('saldo insuficiente') || low.includes('sem saldo')) {
                approved.push(linha + " -> Live 💸 | Sem Saldo (" + motivo + ")");
                renderCheck(approved, 'approvedList', 'approvedCount');
            } else if (low.includes('vbv') || low.includes('3ds') || low.includes('authentication_required') || low.includes('redirect')) {
                approved.push(linha + " -> Live 🛡️ | VBV/3DS Exigido");
                renderCheck(approved, 'approvedList', 'approvedCount');
            } else {
                rejected.push(linha + " -> " + motivo); 
                renderCheck(rejected, 'rejectedList', 'rejectedCount'); 
            }
        }
      } catch (err) {
        rejected.push(linha + " -> ERRO DE CONEXÃO");
        renderCheck(rejected, 'rejectedList', 'rejectedCount');
      }

      if (i < linhas.length - 1 && running) {
        await new Promise(r => setTimeout(r, Math.floor(Math.random() * 3000) + 3000));
      }
    }
    running = false; btnStart.classList.remove('loading');
  }

  btnPause.addEventListener('click', () => {
    if (running) { paused = !paused; btnPause.textContent = paused ? "RETOMAR" : "PAUSAR"; }
  });

  document.getElementById('btnClear').addEventListener('click', () => {
    running = false; paused = false; listEl.value = '';
    btnPause.textContent = 'PAUSAR'; btnStart.classList.remove('loading');
    approved.length = 0; rejected.length = 0;
    renderCheck(approved, 'approvedList', 'approvedCount');
    renderCheck(rejected, 'rejectedList', 'rejectedCount');
  });
</script>
</body>
</html>