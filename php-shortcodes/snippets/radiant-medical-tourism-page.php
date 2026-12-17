<?php
/**
 * Radiant Healthcare: Medical Tourism page
 * Shortcode: [radiant_medical_tourism]
 *
 * Standalone snippet. Works on its own (no other Radiant file needed).
 * Use either way:
 *   - Code Snippets plugin: new snippet, paste everything below the "<?php" line, "Run snippet everywhere", Activate.
 *   - Or upload this file to wp-content/mu-plugins/ (it then loads automatically).
 * Then put [radiant_medical_tourism] in an Elementor "Shortcode" widget. Header and footer come from [radiant_header] / [radiant_footer].
 *
 * Speed: the CSS and JS are written once to wp-content/uploads/radiant-snippets/ and loaded as
 * cached files, only on pages that use this shortcode. If that folder is not writable, they are
 * printed inline instead (still works). Images below the first screen lazy-load.
 * Images come from this site's uploads folder: wp-content/uploads/<year>/<month>/<file name>.
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'rhx_mtp_render' ) ) :

	define( 'RHX_MTP_TAG', 'radiant_medical_tourism' );

	/** Minified CSS. */
	function rhx_mtp_css() {
		return <<<'RHX_CSS'
.rhx,.rhx *,.rhx *:before,.rhx *:after{box-sizing:border-box}.rhx{--nv: #142B4A;--dk: #0B1D33;--tl: #247C87;--td: #1B6169;--tlt: #6FC3CC;--gr: #F4F6F8;--tx: #374151;--ln: #E3E8ED;font-family:Manrope,Inter,DM Sans,sans-serif;color:var(--tx);line-height:1.65;font-size:16px;background:#fff;max-width:1600px;margin:0 auto;overflow-x:clip;-webkit-font-smoothing:antialiased}.rhx h1,.rhx h2,.rhx h3,.rhx h4,.rhx p,.rhx ul,.rhx li,.rhx figure{margin:0;padding:0;font-family:inherit}.rhx ul{list-style:none}.rhx a,.rhx a:hover,.rhx a:focus,.rhx a:visited{color:inherit;text-decoration:none}.rhx img{display:block;max-width:100%;border:0;border-radius:0;box-shadow:none}.rhx button,.rhx button:hover,.rhx button:focus,.rhx [type=button],.rhx [type=submit]{background:none;border:0;color:inherit;padding:0;margin:0;border-radius:0;font:inherit;white-space:normal;text-transform:none;letter-spacing:inherit;cursor:pointer;line-height:inherit;box-shadow:none;text-align:inherit}.rhx button:focus-visible,.rhx a:focus-visible{outline:2px solid var(--tl);outline-offset:3px}.rhx svg{display:block;flex:none}.rhx .ico{width:22px;height:22px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}.rhx .wrap{max-width:1240px;margin:0 auto;padding:0 clamp(20px,4vw,48px)}.rhx .sec{padding:clamp(72px,9vw,120px) 0;position:relative}.rhx .eye{display:inline-flex;align-items:center;gap:10px;font-size:12px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:var(--tl);margin-bottom:18px}.rhx .eye:before{content:"";width:28px;height:2px;background:currentColor;border-radius:2px}.rhx .eye.lt{color:var(--tlt)}.rhx .h2{font-size:clamp(30px,3.8vw,48px);line-height:1.1;font-weight:800;color:var(--nv);letter-spacing:-.025em;margin:0 0 18px}.rhx .h2 em{font-style:normal;color:var(--tl)}.rhx .on-dk .h2{color:#fff}.rhx .on-dk .h2 em{color:var(--tlt)}.rhx .h3{font-size:21px;line-height:1.3;font-weight:800;color:var(--nv);margin:0 0 10px;letter-spacing:-.01em}.rhx .lead{font-size:17px;line-height:1.7;max-width:640px}.rhx .btn{position:relative;display:inline-flex;align-items:center;gap:12px;padding:16px 30px;border-radius:999px;background:var(--tl);color:#fff;font-weight:700;font-size:15px;line-height:1.2;overflow:hidden;isolation:isolate;transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s}.rhx .btn:before{content:"";position:absolute;inset:0;background:var(--td);transform:scaleX(0);transform-origin:right;transition:transform .45s cubic-bezier(.7,0,.2,1);z-index:-1}.rhx .btn:hover{color:#fff;transform:translateY(-2px);box-shadow:0 14px 30px -12px #247c8799}.rhx .btn:hover:before{transform:scaleX(1);transform-origin:left}.rhx .btn .ico{width:18px;height:18px;transition:transform .35s}.rhx .btn:hover .ico{transform:translate(4px)}.rhx .btn.gh{background:transparent;box-shadow:inset 0 0 0 1.5px #ffffff73}.rhx .btn.gh:before{background:#fff}.rhx .btn.gh:hover{color:var(--nv);box-shadow:inset 0 0 0 1.5px #fff}.rhx .btn.ol{background:transparent;color:var(--nv);box-shadow:inset 0 0 0 1.5px #c9d5dd}.rhx .btn.ol:before{background:var(--nv)}.rhx .btn.ol:hover{color:#fff;box-shadow:inset 0 0 0 1.5px var(--nv)}.rhx .lnk{display:inline-flex;align-items:center;gap:8px;font-weight:700;font-size:15px;color:var(--tl)}.rhx .lnk .ico{width:17px;height:17px;transition:transform .3s}.rhx .lnk:hover{color:var(--td)}.rhx .lnk:hover .ico{transform:translate(5px)}.rhx.js [data-r]{opacity:0;transition:opacity .9s cubic-bezier(.2,.7,.2,1),transform .9s cubic-bezier(.2,.7,.2,1),clip-path 1.1s cubic-bezier(.7,0,.2,1);transition-delay:var(--d, 0s)}.rhx.js [data-r=up]{transform:translateY(36px)}.rhx.js [data-r=left]{transform:translate(-40px)}.rhx.js [data-r=right]{transform:translate(40px)}.rhx.js [data-r=zoom]{transform:scale(.94)}.rhx.js [data-r=mask]{opacity:1;clip-path:inset(0 100% 0 0 round 24px)}.rhx.js [data-r=maskup]{opacity:1;clip-path:inset(100% 0 0 0 round 24px)}.rhx.js [data-r].in{opacity:1;transform:none}.rhx.js [data-r^=mask].in{clip-path:inset(0 0 0 0 round 24px)}.rhx .hx{position:sticky;top:0;z-index:60;background:#fff;transition:box-shadow .3s}.rhx .hx.sc{box-shadow:0 10px 30px -18px #0b1d3359}.rhx .util{background:var(--dk);color:#b9c6d3;font-size:13px;overflow:hidden;max-height:44px;transition:max-height .35s}.rhx .hx.sc .util{max-height:0}.rhx .util .wrap{display:flex;justify-content:space-between;align-items:center;gap:20px;height:40px}.rhx .util b{color:#fff;font-weight:600}.rhx .util a{color:var(--tlt);font-weight:700}.rhx .util a:hover{color:#fff}.rhx .util .u-r{display:flex;gap:22px;align-items:center}.rhx .bar .wrap{display:flex;align-items:center;gap:28px;height:86px;transition:height .35s}.rhx .hx.sc .bar .wrap{height:70px}.rhx .logo img{height:64px;width:auto;transition:height .35s}.rhx .hx.sc .logo img{height:52px}.rhx .nav{display:flex;align-items:center;gap:4px;margin-left:auto}.rhx .nav>a,.rhx .nav .dd>button.ddb{position:relative;display:inline-flex;align-items:center;gap:6px;padding:10px 13px;font-size:15px;font-weight:600;color:var(--nv);border-radius:10px}.rhx .nav>a:after,.rhx .nav .dd>button.ddb:after{content:"";position:absolute;left:13px;right:13px;bottom:4px;height:2px;background:var(--tl);transform:scaleX(0);transform-origin:left;transition:transform .35s}.rhx .nav>a:hover,.rhx .nav .dd>button.ddb:hover{color:var(--tl)}.rhx .nav>a:hover:after,.rhx .nav .dd:hover>button.ddb:after{transform:scaleX(1)}.rhx .nav .ddb .ico{width:14px;height:14px;transition:transform .3s}.rhx .dd{position:relative}.rhx .dd:hover .ddb .ico,.rhx .dd.op .ddb .ico{transform:rotate(180deg)}.rhx .mm{position:absolute;top:100%;left:50%;width:560px;padding:12px;background:#fff;border-radius:20px;box-shadow:0 30px 60px -20px #0b1d334d;border:1px solid var(--ln);display:grid;grid-template-columns:1fr 1fr;gap:4px;opacity:0;visibility:hidden;transform:translate(-50%,10px);transition:.3s}.rhx .dd:hover .mm,.rhx .dd:focus-within .mm{opacity:1;visibility:visible;transform:translate(-50%)}.rhx .mm a{display:flex;align-items:center;gap:12px;padding:12px;border-radius:12px;font-size:14px;font-weight:600;color:var(--nv);line-height:1.35;transition:background .25s}.rhx .mm a span.mi{width:36px;height:36px;border-radius:10px;background:#eaf3f4;color:var(--tl);display:grid;place-items:center;flex:none;transition:.25s}.rhx .mm a span.mi .ico{width:18px;height:18px}.rhx .mm a:hover{background:var(--gr)}.rhx .mm a:hover span.mi{background:var(--tl);color:#fff}.rhx .nav>a.hcta{margin-left:10px;padding:13px 24px;color:#fff;border-radius:999px;font-weight:700}.rhx .nav>a.hcta:after{display:none}.rhx .nav>a.hcta:hover{color:#fff}.rhx button.burger{display:none;width:46px;height:46px;border-radius:12px;background:var(--gr);margin-left:auto;position:relative}.rhx button.burger span{position:absolute;left:13px;right:13px;height:2px;background:var(--nv);border-radius:2px;transition:.3s}.rhx button.burger span:nth-child(1){top:16px}.rhx button.burger span:nth-child(2){top:22px}.rhx button.burger span:nth-child(3){top:28px}.rhx .hx.open button.burger span:nth-child(1){top:22px;transform:rotate(45deg)}.rhx .hx.open button.burger span:nth-child(2){opacity:0}.rhx .hx.open button.burger span:nth-child(3){top:22px;transform:rotate(-45deg)}.rhx .prog{position:absolute;left:0;bottom:0;height:3px;width:100%;background:var(--tl);transform-origin:left;transform:scaleX(var(--sp, 0))}.rhx .tag{display:inline-flex;align-items:center;gap:10px;padding:8px 16px 8px 10px;border-radius:999px;background:#ffffff12;border:1px solid rgba(255,255,255,.14);font-size:12px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:#fff;margin-bottom:24px;justify-self:start}.rhx .tag i{width:8px;height:8px;border-radius:50%;background:var(--tlt);box-shadow:0 0 #6fc3cc99;animation:rhxPulse 2.2s infinite}.rhx .ht{font-size:clamp(36px,4.6vw,62px);line-height:1.05;font-weight:800;color:#fff;letter-spacing:-.03em;margin:0 0 22px}.rhx .ht em{font-style:normal;color:var(--tlt)}.rhx .hp{font-size:clamp(16px,1.3vw,18px);line-height:1.7;max-width:520px;margin:0 0 32px}.rhx .hbtns{display:flex;flex-wrap:wrap;gap:14px}.rhx .ticks{display:flex;flex-wrap:wrap;gap:10px 22px;margin-top:30px;font-size:14px;font-weight:600;color:#e2eaf1}.rhx .ticks span{display:inline-flex;align-items:center;gap:8px}.rhx .ticks .ico{width:16px;height:16px;color:var(--tlt);stroke-width:2.4}.rhx .ap-hd{text-align:center;max-width:760px;margin:0 auto 64px}.rhx .ap-hd .eye{justify-content:center}.rhx .ap{position:relative;display:grid;grid-template-columns:repeat(5,1fr);gap:20px}.rhx .ap-line{position:absolute;left:10%;right:10%;top:31px;height:2px;background:var(--ln)}.rhx .ap-fill{position:absolute;inset:0;background:var(--tl);transform-origin:left;transform:scaleX(var(--p, 0))}.rhx .ap-s{position:relative;text-align:center;padding:0 6px}.rhx .ap-dot{width:64px;height:64px;border-radius:50%;margin:0 auto 26px;background:#fff;border:2px solid var(--ln);display:grid;place-items:center;font-weight:800;color:#a3b1be;font-size:16px;position:relative;z-index:1;transition:background .5s,border-color .5s,color .5s,transform .5s,box-shadow .5s}.rhx .ap-s.on .ap-dot{background:var(--tl);border-color:var(--tl);color:#fff;transform:scale(1.08);box-shadow:0 0 0 8px #247c871f}.rhx .ap-s .h3{transition:color .4s}.rhx .ap-s p{font-size:15px;opacity:.55;transition:opacity .5s}.rhx .ap-s.on p{opacity:1}.rhx .ap-s:hover .ap-dot{transform:scale(1.12)}.rhx .cta{background:var(--nv);color:#c3d0dc;overflow:hidden}.rhx .cta:before{content:"";position:absolute;inset:-40px;background-image:radial-gradient(rgba(111,195,204,.25) 1px,transparent 1.4px);background-size:26px 26px;animation:rhxDrift 30s linear infinite;-webkit-mask-image:linear-gradient(120deg,#000,transparent 50%);mask-image:linear-gradient(120deg,#000,transparent 50%)}.rhx .cta-g{position:relative;display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.05fr);gap:clamp(36px,5vw,80px);align-items:center}.rhx .cta .lead{margin-bottom:32px}.rhx .cta .hbtns{margin-bottom:10px}.rhx .cf{background:#fff;border-radius:28px;padding:clamp(24px,3vw,40px);box-shadow:0 40px 80px -40px #0009;color:var(--tx)}.rhx .cf .h3{font-size:24px;margin-bottom:6px}.rhx .cf .sub{font-size:14.5px;margin:0 0 24px;color:#5b6878}.rhx .cf-g{display:grid;grid-template-columns:1fr 1fr;gap:16px}.rhx .ff{position:relative;display:block}.rhx .ff.w{grid-column:1/-1}.rhx .ff input,.rhx .ff select,.rhx .ff textarea{display:block;width:100%;font:inherit;font-size:15px;color:var(--nv);background:#fff;border:1.5px solid #D7E0E7;border-radius:14px;padding:24px 16px 10px;height:auto;min-height:58px;line-height:1.4;box-shadow:none;outline:0;transition:border-color .25s,box-shadow .25s;-webkit-appearance:none;appearance:none;margin:0}.rhx .ff textarea{resize:vertical;min-height:110px}.rhx .ff select{padding-right:40px;cursor:pointer}.rhx .ff.sel:after{content:"";position:absolute;right:18px;top:26px;width:8px;height:8px;border-right:2px solid var(--tl);border-bottom:2px solid var(--tl);transform:rotate(45deg);pointer-events:none}.rhx .ff input:focus,.rhx .ff select:focus,.rhx .ff textarea:focus{border-color:var(--tl);box-shadow:0 0 0 4px #247c871f}.rhx .ff .fl{position:absolute;left:17px;top:18px;font-size:15px;color:#7a8796;pointer-events:none;transition:top .2s,font-size .2s,color .2s;font-weight:500}.rhx .ff .fl i{font-style:normal;color:var(--tl)}.rhx .ff input:focus+.fl,.rhx .ff input:not(:placeholder-shown)+.fl,.rhx .ff textarea:focus+.fl,.rhx .ff textarea:not(:placeholder-shown)+.fl,.rhx .ff select+.fl{top:8px;font-size:11.5px;font-weight:700;color:var(--tl);letter-spacing:.04em}.rhx button.cf-btn{margin-top:20px;width:100%;justify-content:center;display:flex;align-items:center;gap:12px;padding:18px 24px;border-radius:999px;background:var(--tl);color:#fff;font-weight:700;font-size:16px;transition:background .3s,transform .3s}.rhx button.cf-btn:hover,.rhx button.cf-btn:focus{background:var(--td);color:#fff;transform:translateY(-2px)}.rhx button.cf-btn .ico{width:18px;height:18px;transition:transform .3s}.rhx button.cf-btn:hover .ico{transform:translate(5px)}.rhx .cf-note{font-size:12.5px;color:#7a8796;margin-top:12px;text-align:center}.rhx .ft{background:var(--dk);color:#9fb0c1;padding:72px 0 28px;font-size:15px}.rhx .ft-g{display:grid;grid-template-columns:1.5fr 1fr 1fr 1.2fr;gap:40px}.rhx .ft-logo{display:inline-block;background:#fff;border-radius:16px;padding:10px 14px;margin-bottom:18px}.rhx .ft-logo img{height:62px;width:auto}.rhx .ft b.t{display:block;color:#fff;font-size:15px;margin-bottom:16px}.rhx .ft-g a{display:block;padding:4px 0;transition:color .25s,transform .25s}.rhx .ft-g a:hover{color:var(--tlt);transform:translate(4px)}.rhx .ft-b{display:flex;justify-content:space-between;align-items:center;gap:20px;border-top:1px solid rgba(255,255,255,.1);margin-top:48px;padding-top:24px;font-size:13.5px}.rhx button.top{position:relative;width:52px;height:52px;border-radius:50%;display:grid;place-items:center;color:#fff;background:#ffffff0f;transition:background .3s}.rhx button.top:hover,.rhx button.top:focus{background:var(--tl);color:#fff}.rhx button.top svg.rg{position:absolute;inset:0;width:52px;height:52px;transform:rotate(-90deg)}.rhx button.top svg.rg circle{fill:none;stroke:var(--tlt);stroke-width:2;stroke-dasharray:150.8;stroke-dashoffset:calc(150.8 - 150.8 * var(--sp, 0))}.rhx button.top .ico{width:20px;height:20px}@keyframes rhxFill{to{transform:scaleX(1)}}@keyframes rhxMq{to{transform:translate(-50%)}}@keyframes rhxBob{0%,to{transform:translateY(0)}50%{transform:translateY(-10px)}}@keyframes rhxSpin{to{transform:rotate(360deg)}}@keyframes rhxPulse{0%{box-shadow:0 0 #6fc3cc99}80%,to{box-shadow:0 0 0 10px #6fc3cc00}}@keyframes rhxRing{0%{transform:scale(1);opacity:.9}to{transform:scale(1.9);opacity:0}}@keyframes rhxDrift{to{transform:translate(26px,26px)}}@media(max-width:1100px){.rhx .nav>a,.rhx .nav .dd>button.ddb{padding:10px 9px;font-size:14px}.rhx .nav>a.hcta{display:none}}@media(max-width:960px){.rhx .util .u-r span{display:none}.rhx button.burger{display:block}.rhx .bar .wrap{height:74px}.rhx .logo img{height:54px}.rhx .nav{position:absolute;left:0;right:0;top:100%;background:#fff;flex-direction:column;align-items:stretch;gap:0;padding:8px 20px 22px;box-shadow:0 24px 40px -20px #0b1d3359;border-top:1px solid var(--ln);max-height:0;overflow:hidden;opacity:0;visibility:hidden;transition:max-height .45s,opacity .3s,visibility 0s .45s;margin:0}.rhx .hx.open .nav{max-height:calc(100vh - 80px);overflow-y:auto;opacity:1;visibility:visible;transition:max-height .45s,opacity .3s}.rhx .nav>a,.rhx .nav .dd>button.ddb{width:100%;padding:15px 4px;font-size:16px;border-bottom:1px solid var(--ln);border-radius:0;justify-content:space-between}.rhx .nav>a:after,.rhx .nav .dd>button.ddb:after{display:none}.rhx .mm{position:static;width:auto;transform:none;opacity:1;visibility:visible;box-shadow:none;border:0;grid-template-columns:1fr;padding:0;max-height:0;overflow:hidden;transition:max-height .4s;border-radius:0}.rhx .dd:hover .mm,.rhx .dd:focus-within .mm{transform:none}.rhx .dd.op .mm{max-height:520px;padding:6px 0}.rhx .dd:not(.op):hover .ddb .ico{transform:none}.rhx .nav>a.hcta{display:inline-flex;justify-content:center;margin:18px 0 0;border-bottom:0;padding:15px 24px}.rhx .hero-in{grid-template-columns:1fr;gap:34px}.rhx .h-media{order:-1;aspect-ratio:16/11;min-height:0}.rhx .fc1{left:12px;bottom:14px}.rhx .fc2,.rhx .h-ring{display:none}.rhx .ab,.rhx .why-g,.rhx .ld,.rhx .cta-g,.rhx .fac-g,.rhx .ww-hd{grid-template-columns:1fr}.rhx .ld-ph{order:-1;max-width:360px}.rhx .sv{grid-template-columns:1fr}.rhx .sv-tabs{flex-direction:row;overflow-x:auto;border-left:0;gap:8px;scrollbar-width:none;padding-bottom:4px;margin:0 -20px;padding-left:20px;padding-right:20px}.rhx .sv-tabs::-webkit-scrollbar{display:none}.rhx .sv-ind{display:none}.rhx button.sv-tab{flex:none;padding:11px 18px;font-size:14px;border-radius:999px;background:#fff;border:1px solid var(--ln);white-space:nowrap}.rhx button.sv-tab.on{padding-left:18px;background:var(--nv);color:#fff;border-color:var(--nv)}.rhx button.sv-tab.on .nm{color:var(--tlt)}.rhx button.sv-tab .ico{display:none}.rhx .ex{flex-direction:column;height:auto}.rhx .ex-p,.rhx .ex-p.on{flex:none;height:200px}.rhx .ex-p img{opacity:1}.rhx .ex-p .ex-c .go{opacity:1;transform:none;width:40px;height:40px}.rhx .ex-p:not(.on) .ex-c b{font-size:18px}.rhx .wf{grid-template-columns:1fr 1fr}.rhx .ap{grid-template-columns:1fr;gap:0;padding-left:0}.rhx .ap-line{inset:10px auto 10px 31px;width:2px;height:auto}.rhx .ap-fill{transform-origin:top;transform:scaleY(var(--p, 0))}.rhx .ap-s{display:grid;grid-template-columns:64px 1fr;column-gap:20px;text-align:left;padding:0 0 28px}.rhx .ap-dot{grid-row:1/3;margin:0}.rhx .ap-s .h3{align-self:end;margin-top:6px}.rhx .gm-g{grid-template-columns:1fr}.rhx .gmc{min-height:0}.rhx .bl-top{grid-template-columns:1fr}.rhx .bl-grid{grid-template-columns:1fr 1fr}.rhx .ac-hd{grid-template-columns:1fr;gap:14px}.rhx .ac-tabs{display:flex;overflow-x:auto;scrollbar-width:none;margin:0 -20px 18px;padding:4px 20px 12px;scroll-padding-inline:20px;scroll-snap-type:x proximity}.rhx .ac-tabs::-webkit-scrollbar{display:none}.rhx button.ac-tab{flex:none;min-width:220px;scroll-snap-align:start}.rhx button.ac-tab.on{transform:none}.rhx button.ac-tab.on:after{display:none}.rhx .ac-p{grid-template-columns:1fr}.rhx .ac-im{min-height:0;aspect-ratio:16/9}.rhx .stats{grid-template-columns:1fr 1fr}.rhx .st:nth-child(2){border-right:0}.rhx .st:nth-child(-n+2){border-bottom:1px solid var(--ln)}.rhx .ft-g{grid-template-columns:1fr 1fr}}@media(max-width:600px){.rhx .util{display:none}.rhx .ht{font-size:34px}.rhx .h-tabs{gap:10px}.rhx button.h-tab span{display:none}.rhx .h-ctrl{gap:16px}.rhx .h-arr .cnt{display:none}.rhx button.ar{width:46px;height:46px}.rhx .fcard{max-width:240px;padding:10px 14px 10px 10px}.rhx .fcard .fi{width:38px;height:38px}.rhx .hbtns .btn{flex:1 1 100%;justify-content:center}.rhx .st{padding:28px 18px}.rhx .sti{width:48px;height:48px;margin-bottom:16px}.rhx .sti .ico{width:22px;height:22px}.rhx .ab-media{padding-bottom:60px}.rhx .ab-badge{left:12px;bottom:12px;max-width:200px}.rhx .wf{grid-template-columns:1fr}.rhx .ld-tag{left:8px;bottom:16px}.rhx .ld-fr{transform:translate(12px,12px)}.rhx .fbox{padding:22px}.rhx .fx li{flex-direction:column;align-items:flex-start;gap:8px}.rhx .cf-g{grid-template-columns:1fr}.rhx .bl-grid{grid-template-columns:1fr;gap:0}.rhx .bc{display:grid;grid-template-columns:120px minmax(0,1fr);gap:16px;align-items:center;border:0;border-bottom:1px solid var(--ln);border-radius:0;padding:16px 0;background:none}.rhx .bc:hover{transform:none;box-shadow:none}.rhx .bc .im{border-radius:10px}.rhx .bc .tx{padding:0}.rhx .bc .h3,.rhx .br .h3{font-size:15px;margin:4px 0 0}.rhx .bc .lnk{display:none}.rhx .br{grid-template-columns:120px minmax(0,1fr);gap:16px;padding:16px 0}.rhx .br .im{border-radius:10px}.rhx .lc{font-size:11px}.rhx button.ac-tab{min-width:200px;padding:12px 14px}.rhx button.ac-tab b{font-size:17px}.rhx .ac-tb{width:40px;height:40px}.rhx .ac-b ul{grid-template-columns:1fr}.rhx .ac-b .btn{width:100%;justify-content:center}.rhx .ac-bd{left:16px;bottom:14px;width:96px}.rhx .sv-b{padding:42px 22px 26px}.rhx .ft-g{grid-template-columns:1fr}.rhx .ft-b{flex-direction:column-reverse;align-items:flex-start}}@media(prefers-reduced-motion:reduce){.rhx *,.rhx *:before,.rhx *:after{animation:none!important;transition-duration:.01s!important;transition-delay:0s!important}.rhx.js [data-r]{opacity:1;transform:none;clip-path:none}.rhx.js .words .w{color:var(--nv)}.rhx.js .chips li{opacity:1;transform:none}}.rhx .sp-hero{position:relative;background:var(--dk);color:#c3d0dc;padding:clamp(40px,5vw,64px) 0 clamp(64px,8vw,110px);overflow:hidden}.rhx .sp-hero:before{content:"";position:absolute;inset:-40px;background-image:radial-gradient(rgba(111,195,204,.22) 1px,transparent 1.4px);background-size:26px 26px;animation:rhxDrift 30s linear infinite;-webkit-mask-image:linear-gradient(115deg,#000,transparent 55%);mask-image:linear-gradient(115deg,#000,transparent 55%)}.rhx .sp-crumb{position:relative;display:flex;flex-wrap:wrap;align-items:center;gap:10px;font-size:13.5px;font-weight:600;color:#8fa3b7;margin-bottom:clamp(28px,4vw,48px)}.rhx .sp-crumb a:hover{color:var(--tlt)}.rhx .sp-crumb .ico{width:14px;height:14px;opacity:.6}.rhx .sp-crumb span[aria-current]{color:#fff}.rhx .sp-hero-g{position:relative;display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.02fr);gap:clamp(36px,5vw,80px);align-items:center}.rhx .sp-hero .ht{font-size:clamp(36px,4.4vw,58px)}.rhx .sp-media{position:relative;padding:0 0 56px 56px}.rhx .sp-m1{border-radius:28px;overflow:hidden;aspect-ratio:5/4;box-shadow:0 40px 80px -40px #000000b3}.rhx .sp-m1 img,.rhx .sp-m2 img{width:100%;height:100%;object-fit:cover}.rhx .sp-m1 img{transform:scale(1.06);transition:transform 1.6s cubic-bezier(.2,.7,.2,1)}.rhx .sp-m1.in img,.rhx:not(.js) .sp-m1 img{transform:scale(1)}.rhx .sp-m2{position:absolute;left:0;bottom:0;width:42%;aspect-ratio:1/1;border-radius:22px;overflow:hidden;border:6px solid var(--dk);box-shadow:0 30px 60px -30px #000000b3}.rhx .sp-fc{position:absolute;right:-14px;top:34px;display:flex;align-items:center;gap:12px;background:#fff;color:var(--tx);border-radius:18px;padding:12px 18px 12px 12px;font-size:13px;line-height:1.4;max-width:250px;box-shadow:0 24px 50px -20px #00000080;animation:rhxBob 6s ease-in-out infinite}.rhx .sp-fc b{display:block;color:var(--nv);font-size:14px}.rhx .sp-fc .fi{width:44px;height:44px;border-radius:12px;background:#eaf3f4;color:var(--tl);display:grid;place-items:center;flex:none}.rhx .sp-sub{position:sticky;top:var(--hh, 70px);z-index:50;background:#fffffff5;-webkit-backdrop-filter:blur(10px);backdrop-filter:blur(10px);border-bottom:1px solid var(--ln)}.rhx .sp-sub .wrap{display:flex;align-items:center;gap:18px}.rhx .sp-sub-l{display:flex;gap:4px;overflow-x:auto;scrollbar-width:none;flex:1;min-width:0}.rhx .sp-sub-l::-webkit-scrollbar{display:none}.rhx .sp-sub-l a{position:relative;flex:none;padding:18px 14px;font-size:14px;font-weight:700;color:#6b7a8a;white-space:nowrap;transition:color .25s}.rhx .sp-sub-l a:after{content:"";position:absolute;left:14px;right:14px;bottom:-1px;height:3px;border-radius:3px 3px 0 0;background:var(--tl);transform:scaleX(0);transition:transform .35s}.rhx .sp-sub-l a:hover,.rhx .sp-sub-l a.on{color:var(--nv)}.rhx .sp-sub-l a.on:after{transform:scaleX(1)}.rhx .sp-sub .btn{padding:11px 20px;font-size:14px;flex:none}.rhx .sp-ov{display:grid;grid-template-columns:minmax(0,1.05fr) minmax(0,1fr);gap:clamp(40px,6vw,96px);align-items:center}.rhx .sp-ov-im{position:relative;border-radius:28px;overflow:hidden;aspect-ratio:4/4.4}.rhx .sp-ov-im img{width:100%;height:115%;object-fit:cover;margin-top:-7%}.rhx .sp-ov-q{position:absolute;left:20px;right:20px;bottom:20px;background:#0b1d33db;-webkit-backdrop-filter:blur(6px);backdrop-filter:blur(6px);color:#e2eaf1;border-radius:20px;padding:20px 22px;font-size:15px;line-height:1.55}.rhx .sp-ov-q b{display:block;color:#fff;font-size:16px;margin-bottom:4px}.rhx .sp-ov p.sm{margin-bottom:18px}.rhx .sp-pts{display:grid;gap:14px;margin:30px 0 34px}.rhx .sp-pt{display:flex;gap:16px;align-items:flex-start;padding:18px 20px;border:1px solid var(--ln);border-radius:18px;background:#fff;transition:border-color .3s,box-shadow .3s,transform .3s}.rhx .sp-pt:hover{border-color:#247c8759;box-shadow:0 20px 40px -26px #0b1d3359;transform:translate(4px)}.rhx .sp-pt .pi{width:44px;height:44px;border-radius:12px;background:#eaf3f4;color:var(--tl);display:grid;place-items:center;flex:none;transition:background .3s,color .3s}.rhx .sp-pt:hover .pi{background:var(--tl);color:#fff}.rhx .sp-pt b{display:block;color:var(--nv);font-size:16px;margin-bottom:2px}.rhx .sp-pt span.t{font-size:14.5px;line-height:1.55}.rhx .sp-gr{background:var(--gr)}.rhx .sp-hd{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:24px 60px;align-items:end;margin-bottom:52px}.rhx .sp-hd .h2{margin:0}.rhx .sp-x{display:grid;grid-template-columns:minmax(0,.8fr) minmax(0,1.5fr);gap:28px;align-items:start}.rhx .sp-xl{display:flex;flex-direction:column;gap:6px;position:sticky;top:calc(var(--hh, 70px) + 80px)}.rhx button.sp-xt{display:flex;align-items:center;gap:14px;width:100%;padding:16px 18px;border-radius:16px;font-size:15.5px;font-weight:700;color:var(--nv);line-height:1.35;transition:background .3s,color .3s,box-shadow .3s}.rhx button.sp-xt .nm{font-size:12px;font-weight:800;color:#a3b1be;letter-spacing:.06em;width:22px;flex:none;transition:color .3s}.rhx button.sp-xt .ico{width:18px;height:18px;margin-left:auto;opacity:0;transform:translate(-8px);transition:.3s}.rhx button.sp-xt:hover{background:#fff}.rhx button.sp-xt.on{background:var(--nv);color:#fff;box-shadow:0 20px 40px -22px #0b1d3399}.rhx button.sp-xt.on .nm{color:var(--tlt)}.rhx button.sp-xt.on .ico,.rhx button.sp-xt:hover .ico{opacity:1;transform:none}.rhx .sp-xps{position:relative;display:grid}.rhx .sp-xp{grid-area:1/1;background:#fff;border-radius:28px;overflow:hidden;box-shadow:0 30px 60px -40px #0b1d3359;opacity:0;visibility:hidden;transform:translateY(14px);transition:opacity .45s,transform .55s cubic-bezier(.2,.7,.2,1),visibility 0s .45s}.rhx .sp-xp:not(.on){position:absolute;left:0;right:0;top:0}.rhx .sp-xp.on{opacity:1;visibility:visible;transform:none;transition:opacity .45s,transform .55s cubic-bezier(.2,.7,.2,1)}.rhx .sp-xim{position:relative;aspect-ratio:16/8;overflow:hidden}.rhx .sp-xim img{width:100%;height:100%;object-fit:cover;transform:scale(1.08);transition:transform 1.4s cubic-bezier(.2,.7,.2,1)}.rhx .sp-xp.on .sp-xim img{transform:scale(1)}.rhx .sp-xim .k{position:absolute;left:20px;top:20px;background:#0b1d33cc;color:#fff;font-size:12px;font-weight:800;letter-spacing:.1em;text-transform:uppercase;padding:8px 14px;border-radius:999px}.rhx .sp-xb{padding:clamp(24px,3vw,40px)}.rhx .sp-xb>p{margin-bottom:22px}.rhx .sp-xb ul{display:grid;grid-template-columns:1fr 1fr;gap:12px 26px;margin-bottom:8px}.rhx .sp-xb li,.rhx .sp-for li{display:flex;gap:10px;font-size:15px;line-height:1.5}.rhx .sp-xb li .ico,.rhx .sp-for li .ico{width:18px;height:18px;color:var(--tl);stroke-width:2.4;margin-top:2px}.rhx .sp-std{background:var(--nv);color:#c3d0dc;overflow:hidden}.rhx .sp-std .lead{color:#c3d0dc}.rhx .sp-std-g{display:grid;grid-template-columns:minmax(0,1.25fr) minmax(0,1fr);gap:clamp(28px,4vw,56px);align-items:stretch}.rhx .sp-grp+.sp-grp{margin-top:30px}.rhx .sp-grp h3{font-size:12px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:var(--tlt);margin-bottom:14px}.rhx .sp-chips{display:flex;flex-wrap:wrap;gap:10px}.rhx button.sp-sc{display:inline-flex;align-items:center;gap:10px;padding:10px 16px 10px 10px;border-radius:999px;background:#ffffff0d;border:1px solid rgba(255,255,255,.14);color:#e2eaf1;font-size:14px;font-weight:600;transition:background .3s,border-color .3s,transform .3s}.rhx button.sp-sc b{display:inline-grid;place-items:center;min-width:46px;height:28px;padding:0 8px;border-radius:999px;background:#6fc3cc24;color:var(--tlt);font-size:12px;letter-spacing:.06em}.rhx button.sp-sc:hover{border-color:#6fc3cc99;transform:translateY(-2px)}.rhx button.sp-sc.on{background:var(--tl);border-color:var(--tl);color:#fff}.rhx button.sp-sc.on b{background:#fff3;color:#fff}.rhx .sp-sd{position:relative;background:#ffffff0a;border:1px solid rgba(255,255,255,.12);border-radius:28px;padding:clamp(26px,3vw,40px);display:flex;flex-direction:column}.rhx .sp-sd .code{font-size:clamp(54px,6vw,84px);font-weight:800;line-height:1;letter-spacing:-.03em;color:transparent;-webkit-text-stroke:1.5px var(--tlt);margin-bottom:18px}.rhx .sp-sd .h3{color:#fff;font-size:24px}.rhx .sp-sd p{font-size:15.5px;margin-bottom:22px}.rhx .sp-sd .fx-in{animation:spIn .5s cubic-bezier(.2,.7,.2,1)}.rhx .sp-sd small{margin-top:auto;display:block;font-size:12.5px;line-height:1.55;color:#8fa3b7;border-top:1px solid rgba(255,255,255,.1);padding-top:16px}.rhx .sp-ck{display:grid;grid-template-columns:minmax(0,1.35fr) minmax(0,1fr);gap:clamp(28px,4vw,56px);align-items:start}.rhx .sp-ckl{display:grid;grid-template-columns:1fr 1fr;gap:12px}.rhx label.sp-ci{position:relative;display:flex;gap:14px;align-items:flex-start;padding:18px;background:#fff;border:1px solid var(--ln);border-radius:18px;cursor:pointer;font-size:14.5px;line-height:1.5;transition:border-color .3s,box-shadow .3s,background .3s}.rhx label.sp-ci:hover{border-color:#247c8766}.rhx label.sp-ci input{position:absolute;opacity:0;pointer-events:none}.rhx label.sp-ci .bx{width:24px;height:24px;border-radius:8px;border:2px solid #C9D5DD;display:grid;place-items:center;flex:none;color:#fff;transition:background .25s,border-color .25s}.rhx label.sp-ci .bx .ico{width:14px;height:14px;stroke-width:3;transform:scale(0);transition:transform .25s cubic-bezier(.3,1.6,.5,1)}.rhx label.sp-ci b{display:block;color:var(--nv);font-size:15px}.rhx label.sp-ci input:checked~.bx{background:var(--tl);border-color:var(--tl)}.rhx label.sp-ci input:checked~.bx .ico{transform:scale(1)}.rhx label.sp-ci:has(input:checked){border-color:var(--tl);box-shadow:0 16px 34px -24px #247c87b3}.rhx label.sp-ci input:focus-visible~.bx{outline:2px solid var(--tl);outline-offset:3px}.rhx .sp-res{position:sticky;top:calc(var(--hh, 70px) + 80px);background:var(--nv);color:#c3d0dc;border-radius:28px;padding:clamp(26px,3vw,38px);text-align:center}.rhx .sp-ring{position:relative;width:150px;height:150px;margin:0 auto 22px}.rhx .sp-ring svg{width:150px;height:150px;transform:rotate(-90deg)}.rhx .sp-ring circle{fill:none;stroke-width:8}.rhx .sp-ring .bg{stroke:#ffffff1a}.rhx .sp-ring .fg{stroke:var(--tlt);stroke-linecap:round;stroke-dasharray:402.1;stroke-dashoffset:calc(402.1 - 402.1 * var(--ck, 0));transition:stroke-dashoffset .7s cubic-bezier(.2,.7,.2,1)}.rhx .sp-ring .v{position:absolute;inset:0;display:grid;place-content:center;color:#fff;font-size:40px;font-weight:800;line-height:1}.rhx .sp-ring .v small{display:block;font-size:13px;font-weight:600;color:#8fa3b7;margin-top:6px}.rhx .sp-res .h3{color:#fff}.rhx .sp-res p{font-size:15px;margin-bottom:24px;min-height:4.6em}.rhx .sp-res .btn{width:100%;justify-content:center}.rhx .sp-res small{display:block;margin-top:16px;font-size:12px;color:#8fa3b7}.rhx .sp-for{display:grid;grid-template-columns:repeat(4,1fr);gap:18px}.rhx .sp-fcd{position:relative;border:1px solid var(--ln);border-radius:24px;padding:28px 24px;background:#fff;overflow:hidden;transition:transform .4s cubic-bezier(.2,.7,.2,1),box-shadow .4s,border-color .4s}.rhx .sp-fcd:before{content:"";position:absolute;left:0;right:0;top:0;height:3px;background:var(--tl);transform:scaleX(0);transform-origin:left;transition:transform .5s cubic-bezier(.7,0,.2,1)}.rhx .sp-fcd:hover{transform:translateY(-6px);box-shadow:0 30px 50px -30px #0b1d3366;border-color:transparent}.rhx .sp-fcd:hover:before{transform:scaleX(1)}.rhx .sp-fcd .pi{width:52px;height:52px;border-radius:14px;background:#eaf3f4;color:var(--tl);display:grid;place-items:center;margin-bottom:20px;transition:background .3s,color .3s}.rhx .sp-fcd:hover .pi{background:var(--nv);color:#fff}.rhx .sp-fcd .h3{font-size:18px}.rhx .sp-fcd p{font-size:14.5px;line-height:1.6}.rhx .sp-rel{display:grid;grid-template-columns:repeat(4,1fr);gap:18px}.rhx a.sp-rc{display:flex;flex-direction:column;background:#fff;border-radius:24px;padding:26px 24px 24px;border:1px solid var(--ln);transition:transform .4s cubic-bezier(.2,.7,.2,1),box-shadow .4s}.rhx a.sp-rc:hover{transform:translateY(-6px);box-shadow:0 30px 50px -30px #0b1d3366}.rhx .sp-rc .bd{width:76px;height:76px;border-radius:50%;background:var(--gr);display:grid;place-items:center;margin-bottom:20px;transition:transform .5s cubic-bezier(.3,1.4,.5,1)}.rhx a.sp-rc:hover .bd{transform:rotate(-8deg) scale(1.06)}.rhx .sp-rc .bd img{width:58px;height:58px;object-fit:contain}.rhx .sp-rc b.k{font-size:12px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:var(--tl);margin-bottom:6px}.rhx .sp-rc .h3{font-size:18px}.rhx .sp-rc p{font-size:14.5px;line-height:1.6;margin-bottom:18px}.rhx .sp-rc .lnk{margin-top:auto;font-size:14px}.rhx a.sp-rc:hover .lnk .ico{transform:translate(5px)}.rhx .sp-faq-g{display:grid;grid-template-columns:minmax(0,.8fr) minmax(0,1.4fr);gap:clamp(32px,5vw,80px);align-items:start}.rhx .sp-faq details{border-bottom:1px solid var(--ln)}.rhx .sp-faq details:first-child{border-top:1px solid var(--ln)}.rhx .sp-faq summary{list-style:none;display:flex;align-items:center;justify-content:space-between;gap:20px;padding:22px 0;cursor:pointer;font-size:17px;font-weight:700;color:var(--nv);transition:color .25s}.rhx .sp-faq summary::-webkit-details-marker{display:none}.rhx .sp-faq summary:hover{color:var(--tl)}.rhx .sp-faq summary .pm{position:relative;width:34px;height:34px;border-radius:50%;background:var(--gr);flex:none;transition:background .3s,transform .4s}.rhx .sp-faq summary .pm:before,.rhx .sp-faq summary .pm:after{content:"";position:absolute;left:50%;top:50%;width:12px;height:2px;margin:-1px 0 0 -6px;background:var(--nv);border-radius:2px;transition:transform .35s,background .3s}.rhx .sp-faq summary .pm:after{transform:rotate(90deg)}.rhx .sp-faq details[open] summary .pm{background:var(--tl);transform:rotate(180deg)}.rhx .sp-faq details[open] summary .pm:before,.rhx .sp-faq details[open] summary .pm:after{background:#fff}.rhx .sp-faq details[open] summary .pm:after{transform:rotate(0)}.rhx .sp-faq .ans{padding:0 54px 24px 0;font-size:15.5px;animation:spIn .45s cubic-bezier(.2,.7,.2,1)}.rhx .sp-note{margin-top:28px;font-size:13px;line-height:1.6;color:#6b7a8a;padding:16px 20px;background:var(--gr);border-radius:14px}.rhx .mm a.cur{background:var(--gr)}.rhx .mm a.cur span.mi{background:var(--tl);color:#fff}@keyframes spIn{0%{opacity:0;transform:translateY(8px)}to{opacity:1;transform:none}}@media(max-width:1100px){.rhx .sp-for,.rhx .sp-rel{grid-template-columns:1fr 1fr}}@media(max-width:960px){.rhx .sp-hero-g,.rhx .sp-ov,.rhx .sp-hd,.rhx .sp-x,.rhx .sp-std-g,.rhx .sp-ck,.rhx .sp-faq-g{grid-template-columns:1fr}.rhx .sp-media{padding:0 0 40px 40px;max-width:640px}.rhx .sp-fc{right:8px;top:18px}.rhx .sp-ov-im{aspect-ratio:4/3}.rhx .sp-xl{position:static;flex-direction:row;overflow-x:auto;scrollbar-width:none;margin:0 -20px;padding:0 20px 4px;gap:8px}.rhx .sp-xl::-webkit-scrollbar{display:none}.rhx button.sp-xt{width:auto;flex:none;white-space:nowrap;padding:11px 18px;font-size:14px;border-radius:999px;background:#fff;border:1px solid var(--ln)}.rhx button.sp-xt.on{border-color:var(--nv)}.rhx button.sp-xt .ico{display:none}.rhx button.sp-xt .nm{width:auto}.rhx .sp-res{position:static}}@media(max-width:600px){.rhx .sp-hero .ht{font-size:34px}.rhx .sp-media{padding:0 0 34px 28px}.rhx .sp-fc{display:none}.rhx .sp-xim{aspect-ratio:16/10}.rhx .sp-xb ul,.rhx .sp-ckl,.rhx .sp-for,.rhx .sp-rel{grid-template-columns:1fr}.rhx .sp-faq summary{font-size:16px}.rhx .sp-chips{flex-wrap:nowrap;overflow-x:auto;scrollbar-width:none;margin:0 -20px;padding:2px 20px 6px}.rhx .sp-chips::-webkit-scrollbar{display:none}.rhx button.sp-sc{flex:none;white-space:nowrap}.rhx .sp-sd .code{font-size:54px}.rhx .sp-faq .ans{padding-right:0}.rhx .sp-ov-q{left:12px;right:12px;bottom:12px;padding:16px}}.rhx .sp-std-ph{position:relative;isolation:isolate}.rhx .sp-std-ph .sp-bgim{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:.12;z-index:-1;filter:grayscale(.4)}.rhx .sp-std-ph .wrap{position:relative}.rhx .sp-rc .bd .ico{width:30px;height:30px;color:var(--tl)}.rhx a.sp-rc:hover .bd{background:#eaf3f4}.rhx .ph-c{position:relative;overflow:hidden;isolation:isolate;background:var(--nv)}.rhx .ph-c:before{content:"";position:absolute;inset:-24px;background:var(--bgi) center/cover no-repeat;filter:blur(18px) saturate(1.1);opacity:.55;z-index:-1}.rhx .ph-c img{position:relative;width:100%;height:100%;object-fit:contain!important;object-position:center!important;transform:none!important}.rhx .in-lt{display:block;font-size:12px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:var(--tl);margin-bottom:14px}.rhx .in-mks{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px}.rhx .in-mk{position:relative;padding:30px 28px;border-radius:24px;background:#fff;border:1px solid var(--ln);transition:transform .4s cubic-bezier(.2,.7,.2,1),box-shadow .4s}.rhx .in-mk:hover{transform:translateY(-5px);box-shadow:0 30px 50px -30px #0b1d3366}.rhx .in-mk .no{display:block;font-size:44px;font-weight:800;line-height:1;color:transparent;-webkit-text-stroke:1.4px var(--tl);margin-bottom:18px}.rhx .in-mk p{font-size:15px;line-height:1.6}@media(max-width:960px){.rhx .in-mks{grid-template-columns:1fr}}.rhx .ph-slot{position:relative;width:100%;height:100%;min-height:100%;display:grid;place-items:center;background:linear-gradient(140deg,#1c3b60,#142b4a 55%,#1b6169);color:#ffffff47;overflow:hidden}.rhx .ph-slot:before{content:"";position:absolute;inset:0;background-image:radial-gradient(rgba(111,195,204,.3) 1px,transparent 1.4px);background-size:22px 22px;-webkit-mask-image:linear-gradient(130deg,#000,transparent 70%);mask-image:linear-gradient(130deg,#000,transparent 70%)}.rhx .ph-slot>.ico{width:30%;height:30%;max-width:96px;max-height:96px;stroke-width:1.2}.rhx .ph-slot img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}.rhx .mt-ing{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:24px 60px;align-items:end;margin-bottom:52px}.rhx .mt-ing .h2{margin:0}.rhx .mt-pl{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));border:1px solid var(--ln);border-radius:28px;overflow:hidden;background:#fff}.rhx .mt-p{position:relative;display:flex;flex-direction:column;gap:6px;padding:30px 26px;font-size:14.5px;line-height:1.55;transition:background .35s}.rhx .mt-p+.mt-p{border-left:1px solid var(--ln)}.rhx .mt-p b{font-size:19px;color:var(--nv)}.rhx .mt-p .pi{display:grid;place-items:center;width:52px;height:52px;border-radius:16px;background:#eaf3f4;color:var(--tl);margin-bottom:12px;transition:background .35s,color .35s,transform .35s}.rhx .mt-p:hover{background:var(--gr)}.rhx .mt-p:hover .pi{background:var(--nv);color:#fff;transform:rotate(-6deg)}.rhx .mt-ph{display:grid;grid-template-columns:1.2fr 1fr 1fr;gap:18px;margin-top:18px}.rhx .mt-phi{margin:0;border-radius:24px;overflow:hidden;aspect-ratio:4/3}.rhx .mt-phi img{width:100%;height:100%;object-fit:cover}.rhx .mt-svm>img{width:100%;height:100%;object-fit:cover}.rhx .mt-path{background:#fff;border-radius:30px;padding:clamp(22px,3vw,40px);box-shadow:0 30px 60px -40px #0b1d3359}.rhx .mt-trk{position:relative;display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px;margin-bottom:30px}.rhx .mt-ln{position:absolute;left:12.5%;right:12.5%;top:25px;height:3px;border-radius:3px;background:var(--ln)}.rhx .mt-ln i{position:absolute;left:0;top:0;bottom:0;width:calc(var(--p, 0) * 100%);background:var(--tl);border-radius:3px;transition:width .6s cubic-bezier(.2,.7,.2,1)}.rhx button.mt-sb{position:relative;display:flex;flex-direction:column;align-items:center;text-align:center;gap:4px;padding:0 6px 6px;color:var(--nv)}.rhx button.mt-sb .dt{display:grid;place-items:center;width:52px;height:52px;border-radius:50%;background:#fff;border:2px solid var(--ln);font-weight:800;font-size:17px;color:#8a99a8;margin-bottom:10px;transition:background .35s,border-color .35s,color .35s,transform .35s,box-shadow .35s}.rhx button.mt-sb b{font-size:17px}.rhx button.mt-sb small{font-size:13px;color:#6b7889;line-height:1.35}.rhx button.mt-sb.done .dt{border-color:var(--tl);color:var(--tl)}.rhx button.mt-sb.on .dt{background:var(--tl);border-color:var(--tl);color:#fff;transform:scale(1.08);box-shadow:0 0 0 8px #247c8724}.rhx button.mt-sb:hover .dt{border-color:var(--tl)}.rhx .mt-sps{display:grid}.rhx .mt-sp{grid-area:1/1;display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.1fr);gap:24px 48px;padding-top:28px;border-top:1px solid var(--ln);opacity:0;visibility:hidden;transform:translateY(10px);transition:opacity .4s,transform .5s cubic-bezier(.2,.7,.2,1),visibility 0s .4s}.rhx .mt-sp.on{opacity:1;visibility:visible;transform:none;transition:opacity .4s,transform .5s cubic-bezier(.2,.7,.2,1)}.rhx .mt-sp .k{display:block;font-size:12px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:var(--tl);margin-bottom:10px}.rhx .mt-sp .h3{font-size:24px;margin-bottom:10px}.rhx .mt-sp ul,.rhx .mt-al{list-style:none;margin:0;padding:0;display:grid;gap:12px}.rhx .mt-sp li,.rhx .mt-al li{display:flex;gap:10px;font-size:15px;line-height:1.5}.rhx .mt-sp li .ico,.rhx .mt-al li .ico{flex:none;width:20px;height:20px;padding:3px;border-radius:50%;background:#eaf3f4;color:var(--tl);stroke-width:2.6;margin-top:1px}.rhx .mt-sv{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.05fr);gap:clamp(36px,5vw,80px);align-items:center}.rhx .mt-svm{position:relative;border-radius:30px;overflow:hidden;aspect-ratio:4/3.4}.rhx .mt-al{grid-template-columns:1fr 1fr;gap:12px 24px;margin:26px 0 32px}.rhx .mt-al li{font-weight:600;color:var(--nv)}@media(max-width:960px){.rhx .sp-std-g{grid-template-columns:minmax(0,1fr)}.rhx .mt-ing,.rhx .mt-sv,.rhx .mt-sp{grid-template-columns:1fr}.rhx .mt-pl,.rhx .mt-ph{grid-template-columns:1fr 1fr}.rhx .mt-ph .mt-phi:first-child{grid-column:1/-1;aspect-ratio:16/9}.rhx .mt-p:nth-child(3){border-left:0}.rhx .mt-p:nth-child(n+3){border-top:1px solid var(--ln)}}@media(max-width:600px){.rhx .mt-pl,.rhx .mt-al{grid-template-columns:1fr}.rhx .mt-p+.mt-p{border-left:0;border-top:1px solid var(--ln)}.rhx .mt-trk{gap:4px}.rhx button.mt-sb small{display:none}.rhx button.mt-sb .dt{width:44px;height:44px}.rhx .mt-ln{top:21px}.rhx button.mt-sb b{font-size:14px}}
RHX_CSS;
	}

	/** Minified JS. */
	function rhx_mtp_js() {
		return <<<'RHX_JS'
(function(){var a=document.getElementById("rhx");if(!a||a.dataset.ready)return;a.dataset.ready="1",a.classList.add("js");var m=window.matchMedia&&matchMedia("(prefers-reduced-motion: reduce)").matches;function s(t,e){return(e||a).querySelector(t)}function i(t,e){return Array.prototype.slice.call((e||a).querySelectorAll(t))}var d=document.getElementById("rhx-hd"),w=s("#sp-sub");function L(){return d?Math.max(0,d.getBoundingClientRect().bottom):0}function y(){a.style.setProperty("--hh",(d?Math.round(L()):70)+"px")}function B(t){var e=L()+(w&&t!==a&&t.id!=="sp-top"?w.offsetHeight:0),n=t.getBoundingClientRect().top+window.pageYOffset-e+1;window.scrollTo({top:n,behavior:m?"auto":"smooth"})}i('a[href^="#"]').forEach(function(t){t.addEventListener("click",function(e){var n=t.getAttribute("href");if(n==="#"){e.preventDefault(),P(),(t.closest(".nav")||t.closest(".ft"))&&B(a);return}var r=document.querySelector(n);r&&(e.preventDefault(),P(),B(r))})});function P(){if(d){d.classList.remove("open");var t=d.querySelector(".burger");t&&t.setAttribute("aria-expanded","false")}}function T(t){t.classList.add("in");var e=parseFloat(getComputedStyle(t).getPropertyValue("--d"))||0;setTimeout(function(){t.removeAttribute("data-r")},1300+e*1e3)}var I=i("[data-r]");if("IntersectionObserver"in window){var q=new IntersectionObserver(function(t){t.forEach(function(e){e.isIntersecting&&((e.target._rx||[e.target]).forEach(T),q.unobserve(e.target))})},{threshold:.14,rootMargin:"0px 0px -6% 0px"});I.forEach(function(t){var e=/^mask/.test(t.dataset.r||"")?t.parentNode:t;e._rx=e._rx||[],e._rx.push(t),q.observe(e)})}else I.forEach(T);var o=i(".sp-xt"),D=i(".sp-xp"),v=0,E;function A(t){if(t!==v){o[v].classList.remove("on"),o[v].setAttribute("aria-selected","false"),o[v].tabIndex=-1,D[v].classList.remove("on"),v=t,o[t].classList.add("on"),o[t].setAttribute("aria-selected","true"),o[t].tabIndex=0,D[t].classList.add("on");var e=o[t].parentNode;e.scrollWidth>e.clientWidth&&e.scrollTo({left:o[t].offsetLeft-20,behavior:m?"auto":"smooth"})}}o.forEach(function(t,e){t.addEventListener("click",function(){A(e)}),t.addEventListener("mouseenter",function(){window.innerWidth>960&&(clearTimeout(E),E=setTimeout(function(){A(e)},140))}),t.addEventListener("mouseleave",function(){clearTimeout(E)}),t.addEventListener("keydown",function(n){var r=n.key,u=null;(r==="ArrowDown"||r==="ArrowRight")&&(u=(e+1)%o.length),(r==="ArrowUp"||r==="ArrowLeft")&&(u=(e-1+o.length)%o.length),r==="Home"&&(u=0),r==="End"&&(u=o.length-1),u!==null&&(n.preventDefault(),A(u),o[u].focus())})});var F=i(".sp-sc"),g=s(".sp-sdi");F.forEach(function(t){function e(){t.classList.contains("on")||(F.forEach(function(n){n.classList.toggle("on",n===t),n.setAttribute("aria-pressed",n===t?"true":"false")}),s(".code",g).textContent=t.querySelector("b").textContent,s(".h3",g).textContent=t.dataset.n,s("p",g).textContent=t.dataset.t,g.classList.remove("fx-in"),g.offsetWidth,g.classList.add("fx-in"))}t.setAttribute("aria-pressed",t.classList.contains("on")?"true":"false"),t.addEventListener("click",e),t.addEventListener("mouseenter",function(){window.innerWidth>960&&e()})});var S=i(".sp-ci input"),l=s("#sp-res"),W=[["Getting started","A baseline gap assessment is usually the most practical first step. It shows where you stand and what to prioritize."],["Building foundations","Some foundations are in place. A structured gap assessment and roadmap can help focus the next phase of work."],["Gaining momentum","Good progress. Tracers and a focused mock survey can confirm readiness and highlight the remaining gaps."],["Approaching survey","Most areas are in place. Final readiness reviews, survey-day preparation and sustainment planning are the natural next steps."]];try{l&&l.dataset.m&&(W=JSON.parse(l.dataset.m))}catch{}function U(){var t=S.filter(function(n){return n.checked}).length;l.style.setProperty("--ck",(t/S.length).toFixed(3)),s(".sp-n",l).textContent=t;var e=W[t===0?0:t<=3?1:t<=6?2:3];s(".sp-rt",l).textContent=e[0],s(".sp-rp",l).textContent=e[1]}S.forEach(function(t){t.addEventListener("change",U)});var N=i(".sp-faq details");N.forEach(function(t){t.addEventListener("toggle",function(){t.open&&N.forEach(function(e){e!==t&&(e.open=!1)})})});var h=i(".mt-sb"),$=i(".mt-sp"),O=s(".mt-ln");function H(t){h.forEach(function(e,n){e.classList.toggle("on",n===t),e.classList.toggle("done",n<t),e.setAttribute("aria-selected",n===t?"true":"false"),e.tabIndex=n===t?0:-1,$[n].classList.toggle("on",n===t)}),O&&O.style.setProperty("--p",(t/(h.length-1)).toFixed(3))}h.forEach(function(t,e){t.addEventListener("click",function(){H(e)}),t.addEventListener("keydown",function(n){var r=null;(n.key==="ArrowRight"||n.key==="ArrowDown")&&(r=(e+1)%h.length),(n.key==="ArrowLeft"||n.key==="ArrowUp")&&(r=(e-1+h.length)%h.length),r!==null&&(n.preventDefault(),H(r),h[r].focus())})}),s("#rhx-form").addEventListener("submit",function(t){t.preventDefault()});var k=s("#rhx-ap"),z=i(".ap-s"),Y=i("[data-px]"),x=i(".sp-sub-l a"),J=x.map(function(t){return a.querySelector(t.getAttribute("href"))}),G=-1,b=!1;function X(){b=!1,y();var t=window.innerHeight,e=window.pageYOffset,n=a.getBoundingClientRect().top+e,r=a.offsetHeight,u=Math.min(Math.max((e-n)/(r-t),0),1);if(a.style.setProperty("--sp",u.toFixed(4)),k){var C=k.getBoundingClientRect(),R=Math.min(Math.max((t*.78-C.top)/(C.height*.9),0),1);m&&(R=C.top<t?1:0),k.style.setProperty("--p",R.toFixed(3)),z.forEach(function(c,f){c.classList.toggle("on",R>=f/(z.length-1)-.02)})}var K=L()+(w?w.offsetHeight:0)+t*.25,p=0;if(J.forEach(function(c,f){c&&c.getBoundingClientRect().top<=K&&(p=f)}),p!==G){G=p,x.forEach(function(c,f){c.classList.toggle("on",f===p),f===p?c.setAttribute("aria-current","true"):c.removeAttribute("aria-current")});var M=x[p].parentNode;M.scrollWidth>M.clientWidth&&M.scrollTo({left:x[p].offsetLeft-20,behavior:m?"auto":"smooth"})}!m&&window.innerWidth>960&&Y.forEach(function(c){var f=c.parentNode.getBoundingClientRect();if(!(f.bottom<0||f.top>t)){var Q=f.top+f.height/2-t/2;c.style.transform="translate3d(0,"+(Q*-+c.dataset.px).toFixed(1)+"px,0)"}})}function _(){b||(b=!0,requestAnimationFrame(X))}window.addEventListener("scroll",_,{passive:!0}),window.addEventListener("resize",function(){y(),_()}),d&&"ResizeObserver"in window&&new ResizeObserver(y).observe(d),y(),X()})();
RHX_JS;
	}

	/** Markup. {{RHX_...}} placeholders are filled in when the shortcode renders. */
	function rhx_mtp_markup() {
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
<symbol id="rx-mail" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3.5 6.5l8.5 6.5 8.5-6.5"/></symbol>
<symbol id="rx-pin" viewBox="0 0 24 24"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></symbol>
<symbol id="rx-copy" viewBox="0 0 24 24"><rect x="8" y="8" width="12" height="12" rx="2"/><path d="M16 8V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h2"/></symbol>
<symbol id="rx-plane" viewBox="0 0 24 24"><path d="M21 15.5l-8-4.5V5a1.5 1.5 0 0 0-3 0v6l-8 4.5v2l8-2.5v4l-2.5 1.8V22l4-1 4 1v-1.2L13 19v-4l8 2.5z"/></symbol>
<symbol id="rx-lab" viewBox="0 0 24 24"><path d="M9 3h6M10 3v6l-5.5 9.5A2 2 0 0 0 6.2 21h11.6a2 2 0 0 0 1.7-2.5L14 9V3"/><path d="M7.5 15h9"/></symbol>
<symbol id="rx-gov" viewBox="0 0 24 24"><path d="M3 10l9-6 9 6M5 10v8M9.5 10v8M14.5 10v8M19 10v8M3 21h18"/></symbol>
<symbol id="rx-clinic" viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M12 7v6M9 10h6M9 21v-4h6v4"/></symbol>
<symbol id="rx-chat" viewBox="0 0 24 24"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20.5l1.4-4.6A8 8 0 1 1 21 12z"/><path d="M8.5 11h.01M12 11h.01M15.5 11h.01"/></symbol>
</defs></svg>

    <!-- HEADER (same as homepage; Services menu lists all 10 service pages) -->

    <!-- PAGE HERO -->
    <section class="sp-hero" id="sp-top">
        <div class="wrap">
            <nav class="sp-crumb" aria-label="Breadcrumb"><a href="/">Home</a><svg class="ico"><use href="#rx-right"/></svg><span aria-current="page">Medical Tourism</span></nav>
            <div class="sp-hero-g">
                <div>
                    <span class="tag" data-r="up"><i></i>Medical Tourism</span>
                    <h1 class="ht" data-r="up" style="--d:.08s">Quality and Safety at the Heart of <em>Medical Tourism</em></h1>
                    <p class="hp" data-r="up" style="--d:.16s">International patients choose providers they can trust. We help hospitals, clinics, health systems and destination developers build medical tourism programs on a foundation of clinical quality, patient safety and recognized international standards.</p>
                    <div class="hbtns" data-r="up" style="--d:.24s"><a class="btn" href="#rhx-cta">Schedule a Consultation <svg class="ico"><use href="#rx-arrow"/></svg></a><a class="btn gh" href="/services/medical-tourism/">Explore the Service</a></div>
                    <div class="ticks" data-r="up" style="--d:.32s"><span><svg class="ico"><use href="#rx-check"/></svg>Organization-level advisory</span><span><svg class="ico"><use href="#rx-check"/></svg>International standards</span><span><svg class="ico"><use href="#rx-check"/></svg>Continuity of care</span></div>
                </div>
                <div class="sp-media">
                    <div class="sp-m1" data-r="zoom"><img src="{{RHX_UPLOADS}}2026/12/two-doctors-discussing-documents-in-hospital-setti-2026-09-22-18-11-40-utc.jpg" alt="Two physicians reviewing documents in front of a world map" fetchpriority="high"></div>
                    <div class="sp-m2" data-r="up" style="--d:.3s"><img src="{{RHX_UPLOADS}}2026/12/friendly-medical-professionals-meeting-patient-in-2026-09-24-13-49-54-utc.jpg" alt="Care team greeting a patient"></div>
                    <div class="sp-fc" data-r="right" style="--d:.45s"><span class="fi"><svg class="ico"><use href="#rx-shield"/></svg></span><span><b>Quality first</b>Programs built on safety and international standards</span></div>
                </div>
            </div>
        </div>
    </section>

    <!-- IN-PAGE NAV -->
    <div class="sp-sub" id="sp-sub">
        <div class="wrap">
            <nav class="sp-sub-l" aria-label="On this page">
                <a href="#mt-trust" class="on">Trust</a><a href="#sp-for">Who We Support</a><a href="#mt-path">Program Path</a><a href="#mt-markets">Markets</a><a href="#mt-service">Our Service</a><a href="#sp-faq">FAQ</a>
            </nav>
        </div>
    </div>

    <!-- INTRO -->
    <section class="sec mt-in">
        <div class="wrap">
            <div class="mt-ing">
                <div><span class="eye" data-r="up">Why It Matters</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">Trust Is the Real <em>Destination</em></h2>
                </div>
                <div>
                    <p class="lead" data-r="up" style="--d:.16s">Patients who travel for care, and the partners who refer them, look for more than a facility. They look for evidence of quality, safe pathways and someone who stays with them after they return home.</p>
                    <p class="sm" data-r="up" style="--d:.2s;margin-top:14px">Radiant Healthcare is a strategic healthcare consultancy. We work with healthcare organizations, not individual patients, to build international programs that earn that trust and keep it.</p>
                </div>
            </div>
            <div class="mt-pl">
                <div class="mt-p" data-r="up"><span class="pi"><svg class="ico"><use href="#rx-award"/></svg></span><b>Quality</b><span>Recognized standards and measurable outcomes</span></div>
                <div class="mt-p" data-r="up" style="--d:.1s"><span class="pi"><svg class="ico"><use href="#rx-shield"/></svg></span><b>Safety</b><span>Safe pathways before, during and after travel</span></div>
                <div class="mt-p" data-r="up" style="--d:.2s"><span class="pi"><svg class="ico"><use href="#rx-chat"/></svg></span><b>Transparency</b><span>Clear information for patients and partners</span></div>
                <div class="mt-p" data-r="up" style="--d:.3s"><span class="pi"><svg class="ico"><use href="#rx-refresh"/></svg></span><b>Continuity</b><span>Follow-up that continues once patients return home</span></div>
            </div>
            <div class="mt-ph">
                <figure class="mt-phi" data-r="up"><img src="{{RHX_UPLOADS}}2026/12/hospital-room-interior-with-bed-and-couch-2026-09-22-04-21-59-utc.jpg" alt="Private hospital room with a bed and a couch for family" loading="lazy" decoding="async"></figure>
                <figure class="mt-phi" data-r="up" style="--d:.1s"><img src="{{RHX_UPLOADS}}2026/12/man-with-luggage-at-airport-traveling-for-busines-2026-11-06-20-06-34-utc.jpg" alt="Traveler with luggage at an airport" loading="lazy" decoding="async"></figure>
                <figure class="mt-phi mt-phc ph-c" style="--bgi:url({{RHX_UPLOADS}}2026/12/9b.png)"><img src="{{RHX_UPLOADS}}2026/12/9b.png" alt="Dr. Ashraf Khan speaking with healthcare professionals" loading="lazy" decoding="async"></figure>
            </div>
        </div>
    </section>

    <!-- WHAT BUILDS TRUST (interactive chips) -->
    <section class="sec sp-std on-dk sp-std-ph" id="mt-trust">
        <img class="sp-bgim" src="{{RHX_UPLOADS}}2026/12/traveler-pulling-a-black-suitcase-through-a-busy-t-2026-11-10-01-42-50-utc.jpg" alt="" aria-hidden="true" loading="lazy">
        <div class="wrap">
            <div class="sp-hd">
                <div><span class="eye lt" data-r="up">What Builds Trust</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">The Signals International Patients <em>Look For</em></h2>
                </div>
                <p class="lead" data-r="up" style="--d:.16s">Select a signal to see what it means in practice and how we help organizations strengthen it.</p>
            </div>
            <div class="sp-std-g">
                <div data-r="up" style="--d:.2s">
                    <div class="sp-grp"><h3>Before travel</h3>
                        <div class="sp-chips">
                            <button type="button" class="sp-sc on" data-n="Recognized accreditation" data-t="Recognized international accreditation gives patients and referrers independent evidence of quality. We help organizations prepare for and sustain accreditation readiness."><b>01</b>Accreditation</button>
                            <button type="button" class="sp-sc" data-n="Clear, honest information" data-t="Patients need clear information about treatment options, what is included, and what to expect. We help design transparent patient information and enquiry processes."><b>02</b>Clear information</button>
                            <button type="button" class="sp-sc" data-n="Medical review before travel" data-t="Every international patient should have their records reviewed by the right clinicians before they travel. We help design safe review and acceptance processes."><b>03</b>Medical review</button>
                        </div>
                    </div>
                    <div class="sp-grp"><h3>During care</h3>
                        <div class="sp-chips">
                            <button type="button" class="sp-sc" data-n="Credentialed clinicians" data-t="Patients want to know their clinicians are qualified and privileged for the care they provide. We help strengthen credentialing and privileging."><b>04</b>Clinicians</button>
                            <button type="button" class="sp-sc" data-n="Coordinated care" data-t="A named coordinator and a clear pathway keep care safe and stress-free. We help build international patient office roles and pathways."><b>05</b>Coordination</button>
                            <button type="button" class="sp-sc" data-n="Language and cultural support" data-t="Care is safer when patients understand and are understood. We help plan interpreter, language and cultural support."><b>06</b>Language</button>
                        </div>
                    </div>
                    <div class="sp-grp"><h3>After return</h3>
                        <div class="sp-chips">
                            <button type="button" class="sp-sc" data-n="Continuity of care" data-t="Safe discharge, clear records and a handover to the home physician protect patients after they leave. We help design follow-up and handover processes."><b>07</b>Continuity</button>
                            <button type="button" class="sp-sc" data-n="Feedback and outcomes" data-t="Measuring outcomes and listening to patients shows a program is improving. We help set indicators and feedback loops."><b>08</b>Feedback</button>
                        </div>
                    </div>
                </div>
                <div class="sp-sd" data-r="right" style="--d:.28s" aria-live="polite">
                    <div class="sp-sdi">
                        <div class="code">01</div>
                        <h3 class="h3">Recognized accreditation</h3>
                        <p>Recognized international accreditation gives patients and referrers independent evidence of quality. We help organizations prepare for and sustain accreditation readiness.</p>
                    </div>
                    <a class="lnk" href="#rhx-cta" style="color:var(--tlt)">Discuss your program <svg class="ico"><use href="#rx-arrow"/></svg></a>
                    <small>These are the foundations we review in every international program.</small>
                </div>
            </div>
        </div>
    </section>

    <!-- WHO IT'S FOR -->
    <section class="sec" id="sp-for">
        <div class="wrap">
            <div class="sp-hd">
                <div><span class="eye" data-r="up">Who It's For</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">Support for Every Part of the <em>Medical Tourism Ecosystem</em></h2>
                </div>
                <p class="lead" data-r="up" style="--d:.16s">We work with the organizations that make international care possible, from single specialty centers to destination-level programs.</p>
            </div>
            <div class="sp-for">
                <div class="sp-fcd" data-r="up"><span class="pi"><svg class="ico"><use href="#rx-build"/></svg></span><h3 class="h3">Hospitals &amp; Specialty Centers</h3><p>Building or improving international patient services around clinical strengths.</p></div>
                <div class="sp-fcd" data-r="up" style="--d:.1s"><span class="pi"><svg class="ico"><use href="#rx-clinic"/></svg></span><h3 class="h3">Clinics &amp; Ambulatory Providers</h3><p>Offering safe, well-coordinated care for visiting patients, including aesthetic services.</p></div>
                <div class="sp-fcd" data-r="up" style="--d:.2s"><span class="pi"><svg class="ico"><use href="#rx-gov"/></svg></span><h3 class="h3">Health Systems &amp; Governments</h3><p>Strengthening quality and standards across a destination or network of providers.</p></div>
                <div class="sp-fcd" data-r="up" style="--d:.3s"><span class="pi"><svg class="ico"><use href="#rx-brief"/></svg></span><h3 class="h3">Investors &amp; Developers</h3><p>Planning new facilities with international patients in mind from the start.</p></div>
            </div>
        </div>
    </section>

    <!-- PROGRAM PATH (interactive stages) -->
    <section class="sec sp-gr" id="mt-path">
        <div class="wrap">
            <div class="sp-hd">
                <div><span class="eye" data-r="up">Program Path</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">Wherever You Are, <em>A Clear Next Step</em></h2>
                </div>
                <p class="lead" data-r="up" style="--d:.16s">International programs grow in stages. Select the stage closest to yours to see where we typically help.</p>
            </div>
            <div class="mt-path" data-r="up" style="--d:.2s">
                <div class="mt-trk" role="tablist" aria-label="Program stages"><span class="mt-ln"><i></i></span>
                    <button type="button" class="mt-sb on" role="tab" aria-selected="true" id="mt-sb0" aria-controls="mt-sp0"><span class="dt">1</span><b>Explore</b><small>Considering international patients</small></button>
                    <button type="button" class="mt-sb" role="tab" aria-selected="false" tabindex="-1" id="mt-sb1" aria-controls="mt-sp1"><span class="dt">2</span><b>Establish</b><small>Building the program</small></button>
                    <button type="button" class="mt-sb" role="tab" aria-selected="false" tabindex="-1" id="mt-sb2" aria-controls="mt-sp2"><span class="dt">3</span><b>Grow</b><small>Expanding with confidence</small></button>
                    <button type="button" class="mt-sb" role="tab" aria-selected="false" tabindex="-1" id="mt-sb3" aria-controls="mt-sp3"><span class="dt">4</span><b>Lead</b><small>Sustaining excellence</small></button>
                </div>
                <div class="mt-sps">
                    <div class="mt-sp on" role="tabpanel" id="mt-sp0" aria-labelledby="mt-sb0">
                        <div><span class="k">Stage 1 of 4</span><h3 class="h3">Explore: Considering international patients</h3><p>You are deciding whether, where and how to serve international patients.</p></div>
                        <div><b class="in-lt">Where we help</b><ul><li><svg class="ico"><use href="#rx-check"/></svg>Assess clinical strengths and capacity</li><li><svg class="ico"><use href="#rx-check"/></svg>Review quality, safety and accreditation readiness</li><li><svg class="ico"><use href="#rx-check"/></svg>Identify target markets and specialties</li><li><svg class="ico"><use href="#rx-check"/></svg>Outline the investment and governance needed</li></ul></div>
                    </div>
                    <div class="mt-sp" role="tabpanel" id="mt-sp1" aria-labelledby="mt-sb1">
                        <div><span class="k">Stage 2 of 4</span><h3 class="h3">Establish: Building the program</h3><p>You are setting up the foundations of an international patient program.</p></div>
                        <div><b class="in-lt">Where we help</b><ul><li><svg class="ico"><use href="#rx-check"/></svg>Design the international patient office and roles</li><li><svg class="ico"><use href="#rx-check"/></svg>Build patient pathways from enquiry to follow-up</li><li><svg class="ico"><use href="#rx-check"/></svg>Prepare for recognized international accreditation</li><li><svg class="ico"><use href="#rx-check"/></svg>Set policies for consent, records and communication</li></ul></div>
                    </div>
                    <div class="mt-sp" role="tabpanel" id="mt-sp2" aria-labelledby="mt-sb2">
                        <div><span class="k">Stage 3 of 4</span><h3 class="h3">Grow: Expanding with confidence</h3><p>Your program is running and you want to grow it without compromising quality.</p></div>
                        <div><b class="in-lt">Where we help</b><ul><li><svg class="ico"><use href="#rx-check"/></svg>Measure outcomes, safety and patient experience</li><li><svg class="ico"><use href="#rx-check"/></svg>Strengthen partner and referral relationships</li><li><svg class="ico"><use href="#rx-check"/></svg>Train teams in cultural and language support</li><li><svg class="ico"><use href="#rx-check"/></svg>Standardize processes across specialties</li></ul></div>
                    </div>
                    <div class="mt-sp" role="tabpanel" id="mt-sp3" aria-labelledby="mt-sb3">
                        <div><span class="k">Stage 4 of 4</span><h3 class="h3">Lead: Sustaining excellence</h3><p>You want a program that is trusted, resilient and recognized for its standards.</p></div>
                        <div><b class="in-lt">Where we help</b><ul><li><svg class="ico"><use href="#rx-check"/></svg>Embed continuous improvement and audits</li><li><svg class="ico"><use href="#rx-check"/></svg>Maintain accreditation and survey readiness</li><li><svg class="ico"><use href="#rx-check"/></svg>Use data to guide service development</li><li><svg class="ico"><use href="#rx-check"/></svg>Develop leaders and champions for the long term</li></ul></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- MARKETS -->
    <section class="sec" id="mt-markets">
        <div class="wrap">
            <div class="sp-hd">
                <div><span class="eye" data-r="up">Priority Markets</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">Focused on Three <em>Priority Markets</em></h2>
                </div>
                <p class="lead" data-r="up" style="--d:.16s">We support healthcare organizations that serve, or plan to serve, international patients in and from our priority markets.</p>
            </div>
            <div class="in-mks">
                <div class="in-mk" data-r="up"><span class="no">01</span><h3 class="h3">United States</h3><p>Supporting healthcare organizations with clinical quality, patient safety, operational performance and relevant accreditation readiness.</p></div>
                <div class="in-mk" data-r="up" style="--d:.1s"><span class="no">02</span><h3 class="h3">GCC Countries</h3><p>Helping healthcare institutions strengthen clinical governance, international accreditation readiness and healthcare development.</p></div>
                <div class="in-mk" data-r="up" style="--d:.2s"><span class="no">03</span><h3 class="h3">Southeast Asia</h3><p>Supporting healthcare capacity building, international standards and medical tourism readiness.</p></div>
            </div>
        </div>
    </section>

    <!-- OUR SERVICE -->
    <section class="sec sp-gr" id="mt-service">
        <div class="wrap mt-sv">
            <div class="mt-svm" data-r="mask"><img src="{{RHX_UPLOADS}}2026/12/travel-accessories-on-vintage-world-map-background-2026-09-22-21-25-10-utc.jpg" alt="Travel accessories on a world map" loading="lazy" decoding="async">
                <div class="sp-ov-q" data-r="up" style="--d:.5s"><b>Service 06</b>Medical Tourism &amp; International Healthcare</div>
            </div>
            <div>
                <span class="eye" data-r="up">Our Service</span>
                <h2 class="h2" data-r="up" style="--d:.08s">Medical Tourism &amp; <em>International Healthcare</em></h2>
                <p class="lead" data-r="up" style="--d:.16s">Our full service covers everything an organization needs to build a trusted international patient program, from strategy to follow-up.</p>
                <ul class="mt-al" data-r="up" style="--d:.2s"><li><svg class="ico"><use href="#rx-check"/></svg>Program Strategy &amp; Market Focus</li><li><svg class="ico"><use href="#rx-check"/></svg>International Patient Office</li><li><svg class="ico"><use href="#rx-check"/></svg>Patient Pathways &amp; Care Coordination</li><li><svg class="ico"><use href="#rx-check"/></svg>Clinical Quality &amp; Accreditation Readiness</li><li><svg class="ico"><use href="#rx-check"/></svg>Travel, Arrival &amp; Logistics</li><li><svg class="ico"><use href="#rx-check"/></svg>Patient Experience &amp; Facilities</li><li><svg class="ico"><use href="#rx-check"/></svg>Family &amp; Companion Support</li><li><svg class="ico"><use href="#rx-check"/></svg>Continuity of Care &amp; Follow-Up</li></ul>
                <div class="hbtns" data-r="up"><a class="btn" href="/services/medical-tourism/">Explore the Full Service <svg class="ico"><use href="#rx-arrow"/></svg></a><a class="btn ol" href="#rhx-cta">Schedule a Consultation</a></div>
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
                <p class="lead" data-r="up" style="--d:.16s">International patients expect the same quality and safety they would find at home. These services strengthen the foundations of any international program.</p>
            </div>
            <div class="sp-rel">
                <a class="sp-rc" href="/services/jci-accreditation-readiness/" data-r="up"><span class="bd"><svg class="ico"><use href="#rx-shield"/></svg></span><b class="k">Service 01</b><h3 class="h3">JCI Accreditation &amp; Readiness</h3><p>Gap assessment, mock surveys and survey-day support for JCI accreditation.</p><span class="lnk">Learn more <svg class="ico"><use href="#rx-arrow"/></svg></span></a>
                <a class="sp-rc" href="/services/clinical-quality-improvement/" data-r="up" style="--d:.1s"><span class="bd"><svg class="ico"><use href="#rx-chart"/></svg></span><b class="k">Service 02</b><h3 class="h3">Clinical Quality Improvement</h3><p>Data-driven quality programs, dashboards and measurable improvement.</p><span class="lnk">Learn more <svg class="ico"><use href="#rx-arrow"/></svg></span></a>
                <a class="sp-rc" href="/services/patient-safety-clinical-governance/" data-r="up" style="--d:.2s"><span class="bd"><svg class="ico"><use href="#rx-heart"/></svg></span><b class="k">Service 04</b><h3 class="h3">Patient Safety &amp; Clinical Governance</h3><p>Reliable safety systems, accountability and clinical risk management.</p><span class="lnk">Learn more <svg class="ico"><use href="#rx-arrow"/></svg></span></a>
                <a class="sp-rc" href="/services/aesthetic-medicine-plastic-surgery/" data-r="up" style="--d:.3s"><span class="bd"><svg class="ico"><use href="#rx-spark"/></svg></span><b class="k">Service 08</b><h3 class="h3">Aesthetic Medicine &amp; Plastic Surgery</h3><p>Business development and accreditation readiness for aesthetic practices.</p><span class="lnk">Learn more <svg class="ico"><use href="#rx-arrow"/></svg></span></a>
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
                <details open><summary>Do you arrange treatment or travel for patients?<span class="pm" aria-hidden="true"></span></summary><div class="ans">No. Radiant Healthcare works with healthcare organizations, not individual patients. We help hospitals, clinics, health systems and developers build safe, high-quality international patient programs.</div></details>
                <details><summary>How is this different from your Medical Tourism service?<span class="pm" aria-hidden="true"></span></summary><div class="ans">This page gives an overview of how we support the medical tourism sector. The service page describes our consulting service in detail, including the patient pathway we help organizations design.</div></details>
                <details><summary>Do you work with governments and destination programs?<span class="pm" aria-hidden="true"></span></summary><div class="ans">Yes. We support health systems and government healthcare departments that want to strengthen quality and standards across a destination or network of providers.</div></details>
                <details><summary>Which accreditation should an international program aim for?<span class="pm" aria-hidden="true"></span></summary><div class="ans">It depends on your markets, services and current position. A readiness assessment is usually the best first step; we then recommend the most relevant recognized standards.</div></details>
                <details><summary>Is support provided on-site or remotely?<span class="pm" aria-hidden="true"></span></summary><div class="ans">Usually a mix: on-site assessments and workshops with remote planning, document review and progress meetings. The mix is agreed with you at the start.</div></details>
            </div>
        </div>
    </section>

    <!-- CTA + FORM (same as homepage, this service preselected) -->
    <section class="sec cta on-dk" id="rhx-cta">
        <div class="wrap cta-g">
            <div>
                <span class="eye lt" data-r="up">Schedule a Consultation</span>
                <h2 class="h2" data-r="up" style="--d:.08s">Build a Program <em>Patients Can Trust</em></h2>
                <p class="lead" data-r="up" style="--d:.16s">Tell us where your organization is today and what you want to achieve. We'll follow up to arrange a time to discuss your international patient program goals.</p>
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
                    <label class="ff w sel"><select name="interest"><option value="" disabled>Select a service area</option><option>JCI Accreditation &amp; Readiness</option><option>Clinical Quality Improvement</option><option>Healthcare Epidemiology &amp; Infection Prevention</option><option>Patient Safety &amp; Clinical Governance</option><option>Hospital Commissioning &amp; Operations</option><option selected>Medical Tourism &amp; International Healthcare</option><option>Healthcare Capacity Building</option><option>Aesthetic Medicine &amp; Plastic Surgery</option><option>Webinars &amp; Seminars</option><option>Occupational Medicine &amp; Employee Health</option><option>Other</option></select><span class="fl">Area of interest</span></label>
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
	function rhx_mtp_files() {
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
		$name = str_replace( '_', '-', RHX_MTP_TAG ) . '-' . substr( md5( rhx_mtp_css() . rhx_mtp_js() ), 0, 10 ); // changes when CSS/JS are edited
		$css  = $dir . '/' . $name . '.css';
		$js   = $dir . '/' . $name . '.js';
		if ( ! file_exists( $css ) || ! file_exists( $js ) ) {
			if ( ! wp_mkdir_p( $dir ) ) {
				return $res;
			}
			if ( false === @file_put_contents( $css, rhx_mtp_css() ) || false === @file_put_contents( $js, rhx_mtp_js() ) ) { // phpcs:ignore
				return $res;
			}
		}
		$res = array( $url . '/' . $name . '.css', $url . '/' . $name . '.js' );
		return $res;
	}

	function rhx_mtp_enqueue() {
		$f = rhx_mtp_files();
		if ( ! $f ) {
			return false;
		}
		wp_enqueue_style( 'rhx-manrope', 'https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap', array(), null );
		wp_enqueue_style( 'rhx_mtp', $f[0], array( 'rhx-manrope' ), null );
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
			if ( preg_match( '/\[' . RHX_MTP_TAG . '[\s\]\/]/', $hay ) ) {
				rhx_mtp_enqueue();
			}
		},
		20
	);

	function rhx_mtp_render() {
		$out = '';
		if ( ! wp_style_is( 'rhx_mtp', 'done' ) ) {
			// CSS not in <head> (e.g. shortcode inside a template): print it inline so nothing flashes unstyled.
			$out .= '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&amp;display=swap">';
			$out .= '<style id="rhx_mtp-css">' . rhx_mtp_css() . '</style>';
		}
		$up     = wp_upload_dir();
		$tokens = array( '{{RHX_UPLOADS}}' => esc_url( trailingslashit( $up['baseurl'] ) ) );
		if ( function_exists( 'rhx_mtp_tokens' ) ) {
			$tokens = array_merge( $tokens, rhx_mtp_tokens() );
		}
		$out .= strtr( rhx_mtp_markup(), $tokens );
		// Hide scroll-reveal items straight away; show everything if the JS never runs.
		$out .= '<script>(function(){var R=document.getElementById("rhx");if(!R)return;R.classList.add("js");setTimeout(function(){if(!R.dataset.ready)R.classList.remove("js")},4000)})();</script>';
		$f = rhx_mtp_files();
		if ( $f ) {
			wp_enqueue_script( 'rhx_mtp', $f[1], array(), null, true );
		} else {
			$out .= '<script>' . rhx_mtp_js() . '</script>';
		}
		return $out;
	}

	add_action(
		'init',
		function () {
			add_shortcode( RHX_MTP_TAG, 'rhx_mtp_render' );
		}
	);

endif;
