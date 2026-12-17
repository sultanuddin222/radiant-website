<?php
/**
 * Radiant Healthcare: Healthcare Epidemiology & Infection Prevention service page
 * Shortcode: [radiant_service_epidemiology]
 *
 * Standalone snippet. Works on its own (no other Radiant file needed).
 * Use either way:
 *   - Code Snippets plugin: new snippet, paste everything below the "<?php" line, "Run snippet everywhere", Activate.
 *   - Or upload this file to wp-content/mu-plugins/ (it then loads automatically).
 * Then put [radiant_service_epidemiology] in an Elementor "Shortcode" widget. Header and footer come from [radiant_header] / [radiant_footer].
 *
 * Speed: the CSS and JS are written once to wp-content/uploads/radiant-snippets/ and loaded as
 * cached files, only on pages that use this shortcode. If that folder is not writable, they are
 * printed inline instead (still works). Images below the first screen lazy-load.
 * Images come from this site's uploads folder: wp-content/uploads/<year>/<month>/<file name>.
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'rhx_epi_render' ) ) :

	define( 'RHX_EPI_TAG', 'radiant_service_epidemiology' );

	/** Minified CSS. */
	function rhx_epi_css() {
		return <<<'RHX_CSS'
.rhx,.rhx *,.rhx *:before,.rhx *:after{box-sizing:border-box}.rhx{--nv: #142B4A;--dk: #0B1D33;--tl: #247C87;--td: #1B6169;--tlt: #6FC3CC;--gr: #F4F6F8;--tx: #374151;--ln: #E3E8ED;font-family:Manrope,Inter,DM Sans,sans-serif;color:var(--tx);line-height:1.65;font-size:16px;background:#fff;max-width:1600px;margin:0 auto;overflow-x:clip;-webkit-font-smoothing:antialiased}.rhx h1,.rhx h2,.rhx h3,.rhx h4,.rhx p,.rhx ul,.rhx li,.rhx figure{margin:0;padding:0;font-family:inherit}.rhx ul{list-style:none}.rhx a,.rhx a:hover,.rhx a:focus,.rhx a:visited{color:inherit;text-decoration:none}.rhx img{display:block;max-width:100%;border:0;border-radius:0;box-shadow:none}.rhx button,.rhx button:hover,.rhx button:focus,.rhx [type=button],.rhx [type=submit]{background:none;border:0;color:inherit;padding:0;margin:0;border-radius:0;font:inherit;white-space:normal;text-transform:none;letter-spacing:inherit;cursor:pointer;line-height:inherit;box-shadow:none;text-align:inherit}.rhx button:focus-visible,.rhx a:focus-visible{outline:2px solid var(--tl);outline-offset:3px}.rhx svg{display:block;flex:none}.rhx .ico{width:22px;height:22px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}.rhx .wrap{max-width:1240px;margin:0 auto;padding:0 clamp(20px,4vw,48px)}.rhx .sec{padding:clamp(72px,9vw,120px) 0;position:relative}.rhx .eye{display:inline-flex;align-items:center;gap:10px;font-size:12px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:var(--tl);margin-bottom:18px}.rhx .eye:before{content:"";width:28px;height:2px;background:currentColor;border-radius:2px}.rhx .eye.lt{color:var(--tlt)}.rhx .h2{font-size:clamp(30px,3.8vw,48px);line-height:1.1;font-weight:800;color:var(--nv);letter-spacing:-.025em;margin:0 0 18px}.rhx .h2 em{font-style:normal;color:var(--tl)}.rhx .on-dk .h2{color:#fff}.rhx .on-dk .h2 em{color:var(--tlt)}.rhx .h3{font-size:21px;line-height:1.3;font-weight:800;color:var(--nv);margin:0 0 10px;letter-spacing:-.01em}.rhx .lead{font-size:17px;line-height:1.7;max-width:640px}.rhx .btn{position:relative;display:inline-flex;align-items:center;gap:12px;padding:16px 30px;border-radius:999px;background:var(--tl);color:#fff;font-weight:700;font-size:15px;line-height:1.2;overflow:hidden;isolation:isolate;transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s}.rhx .btn:before{content:"";position:absolute;inset:0;background:var(--td);transform:scaleX(0);transform-origin:right;transition:transform .45s cubic-bezier(.7,0,.2,1);z-index:-1}.rhx .btn:hover{color:#fff;transform:translateY(-2px);box-shadow:0 14px 30px -12px #247c8799}.rhx .btn:hover:before{transform:scaleX(1);transform-origin:left}.rhx .btn .ico{width:18px;height:18px;transition:transform .35s}.rhx .btn:hover .ico{transform:translate(4px)}.rhx .btn.gh{background:transparent;box-shadow:inset 0 0 0 1.5px #ffffff73}.rhx .btn.gh:before{background:#fff}.rhx .btn.gh:hover{color:var(--nv);box-shadow:inset 0 0 0 1.5px #fff}.rhx .btn.ol{background:transparent;color:var(--nv);box-shadow:inset 0 0 0 1.5px #c9d5dd}.rhx .btn.ol:before{background:var(--nv)}.rhx .btn.ol:hover{color:#fff;box-shadow:inset 0 0 0 1.5px var(--nv)}.rhx .lnk{display:inline-flex;align-items:center;gap:8px;font-weight:700;font-size:15px;color:var(--tl)}.rhx .lnk .ico{width:17px;height:17px;transition:transform .3s}.rhx .lnk:hover{color:var(--td)}.rhx .lnk:hover .ico{transform:translate(5px)}.rhx.js [data-r]{opacity:0;transition:opacity .9s cubic-bezier(.2,.7,.2,1),transform .9s cubic-bezier(.2,.7,.2,1),clip-path 1.1s cubic-bezier(.7,0,.2,1);transition-delay:var(--d, 0s)}.rhx.js [data-r=up]{transform:translateY(36px)}.rhx.js [data-r=left]{transform:translate(-40px)}.rhx.js [data-r=right]{transform:translate(40px)}.rhx.js [data-r=zoom]{transform:scale(.94)}.rhx.js [data-r=mask]{opacity:1;clip-path:inset(0 100% 0 0 round 24px)}.rhx.js [data-r=maskup]{opacity:1;clip-path:inset(100% 0 0 0 round 24px)}.rhx.js [data-r].in{opacity:1;transform:none}.rhx.js [data-r^=mask].in{clip-path:inset(0 0 0 0 round 24px)}.rhx .hx{position:sticky;top:0;z-index:60;background:#fff;transition:box-shadow .3s}.rhx .hx.sc{box-shadow:0 10px 30px -18px #0b1d3359}.rhx .util{background:var(--dk);color:#b9c6d3;font-size:13px;overflow:hidden;max-height:44px;transition:max-height .35s}.rhx .hx.sc .util{max-height:0}.rhx .util .wrap{display:flex;justify-content:space-between;align-items:center;gap:20px;height:40px}.rhx .util b{color:#fff;font-weight:600}.rhx .util a{color:var(--tlt);font-weight:700}.rhx .util a:hover{color:#fff}.rhx .util .u-r{display:flex;gap:22px;align-items:center}.rhx .bar .wrap{display:flex;align-items:center;gap:28px;height:86px;transition:height .35s}.rhx .hx.sc .bar .wrap{height:70px}.rhx .logo img{height:64px;width:auto;transition:height .35s}.rhx .hx.sc .logo img{height:52px}.rhx .nav{display:flex;align-items:center;gap:4px;margin-left:auto}.rhx .nav>a,.rhx .nav .dd>button.ddb{position:relative;display:inline-flex;align-items:center;gap:6px;padding:10px 13px;font-size:15px;font-weight:600;color:var(--nv);border-radius:10px}.rhx .nav>a:after,.rhx .nav .dd>button.ddb:after{content:"";position:absolute;left:13px;right:13px;bottom:4px;height:2px;background:var(--tl);transform:scaleX(0);transform-origin:left;transition:transform .35s}.rhx .nav>a:hover,.rhx .nav .dd>button.ddb:hover{color:var(--tl)}.rhx .nav>a:hover:after,.rhx .nav .dd:hover>button.ddb:after{transform:scaleX(1)}.rhx .nav .ddb .ico{width:14px;height:14px;transition:transform .3s}.rhx .dd{position:relative}.rhx .dd:hover .ddb .ico,.rhx .dd.op .ddb .ico{transform:rotate(180deg)}.rhx .mm{position:absolute;top:100%;left:50%;width:560px;padding:12px;background:#fff;border-radius:20px;box-shadow:0 30px 60px -20px #0b1d334d;border:1px solid var(--ln);display:grid;grid-template-columns:1fr 1fr;gap:4px;opacity:0;visibility:hidden;transform:translate(-50%,10px);transition:.3s}.rhx .dd:hover .mm,.rhx .dd:focus-within .mm{opacity:1;visibility:visible;transform:translate(-50%)}.rhx .mm a{display:flex;align-items:center;gap:12px;padding:12px;border-radius:12px;font-size:14px;font-weight:600;color:var(--nv);line-height:1.35;transition:background .25s}.rhx .mm a span.mi{width:36px;height:36px;border-radius:10px;background:#eaf3f4;color:var(--tl);display:grid;place-items:center;flex:none;transition:.25s}.rhx .mm a span.mi .ico{width:18px;height:18px}.rhx .mm a:hover{background:var(--gr)}.rhx .mm a:hover span.mi{background:var(--tl);color:#fff}.rhx .nav>a.hcta{margin-left:10px;padding:13px 24px;color:#fff;border-radius:999px;font-weight:700}.rhx .nav>a.hcta:after{display:none}.rhx .nav>a.hcta:hover{color:#fff}.rhx button.burger{display:none;width:46px;height:46px;border-radius:12px;background:var(--gr);margin-left:auto;position:relative}.rhx button.burger span{position:absolute;left:13px;right:13px;height:2px;background:var(--nv);border-radius:2px;transition:.3s}.rhx button.burger span:nth-child(1){top:16px}.rhx button.burger span:nth-child(2){top:22px}.rhx button.burger span:nth-child(3){top:28px}.rhx .hx.open button.burger span:nth-child(1){top:22px;transform:rotate(45deg)}.rhx .hx.open button.burger span:nth-child(2){opacity:0}.rhx .hx.open button.burger span:nth-child(3){top:22px;transform:rotate(-45deg)}.rhx .prog{position:absolute;left:0;bottom:0;height:3px;width:100%;background:var(--tl);transform-origin:left;transform:scaleX(var(--sp, 0))}.rhx .tag{display:inline-flex;align-items:center;gap:10px;padding:8px 16px 8px 10px;border-radius:999px;background:#ffffff12;border:1px solid rgba(255,255,255,.14);font-size:12px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:#fff;margin-bottom:24px;justify-self:start}.rhx .tag i{width:8px;height:8px;border-radius:50%;background:var(--tlt);box-shadow:0 0 #6fc3cc99;animation:rhxPulse 2.2s infinite}.rhx .ht{font-size:clamp(36px,4.6vw,62px);line-height:1.05;font-weight:800;color:#fff;letter-spacing:-.03em;margin:0 0 22px}.rhx .ht em{font-style:normal;color:var(--tlt)}.rhx .hp{font-size:clamp(16px,1.3vw,18px);line-height:1.7;max-width:520px;margin:0 0 32px}.rhx .hbtns{display:flex;flex-wrap:wrap;gap:14px}.rhx .ticks{display:flex;flex-wrap:wrap;gap:10px 22px;margin-top:30px;font-size:14px;font-weight:600;color:#e2eaf1}.rhx .ticks span{display:inline-flex;align-items:center;gap:8px}.rhx .ticks .ico{width:16px;height:16px;color:var(--tlt);stroke-width:2.4}.rhx .ap-hd{text-align:center;max-width:760px;margin:0 auto 64px}.rhx .ap-hd .eye{justify-content:center}.rhx .ap{position:relative;display:grid;grid-template-columns:repeat(5,1fr);gap:20px}.rhx .ap-line{position:absolute;left:10%;right:10%;top:31px;height:2px;background:var(--ln)}.rhx .ap-fill{position:absolute;inset:0;background:var(--tl);transform-origin:left;transform:scaleX(var(--p, 0))}.rhx .ap-s{position:relative;text-align:center;padding:0 6px}.rhx .ap-dot{width:64px;height:64px;border-radius:50%;margin:0 auto 26px;background:#fff;border:2px solid var(--ln);display:grid;place-items:center;font-weight:800;color:#a3b1be;font-size:16px;position:relative;z-index:1;transition:background .5s,border-color .5s,color .5s,transform .5s,box-shadow .5s}.rhx .ap-s.on .ap-dot{background:var(--tl);border-color:var(--tl);color:#fff;transform:scale(1.08);box-shadow:0 0 0 8px #247c871f}.rhx .ap-s .h3{transition:color .4s}.rhx .ap-s p{font-size:15px;opacity:.55;transition:opacity .5s}.rhx .ap-s.on p{opacity:1}.rhx .ap-s:hover .ap-dot{transform:scale(1.12)}.rhx .cta{background:var(--nv);color:#c3d0dc;overflow:hidden}.rhx .cta:before{content:"";position:absolute;inset:-40px;background-image:radial-gradient(rgba(111,195,204,.25) 1px,transparent 1.4px);background-size:26px 26px;animation:rhxDrift 30s linear infinite;-webkit-mask-image:linear-gradient(120deg,#000,transparent 50%);mask-image:linear-gradient(120deg,#000,transparent 50%)}.rhx .cta-g{position:relative;display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.05fr);gap:clamp(36px,5vw,80px);align-items:center}.rhx .cta .lead{margin-bottom:32px}.rhx .cta .hbtns{margin-bottom:10px}.rhx .cf{background:#fff;border-radius:28px;padding:clamp(24px,3vw,40px);box-shadow:0 40px 80px -40px #0009;color:var(--tx)}.rhx .cf .h3{font-size:24px;margin-bottom:6px}.rhx .cf .sub{font-size:14.5px;margin:0 0 24px;color:#5b6878}.rhx .cf-g{display:grid;grid-template-columns:1fr 1fr;gap:16px}.rhx .ff{position:relative;display:block}.rhx .ff.w{grid-column:1/-1}.rhx .ff input,.rhx .ff select,.rhx .ff textarea{display:block;width:100%;font:inherit;font-size:15px;color:var(--nv);background:#fff;border:1.5px solid #D7E0E7;border-radius:14px;padding:24px 16px 10px;height:auto;min-height:58px;line-height:1.4;box-shadow:none;outline:0;transition:border-color .25s,box-shadow .25s;-webkit-appearance:none;appearance:none;margin:0}.rhx .ff textarea{resize:vertical;min-height:110px}.rhx .ff select{padding-right:40px;cursor:pointer}.rhx .ff.sel:after{content:"";position:absolute;right:18px;top:26px;width:8px;height:8px;border-right:2px solid var(--tl);border-bottom:2px solid var(--tl);transform:rotate(45deg);pointer-events:none}.rhx .ff input:focus,.rhx .ff select:focus,.rhx .ff textarea:focus{border-color:var(--tl);box-shadow:0 0 0 4px #247c871f}.rhx .ff .fl{position:absolute;left:17px;top:18px;font-size:15px;color:#7a8796;pointer-events:none;transition:top .2s,font-size .2s,color .2s;font-weight:500}.rhx .ff .fl i{font-style:normal;color:var(--tl)}.rhx .ff input:focus+.fl,.rhx .ff input:not(:placeholder-shown)+.fl,.rhx .ff textarea:focus+.fl,.rhx .ff textarea:not(:placeholder-shown)+.fl,.rhx .ff select+.fl{top:8px;font-size:11.5px;font-weight:700;color:var(--tl);letter-spacing:.04em}.rhx button.cf-btn{margin-top:20px;width:100%;justify-content:center;display:flex;align-items:center;gap:12px;padding:18px 24px;border-radius:999px;background:var(--tl);color:#fff;font-weight:700;font-size:16px;transition:background .3s,transform .3s}.rhx button.cf-btn:hover,.rhx button.cf-btn:focus{background:var(--td);color:#fff;transform:translateY(-2px)}.rhx button.cf-btn .ico{width:18px;height:18px;transition:transform .3s}.rhx button.cf-btn:hover .ico{transform:translate(5px)}.rhx .cf-note{font-size:12.5px;color:#7a8796;margin-top:12px;text-align:center}.rhx .ft{background:var(--dk);color:#9fb0c1;padding:72px 0 28px;font-size:15px}.rhx .ft-g{display:grid;grid-template-columns:1.5fr 1fr 1fr 1.2fr;gap:40px}.rhx .ft-logo{display:inline-block;background:#fff;border-radius:16px;padding:10px 14px;margin-bottom:18px}.rhx .ft-logo img{height:62px;width:auto}.rhx .ft b.t{display:block;color:#fff;font-size:15px;margin-bottom:16px}.rhx .ft-g a{display:block;padding:4px 0;transition:color .25s,transform .25s}.rhx .ft-g a:hover{color:var(--tlt);transform:translate(4px)}.rhx .ft-b{display:flex;justify-content:space-between;align-items:center;gap:20px;border-top:1px solid rgba(255,255,255,.1);margin-top:48px;padding-top:24px;font-size:13.5px}.rhx button.top{position:relative;width:52px;height:52px;border-radius:50%;display:grid;place-items:center;color:#fff;background:#ffffff0f;transition:background .3s}.rhx button.top:hover,.rhx button.top:focus{background:var(--tl);color:#fff}.rhx button.top svg.rg{position:absolute;inset:0;width:52px;height:52px;transform:rotate(-90deg)}.rhx button.top svg.rg circle{fill:none;stroke:var(--tlt);stroke-width:2;stroke-dasharray:150.8;stroke-dashoffset:calc(150.8 - 150.8 * var(--sp, 0))}.rhx button.top .ico{width:20px;height:20px}@keyframes rhxFill{to{transform:scaleX(1)}}@keyframes rhxMq{to{transform:translate(-50%)}}@keyframes rhxBob{0%,to{transform:translateY(0)}50%{transform:translateY(-10px)}}@keyframes rhxSpin{to{transform:rotate(360deg)}}@keyframes rhxPulse{0%{box-shadow:0 0 #6fc3cc99}80%,to{box-shadow:0 0 0 10px #6fc3cc00}}@keyframes rhxRing{0%{transform:scale(1);opacity:.9}to{transform:scale(1.9);opacity:0}}@keyframes rhxDrift{to{transform:translate(26px,26px)}}@media (max-width:1100px){.rhx .nav>a,.rhx .nav .dd>button.ddb{padding:10px 9px;font-size:14px}.rhx .nav>a.hcta{display:none}}@media (max-width:960px){.rhx .util .u-r span{display:none}.rhx button.burger{display:block}.rhx .bar .wrap{height:74px}.rhx .logo img{height:54px}.rhx .nav{position:absolute;left:0;right:0;top:100%;background:#fff;flex-direction:column;align-items:stretch;gap:0;padding:8px 20px 22px;box-shadow:0 24px 40px -20px #0b1d3359;border-top:1px solid var(--ln);max-height:0;overflow:hidden;opacity:0;visibility:hidden;transition:max-height .45s,opacity .3s,visibility 0s .45s;margin:0}.rhx .hx.open .nav{max-height:calc(100vh - 80px);overflow-y:auto;opacity:1;visibility:visible;transition:max-height .45s,opacity .3s}.rhx .nav>a,.rhx .nav .dd>button.ddb{width:100%;padding:15px 4px;font-size:16px;border-bottom:1px solid var(--ln);border-radius:0;justify-content:space-between}.rhx .nav>a:after,.rhx .nav .dd>button.ddb:after{display:none}.rhx .mm{position:static;width:auto;transform:none;opacity:1;visibility:visible;box-shadow:none;border:0;grid-template-columns:1fr;padding:0;max-height:0;overflow:hidden;transition:max-height .4s;border-radius:0}.rhx .dd:hover .mm,.rhx .dd:focus-within .mm{transform:none}.rhx .dd.op .mm{max-height:520px;padding:6px 0}.rhx .dd:not(.op):hover .ddb .ico{transform:none}.rhx .nav>a.hcta{display:inline-flex;justify-content:center;margin:18px 0 0;border-bottom:0;padding:15px 24px}.rhx .hero-in{grid-template-columns:1fr;gap:34px}.rhx .h-media{order:-1;aspect-ratio:16/11;min-height:0}.rhx .fc1{left:12px;bottom:14px}.rhx .fc2,.rhx .h-ring{display:none}.rhx .ab,.rhx .why-g,.rhx .ld,.rhx .cta-g,.rhx .fac-g,.rhx .ww-hd{grid-template-columns:1fr}.rhx .ld-ph{order:-1;max-width:360px}.rhx .sv{grid-template-columns:1fr}.rhx .sv-tabs{flex-direction:row;overflow-x:auto;border-left:0;gap:8px;scrollbar-width:none;padding-bottom:4px;margin:0 -20px;padding-left:20px;padding-right:20px}.rhx .sv-tabs::-webkit-scrollbar{display:none}.rhx .sv-ind{display:none}.rhx button.sv-tab{flex:none;padding:11px 18px;font-size:14px;border-radius:999px;background:#fff;border:1px solid var(--ln);white-space:nowrap}.rhx button.sv-tab.on{padding-left:18px;background:var(--nv);color:#fff;border-color:var(--nv)}.rhx button.sv-tab.on .nm{color:var(--tlt)}.rhx button.sv-tab .ico{display:none}.rhx .ex{flex-direction:column;height:auto}.rhx .ex-p,.rhx .ex-p.on{flex:none;height:200px}.rhx .ex-p img{opacity:1}.rhx .ex-p .ex-c .go{opacity:1;transform:none;width:40px;height:40px}.rhx .ex-p:not(.on) .ex-c b{font-size:18px}.rhx .wf{grid-template-columns:1fr 1fr}.rhx .ap{grid-template-columns:1fr;gap:0;padding-left:0}.rhx .ap-line{inset:10px auto 10px 31px;width:2px;height:auto}.rhx .ap-fill{transform-origin:top;transform:scaleY(var(--p, 0))}.rhx .ap-s{display:grid;grid-template-columns:64px 1fr;column-gap:20px;text-align:left;padding:0 0 28px}.rhx .ap-dot{grid-row:1/3;margin:0}.rhx .ap-s .h3{align-self:end;margin-top:6px}.rhx .gm-g{grid-template-columns:1fr}.rhx .gmc{min-height:0}.rhx .bl-top{grid-template-columns:1fr}.rhx .bl-grid{grid-template-columns:1fr 1fr}.rhx .ac-hd{grid-template-columns:1fr;gap:14px}.rhx .ac-tabs{display:flex;overflow-x:auto;scrollbar-width:none;margin:0 -20px 18px;padding:4px 20px 12px;scroll-padding-inline:20px;scroll-snap-type:x proximity}.rhx .ac-tabs::-webkit-scrollbar{display:none}.rhx button.ac-tab{flex:none;min-width:220px;scroll-snap-align:start}.rhx button.ac-tab.on{transform:none}.rhx button.ac-tab.on:after{display:none}.rhx .ac-p{grid-template-columns:1fr}.rhx .ac-im{min-height:0;aspect-ratio:16/9}.rhx .stats{grid-template-columns:1fr 1fr}.rhx .st:nth-child(2){border-right:0}.rhx .st:nth-child(-n+2){border-bottom:1px solid var(--ln)}.rhx .ft-g{grid-template-columns:1fr 1fr}}@media (max-width:600px){.rhx .util{display:none}.rhx .ht{font-size:34px}.rhx .h-tabs{gap:10px}.rhx button.h-tab span{display:none}.rhx .h-ctrl{gap:16px}.rhx .h-arr .cnt{display:none}.rhx button.ar{width:46px;height:46px}.rhx .fcard{max-width:240px;padding:10px 14px 10px 10px}.rhx .fcard .fi{width:38px;height:38px}.rhx .hbtns .btn{flex:1 1 100%;justify-content:center}.rhx .st{padding:28px 18px}.rhx .sti{width:48px;height:48px;margin-bottom:16px}.rhx .sti .ico{width:22px;height:22px}.rhx .ab-media{padding-bottom:60px}.rhx .ab-badge{left:12px;bottom:12px;max-width:200px}.rhx .wf{grid-template-columns:1fr}.rhx .ld-tag{left:8px;bottom:16px}.rhx .ld-fr{transform:translate(12px,12px)}.rhx .fbox{padding:22px}.rhx .fx li{flex-direction:column;align-items:flex-start;gap:8px}.rhx .cf-g{grid-template-columns:1fr}.rhx .bl-grid{grid-template-columns:1fr;gap:0}.rhx .bc{display:grid;grid-template-columns:120px minmax(0,1fr);gap:16px;align-items:center;border:0;border-bottom:1px solid var(--ln);border-radius:0;padding:16px 0;background:none}.rhx .bc:hover{transform:none;box-shadow:none}.rhx .bc .im{border-radius:10px}.rhx .bc .tx{padding:0}.rhx .bc .h3,.rhx .br .h3{font-size:15px;margin:4px 0 0}.rhx .bc .lnk{display:none}.rhx .br{grid-template-columns:120px minmax(0,1fr);gap:16px;padding:16px 0}.rhx .br .im{border-radius:10px}.rhx .lc{font-size:11px}.rhx button.ac-tab{min-width:200px;padding:12px 14px}.rhx button.ac-tab b{font-size:17px}.rhx .ac-tb{width:40px;height:40px}.rhx .ac-b ul{grid-template-columns:1fr}.rhx .ac-b .btn{width:100%;justify-content:center}.rhx .ac-bd{left:16px;bottom:14px;width:96px}.rhx .sv-b{padding:42px 22px 26px}.rhx .ft-g{grid-template-columns:1fr}.rhx .ft-b{flex-direction:column-reverse;align-items:flex-start}}@media (prefers-reduced-motion:reduce){.rhx *,.rhx *:before,.rhx *:after{animation:none!important;transition-duration:.01s!important;transition-delay:0s!important}.rhx.js [data-r]{opacity:1;transform:none;clip-path:none}.rhx.js .words .w{color:var(--nv)}.rhx.js .chips li{opacity:1;transform:none}}.rhx .sp-hero{position:relative;background:var(--dk);color:#c3d0dc;padding:clamp(40px,5vw,64px) 0 clamp(64px,8vw,110px);overflow:hidden}.rhx .sp-hero:before{content:"";position:absolute;inset:-40px;background-image:radial-gradient(rgba(111,195,204,.22) 1px,transparent 1.4px);background-size:26px 26px;animation:rhxDrift 30s linear infinite;-webkit-mask-image:linear-gradient(115deg,#000,transparent 55%);mask-image:linear-gradient(115deg,#000,transparent 55%)}.rhx .sp-crumb{position:relative;display:flex;flex-wrap:wrap;align-items:center;gap:10px;font-size:13.5px;font-weight:600;color:#8fa3b7;margin-bottom:clamp(28px,4vw,48px)}.rhx .sp-crumb a:hover{color:var(--tlt)}.rhx .sp-crumb .ico{width:14px;height:14px;opacity:.6}.rhx .sp-crumb span[aria-current]{color:#fff}.rhx .sp-hero-g{position:relative;display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.02fr);gap:clamp(36px,5vw,80px);align-items:center}.rhx .sp-hero .ht{font-size:clamp(36px,4.4vw,58px)}.rhx .sp-media{position:relative;padding:0 0 56px 56px}.rhx .sp-m1{border-radius:28px;overflow:hidden;aspect-ratio:5/4;box-shadow:0 40px 80px -40px #000000b3}.rhx .sp-m1 img,.rhx .sp-m2 img{width:100%;height:100%;object-fit:cover}.rhx .sp-m1 img{transform:scale(1.06);transition:transform 1.6s cubic-bezier(.2,.7,.2,1)}.rhx .sp-m1.in img,.rhx:not(.js) .sp-m1 img{transform:scale(1)}.rhx .sp-m2{position:absolute;left:0;bottom:0;width:42%;aspect-ratio:1/1;border-radius:22px;overflow:hidden;border:6px solid var(--dk);box-shadow:0 30px 60px -30px #000000b3}.rhx .sp-fc{position:absolute;right:-14px;top:34px;display:flex;align-items:center;gap:12px;background:#fff;color:var(--tx);border-radius:18px;padding:12px 18px 12px 12px;font-size:13px;line-height:1.4;max-width:250px;box-shadow:0 24px 50px -20px #00000080;animation:rhxBob 6s ease-in-out infinite}.rhx .sp-fc b{display:block;color:var(--nv);font-size:14px}.rhx .sp-fc .fi{width:44px;height:44px;border-radius:12px;background:#eaf3f4;color:var(--tl);display:grid;place-items:center;flex:none}.rhx .sp-sub{position:sticky;top:var(--hh, 70px);z-index:50;background:#fffffff5;-webkit-backdrop-filter:blur(10px);backdrop-filter:blur(10px);border-bottom:1px solid var(--ln)}.rhx .sp-sub .wrap{display:flex;align-items:center;gap:18px}.rhx .sp-sub-l{display:flex;gap:4px;overflow-x:auto;scrollbar-width:none;flex:1;min-width:0}.rhx .sp-sub-l::-webkit-scrollbar{display:none}.rhx .sp-sub-l a{position:relative;flex:none;padding:18px 14px;font-size:14px;font-weight:700;color:#6b7a8a;white-space:nowrap;transition:color .25s}.rhx .sp-sub-l a:after{content:"";position:absolute;left:14px;right:14px;bottom:-1px;height:3px;border-radius:3px 3px 0 0;background:var(--tl);transform:scaleX(0);transition:transform .35s}.rhx .sp-sub-l a:hover,.rhx .sp-sub-l a.on{color:var(--nv)}.rhx .sp-sub-l a.on:after{transform:scaleX(1)}.rhx .sp-sub .btn{padding:11px 20px;font-size:14px;flex:none}.rhx .sp-ov{display:grid;grid-template-columns:minmax(0,1.05fr) minmax(0,1fr);gap:clamp(40px,6vw,96px);align-items:center}.rhx .sp-ov-im{position:relative;border-radius:28px;overflow:hidden;aspect-ratio:4/4.4}.rhx .sp-ov-im img{width:100%;height:115%;object-fit:cover;margin-top:-7%}.rhx .sp-ov-q{position:absolute;left:20px;right:20px;bottom:20px;background:#0b1d33db;-webkit-backdrop-filter:blur(6px);backdrop-filter:blur(6px);color:#e2eaf1;border-radius:20px;padding:20px 22px;font-size:15px;line-height:1.55}.rhx .sp-ov-q b{display:block;color:#fff;font-size:16px;margin-bottom:4px}.rhx .sp-ov p.sm{margin-bottom:18px}.rhx .sp-pts{display:grid;gap:14px;margin:30px 0 34px}.rhx .sp-pt{display:flex;gap:16px;align-items:flex-start;padding:18px 20px;border:1px solid var(--ln);border-radius:18px;background:#fff;transition:border-color .3s,box-shadow .3s,transform .3s}.rhx .sp-pt:hover{border-color:#247c8759;box-shadow:0 20px 40px -26px #0b1d3359;transform:translate(4px)}.rhx .sp-pt .pi{width:44px;height:44px;border-radius:12px;background:#eaf3f4;color:var(--tl);display:grid;place-items:center;flex:none;transition:background .3s,color .3s}.rhx .sp-pt:hover .pi{background:var(--tl);color:#fff}.rhx .sp-pt b{display:block;color:var(--nv);font-size:16px;margin-bottom:2px}.rhx .sp-pt span.t{font-size:14.5px;line-height:1.55}.rhx .sp-gr{background:var(--gr)}.rhx .sp-hd{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:24px 60px;align-items:end;margin-bottom:52px}.rhx .sp-hd .h2{margin:0}.rhx .sp-x{display:grid;grid-template-columns:minmax(0,.8fr) minmax(0,1.5fr);gap:28px;align-items:start}.rhx .sp-xl{display:flex;flex-direction:column;gap:6px;position:sticky;top:calc(var(--hh, 70px) + 80px)}.rhx button.sp-xt{display:flex;align-items:center;gap:14px;width:100%;padding:16px 18px;border-radius:16px;font-size:15.5px;font-weight:700;color:var(--nv);line-height:1.35;transition:background .3s,color .3s,box-shadow .3s}.rhx button.sp-xt .nm{font-size:12px;font-weight:800;color:#a3b1be;letter-spacing:.06em;width:22px;flex:none;transition:color .3s}.rhx button.sp-xt .ico{width:18px;height:18px;margin-left:auto;opacity:0;transform:translate(-8px);transition:.3s}.rhx button.sp-xt:hover{background:#fff}.rhx button.sp-xt.on{background:var(--nv);color:#fff;box-shadow:0 20px 40px -22px #0b1d3399}.rhx button.sp-xt.on .nm{color:var(--tlt)}.rhx button.sp-xt.on .ico,.rhx button.sp-xt:hover .ico{opacity:1;transform:none}.rhx .sp-xps{position:relative;display:grid}.rhx .sp-xp{grid-area:1/1;background:#fff;border-radius:28px;overflow:hidden;box-shadow:0 30px 60px -40px #0b1d3359;opacity:0;visibility:hidden;transform:translateY(14px);transition:opacity .45s,transform .55s cubic-bezier(.2,.7,.2,1),visibility 0s .45s}.rhx .sp-xp:not(.on){position:absolute;left:0;right:0;top:0}.rhx .sp-xp.on{opacity:1;visibility:visible;transform:none;transition:opacity .45s,transform .55s cubic-bezier(.2,.7,.2,1)}.rhx .sp-xim{position:relative;aspect-ratio:16/8;overflow:hidden}.rhx .sp-xim img{width:100%;height:100%;object-fit:cover;transform:scale(1.08);transition:transform 1.4s cubic-bezier(.2,.7,.2,1)}.rhx .sp-xp.on .sp-xim img{transform:scale(1)}.rhx .sp-xim .k{position:absolute;left:20px;top:20px;background:#0b1d33cc;color:#fff;font-size:12px;font-weight:800;letter-spacing:.1em;text-transform:uppercase;padding:8px 14px;border-radius:999px}.rhx .sp-xb{padding:clamp(24px,3vw,40px)}.rhx .sp-xb>p{margin-bottom:22px}.rhx .sp-xb ul{display:grid;grid-template-columns:1fr 1fr;gap:12px 26px;margin-bottom:8px}.rhx .sp-xb li,.rhx .sp-for li{display:flex;gap:10px;font-size:15px;line-height:1.5}.rhx .sp-xb li .ico,.rhx .sp-for li .ico{width:18px;height:18px;color:var(--tl);stroke-width:2.4;margin-top:2px}.rhx .sp-std{background:var(--nv);color:#c3d0dc;overflow:hidden}.rhx .sp-std .lead{color:#c3d0dc}.rhx .sp-std-g{display:grid;grid-template-columns:minmax(0,1.25fr) minmax(0,1fr);gap:clamp(28px,4vw,56px);align-items:stretch}.rhx .sp-grp+.sp-grp{margin-top:30px}.rhx .sp-grp h3{font-size:12px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:var(--tlt);margin-bottom:14px}.rhx .sp-chips{display:flex;flex-wrap:wrap;gap:10px}.rhx button.sp-sc{display:inline-flex;align-items:center;gap:10px;padding:10px 16px 10px 10px;border-radius:999px;background:#ffffff0d;border:1px solid rgba(255,255,255,.14);color:#e2eaf1;font-size:14px;font-weight:600;transition:background .3s,border-color .3s,transform .3s}.rhx button.sp-sc b{display:inline-grid;place-items:center;min-width:46px;height:28px;padding:0 8px;border-radius:999px;background:#6fc3cc24;color:var(--tlt);font-size:12px;letter-spacing:.06em}.rhx button.sp-sc:hover{border-color:#6fc3cc99;transform:translateY(-2px)}.rhx button.sp-sc.on{background:var(--tl);border-color:var(--tl);color:#fff}.rhx button.sp-sc.on b{background:#fff3;color:#fff}.rhx .sp-sd{position:relative;background:#ffffff0a;border:1px solid rgba(255,255,255,.12);border-radius:28px;padding:clamp(26px,3vw,40px);display:flex;flex-direction:column}.rhx .sp-sd .code{font-size:clamp(54px,6vw,84px);font-weight:800;line-height:1;letter-spacing:-.03em;color:transparent;-webkit-text-stroke:1.5px var(--tlt);margin-bottom:18px}.rhx .sp-sd .h3{color:#fff;font-size:24px}.rhx .sp-sd p{font-size:15.5px;margin-bottom:22px}.rhx .sp-sd .fx-in{animation:spIn .5s cubic-bezier(.2,.7,.2,1)}.rhx .sp-sd small{margin-top:auto;display:block;font-size:12.5px;line-height:1.55;color:#8fa3b7;border-top:1px solid rgba(255,255,255,.1);padding-top:16px}.rhx .sp-ck{display:grid;grid-template-columns:minmax(0,1.35fr) minmax(0,1fr);gap:clamp(28px,4vw,56px);align-items:start}.rhx .sp-ckl{display:grid;grid-template-columns:1fr 1fr;gap:12px}.rhx label.sp-ci{position:relative;display:flex;gap:14px;align-items:flex-start;padding:18px;background:#fff;border:1px solid var(--ln);border-radius:18px;cursor:pointer;font-size:14.5px;line-height:1.5;transition:border-color .3s,box-shadow .3s,background .3s}.rhx label.sp-ci:hover{border-color:#247c8766}.rhx label.sp-ci input{position:absolute;opacity:0;pointer-events:none}.rhx label.sp-ci .bx{width:24px;height:24px;border-radius:8px;border:2px solid #C9D5DD;display:grid;place-items:center;flex:none;color:#fff;transition:background .25s,border-color .25s}.rhx label.sp-ci .bx .ico{width:14px;height:14px;stroke-width:3;transform:scale(0);transition:transform .25s cubic-bezier(.3,1.6,.5,1)}.rhx label.sp-ci b{display:block;color:var(--nv);font-size:15px}.rhx label.sp-ci input:checked~.bx{background:var(--tl);border-color:var(--tl)}.rhx label.sp-ci input:checked~.bx .ico{transform:scale(1)}.rhx label.sp-ci:has(input:checked){border-color:var(--tl);box-shadow:0 16px 34px -24px #247c87b3}.rhx label.sp-ci input:focus-visible~.bx{outline:2px solid var(--tl);outline-offset:3px}.rhx .sp-res{position:sticky;top:calc(var(--hh, 70px) + 80px);background:var(--nv);color:#c3d0dc;border-radius:28px;padding:clamp(26px,3vw,38px);text-align:center}.rhx .sp-ring{position:relative;width:150px;height:150px;margin:0 auto 22px}.rhx .sp-ring svg{width:150px;height:150px;transform:rotate(-90deg)}.rhx .sp-ring circle{fill:none;stroke-width:8}.rhx .sp-ring .bg{stroke:#ffffff1a}.rhx .sp-ring .fg{stroke:var(--tlt);stroke-linecap:round;stroke-dasharray:402.1;stroke-dashoffset:calc(402.1 - 402.1 * var(--ck, 0));transition:stroke-dashoffset .7s cubic-bezier(.2,.7,.2,1)}.rhx .sp-ring .v{position:absolute;inset:0;display:grid;place-content:center;color:#fff;font-size:40px;font-weight:800;line-height:1}.rhx .sp-ring .v small{display:block;font-size:13px;font-weight:600;color:#8fa3b7;margin-top:6px}.rhx .sp-res .h3{color:#fff}.rhx .sp-res p{font-size:15px;margin-bottom:24px;min-height:4.6em}.rhx .sp-res .btn{width:100%;justify-content:center}.rhx .sp-res small{display:block;margin-top:16px;font-size:12px;color:#8fa3b7}.rhx .sp-for{display:grid;grid-template-columns:repeat(4,1fr);gap:18px}.rhx .sp-fcd{position:relative;border:1px solid var(--ln);border-radius:24px;padding:28px 24px;background:#fff;overflow:hidden;transition:transform .4s cubic-bezier(.2,.7,.2,1),box-shadow .4s,border-color .4s}.rhx .sp-fcd:before{content:"";position:absolute;left:0;right:0;top:0;height:3px;background:var(--tl);transform:scaleX(0);transform-origin:left;transition:transform .5s cubic-bezier(.7,0,.2,1)}.rhx .sp-fcd:hover{transform:translateY(-6px);box-shadow:0 30px 50px -30px #0b1d3366;border-color:transparent}.rhx .sp-fcd:hover:before{transform:scaleX(1)}.rhx .sp-fcd .pi{width:52px;height:52px;border-radius:14px;background:#eaf3f4;color:var(--tl);display:grid;place-items:center;margin-bottom:20px;transition:background .3s,color .3s}.rhx .sp-fcd:hover .pi{background:var(--nv);color:#fff}.rhx .sp-fcd .h3{font-size:18px}.rhx .sp-fcd p{font-size:14.5px;line-height:1.6}.rhx .sp-rel{display:grid;grid-template-columns:repeat(4,1fr);gap:18px}.rhx a.sp-rc{display:flex;flex-direction:column;background:#fff;border-radius:24px;padding:26px 24px 24px;border:1px solid var(--ln);transition:transform .4s cubic-bezier(.2,.7,.2,1),box-shadow .4s}.rhx a.sp-rc:hover{transform:translateY(-6px);box-shadow:0 30px 50px -30px #0b1d3366}.rhx .sp-rc .bd{width:76px;height:76px;border-radius:50%;background:var(--gr);display:grid;place-items:center;margin-bottom:20px;transition:transform .5s cubic-bezier(.3,1.4,.5,1)}.rhx a.sp-rc:hover .bd{transform:rotate(-8deg) scale(1.06)}.rhx .sp-rc .bd img{width:58px;height:58px;object-fit:contain}.rhx .sp-rc b.k{font-size:12px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:var(--tl);margin-bottom:6px}.rhx .sp-rc .h3{font-size:18px}.rhx .sp-rc p{font-size:14.5px;line-height:1.6;margin-bottom:18px}.rhx .sp-rc .lnk{margin-top:auto;font-size:14px}.rhx a.sp-rc:hover .lnk .ico{transform:translate(5px)}.rhx .sp-faq-g{display:grid;grid-template-columns:minmax(0,.8fr) minmax(0,1.4fr);gap:clamp(32px,5vw,80px);align-items:start}.rhx .sp-faq details{border-bottom:1px solid var(--ln)}.rhx .sp-faq details:first-child{border-top:1px solid var(--ln)}.rhx .sp-faq summary{list-style:none;display:flex;align-items:center;justify-content:space-between;gap:20px;padding:22px 0;cursor:pointer;font-size:17px;font-weight:700;color:var(--nv);transition:color .25s}.rhx .sp-faq summary::-webkit-details-marker{display:none}.rhx .sp-faq summary:hover{color:var(--tl)}.rhx .sp-faq summary .pm{position:relative;width:34px;height:34px;border-radius:50%;background:var(--gr);flex:none;transition:background .3s,transform .4s}.rhx .sp-faq summary .pm:before,.rhx .sp-faq summary .pm:after{content:"";position:absolute;left:50%;top:50%;width:12px;height:2px;margin:-1px 0 0 -6px;background:var(--nv);border-radius:2px;transition:transform .35s,background .3s}.rhx .sp-faq summary .pm:after{transform:rotate(90deg)}.rhx .sp-faq details[open] summary .pm{background:var(--tl);transform:rotate(180deg)}.rhx .sp-faq details[open] summary .pm:before,.rhx .sp-faq details[open] summary .pm:after{background:#fff}.rhx .sp-faq details[open] summary .pm:after{transform:rotate(0)}.rhx .sp-faq .ans{padding:0 54px 24px 0;font-size:15.5px;animation:spIn .45s cubic-bezier(.2,.7,.2,1)}.rhx .sp-note{margin-top:28px;font-size:13px;line-height:1.6;color:#6b7a8a;padding:16px 20px;background:var(--gr);border-radius:14px}.rhx .mm a.cur{background:var(--gr)}.rhx .mm a.cur span.mi{background:var(--tl);color:#fff}@keyframes spIn{0%{opacity:0;transform:translateY(8px)}to{opacity:1;transform:none}}@media (max-width:1100px){.rhx .sp-for,.rhx .sp-rel{grid-template-columns:1fr 1fr}}@media (max-width:960px){.rhx .sp-hero-g,.rhx .sp-ov,.rhx .sp-hd,.rhx .sp-x,.rhx .sp-std-g,.rhx .sp-ck,.rhx .sp-faq-g{grid-template-columns:1fr}.rhx .sp-media{padding:0 0 40px 40px;max-width:640px}.rhx .sp-fc{right:8px;top:18px}.rhx .sp-ov-im{aspect-ratio:4/3}.rhx .sp-xl{position:static;flex-direction:row;overflow-x:auto;scrollbar-width:none;margin:0 -20px;padding:0 20px 4px;gap:8px}.rhx .sp-xl::-webkit-scrollbar{display:none}.rhx button.sp-xt{width:auto;flex:none;white-space:nowrap;padding:11px 18px;font-size:14px;border-radius:999px;background:#fff;border:1px solid var(--ln)}.rhx button.sp-xt.on{border-color:var(--nv)}.rhx button.sp-xt .ico{display:none}.rhx button.sp-xt .nm{width:auto}.rhx .sp-res{position:static}}@media (max-width:600px){.rhx .sp-hero .ht{font-size:34px}.rhx .sp-media{padding:0 0 34px 28px}.rhx .sp-fc{display:none}.rhx .sp-xim{aspect-ratio:16/10}.rhx .sp-xb ul,.rhx .sp-ckl,.rhx .sp-for,.rhx .sp-rel{grid-template-columns:1fr}.rhx .sp-faq summary{font-size:16px}.rhx .sp-chips{flex-wrap:nowrap;overflow-x:auto;scrollbar-width:none;margin:0 -20px;padding:2px 20px 6px}.rhx .sp-chips::-webkit-scrollbar{display:none}.rhx button.sp-sc{flex:none;white-space:nowrap}.rhx .sp-sd .code{font-size:54px}.rhx .sp-faq .ans{padding-right:0}.rhx .sp-ov-q{left:12px;right:12px;bottom:12px;padding:16px}}.rhx .sp-std-ph{position:relative;isolation:isolate}.rhx .sp-std-ph .sp-bgim{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:.12;z-index:-1;filter:grayscale(.4)}.rhx .sp-std-ph .wrap{position:relative}.rhx .sp-rc .bd .ico{width:30px;height:30px;color:var(--tl)}.rhx a.sp-rc:hover .bd{background:#eaf3f4}.rhx .sp-ed-g{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.15fr);gap:clamp(32px,5vw,72px);align-items:center}.rhx .sp-edl{list-style:none;margin:26px 0 30px;padding:0;display:grid;gap:14px}.rhx .sp-edl li{display:flex;gap:12px;font-size:15.5px;line-height:1.6}.rhx .sp-edl li b{display:block;color:var(--nv);font-weight:800}.rhx .sp-edl li .ico{flex:none;width:22px;height:22px;padding:4px;border-radius:50%;background:#eaf3f4;color:var(--tl);stroke-width:2.6;margin-top:2px}.rhx .sp-edm{display:grid;grid-template-columns:1fr 1fr;gap:12px}.rhx .sp-edt{position:relative;margin:0;border-radius:20px;overflow:hidden;aspect-ratio:4/3;background:var(--nv);isolation:isolate}.rhx .sp-edt:before{content:"";position:absolute;inset:-24px;background:var(--bgi) center/cover no-repeat;filter:blur(18px) saturate(1.1);opacity:.55;z-index:-1}.rhx .sp-edt img{position:relative;width:100%;height:100%;object-fit:contain;display:block}.rhx .sp-edt.big{grid-column:1/-1;aspect-ratio:16/10}.rhx .sp-edm.n2 .sp-edt:not(.big),.rhx .sp-edm.n4 .sp-edt:last-of-type{grid-column:1/-1;aspect-ratio:16/10}.rhx .sp-edc{grid-column:1/-1;display:inline-flex;align-items:center;justify-self:start;gap:10px;margin-top:4px;padding:11px 18px;border-radius:999px;background:#eaf3f4;color:var(--nv);font-size:13px;font-weight:700;line-height:1.35}.rhx .sp-edc .ico{flex:none;width:18px;height:18px;color:var(--tl)}@media (max-width:960px){.rhx .sp-ed-g{grid-template-columns:1fr}}@media (max-width:600px){.rhx .sp-edm{gap:8px}.rhx .sp-edt{border-radius:14px}.rhx .sp-edc{border-radius:16px}}
RHX_CSS;
	}

	/** Minified JS. */
	function rhx_epi_js() {
		return <<<'RHX_JS'
(function(){var o=document.getElementById("rhx");if(!o||o.dataset.ready)return;o.dataset.ready="1",o.classList.add("js");var g=window.matchMedia&&matchMedia("(prefers-reduced-motion: reduce)").matches;function i(t,e){return(e||o).querySelector(t)}function f(t,e){return Array.prototype.slice.call((e||o).querySelectorAll(t))}var u=document.getElementById("rhx-hd"),m=i("#sp-sub");function y(){return u?Math.max(0,u.getBoundingClientRect().bottom):0}function w(){o.style.setProperty("--hh",(u?Math.round(y()):70)+"px")}function R(t){var e=y()+(m&&t!==o&&t.id!=="sp-top"?m.offsetHeight:0),n=t.getBoundingClientRect().top+window.pageYOffset-e+1;window.scrollTo({top:n,behavior:g?"auto":"smooth"})}f('a[href^="#"]').forEach(function(t){t.addEventListener("click",function(e){var n=t.getAttribute("href");if(n==="#"){e.preventDefault(),T(),(t.closest(".nav")||t.closest(".ft"))&&R(o);return}var s=document.querySelector(n);s&&(e.preventDefault(),T(),R(s))})});function T(){if(u){u.classList.remove("open");var t=u.querySelector(".burger");t&&t.setAttribute("aria-expanded","false")}}function B(t){t.classList.add("in");var e=parseFloat(getComputedStyle(t).getPropertyValue("--d"))||0;setTimeout(function(){t.removeAttribute("data-r")},1300+e*1e3)}var q=f("[data-r]");if("IntersectionObserver"in window){var I=new IntersectionObserver(function(t){t.forEach(function(e){e.isIntersecting&&((e.target._rx||[e.target]).forEach(B),I.unobserve(e.target))})},{threshold:.14,rootMargin:"0px 0px -6% 0px"});q.forEach(function(t){var e=/^mask/.test(t.dataset.r||"")?t.parentNode:t;e._rx=e._rx||[],e._rx.push(t),I.observe(e)})}else q.forEach(B);var r=f(".sp-xt"),P=f(".sp-xp"),p=0,E;function L(t){if(t!==p){r[p].classList.remove("on"),r[p].setAttribute("aria-selected","false"),r[p].tabIndex=-1,P[p].classList.remove("on"),p=t,r[t].classList.add("on"),r[t].setAttribute("aria-selected","true"),r[t].tabIndex=0,P[t].classList.add("on");var e=r[t].parentNode;e.scrollWidth>e.clientWidth&&e.scrollTo({left:r[t].offsetLeft-20,behavior:g?"auto":"smooth"})}}r.forEach(function(t,e){t.addEventListener("click",function(){L(e)}),t.addEventListener("mouseenter",function(){window.innerWidth>960&&(clearTimeout(E),E=setTimeout(function(){L(e)},140))}),t.addEventListener("mouseleave",function(){clearTimeout(E)}),t.addEventListener("keydown",function(n){var s=n.key,d=null;(s==="ArrowDown"||s==="ArrowRight")&&(d=(e+1)%r.length),(s==="ArrowUp"||s==="ArrowLeft")&&(d=(e-1+r.length)%r.length),s==="Home"&&(d=0),s==="End"&&(d=r.length-1),d!==null&&(n.preventDefault(),L(d),r[d].focus())})});var F=f(".sp-sc"),v=i(".sp-sdi");F.forEach(function(t){function e(){t.classList.contains("on")||(F.forEach(function(n){n.classList.toggle("on",n===t),n.setAttribute("aria-pressed",n===t?"true":"false")}),i(".code",v).textContent=t.querySelector("b").textContent,i(".h3",v).textContent=t.dataset.n,i("p",v).textContent=t.dataset.t,v.classList.remove("fx-in"),v.offsetWidth,v.classList.add("fx-in"))}t.setAttribute("aria-pressed",t.classList.contains("on")?"true":"false"),t.addEventListener("click",e),t.addEventListener("mouseenter",function(){window.innerWidth>960&&e()})});var A=f(".sp-ci input"),l=i("#sp-res"),W=[["Getting started","A baseline gap assessment is usually the most practical first step. It shows where you stand and what to prioritize."],["Building foundations","Some foundations are in place. A structured gap assessment and roadmap can help focus the next phase of work."],["Gaining momentum","Good progress. Tracers and a focused mock survey can confirm readiness and highlight the remaining gaps."],["Approaching survey","Most areas are in place. Final readiness reviews, survey-day preparation and sustainment planning are the natural next steps."]];try{l&&l.dataset.m&&(W=JSON.parse(l.dataset.m))}catch{}function G(){var t=A.filter(function(n){return n.checked}).length;l.style.setProperty("--ck",(t/A.length).toFixed(3)),i(".sp-n",l).textContent=t;var e=W[t===0?0:t<=3?1:t<=6?2:3];i(".sp-rt",l).textContent=e[0],i(".sp-rp",l).textContent=e[1]}A.forEach(function(t){t.addEventListener("change",G)});var D=f(".sp-faq details");D.forEach(function(t){t.addEventListener("toggle",function(){t.open&&D.forEach(function(e){e!==t&&(e.open=!1)})})}),i("#rhx-form").addEventListener("submit",function(t){t.preventDefault()});var b=i("#rhx-ap"),O=f(".ap-s"),X=f("[data-px]"),x=f(".sp-sub-l a"),_=x.map(function(t){return o.querySelector(t.getAttribute("href"))}),H=-1,S=!1;function N(){S=!1,w();var t=window.innerHeight,e=window.pageYOffset,n=o.getBoundingClientRect().top+e,s=o.offsetHeight,d=Math.min(Math.max((e-n)/(s-t),0),1);if(o.style.setProperty("--sp",d.toFixed(4)),b){var C=b.getBoundingClientRect(),k=Math.min(Math.max((t*.78-C.top)/(C.height*.9),0),1);g&&(k=C.top<t?1:0),b.style.setProperty("--p",k.toFixed(3)),O.forEach(function(a,c){a.classList.toggle("on",k>=c/(O.length-1)-.02)})}var $=y()+(m?m.offsetHeight:0)+t*.25,h=0;if(_.forEach(function(a,c){a&&a.getBoundingClientRect().top<=$&&(h=c)}),h!==H){H=h,x.forEach(function(a,c){a.classList.toggle("on",c===h),c===h?a.setAttribute("aria-current","true"):a.removeAttribute("aria-current")});var M=x[h].parentNode;M.scrollWidth>M.clientWidth&&M.scrollTo({left:x[h].offsetLeft-20,behavior:g?"auto":"smooth"})}!g&&window.innerWidth>960&&X.forEach(function(a){var c=a.parentNode.getBoundingClientRect();if(!(c.bottom<0||c.top>t)){var U=c.top+c.height/2-t/2;a.style.transform="translate3d(0,"+(U*-+a.dataset.px).toFixed(1)+"px,0)"}})}function z(){S||(S=!0,requestAnimationFrame(N))}window.addEventListener("scroll",z,{passive:!0}),window.addEventListener("resize",function(){w(),z()}),u&&"ResizeObserver"in window&&new ResizeObserver(w).observe(u),w(),N()})();
RHX_JS;
	}

	/** Markup. {{RHX_...}} placeholders are filled in when the shortcode renders. */
	function rhx_epi_markup() {
		return <<<'RHX_HTML'
<div class="rhx" id="rhx">
    <svg width="0" height="0" style="position:absolute" aria-hidden="true"><defs>
<symbol id="rx-arrow" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></symbol>
<symbol id="rx-right" viewBox="0 0 24 24"><path d="M9 6l6 6-6 6"/></symbol>
<symbol id="rx-down" viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"/></symbol>
<symbol id="rx-up" viewBox="0 0 24 24"><path d="M12 19V5M6 11l6-6 6 6"/></symbol>
<symbol id="rx-check" viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5"/></symbol>
<symbol id="rx-shield" viewBox="0 0 24 24"><path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6l8-3z"/><path d="M9 12l2 2 4-4"/></symbol>
<symbol id="rx-chart" viewBox="0 0 24 24"><path d="M3 3v18h18"/><path d="M7 15l4-4 3 3 5-6"/></symbol>
<symbol id="rx-micro" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4.5"/><path d="M12 2.5v3M12 18.5v3M2.5 12h3M18.5 12h3M5.3 5.3l2.1 2.1M16.6 16.6l2.1 2.1M5.3 18.7l2.1-2.1M16.6 7.4l2.1-2.1"/></symbol>
<symbol id="rx-heart" viewBox="0 0 24 24"><path d="M12 20s-8-5-8-11a4.5 4.5 0 0 1 8-2.5A4.5 4.5 0 0 1 20 9c0 6-8 11-8 11z"/><path d="M7 11h3l1-2 2 4 1-2h3"/></symbol>
<symbol id="rx-build" viewBox="0 0 24 24"><path d="M3 21h18M5 21V7l7-4 7 4v14"/><path d="M9 21v-5h6v5M9 10h.01M15 10h.01M12 10h.01"/></symbol>
<symbol id="rx-globe" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/></symbol>
<symbol id="rx-users" viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/><path d="M16 4.5a3.5 3.5 0 0 1 0 7M18 14a6 6 0 0 1 3.5 6"/></symbol>
<symbol id="rx-award" viewBox="0 0 24 24"><circle cx="12" cy="9" r="6"/><path d="M8.5 14L7 22l5-3 5 3-1.5-8"/></symbol>
<symbol id="rx-layers" viewBox="0 0 24 24"><path d="M12 3l9 5-9 5-9-5 9-5z"/><path d="M3 13l9 5 9-5"/></symbol>
<symbol id="rx-target" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.2"/></symbol>
<symbol id="rx-steps" viewBox="0 0 24 24"><path d="M4 20h5v-5h5v-5h6"/><path d="M16 6l4 4-4 4"/></symbol>
<symbol id="rx-screen" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/><path d="M10.5 8.5l3.5 1.5-3.5 1.5z"/></symbol>
<symbol id="rx-brief" viewBox="0 0 24 24"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2M12 11v5M9.5 13.5h5"/></symbol>
<symbol id="rx-spark" viewBox="0 0 24 24"><path d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8z"/><path d="M19 16l.8 2.2L22 19l-2.2.8L19 22l-.8-2.2L16 19l2.2-.8z"/></symbol>
<symbol id="rx-doc" viewBox="0 0 24 24"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5M9 13h6M9 17h4"/></symbol>
<symbol id="rx-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></symbol>
<symbol id="rx-refresh" viewBox="0 0 24 24"><path d="M20 11a8 8 0 0 0-14.6-4.5L4 8"/><path d="M4 4v4h4M4 13a8 8 0 0 0 14.6 4.5L20 16"/><path d="M20 20v-4h-4"/></symbol>
<symbol id="rx-flag" viewBox="0 0 24 24"><path d="M5 21V4M5 4h11l-2 4 2 4H5"/></symbol>
<symbol id="rx-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></symbol>
</defs></svg>

    <!-- HEADER (same as homepage; Services menu lists all 10 service pages) -->

    <!-- PAGE HERO -->
    <section class="sp-hero" id="sp-top">
        <div class="wrap">
            <nav class="sp-crumb" aria-label="Breadcrumb"><a href="/">Home</a><svg class="ico"><use href="#rx-right"/></svg><a href="/#rhx-services">Services</a><svg class="ico"><use href="#rx-right"/></svg><span aria-current="page">Epidemiology &amp; Infection Prevention</span></nav>
            <div class="sp-hero-g">
                <div>
                    <span class="tag" data-r="up"><i></i>Service 03 · Infection Prevention</span>
                    <h1 class="ht" data-r="up" style="--d:.08s">Healthcare Epidemiology &amp; <em>Infection Prevention</em></h1>
                    <p class="hp" data-r="up" style="--d:.16s">Developing effective infection prevention programs, surveillance systems and strategies to reduce healthcare-associated infections and protect patients, staff and visitors.</p>
                    <div class="hbtns" data-r="up" style="--d:.24s"><a class="btn" href="#rhx-cta">Schedule a Consultation <svg class="ico"><use href="#rx-arrow"/></svg></a><a class="btn gh" href="#sp-scope">What We Cover</a></div>
                    <div class="ticks" data-r="up" style="--d:.32s"><span><svg class="ico"><use href="#rx-check"/></svg>HAI surveillance</span><span><svg class="ico"><use href="#rx-check"/></svg>Outbreak readiness</span><span><svg class="ico"><use href="#rx-check"/></svg>IPC program design</span></div>
                </div>
                <div class="sp-media">
                    <div class="sp-m1" data-r="zoom"><img src="{{RHX_UPLOADS}}2026/12/adult-in-personal-protective-equipment-inside-buil-2026-09-23-18-54-19-utc.jpg" alt="Infection prevention specialist putting on personal protective equipment" fetchpriority="high"></div>
                    <div class="sp-m2" data-r="up" style="--d:.3s"><img src="{{RHX_UPLOADS}}2026/12/close-up-microscope-used-by-researcher-with-gloves-2026-10-05-20-03-45-utc.jpg" alt="Researcher with gloves using a microscope"></div>
                    <div class="sp-fc" data-r="right" style="--d:.45s"><span class="fi"><svg class="ico"><use href="#rx-micro"/></svg></span><span><b>Prevention by design</b>Systems that make safe practice the easy choice</span></div>
                </div>
            </div>
        </div>
    </section>

    <!-- IN-PAGE NAV -->
    <div class="sp-sub" id="sp-sub">
        <div class="wrap">
            <nav class="sp-sub-l" aria-label="On this page">
                <a href="#sp-overview" class="on">Overview</a><a href="#sp-scope">What We Cover</a><a href="#sp-standards">Surveillance Focus</a><a href="#sp-journey">Program Cycle</a><a href="#sp-check">Self-Check</a><a href="#sp-for">Who It's For</a><a href="#sp-edu">Staff Training</a><a href="#sp-faq">FAQ</a>
            </nav>
        </div>
    </div>

    <!-- OVERVIEW -->
    <section class="sec" id="sp-overview">
        <div class="wrap sp-ov">
            <div class="sp-ov-im" data-r="mask"><img data-px="0.06" src="{{RHX_UPLOADS}}2026/12/focused-female-scientist-writing-notes-in-high-tec-2026-11-09-16-25-08-utc.jpg" alt="Scientist recording laboratory findings" loading="lazy" decoding="async">
                <div class="sp-ov-q" data-r="up" style="--d:.5s"><b>Every infection prevented matters</b>Strong prevention programs protect patients, staff and the reputation of your organization.</div>
            </div>
            <div>
                <span class="eye" data-r="up">Service Overview</span>
                <h2 class="h2" data-r="up" style="--d:.08s">Prevent, Detect and <em>Respond</em></h2>
                <p class="lead" data-r="up" style="--d:.16s">We help healthcare organizations build infection prevention and control (IPC) programs grounded in healthcare epidemiology: knowing where infection risks are, measuring them reliably and acting on what the data shows.</p>
                <p class="sm" data-r="up" style="--d:.2s">Our work is led by Dr. Ashraf Khan, MD, MPH, MBA, a physician and healthcare epidemiologist. We work alongside your infection prevention team, clinical leaders and support services, so prevention becomes part of everyday care rather than a separate activity.</p>
                <div class="sp-pts">
                    <div class="sp-pt" data-r="right"><span class="pi"><svg class="ico"><use href="#rx-search"/></svg></span><span><b>Surveillance that drives action</b><span class="t">Clear definitions, reliable data and timely feedback to the teams who can act on it.</span></span></div>
                    <div class="sp-pt" data-r="right" style="--d:.1s"><span class="pi"><svg class="ico"><use href="#rx-shield"/></svg></span><span><b>Evidence-based prevention</b><span class="t">Policies, bundles and practices aligned with recognized national and international guidance.</span></span></div>
                    <div class="sp-pt" data-r="right" style="--d:.2s"><span class="pi"><svg class="ico"><use href="#rx-users"/></svg></span><span><b>A culture of prevention</b><span class="t">Training and engagement that make infection prevention everyone's responsibility.</span></span></div>
                </div>
                <a class="btn" href="#rhx-cta" data-r="up">Schedule a Consultation <svg class="ico"><use href="#rx-arrow"/></svg></a>
            </div>
        </div>
    </section>

    <!-- WHAT WE COVER (explorer) -->
    <section class="sec sp-gr" id="sp-scope">
        <div class="wrap">
            <div class="sp-hd">
                <div><span class="eye" data-r="up">What We Cover</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">Comprehensive <em>Infection Prevention</em> Support</h2>
                </div>
                <p class="lead" data-r="up" style="--d:.16s">Support is tailored to your facility, your risks and your current program. Select an area to see what it typically includes.</p>
            </div>
            <div class="sp-x">
                <div class="sp-xl" role="tablist" aria-label="Infection prevention support areas" data-r="left">
                    <button type="button" class="sp-xt on" role="tab" aria-selected="true" id="sp-xt0" aria-controls="sp-xp0"><span class="nm">01</span>IPC Program Assessment<svg class="ico"><use href="#rx-arrow"/></svg></button>
                    <button type="button" class="sp-xt" role="tab" aria-selected="false" tabindex="-1" id="sp-xt1" aria-controls="sp-xp1"><span class="nm">02</span>HAI Surveillance &amp; Reporting<svg class="ico"><use href="#rx-arrow"/></svg></button>
                    <button type="button" class="sp-xt" role="tab" aria-selected="false" tabindex="-1" id="sp-xt2" aria-controls="sp-xp2"><span class="nm">03</span>Policies, Procedures &amp; Bundles<svg class="ico"><use href="#rx-arrow"/></svg></button>
                    <button type="button" class="sp-xt" role="tab" aria-selected="false" tabindex="-1" id="sp-xt3" aria-controls="sp-xp3"><span class="nm">04</span>Hand Hygiene &amp; Standard Precautions<svg class="ico"><use href="#rx-arrow"/></svg></button>
                    <button type="button" class="sp-xt" role="tab" aria-selected="false" tabindex="-1" id="sp-xt4" aria-controls="sp-xp4"><span class="nm">05</span>Outbreak Investigation &amp; Response<svg class="ico"><use href="#rx-arrow"/></svg></button>
                    <button type="button" class="sp-xt" role="tab" aria-selected="false" tabindex="-1" id="sp-xt5" aria-controls="sp-xp5"><span class="nm">06</span>Environmental Cleaning &amp; Disinfection<svg class="ico"><use href="#rx-arrow"/></svg></button>
                    <button type="button" class="sp-xt" role="tab" aria-selected="false" tabindex="-1" id="sp-xt6" aria-controls="sp-xp6"><span class="nm">07</span>Antimicrobial Stewardship<svg class="ico"><use href="#rx-arrow"/></svg></button>
                    <button type="button" class="sp-xt" role="tab" aria-selected="false" tabindex="-1" id="sp-xt7" aria-controls="sp-xp7"><span class="nm">08</span>Sterilization &amp; Sterile Processing<svg class="ico"><use href="#rx-arrow"/></svg></button>
                </div>
                <div class="sp-xps" data-r="up" style="--d:.15s">
                    <div class="sp-xp on" role="tabpanel" id="sp-xp0" aria-labelledby="sp-xt0">
                        <div class="sp-xim"><img src="{{RHX_UPLOADS}}2026/12/healthcare-professional-putting-on-surgical-gloves-2026-09-15-17-43-32-utc.jpg" alt="Healthcare professional putting on surgical gloves" loading="lazy"><span class="k">01 · Assessment</span></div>
                        <div class="sp-xb"><h3 class="h3">IPC Program Assessment</h3>
                            <p>A structured review of your infection prevention and control program against recognized standards, with a clear picture of strengths, gaps and priorities.</p>
                            <ul><li><svg class="ico"><use href="#rx-check"/></svg>Annual infection risk assessment</li><li><svg class="ico"><use href="#rx-check"/></svg>Program structure, staffing and reporting lines</li><li><svg class="ico"><use href="#rx-check"/></svg>Walk-through including water safety, ventilation and construction risk (ICRA)</li><li><svg class="ico"><use href="#rx-check"/></svg>Prioritized improvement plan</li></ul>
                        </div>
                    </div>
                    <div class="sp-xp" role="tabpanel" id="sp-xp1" aria-labelledby="sp-xt1">
                        <div class="sp-xim"><img src="{{RHX_UPLOADS}}2026/12/scientist-in-blue-ppe-writing-notes-in-modern-labo-2026-11-26-20-18-12-utc.jpg" alt="Specialist in protective equipment recording surveillance data" loading="lazy"><span class="k">02 · Surveillance</span></div>
                        <div class="sp-xb"><h3 class="h3">HAI Surveillance &amp; Reporting</h3>
                            <p>Designing surveillance for healthcare-associated infections (HAIs) using standard definitions, so rates are reliable, comparable and useful for improvement.</p>
                            <ul><li><svg class="ico"><use href="#rx-check"/></svg>Surveillance plan based on your risk assessment</li><li><svg class="ico"><use href="#rx-check"/></svg>Standard case definitions and data validation</li><li><svg class="ico"><use href="#rx-check"/></svg>Infection rates, trends and benchmarking</li><li><svg class="ico"><use href="#rx-check"/></svg>Reports for committees and leadership</li></ul>
                        </div>
                    </div>
                    <div class="sp-xp" role="tabpanel" id="sp-xp2" aria-labelledby="sp-xt2">
                        <div class="sp-xim"><img src="{{RHX_UPLOADS}}2026/12/medical-professionals-washing-hands-with-soap-and-2026-09-22-16-00-36-utc.jpg" alt="Clinicians scrubbing hands before a procedure" loading="lazy"><span class="k">03 · Practice</span></div>
                        <div class="sp-xb"><h3 class="h3">Policies, Procedures &amp; Bundles</h3>
                            <p>Developing or updating IPC policies and evidence-based prevention bundles that frontline teams can follow consistently.</p>
                            <ul><li><svg class="ico"><use href="#rx-check"/></svg>Standard and transmission-based precautions</li><li><svg class="ico"><use href="#rx-check"/></svg>Device and procedure prevention bundles</li><li><svg class="ico"><use href="#rx-check"/></svg>Isolation and patient placement</li><li><svg class="ico"><use href="#rx-check"/></svg>Compliance audits and feedback</li></ul>
                        </div>
                    </div>
                    <div class="sp-xp" role="tabpanel" id="sp-xp3" aria-labelledby="sp-xt3">
                        <div class="sp-xim"><img src="{{RHX_UPLOADS}}2026/12/hand-sanitizing-in-hospital-room-near-patient-2026-09-24-11-57-11-utc.jpg" alt="Hand sanitizing at the bedside in a hospital room" loading="lazy"><span class="k">04 · Hand Hygiene</span></div>
                        <div class="sp-xb"><h3 class="h3">Hand Hygiene &amp; Standard Precautions</h3>
                            <p>Practical programs that improve hand hygiene and the use of personal protective equipment, measured through observation and fed back to teams.</p>
                            <ul><li><svg class="ico"><use href="#rx-check"/></svg>Hand hygiene observation and feedback</li><li><svg class="ico"><use href="#rx-check"/></svg>PPE selection, donning and doffing</li><li><svg class="ico"><use href="#rx-check"/></svg>Injection and sharps safety</li><li><svg class="ico"><use href="#rx-check"/></svg>Staff and patient education</li></ul>
                        </div>
                    </div>
                    <div class="sp-xp" role="tabpanel" id="sp-xp4" aria-labelledby="sp-xt4">
                        <div class="sp-xim"><img src="{{RHX_UPLOADS}}2026/12/team-in-hazmat-suits-decontaminating-hospital-hall-2026-09-22-22-21-35-utc.jpg" alt="Response team in protective suits decontaminating a hospital corridor" loading="lazy"><span class="k">05 · Outbreaks</span></div>
                        <div class="sp-xb"><h3 class="h3">Outbreak Investigation &amp; Response</h3>
                            <p>Epidemiological investigation of clusters and outbreaks, and preparation of plans so your teams know what to do when one occurs.</p>
                            <ul><li><svg class="ico"><use href="#rx-check"/></svg>Outbreak detection and case finding</li><li><svg class="ico"><use href="#rx-check"/></svg>Line lists and epidemic curves</li><li><svg class="ico"><use href="#rx-check"/></svg>Control measures and communication</li><li><svg class="ico"><use href="#rx-check"/></svg>Outbreak and pandemic preparedness plans</li></ul>
                        </div>
                    </div>
                    <div class="sp-xp" role="tabpanel" id="sp-xp5" aria-labelledby="sp-xt5">
                        <div class="sp-xim"><img src="{{RHX_UPLOADS}}2026/12/janitor-mopping-hospital-floor-with-blue-mop-2026-09-23-18-12-59-utc.jpg" alt="Hospital floor being cleaned" loading="lazy"><span class="k">06 · Environment</span></div>
                        <div class="sp-xb"><h3 class="h3">Environmental Cleaning &amp; Disinfection</h3>
                            <p>Reviewing environmental cleaning and disinfection, so that every room and surface in the care environment is safe for the next patient.</p>
                            <ul><li><svg class="ico"><use href="#rx-check"/></svg>Cleaning standards, schedules and audits</li><li><svg class="ico"><use href="#rx-check"/></svg>Disinfectant selection and contact times</li><li><svg class="ico"><use href="#rx-check"/></svg>Terminal cleaning of isolation rooms</li><li><svg class="ico"><use href="#rx-check"/></svg>Laundry and waste management</li></ul>
                        </div>
                    </div>
                    <div class="sp-xp" role="tabpanel" id="sp-xp6" aria-labelledby="sp-xt6">
                        <div class="sp-xim"><img src="{{RHX_UPLOADS}}2026/12/close-up-of-microscope-in-laboratory-setting-2026-09-21-08-24-52-utc.jpg" alt="Microscope in a microbiology laboratory" loading="lazy"><span class="k">07 · Stewardship</span></div>
                        <div class="sp-xb"><h3 class="h3">Antimicrobial Stewardship</h3>
                            <p>Supporting antimicrobial stewardship programs that promote appropriate antibiotic use and help limit multidrug-resistant organisms (MDROs).</p>
                            <ul><li><svg class="ico"><use href="#rx-check"/></svg>Stewardship program structure</li><li><svg class="ico"><use href="#rx-check"/></svg>Microbiology data and antibiograms</li><li><svg class="ico"><use href="#rx-check"/></svg>MDRO and <em>C. difficile</em> prevention</li><li><svg class="ico"><use href="#rx-check"/></svg>Prescriber education and feedback</li></ul>
                        </div>
                    </div>
                    <div class="sp-xp" role="tabpanel" id="sp-xp7" aria-labelledby="sp-xt7">
                        <div class="sp-xim"><img src="{{RHX_UPLOADS}}2026/12/surgical-scalpel-and-tools-on-sterile-blue-cloth-2026-09-23-04-36-33-utc.jpg" alt="Sterile surgical instruments on a blue drape" loading="lazy"><span class="k">08 · Sterile Processing</span></div>
                        <div class="sp-xb"><h3 class="h3">Sterilization &amp; Sterile Processing</h3>
                            <p>Reviewing how reusable instruments and devices are cleaned, disinfected and sterilized, so every item reaches the patient safe to use.</p>
                            <ul><li><svg class="ico"><use href="#rx-check"/></svg>Decontamination, inspection and packaging workflow</li><li><svg class="ico"><use href="#rx-check"/></svg>Sterilization monitoring and records</li><li><svg class="ico"><use href="#rx-check"/></svg>High-level disinfection of semi-critical devices</li><li><svg class="ico"><use href="#rx-check"/></svg>Instrument traceability and recall</li></ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SURVEILLANCE FOCUS (interactive chips) -->
    <section class="sec sp-std on-dk sp-std-ph" id="sp-standards">
        <img class="sp-bgim" src="{{RHX_UPLOADS}}2026/12/surgical-tools-arranged-on-blue-medical-fabric-2026-09-23-13-15-19-utc.jpg" alt="" aria-hidden="true" loading="lazy">
        <div class="wrap">
            <div class="sp-hd">
                <div><span class="eye lt" data-r="up">Surveillance Focus</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">Know Your Risks, <em>Measure What Matters</em></h2>
                </div>
                <p class="lead" data-r="up" style="--d:.16s">Surveillance and prevention focus on the infections and practices that matter most in your setting. Select an area to see what it covers.</p>
            </div>
            <div class="sp-std-g">
                <div data-r="up" style="--d:.2s">
                    <div class="sp-grp"><h3>Healthcare-associated infections</h3>
                        <div class="sp-chips">
                            <button type="button" class="sp-sc on" data-n="Central Line-Associated Bloodstream Infection" data-t="Bloodstream infections linked to central venous catheters. Prevention focuses on insertion and maintenance bundles and daily review of line necessity."><b>CLABSI</b>Central Line Bloodstream</button>
                            <button type="button" class="sp-sc" data-n="Catheter-Associated Urinary Tract Infection" data-t="Urinary tract infections linked to indwelling catheters. Prevention focuses on appropriate use, aseptic insertion, maintenance and prompt removal."><b>CAUTI</b>Catheter-Associated UTI</button>
                            <button type="button" class="sp-sc" data-n="Surgical Site Infection" data-t="Infections at or near the surgical incision. Prevention spans pre-operative preparation, antibiotic prophylaxis, theatre practice and wound care."><b>SSI</b>Surgical Site Infection</button>
                            <button type="button" class="sp-sc" data-n="Ventilator-Associated Events" data-t="Complications in mechanically ventilated patients, including ventilator-associated pneumonia. Prevention focuses on ventilator care bundles."><b>VAE</b>Ventilator-Associated Events</button>
                            <button type="button" class="sp-sc" data-n="Clostridioides difficile Infection" data-t="A healthcare-associated diarrheal infection linked to antibiotic use. Prevention combines stewardship, contact precautions and environmental cleaning."><b>CDI</b>C. difficile Infection</button>
                        </div>
                    </div>
                    <div class="sp-grp"><h3>Programs &amp; practices</h3>
                        <div class="sp-chips">
                            <button type="button" class="sp-sc" data-n="Multidrug-Resistant Organisms" data-t="Organisms such as MRSA, VRE and carbapenem-resistant bacteria. Programs cover screening, isolation, communication and stewardship."><b>MDRO</b>Resistant Organisms</button>
                            <button type="button" class="sp-sc" data-n="Hand Hygiene" data-t="The single most important prevention practice. Programs combine infrastructure, education, observation and feedback."><b>HH</b>Hand Hygiene</button>
                            <button type="button" class="sp-sc" data-n="Antimicrobial Stewardship" data-t="Coordinated work to improve antibiotic use, so patients get the right drug, dose and duration, and resistance is limited."><b>AMS</b>Antimicrobial Stewardship</button>
                            <button type="button" class="sp-sc" data-n="Infection Control Risk Assessment" data-t="A structured assessment of infection risks from construction or renovation, with controls matched to the risk level of the work and area."><b>ICRA</b>Construction Risk</button>
                            <button type="button" class="sp-sc" data-n="Outbreak Investigation" data-t="Applying epidemiological methods (case definitions, line lists and epidemic curves) to find the source of an outbreak and stop transmission."><b>EPI</b>Outbreak Response</button>
                        </div>
                    </div>
                </div>
                <div class="sp-sd" data-r="right" style="--d:.28s" aria-live="polite">
                    <div class="sp-sdi">
                        <div class="code">CLABSI</div>
                        <h3 class="h3">Central Line-Associated Bloodstream Infection</h3>
                        <p>Bloodstream infections linked to central venous catheters. Prevention focuses on insertion and maintenance bundles and daily review of line necessity.</p>
                    </div>
                    <a class="lnk" href="#rhx-cta" style="color:var(--tlt)">Discuss your infection prevention goals <svg class="ico"><use href="#rx-arrow"/></svg></a>
                    <small>Surveillance definitions and priorities are agreed with you and aligned with the standards that apply to your organization.</small>
                </div>
            </div>
        </div>
    </section>

    <!-- PROGRAM CYCLE (scroll-filled timeline) -->
    <section class="sec" id="sp-journey">
        <div class="wrap">
            <div class="ap-hd"><span class="eye" data-r="up">Program Cycle</span>
                <h2 class="h2" data-r="up" style="--d:.08s">From Risk Assessment to a <em>Sustained Program</em></h2>
                <p class="lead" data-r="up" style="--d:.16s;margin:0 auto">Every engagement follows a clear cycle, scaled to the size and services of your facility.</p>
            </div>
            <div class="ap" id="rhx-ap">
                <div class="ap-line"><div class="ap-fill"></div></div>
                <div class="ap-s"><div class="ap-dot">01</div><h3 class="h3">Assess</h3><p>Review risks, current practice and surveillance data.</p></div>
                <div class="ap-s"><div class="ap-dot">02</div><h3 class="h3">Design</h3><p>Set priorities, policies and a surveillance plan.</p></div>
                <div class="ap-s"><div class="ap-dot">03</div><h3 class="h3">Implement</h3><p>Train teams and put prevention bundles into practice.</p></div>
                <div class="ap-s"><div class="ap-dot">04</div><h3 class="h3">Monitor</h3><p>Track infection rates and compliance, and feed back results.</p></div>
                <div class="ap-s"><div class="ap-dot">05</div><h3 class="h3">Sustain</h3><p>Embed prevention in governance and daily routines.</p></div>
            </div>
        </div>
    </section>

    <!-- SELF-CHECK -->
    <section class="sec sp-gr" id="sp-check">
        <div class="wrap">
            <div class="sp-hd">
                <div><span class="eye" data-r="up">Infection Prevention Self-Check</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">How Strong Is Your <em>IPC Program?</em></h2>
                </div>
                <p class="lead" data-r="up" style="--d:.16s">Tick the statements that describe your organization. This is a quick conversation starter, not a formal assessment.</p>
            </div>
            <div class="sp-ck">
                <div class="sp-ckl" data-r="up" style="--d:.2s">
                    <label class="sp-ci"><input type="checkbox"><span class="bx"><svg class="ico"><use href="#rx-check"/></svg></span><span><b>Annual risk assessment</b>An infection risk assessment sets the priorities for the year.</span></label>
                    <label class="sp-ci"><input type="checkbox"><span class="bx"><svg class="ico"><use href="#rx-check"/></svg></span><span><b>Standard surveillance</b>HAIs are tracked using standard definitions.</span></label>
                    <label class="sp-ci"><input type="checkbox"><span class="bx"><svg class="ico"><use href="#rx-check"/></svg></span><span><b>Results fed back</b>Infection rates are shared with clinical teams and leaders.</span></label>
                    <label class="sp-ci"><input type="checkbox"><span class="bx"><svg class="ico"><use href="#rx-check"/></svg></span><span><b>Hand hygiene monitored</b>Compliance is observed and reported regularly.</span></label>
                    <label class="sp-ci"><input type="checkbox"><span class="bx"><svg class="ico"><use href="#rx-check"/></svg></span><span><b>Outbreak plan ready</b>An outbreak response plan exists and has been tested.</span></label>
                    <label class="sp-ci"><input type="checkbox"><span class="bx"><svg class="ico"><use href="#rx-check"/></svg></span><span><b>Current policies</b>IPC policies are up to date and easy to find.</span></label>
                    <label class="sp-ci"><input type="checkbox"><span class="bx"><svg class="ico"><use href="#rx-check"/></svg></span><span><b>Cleaning audited</b>Environmental cleaning and sterilization are audited.</span></label>
                    <label class="sp-ci"><input type="checkbox"><span class="bx"><svg class="ico"><use href="#rx-check"/></svg></span><span><b>Staff trained</b>Staff receive IPC training at orientation and every year.</span></label>
                </div>
                <div class="sp-res" data-r="right" style="--d:.28s" id="sp-res" data-m='[["Getting started", "An IPC program assessment is a practical first step. It shows where your infection risks are and what to prioritize."], ["Building foundations", "Some foundations are in place. A risk-based surveillance plan and updated policies can focus the next phase."], ["Gaining momentum", "Good progress. Stronger feedback of results and regular audits can turn data into fewer infections."], ["Mature and improving", "Most areas are in place. Outbreak drills, stewardship and wider staff engagement are natural next steps."]]'>
                    <div class="sp-ring"><svg viewBox="0 0 150 150" aria-hidden="true"><circle class="bg" cx="75" cy="75" r="64"/><circle class="fg" cx="75" cy="75" r="64"/></svg><span class="v"><span><b class="sp-n">0</b>/8</span><small>areas in place</small></span></div>
                    <h3 class="h3 sp-rt">Getting started</h3>
                    <p class="sp-rp">An IPC program assessment is a practical first step. It shows where your infection risks are and what to prioritize.</p>
                    <a class="btn" href="#rhx-cta">Discuss Your IPC Program <svg class="ico"><use href="#rx-arrow"/></svg></a>
                    <small>Your answers stay in your browser and are not sent anywhere.</small>
                </div>
            </div>
        </div>
    </section>

    <!-- WHO IT'S FOR -->
    <section class="sec" id="sp-for">
        <div class="wrap">
            <div class="sp-hd">
                <div><span class="eye" data-r="up">Who It's For</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">Support Wherever You Are in <em>Infection Prevention</em></h2>
                </div>
                <p class="lead" data-r="up" style="--d:.16s">From facilities setting up their first IPC program to those strengthening a mature one, support is scaled to your needs.</p>
            </div>
            <div class="sp-for">
                <div class="sp-fcd" data-r="up"><span class="pi"><svg class="ico"><use href="#rx-flag"/></svg></span><h3 class="h3">Building an IPC Program</h3><p>Facilities establishing infection prevention structures, surveillance and policies for the first time.</p></div>
                <div class="sp-fcd" data-r="up" style="--d:.1s"><span class="pi"><svg class="ico"><use href="#rx-chart"/></svg></span><h3 class="h3">Reducing Infection Rates</h3><p>Hospitals that want to bring down specific healthcare-associated infections.</p></div>
                <div class="sp-fcd" data-r="up" style="--d:.2s"><span class="pi"><svg class="ico"><use href="#rx-build"/></svg></span><h3 class="h3">New &amp; Renovated Facilities</h3><p>Projects that need infection control input on design, construction and commissioning.</p></div>
                <div class="sp-fcd" data-r="up" style="--d:.3s"><span class="pi"><svg class="ico"><use href="#rx-shield"/></svg></span><h3 class="h3">Accreditation Preparation</h3><p>Organizations preparing for infection prevention standards in JCI or other surveys.</p></div>
            </div>
        </div>
    </section>

    <!-- EDUCATION & EMPOWERMENT (client deck: original interactions with clinical staff, US and international) -->
    <section class="sec sp-ed" id="sp-edu">
        <div class="wrap sp-ed-g">
            <div>
                <span class="eye" data-r="up">Education &amp; Empowerment</span>
                <h2 class="h2" data-r="up" style="--d:.08s">Building <em>Infection Prevention</em> Capability in Your Teams</h2>
                <p class="lead" data-r="up" style="--d:.16s">During our consultancy period, we conduct orientation and refresher training on infection prevention standards and evidence-based clinical practices, and work directly with your staff in the units where care happens.</p>
                <ul class="sp-edl" data-r="up" style="--d:.2s">
                    <li><svg class="ico"><use href="#rx-check"/></svg><span><b>Orientation and refresher training</b>IPC standards and evidence-based practice for clinical and support staff.</span></li>
                    <li><svg class="ico"><use href="#rx-check"/></svg><span><b>Infection prevention champions</b>We develop champions within each department and lead onsite workshops.</span></li>
                    <li><svg class="ico"><use href="#rx-check"/></svg><span><b>Scenario-based learning</b>Simulation and scenario-based training, including isolation and outbreak scenarios.</span></li>
                    <li><svg class="ico"><use href="#rx-check"/></svg><span><b>Bedside huddles and webinars</b>Nurses are at the center of infection prevention, so we focus on their growth through huddles and webinars.</span></li>
                </ul>
                <a class="btn" href="#rhx-cta" data-r="up">Plan Training for Your Teams <svg class="ico"><use href="#rx-arrow"/></svg></a>
            </div>
            <div class="sp-edm n2">
                <figure class="sp-edt big" data-r="up" style="--d:.1s;--bgi:url({{RHX_UPLOADS}}2026/12/11a.png)"><img src="{{RHX_UPLOADS}}2026/12/11a.png" alt="Infection prevention team at a US healthcare facility" loading="lazy"></figure>
                <figure class="sp-edt" data-r="up" style="--d:.2s;--bgi:url({{RHX_UPLOADS}}2026/12/2b.png)"><img src="{{RHX_UPLOADS}}2026/12/2b.png" alt="Teaching session with clinical staff in isolation gowns" loading="lazy"></figure>
                <span class="sp-edc" data-r="up" style="--d:.5s"><svg class="ico"><use href="#rx-users"/></svg>Original interactions with clinical staff, US and international healthcare facilities</span>
            </div>
        </div>
    </section>

    <!-- RELATED SERVICES -->
    <section class="sec sp-gr" id="sp-programs">
        <div class="wrap">
            <div class="sp-hd">
                <div><span class="eye" data-r="up">Related Services</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">Services That Work <em>Well Together</em></h2>
                </div>
                <p class="lead" data-r="up" style="--d:.16s">Infection prevention connects closely with quality improvement, patient safety, commissioning and accreditation work.</p>
            </div>
            <div class="sp-rel">
                <a class="sp-rc" href="/services/clinical-quality-improvement/" data-r="up"><span class="bd"><svg class="ico"><use href="#rx-chart"/></svg></span><b class="k">Service 02</b><h3 class="h3">Clinical Quality Improvement</h3><p>Data-driven quality programs, dashboards and measurable improvement.</p><span class="lnk">Learn more <svg class="ico"><use href="#rx-arrow"/></svg></span></a>
                <a class="sp-rc" href="/services/patient-safety-clinical-governance/" data-r="up" style="--d:.1s"><span class="bd"><svg class="ico"><use href="#rx-heart"/></svg></span><b class="k">Service 04</b><h3 class="h3">Patient Safety &amp; Clinical Governance</h3><p>Reliable safety systems, accountability and clinical risk management.</p><span class="lnk">Learn more <svg class="ico"><use href="#rx-arrow"/></svg></span></a>
                <a class="sp-rc" href="/services/hospital-commissioning-operations/" data-r="up" style="--d:.2s"><span class="bd"><svg class="ico"><use href="#rx-build"/></svg></span><b class="k">Service 05</b><h3 class="h3">Hospital Commissioning &amp; Operations</h3><p>A 14-phase road map from governance to a safe operational launch.</p><span class="lnk">Learn more <svg class="ico"><use href="#rx-arrow"/></svg></span></a>
                <a class="sp-rc" href="/services/jci-accreditation-readiness/" data-r="up" style="--d:.3s"><span class="bd"><svg class="ico"><use href="#rx-shield"/></svg></span><b class="k">Service 01</b><h3 class="h3">JCI Accreditation &amp; Readiness</h3><p>Gap assessment, mock surveys and survey-day support for JCI accreditation.</p><span class="lnk">Learn more <svg class="ico"><use href="#rx-arrow"/></svg></span></a>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section class="sec" id="sp-faq">
        <div class="wrap sp-faq-g">
            <div>
                <span class="eye" data-r="up">FAQ</span>
                <h2 class="h2" data-r="up" style="--d:.08s">Common <em>Questions</em></h2>
                <p class="lead" data-r="up" style="--d:.16s">Have a question that isn't covered here? We're happy to talk it through.</p>
                <a class="btn ol" href="#rhx-cta" data-r="up" style="--d:.24s;margin-top:24px">Ask Our Team <svg class="ico"><use href="#rx-arrow"/></svg></a>
            </div>
            <div class="sp-faq" data-r="up" style="--d:.15s">
                <details open><summary>Do you replace our infection prevention team?<span class="pm" aria-hidden="true"></span></summary><div class="ans">No. We work alongside your infection prevention team, add specialist epidemiology support where it is needed and build their capacity so the program keeps improving after our support ends.</div></details>
                <details><summary>Which surveillance definitions do you use?<span class="pm" aria-hidden="true"></span></summary><div class="ans">We agree definitions with you at the start, based on the standards and reporting requirements that apply to your organization, so that your rates are reliable and comparable over time.</div></details>
                <details><summary>Can you help during an active outbreak?<span class="pm" aria-hidden="true"></span></summary><div class="ans">Yes. We can support investigation and control measures, and afterwards help you review what happened and strengthen your outbreak preparedness plan.</div></details>
                <details><summary>Do you support new hospitals or renovations?<span class="pm" aria-hidden="true"></span></summary><div class="ans">Yes. Infection control input during design, construction and commissioning (including ventilation, water safety and ICRA) is far easier than correcting problems after opening.</div></details>
                <details><summary>Do you train our staff?<span class="pm" aria-hidden="true"></span></summary><div class="ans">Yes. Training is part of most engagements, from IPC fundamentals for all staff to surveillance and investigation skills for your infection prevention team.</div></details>
                <details><summary>Is support provided on-site or remotely?<span class="pm" aria-hidden="true"></span></summary><div class="ans">Engagements can combine on-site assessments and walk-throughs with remote data review, coaching and progress meetings. The mix is agreed with you at the start.</div></details>
            </div>
        </div>
    </section>

    <!-- CTA + FORM (same as homepage, this service preselected) -->
    <section class="sec cta on-dk" id="rhx-cta">
        <div class="wrap cta-g">
            <div>
                <span class="eye lt" data-r="up">Schedule a Consultation</span>
                <h2 class="h2" data-r="up" style="--d:.08s">Start Your <em>Infection Prevention</em> Conversation</h2>
                <p class="lead" data-r="up" style="--d:.16s">Tell us where your organization is today and what you want to achieve. We'll follow up to arrange a time to discuss your infection prevention goals.</p>
                <div class="hbtns" data-r="up" style="--d:.24s"><a class="btn" href="#rhx-form">Schedule a Consultation <svg class="ico"><use href="#rx-arrow"/></svg></a><a class="btn gh" href="#rhx-contact">Contact Our Team</a></div>
            </div>
            <form class="cf" id="rhx-form" action="#" data-r="right" style="--d:.15s">
                <h3 class="h3">Request a consultation</h3>
                <p class="sub">Tell us about your organization and goals. Our team will follow up to arrange a time.</p>
                <div class="cf-g">
                    <label class="ff"><input type="text" name="name" placeholder=" " autocomplete="name" required><span class="fl">Full name <i>*</i></span></label>
                    <label class="ff"><input type="text" name="organization" placeholder=" " autocomplete="organization" required><span class="fl">Organization <i>*</i></span></label>
                    <label class="ff"><input type="email" name="email" placeholder=" " autocomplete="email" required><span class="fl">Work email <i>*</i></span></label>
                    <label class="ff"><input type="tel" name="phone" placeholder=" " autocomplete="tel"><span class="fl">Phone</span></label>
                    <label class="ff w sel"><select name="interest"><option value="" disabled>Select a service area</option><option>JCI Accreditation &amp; Readiness</option><option>Clinical Quality Improvement</option><option selected>Healthcare Epidemiology &amp; Infection Prevention</option><option>Patient Safety &amp; Clinical Governance</option><option>Hospital Commissioning &amp; Operations</option><option>Medical Tourism &amp; International Healthcare</option><option>Healthcare Capacity Building</option><option>Aesthetic Medicine &amp; Plastic Surgery</option><option>Webinars &amp; Seminars</option><option>Occupational Medicine &amp; Employee Health</option><option>Other</option></select><span class="fl">Area of interest</span></label>
                    <label class="ff w"><textarea name="message" rows="4" placeholder=" "></textarea><span class="fl">How can we help?</span></label>
                </div>
                <button type="submit" class="cf-btn">Schedule a Consultation <svg class="ico"><use href="#rx-arrow"/></svg></button>
                <p class="cf-note">Your details are used only to respond to your enquiry.</p>
            </form>
        </div>
    </section>

</div>
RHX_HTML;
	}

	/** Write the CSS/JS to uploads once (cached by the browser). Returns [css_url, js_url] or false. */
	function rhx_epi_files() {
		static $res = null;
		if ( null !== $res ) {
			return $res;
		}
		$res = false;
		$up  = wp_upload_dir();
		if ( ! empty( $up['error'] ) ) {
			return $res;
		}
		$dir  = trailingslashit( $up['basedir'] ) . 'radiant-snippets';
		$url  = trailingslashit( $up['baseurl'] ) . 'radiant-snippets';
		$name = str_replace( '_', '-', RHX_EPI_TAG ) . '-' . substr( md5( rhx_epi_css() . rhx_epi_js() ), 0, 10 ); // changes when CSS/JS are edited
		$css  = $dir . '/' . $name . '.css';
		$js   = $dir . '/' . $name . '.js';
		if ( ! file_exists( $css ) || ! file_exists( $js ) ) {
			if ( ! wp_mkdir_p( $dir ) ) {
				return $res;
			}
			if ( false === @file_put_contents( $css, rhx_epi_css() ) || false === @file_put_contents( $js, rhx_epi_js() ) ) { // phpcs:ignore
				return $res;
			}
		}
		$res = array( $url . '/' . $name . '.css', $url . '/' . $name . '.js' );
		return $res;
	}

	function rhx_epi_enqueue() {
		$f = rhx_epi_files();
		if ( ! $f ) {
			return false;
		}
		wp_enqueue_style( 'rhx-manrope', 'https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap', array(), null );
		wp_enqueue_style( 'rhx_epi', $f[0], array( 'rhx-manrope' ), null );
		return true;
	}

	/** Load the CSS in <head> on pages whose content or Elementor data contains the shortcode. */
	add_action(
		'wp_enqueue_scripts',
		function () {
			if ( ! is_singular() ) {
				return;
			}
			$id  = get_queried_object_id();
			$hay = (string) get_post_field( 'post_content', $id );
			$el  = get_post_meta( $id, '_elementor_data', true );
			if ( is_string( $el ) ) {
				$hay .= $el;
			}
			if ( preg_match( '/\[' . RHX_EPI_TAG . '[\s\]\/]/', $hay ) ) {
				rhx_epi_enqueue();
			}
		},
		20
	);

	function rhx_epi_render() {
		$out = '';
		if ( ! wp_style_is( 'rhx_epi', 'done' ) ) {
			// CSS not in <head> (e.g. shortcode inside a template): print it inline so nothing flashes unstyled.
			$out .= '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&amp;display=swap">';
			$out .= '<style id="rhx_epi-css">' . rhx_epi_css() . '</style>';
		}
		$up     = wp_upload_dir();
		$tokens = array( '{{RHX_UPLOADS}}' => esc_url( trailingslashit( $up['baseurl'] ) ) );
		if ( function_exists( 'rhx_epi_tokens' ) ) {
			$tokens = array_merge( $tokens, rhx_epi_tokens() );
		}
		$out .= strtr( rhx_epi_markup(), $tokens );
		// Hide scroll-reveal items straight away; show everything if the JS never runs.
		$out .= '<script>(function(){var R=document.getElementById("rhx");if(!R)return;R.classList.add("js");setTimeout(function(){if(!R.dataset.ready)R.classList.remove("js")},4000)})();</script>';
		$f = rhx_epi_files();
		if ( $f ) {
			wp_enqueue_script( 'rhx_epi', $f[1], array(), null, true );
		} else {
			$out .= '<script>' . rhx_epi_js() . '</script>';
		}
		return $out;
	}

	add_action(
		'init',
		function () {
			add_shortcode( RHX_EPI_TAG, 'rhx_epi_render' );
		}
	);

endif;
