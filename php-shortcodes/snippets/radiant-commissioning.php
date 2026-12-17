<?php
/**
 * Radiant Healthcare: Hospital Commissioning & Operations service page
 * Shortcode: [radiant_service_commissioning]
 *
 * Standalone snippet. Works on its own (no other Radiant file needed).
 * Use either way:
 *   - Code Snippets plugin: new snippet, paste everything below the "<?php" line, "Run snippet everywhere", Activate.
 *   - Or upload this file to wp-content/mu-plugins/ (it then loads automatically).
 * Then put [radiant_service_commissioning] in an Elementor "Shortcode" widget. Header and footer come from [radiant_header] / [radiant_footer].
 *
 * Speed: the CSS and JS are written once to wp-content/uploads/radiant-snippets/ and loaded as
 * cached files, only on pages that use this shortcode. If that folder is not writable, they are
 * printed inline instead (still works). Images below the first screen lazy-load.
 * Images come from this site's uploads folder: wp-content/uploads/<year>/<month>/<file name>.
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'rhx_hco_render' ) ) :

	define( 'RHX_HCO_TAG', 'radiant_service_commissioning' );

	/** Minified CSS. */
	function rhx_hco_css() {
		return <<<'RHX_CSS'
.rhx,.rhx *,.rhx *:before,.rhx *:after{box-sizing:border-box}.rhx{--nv: #142B4A;--dk: #0B1D33;--tl: #247C87;--td: #1B6169;--tlt: #6FC3CC;--gr: #F4F6F8;--tx: #374151;--ln: #E3E8ED;font-family:Manrope,Inter,DM Sans,sans-serif;color:var(--tx);line-height:1.65;font-size:16px;background:#fff;max-width:1600px;margin:0 auto;overflow-x:clip;-webkit-font-smoothing:antialiased}.rhx h1,.rhx h2,.rhx h3,.rhx h4,.rhx p,.rhx ul,.rhx li,.rhx figure{margin:0;padding:0;font-family:inherit}.rhx ul{list-style:none}.rhx a,.rhx a:hover,.rhx a:focus,.rhx a:visited{color:inherit;text-decoration:none}.rhx img{display:block;max-width:100%;border:0;border-radius:0;box-shadow:none}.rhx button,.rhx button:hover,.rhx button:focus,.rhx [type=button],.rhx [type=submit]{background:none;border:0;color:inherit;padding:0;margin:0;border-radius:0;font:inherit;white-space:normal;text-transform:none;letter-spacing:inherit;cursor:pointer;line-height:inherit;box-shadow:none;text-align:inherit}.rhx button:focus-visible,.rhx a:focus-visible{outline:2px solid var(--tl);outline-offset:3px}.rhx svg{display:block;flex:none}.rhx .ico{width:22px;height:22px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}.rhx .wrap{max-width:1240px;margin:0 auto;padding:0 clamp(20px,4vw,48px)}.rhx .sec{padding:clamp(72px,9vw,120px) 0;position:relative}.rhx .eye{display:inline-flex;align-items:center;gap:10px;font-size:12px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:var(--tl);margin-bottom:18px}.rhx .eye:before{content:"";width:28px;height:2px;background:currentColor;border-radius:2px}.rhx .eye.lt{color:var(--tlt)}.rhx .h2{font-size:clamp(30px,3.8vw,48px);line-height:1.1;font-weight:800;color:var(--nv);letter-spacing:-.025em;margin:0 0 18px}.rhx .h2 em{font-style:normal;color:var(--tl)}.rhx .on-dk .h2{color:#fff}.rhx .on-dk .h2 em{color:var(--tlt)}.rhx .h3{font-size:21px;line-height:1.3;font-weight:800;color:var(--nv);margin:0 0 10px;letter-spacing:-.01em}.rhx .lead{font-size:17px;line-height:1.7;max-width:640px}.rhx .btn{position:relative;display:inline-flex;align-items:center;gap:12px;padding:16px 30px;border-radius:999px;background:var(--tl);color:#fff;font-weight:700;font-size:15px;line-height:1.2;overflow:hidden;isolation:isolate;transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s}.rhx .btn:before{content:"";position:absolute;inset:0;background:var(--td);transform:scaleX(0);transform-origin:right;transition:transform .45s cubic-bezier(.7,0,.2,1);z-index:-1}.rhx .btn:hover{color:#fff;transform:translateY(-2px);box-shadow:0 14px 30px -12px #247c8799}.rhx .btn:hover:before{transform:scaleX(1);transform-origin:left}.rhx .btn .ico{width:18px;height:18px;transition:transform .35s}.rhx .btn:hover .ico{transform:translate(4px)}.rhx .btn.gh{background:transparent;box-shadow:inset 0 0 0 1.5px #ffffff73}.rhx .btn.gh:before{background:#fff}.rhx .btn.gh:hover{color:var(--nv);box-shadow:inset 0 0 0 1.5px #fff}.rhx .btn.ol{background:transparent;color:var(--nv);box-shadow:inset 0 0 0 1.5px #c9d5dd}.rhx .btn.ol:before{background:var(--nv)}.rhx .btn.ol:hover{color:#fff;box-shadow:inset 0 0 0 1.5px var(--nv)}.rhx .lnk{display:inline-flex;align-items:center;gap:8px;font-weight:700;font-size:15px;color:var(--tl)}.rhx .lnk .ico{width:17px;height:17px;transition:transform .3s}.rhx .lnk:hover{color:var(--td)}.rhx .lnk:hover .ico{transform:translate(5px)}.rhx.js [data-r]{opacity:0;transition:opacity .9s cubic-bezier(.2,.7,.2,1),transform .9s cubic-bezier(.2,.7,.2,1),clip-path 1.1s cubic-bezier(.7,0,.2,1);transition-delay:var(--d, 0s)}.rhx.js [data-r=up]{transform:translateY(36px)}.rhx.js [data-r=left]{transform:translate(-40px)}.rhx.js [data-r=right]{transform:translate(40px)}.rhx.js [data-r=zoom]{transform:scale(.94)}.rhx.js [data-r=mask]{opacity:1;clip-path:inset(0 100% 0 0 round 24px)}.rhx.js [data-r=maskup]{opacity:1;clip-path:inset(100% 0 0 0 round 24px)}.rhx.js [data-r].in{opacity:1;transform:none}.rhx.js [data-r^=mask].in{clip-path:inset(0 0 0 0 round 24px)}.rhx .hx{position:sticky;top:0;z-index:60;background:#fff;transition:box-shadow .3s}.rhx .hx.sc{box-shadow:0 10px 30px -18px #0b1d3359}.rhx .util{background:var(--dk);color:#b9c6d3;font-size:13px;overflow:hidden;max-height:44px;transition:max-height .35s}.rhx .hx.sc .util{max-height:0}.rhx .util .wrap{display:flex;justify-content:space-between;align-items:center;gap:20px;height:40px}.rhx .util b{color:#fff;font-weight:600}.rhx .util a{color:var(--tlt);font-weight:700}.rhx .util a:hover{color:#fff}.rhx .util .u-r{display:flex;gap:22px;align-items:center}.rhx .bar .wrap{display:flex;align-items:center;gap:28px;height:86px;transition:height .35s}.rhx .hx.sc .bar .wrap{height:70px}.rhx .logo img{height:64px;width:auto;transition:height .35s}.rhx .hx.sc .logo img{height:52px}.rhx .nav{display:flex;align-items:center;gap:4px;margin-left:auto}.rhx .nav>a,.rhx .nav .dd>button.ddb{position:relative;display:inline-flex;align-items:center;gap:6px;padding:10px 13px;font-size:15px;font-weight:600;color:var(--nv);border-radius:10px}.rhx .nav>a:after,.rhx .nav .dd>button.ddb:after{content:"";position:absolute;left:13px;right:13px;bottom:4px;height:2px;background:var(--tl);transform:scaleX(0);transform-origin:left;transition:transform .35s}.rhx .nav>a:hover,.rhx .nav .dd>button.ddb:hover{color:var(--tl)}.rhx .nav>a:hover:after,.rhx .nav .dd:hover>button.ddb:after{transform:scaleX(1)}.rhx .nav .ddb .ico{width:14px;height:14px;transition:transform .3s}.rhx .dd{position:relative}.rhx .dd:hover .ddb .ico,.rhx .dd.op .ddb .ico{transform:rotate(180deg)}.rhx .mm{position:absolute;top:100%;left:50%;width:560px;padding:12px;background:#fff;border-radius:20px;box-shadow:0 30px 60px -20px #0b1d334d;border:1px solid var(--ln);display:grid;grid-template-columns:1fr 1fr;gap:4px;opacity:0;visibility:hidden;transform:translate(-50%,10px);transition:.3s}.rhx .dd:hover .mm,.rhx .dd:focus-within .mm{opacity:1;visibility:visible;transform:translate(-50%)}.rhx .mm a{display:flex;align-items:center;gap:12px;padding:12px;border-radius:12px;font-size:14px;font-weight:600;color:var(--nv);line-height:1.35;transition:background .25s}.rhx .mm a span.mi{width:36px;height:36px;border-radius:10px;background:#eaf3f4;color:var(--tl);display:grid;place-items:center;flex:none;transition:.25s}.rhx .mm a span.mi .ico{width:18px;height:18px}.rhx .mm a:hover{background:var(--gr)}.rhx .mm a:hover span.mi{background:var(--tl);color:#fff}.rhx .nav>a.hcta{margin-left:10px;padding:13px 24px;color:#fff;border-radius:999px;font-weight:700}.rhx .nav>a.hcta:after{display:none}.rhx .nav>a.hcta:hover{color:#fff}.rhx button.burger{display:none;width:46px;height:46px;border-radius:12px;background:var(--gr);margin-left:auto;position:relative}.rhx button.burger span{position:absolute;left:13px;right:13px;height:2px;background:var(--nv);border-radius:2px;transition:.3s}.rhx button.burger span:nth-child(1){top:16px}.rhx button.burger span:nth-child(2){top:22px}.rhx button.burger span:nth-child(3){top:28px}.rhx .hx.open button.burger span:nth-child(1){top:22px;transform:rotate(45deg)}.rhx .hx.open button.burger span:nth-child(2){opacity:0}.rhx .hx.open button.burger span:nth-child(3){top:22px;transform:rotate(-45deg)}.rhx .prog{position:absolute;left:0;bottom:0;height:3px;width:100%;background:var(--tl);transform-origin:left;transform:scaleX(var(--sp, 0))}.rhx .tag{display:inline-flex;align-items:center;gap:10px;padding:8px 16px 8px 10px;border-radius:999px;background:#ffffff12;border:1px solid rgba(255,255,255,.14);font-size:12px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:#fff;margin-bottom:24px;justify-self:start}.rhx .tag i{width:8px;height:8px;border-radius:50%;background:var(--tlt);box-shadow:0 0 #6fc3cc99;animation:rhxPulse 2.2s infinite}.rhx .ht{font-size:clamp(36px,4.6vw,62px);line-height:1.05;font-weight:800;color:#fff;letter-spacing:-.03em;margin:0 0 22px}.rhx .ht em{font-style:normal;color:var(--tlt)}.rhx .hp{font-size:clamp(16px,1.3vw,18px);line-height:1.7;max-width:520px;margin:0 0 32px}.rhx .hbtns{display:flex;flex-wrap:wrap;gap:14px}.rhx .ticks{display:flex;flex-wrap:wrap;gap:10px 22px;margin-top:30px;font-size:14px;font-weight:600;color:#e2eaf1}.rhx .ticks span{display:inline-flex;align-items:center;gap:8px}.rhx .ticks .ico{width:16px;height:16px;color:var(--tlt);stroke-width:2.4}.rhx .ap-hd{text-align:center;max-width:760px;margin:0 auto 64px}.rhx .ap-hd .eye{justify-content:center}.rhx .ap{position:relative;display:grid;grid-template-columns:repeat(5,1fr);gap:20px}.rhx .ap-line{position:absolute;left:10%;right:10%;top:31px;height:2px;background:var(--ln)}.rhx .ap-fill{position:absolute;inset:0;background:var(--tl);transform-origin:left;transform:scaleX(var(--p, 0))}.rhx .ap-s{position:relative;text-align:center;padding:0 6px}.rhx .ap-dot{width:64px;height:64px;border-radius:50%;margin:0 auto 26px;background:#fff;border:2px solid var(--ln);display:grid;place-items:center;font-weight:800;color:#a3b1be;font-size:16px;position:relative;z-index:1;transition:background .5s,border-color .5s,color .5s,transform .5s,box-shadow .5s}.rhx .ap-s.on .ap-dot{background:var(--tl);border-color:var(--tl);color:#fff;transform:scale(1.08);box-shadow:0 0 0 8px #247c871f}.rhx .ap-s .h3{transition:color .4s}.rhx .ap-s p{font-size:15px;opacity:.55;transition:opacity .5s}.rhx .ap-s.on p{opacity:1}.rhx .ap-s:hover .ap-dot{transform:scale(1.12)}.rhx .cta{background:var(--nv);color:#c3d0dc;overflow:hidden}.rhx .cta:before{content:"";position:absolute;inset:-40px;background-image:radial-gradient(rgba(111,195,204,.25) 1px,transparent 1.4px);background-size:26px 26px;animation:rhxDrift 30s linear infinite;-webkit-mask-image:linear-gradient(120deg,#000,transparent 50%);mask-image:linear-gradient(120deg,#000,transparent 50%)}.rhx .cta-g{position:relative;display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.05fr);gap:clamp(36px,5vw,80px);align-items:center}.rhx .cta .lead{margin-bottom:32px}.rhx .cta .hbtns{margin-bottom:10px}.rhx .cf{background:#fff;border-radius:28px;padding:clamp(24px,3vw,40px);box-shadow:0 40px 80px -40px #0009;color:var(--tx)}.rhx .cf .h3{font-size:24px;margin-bottom:6px}.rhx .cf .sub{font-size:14.5px;margin:0 0 24px;color:#5b6878}.rhx .cf-g{display:grid;grid-template-columns:1fr 1fr;gap:16px}.rhx .ff{position:relative;display:block}.rhx .ff.w{grid-column:1/-1}.rhx .ff input,.rhx .ff select,.rhx .ff textarea{display:block;width:100%;font:inherit;font-size:15px;color:var(--nv);background:#fff;border:1.5px solid #D7E0E7;border-radius:14px;padding:24px 16px 10px;height:auto;min-height:58px;line-height:1.4;box-shadow:none;outline:0;transition:border-color .25s,box-shadow .25s;-webkit-appearance:none;appearance:none;margin:0}.rhx .ff textarea{resize:vertical;min-height:110px}.rhx .ff select{padding-right:40px;cursor:pointer}.rhx .ff.sel:after{content:"";position:absolute;right:18px;top:26px;width:8px;height:8px;border-right:2px solid var(--tl);border-bottom:2px solid var(--tl);transform:rotate(45deg);pointer-events:none}.rhx .ff input:focus,.rhx .ff select:focus,.rhx .ff textarea:focus{border-color:var(--tl);box-shadow:0 0 0 4px #247c871f}.rhx .ff .fl{position:absolute;left:17px;top:18px;font-size:15px;color:#7a8796;pointer-events:none;transition:top .2s,font-size .2s,color .2s;font-weight:500}.rhx .ff .fl i{font-style:normal;color:var(--tl)}.rhx .ff input:focus+.fl,.rhx .ff input:not(:placeholder-shown)+.fl,.rhx .ff textarea:focus+.fl,.rhx .ff textarea:not(:placeholder-shown)+.fl,.rhx .ff select+.fl{top:8px;font-size:11.5px;font-weight:700;color:var(--tl);letter-spacing:.04em}.rhx button.cf-btn{margin-top:20px;width:100%;justify-content:center;display:flex;align-items:center;gap:12px;padding:18px 24px;border-radius:999px;background:var(--tl);color:#fff;font-weight:700;font-size:16px;transition:background .3s,transform .3s}.rhx button.cf-btn:hover,.rhx button.cf-btn:focus{background:var(--td);color:#fff;transform:translateY(-2px)}.rhx button.cf-btn .ico{width:18px;height:18px;transition:transform .3s}.rhx button.cf-btn:hover .ico{transform:translate(5px)}.rhx .cf-note{font-size:12.5px;color:#7a8796;margin-top:12px;text-align:center}.rhx .ft{background:var(--dk);color:#9fb0c1;padding:72px 0 28px;font-size:15px}.rhx .ft-g{display:grid;grid-template-columns:1.5fr 1fr 1fr 1.2fr;gap:40px}.rhx .ft-logo{display:inline-block;background:#fff;border-radius:16px;padding:10px 14px;margin-bottom:18px}.rhx .ft-logo img{height:62px;width:auto}.rhx .ft b.t{display:block;color:#fff;font-size:15px;margin-bottom:16px}.rhx .ft-g a{display:block;padding:4px 0;transition:color .25s,transform .25s}.rhx .ft-g a:hover{color:var(--tlt);transform:translate(4px)}.rhx .ft-b{display:flex;justify-content:space-between;align-items:center;gap:20px;border-top:1px solid rgba(255,255,255,.1);margin-top:48px;padding-top:24px;font-size:13.5px}.rhx button.top{position:relative;width:52px;height:52px;border-radius:50%;display:grid;place-items:center;color:#fff;background:#ffffff0f;transition:background .3s}.rhx button.top:hover,.rhx button.top:focus{background:var(--tl);color:#fff}.rhx button.top svg.rg{position:absolute;inset:0;width:52px;height:52px;transform:rotate(-90deg)}.rhx button.top svg.rg circle{fill:none;stroke:var(--tlt);stroke-width:2;stroke-dasharray:150.8;stroke-dashoffset:calc(150.8 - 150.8 * var(--sp, 0))}.rhx button.top .ico{width:20px;height:20px}@keyframes rhxFill{to{transform:scaleX(1)}}@keyframes rhxMq{to{transform:translate(-50%)}}@keyframes rhxBob{0%,to{transform:translateY(0)}50%{transform:translateY(-10px)}}@keyframes rhxSpin{to{transform:rotate(360deg)}}@keyframes rhxPulse{0%{box-shadow:0 0 #6fc3cc99}80%,to{box-shadow:0 0 0 10px #6fc3cc00}}@keyframes rhxRing{0%{transform:scale(1);opacity:.9}to{transform:scale(1.9);opacity:0}}@keyframes rhxDrift{to{transform:translate(26px,26px)}}@media (max-width:1100px){.rhx .nav>a,.rhx .nav .dd>button.ddb{padding:10px 9px;font-size:14px}.rhx .nav>a.hcta{display:none}}@media (max-width:960px){.rhx .util .u-r span{display:none}.rhx button.burger{display:block}.rhx .bar .wrap{height:74px}.rhx .logo img{height:54px}.rhx .nav{position:absolute;left:0;right:0;top:100%;background:#fff;flex-direction:column;align-items:stretch;gap:0;padding:8px 20px 22px;box-shadow:0 24px 40px -20px #0b1d3359;border-top:1px solid var(--ln);max-height:0;overflow:hidden;opacity:0;visibility:hidden;transition:max-height .45s,opacity .3s,visibility 0s .45s;margin:0}.rhx .hx.open .nav{max-height:calc(100vh - 80px);overflow-y:auto;opacity:1;visibility:visible;transition:max-height .45s,opacity .3s}.rhx .nav>a,.rhx .nav .dd>button.ddb{width:100%;padding:15px 4px;font-size:16px;border-bottom:1px solid var(--ln);border-radius:0;justify-content:space-between}.rhx .nav>a:after,.rhx .nav .dd>button.ddb:after{display:none}.rhx .mm{position:static;width:auto;transform:none;opacity:1;visibility:visible;box-shadow:none;border:0;grid-template-columns:1fr;padding:0;max-height:0;overflow:hidden;transition:max-height .4s;border-radius:0}.rhx .dd:hover .mm,.rhx .dd:focus-within .mm{transform:none}.rhx .dd.op .mm{max-height:520px;padding:6px 0}.rhx .dd:not(.op):hover .ddb .ico{transform:none}.rhx .nav>a.hcta{display:inline-flex;justify-content:center;margin:18px 0 0;border-bottom:0;padding:15px 24px}.rhx .hero-in{grid-template-columns:1fr;gap:34px}.rhx .h-media{order:-1;aspect-ratio:16/11;min-height:0}.rhx .fc1{left:12px;bottom:14px}.rhx .fc2,.rhx .h-ring{display:none}.rhx .ab,.rhx .why-g,.rhx .ld,.rhx .cta-g,.rhx .fac-g,.rhx .ww-hd{grid-template-columns:1fr}.rhx .ld-ph{order:-1;max-width:360px}.rhx .sv{grid-template-columns:1fr}.rhx .sv-tabs{flex-direction:row;overflow-x:auto;border-left:0;gap:8px;scrollbar-width:none;padding-bottom:4px;margin:0 -20px;padding-left:20px;padding-right:20px}.rhx .sv-tabs::-webkit-scrollbar{display:none}.rhx .sv-ind{display:none}.rhx button.sv-tab{flex:none;padding:11px 18px;font-size:14px;border-radius:999px;background:#fff;border:1px solid var(--ln);white-space:nowrap}.rhx button.sv-tab.on{padding-left:18px;background:var(--nv);color:#fff;border-color:var(--nv)}.rhx button.sv-tab.on .nm{color:var(--tlt)}.rhx button.sv-tab .ico{display:none}.rhx .ex{flex-direction:column;height:auto}.rhx .ex-p,.rhx .ex-p.on{flex:none;height:200px}.rhx .ex-p img{opacity:1}.rhx .ex-p .ex-c .go{opacity:1;transform:none;width:40px;height:40px}.rhx .ex-p:not(.on) .ex-c b{font-size:18px}.rhx .wf{grid-template-columns:1fr 1fr}.rhx .ap{grid-template-columns:1fr;gap:0;padding-left:0}.rhx .ap-line{inset:10px auto 10px 31px;width:2px;height:auto}.rhx .ap-fill{transform-origin:top;transform:scaleY(var(--p, 0))}.rhx .ap-s{display:grid;grid-template-columns:64px 1fr;column-gap:20px;text-align:left;padding:0 0 28px}.rhx .ap-dot{grid-row:1/3;margin:0}.rhx .ap-s .h3{align-self:end;margin-top:6px}.rhx .gm-g{grid-template-columns:1fr}.rhx .gmc{min-height:0}.rhx .bl-top{grid-template-columns:1fr}.rhx .bl-grid{grid-template-columns:1fr 1fr}.rhx .ac-hd{grid-template-columns:1fr;gap:14px}.rhx .ac-tabs{display:flex;overflow-x:auto;scrollbar-width:none;margin:0 -20px 18px;padding:4px 20px 12px;scroll-padding-inline:20px;scroll-snap-type:x proximity}.rhx .ac-tabs::-webkit-scrollbar{display:none}.rhx button.ac-tab{flex:none;min-width:220px;scroll-snap-align:start}.rhx button.ac-tab.on{transform:none}.rhx button.ac-tab.on:after{display:none}.rhx .ac-p{grid-template-columns:1fr}.rhx .ac-im{min-height:0;aspect-ratio:16/9}.rhx .stats{grid-template-columns:1fr 1fr}.rhx .st:nth-child(2){border-right:0}.rhx .st:nth-child(-n+2){border-bottom:1px solid var(--ln)}.rhx .ft-g{grid-template-columns:1fr 1fr}}@media (max-width:600px){.rhx .util{display:none}.rhx .ht{font-size:34px}.rhx .h-tabs{gap:10px}.rhx button.h-tab span{display:none}.rhx .h-ctrl{gap:16px}.rhx .h-arr .cnt{display:none}.rhx button.ar{width:46px;height:46px}.rhx .fcard{max-width:240px;padding:10px 14px 10px 10px}.rhx .fcard .fi{width:38px;height:38px}.rhx .hbtns .btn{flex:1 1 100%;justify-content:center}.rhx .st{padding:28px 18px}.rhx .sti{width:48px;height:48px;margin-bottom:16px}.rhx .sti .ico{width:22px;height:22px}.rhx .ab-media{padding-bottom:60px}.rhx .ab-badge{left:12px;bottom:12px;max-width:200px}.rhx .wf{grid-template-columns:1fr}.rhx .ld-tag{left:8px;bottom:16px}.rhx .ld-fr{transform:translate(12px,12px)}.rhx .fbox{padding:22px}.rhx .fx li{flex-direction:column;align-items:flex-start;gap:8px}.rhx .cf-g{grid-template-columns:1fr}.rhx .bl-grid{grid-template-columns:1fr;gap:0}.rhx .bc{display:grid;grid-template-columns:120px minmax(0,1fr);gap:16px;align-items:center;border:0;border-bottom:1px solid var(--ln);border-radius:0;padding:16px 0;background:none}.rhx .bc:hover{transform:none;box-shadow:none}.rhx .bc .im{border-radius:10px}.rhx .bc .tx{padding:0}.rhx .bc .h3,.rhx .br .h3{font-size:15px;margin:4px 0 0}.rhx .bc .lnk{display:none}.rhx .br{grid-template-columns:120px minmax(0,1fr);gap:16px;padding:16px 0}.rhx .br .im{border-radius:10px}.rhx .lc{font-size:11px}.rhx button.ac-tab{min-width:200px;padding:12px 14px}.rhx button.ac-tab b{font-size:17px}.rhx .ac-tb{width:40px;height:40px}.rhx .ac-b ul{grid-template-columns:1fr}.rhx .ac-b .btn{width:100%;justify-content:center}.rhx .ac-bd{left:16px;bottom:14px;width:96px}.rhx .sv-b{padding:42px 22px 26px}.rhx .ft-g{grid-template-columns:1fr}.rhx .ft-b{flex-direction:column-reverse;align-items:flex-start}}@media (prefers-reduced-motion:reduce){.rhx *,.rhx *:before,.rhx *:after{animation:none!important;transition-duration:.01s!important;transition-delay:0s!important}.rhx.js [data-r]{opacity:1;transform:none;clip-path:none}.rhx.js .words .w{color:var(--nv)}.rhx.js .chips li{opacity:1;transform:none}}.rhx .sp-hero{position:relative;background:var(--dk);color:#c3d0dc;padding:clamp(40px,5vw,64px) 0 clamp(64px,8vw,110px);overflow:hidden}.rhx .sp-hero:before{content:"";position:absolute;inset:-40px;background-image:radial-gradient(rgba(111,195,204,.22) 1px,transparent 1.4px);background-size:26px 26px;animation:rhxDrift 30s linear infinite;-webkit-mask-image:linear-gradient(115deg,#000,transparent 55%);mask-image:linear-gradient(115deg,#000,transparent 55%)}.rhx .sp-crumb{position:relative;display:flex;flex-wrap:wrap;align-items:center;gap:10px;font-size:13.5px;font-weight:600;color:#8fa3b7;margin-bottom:clamp(28px,4vw,48px)}.rhx .sp-crumb a:hover{color:var(--tlt)}.rhx .sp-crumb .ico{width:14px;height:14px;opacity:.6}.rhx .sp-crumb span[aria-current]{color:#fff}.rhx .sp-hero-g{position:relative;display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.02fr);gap:clamp(36px,5vw,80px);align-items:center}.rhx .sp-hero .ht{font-size:clamp(36px,4.4vw,58px)}.rhx .sp-media{position:relative;padding:0 0 56px 56px}.rhx .sp-m1{border-radius:28px;overflow:hidden;aspect-ratio:5/4;box-shadow:0 40px 80px -40px #000000b3}.rhx .sp-m1 img,.rhx .sp-m2 img{width:100%;height:100%;object-fit:cover}.rhx .sp-m1 img{transform:scale(1.06);transition:transform 1.6s cubic-bezier(.2,.7,.2,1)}.rhx .sp-m1.in img,.rhx:not(.js) .sp-m1 img{transform:scale(1)}.rhx .sp-m2{position:absolute;left:0;bottom:0;width:42%;aspect-ratio:1/1;border-radius:22px;overflow:hidden;border:6px solid var(--dk);box-shadow:0 30px 60px -30px #000000b3}.rhx .sp-fc{position:absolute;right:-14px;top:34px;display:flex;align-items:center;gap:12px;background:#fff;color:var(--tx);border-radius:18px;padding:12px 18px 12px 12px;font-size:13px;line-height:1.4;max-width:250px;box-shadow:0 24px 50px -20px #00000080;animation:rhxBob 6s ease-in-out infinite}.rhx .sp-fc b{display:block;color:var(--nv);font-size:14px}.rhx .sp-fc .fi{width:44px;height:44px;border-radius:12px;background:#eaf3f4;color:var(--tl);display:grid;place-items:center;flex:none}.rhx .sp-sub{position:sticky;top:var(--hh, 70px);z-index:50;background:#fffffff5;-webkit-backdrop-filter:blur(10px);backdrop-filter:blur(10px);border-bottom:1px solid var(--ln)}.rhx .sp-sub .wrap{display:flex;align-items:center;gap:18px}.rhx .sp-sub-l{display:flex;gap:4px;overflow-x:auto;scrollbar-width:none;flex:1;min-width:0}.rhx .sp-sub-l::-webkit-scrollbar{display:none}.rhx .sp-sub-l a{position:relative;flex:none;padding:18px 14px;font-size:14px;font-weight:700;color:#6b7a8a;white-space:nowrap;transition:color .25s}.rhx .sp-sub-l a:after{content:"";position:absolute;left:14px;right:14px;bottom:-1px;height:3px;border-radius:3px 3px 0 0;background:var(--tl);transform:scaleX(0);transition:transform .35s}.rhx .sp-sub-l a:hover,.rhx .sp-sub-l a.on{color:var(--nv)}.rhx .sp-sub-l a.on:after{transform:scaleX(1)}.rhx .sp-sub .btn{padding:11px 20px;font-size:14px;flex:none}.rhx .sp-ov{display:grid;grid-template-columns:minmax(0,1.05fr) minmax(0,1fr);gap:clamp(40px,6vw,96px);align-items:center}.rhx .sp-ov-im{position:relative;border-radius:28px;overflow:hidden;aspect-ratio:4/4.4}.rhx .sp-ov-im img{width:100%;height:115%;object-fit:cover;margin-top:-7%}.rhx .sp-ov-q{position:absolute;left:20px;right:20px;bottom:20px;background:#0b1d33db;-webkit-backdrop-filter:blur(6px);backdrop-filter:blur(6px);color:#e2eaf1;border-radius:20px;padding:20px 22px;font-size:15px;line-height:1.55}.rhx .sp-ov-q b{display:block;color:#fff;font-size:16px;margin-bottom:4px}.rhx .sp-ov p.sm{margin-bottom:18px}.rhx .sp-pts{display:grid;gap:14px;margin:30px 0 34px}.rhx .sp-pt{display:flex;gap:16px;align-items:flex-start;padding:18px 20px;border:1px solid var(--ln);border-radius:18px;background:#fff;transition:border-color .3s,box-shadow .3s,transform .3s}.rhx .sp-pt:hover{border-color:#247c8759;box-shadow:0 20px 40px -26px #0b1d3359;transform:translate(4px)}.rhx .sp-pt .pi{width:44px;height:44px;border-radius:12px;background:#eaf3f4;color:var(--tl);display:grid;place-items:center;flex:none;transition:background .3s,color .3s}.rhx .sp-pt:hover .pi{background:var(--tl);color:#fff}.rhx .sp-pt b{display:block;color:var(--nv);font-size:16px;margin-bottom:2px}.rhx .sp-pt span.t{font-size:14.5px;line-height:1.55}.rhx .sp-gr{background:var(--gr)}.rhx .sp-hd{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:24px 60px;align-items:end;margin-bottom:52px}.rhx .sp-hd .h2{margin:0}.rhx .sp-x{display:grid;grid-template-columns:minmax(0,.8fr) minmax(0,1.5fr);gap:28px;align-items:start}.rhx .sp-xl{display:flex;flex-direction:column;gap:6px;position:sticky;top:calc(var(--hh, 70px) + 80px)}.rhx button.sp-xt{display:flex;align-items:center;gap:14px;width:100%;padding:16px 18px;border-radius:16px;font-size:15.5px;font-weight:700;color:var(--nv);line-height:1.35;transition:background .3s,color .3s,box-shadow .3s}.rhx button.sp-xt .nm{font-size:12px;font-weight:800;color:#a3b1be;letter-spacing:.06em;width:22px;flex:none;transition:color .3s}.rhx button.sp-xt .ico{width:18px;height:18px;margin-left:auto;opacity:0;transform:translate(-8px);transition:.3s}.rhx button.sp-xt:hover{background:#fff}.rhx button.sp-xt.on{background:var(--nv);color:#fff;box-shadow:0 20px 40px -22px #0b1d3399}.rhx button.sp-xt.on .nm{color:var(--tlt)}.rhx button.sp-xt.on .ico,.rhx button.sp-xt:hover .ico{opacity:1;transform:none}.rhx .sp-xps{position:relative;display:grid}.rhx .sp-xp{grid-area:1/1;background:#fff;border-radius:28px;overflow:hidden;box-shadow:0 30px 60px -40px #0b1d3359;opacity:0;visibility:hidden;transform:translateY(14px);transition:opacity .45s,transform .55s cubic-bezier(.2,.7,.2,1),visibility 0s .45s}.rhx .sp-xp:not(.on){position:absolute;left:0;right:0;top:0}.rhx .sp-xp.on{opacity:1;visibility:visible;transform:none;transition:opacity .45s,transform .55s cubic-bezier(.2,.7,.2,1)}.rhx .sp-xim{position:relative;aspect-ratio:16/8;overflow:hidden}.rhx .sp-xim img{width:100%;height:100%;object-fit:cover;transform:scale(1.08);transition:transform 1.4s cubic-bezier(.2,.7,.2,1)}.rhx .sp-xp.on .sp-xim img{transform:scale(1)}.rhx .sp-xim .k{position:absolute;left:20px;top:20px;background:#0b1d33cc;color:#fff;font-size:12px;font-weight:800;letter-spacing:.1em;text-transform:uppercase;padding:8px 14px;border-radius:999px}.rhx .sp-xb{padding:clamp(24px,3vw,40px)}.rhx .sp-xb>p{margin-bottom:22px}.rhx .sp-xb ul{display:grid;grid-template-columns:1fr 1fr;gap:12px 26px;margin-bottom:8px}.rhx .sp-xb li,.rhx .sp-for li{display:flex;gap:10px;font-size:15px;line-height:1.5}.rhx .sp-xb li .ico,.rhx .sp-for li .ico{width:18px;height:18px;color:var(--tl);stroke-width:2.4;margin-top:2px}.rhx .sp-std{background:var(--nv);color:#c3d0dc;overflow:hidden}.rhx .sp-std .lead{color:#c3d0dc}.rhx .sp-std-g{display:grid;grid-template-columns:minmax(0,1.25fr) minmax(0,1fr);gap:clamp(28px,4vw,56px);align-items:stretch}.rhx .sp-grp+.sp-grp{margin-top:30px}.rhx .sp-grp h3{font-size:12px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:var(--tlt);margin-bottom:14px}.rhx .sp-chips{display:flex;flex-wrap:wrap;gap:10px}.rhx button.sp-sc{display:inline-flex;align-items:center;gap:10px;padding:10px 16px 10px 10px;border-radius:999px;background:#ffffff0d;border:1px solid rgba(255,255,255,.14);color:#e2eaf1;font-size:14px;font-weight:600;transition:background .3s,border-color .3s,transform .3s}.rhx button.sp-sc b{display:inline-grid;place-items:center;min-width:46px;height:28px;padding:0 8px;border-radius:999px;background:#6fc3cc24;color:var(--tlt);font-size:12px;letter-spacing:.06em}.rhx button.sp-sc:hover{border-color:#6fc3cc99;transform:translateY(-2px)}.rhx button.sp-sc.on{background:var(--tl);border-color:var(--tl);color:#fff}.rhx button.sp-sc.on b{background:#fff3;color:#fff}.rhx .sp-sd{position:relative;background:#ffffff0a;border:1px solid rgba(255,255,255,.12);border-radius:28px;padding:clamp(26px,3vw,40px);display:flex;flex-direction:column}.rhx .sp-sd .code{font-size:clamp(54px,6vw,84px);font-weight:800;line-height:1;letter-spacing:-.03em;color:transparent;-webkit-text-stroke:1.5px var(--tlt);margin-bottom:18px}.rhx .sp-sd .h3{color:#fff;font-size:24px}.rhx .sp-sd p{font-size:15.5px;margin-bottom:22px}.rhx .sp-sd .fx-in{animation:spIn .5s cubic-bezier(.2,.7,.2,1)}.rhx .sp-sd small{margin-top:auto;display:block;font-size:12.5px;line-height:1.55;color:#8fa3b7;border-top:1px solid rgba(255,255,255,.1);padding-top:16px}.rhx .sp-ck{display:grid;grid-template-columns:minmax(0,1.35fr) minmax(0,1fr);gap:clamp(28px,4vw,56px);align-items:start}.rhx .sp-ckl{display:grid;grid-template-columns:1fr 1fr;gap:12px}.rhx label.sp-ci{position:relative;display:flex;gap:14px;align-items:flex-start;padding:18px;background:#fff;border:1px solid var(--ln);border-radius:18px;cursor:pointer;font-size:14.5px;line-height:1.5;transition:border-color .3s,box-shadow .3s,background .3s}.rhx label.sp-ci:hover{border-color:#247c8766}.rhx label.sp-ci input{position:absolute;opacity:0;pointer-events:none}.rhx label.sp-ci .bx{width:24px;height:24px;border-radius:8px;border:2px solid #C9D5DD;display:grid;place-items:center;flex:none;color:#fff;transition:background .25s,border-color .25s}.rhx label.sp-ci .bx .ico{width:14px;height:14px;stroke-width:3;transform:scale(0);transition:transform .25s cubic-bezier(.3,1.6,.5,1)}.rhx label.sp-ci b{display:block;color:var(--nv);font-size:15px}.rhx label.sp-ci input:checked~.bx{background:var(--tl);border-color:var(--tl)}.rhx label.sp-ci input:checked~.bx .ico{transform:scale(1)}.rhx label.sp-ci:has(input:checked){border-color:var(--tl);box-shadow:0 16px 34px -24px #247c87b3}.rhx label.sp-ci input:focus-visible~.bx{outline:2px solid var(--tl);outline-offset:3px}.rhx .sp-res{position:sticky;top:calc(var(--hh, 70px) + 80px);background:var(--nv);color:#c3d0dc;border-radius:28px;padding:clamp(26px,3vw,38px);text-align:center}.rhx .sp-ring{position:relative;width:150px;height:150px;margin:0 auto 22px}.rhx .sp-ring svg{width:150px;height:150px;transform:rotate(-90deg)}.rhx .sp-ring circle{fill:none;stroke-width:8}.rhx .sp-ring .bg{stroke:#ffffff1a}.rhx .sp-ring .fg{stroke:var(--tlt);stroke-linecap:round;stroke-dasharray:402.1;stroke-dashoffset:calc(402.1 - 402.1 * var(--ck, 0));transition:stroke-dashoffset .7s cubic-bezier(.2,.7,.2,1)}.rhx .sp-ring .v{position:absolute;inset:0;display:grid;place-content:center;color:#fff;font-size:40px;font-weight:800;line-height:1}.rhx .sp-ring .v small{display:block;font-size:13px;font-weight:600;color:#8fa3b7;margin-top:6px}.rhx .sp-res .h3{color:#fff}.rhx .sp-res p{font-size:15px;margin-bottom:24px;min-height:4.6em}.rhx .sp-res .btn{width:100%;justify-content:center}.rhx .sp-res small{display:block;margin-top:16px;font-size:12px;color:#8fa3b7}.rhx .sp-for{display:grid;grid-template-columns:repeat(4,1fr);gap:18px}.rhx .sp-fcd{position:relative;border:1px solid var(--ln);border-radius:24px;padding:28px 24px;background:#fff;overflow:hidden;transition:transform .4s cubic-bezier(.2,.7,.2,1),box-shadow .4s,border-color .4s}.rhx .sp-fcd:before{content:"";position:absolute;left:0;right:0;top:0;height:3px;background:var(--tl);transform:scaleX(0);transform-origin:left;transition:transform .5s cubic-bezier(.7,0,.2,1)}.rhx .sp-fcd:hover{transform:translateY(-6px);box-shadow:0 30px 50px -30px #0b1d3366;border-color:transparent}.rhx .sp-fcd:hover:before{transform:scaleX(1)}.rhx .sp-fcd .pi{width:52px;height:52px;border-radius:14px;background:#eaf3f4;color:var(--tl);display:grid;place-items:center;margin-bottom:20px;transition:background .3s,color .3s}.rhx .sp-fcd:hover .pi{background:var(--nv);color:#fff}.rhx .sp-fcd .h3{font-size:18px}.rhx .sp-fcd p{font-size:14.5px;line-height:1.6}.rhx .sp-rel{display:grid;grid-template-columns:repeat(4,1fr);gap:18px}.rhx a.sp-rc{display:flex;flex-direction:column;background:#fff;border-radius:24px;padding:26px 24px 24px;border:1px solid var(--ln);transition:transform .4s cubic-bezier(.2,.7,.2,1),box-shadow .4s}.rhx a.sp-rc:hover{transform:translateY(-6px);box-shadow:0 30px 50px -30px #0b1d3366}.rhx .sp-rc .bd{width:76px;height:76px;border-radius:50%;background:var(--gr);display:grid;place-items:center;margin-bottom:20px;transition:transform .5s cubic-bezier(.3,1.4,.5,1)}.rhx a.sp-rc:hover .bd{transform:rotate(-8deg) scale(1.06)}.rhx .sp-rc .bd img{width:58px;height:58px;object-fit:contain}.rhx .sp-rc b.k{font-size:12px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:var(--tl);margin-bottom:6px}.rhx .sp-rc .h3{font-size:18px}.rhx .sp-rc p{font-size:14.5px;line-height:1.6;margin-bottom:18px}.rhx .sp-rc .lnk{margin-top:auto;font-size:14px}.rhx a.sp-rc:hover .lnk .ico{transform:translate(5px)}.rhx .sp-faq-g{display:grid;grid-template-columns:minmax(0,.8fr) minmax(0,1.4fr);gap:clamp(32px,5vw,80px);align-items:start}.rhx .sp-faq details{border-bottom:1px solid var(--ln)}.rhx .sp-faq details:first-child{border-top:1px solid var(--ln)}.rhx .sp-faq summary{list-style:none;display:flex;align-items:center;justify-content:space-between;gap:20px;padding:22px 0;cursor:pointer;font-size:17px;font-weight:700;color:var(--nv);transition:color .25s}.rhx .sp-faq summary::-webkit-details-marker{display:none}.rhx .sp-faq summary:hover{color:var(--tl)}.rhx .sp-faq summary .pm{position:relative;width:34px;height:34px;border-radius:50%;background:var(--gr);flex:none;transition:background .3s,transform .4s}.rhx .sp-faq summary .pm:before,.rhx .sp-faq summary .pm:after{content:"";position:absolute;left:50%;top:50%;width:12px;height:2px;margin:-1px 0 0 -6px;background:var(--nv);border-radius:2px;transition:transform .35s,background .3s}.rhx .sp-faq summary .pm:after{transform:rotate(90deg)}.rhx .sp-faq details[open] summary .pm{background:var(--tl);transform:rotate(180deg)}.rhx .sp-faq details[open] summary .pm:before,.rhx .sp-faq details[open] summary .pm:after{background:#fff}.rhx .sp-faq details[open] summary .pm:after{transform:rotate(0)}.rhx .sp-faq .ans{padding:0 54px 24px 0;font-size:15.5px;animation:spIn .45s cubic-bezier(.2,.7,.2,1)}.rhx .sp-note{margin-top:28px;font-size:13px;line-height:1.6;color:#6b7a8a;padding:16px 20px;background:var(--gr);border-radius:14px}.rhx .mm a.cur{background:var(--gr)}.rhx .mm a.cur span.mi{background:var(--tl);color:#fff}@keyframes spIn{0%{opacity:0;transform:translateY(8px)}to{opacity:1;transform:none}}@media (max-width:1100px){.rhx .sp-for,.rhx .sp-rel{grid-template-columns:1fr 1fr}}@media (max-width:960px){.rhx .sp-hero-g,.rhx .sp-ov,.rhx .sp-hd,.rhx .sp-x,.rhx .sp-std-g,.rhx .sp-ck,.rhx .sp-faq-g{grid-template-columns:1fr}.rhx .sp-media{padding:0 0 40px 40px;max-width:640px}.rhx .sp-fc{right:8px;top:18px}.rhx .sp-ov-im{aspect-ratio:4/3}.rhx .sp-xl{position:static;flex-direction:row;overflow-x:auto;scrollbar-width:none;margin:0 -20px;padding:0 20px 4px;gap:8px}.rhx .sp-xl::-webkit-scrollbar{display:none}.rhx button.sp-xt{width:auto;flex:none;white-space:nowrap;padding:11px 18px;font-size:14px;border-radius:999px;background:#fff;border:1px solid var(--ln)}.rhx button.sp-xt.on{border-color:var(--nv)}.rhx button.sp-xt .ico{display:none}.rhx button.sp-xt .nm{width:auto}.rhx .sp-res{position:static}}@media (max-width:600px){.rhx .sp-hero .ht{font-size:34px}.rhx .sp-media{padding:0 0 34px 28px}.rhx .sp-fc{display:none}.rhx .sp-xim{aspect-ratio:16/10}.rhx .sp-xb ul,.rhx .sp-ckl,.rhx .sp-for,.rhx .sp-rel{grid-template-columns:1fr}.rhx .sp-faq summary{font-size:16px}.rhx .sp-chips{flex-wrap:nowrap;overflow-x:auto;scrollbar-width:none;margin:0 -20px;padding:2px 20px 6px}.rhx .sp-chips::-webkit-scrollbar{display:none}.rhx button.sp-sc{flex:none;white-space:nowrap}.rhx .sp-sd .code{font-size:54px}.rhx .sp-faq .ans{padding-right:0}.rhx .sp-ov-q{left:12px;right:12px;bottom:12px;padding:16px}}.rhx .sp-std-ph{position:relative;isolation:isolate}.rhx .sp-std-ph .sp-bgim{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:.12;z-index:-1;filter:grayscale(.4)}.rhx .sp-std-ph .wrap{position:relative}.rhx .sp-rc .bd .ico{width:30px;height:30px;color:var(--tl)}.rhx a.sp-rc:hover .bd{background:#eaf3f4}.rhx .sp-ed-g{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.15fr);gap:clamp(32px,5vw,72px);align-items:center}.rhx .sp-edl{list-style:none;margin:26px 0 30px;padding:0;display:grid;gap:14px}.rhx .sp-edl li{display:flex;gap:12px;font-size:15.5px;line-height:1.6}.rhx .sp-edl li b{display:block;color:var(--nv);font-weight:800}.rhx .sp-edl li .ico{flex:none;width:22px;height:22px;padding:4px;border-radius:50%;background:#eaf3f4;color:var(--tl);stroke-width:2.6;margin-top:2px}.rhx .sp-edm{display:grid;grid-template-columns:1fr 1fr;gap:12px}.rhx .sp-edt{position:relative;margin:0;border-radius:20px;overflow:hidden;aspect-ratio:4/3;background:var(--nv);isolation:isolate}.rhx .sp-edt:before{content:"";position:absolute;inset:-24px;background:var(--bgi) center/cover no-repeat;filter:blur(18px) saturate(1.1);opacity:.55;z-index:-1}.rhx .sp-edt img{position:relative;width:100%;height:100%;object-fit:contain;display:block}.rhx .sp-edt.big{grid-column:1/-1;aspect-ratio:16/10}.rhx .sp-edm.n2 .sp-edt:not(.big),.rhx .sp-edm.n4 .sp-edt:last-of-type{grid-column:1/-1;aspect-ratio:16/10}.rhx .sp-edc{grid-column:1/-1;display:inline-flex;align-items:center;justify-self:start;gap:10px;margin-top:4px;padding:11px 18px;border-radius:999px;background:#eaf3f4;color:var(--nv);font-size:13px;font-weight:700;line-height:1.35}.rhx .sp-edc .ico{flex:none;width:18px;height:18px;color:var(--tl)}@media (max-width:960px){.rhx .sp-ed-g{grid-template-columns:1fr}}@media (max-width:600px){.rhx .sp-edm{gap:8px}.rhx .sp-edt{border-radius:14px}.rhx .sp-edc{border-radius:16px}}.rhx .sp-rm{display:grid;grid-template-columns:minmax(0,1.1fr) minmax(0,1fr);gap:clamp(28px,4vw,56px);align-items:start}.rhx .sp-rml{display:grid;grid-template-columns:1fr 1fr;gap:8px;counter-reset:rm}.rhx button.sp-rmt{display:flex;align-items:center;gap:12px;width:100%;padding:10px 14px 10px 10px;border-radius:14px;background:#ffffff0a;border:1px solid rgba(255,255,255,.12);color:#e2eaf1;font-size:14px;font-weight:600;line-height:1.3;text-align:left;transition:background .3s,border-color .3s,transform .3s}.rhx button.sp-rmt .n{flex:none;display:grid;place-items:center;width:34px;height:34px;border-radius:50%;background:#6fc3cc24;color:var(--tlt);font-size:12.5px;font-weight:800;transition:background .3s,color .3s}.rhx button.sp-rmt:hover{border-color:#6fc3cc99;transform:translateY(-2px)}.rhx button.sp-rmt.on{background:var(--tl);border-color:var(--tl);color:#fff}.rhx button.sp-rmt.on .n{background:#fff;color:var(--tl)}.rhx button.sp-rmt.dn:not(.on) .n{background:#6fc3cc52;color:#fff}.rhx .sp-rmd{position:sticky;top:calc(var(--hh, 70px) + 80px);background:#ffffff0a;border:1px solid rgba(255,255,255,.12);border-radius:28px;padding:clamp(26px,3vw,40px);display:flex;flex-direction:column}.rhx .sp-rmp{display:none}.rhx .sp-rmp.on{display:block;animation:spIn .5s cubic-bezier(.2,.7,.2,1)}.rhx .sp-rmh{display:flex;align-items:center;justify-content:space-between;margin-bottom:14px}.rhx .sp-rmh .code{font-size:clamp(54px,6vw,84px);font-weight:800;line-height:1;letter-spacing:-.03em;color:transparent;-webkit-text-stroke:1.5px var(--tlt)}.rhx .sp-rmh .pi{display:grid;place-items:center;width:58px;height:58px;border-radius:18px;background:#6fc3cc1f;color:var(--tlt)}.rhx .sp-rmh .pi .ico{width:28px;height:28px}.rhx .sp-rmp .k{display:block;font-size:12px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:var(--tlt);margin-bottom:8px}.rhx .sp-rmp .h3{color:#fff;font-size:24px}.rhx .sp-rmp h4{margin:18px 0 10px;font-size:13px;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:#8fa3b7}.rhx .sp-rmp ul{list-style:none;margin:0;padding:0;display:grid;gap:9px}.rhx .sp-rmp li{display:flex;gap:10px;font-size:15px;line-height:1.55;color:#d5dfe8}.rhx .sp-rmp li .ico{flex:none;width:18px;height:18px;margin-top:3px;color:var(--tlt);stroke-width:2.4}.rhx .sp-rmo{display:flex;gap:14px;align-items:center;margin-top:22px;padding:16px 18px;border-radius:18px;background:#6fc3cc1a;border:1px solid rgba(111,195,204,.28);color:#fff;font-weight:700;font-size:15.5px;line-height:1.4}.rhx .sp-rmo b{display:block;font-size:11.5px;letter-spacing:.14em;text-transform:uppercase;color:var(--tlt);margin-bottom:3px}.rhx .sp-rmo .fi{flex:none;display:grid;place-items:center;width:44px;height:44px;border-radius:50%;background:var(--tl);color:#fff}.rhx .sp-rmo .fi .ico{width:22px;height:22px}.rhx .sp-rmf{display:flex;align-items:center;gap:10px;margin-top:24px;padding-top:18px;border-top:1px solid rgba(255,255,255,.1)}.rhx .sp-rmb{flex:1;height:4px;border-radius:4px;background:#ffffff1f;overflow:hidden}.rhx .sp-rmb i{display:block;height:100%;width:100%;background:var(--tlt);transform-origin:left;transform:scaleX(var(--rp, .0714));transition:transform .5s cubic-bezier(.2,.7,.2,1)}.rhx button.sp-rmv{display:grid;place-items:center;width:44px;height:44px;border-radius:50%;border:1px solid rgba(255,255,255,.2);color:#fff;transition:background .3s,border-color .3s}.rhx button.sp-rmv:hover{background:var(--tl);border-color:var(--tl)}.rhx button.sp-rmv .ico{width:18px;height:18px}.rhx .sp-rmn{margin:28px 0 0;font-size:13px;font-style:italic;color:#8fa3b7;text-align:center}@media (max-width:960px){.rhx .sp-rm{grid-template-columns:1fr}.rhx .sp-rml{display:flex;overflow-x:auto;scrollbar-width:none;margin:0 -20px;padding:2px 20px 6px}.rhx .sp-rml::-webkit-scrollbar{display:none}.rhx button.sp-rmt{flex:none;width:auto;white-space:nowrap}.rhx .sp-rmd{position:relative;top:0}.rhx .sp-rmh .code{font-size:54px}}
RHX_CSS;
	}

	/** Minified JS. */
	function rhx_hco_js() {
		return <<<'RHX_JS'
(function(){var i=document.getElementById("rhx");if(!i||i.dataset.ready)return;i.dataset.ready="1",i.classList.add("js");var v=window.matchMedia&&matchMedia("(prefers-reduced-motion: reduce)").matches;function f(t,e){return(e||i).querySelector(t)}function c(t,e){return Array.prototype.slice.call((e||i).querySelectorAll(t))}var l=document.getElementById("rhx-hd"),x=f("#sp-sub");function E(){return l?Math.max(0,l.getBoundingClientRect().bottom):0}function y(){i.style.setProperty("--hh",(l?Math.round(E()):70)+"px")}function B(t){var e=E()+(x&&t!==i&&t.id!=="sp-top"?x.offsetHeight:0),n=t.getBoundingClientRect().top+window.pageYOffset-e+1;window.scrollTo({top:n,behavior:v?"auto":"smooth"})}c('a[href^="#"]').forEach(function(t){t.addEventListener("click",function(e){var n=t.getAttribute("href");if(n==="#"){e.preventDefault(),D(),(t.closest(".nav")||t.closest(".ft"))&&B(i);return}var r=document.querySelector(n);r&&(e.preventDefault(),D(),B(r))})});function D(){if(l){l.classList.remove("open");var t=l.querySelector(".burger");t&&t.setAttribute("aria-expanded","false")}}function F(t){t.classList.add("in");var e=parseFloat(getComputedStyle(t).getPropertyValue("--d"))||0;setTimeout(function(){t.removeAttribute("data-r")},1300+e*1e3)}var W=c("[data-r]");if("IntersectionObserver"in window){var q=new IntersectionObserver(function(t){t.forEach(function(e){e.isIntersecting&&((e.target._rx||[e.target]).forEach(F),q.unobserve(e.target))})},{threshold:.14,rootMargin:"0px 0px -6% 0px"});W.forEach(function(t){var e=/^mask/.test(t.dataset.r||"")?t.parentNode:t;e._rx=e._rx||[],e._rx.push(t),q.observe(e)})}else W.forEach(F);var s=c(".sp-xt"),H=c(".sp-xp"),g=0,A;function b(t){if(t!==g){s[g].classList.remove("on"),s[g].setAttribute("aria-selected","false"),s[g].tabIndex=-1,H[g].classList.remove("on"),g=t,s[t].classList.add("on"),s[t].setAttribute("aria-selected","true"),s[t].tabIndex=0,H[t].classList.add("on");var e=s[t].parentNode;e.scrollWidth>e.clientWidth&&e.scrollTo({left:s[t].offsetLeft-20,behavior:v?"auto":"smooth"})}}s.forEach(function(t,e){t.addEventListener("click",function(){b(e)}),t.addEventListener("mouseenter",function(){window.innerWidth>960&&(clearTimeout(A),A=setTimeout(function(){b(e)},140))}),t.addEventListener("mouseleave",function(){clearTimeout(A)}),t.addEventListener("keydown",function(n){var r=n.key,o=null;(r==="ArrowDown"||r==="ArrowRight")&&(o=(e+1)%s.length),(r==="ArrowUp"||r==="ArrowLeft")&&(o=(e-1+s.length)%s.length),r==="Home"&&(o=0),r==="End"&&(o=s.length-1),o!==null&&(n.preventDefault(),b(o),s[o].focus())})});var N=c(".sp-sc"),m=f(".sp-sdi");N.forEach(function(t){function e(){t.classList.contains("on")||(N.forEach(function(n){n.classList.toggle("on",n===t),n.setAttribute("aria-pressed",n===t?"true":"false")}),f(".code",m).textContent=t.querySelector("b").textContent,f(".h3",m).textContent=t.dataset.n,f("p",m).textContent=t.dataset.t,m.classList.remove("fx-in"),m.offsetWidth,m.classList.add("fx-in"))}t.setAttribute("aria-pressed",t.classList.contains("on")?"true":"false"),t.addEventListener("click",e),t.addEventListener("mouseenter",function(){window.innerWidth>960&&e()})});var a=c(".sp-rmt"),O=c(".sp-rmp"),S=f(".sp-rmd"),w=0;function k(t,e){if(a.length){t=(t+a.length)%a.length,a[w].classList.remove("on"),a[w].setAttribute("aria-selected","false"),a[w].tabIndex=-1,O[w].classList.remove("on"),w=t,a.forEach(function(r,o){r.classList.toggle("dn",o<t)}),a[t].classList.add("on"),a[t].setAttribute("aria-selected","true"),a[t].tabIndex=0,O[t].classList.add("on"),S.style.setProperty("--rp",((t+1)/a.length).toFixed(4)),e&&a[t].focus();var n=a[t].parentNode;n.scrollWidth>n.clientWidth+4&&n.scrollTo({left:a[t].offsetLeft-20,behavior:v?"auto":"smooth"})}}a.forEach(function(t,e){t.addEventListener("click",function(){k(e)}),t.addEventListener("keydown",function(n){var r=n.key,o=null;(r==="ArrowDown"||r==="ArrowRight")&&(o=e+1),(r==="ArrowUp"||r==="ArrowLeft")&&(o=e-1),r==="Home"&&(o=0),r==="End"&&(o=a.length-1),o!==null&&(n.preventDefault(),k(o,!0))})}),c(".sp-rmv").forEach(function(t){t.addEventListener("click",function(){k(w+ +t.dataset.v)})}),S&&S.style.setProperty("--rp",(1/a.length).toFixed(4));var R=c(".sp-ci input"),h=f("#sp-res"),z=[["Getting started","A baseline gap assessment is usually the most practical first step. It shows where you stand and what to prioritize."],["Building foundations","Some foundations are in place. A structured gap assessment and roadmap can help focus the next phase of work."],["Gaining momentum","Good progress. Tracers and a focused mock survey can confirm readiness and highlight the remaining gaps."],["Approaching survey","Most areas are in place. Final readiness reviews, survey-day preparation and sustainment planning are the natural next steps."]];try{h&&h.dataset.m&&(z=JSON.parse(h.dataset.m))}catch{}function Y(){var t=R.filter(function(n){return n.checked}).length;h.style.setProperty("--ck",(t/R.length).toFixed(3)),f(".sp-n",h).textContent=t;var e=z[t===0?0:t<=3?1:t<=6?2:3];f(".sp-rt",h).textContent=e[0],f(".sp-rp",h).textContent=e[1]}R.forEach(function(t){t.addEventListener("change",Y)});var G=c(".sp-faq details");G.forEach(function(t){t.addEventListener("toggle",function(){t.open&&G.forEach(function(e){e!==t&&(e.open=!1)})})}),f("#rhx-form").addEventListener("submit",function(t){t.preventDefault()});var C=f("#rhx-ap"),X=c(".ap-s"),j=c("[data-px]"),L=c(".sp-sub-l a"),J=L.map(function(t){return i.querySelector(t.getAttribute("href"))}),_=-1,T=!1;function U(){T=!1,y();var t=window.innerHeight,e=window.pageYOffset,n=i.getBoundingClientRect().top+e,r=i.offsetHeight,o=Math.min(Math.max((e-n)/(r-t),0),1);if(i.style.setProperty("--sp",o.toFixed(4)),C){var M=C.getBoundingClientRect(),P=Math.min(Math.max((t*.78-M.top)/(M.height*.9),0),1);v&&(P=M.top<t?1:0),C.style.setProperty("--p",P.toFixed(3)),X.forEach(function(d,u){d.classList.toggle("on",P>=u/(X.length-1)-.02)})}var K=E()+(x?x.offsetHeight:0)+t*.25,p=0;if(J.forEach(function(d,u){d&&d.getBoundingClientRect().top<=K&&(p=u)}),p!==_){_=p,L.forEach(function(d,u){d.classList.toggle("on",u===p),u===p?d.setAttribute("aria-current","true"):d.removeAttribute("aria-current")});var I=L[p].parentNode;I.scrollWidth>I.clientWidth&&I.scrollTo({left:L[p].offsetLeft-20,behavior:v?"auto":"smooth"})}!v&&window.innerWidth>960&&j.forEach(function(d){var u=d.parentNode.getBoundingClientRect();if(!(u.bottom<0||u.top>t)){var Q=u.top+u.height/2-t/2;d.style.transform="translate3d(0,"+(Q*-+d.dataset.px).toFixed(1)+"px,0)"}})}function $(){T||(T=!0,requestAnimationFrame(U))}window.addEventListener("scroll",$,{passive:!0}),window.addEventListener("resize",function(){y(),$()}),l&&"ResizeObserver"in window&&new ResizeObserver(y).observe(l),y(),U()})();
RHX_JS;
	}

	/** Markup. {{RHX_...}} placeholders are filled in when the shortcode renders. */
	function rhx_hco_markup() {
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
            <nav class="sp-crumb" aria-label="Breadcrumb"><a href="/">Home</a><svg class="ico"><use href="#rx-right"/></svg><a href="/#rhx-services">Services</a><svg class="ico"><use href="#rx-right"/></svg><span aria-current="page">Hospital Commissioning &amp; Operations</span></nav>
            <div class="sp-hero-g">
                <div>
                    <span class="tag" data-r="up"><i></i>Service 05 · Commissioning</span>
                    <h1 class="ht" data-r="up" style="--d:.08s">Hospital Commissioning &amp; <em>Operations</em></h1>
                    <p class="hp" data-r="up" style="--d:.16s">Commissioning and recommissioning of healthcare facilities through a 14-phase road map, from governance and regulatory readiness to a safe operational launch, with a defined output at every phase.</p>
                    <div class="hbtns" data-r="up" style="--d:.24s"><a class="btn" href="#rhx-cta">Schedule a Consultation <svg class="ico"><use href="#rx-arrow"/></svg></a><a class="btn gh" href="#sp-scope">What We Cover</a></div>
                    <div class="ticks" data-r="up" style="--d:.32s"><span><svg class="ico"><use href="#rx-check"/></svg>14-phase road map</span><span><svg class="ico"><use href="#rx-check"/></svg>Go/No-Go assessment</span><span><svg class="ico"><use href="#rx-check"/></svg>30/60/90-day surveillance</span></div>
                </div>
                <div class="sp-media">
                    <div class="sp-m1" data-r="zoom"><img src="{{RHX_UPLOADS}}2026/12/modern-architecture-with-blue-sky-and-glass-facade-2026-09-22-10-22-02-utc.jpg" alt="Modern healthcare building with a glass facade" fetchpriority="high"></div>
                    <div class="sp-m2" data-r="up" style="--d:.3s"><img src="{{RHX_UPLOADS}}2026/12/surgical-operating-room-with-advanced-medical-equi-2026-09-24-12-47-14-utc.jpg" alt="Fully equipped operating room ready for use"></div>
                    <div class="sp-fc" data-r="right" style="--d:.45s"><span class="fi"><svg class="ico"><use href="#rx-build"/></svg></span><span><b>Ready before day one</b>A defined output at every phase of commissioning</span></div>
                </div>
            </div>
        </div>
    </section>

    <!-- IN-PAGE NAV -->
    <div class="sp-sub" id="sp-sub">
        <div class="wrap">
            <nav class="sp-sub-l" aria-label="On this page">
                <a href="#sp-overview" class="on">Overview</a><a href="#sp-scope">What We Cover</a><a href="#sp-roadmap">Road Map</a><a href="#sp-journey">Stages</a><a href="#sp-check">Self-Check</a><a href="#sp-for">Who It's For</a><a href="#sp-edu">Staff Training</a><a href="#sp-faq">FAQ</a>
            </nav>
        </div>
    </div>

    <!-- OVERVIEW -->
    <section class="sec" id="sp-overview">
        <div class="wrap sp-ov">
            <div class="sp-ov-im" data-r="mask"><img data-px="0.06" src="{{RHX_UPLOADS}}2026/12/medical-staff-at-a-clinic-s-reception-desk-2026-09-24-22-54-44-utc.jpg" alt="Staff at the reception of a new healthcare facility" loading="lazy" decoding="async">
                <div class="sp-ov-q" data-r="up" style="--d:.5s"><b>Open safely, not just on time</b>Every system, policy and team is tested before the first patient arrives.</div>
            </div>
            <div>
                <span class="eye" data-r="up">Service Overview</span>
                <h2 class="h2" data-r="up" style="--d:.08s">From Building to a <em>Safe, Working Hospital</em></h2>
                <p class="lead" data-r="up" style="--d:.16s">Opening or reopening a healthcare facility means much more than finishing construction. We guide owners and leadership teams through commissioning, so that the building, equipment, people and processes are all ready for safe patient care.</p>
                <p class="sm" data-r="up" style="--d:.2s">Our 14-phase road map covers governance, regulatory approvals, infrastructure, infection prevention, equipment, clinical services, policies, workforce, supply chain, emergency testing and simulation, through to a Go/No-Go decision, a controlled opening and post-opening surveillance.</p>
                <div class="sp-pts">
                    <div class="sp-pt" data-r="right"><span class="pi"><svg class="ico"><use href="#rx-steps"/></svg></span><span><b>A structured road map</b><span class="t">14 phases, each with clear key activities and an expected output.</span></span></div>
                    <div class="sp-pt" data-r="right" style="--d:.1s"><span class="pi"><svg class="ico"><use href="#rx-shield"/></svg></span><span><b>Safety built in</b><span class="t">Infection prevention, life safety and emergency readiness verified before opening.</span></span></div>
                    <div class="sp-pt" data-r="right" style="--d:.2s"><span class="pi"><svg class="ico"><use href="#rx-chart"/></svg></span><span><b>Measured launch</b><span class="t">A Go/No-Go recommendation, then a 30/60/90-day performance dashboard.</span></span></div>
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
                    <h2 class="h2" data-r="up" style="--d:.08s">End-to-End <em>Commissioning</em> Support</h2>
                </div>
                <p class="lead" data-r="up" style="--d:.16s">Support covers new facilities, recommissioning after renovation or closure, and new service lines. Select an area to see what it typically includes.</p>
            </div>
            <div class="sp-x">
                <div class="sp-xl" role="tablist" aria-label="Commissioning support areas" data-r="left">
                    <button type="button" class="sp-xt on" role="tab" aria-selected="true" id="sp-xt0" aria-controls="sp-xp0"><span class="nm">01</span>Governance &amp; Regulatory Readiness<svg class="ico"><use href="#rx-arrow"/></svg></button>
                    <button type="button" class="sp-xt" role="tab" aria-selected="false" tabindex="-1" id="sp-xt1" aria-controls="sp-xp1"><span class="nm">02</span>Facility &amp; Infrastructure Verification<svg class="ico"><use href="#rx-arrow"/></svg></button>
                    <button type="button" class="sp-xt" role="tab" aria-selected="false" tabindex="-1" id="sp-xt2" aria-controls="sp-xp2"><span class="nm">03</span>Infection Prevention &amp; Environment<svg class="ico"><use href="#rx-arrow"/></svg></button>
                    <button type="button" class="sp-xt" role="tab" aria-selected="false" tabindex="-1" id="sp-xt3" aria-controls="sp-xp3"><span class="nm">04</span>Equipment &amp; Technology<svg class="ico"><use href="#rx-arrow"/></svg></button>
                    <button type="button" class="sp-xt" role="tab" aria-selected="false" tabindex="-1" id="sp-xt4" aria-controls="sp-xp4"><span class="nm">05</span>Clinical Services &amp; Policies<svg class="ico"><use href="#rx-arrow"/></svg></button>
                    <button type="button" class="sp-xt" role="tab" aria-selected="false" tabindex="-1" id="sp-xt5" aria-controls="sp-xp5"><span class="nm">06</span>Workforce &amp; Supply Chain<svg class="ico"><use href="#rx-arrow"/></svg></button>
                    <button type="button" class="sp-xt" role="tab" aria-selected="false" tabindex="-1" id="sp-xt6" aria-controls="sp-xp6"><span class="nm">07</span>Emergency Testing &amp; Simulation<svg class="ico"><use href="#rx-arrow"/></svg></button>
                    <button type="button" class="sp-xt" role="tab" aria-selected="false" tabindex="-1" id="sp-xt7" aria-controls="sp-xp7"><span class="nm">08</span>Opening &amp; Operations<svg class="ico"><use href="#rx-arrow"/></svg></button>
                </div>
                <div class="sp-xps" data-r="up" style="--d:.15s">
                    <div class="sp-xp on" role="tabpanel" id="sp-xp0" aria-labelledby="sp-xt0">
                        <div class="sp-xim"><img src="{{RHX_UPLOADS}}2026/12/emergency-room-entrance-at-medical-center-at-night-2026-09-25-02-36-57-utc.jpg" alt="Emergency entrance of a medical center at night" loading="lazy"><span class="k">01 · Governance</span></div>
                        <div class="sp-xb"><h3 class="h3">Governance &amp; Regulatory Readiness</h3>
                            <p>Setting up the commissioning committee, scope and accountability, and making sure every license, approval and permit is in place.</p>
                            <ul><li><svg class="ico"><use href="#rx-check"/></svg>Commissioning charter and master schedule</li><li><svg class="ico"><use href="#rx-check"/></svg>Scope, services, bed capacity and population</li><li><svg class="ico"><use href="#rx-check"/></svg>Facility and professional licensing</li><li><svg class="ico"><use href="#rx-check"/></svg>Regulatory readiness matrix</li></ul>
                        </div>
                    </div>
                    <div class="sp-xp" role="tabpanel" id="sp-xp1" aria-labelledby="sp-xt1">
                        <div class="sp-xim"><img src="{{RHX_UPLOADS}}2026/12/hospital-beds-lined-up-in-empty-ward-2026-09-23-03-47-13-utc.jpg" alt="New hospital ward with beds ready before opening" loading="lazy"><span class="k">02 · Infrastructure</span></div>
                        <div class="sp-xb"><h3 class="h3">Facility &amp; Infrastructure Verification</h3>
                            <p>Verifying that the building and its systems are complete and working, with deficiencies recorded and tracked to closure.</p>
                            <ul><li><svg class="ico"><use href="#rx-check"/></svg>HVAC, electrical and emergency power</li><li><svg class="ico"><use href="#rx-check"/></svg>Water, medical gases and drainage</li><li><svg class="ico"><use href="#rx-check"/></svg>Fire, nurse-call and access control systems</li><li><svg class="ico"><use href="#rx-check"/></svg>Engineering commissioning report</li></ul>
                        </div>
                    </div>
                    <div class="sp-xp" role="tabpanel" id="sp-xp2" aria-labelledby="sp-xt2">
                        <div class="sp-xim"><img src="{{RHX_UPLOADS}}2026/12/operating-room-with-medical-equipment-and-bright-l-2026-09-23-01-27-17-utc.jpg" alt="Clean operating room prepared for commissioning checks" loading="lazy"><span class="k">03 · IPC</span></div>
                        <div class="sp-xb"><h3 class="h3">Infection Prevention &amp; Environment</h3>
                            <p>Confirming that ventilation, water safety, isolation capability, cleaning and sterilization pathways support safe care from day one.</p>
                            <ul><li><svg class="ico"><use href="#rx-check"/></svg>Ventilation and pressure relationships</li><li><svg class="ico"><use href="#rx-check"/></svg>Water safety and Legionella risk</li><li><svg class="ico"><use href="#rx-check"/></svg>Isolation capability and hand-hygiene infrastructure</li><li><svg class="ico"><use href="#rx-check"/></svg>IPC and environmental readiness report</li></ul>
                        </div>
                    </div>
                    <div class="sp-xp" role="tabpanel" id="sp-xp3" aria-labelledby="sp-xt3">
                        <div class="sp-xim"><img src="{{RHX_UPLOADS}}2026/12/man-in-scrubs-holding-equipment-in-lab-2026-09-23-22-10-13-utc.jpg" alt="Technician checking medical equipment" loading="lazy"><span class="k">04 · Equipment</span></div>
                        <div class="sp-xb"><h3 class="h3">Equipment &amp; Technology</h3>
                            <p>Inventory, installation, testing and calibration of medical equipment, and testing of IT, EHR, alarms and communication systems.</p>
                            <ul><li><svg class="ico"><use href="#rx-check"/></svg>Medical equipment testing and calibration</li><li><svg class="ico"><use href="#rx-check"/></svg>Preventive maintenance validation</li><li><svg class="ico"><use href="#rx-check"/></svg>EHR, medication systems and alarms</li><li><svg class="ico"><use href="#rx-check"/></svg>Cybersecurity and backup systems</li></ul>
                        </div>
                    </div>
                    <div class="sp-xp" role="tabpanel" id="sp-xp4" aria-labelledby="sp-xt4">
                        <div class="sp-xim"><img src="{{RHX_UPLOADS}}2026/12/focused-woman-works-with-medical-imaging-technolog-2026-09-21-16-17-28-utc.jpg" alt="Clinician working with medical imaging systems" loading="lazy"><span class="k">05 · Clinical</span></div>
                        <div class="sp-xb"><h3 class="h3">Clinical Services &amp; Policies</h3>
                            <p>Defining the scope of each service, patient pathways and clinical protocols, supported by an approved library of policies and SOPs.</p>
                            <ul><li><svg class="ico"><use href="#rx-check"/></svg>Service scope and patient pathways</li><li><svg class="ico"><use href="#rx-check"/></svg>Clinical protocols and medication management</li><li><svg class="ico"><use href="#rx-check"/></svg>Governance policies and clinical SOPs</li><li><svg class="ico"><use href="#rx-check"/></svg>Departmental clinical-readiness sign-off</li></ul>
                        </div>
                    </div>
                    <div class="sp-xp" role="tabpanel" id="sp-xp5" aria-labelledby="sp-xt5">
                        <div class="sp-xim"><img src="{{RHX_UPLOADS}}2026/12/healthcare-workers-using-computers-in-bright-moder-2026-09-23-17-29-23-utc.jpg" alt="Healthcare staff working at computer stations" loading="lazy"><span class="k">06 · Workforce</span></div>
                        <div class="sp-xb"><h3 class="h3">Workforce &amp; Supply Chain</h3>
                            <p>Making sure the right staff are in place, credentialed and trained, and that supplies and medications are ready.</p>
                            <ul><li><svg class="ico"><use href="#rx-check"/></svg>Staffing levels, credentials and privileges</li><li><svg class="ico"><use href="#rx-check"/></svg>Orientation, competency and mandatory training</li><li><svg class="ico"><use href="#rx-check"/></svg>Approved suppliers and par levels</li><li><svg class="ico"><use href="#rx-check"/></svg>Medication, cold-chain and sterile supplies</li></ul>
                        </div>
                    </div>
                    <div class="sp-xp" role="tabpanel" id="sp-xp6" aria-labelledby="sp-xt6">
                        <div class="sp-xim"><img src="{{RHX_UPLOADS}}2026/12/empty-examination-room-with-surgical-equipment-and-2026-09-24-12-00-42-utc.jpg" alt="Procedure room prepared for simulation" loading="lazy"><span class="k">07 · Testing</span></div>
                        <div class="sp-xb"><h3 class="h3">Emergency Testing &amp; Simulation</h3>
                            <p>Testing emergency and business continuity plans and running simulations and operational tracers before patients arrive.</p>
                            <ul><li><svg class="ico"><use href="#rx-check"/></svg>Fire, evacuation and disaster drills</li><li><svg class="ico"><use href="#rx-check"/></svg>Utility failure and IT downtime tests</li><li><svg class="ico"><use href="#rx-check"/></svg>Mock admissions, transfers and emergencies</li><li><svg class="ico"><use href="#rx-check"/></svg>Simulation findings and readiness score</li></ul>
                        </div>
                    </div>
                    <div class="sp-xp" role="tabpanel" id="sp-xp7" aria-labelledby="sp-xt7">
                        <div class="sp-xim"><img src="{{RHX_UPLOADS}}2026/12/medical-staff-and-patients-in-hospital-waiting-roo-2026-09-23-19-36-33-utc.jpg" alt="Staff and patients in a hospital waiting area" loading="lazy"><span class="k">08 · Operations</span></div>
                        <div class="sp-xb"><h3 class="h3">Opening &amp; Operations</h3>
                            <p>A multidisciplinary readiness assessment and Go/No-Go decision, a controlled opening and close monitoring of early operations.</p>
                            <ul><li><svg class="ico"><use href="#rx-check"/></svg>Mock survey and leadership sign-off</li><li><svg class="ico"><use href="#rx-check"/></svg>Phased admissions and command-center support</li><li><svg class="ico"><use href="#rx-check"/></svg>Rapid escalation pathways</li><li><svg class="ico"><use href="#rx-check"/></svg>30/60/90-day performance dashboard</li></ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 14-PHASE ROAD MAP (client deck: Commissioning and Recommissioning of Healthcare Facilities) -->
    <section class="sec sp-std on-dk" id="sp-roadmap">
        <div class="wrap">
            <div class="sp-hd">
                <div><span class="eye lt" data-r="up">Commissioning Road Map</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">14 Phases to a <em>Safe Opening</em></h2>
                </div>
                <p class="lead" data-r="up" style="--d:.16s">Our road map for commissioning and recommissioning healthcare facilities. Every phase has defined key activities and an expected output, so leaders can see exactly what "ready" means. Select a phase to see its detail.</p>
            </div>
            <div class="sp-rm">
                <div class="sp-rml" role="tablist" aria-label="Commissioning road map phases" data-r="up" style="--d:.2s">
                    <button type="button" class="sp-rmt on" role="tab" aria-selected="true" id="sp-rmt0" aria-controls="sp-rmp0"><span class="n">01</span><span class="t">Governance &amp; Project Initiation</span></button>
                    <button type="button" class="sp-rmt" role="tab" aria-selected="false" tabindex="-1" id="sp-rmt1" aria-controls="sp-rmp1"><span class="n">02</span><span class="t">Regulatory &amp; Licensing Readiness</span></button>
                    <button type="button" class="sp-rmt" role="tab" aria-selected="false" tabindex="-1" id="sp-rmt2" aria-controls="sp-rmp2"><span class="n">03</span><span class="t">Facility &amp; Infrastructure Verification</span></button>
                    <button type="button" class="sp-rmt" role="tab" aria-selected="false" tabindex="-1" id="sp-rmt3" aria-controls="sp-rmp3"><span class="n">04</span><span class="t">Infection Prevention &amp; Environmental Safety</span></button>
                    <button type="button" class="sp-rmt" role="tab" aria-selected="false" tabindex="-1" id="sp-rmt4" aria-controls="sp-rmp4"><span class="n">05</span><span class="t">Equipment &amp; Technology Commissioning</span></button>
                    <button type="button" class="sp-rmt" role="tab" aria-selected="false" tabindex="-1" id="sp-rmt5" aria-controls="sp-rmp5"><span class="n">06</span><span class="t">Clinical Service Readiness</span></button>
                    <button type="button" class="sp-rmt" role="tab" aria-selected="false" tabindex="-1" id="sp-rmt6" aria-controls="sp-rmp6"><span class="n">07</span><span class="t">Policies, SOPs &amp; Documentation</span></button>
                    <button type="button" class="sp-rmt" role="tab" aria-selected="false" tabindex="-1" id="sp-rmt7" aria-controls="sp-rmp7"><span class="n">08</span><span class="t">Workforce Readiness</span></button>
                    <button type="button" class="sp-rmt" role="tab" aria-selected="false" tabindex="-1" id="sp-rmt8" aria-controls="sp-rmp8"><span class="n">09</span><span class="t">Supply Chain &amp; Medication Readiness</span></button>
                    <button type="button" class="sp-rmt" role="tab" aria-selected="false" tabindex="-1" id="sp-rmt9" aria-controls="sp-rmp9"><span class="n">10</span><span class="t">Emergency &amp; Business Continuity Testing</span></button>
                    <button type="button" class="sp-rmt" role="tab" aria-selected="false" tabindex="-1" id="sp-rmt10" aria-controls="sp-rmp10"><span class="n">11</span><span class="t">Simulation &amp; Operational Tracers</span></button>
                    <button type="button" class="sp-rmt" role="tab" aria-selected="false" tabindex="-1" id="sp-rmt11" aria-controls="sp-rmp11"><span class="n">12</span><span class="t">Final Readiness Assessment</span></button>
                    <button type="button" class="sp-rmt" role="tab" aria-selected="false" tabindex="-1" id="sp-rmt12" aria-controls="sp-rmp12"><span class="n">13</span><span class="t">Controlled Opening / Reopening</span></button>
                    <button type="button" class="sp-rmt" role="tab" aria-selected="false" tabindex="-1" id="sp-rmt13" aria-controls="sp-rmp13"><span class="n">14</span><span class="t">Post-Opening Surveillance</span></button>
                </div>
                <div class="sp-rmd" data-r="right" style="--d:.28s">
                    <div class="sp-rmps" aria-live="polite">
                        <div class="sp-rmp on" role="tabpanel" id="sp-rmp0" aria-labelledby="sp-rmt0">
                            <div class="sp-rmh"><span class="code">01</span><span class="pi"><svg class="ico"><use href="#rx-users"/></svg></span></div>
                            <span class="k">Phase 1 of 14</span>
                            <h3 class="h3">Governance &amp; Project Initiation</h3>
                            <h4>Key activities</h4>
                            <ul><li><svg class="ico"><use href="#rx-check"/></svg>Establish a commissioning committee</li><li><svg class="ico"><use href="#rx-check"/></svg>Define scope, services, bed capacity and patient population</li><li><svg class="ico"><use href="#rx-check"/></svg>Identify regulatory and accreditation requirements</li><li><svg class="ico"><use href="#rx-check"/></svg>Assign executive and clinical accountability</li></ul>
                            <div class="sp-rmo"><span class="fi"><svg class="ico"><use href="#rx-doc"/></svg></span><span><b>Expected output</b>Commissioning charter, governance structure and master schedule</span></div>
                        </div>
                        <div class="sp-rmp" role="tabpanel" id="sp-rmp1" aria-labelledby="sp-rmt1">
                            <div class="sp-rmh"><span class="code">02</span><span class="pi"><svg class="ico"><use href="#rx-shield"/></svg></span></div>
                            <span class="k">Phase 2 of 14</span>
                            <h3 class="h3">Regulatory &amp; Licensing Readiness</h3>
                            <h4>Key activities</h4>
                            <ul><li><svg class="ico"><use href="#rx-check"/></svg>Verify facility licensing and professional licenses</li><li><svg class="ico"><use href="#rx-check"/></svg>Fire and life-safety approvals</li><li><svg class="ico"><use href="#rx-check"/></svg>Pharmacy requirements and laboratory permissions</li><li><svg class="ico"><use href="#rx-check"/></svg>Radiation permits where applicable, waste-management requirements and local authority approvals</li></ul>
                            <div class="sp-rmo"><span class="fi"><svg class="ico"><use href="#rx-layers"/></svg></span><span><b>Expected output</b>Regulatory readiness matrix</span></div>
                        </div>
                        <div class="sp-rmp" role="tabpanel" id="sp-rmp2" aria-labelledby="sp-rmt2">
                            <div class="sp-rmh"><span class="code">03</span><span class="pi"><svg class="ico"><use href="#rx-build"/></svg></span></div>
                            <span class="k">Phase 3 of 14</span>
                            <h3 class="h3">Facility &amp; Infrastructure Verification</h3>
                            <h4>Key activities</h4>
                            <ul><li><svg class="ico"><use href="#rx-check"/></svg>Inspect structural completion, HVAC and electrical systems</li><li><svg class="ico"><use href="#rx-check"/></svg>Emergency power, water and medical gases</li><li><svg class="ico"><use href="#rx-check"/></svg>Elevators, fire systems, nurse-call systems and access control</li><li><svg class="ico"><use href="#rx-check"/></svg>Drainage, lighting and environmental conditions</li></ul>
                            <div class="sp-rmo"><span class="fi"><svg class="ico"><use href="#rx-doc"/></svg></span><span><b>Expected output</b>Engineering commissioning report and deficiency list</span></div>
                        </div>
                        <div class="sp-rmp" role="tabpanel" id="sp-rmp3" aria-labelledby="sp-rmt3">
                            <div class="sp-rmh"><span class="code">04</span><span class="pi"><svg class="ico"><use href="#rx-micro"/></svg></span></div>
                            <span class="k">Phase 4 of 14</span>
                            <h3 class="h3">Infection Prevention &amp; Environmental Safety</h3>
                            <h4>Key activities</h4>
                            <ul><li><svg class="ico"><use href="#rx-check"/></svg>Assess ventilation and pressure relationships</li><li><svg class="ico"><use href="#rx-check"/></svg>Water safety and Legionella risk</li><li><svg class="ico"><use href="#rx-check"/></svg>Hand-hygiene infrastructure and isolation capability</li><li><svg class="ico"><use href="#rx-check"/></svg>Environmental cleaning, laundry, waste, pest control, construction dust, and sterilization and disinfection pathways</li></ul>
                            <div class="sp-rmo"><span class="fi"><svg class="ico"><use href="#rx-shield"/></svg></span><span><b>Expected output</b>IPC and environmental readiness report</span></div>
                        </div>
                        <div class="sp-rmp" role="tabpanel" id="sp-rmp4" aria-labelledby="sp-rmt4">
                            <div class="sp-rmh"><span class="code">05</span><span class="pi"><svg class="ico"><use href="#rx-screen"/></svg></span></div>
                            <span class="k">Phase 5 of 14</span>
                            <h3 class="h3">Equipment &amp; Technology Commissioning</h3>
                            <h4>Key activities</h4>
                            <ul><li><svg class="ico"><use href="#rx-check"/></svg>Inventory, install, test and calibrate medical equipment</li><li><svg class="ico"><use href="#rx-check"/></svg>Validate preventive maintenance</li><li><svg class="ico"><use href="#rx-check"/></svg>Test IT, EHR, medication systems, alarms and communications</li><li><svg class="ico"><use href="#rx-check"/></svg>Cybersecurity and backup systems</li></ul>
                            <div class="sp-rmo"><span class="fi"><svg class="ico"><use href="#rx-check"/></svg></span><span><b>Expected output</b>Equipment readiness and acceptance records</span></div>
                        </div>
                        <div class="sp-rmp" role="tabpanel" id="sp-rmp5" aria-labelledby="sp-rmt5">
                            <div class="sp-rmh"><span class="code">06</span><span class="pi"><svg class="ico"><use href="#rx-heart"/></svg></span></div>
                            <span class="k">Phase 6 of 14</span>
                            <h3 class="h3">Clinical Service Readiness</h3>
                            <h4>Key activities</h4>
                            <ul><li><svg class="ico"><use href="#rx-check"/></svg>Define the scope of each service and establish patient pathways</li><li><svg class="ico"><use href="#rx-check"/></svg>Clinical protocols and medication management</li><li><svg class="ico"><use href="#rx-check"/></svg>Diagnostic services, nursing care, rehabilitation, nutrition, pharmacy and laboratory</li><li><svg class="ico"><use href="#rx-check"/></svg>Emergency transfer processes</li></ul>
                            <div class="sp-rmo"><span class="fi"><svg class="ico"><use href="#rx-users"/></svg></span><span><b>Expected output</b>Departmental clinical-readiness sign-off</span></div>
                        </div>
                        <div class="sp-rmp" role="tabpanel" id="sp-rmp6" aria-labelledby="sp-rmt6">
                            <div class="sp-rmh"><span class="code">07</span><span class="pi"><svg class="ico"><use href="#rx-doc"/></svg></span></div>
                            <span class="k">Phase 7 of 14</span>
                            <h3 class="h3">Policies, SOPs &amp; Documentation</h3>
                            <h4>Key activities</h4>
                            <ul><li><svg class="ico"><use href="#rx-check"/></svg>Develop or review governance policies and clinical SOPs</li><li><svg class="ico"><use href="#rx-check"/></svg>IPC, medication safety and incident reporting</li><li><svg class="ico"><use href="#rx-check"/></svg>Emergency management, consent, documentation and patient rights</li><li><svg class="ico"><use href="#rx-check"/></svg>Restraint, falls, pressure injury and end-of-life policies</li></ul>
                            <div class="sp-rmo"><span class="fi"><svg class="ico"><use href="#rx-layers"/></svg></span><span><b>Expected output</b>Approved policy and SOP library</span></div>
                        </div>
                        <div class="sp-rmp" role="tabpanel" id="sp-rmp7" aria-labelledby="sp-rmt7">
                            <div class="sp-rmh"><span class="code">08</span><span class="pi"><svg class="ico"><use href="#rx-brief"/></svg></span></div>
                            <span class="k">Phase 8 of 14</span>
                            <h3 class="h3">Workforce Readiness</h3>
                            <h4>Key activities</h4>
                            <ul><li><svg class="ico"><use href="#rx-check"/></svg>Validate staffing levels, credentials and privileges</li><li><svg class="ico"><use href="#rx-check"/></svg>Orientation and competency assessments</li><li><svg class="ico"><use href="#rx-check"/></svg>Mandatory education, BLS/ACLS where applicable</li><li><svg class="ico"><use href="#rx-check"/></svg>IPC and emergency training</li></ul>
                            <div class="sp-rmo"><span class="fi"><svg class="ico"><use href="#rx-users"/></svg></span><span><b>Expected output</b>Staff competency and credentialing matrix</span></div>
                        </div>
                        <div class="sp-rmp" role="tabpanel" id="sp-rmp8" aria-labelledby="sp-rmt8">
                            <div class="sp-rmh"><span class="code">09</span><span class="pi"><svg class="ico"><use href="#rx-layers"/></svg></span></div>
                            <span class="k">Phase 9 of 14</span>
                            <h3 class="h3">Supply Chain &amp; Medication Readiness</h3>
                            <h4>Key activities</h4>
                            <ul><li><svg class="ico"><use href="#rx-check"/></svg>Establish approved suppliers and inventory par levels</li><li><svg class="ico"><use href="#rx-check"/></svg>Emergency supplies and medications</li><li><svg class="ico"><use href="#rx-check"/></svg>Controlled-drug processes and cold-chain systems</li><li><svg class="ico"><use href="#rx-check"/></svg>PPE, sterile supplies and recall processes</li></ul>
                            <div class="sp-rmo"><span class="fi"><svg class="ico"><use href="#rx-check"/></svg></span><span><b>Expected output</b>Supply and medication readiness checklist</span></div>
                        </div>
                        <div class="sp-rmp" role="tabpanel" id="sp-rmp9" aria-labelledby="sp-rmt9">
                            <div class="sp-rmh"><span class="code">10</span><span class="pi"><svg class="ico"><use href="#rx-flag"/></svg></span></div>
                            <span class="k">Phase 10 of 14</span>
                            <h3 class="h3">Emergency &amp; Business Continuity Testing</h3>
                            <h4>Key activities</h4>
                            <ul><li><svg class="ico"><use href="#rx-check"/></svg>Test fire response and evacuation</li><li><svg class="ico"><use href="#rx-check"/></svg>Medical emergency and disaster response</li><li><svg class="ico"><use href="#rx-check"/></svg>Utility failure and IT downtime</li><li><svg class="ico"><use href="#rx-check"/></svg>Infectious outbreak, missing resident or patient, and security incidents</li></ul>
                            <div class="sp-rmo"><span class="fi"><svg class="ico"><use href="#rx-doc"/></svg></span><span><b>Expected output</b>Drill reports and corrective-action plan</span></div>
                        </div>
                        <div class="sp-rmp" role="tabpanel" id="sp-rmp10" aria-labelledby="sp-rmt10">
                            <div class="sp-rmh"><span class="code">11</span><span class="pi"><svg class="ico"><use href="#rx-refresh"/></svg></span></div>
                            <span class="k">Phase 11 of 14</span>
                            <h3 class="h3">Simulation &amp; Operational Tracers</h3>
                            <h4>Key activities</h4>
                            <ul><li><svg class="ico"><use href="#rx-check"/></svg>Conduct mock admissions, medication administration and transfers</li><li><svg class="ico"><use href="#rx-check"/></svg>Deterioration, falls and cardiac arrest scenarios</li><li><svg class="ico"><use href="#rx-check"/></svg>Infection isolation and discharge</li><li><svg class="ico"><use href="#rx-check"/></svg>Laboratory specimen and emergency scenarios</li></ul>
                            <div class="sp-rmo"><span class="fi"><svg class="ico"><use href="#rx-chart"/></svg></span><span><b>Expected output</b>Simulation findings and readiness score</span></div>
                        </div>
                        <div class="sp-rmp" role="tabpanel" id="sp-rmp11" aria-labelledby="sp-rmt11">
                            <div class="sp-rmh"><span class="code">12</span><span class="pi"><svg class="ico"><use href="#rx-search"/></svg></span></div>
                            <span class="k">Phase 12 of 14</span>
                            <h3 class="h3">Final Readiness Assessment</h3>
                            <h4>Key activities</h4>
                            <ul><li><svg class="ico"><use href="#rx-check"/></svg>Conduct a multidisciplinary mock survey</li><li><svg class="ico"><use href="#rx-check"/></svg>Review high-risk deficiencies</li><li><svg class="ico"><use href="#rx-check"/></svg>Verify corrective actions</li><li><svg class="ico"><use href="#rx-check"/></svg>Obtain leadership sign-off</li></ul>
                            <div class="sp-rmo"><span class="fi"><svg class="ico"><use href="#rx-target"/></svg></span><span><b>Expected output</b>Go/No-Go recommendation</span></div>
                        </div>
                        <div class="sp-rmp" role="tabpanel" id="sp-rmp12" aria-labelledby="sp-rmt12">
                            <div class="sp-rmh"><span class="code">13</span><span class="pi"><svg class="ico"><use href="#rx-steps"/></svg></span></div>
                            <span class="k">Phase 13 of 14</span>
                            <h3 class="h3">Controlled Opening / Reopening</h3>
                            <h4>Key activities</h4>
                            <ul><li><svg class="ico"><use href="#rx-check"/></svg>Phase patient admissions where appropriate</li><li><svg class="ico"><use href="#rx-check"/></svg>Increase census gradually</li><li><svg class="ico"><use href="#rx-check"/></svg>Provide command-center support</li><li><svg class="ico"><use href="#rx-check"/></svg>Rapid escalation</li></ul>
                            <div class="sp-rmo"><span class="fi"><svg class="ico"><use href="#rx-spark"/></svg></span><span><b>Expected output</b>Safe operational launch</span></div>
                        </div>
                        <div class="sp-rmp" role="tabpanel" id="sp-rmp13" aria-labelledby="sp-rmt13">
                            <div class="sp-rmh"><span class="code">14</span><span class="pi"><svg class="ico"><use href="#rx-chart"/></svg></span></div>
                            <span class="k">Phase 14 of 14</span>
                            <h3 class="h3">Post-Opening Surveillance</h3>
                            <h4>Key activities</h4>
                            <ul><li><svg class="ico"><use href="#rx-check"/></svg>Monitor incidents, falls and medication events</li><li><svg class="ico"><use href="#rx-check"/></svg>Healthcare-associated infections and pressure injuries</li><li><svg class="ico"><use href="#rx-check"/></svg>Staffing, transfers and mortality</li><li><svg class="ico"><use href="#rx-check"/></svg>Complaints and equipment failures</li></ul>
                            <div class="sp-rmo"><span class="fi"><svg class="ico"><use href="#rx-chart"/></svg></span><span><b>Expected output</b>30/60/90-day performance dashboard</span></div>
                        </div>
                    </div>
                    <div class="sp-rmf">
                        <div class="sp-rmb" aria-hidden="true"><i></i></div>
                        <button type="button" class="sp-rmv" data-v="-1" aria-label="Previous phase"><svg class="ico" style="transform:scaleX(-1)"><use href="#rx-arrow"/></svg></button>
                        <button type="button" class="sp-rmv" data-v="1" aria-label="Next phase"><svg class="ico"><use href="#rx-arrow"/></svg></button>
                    </div>
                </div>
            </div>
            <p class="sp-rmn" data-r="up">Road map for healthcare facility commissioning and recommissioning. Phases can run in parallel and are scaled to the size of the facility.</p>
        </div>
    </section>

    <!-- COMMISSIONING STAGES (scroll-filled timeline) -->
    <section class="sec" id="sp-journey">
        <div class="wrap">
            <div class="ap-hd"><span class="eye" data-r="up">Commissioning Stages</span>
                <h2 class="h2" data-r="up" style="--d:.08s">Five Stages to <em>Stable Operations</em></h2>
                <p class="lead" data-r="up" style="--d:.16s;margin:0 auto">The 14 phases group into five stages. Many phases run in parallel, coordinated through one master schedule.</p>
            </div>
            <div class="ap" id="rhx-ap">
                <div class="ap-line"><div class="ap-fill"></div></div>
                <div class="ap-s"><div class="ap-dot">01</div><h3 class="h3">Initiate</h3><p>Phases 1 to 2: governance, scope and regulatory readiness.</p></div>
                <div class="ap-s"><div class="ap-dot">02</div><h3 class="h3">Verify</h3><p>Phases 3 to 5: infrastructure, IPC and equipment.</p></div>
                <div class="ap-s"><div class="ap-dot">03</div><h3 class="h3">Prepare</h3><p>Phases 6 to 9: services, policies, workforce and supplies.</p></div>
                <div class="ap-s"><div class="ap-dot">04</div><h3 class="h3">Test</h3><p>Phases 10 to 12: drills, simulation and Go/No-Go.</p></div>
                <div class="ap-s"><div class="ap-dot">05</div><h3 class="h3">Open &amp; Sustain</h3><p>Phases 13 to 14: controlled opening and surveillance.</p></div>
            </div>
        </div>
    </section>

    <!-- SELF-CHECK -->
    <section class="sec sp-gr" id="sp-check">
        <div class="wrap">
            <div class="sp-hd">
                <div><span class="eye" data-r="up">Opening Readiness Self-Check</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">How Ready Is Your <em>Facility to Open?</em></h2>
                </div>
                <p class="lead" data-r="up" style="--d:.16s">Tick the statements that describe your organization. This is a quick conversation starter, not a formal assessment.</p>
            </div>
            <div class="sp-ck">
                <div class="sp-ckl" data-r="up" style="--d:.2s">
                    <label class="sp-ci"><input type="checkbox"><span class="bx"><svg class="ico"><use href="#rx-check"/></svg></span><span><b>Commissioning governance</b>A commissioning committee and master schedule are in place.</span></label>
                    <label class="sp-ci"><input type="checkbox"><span class="bx"><svg class="ico"><use href="#rx-check"/></svg></span><span><b>Approvals tracked</b>Licenses, permits and approvals are tracked in one matrix.</span></label>
                    <label class="sp-ci"><input type="checkbox"><span class="bx"><svg class="ico"><use href="#rx-check"/></svg></span><span><b>Systems verified</b>Building systems have been tested and deficiencies listed.</span></label>
                    <label class="sp-ci"><input type="checkbox"><span class="bx"><svg class="ico"><use href="#rx-check"/></svg></span><span><b>IPC review done</b>Ventilation, water safety and isolation have been assessed.</span></label>
                    <label class="sp-ci"><input type="checkbox"><span class="bx"><svg class="ico"><use href="#rx-check"/></svg></span><span><b>Equipment accepted</b>Medical equipment is tested, calibrated and recorded.</span></label>
                    <label class="sp-ci"><input type="checkbox"><span class="bx"><svg class="ico"><use href="#rx-check"/></svg></span><span><b>Policies approved</b>Clinical policies and SOPs are approved and available.</span></label>
                    <label class="sp-ci"><input type="checkbox"><span class="bx"><svg class="ico"><use href="#rx-check"/></svg></span><span><b>Staff competent</b>Staff are credentialed, oriented and competency-assessed.</span></label>
                    <label class="sp-ci"><input type="checkbox"><span class="bx"><svg class="ico"><use href="#rx-check"/></svg></span><span><b>Drills completed</b>Emergency drills and simulations have been run.</span></label>
                </div>
                <div class="sp-res" data-r="right" style="--d:.28s" id="sp-res" data-m='[["Getting started", "A commissioning readiness review is a practical first step. It sets out the phases, owners and schedule to opening."], ["Building foundations", "Some foundations are in place. A full readiness matrix can show the remaining gaps across all 14 phases."], ["Gaining momentum", "Good progress. Drills, simulations and operational tracers can confirm what is ready and what still needs work."], ["Approaching opening", "Most areas are in place. A final readiness assessment and Go/No-Go review are the natural next steps."]]'>
                    <div class="sp-ring"><svg viewBox="0 0 150 150" aria-hidden="true"><circle class="bg" cx="75" cy="75" r="64"/><circle class="fg" cx="75" cy="75" r="64"/></svg><span class="v"><span><b class="sp-n">0</b>/8</span><small>areas in place</small></span></div>
                    <h3 class="h3 sp-rt">Getting started</h3>
                    <p class="sp-rp">A commissioning readiness review is a practical first step. It sets out the phases, owners and schedule to opening.</p>
                    <a class="btn" href="#rhx-cta">Discuss Your Opening Plans <svg class="ico"><use href="#rx-arrow"/></svg></a>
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
                    <h2 class="h2" data-r="up" style="--d:.08s">Support for <em>Every Kind of Opening</em></h2>
                </div>
                <p class="lead" data-r="up" style="--d:.16s">From greenfield hospitals to reopening after renovation, support is scaled to your facility and timeline.</p>
            </div>
            <div class="sp-for">
                <div class="sp-fcd" data-r="up"><span class="pi"><svg class="ico"><use href="#rx-build"/></svg></span><h3 class="h3">New Hospitals &amp; Facilities</h3><p>Owners and investors preparing to open a new hospital, clinic or specialty center.</p></div>
                <div class="sp-fcd" data-r="up" style="--d:.1s"><span class="pi"><svg class="ico"><use href="#rx-refresh"/></svg></span><h3 class="h3">Recommissioning</h3><p>Facilities reopening after renovation, closure, relocation or a major incident.</p></div>
                <div class="sp-fcd" data-r="up" style="--d:.2s"><span class="pi"><svg class="ico"><use href="#rx-layers"/></svg></span><h3 class="h3">New Service Lines</h3><p>Organizations adding new departments, wards or clinical services.</p></div>
                <div class="sp-fcd" data-r="up" style="--d:.3s"><span class="pi"><svg class="ico"><use href="#rx-brief"/></svg></span><h3 class="h3">Operational Improvement</h3><p>Recently opened facilities that want to stabilize and strengthen operations.</p></div>
            </div>
        </div>
    </section>

    <!-- EDUCATION & EMPOWERMENT (client deck: original interactions with clinical staff, US and international) -->
    <section class="sec sp-ed" id="sp-edu">
        <div class="wrap sp-ed-g">
            <div>
                <span class="eye" data-r="up">Education &amp; Empowerment</span>
                <h2 class="h2" data-r="up" style="--d:.08s">Preparing <em>Your People</em> for Opening Day</h2>
                <p class="lead" data-r="up" style="--d:.16s">A new or reopened facility is only as ready as its teams. During commissioning we conduct orientation and refresher training on standards and evidence-based clinical practices, and use simulation and scenario-based training for tracers.</p>
                <ul class="sp-edl" data-r="up" style="--d:.2s">
                    <li><svg class="ico"><use href="#rx-check"/></svg><span><b>Orientation for new teams</b>Standards, policies and evidence-based clinical practices before opening.</span></li>
                    <li><svg class="ico"><use href="#rx-check"/></svg><span><b>Simulation and tracers</b>Scenario-based training for mock admissions, emergencies and operational tracers.</span></li>
                    <li><svg class="ico"><use href="#rx-check"/></svg><span><b>Department champions</b>We develop champions within each department and lead onsite workshops.</span></li>
                    <li><svg class="ico"><use href="#rx-check"/></svg><span><b>Leadership engagement</b>Working sessions with executive and clinical leaders on readiness and sign-off.</span></li>
                </ul>
                <a class="btn" href="#rhx-cta" data-r="up">Plan Training for Your Teams <svg class="ico"><use href="#rx-arrow"/></svg></a>
            </div>
            <div class="sp-edm n2">
                <figure class="sp-edt big" data-r="up" style="--d:.1s;--bgi:url({{RHX_UPLOADS}}2026/12/6a.png)"><img src="{{RHX_UPLOADS}}2026/12/6a.png" alt="Leadership working session around a conference table" loading="lazy"></figure>
                <figure class="sp-edt" data-r="up" style="--d:.2s;--bgi:url({{RHX_UPLOADS}}2026/12/3b.png)"><img src="{{RHX_UPLOADS}}2026/12/3b.png" alt="Workshop with physicians and clinical leaders" loading="lazy"></figure>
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
                <p class="lead" data-r="up" style="--d:.16s">Commissioning draws on infection prevention, patient safety, accreditation and workforce training.</p>
            </div>
            <div class="sp-rel">
                <a class="sp-rc" href="/services/epidemiology-infection-prevention/" data-r="up"><span class="bd"><svg class="ico"><use href="#rx-micro"/></svg></span><b class="k">Service 03</b><h3 class="h3">Epidemiology &amp; Infection Prevention</h3><p>Surveillance systems and programs to reduce healthcare-associated infections.</p><span class="lnk">Learn more <svg class="ico"><use href="#rx-arrow"/></svg></span></a>
                <a class="sp-rc" href="/services/patient-safety-clinical-governance/" data-r="up" style="--d:.1s"><span class="bd"><svg class="ico"><use href="#rx-heart"/></svg></span><b class="k">Service 04</b><h3 class="h3">Patient Safety &amp; Clinical Governance</h3><p>Reliable safety systems, accountability and clinical risk management.</p><span class="lnk">Learn more <svg class="ico"><use href="#rx-arrow"/></svg></span></a>
                <a class="sp-rc" href="/services/jci-accreditation-readiness/" data-r="up" style="--d:.2s"><span class="bd"><svg class="ico"><use href="#rx-shield"/></svg></span><b class="k">Service 01</b><h3 class="h3">JCI Accreditation &amp; Readiness</h3><p>Gap assessment, mock surveys and survey-day support for JCI accreditation.</p><span class="lnk">Learn more <svg class="ico"><use href="#rx-arrow"/></svg></span></a>
                <a class="sp-rc" href="/services/healthcare-capacity-building/" data-r="up" style="--d:.3s"><span class="bd"><svg class="ico"><use href="#rx-users"/></svg></span><b class="k">Service 07</b><h3 class="h3">Healthcare Capacity Building</h3><p>Training and development that builds lasting skills in your teams.</p><span class="lnk">Learn more <svg class="ico"><use href="#rx-arrow"/></svg></span></a>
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
                <details open><summary>When should we bring in commissioning support?<span class="pm" aria-hidden="true"></span></summary><div class="ans">As early as possible, ideally during design and construction. Early involvement means infection prevention, regulatory and operational requirements are built in, rather than corrected late.</div></details>
                <details><summary>What is the difference between commissioning and recommissioning?<span class="pm" aria-hidden="true"></span></summary><div class="ans">Commissioning prepares a new facility for its first patients. Recommissioning prepares an existing facility to reopen safely after renovation, closure, relocation or a major incident. The same road map applies, scaled to the situation.</div></details>
                <details><summary>What does the Go/No-Go assessment involve?<span class="pm" aria-hidden="true"></span></summary><div class="ans">A multidisciplinary mock survey near the end of commissioning reviews high-risk deficiencies and verifies corrective actions. It results in a clear recommendation and leadership sign-off before opening.</div></details>
                <details><summary>Do you work with our architects, contractors and engineers?<span class="pm" aria-hidden="true"></span></summary><div class="ans">Yes. We work alongside your project team and focus on clinical, regulatory, infection prevention and operational readiness, so the building is ready for safe care.</div></details>
                <details><summary>What happens after opening?<span class="pm" aria-hidden="true"></span></summary><div class="ans">Phase 14 covers post-opening surveillance of incidents, falls, medication events, infections, pressure injuries, staffing, transfers, mortality, complaints and equipment failures, reported through a 30/60/90-day performance dashboard.</div></details>
                <details><summary>Is support provided on-site or remotely?<span class="pm" aria-hidden="true"></span></summary><div class="ans">Commissioning usually needs on-site work, especially for walk-throughs, drills and the readiness assessment, combined with remote planning and progress meetings. The mix is agreed with you at the start.</div></details>
            </div>
        </div>
    </section>

    <!-- CTA + FORM (same as homepage, this service preselected) -->
    <section class="sec cta on-dk" id="rhx-cta">
        <div class="wrap cta-g">
            <div>
                <span class="eye lt" data-r="up">Schedule a Consultation</span>
                <h2 class="h2" data-r="up" style="--d:.08s">Start Your <em>Commissioning</em> Conversation</h2>
                <p class="lead" data-r="up" style="--d:.16s">Tell us where your organization is today and what you want to achieve. We'll follow up to arrange a time to discuss your commissioning plans.</p>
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
                    <label class="ff w sel"><select name="interest"><option value="" disabled>Select a service area</option><option>JCI Accreditation &amp; Readiness</option><option>Clinical Quality Improvement</option><option>Healthcare Epidemiology &amp; Infection Prevention</option><option>Patient Safety &amp; Clinical Governance</option><option selected>Hospital Commissioning &amp; Operations</option><option>Medical Tourism &amp; International Healthcare</option><option>Healthcare Capacity Building</option><option>Aesthetic Medicine &amp; Plastic Surgery</option><option>Webinars &amp; Seminars</option><option>Occupational Medicine &amp; Employee Health</option><option>Other</option></select><span class="fl">Area of interest</span></label>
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
	function rhx_hco_files() {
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
		$name = str_replace( '_', '-', RHX_HCO_TAG ) . '-' . substr( md5( rhx_hco_css() . rhx_hco_js() ), 0, 10 ); // changes when CSS/JS are edited
		$css  = $dir . '/' . $name . '.css';
		$js   = $dir . '/' . $name . '.js';
		if ( ! file_exists( $css ) || ! file_exists( $js ) ) {
			if ( ! wp_mkdir_p( $dir ) ) {
				return $res;
			}
			if ( false === @file_put_contents( $css, rhx_hco_css() ) || false === @file_put_contents( $js, rhx_hco_js() ) ) { // phpcs:ignore
				return $res;
			}
		}
		$res = array( $url . '/' . $name . '.css', $url . '/' . $name . '.js' );
		return $res;
	}

	function rhx_hco_enqueue() {
		$f = rhx_hco_files();
		if ( ! $f ) {
			return false;
		}
		wp_enqueue_style( 'rhx-manrope', 'https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap', array(), null );
		wp_enqueue_style( 'rhx_hco', $f[0], array( 'rhx-manrope' ), null );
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
			if ( preg_match( '/\[' . RHX_HCO_TAG . '[\s\]\/]/', $hay ) ) {
				rhx_hco_enqueue();
			}
		},
		20
	);

	function rhx_hco_render() {
		$out = '';
		if ( ! wp_style_is( 'rhx_hco', 'done' ) ) {
			// CSS not in <head> (e.g. shortcode inside a template): print it inline so nothing flashes unstyled.
			$out .= '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&amp;display=swap">';
			$out .= '<style id="rhx_hco-css">' . rhx_hco_css() . '</style>';
		}
		$up     = wp_upload_dir();
		$tokens = array( '{{RHX_UPLOADS}}' => esc_url( trailingslashit( $up['baseurl'] ) ) );
		if ( function_exists( 'rhx_hco_tokens' ) ) {
			$tokens = array_merge( $tokens, rhx_hco_tokens() );
		}
		$out .= strtr( rhx_hco_markup(), $tokens );
		// Hide scroll-reveal items straight away; show everything if the JS never runs.
		$out .= '<script>(function(){var R=document.getElementById("rhx");if(!R)return;R.classList.add("js");setTimeout(function(){if(!R.dataset.ready)R.classList.remove("js")},4000)})();</script>';
		$f = rhx_hco_files();
		if ( $f ) {
			wp_enqueue_script( 'rhx_hco', $f[1], array(), null, true );
		} else {
			$out .= '<script>' . rhx_hco_js() . '</script>';
		}
		return $out;
	}

	add_action(
		'init',
		function () {
			add_shortcode( RHX_HCO_TAG, 'rhx_hco_render' );
		}
	);

endif;
