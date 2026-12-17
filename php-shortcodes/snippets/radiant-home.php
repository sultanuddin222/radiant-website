<?php
/**
 * Radiant Healthcare: Homepage
 * Shortcode: [radiant_home]
 *
 * Standalone snippet. Works on its own (no other Radiant file needed).
 * Use either way:
 *   - Code Snippets plugin: new snippet, paste everything below the "<?php" line, "Run snippet everywhere", Activate.
 *   - Or upload this file to wp-content/mu-plugins/ (it then loads automatically).
 * Then put [radiant_home] in an Elementor "Shortcode" widget. Header and footer come from [radiant_header] / [radiant_footer].
 *
 * Speed: the CSS and JS are written once to wp-content/uploads/radiant-snippets/ and loaded as
 * cached files, only on pages that use this shortcode. If that folder is not writable, they are
 * printed inline instead (still works). Images below the first screen lazy-load.
 * Images come from this site's uploads folder: wp-content/uploads/<year>/<month>/<file name>.
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'rhx_home_render' ) ) :

	define( 'RHX_HOME_TAG', 'radiant_home' );

	/** Minified CSS. */
	function rhx_home_css() {
		return <<<'RHX_CSS'
.rhx,.rhx *,.rhx *:before,.rhx *:after{box-sizing:border-box}.rhx{--nv: #142B4A;--dk: #0B1D33;--tl: #247C87;--td: #1B6169;--tlt: #6FC3CC;--gr: #F4F6F8;--tx: #374151;--ln: #E3E8ED;font-family:Manrope,Inter,DM Sans,sans-serif;color:var(--tx);line-height:1.65;font-size:16px;background:#fff;max-width:1600px;margin:0 auto;overflow-x:clip;-webkit-font-smoothing:antialiased}.rhx h1,.rhx h2,.rhx h3,.rhx h4,.rhx p,.rhx ul,.rhx li,.rhx figure{margin:0;padding:0;font-family:inherit}.rhx ul{list-style:none}.rhx a,.rhx a:hover,.rhx a:focus,.rhx a:visited{color:inherit;text-decoration:none}.rhx img{display:block;max-width:100%;border:0;border-radius:0;box-shadow:none}.rhx button,.rhx button:hover,.rhx button:focus,.rhx [type=button],.rhx [type=submit]{background:none;border:0;color:inherit;padding:0;margin:0;border-radius:0;font:inherit;white-space:normal;text-transform:none;letter-spacing:inherit;cursor:pointer;line-height:inherit;box-shadow:none;text-align:inherit}.rhx button:focus-visible,.rhx a:focus-visible{outline:2px solid var(--tl);outline-offset:3px}.rhx svg{display:block;flex:none}.rhx .ico{width:22px;height:22px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}.rhx .wrap{max-width:1240px;margin:0 auto;padding:0 clamp(20px,4vw,48px)}.rhx .sec{padding:clamp(72px,9vw,120px) 0;position:relative}.rhx .eye{display:inline-flex;align-items:center;gap:10px;font-size:12px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:var(--tl);margin-bottom:18px}.rhx .eye:before{content:"";width:28px;height:2px;background:currentColor;border-radius:2px}.rhx .eye.lt{color:var(--tlt)}.rhx .h2{font-size:clamp(30px,3.8vw,48px);line-height:1.1;font-weight:800;color:var(--nv);letter-spacing:-.025em;margin:0 0 18px}.rhx .h2 em{font-style:normal;color:var(--tl)}.rhx .on-dk .h2{color:#fff}.rhx .on-dk .h2 em{color:var(--tlt)}.rhx .h3{font-size:21px;line-height:1.3;font-weight:800;color:var(--nv);margin:0 0 10px;letter-spacing:-.01em}.rhx .lead{font-size:17px;line-height:1.7;max-width:640px}.rhx .btn{position:relative;display:inline-flex;align-items:center;gap:12px;padding:16px 30px;border-radius:999px;background:var(--tl);color:#fff;font-weight:700;font-size:15px;line-height:1.2;overflow:hidden;isolation:isolate;transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s}.rhx .btn:before{content:"";position:absolute;inset:0;background:var(--td);transform:scaleX(0);transform-origin:right;transition:transform .45s cubic-bezier(.7,0,.2,1);z-index:-1}.rhx .btn:hover{color:#fff;transform:translateY(-2px);box-shadow:0 14px 30px -12px #247c8799}.rhx .btn:hover:before{transform:scaleX(1);transform-origin:left}.rhx .btn .ico{width:18px;height:18px;transition:transform .35s}.rhx .btn:hover .ico{transform:translate(4px)}.rhx .btn.gh{background:transparent;box-shadow:inset 0 0 0 1.5px #ffffff73}.rhx .btn.gh:before{background:#fff}.rhx .btn.gh:hover{color:var(--nv);box-shadow:inset 0 0 0 1.5px #fff}.rhx .btn.ol{background:transparent;color:var(--nv);box-shadow:inset 0 0 0 1.5px #c9d5dd}.rhx .btn.ol:before{background:var(--nv)}.rhx .btn.ol:hover{color:#fff;box-shadow:inset 0 0 0 1.5px var(--nv)}.rhx .lnk{display:inline-flex;align-items:center;gap:8px;font-weight:700;font-size:15px;color:var(--tl)}.rhx .lnk .ico{width:17px;height:17px;transition:transform .3s}.rhx .lnk:hover{color:var(--td)}.rhx .lnk:hover .ico{transform:translate(5px)}.rhx.js [data-r]{opacity:0;transition:opacity .9s cubic-bezier(.2,.7,.2,1),transform .9s cubic-bezier(.2,.7,.2,1),clip-path 1.1s cubic-bezier(.7,0,.2,1);transition-delay:var(--d, 0s)}.rhx.js [data-r=up]{transform:translateY(36px)}.rhx.js [data-r=left]{transform:translate(-40px)}.rhx.js [data-r=right]{transform:translate(40px)}.rhx.js [data-r=zoom]{transform:scale(.94)}.rhx.js [data-r=mask]{opacity:1;clip-path:inset(0 100% 0 0 round 24px)}.rhx.js [data-r=maskup]{opacity:1;clip-path:inset(100% 0 0 0 round 24px)}.rhx.js [data-r].in{opacity:1;transform:none}.rhx.js [data-r^=mask].in{clip-path:inset(0 0 0 0 round 24px)}.rhx .hx{position:sticky;top:0;z-index:60;background:#fff;transition:box-shadow .3s}.rhx .hx.sc{box-shadow:0 10px 30px -18px #0b1d3359}.rhx .util{background:var(--dk);color:#b9c6d3;font-size:13px;overflow:hidden;max-height:44px;transition:max-height .35s}.rhx .hx.sc .util{max-height:0}.rhx .util .wrap{display:flex;justify-content:space-between;align-items:center;gap:20px;height:40px}.rhx .util b{color:#fff;font-weight:600}.rhx .util a{color:var(--tlt);font-weight:700}.rhx .util a:hover{color:#fff}.rhx .util .u-r{display:flex;gap:22px;align-items:center}.rhx .bar .wrap{display:flex;align-items:center;gap:28px;height:86px;transition:height .35s}.rhx .hx.sc .bar .wrap{height:70px}.rhx .logo img{height:64px;width:auto;transition:height .35s}.rhx .hx.sc .logo img{height:52px}.rhx .nav{display:flex;align-items:center;gap:4px;margin-left:auto}.rhx .nav>a,.rhx .nav .dd>button.ddb{position:relative;display:inline-flex;align-items:center;gap:6px;padding:10px 13px;font-size:15px;font-weight:600;color:var(--nv);border-radius:10px}.rhx .nav>a:after,.rhx .nav .dd>button.ddb:after{content:"";position:absolute;left:13px;right:13px;bottom:4px;height:2px;background:var(--tl);transform:scaleX(0);transform-origin:left;transition:transform .35s}.rhx .nav>a:hover,.rhx .nav .dd>button.ddb:hover{color:var(--tl)}.rhx .nav>a:hover:after,.rhx .nav .dd:hover>button.ddb:after{transform:scaleX(1)}.rhx .nav .ddb .ico{width:14px;height:14px;transition:transform .3s}.rhx .dd{position:relative}.rhx .dd:hover .ddb .ico,.rhx .dd.op .ddb .ico{transform:rotate(180deg)}.rhx .mm{position:absolute;top:100%;left:50%;width:560px;padding:12px;background:#fff;border-radius:20px;box-shadow:0 30px 60px -20px #0b1d334d;border:1px solid var(--ln);display:grid;grid-template-columns:1fr 1fr;gap:4px;opacity:0;visibility:hidden;transform:translate(-50%,10px);transition:.3s}.rhx .dd:hover .mm,.rhx .dd:focus-within .mm{opacity:1;visibility:visible;transform:translate(-50%)}.rhx .mm a{display:flex;align-items:center;gap:12px;padding:12px;border-radius:12px;font-size:14px;font-weight:600;color:var(--nv);line-height:1.35;transition:background .25s}.rhx .mm a span.mi{width:36px;height:36px;border-radius:10px;background:#eaf3f4;color:var(--tl);display:grid;place-items:center;flex:none;transition:.25s}.rhx .mm a span.mi .ico{width:18px;height:18px}.rhx .mm a:hover{background:var(--gr)}.rhx .mm a:hover span.mi{background:var(--tl);color:#fff}.rhx .nav>a.hcta{margin-left:10px;padding:13px 24px;color:#fff;border-radius:999px;font-weight:700}.rhx .nav>a.hcta:after{display:none}.rhx .nav>a.hcta:hover{color:#fff}.rhx button.burger{display:none;width:46px;height:46px;border-radius:12px;background:var(--gr);margin-left:auto;position:relative}.rhx button.burger span{position:absolute;left:13px;right:13px;height:2px;background:var(--nv);border-radius:2px;transition:.3s}.rhx button.burger span:nth-child(1){top:16px}.rhx button.burger span:nth-child(2){top:22px}.rhx button.burger span:nth-child(3){top:28px}.rhx .hx.open button.burger span:nth-child(1){top:22px;transform:rotate(45deg)}.rhx .hx.open button.burger span:nth-child(2){opacity:0}.rhx .hx.open button.burger span:nth-child(3){top:22px;transform:rotate(-45deg)}.rhx .prog{position:absolute;left:0;bottom:0;height:3px;width:100%;background:var(--tl);transform-origin:left;transform:scaleX(var(--sp, 0))}.rhx .hero{position:relative;background:var(--dk);color:#c9d5e0;overflow:hidden}.rhx .hero:before{content:"";position:absolute;inset:0;background-image:radial-gradient(rgba(111,195,204,.22) 1px,transparent 1.4px);background-size:22px 22px;opacity:.5;-webkit-mask-image:linear-gradient(90deg,#000 0,transparent 55%);mask-image:linear-gradient(90deg,#000 0,transparent 55%);pointer-events:none}.rhx .hero-in{position:relative;display:grid;grid-template-columns:minmax(0,5fr) minmax(0,6fr);gap:clamp(32px,5vw,72px);align-items:center;padding-top:clamp(48px,6vw,80px);padding-bottom:32px}.rhx .h-txt{display:grid}.rhx .slide{grid-area:1/1;visibility:hidden;align-self:center}.rhx .slide.on{visibility:visible}.rhx .slide>*{opacity:0;transform:translateY(26px);transition:opacity .6s,transform .8s cubic-bezier(.2,.7,.2,1)}.rhx .slide.on>*{opacity:1;transform:none}.rhx .slide.on>*:nth-child(2){transition-delay:.1s}.rhx .slide.on>*:nth-child(3){transition-delay:.2s}.rhx .slide.on>*:nth-child(4){transition-delay:.3s}.rhx .slide.on>*:nth-child(5){transition-delay:.4s}.rhx .tag{display:inline-flex;align-items:center;gap:10px;padding:8px 16px 8px 10px;border-radius:999px;background:#ffffff12;border:1px solid rgba(255,255,255,.14);font-size:12px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:#fff;margin-bottom:24px;justify-self:start}.rhx .tag i{width:8px;height:8px;border-radius:50%;background:var(--tlt);box-shadow:0 0 #6fc3cc99;animation:rhxPulse 2.2s infinite}.rhx .ht{font-size:clamp(36px,4.6vw,62px);line-height:1.05;font-weight:800;color:#fff;letter-spacing:-.03em;margin:0 0 22px}.rhx .ht em{font-style:normal;color:var(--tlt)}.rhx .hp{font-size:clamp(16px,1.3vw,18px);line-height:1.7;max-width:520px;margin:0 0 32px}.rhx .hbtns{display:flex;flex-wrap:wrap;gap:14px}.rhx .ticks{display:flex;flex-wrap:wrap;gap:10px 22px;margin-top:30px;font-size:14px;font-weight:600;color:#e2eaf1}.rhx .ticks span{display:inline-flex;align-items:center;gap:8px}.rhx .ticks .ico{width:16px;height:16px;color:var(--tlt);stroke-width:2.4}.rhx .h-media{position:relative;aspect-ratio:6/5;min-height:340px}.rhx .h-frame{position:absolute;inset:0;border-radius:32px;overflow:hidden;background:#0f2541}.rhx .h-frame img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:0;transform:scale(1.12);transition:opacity 1.1s ease,transform 7.5s linear}.rhx .h-frame img.on{opacity:1;transform:scale(1)}.rhx .h-frame:after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,transparent 55%,rgba(11,29,51,.55));pointer-events:none}.rhx .h-ring{position:absolute;right:-26px;top:-26px;width:150px;height:150px;border-radius:50%;border:1.5px dashed rgba(111,195,204,.45);animation:rhxSpin 40s linear infinite;pointer-events:none}.rhx .fcard{position:absolute;z-index:2;display:flex;align-items:center;gap:14px;background:#fff;border-radius:18px;padding:14px 18px 14px 14px;box-shadow:0 24px 50px -20px #00000073;max-width:290px;color:var(--tx);font-size:13px;line-height:1.4;animation:rhxBob 6s ease-in-out infinite}.rhx .fcard b{display:block;font-size:15px;color:var(--nv);margin-bottom:2px}.rhx .fcard .fi{width:44px;height:44px;border-radius:12px;background:#eaf3f4;color:var(--tl);display:grid;place-items:center;flex:none}.rhx .fc1{left:-34px;bottom:56px}.rhx .fc2{right:24px;top:28px;animation-delay:-3s}.rhx .h-ctrl{position:relative;display:flex;align-items:center;gap:28px;padding-top:28px;padding-bottom:40px}.rhx .h-tabs{display:flex;flex:1;gap:18px}.rhx button.h-tab{flex:1;text-align:left;color:#8da0b3;font-size:13px;font-weight:700;padding-top:16px;position:relative;transition:color .3s}.rhx button.h-tab:hover{color:#fff}.rhx button.h-tab b{color:var(--tlt);margin-right:8px}.rhx button.h-tab:before,.rhx button.h-tab i{content:"";position:absolute;top:0;left:0;height:2px;width:100%;background:#ffffff29;border-radius:2px}.rhx button.h-tab i{background:var(--tlt);transform:scaleX(0);transform-origin:left}.rhx button.h-tab.on{color:#fff}.rhx button.h-tab.on i{animation:rhxFill var(--dur, 7s) linear forwards}.rhx .hero.paused button.h-tab.on i{animation-play-state:paused}.rhx .h-arr{display:flex;gap:10px;align-items:center}.rhx .h-arr .cnt{font-size:13px;font-weight:700;color:#8da0b3;margin-right:8px;min-width:54px}.rhx .h-arr .cnt b{color:#fff;font-size:15px}.rhx button.ar{width:52px;height:52px;border-radius:50%;display:grid;place-items:center;color:#fff;box-shadow:inset 0 0 0 1.5px #ffffff40;transition:background .3s,box-shadow .3s,color .3s}.rhx button.ar:hover,.rhx button.ar:focus{background:#fff;color:var(--nv);box-shadow:inset 0 0 0 1.5px #fff}.rhx button.ar.lt{color:var(--nv);box-shadow:inset 0 0 0 1.5px #c9d5dd}.rhx button.ar.lt:hover,.rhx button.ar.lt:focus{background:var(--nv);color:#fff;box-shadow:inset 0 0 0 1.5px var(--nv)}.rhx button.ar .ico{width:20px;height:20px}.rhx .mq{position:relative;z-index:1;margin:0;background:var(--tl);color:#fff;overflow:hidden;padding:18px 0;font-weight:700;font-size:15px;white-space:nowrap}.rhx .mq-t{display:inline-flex;animation:rhxMq 48s linear infinite}.rhx .mq:hover .mq-t{animation-play-state:paused}.rhx .mq-t span{display:inline-flex;align-items:center;gap:22px;padding-right:22px}.rhx .mq-t span:after{content:"";width:7px;height:7px;border-radius:50%;background:#ffffff8c}.rhx .stats-w{padding-top:clamp(44px,5vw,72px)}.rhx .stats{display:grid;grid-template-columns:repeat(4,1fr);border-top:1px solid var(--ln);border-bottom:1px solid var(--ln);background:#fff}.rhx .st{padding:40px 28px;border-right:1px solid var(--ln);position:relative;transition:background .35s}.rhx .st:last-child{border-right:0}.rhx .st:hover{background:var(--gr)}.rhx .sti{width:56px;height:56px;border-radius:16px;background:#eaf3f4;color:var(--tl);display:grid;place-items:center;margin-bottom:22px;transition:background .35s,color .35s,transform .5s cubic-bezier(.2,.7,.2,1)}.rhx .sti .ico{width:26px;height:26px}.rhx .st:hover .sti{background:var(--tl);color:#fff;transform:translateY(-4px) rotate(-6deg)}.rhx .st .n{font-size:clamp(40px,4.4vw,58px);font-weight:800;color:var(--nv);letter-spacing:-.03em;line-height:1}.rhx .st .n sup{font-size:.5em;color:var(--tl);vertical-align:top;position:relative;top:.15em;margin-left:2px}.rhx .st p{margin-top:10px;font-size:14px;font-weight:600;color:#5b6878;max-width:200px}.rhx .st:before{content:"";position:absolute;left:28px;top:-1px;width:40px;height:3px;background:var(--tl);transform:scaleX(0);transform-origin:left;transition:transform .5s}.rhx .st:hover:before,.rhx .st.in:before{transform:scaleX(1)}.rhx .ab{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.05fr);gap:clamp(40px,6vw,96px);align-items:center}.rhx .ab-media{position:relative;padding:0 0 90px}.rhx .ab-m1{border-radius:28px;overflow:hidden;aspect-ratio:4/4.4;width:84%}.rhx .ab-m2{position:absolute;right:0;bottom:0;width:52%;aspect-ratio:4/3;border-radius:24px;overflow:hidden;border:8px solid #fff;box-shadow:0 30px 60px -28px #0b1d3373}.rhx .ab-m1 img,.rhx .ab-m2 img{width:100%;height:118%;object-fit:cover;margin-top:-9%;will-change:transform}.rhx .ab-badge{position:absolute;left:24px;bottom:24px;z-index:2;background:var(--nv);color:#fff;border-radius:18px;padding:16px 18px;display:flex;gap:12px;align-items:center;font-size:13px;line-height:1.4;max-width:230px;box-shadow:0 20px 40px -18px #00000080}.rhx .ab-badge b{display:block;font-size:15px}.rhx .ab-badge .ico{color:var(--tlt);width:26px;height:26px}.rhx .words{font-size:clamp(19px,1.8vw,24px);line-height:1.55;font-weight:600;color:var(--nv);margin:0 0 20px;letter-spacing:-.01em}.rhx.js .words .w{color:#c3ccd6;transition:color .35s}.rhx.js .words .w.on{color:var(--nv)}.rhx .ab p.sm{margin:0 0 30px}.rhx .pillars{display:grid;gap:12px;margin:0 0 34px}.rhx .plr{display:flex;align-items:center;gap:16px;padding:16px 18px;border-radius:16px;border:1px solid var(--ln);background:#fff;transition:border-color .3s,transform .35s,box-shadow .35s}.rhx .plr .pi{width:46px;height:46px;border-radius:12px;background:#eaf3f4;color:var(--tl);display:grid;place-items:center;transition:background .3s,color .3s,transform .5s}.rhx .plr b{font-size:17px;color:var(--nv);flex:1}.rhx .plr .ico.arw{width:18px;height:18px;color:var(--tl);opacity:0;transform:translate(-8px);transition:.35s}.rhx .plr:hover{border-color:var(--tl);transform:translate(6px);box-shadow:0 16px 30px -22px #0b1d3373}.rhx .plr:hover .pi{background:var(--tl);color:#fff;transform:rotate(-8deg)}.rhx .plr:hover .ico.arw{opacity:1;transform:none}.rhx .svs{background:var(--gr)}.rhx .sv-hd{display:flex;justify-content:space-between;align-items:flex-end;gap:30px;flex-wrap:wrap;margin-bottom:48px}.rhx .sv{display:grid;grid-template-columns:minmax(0,.9fr) minmax(0,1.25fr);gap:clamp(28px,4vw,56px);align-items:start}.rhx .sv-tabs{position:relative;display:flex;flex-direction:column;border-left:2px solid #D7E0E7}.rhx .sv-ind{position:absolute;left:-2px;top:0;width:2px;background:var(--tl);transition:transform .5s cubic-bezier(.7,0,.2,1),height .5s}.rhx button.sv-tab{display:flex;align-items:center;gap:18px;padding:20px 8px 20px 26px;font-size:18px;font-weight:700;color:#6b7a8a;line-height:1.35;transition:color .3s,padding .4s}.rhx button.sv-tab .nm{font-size:13px;font-weight:800;color:#a3b1be;min-width:24px;transition:color .3s}.rhx button.sv-tab .ico{width:18px;height:18px;margin-left:auto;opacity:0;transform:translate(-10px);transition:.35s;color:var(--tl)}.rhx button.sv-tab:hover{color:var(--nv)}.rhx button.sv-tab.on{color:var(--nv);padding-left:34px}.rhx button.sv-tab.on .nm{color:var(--tl)}.rhx button.sv-tab.on .ico{opacity:1;transform:none}.rhx .sv-panels{display:grid;position:relative}.rhx .sv-p{grid-area:1/1;background:#fff;border-radius:28px;overflow:hidden;box-shadow:0 30px 70px -40px #0b1d3373;visibility:hidden;opacity:0;transform:translateY(14px);transition:opacity .5s,transform .6s cubic-bezier(.2,.7,.2,1),visibility 0s .5s}.rhx .sv-p.on{visibility:visible;opacity:1;transform:none;transition-delay:0s}.rhx .sv-im{position:relative;aspect-ratio:16/8.4;overflow:hidden}.rhx .sv-im img{width:100%;height:100%;object-fit:cover;transform:scale(1.1);clip-path:inset(0 0 0 100%);transition:clip-path .9s cubic-bezier(.7,0,.2,1),transform 1.4s cubic-bezier(.2,.7,.2,1)}.rhx .sv-p.on .sv-im img{clip-path:inset(0);transform:scale(1)}.rhx .sv-p:hover .sv-im img{transform:scale(1.04)}.rhx .sv-ic{position:absolute;left:28px;top:-28px;width:56px;height:56px;border-radius:16px;background:var(--tl);color:#fff;display:grid;place-items:center;box-shadow:0 14px 28px -12px #247c87cc;z-index:2}.rhx .sv-ic .ico{width:26px;height:26px}.rhx .sv-b{padding:46px 32px 32px;position:relative}.rhx .sv-b p{margin:0 0 20px}.rhx .acr{background:var(--gr);border-radius:16px;padding:16px 18px;margin:0 0 22px;font-size:14px}.rhx .acr b{display:block;color:var(--nv);font-size:14px;margin-bottom:8px}.rhx .acr li{display:flex;gap:10px;align-items:flex-start;padding:3px 0}.rhx .acr li .ico{width:16px;height:16px;color:var(--tl);margin-top:3px;stroke-width:2.4}.rhx .ww-hd{display:grid;grid-template-columns:1fr 1fr;gap:40px;align-items:end;margin-bottom:44px}.rhx .ex{display:flex;gap:14px;height:480px}.rhx .ex-p{position:relative;flex:1;border-radius:24px;overflow:hidden;cursor:pointer;transition:flex .7s cubic-bezier(.7,0,.2,1);min-width:0;background:var(--nv)}.rhx .ex-p.on{flex:2.2}.rhx .ex-all{display:flex;justify-content:center;margin-top:36px}.rhx .ex-p img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform 1.2s cubic-bezier(.2,.7,.2,1),opacity .5s;opacity:.75}.rhx .ex-p.on img{opacity:1;transform:scale(1.05)}.rhx .ex-p:after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,#0b1d330d 35%,#0b1d33d9);transition:opacity .5s}.rhx .ex-c{position:absolute;left:0;right:0;bottom:0;z-index:2;padding:26px;color:#fff;display:flex;align-items:flex-end;justify-content:space-between;gap:14px}.rhx .ex-c .k{font-size:12px;font-weight:800;color:var(--tlt);letter-spacing:.12em;display:block;margin-bottom:8px}.rhx .ex-c b{font-size:20px;line-height:1.25;display:block}.rhx .ex-c .go{width:46px;height:46px;border-radius:50%;background:#fff;color:var(--nv);display:grid;place-items:center;flex:none;opacity:0;transform:scale(.6) rotate(-45deg);transition:.45s .15s}.rhx .ex-p.on .ex-c .go{opacity:1;transform:none}.rhx .ex-p:not(.on) .ex-c b{font-size:15.5px}.rhx .why{background:var(--nv);color:#bccad7;overflow:hidden}.rhx .why:before{content:"";position:absolute;right:-10%;top:-30%;width:60%;aspect-ratio:1;border-radius:50%;border:1px solid rgba(111,195,204,.14);box-shadow:0 0 0 60px #6fc3cc08,0 0 0 120px #6fc3cc05}.rhx .why-g{position:relative;display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.1fr);gap:clamp(40px,6vw,88px);align-items:center}.rhx .why-im{border-radius:28px;overflow:hidden;aspect-ratio:4/4.6}.rhx .why-im img{width:100%;height:118%;object-fit:cover;margin-top:-9%}.rhx .why p.lead{margin-bottom:34px}.rhx .wf{display:grid;grid-template-columns:1fr 1fr;gap:14px}.rhx .wfi{position:relative;padding:24px;border-radius:20px;background:#ffffff0a;border:1px solid rgba(255,255,255,.1);overflow:hidden;transition:border-color .35s,transform .35s,background .35s}.rhx .wfi:before{content:"";position:absolute;inset:0;background:radial-gradient(260px circle at var(--mx, 50%) var(--my, 50%),rgba(111,195,204,.16),transparent 70%);opacity:0;transition:opacity .35s;pointer-events:none}.rhx .wfi:hover{border-color:#6fc3cc80;transform:translateY(-4px)}.rhx .wfi:hover:before{opacity:1}.rhx .wfi .wi{width:46px;height:46px;border-radius:12px;background:#6fc3cc1f;color:var(--tlt);display:grid;place-items:center;margin-bottom:16px;transition:transform .5s}.rhx .wfi:hover .wi{transform:translateY(-3px) scale(1.06)}.rhx .wfi b{color:#fff;font-size:17px;line-height:1.35;display:block}.rhx .ld{display:grid;grid-template-columns:minmax(0,1.2fr) minmax(0,.9fr);gap:clamp(40px,6vw,96px);align-items:center}.rhx .ld-name{display:flex;flex-direction:column;gap:6px;padding:20px 0 20px 22px;border-left:3px solid var(--tl);margin:6px 0 26px}.rhx .ld-name b{font-size:clamp(22px,2.2vw,28px);color:var(--nv);font-weight:800;letter-spacing:-.015em;line-height:1.2}.rhx .ld-name em{font-style:normal;font-weight:600;color:var(--tl)}.rhx .creds{display:flex;gap:8px;flex-wrap:wrap}.rhx .creds span{padding:6px 14px;border-radius:999px;background:#eaf3f4;color:var(--td);font-size:13px;font-weight:800;letter-spacing:.06em}.rhx .ld p{margin:0 0 16px}.rhx .ld p.big{font-size:18px;font-weight:600;color:var(--nv);line-height:1.6}.rhx .ld-ph{position:relative;max-width:420px;justify-self:center;width:100%}.rhx .ld-fr{position:absolute;inset:0;border-radius:30px;border:2px solid var(--tl);transform:translate(22px,22px);transition:transform .2s ease-out}.rhx .ld-im{position:relative;border-radius:30px;overflow:hidden;aspect-ratio:1/1.12;background:#dce6ea;transition:transform .2s ease-out}.rhx .ld-im img{width:100%;height:100%;object-fit:cover;object-position:50% 20%}.rhx .ld-tag{position:absolute;left:-28px;bottom:36px;background:#fff;border-radius:18px;padding:14px 18px;box-shadow:0 24px 48px -20px #0b1d3373;font-size:13px;line-height:1.4;z-index:2}.rhx .ld-tag b{display:block;color:var(--nv);font-size:15px}.rhx .fac{background:var(--gr)}.rhx .fac-g{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.15fr);gap:clamp(28px,4vw,56px);margin-top:44px;align-items:start}.rhx .fbox{background:#fff;border-radius:26px;padding:32px;box-shadow:0 24px 60px -44px #0b1d3380}.rhx .fbox .sub{font-size:14px;color:#6b7a8a;margin:-4px 0 20px}.rhx .chips{display:flex;flex-wrap:wrap;gap:10px}.rhx .chips li{display:inline-flex;align-items:center;gap:8px;padding:10px 16px;border-radius:999px;border:1px solid var(--ln);font-size:14px;font-weight:600;color:var(--nv);background:#fff;transition:background .3s,color .3s,border-color .3s,transform .3s;cursor:default}.rhx .chips li:before{content:"";width:7px;height:7px;border-radius:50%;background:var(--tl);transition:background .3s}.rhx .chips li:hover{background:var(--nv);color:#fff;border-color:var(--nv);transform:translateY(-2px)}.rhx .chips li:hover:before{background:var(--tlt)}.rhx.js .chips li{opacity:0;transform:scale(.85);transition:opacity .5s,transform .5s,background .3s,color .3s,border-color .3s}.rhx.js .chips.in li{opacity:1;transform:none}.rhx .flt{display:flex;flex-wrap:wrap;gap:8px;margin:0 0 18px}.rhx button.fb{padding:8px 14px;border-radius:999px;font-size:13px;font-weight:700;color:#5b6878;background:var(--gr);transition:background .3s,color .3s}.rhx button.fb:hover{color:var(--nv);background:#e4ebf0}.rhx button.fb.on,.rhx button.fb.on:hover{background:var(--tl);color:#fff}.rhx .fx li{display:flex;justify-content:space-between;align-items:center;gap:16px;padding:16px 4px;border-bottom:1px solid var(--ln);transition:opacity .4s,background .3s,padding .3s;border-radius:8px}.rhx .fx li:last-child{border-bottom:0}.rhx .fx li span{font-weight:700;color:var(--nv);font-size:15px}.rhx .fx li i{font-style:normal;font-size:12.5px;font-weight:700;color:var(--td);background:#eaf3f4;padding:5px 12px;border-radius:999px;white-space:nowrap}.rhx .fx li:hover{background:var(--gr);padding-left:14px;padding-right:14px}.rhx .fx li.dim{opacity:.22}.rhx .ap-hd{text-align:center;max-width:760px;margin:0 auto 64px}.rhx .ap-hd .eye{justify-content:center}.rhx .ap{position:relative;display:grid;grid-template-columns:repeat(5,1fr);gap:20px}.rhx .ap-line{position:absolute;left:10%;right:10%;top:31px;height:2px;background:var(--ln)}.rhx .ap-fill{position:absolute;inset:0;background:var(--tl);transform-origin:left;transform:scaleX(var(--p, 0))}.rhx .ap-s{position:relative;text-align:center;padding:0 6px}.rhx .ap-dot{width:64px;height:64px;border-radius:50%;margin:0 auto 26px;background:#fff;border:2px solid var(--ln);display:grid;place-items:center;font-weight:800;color:#a3b1be;font-size:16px;position:relative;z-index:1;transition:background .5s,border-color .5s,color .5s,transform .5s,box-shadow .5s}.rhx .ap-s.on .ap-dot{background:var(--tl);border-color:var(--tl);color:#fff;transform:scale(1.08);box-shadow:0 0 0 8px #247c871f}.rhx .ap-s .h3{transition:color .4s}.rhx .ap-s p{font-size:15px;opacity:.55;transition:opacity .5s}.rhx .ap-s.on p{opacity:1}.rhx .ap-s:hover .ap-dot{transform:scale(1.12)}.rhx .gm{background:var(--dk);color:#bccad7}.rhx .gm-hd{display:flex;justify-content:space-between;align-items:flex-end;gap:30px;flex-wrap:wrap;margin-bottom:48px}.rhx .gm-g{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}.rhx .gmc{position:relative;border-radius:26px;padding:34px 30px 30px;min-height:330px;display:flex;flex-direction:column;background:#ffffff0a;border:1px solid rgba(255,255,255,.1);overflow:hidden;transition:transform .45s cubic-bezier(.2,.7,.2,1),border-color .4s,background .4s}.rhx .gmc:before{content:"";position:absolute;inset:0;background-image:radial-gradient(rgba(111,195,204,.35) 1px,transparent 1.4px);background-size:16px 16px;opacity:.25;transition:opacity .5s,background-position 3s linear;-webkit-mask-image:linear-gradient(200deg,#000,transparent 60%);mask-image:linear-gradient(200deg,#000,transparent 60%)}.rhx .gmc:hover{transform:translateY(-8px);border-color:#6fc3cc8c;background:#247c871f}.rhx .gmc:hover:before{opacity:.6;background-position:32px 32px}.rhx .gmc .no{font-size:13px;font-weight:800;color:var(--tlt);letter-spacing:.12em}.rhx .pin{position:relative;width:56px;height:56px;border-radius:50%;background:var(--tl);color:#fff;display:grid;place-items:center;margin:26px 0 0}.rhx .pin:before,.rhx .pin:after{content:"";position:absolute;inset:0;border-radius:50%;border:1.5px solid var(--tlt);animation:rhxRing 2.6s cubic-bezier(.2,.7,.2,1) infinite}.rhx .pin:after{animation-delay:1.3s}.rhx .gmc .h3{color:#fff;font-size:24px;margin-top:34px;position:relative}.rhx .gmc p{position:relative;font-size:15px}.rhx .bl-hd{display:flex;justify-content:space-between;align-items:flex-end;gap:30px;flex-wrap:wrap;margin-bottom:44px}.rhx .bl-top{display:grid;grid-template-columns:minmax(0,1.08fr) minmax(0,1fr);gap:clamp(24px,3vw,40px);margin-bottom:clamp(48px,6vw,72px);align-items:start}.rhx .feat{display:flex;flex-direction:column;border-radius:24px;overflow:hidden;background:var(--gr);transition:box-shadow .4s,transform .45s cubic-bezier(.2,.7,.2,1)}.rhx .feat:hover{box-shadow:0 34px 70px -44px #0b1d338c;transform:translateY(-4px)}.rhx .feat .im{position:relative;aspect-ratio:16/9;overflow:hidden;background:#e9eef2}.rhx .feat .im img{width:100%;height:100%;object-fit:cover}.rhx .feat .tx{padding:clamp(24px,2.6vw,34px);display:flex;flex-direction:column}.rhx .feat .h3{font-size:clamp(21px,1.9vw,25px);line-height:1.25;margin:12px 0}.rhx .feat p{margin:0 0 20px;font-size:15.5px}.rhx .lc{display:inline-block;font-size:12px;font-weight:800;letter-spacing:.1em;text-transform:uppercase;color:var(--tl)}.rhx .mt{display:block;font-size:13px;font-weight:600;color:#7a8796;margin-top:6px}.rhx .badge{position:absolute;left:16px;bottom:16px;background:#fff;color:var(--nv);font-size:12px;font-weight:800;padding:7px 14px;border-radius:999px;letter-spacing:.06em;z-index:2;box-shadow:0 6px 16px -8px #0b1d3380}.rhx .bl-t{font-size:13px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:var(--nv);padding-bottom:14px;border-bottom:2px solid var(--nv);margin:0 0 4px}.rhx .bl-t2{margin-bottom:26px;border-bottom:1px solid var(--ln);position:relative}.rhx .bl-t2:after{content:"";position:absolute;left:0;bottom:-1px;width:64px;height:2px;background:var(--tl)}.rhx .br{display:grid;grid-template-columns:clamp(132px,14vw,184px) minmax(0,1fr);gap:20px;align-items:center;padding:20px 0;border-bottom:1px solid var(--ln)}.rhx .br:last-child{border-bottom:0}.rhx .br .im{aspect-ratio:16/9;border-radius:12px;overflow:hidden;background:var(--gr)}.rhx .br .im img,.rhx .bc .im img{width:100%;height:100%;object-fit:cover;transition:opacity .3s}.rhx .br .h3,.rhx .bc .h3{font-size:16.5px;line-height:1.38;margin:6px 0 0;transition:color .3s}.rhx .br:hover .h3,.rhx .bc:hover .h3{color:var(--tl)}.rhx .br:hover .im img,.rhx .bc:hover .im img{opacity:.88}.rhx .bl-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:22px}.rhx .bc{border-radius:18px;background:#fff;border:1px solid var(--ln);overflow:hidden;display:flex;flex-direction:column;transition:transform .45s cubic-bezier(.2,.7,.2,1),box-shadow .45s,border-color .4s}.rhx .bc:hover{transform:translateY(-5px);box-shadow:0 26px 46px -32px #0b1d338c;border-color:transparent}.rhx .bc .im{aspect-ratio:16/9;overflow:hidden;background:var(--gr)}.rhx .bc .tx{padding:18px 18px 20px;display:flex;flex-direction:column;flex:1}.rhx .bc .mt{margin:4px 0 0}.rhx .bc .h3{margin:10px 0 16px}.rhx .bc .lnk{margin-top:auto;font-size:14px}.rhx .acr-ch{display:flex;flex-wrap:wrap;gap:8px}.rhx .acr-ch a{display:inline-flex;align-items:center;padding:7px 14px;border-radius:999px;background:#fff;border:1px solid #D3DDE5;font-size:13px;font-weight:800;color:var(--nv);letter-spacing:.02em;transition:background .3s,color .3s,border-color .3s}.rhx .acr-ch a:hover{background:var(--tl);border-color:var(--tl);color:#fff}.rhx .acc{background:var(--dk);color:#c5d1dc}.rhx .ac-hd{display:grid;grid-template-columns:minmax(0,1.05fr) minmax(0,1fr);gap:clamp(24px,4vw,64px);align-items:end;margin-bottom:44px}.rhx .ac-hd .h2{margin:0}.rhx .acc .lead{color:#b8c6d3;font-size:16.5px}.rhx .ac-tabs{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:10px;margin-bottom:22px}.rhx button.ac-tab{position:relative;display:flex;flex-direction:row;align-items:center;gap:12px;padding:16px;border-radius:16px;background:#ffffff0d;box-shadow:inset 0 0 0 1px #ffffff1f;color:#fff;text-align:left;transition:background .35s,box-shadow .35s,transform .35s}.rhx button.ac-tab b{font-size:19px;font-weight:800;letter-spacing:-.01em;line-height:1.2}.rhx button.ac-tab .ac-tt span{font-size:12.5px;font-weight:600;color:#9fb0c1;line-height:1.35;transition:color .35s}.rhx button.ac-tab:hover{background:#ffffff1a;color:#fff}.rhx button.ac-tab.on{background:var(--tl);box-shadow:inset 0 0 0 1px var(--tl),0 18px 34px -18px #247c87e6;transform:translateY(-3px)}.rhx button.ac-tab.on .ac-tt span{color:#e3f4f6}.rhx button.ac-tab.on:after{content:"";position:absolute;left:50%;bottom:-8px;width:16px;height:16px;background:var(--tl);transform:translate(-50%) rotate(45deg);border-radius:3px;z-index:-1}.rhx .ac-panels{display:grid}.rhx .ac-p{grid-area:1/1;display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.15fr);background:#fff;border-radius:26px;overflow:hidden;color:var(--tx);visibility:hidden;opacity:0;transform:translateY(12px);transition:opacity .45s,transform .55s cubic-bezier(.2,.7,.2,1),visibility 0s .45s}.rhx .ac-p.on{visibility:visible;opacity:1;transform:none;transition-delay:0s}.rhx .ac-im{position:relative;min-height:420px;overflow:hidden;background:var(--nv)}.rhx .ac-im img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transform:scale(1.06);transition:transform 1.2s cubic-bezier(.2,.7,.2,1)}.rhx .ac-p.on .ac-im img{transform:scale(1)}.rhx .ac-im:after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,#0b1d3300 45%,#0b1d33c7)}.rhx .ac-bd{position:absolute;left:26px;bottom:24px;z-index:1;width:clamp(112px,11vw,150px);aspect-ratio:1;filter:drop-shadow(0 16px 26px rgba(0,0,0,.45));transform:scale(.8) rotate(-8deg);opacity:0;transition:transform .8s cubic-bezier(.2,.9,.3,1.3) .15s,opacity .5s .15s}.rhx .ac-p.on .ac-bd{transform:none;opacity:1}.rhx .ac-bd img{width:100%;height:100%;object-fit:contain}.rhx .ac-tb{width:46px;height:46px;object-fit:contain;flex:none;filter:drop-shadow(0 4px 8px rgba(0,0,0,.35))}.rhx .ac-tt{display:flex;flex-direction:column;gap:3px;min-width:0}.rhx .ac-b{padding:clamp(28px,3.6vw,48px)}.rhx .ac-k{display:block;font-size:12px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:var(--tl);margin-bottom:12px}.rhx .ac-b .h3{font-size:clamp(22px,2vw,27px);line-height:1.25;margin:0 0 14px}.rhx .ac-b p{margin:0 0 22px}.rhx .ac-st{display:block;color:var(--nv);font-size:14px;font-weight:800;margin-bottom:10px}.rhx .ac-b ul{display:grid;grid-template-columns:1fr 1fr;gap:10px 22px;margin:0 0 28px;font-size:14.5px;line-height:1.5}.rhx .ac-b li{display:flex;gap:10px;align-items:flex-start}.rhx .ac-b li .ico{width:18px;height:18px;color:var(--tl);margin-top:2px;stroke-width:2.4}.rhx .ac-note{margin:22px 0 0;font-size:13px;color:#8fa1b3;max-width:820px}.rhx .cta{background:var(--nv);color:#c3d0dc;overflow:hidden}.rhx .cta:before{content:"";position:absolute;inset:-40px;background-image:radial-gradient(rgba(111,195,204,.25) 1px,transparent 1.4px);background-size:26px 26px;animation:rhxDrift 30s linear infinite;-webkit-mask-image:linear-gradient(120deg,#000,transparent 50%);mask-image:linear-gradient(120deg,#000,transparent 50%)}.rhx .cta-g{position:relative;display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.05fr);gap:clamp(36px,5vw,80px);align-items:center}.rhx .cta .lead{margin-bottom:32px}.rhx .cta .hbtns{margin-bottom:10px}.rhx .cf{background:#fff;border-radius:28px;padding:clamp(24px,3vw,40px);box-shadow:0 40px 80px -40px #0009;color:var(--tx)}.rhx .cf .h3{font-size:24px;margin-bottom:6px}.rhx .cf .sub{font-size:14.5px;margin:0 0 24px;color:#5b6878}.rhx .cf-g{display:grid;grid-template-columns:1fr 1fr;gap:16px}.rhx .ff{position:relative;display:block}.rhx .ff.w{grid-column:1/-1}.rhx .ff input,.rhx .ff select,.rhx .ff textarea{display:block;width:100%;font:inherit;font-size:15px;color:var(--nv);background:#fff;border:1.5px solid #D7E0E7;border-radius:14px;padding:24px 16px 10px;height:auto;min-height:58px;line-height:1.4;box-shadow:none;outline:0;transition:border-color .25s,box-shadow .25s;-webkit-appearance:none;appearance:none;margin:0}.rhx .ff textarea{resize:vertical;min-height:110px}.rhx .ff select{padding-right:40px;cursor:pointer}.rhx .ff.sel:after{content:"";position:absolute;right:18px;top:26px;width:8px;height:8px;border-right:2px solid var(--tl);border-bottom:2px solid var(--tl);transform:rotate(45deg);pointer-events:none}.rhx .ff input:focus,.rhx .ff select:focus,.rhx .ff textarea:focus{border-color:var(--tl);box-shadow:0 0 0 4px #247c871f}.rhx .ff .fl{position:absolute;left:17px;top:18px;font-size:15px;color:#7a8796;pointer-events:none;transition:top .2s,font-size .2s,color .2s;font-weight:500}.rhx .ff .fl i{font-style:normal;color:var(--tl)}.rhx .ff input:focus+.fl,.rhx .ff input:not(:placeholder-shown)+.fl,.rhx .ff textarea:focus+.fl,.rhx .ff textarea:not(:placeholder-shown)+.fl,.rhx .ff select+.fl{top:8px;font-size:11.5px;font-weight:700;color:var(--tl);letter-spacing:.04em}.rhx button.cf-btn{margin-top:20px;width:100%;justify-content:center;display:flex;align-items:center;gap:12px;padding:18px 24px;border-radius:999px;background:var(--tl);color:#fff;font-weight:700;font-size:16px;transition:background .3s,transform .3s}.rhx button.cf-btn:hover,.rhx button.cf-btn:focus{background:var(--td);color:#fff;transform:translateY(-2px)}.rhx button.cf-btn .ico{width:18px;height:18px;transition:transform .3s}.rhx button.cf-btn:hover .ico{transform:translate(5px)}.rhx .cf-note{font-size:12.5px;color:#7a8796;margin-top:12px;text-align:center}.rhx .ft{background:var(--dk);color:#9fb0c1;padding:72px 0 28px;font-size:15px}.rhx .ft-g{display:grid;grid-template-columns:1.5fr 1fr 1fr 1.2fr;gap:40px}.rhx .ft-logo{display:inline-block;background:#fff;border-radius:16px;padding:10px 14px;margin-bottom:18px}.rhx .ft-logo img{height:62px;width:auto}.rhx .ft b.t{display:block;color:#fff;font-size:15px;margin-bottom:16px}.rhx .ft-g a{display:block;padding:4px 0;transition:color .25s,transform .25s}.rhx .ft-g a:hover{color:var(--tlt);transform:translate(4px)}.rhx .ft-b{display:flex;justify-content:space-between;align-items:center;gap:20px;border-top:1px solid rgba(255,255,255,.1);margin-top:48px;padding-top:24px;font-size:13.5px}.rhx button.top{position:relative;width:52px;height:52px;border-radius:50%;display:grid;place-items:center;color:#fff;background:#ffffff0f;transition:background .3s}.rhx button.top:hover,.rhx button.top:focus{background:var(--tl);color:#fff}.rhx button.top svg.rg{position:absolute;inset:0;width:52px;height:52px;transform:rotate(-90deg)}.rhx button.top svg.rg circle{fill:none;stroke:var(--tlt);stroke-width:2;stroke-dasharray:150.8;stroke-dashoffset:calc(150.8 - 150.8 * var(--sp, 0))}.rhx button.top .ico{width:20px;height:20px}@keyframes rhxFill{to{transform:scaleX(1)}}@keyframes rhxMq{to{transform:translate(-50%)}}@keyframes rhxBob{0%,to{transform:translateY(0)}50%{transform:translateY(-10px)}}@keyframes rhxSpin{to{transform:rotate(360deg)}}@keyframes rhxPulse{0%{box-shadow:0 0 #6fc3cc99}80%,to{box-shadow:0 0 0 10px #6fc3cc00}}@keyframes rhxRing{0%{transform:scale(1);opacity:.9}to{transform:scale(1.9);opacity:0}}@keyframes rhxDrift{to{transform:translate(26px,26px)}}@media (max-width:1100px){.rhx .nav>a,.rhx .nav .dd>button.ddb{padding:10px 9px;font-size:14px}.rhx .nav>a.hcta{display:none}}@media (max-width:960px){.rhx .util .u-r span{display:none}.rhx button.burger{display:block}.rhx .bar .wrap{height:74px}.rhx .logo img{height:54px}.rhx .nav{position:absolute;left:0;right:0;top:100%;background:#fff;flex-direction:column;align-items:stretch;gap:0;padding:8px 20px 22px;box-shadow:0 24px 40px -20px #0b1d3359;border-top:1px solid var(--ln);max-height:0;overflow:hidden;opacity:0;visibility:hidden;transition:max-height .45s,opacity .3s,visibility 0s .45s;margin:0}.rhx .hx.open .nav{max-height:calc(100vh - 80px);overflow-y:auto;opacity:1;visibility:visible;transition:max-height .45s,opacity .3s}.rhx .nav>a,.rhx .nav .dd>button.ddb{width:100%;padding:15px 4px;font-size:16px;border-bottom:1px solid var(--ln);border-radius:0;justify-content:space-between}.rhx .nav>a:after,.rhx .nav .dd>button.ddb:after{display:none}.rhx .mm{position:static;width:auto;transform:none;opacity:1;visibility:visible;box-shadow:none;border:0;grid-template-columns:1fr;padding:0;max-height:0;overflow:hidden;transition:max-height .4s;border-radius:0}.rhx .dd:hover .mm,.rhx .dd:focus-within .mm{transform:none}.rhx .dd.op .mm{max-height:520px;padding:6px 0}.rhx .dd:not(.op):hover .ddb .ico{transform:none}.rhx .nav>a.hcta{display:inline-flex;justify-content:center;margin:18px 0 0;border-bottom:0;padding:15px 24px}.rhx .hero-in{grid-template-columns:1fr;gap:34px}.rhx .h-media{order:-1;aspect-ratio:16/11;min-height:0}.rhx .fc1{left:12px;bottom:14px}.rhx .fc2,.rhx .h-ring{display:none}.rhx .ab,.rhx .why-g,.rhx .ld,.rhx .cta-g,.rhx .fac-g,.rhx .ww-hd{grid-template-columns:1fr}.rhx .ld-ph{order:-1;max-width:360px}.rhx .sv{grid-template-columns:1fr}.rhx .sv-tabs{flex-direction:row;overflow-x:auto;border-left:0;gap:8px;scrollbar-width:none;padding-bottom:4px;margin:0 -20px;padding-left:20px;padding-right:20px}.rhx .sv-tabs::-webkit-scrollbar{display:none}.rhx .sv-ind{display:none}.rhx button.sv-tab{flex:none;padding:11px 18px;font-size:14px;border-radius:999px;background:#fff;border:1px solid var(--ln);white-space:nowrap}.rhx button.sv-tab.on{padding-left:18px;background:var(--nv);color:#fff;border-color:var(--nv)}.rhx button.sv-tab.on .nm{color:var(--tlt)}.rhx button.sv-tab .ico{display:none}.rhx .ex{flex-direction:column;height:auto}.rhx .ex-p,.rhx .ex-p.on{flex:none;height:200px}.rhx .ex-p img{opacity:1}.rhx .ex-p .ex-c .go{opacity:1;transform:none;width:40px;height:40px}.rhx .ex-p:not(.on) .ex-c b{font-size:18px}.rhx .wf{grid-template-columns:1fr 1fr}.rhx .ap{grid-template-columns:1fr;gap:0;padding-left:0}.rhx .ap-line{inset:10px auto 10px 31px;width:2px;height:auto}.rhx .ap-fill{transform-origin:top;transform:scaleY(var(--p, 0))}.rhx .ap-s{display:grid;grid-template-columns:64px 1fr;column-gap:20px;text-align:left;padding:0 0 28px}.rhx .ap-dot{grid-row:1/3;margin:0}.rhx .ap-s .h3{align-self:end;margin-top:6px}.rhx .gm-g{grid-template-columns:1fr}.rhx .gmc{min-height:0}.rhx .bl-top{grid-template-columns:1fr}.rhx .bl-grid{grid-template-columns:1fr 1fr}.rhx .ac-hd{grid-template-columns:1fr;gap:14px}.rhx .ac-tabs{display:flex;overflow-x:auto;scrollbar-width:none;margin:0 -20px 18px;padding:4px 20px 12px;scroll-padding-inline:20px;scroll-snap-type:x proximity}.rhx .ac-tabs::-webkit-scrollbar{display:none}.rhx button.ac-tab{flex:none;min-width:220px;scroll-snap-align:start}.rhx button.ac-tab.on{transform:none}.rhx button.ac-tab.on:after{display:none}.rhx .ac-p{grid-template-columns:1fr}.rhx .ac-im{min-height:0;aspect-ratio:16/9}.rhx .stats{grid-template-columns:1fr 1fr}.rhx .st:nth-child(2){border-right:0}.rhx .st:nth-child(-n+2){border-bottom:1px solid var(--ln)}.rhx .ft-g{grid-template-columns:1fr 1fr}}@media (max-width:600px){.rhx .util{display:none}.rhx .ht{font-size:34px}.rhx .h-tabs{gap:10px}.rhx button.h-tab span{display:none}.rhx .h-ctrl{gap:16px}.rhx .h-arr .cnt{display:none}.rhx button.ar{width:46px;height:46px}.rhx .fcard{max-width:240px;padding:10px 14px 10px 10px}.rhx .fcard .fi{width:38px;height:38px}.rhx .hbtns .btn{flex:1 1 100%;justify-content:center}.rhx .st{padding:28px 18px}.rhx .sti{width:48px;height:48px;margin-bottom:16px}.rhx .sti .ico{width:22px;height:22px}.rhx .ab-media{padding-bottom:60px}.rhx .ab-badge{left:12px;bottom:12px;max-width:200px}.rhx .wf{grid-template-columns:1fr}.rhx .ld-tag{left:8px;bottom:16px}.rhx .ld-fr{transform:translate(12px,12px)}.rhx .fbox{padding:22px}.rhx .fx li{flex-direction:column;align-items:flex-start;gap:8px}.rhx .cf-g{grid-template-columns:1fr}.rhx .bl-grid{grid-template-columns:1fr;gap:0}.rhx .bc{display:grid;grid-template-columns:120px minmax(0,1fr);gap:16px;align-items:center;border:0;border-bottom:1px solid var(--ln);border-radius:0;padding:16px 0;background:none}.rhx .bc:hover{transform:none;box-shadow:none}.rhx .bc .im{border-radius:10px}.rhx .bc .tx{padding:0}.rhx .bc .h3,.rhx .br .h3{font-size:15px;margin:4px 0 0}.rhx .bc .lnk{display:none}.rhx .br{grid-template-columns:120px minmax(0,1fr);gap:16px;padding:16px 0}.rhx .br .im{border-radius:10px}.rhx .lc{font-size:11px}.rhx button.ac-tab{min-width:200px;padding:12px 14px}.rhx button.ac-tab b{font-size:17px}.rhx .ac-tb{width:40px;height:40px}.rhx .ac-b ul{grid-template-columns:1fr}.rhx .ac-b .btn{width:100%;justify-content:center}.rhx .ac-bd{left:16px;bottom:14px;width:96px}.rhx .sv-b{padding:42px 22px 26px}.rhx .ft-g{grid-template-columns:1fr}.rhx .ft-b{flex-direction:column-reverse;align-items:flex-start}}@media (prefers-reduced-motion:reduce){.rhx *,.rhx *:before,.rhx *:after{animation:none!important;transition-duration:.01s!important;transition-delay:0s!important}.rhx.js [data-r]{opacity:1;transform:none;clip-path:none}.rhx.js .words .w{color:var(--nv)}.rhx.js .chips li{opacity:1;transform:none}}.rhx .feat .im,.rhx .br .im,.rhx .bc .im{position:relative;isolation:isolate;aspect-ratio:16/9;overflow:hidden;background:#eef2f5}.rhx .feat .im:before,.rhx .br .im:before,.rhx .bc .im:before{content:"";position:absolute;inset:-24px;background:var(--bgi, none) center/cover no-repeat;filter:blur(18px) saturate(1.1);opacity:.55;z-index:-1}.rhx .feat .im img,.rhx .br .im img,.rhx .bc .im img{position:relative;width:100%;height:100%;object-fit:contain;object-position:center;transform:none}.rhx .ph-c{position:relative;overflow:hidden;isolation:isolate;background:var(--nv)}.rhx .ph-c:before{content:"";position:absolute;inset:-24px;background:var(--bgi) center/cover no-repeat;filter:blur(18px) saturate(1.1);opacity:.55;z-index:-1}.rhx .ph-c img{position:relative;width:100%;height:100%;object-fit:contain!important;object-position:center!important;transform:none!important}.rhx .ld-ev{display:grid;grid-template-columns:minmax(0,1.35fr) minmax(0,1fr);gap:clamp(28px,5vw,72px);align-items:center;margin-top:clamp(56px,7vw,96px)}.rhx .ld-evi{margin:0;border-radius:28px;aspect-ratio:3/2}.rhx .ld-evt .h3{font-size:clamp(24px,2.4vw,32px);line-height:1.2;margin-bottom:14px}.rhx .ld-evt .h3 em{font-style:normal;color:var(--tl)}.rhx .ld-evt p{margin-bottom:18px}@media (max-width:960px){.rhx .ld-ev{grid-template-columns:1fr}.rhx .ld-evi{border-radius:20px}}.rhx .ai{padding:clamp(64px,8vw,112px) 0 clamp(56px,7vw,96px)}.rhx .ai-g{display:grid;grid-template-columns:minmax(0,1.08fr) minmax(0,1fr);gap:clamp(36px,5.5vw,84px);align-items:center}.rhx .ai-ph{position:relative;margin:0;border-radius:28px;overflow:visible}.rhx .ai-ph img{width:100%;height:auto;aspect-ratio:1445/1089;object-fit:cover;border-radius:28px;box-shadow:0 40px 80px -40px #0b1d3380}.rhx .ai-bdg{position:absolute;right:-18px;bottom:-22px;display:flex;align-items:center;gap:12px;background:var(--nv);color:#c3d0dc;border-radius:18px;padding:14px 20px 14px 16px;font-size:13px;line-height:1.4;box-shadow:0 20px 40px -18px #00000080}.rhx .ai-bdg b{display:block;color:#fff;font-size:17px}.rhx .ai-bdg .ico{color:var(--tlt);width:26px;height:26px}.rhx .ai-p{font-size:clamp(16.5px,1.35vw,18.5px);line-height:1.75;color:var(--tx);margin:0 0 26px}.rhx .ai-p b{color:var(--nv)}.rhx .ai-why{display:flex;flex-wrap:wrap;gap:10px;margin:0 0 32px}.rhx .ai-why li{display:inline-flex;align-items:center;gap:8px;background:#eaf3f4;color:var(--nv);border-radius:999px;padding:9px 16px;font-size:14px;font-weight:700}.rhx .ai-why .ico{width:16px;height:16px;color:var(--tl);stroke-width:2.6}.rhx .ai-btns{display:flex;flex-wrap:wrap;gap:14px}.rhx .btn.ol{background:transparent;color:var(--nv);box-shadow:inset 0 0 0 1.5px var(--nv)}.rhx .btn.ol:hover{color:#fff}@media (max-width:960px){.rhx .ai-g{grid-template-columns:1fr}.rhx .ai-ph{max-width:680px}.rhx .ai-bdg{right:12px;bottom:-20px}}@media (max-width:600px){.rhx .ai-ph img{border-radius:20px}.rhx .ai-bdg{padding:11px 14px;font-size:12px}.rhx .ai-bdg b{font-size:15px}.rhx .ai-btns .btn{flex:1 1 100%;justify-content:center}}
RHX_CSS;
	}

	/** Minified JS. */
	function rhx_home_js() {
		return <<<'RHX_JS'
(function(){var o=document.getElementById("rhx");if(!o||o.dataset.ready)return;o.dataset.ready="1",o.classList.add("js");var f=window.matchMedia&&matchMedia("(prefers-reduced-motion: reduce)").matches;function u(t,e){return(e||o).querySelector(t)}function r(t,e){return Array.prototype.slice.call((e||o).querySelectorAll(t))}var x=document.getElementById("rhx-hd");function at(){return x?Math.max(0,x.getBoundingClientRect().bottom):0}function Y(t){var e=t.getBoundingClientRect().top+window.pageYOffset-at()+1;window.scrollTo({top:e,behavior:f?"auto":"smooth"})}r('a[href^="#"]').forEach(function(t){t.addEventListener("click",function(e){var n=t.getAttribute("href");if(t.dataset.sv&&P(+t.dataset.sv),t.dataset.acr&&F(+t.dataset.acr),n==="#"){t.closest(".nav")||t.closest(".ft")?(e.preventDefault(),Y(o)):e.preventDefault(),X();return}var i=document.querySelector(n);i&&(e.preventDefault(),X(),Y(i))})});function X(){if(x){x.classList.remove("open");var t=x.querySelector(".burger");t&&t.setAttribute("aria-expanded","false")}}var pt=[];function ot(t){if(t._c)return;t._c=1;var e=+t.dataset.count,n=null;if(f){t.textContent=e;return}function i(a){n||(n=a);var w=Math.min((a-n)/1400,1);t.textContent=Math.round(e*(1-Math.pow(1-w,3))),w<1&&requestAnimationFrame(i)}t.textContent="0",requestAnimationFrame(i)}function _(t){t.classList.add("in");var e=parseFloat(getComputedStyle(t).getPropertyValue("--d"))||0;setTimeout(function(){t.removeAttribute("data-r")},1300+e*1e3),r("[data-count]",t).forEach(ot)}var $=r("[data-r],[data-chips]");if("IntersectionObserver"in window){var j=new IntersectionObserver(function(t){t.forEach(function(e){e.isIntersecting&&((e.target._rx||[e.target]).forEach(_),j.unobserve(e.target))})},{threshold:.14,rootMargin:"0px 0px -6% 0px"});$.forEach(function(t){var e=/^mask/.test(t.dataset.r||"")?t.parentNode:t;e._rx=e._rx||[],e._rx.push(t),j.observe(e)})}else $.forEach(_);r("[data-chips] li").forEach(function(t,e){t.style.transitionDelay=e*.05+"s",t.addEventListener("transitionend",function(){t.style.transitionDelay="0s"},{once:!0})});var b=u("[data-words]"),M=[];b&&(b.innerHTML=b.textContent.trim().split(/\s+/).map(function(t){return'<span class="w">'+t+"</span>"}).join(" "),M=r(".w",b));var s=u("#rhx-hero"),L=r(".slide",s),z=r(".h-frame img",s),y=r(".h-tab",s),st=u(".cnt b",s),d=0,v=null,B=7e3,m=!1,k=!0;s.style.setProperty("--dur",B+"ms");function p(t){if(t=(t+L.length)%L.length,t===d){U();return}L[d].classList.remove("on"),L[d].setAttribute("aria-hidden","true"),z[d].classList.remove("on"),y[d].classList.remove("on"),y[d].setAttribute("aria-selected","false"),d=t,L[t].classList.add("on"),L[t].removeAttribute("aria-hidden"),z[t].classList.add("on"),y[t].classList.add("on"),y[t].setAttribute("aria-selected","true"),st.textContent="0"+(t+1),U()}function U(){clearTimeout(v);var t=y[d].querySelector("i");t.style.animation="none",t.offsetWidth,t.style.animation="",C()}var D=B,I=0;function C(){clearTimeout(v),D=B,I=Date.now(),!m&&k&&!f&&(v=setTimeout(function(){p(d+1)},D))}function ct(){m||(m=!0,s.classList.add("paused"),clearTimeout(v),D-=Date.now()-I)}function ft(){m&&(m=!1,s.classList.remove("paused"),I=Date.now(),k&&!f&&(v=setTimeout(function(){p(d+1)},Math.max(D,400))))}y.forEach(function(t,e){t.addEventListener("click",function(){p(e)})}),r(".ar[data-dir]",s).forEach(function(t){t.addEventListener("click",function(){p(d+ +t.dataset.dir)})}),s.addEventListener("mouseenter",ct),s.addEventListener("mouseleave",ft),s.addEventListener("keydown",function(t){t.key==="ArrowRight"&&p(d+1),t.key==="ArrowLeft"&&p(d-1)});var S=null,V=0;s.addEventListener("touchstart",function(t){S=t.touches[0].clientX,V=t.touches[0].clientY},{passive:!0}),s.addEventListener("touchend",function(t){if(S!==null){var e=t.changedTouches[0].clientX-S,n=t.changedTouches[0].clientY-V;Math.abs(e)>50&&Math.abs(e)>Math.abs(n)&&p(d+(e<0?1:-1)),S=null}},{passive:!0}),f&&s.classList.add("paused"),"IntersectionObserver"in window&&new IntersectionObserver(function(t){k=t[0].isIntersecting,k&&!m?C():clearTimeout(v)},{threshold:.2}).observe(s),document.addEventListener("visibilitychange",function(){document.hidden?clearTimeout(v):m||C()}),C();var l=r(".sv-tab"),G=r(".sv-p"),W=u(".sv-ind"),A=0,q;function R(){var t=l[A];W&&t&&(W.style.height=t.offsetHeight+"px",W.style.transform="translateY("+t.offsetTop+"px)")}function P(t){l[A].classList.remove("on"),l[A].setAttribute("aria-selected","false"),G[A].classList.remove("on"),A=t,l[t].classList.add("on"),l[t].setAttribute("aria-selected","true"),G[t].classList.add("on"),R();var e=l[t].parentNode;e.scrollWidth>e.clientWidth&&e.scrollTo({left:l[t].offsetLeft-20,behavior:f?"auto":"smooth"})}l.forEach(function(t,e){t.addEventListener("click",function(){P(e)}),t.addEventListener("mouseenter",function(){window.innerWidth>960&&(clearTimeout(q),q=setTimeout(function(){P(e)},140))}),t.addEventListener("mouseleave",function(){clearTimeout(q)}),t.addEventListener("keydown",function(n){var i=n.key,a=null;(i==="ArrowDown"||i==="ArrowRight")&&(a=(e+1)%l.length),(i==="ArrowUp"||i==="ArrowLeft")&&(a=(e-1+l.length)%l.length),a!==null&&(n.preventDefault(),P(a),l[a].focus())})}),R(),window.addEventListener("resize",R),document.fonts&&document.fonts.ready&&document.fonts.ready.then(R);var J=r(".ex-p");J.forEach(function(t){function e(){J.forEach(function(n){n.classList.toggle("on",n===t)})}t.addEventListener("mouseenter",function(){window.innerWidth>960&&e()}),t.addEventListener("focus",e),t.addEventListener("click",function(n){t.classList.contains("on")||window.innerWidth<=960?t.getAttribute("href")==="#"&&n.preventDefault():(n.preventDefault(),e())})}),r(".wfi").forEach(function(t){t.addEventListener("pointermove",function(e){var n=t.getBoundingClientRect();t.style.setProperty("--mx",e.clientX-n.left+"px"),t.style.setProperty("--my",e.clientY-n.top+"px")})});var E=u("#rhx-ldph");if(E&&!f){var K=u(".ld-fr",E),Q=u(".ld-im",E);E.addEventListener("pointermove",function(t){if(t.pointerType==="mouse"){var e=E.getBoundingClientRect(),n=(t.clientX-e.left)/e.width-.5,i=(t.clientY-e.top)/e.height-.5;Q.style.transform="translate("+n*-10+"px,"+i*-10+"px)",K.style.transform="translate("+(22+n*16)+"px,"+(22+i*16)+"px)"}}),E.addEventListener("pointerleave",function(){Q.style.transform="",K.style.transform=""})}var Z=r(".fb"),dt=r(".fx li");Z.forEach(function(t){t.addEventListener("click",function(){Z.forEach(function(n){n.classList.toggle("on",n===t)});var e=t.dataset.c;dt.forEach(function(n){n.classList.toggle("dim",e!=="all"&&n.dataset.c.split("|").indexOf(e)<0)})})}),r(".bc,.br,.feat").forEach(function(t){t.addEventListener("click",function(e){t.getAttribute("href")==="#"&&e.preventDefault()})});var c=r(".ac-tab"),tt=r(".ac-p"),T=0;function F(t){if(c[t]){c[T].classList.remove("on"),c[T].setAttribute("aria-selected","false"),c[T].tabIndex=-1,tt[T].classList.remove("on"),T=t,c[t].classList.add("on"),c[t].setAttribute("aria-selected","true"),c[t].tabIndex=0,tt[t].classList.add("on");var e=c[t].parentNode;e.scrollWidth>e.clientWidth&&e.scrollTo({left:c[t].offsetLeft-20,behavior:f?"auto":"smooth"})}}c.forEach(function(t,e){t.addEventListener("click",function(){F(e)}),t.addEventListener("keydown",function(n){var i=n.key,a=null;i==="ArrowRight"&&(a=(e+1)%c.length),i==="ArrowLeft"&&(a=(e-1+c.length)%c.length),i==="Home"&&(a=0),i==="End"&&(a=c.length-1),a!==null&&(n.preventDefault(),F(a),c[a].focus())})});var ut=u("#rhx-form");ut.addEventListener("submit",function(t){t.preventDefault()});var N=u("#rhx-ap"),et=r(".ap-s"),lt=r("[data-px]"),H=!1;function nt(){H=!1;var t=window.innerHeight,e=window.pageYOffset,n=o.getBoundingClientRect().top+e,i=o.offsetHeight,a=Math.min(Math.max((e-n)/(i-t),0),1);if(o.style.setProperty("--sp",a.toFixed(4)),N){var w=N.getBoundingClientRect(),O=Math.min(Math.max((t*.78-w.top)/(w.height*.9),0),1);f&&(O=w.top<t?1:0),N.style.setProperty("--p",O.toFixed(3)),et.forEach(function(g,h){g.classList.toggle("on",O>=h/(et.length-1)-.02)})}if(M.length){var ht=b.getBoundingClientRect(),it=Math.min(Math.max((t*.88-ht.top)/(t*.5),0),1);f&&(it=1);var vt=Math.round(it*M.length);M.forEach(function(g,h){g.classList.toggle("on",h<vt)})}!f&&window.innerWidth>960&&lt.forEach(function(g){var h=g.parentNode.getBoundingClientRect();if(!(h.bottom<0||h.top>t)){var mt=h.top+h.height/2-t/2;g.style.transform="translate3d(0,"+(mt*-+g.dataset.px).toFixed(1)+"px,0)"}})}function rt(){H||(H=!0,requestAnimationFrame(nt))}window.addEventListener("scroll",rt,{passive:!0}),window.addEventListener("resize",rt),nt()})(),function(){document.querySelectorAll(".rhx .feat .im img,.rhx .br .im img,.rhx .bc .im img").forEach(function(o){function f(){var u=o.currentSrc||o.src;u&&o.parentNode.style.setProperty("--bgi",'url("'+u.replace(/"/g,"%22")+'")')}o.complete&&f(),o.addEventListener("load",f)})}();
RHX_JS;
	}

	/** Markup. {{RHX_...}} placeholders are filled in when the shortcode renders. */
	function rhx_home_markup() {
		return <<<'RHX_HTML'
<div class="rhx" id="rhx">
    <svg width="0" height="0" style="position:absolute" aria-hidden="true"><defs>
<symbol id="rx-arrow" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></symbol>
<symbol id="rx-left" viewBox="0 0 24 24"><path d="M19 12H5M11 6l-6 6 6 6"/></symbol>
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
<symbol id="rx-pin" viewBox="0 0 24 24"><path d="M12 21s-7-6.5-7-12a7 7 0 0 1 14 0c0 5.5-7 12-7 12z"/><circle cx="12" cy="9" r="2.5"/></symbol>
<symbol id="rx-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/></symbol>
<symbol id="rx-brief" viewBox="0 0 24 24"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2M12 11v5M9.5 13.5h5"/></symbol>
<symbol id="rx-spark" viewBox="0 0 24 24"><path d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8z"/><path d="M19 16l.8 2.2L22 19l-2.2.8L19 22l-.8-2.2L16 19l2.2-.8z"/></symbol>
<symbol id="rx-steps" viewBox="0 0 24 24"><path d="M4 20h5v-5h5v-5h6"/><path d="M16 6l4 4-4 4"/></symbol>
</defs></svg>

    <!-- HEADER -->

    <!-- HERO SLIDER -->
    <section class="hero" id="rhx-hero" aria-roledescription="carousel" aria-label="Radiant Healthcare highlights">
        <div class="wrap hero-in">
            <div class="h-txt" aria-live="polite">
                <div class="slide on" data-i="0">
                    <span class="tag"><i></i>International Healthcare Consulting</span>
                    <h1 class="ht">Transforming Healthcare Through <em>Quality, Safety</em> &amp; Global Standards.</h1>
                    <p class="hp">Empowering hospitals and healthcare organizations to achieve accreditation readiness, strengthen clinical governance, improve patient safety and deliver measurable clinical excellence.</p>
                    <div class="hbtns"><a class="btn" href="#rhx-cta">Schedule a Consultation <svg class="ico"><use href="#rx-arrow"/></svg></a><a class="btn gh" href="#rhx-services">Explore Our Services</a></div>
                    <div class="ticks"><span><svg class="ico"><use href="#rx-check"/></svg>Accreditation readiness</span><span><svg class="ico"><use href="#rx-check"/></svg>Clinical governance</span><span><svg class="ico"><use href="#rx-check"/></svg>Patient safety</span></div>
                </div>
                <div class="slide" data-i="1" aria-hidden="true">
                    <span class="tag"><i></i>Accreditation Readiness</span>
                    <h2 class="ht">From Gap Assessment to <em>Implementation.</em></h2>
                    <p class="hp">Preparing healthcare organizations for accreditation through gap assessments, readiness planning and quality improvement strategies.</p>
                    <div class="hbtns"><a class="btn" href="#rhx-cta">Schedule a Consultation <svg class="ico"><use href="#rx-arrow"/></svg></a><a class="btn gh" href="#rhx-services">JCI Accreditation &amp; Readiness</a></div>
                </div>
                <div class="slide" data-i="2" aria-hidden="true">
                    <span class="tag"><i></i>Global Standards</span>
                    <h2 class="ht">Experience That Translates Into <em>Measurable Improvement.</em></h2>
                    <p class="hp">Our consulting approach combines healthcare leadership experience, clinical quality expertise and international healthcare standards to help organizations move beyond compliance toward sustainable performance.</p>
                    <div class="hbtns"><a class="btn" href="#rhx-cta">Schedule a Consultation <svg class="ico"><use href="#rx-arrow"/></svg></a><a class="btn gh" href="#rhx-approach">Our Approach</a></div>
                </div>
            </div>
            <div class="h-media">
                <div class="h-ring"></div>
                <div class="h-frame">
                    <img class="on" src="{{RHX_UPLOADS}}2026/12/medical-professionals-collaborating-during-meeting-2026-09-23-16-56-17-utc.jpg" alt="Medical professionals collaborating during a meeting" fetchpriority="high">
                    <img src="{{RHX_UPLOADS}}2026/11/svc-accreditation-2.jpg" alt="Clinical leaders meeting around a conference table">
                    <img src="{{RHX_UPLOADS}}2026/11/why-team-discussion.jpg" alt="Medical professionals discussing patient care">
                </div>
                <div class="fcard fc1"><span class="fi"><svg class="ico"><use href="#rx-shield"/></svg></span><span><b>Accreditation readiness</b>From gap assessment to implementation</span></div>
                <div class="fcard fc2"><span class="fi"><svg class="ico"><use href="#rx-globe"/></svg></span><span><b>Global standards</b>Evidence-based frameworks</span></div>
            </div>
        </div>
        <div class="wrap h-ctrl">
            <div class="h-tabs" role="tablist">
                <button type="button" class="h-tab on" role="tab" aria-selected="true" data-go="0"><i></i><b>01</b><span>Quality &amp; Safety</span></button>
                <button type="button" class="h-tab" role="tab" aria-selected="false" data-go="1"><i></i><b>02</b><span>Accreditation Readiness</span></button>
                <button type="button" class="h-tab" role="tab" aria-selected="false" data-go="2"><i></i><b>03</b><span>Global Standards</span></button>
            </div>
            <div class="h-arr"><span class="cnt"><b>01</b> / 03</span>
                <button type="button" class="ar" data-dir="-1" aria-label="Previous slide"><svg class="ico"><use href="#rx-left"/></svg></button>
                <button type="button" class="ar" data-dir="1" aria-label="Next slide"><svg class="ico"><use href="#rx-arrow"/></svg></button></div>
        </div>
    </section>

    <!-- ABOUT US INTRO (first section after the hero) -->
    <section class="sec ai" id="rhx-about">
        <div class="wrap ai-g">
            <figure class="ai-ph" data-r="zoom">
                <img src="{{RHX_UPLOADS}}2026/12/8b.png" alt="Dr. Ashraf Khan with a hospital clinical team" decoding="async">
                <figcaption class="ai-bdg"><svg class="ico"><use href="#rx-clock"/></svg><span><b>25+ years</b>Healthcare leadership experience</span></figcaption>
            </figure>
            <div class="ai-tx">
                <span class="eye" data-r="up">About Us</span>
                <h2 class="h2" data-r="up" style="--d:.08s">Your Strategic Partner in <em>Healthcare Excellence</em></h2>
                <p class="ai-p" data-r="up" style="--d:.16s"><b>Radiant Healthcare Consultancy Group</b> is a USA-based healthcare consultancy serving the United States, the GCC and Southeast Asia. We help hospitals, health systems, clinics and laboratories achieve accreditation readiness, improve clinical quality and patient safety, prevent infections, commission new facilities and build capable teams. Healthcare leaders choose us as their partner because we are physician-led, bring international standards with practical, hands-on implementation, and stay until improvements are measurable and sustainable.</p>
                <ul class="ai-why" data-r="up" style="--d:.24s">
                    <li><svg class="ico"><use href="#rx-check"/></svg>Physician-led expertise</li>
                    <li><svg class="ico"><use href="#rx-check"/></svg>International standards</li>
                    <li><svg class="ico"><use href="#rx-check"/></svg>Measurable, lasting results</li>
                </ul>
                <div class="ai-btns" data-r="up" style="--d:.3s"><a class="btn" href="/about-us/">Learn More About Us <svg class="ico"><use href="#rx-arrow"/></svg></a><a class="btn ol" href="#rhx-services">Explore Our Services</a></div>
            </div>
        </div>
    </section>

    <!-- SERVICE AREAS MARQUEE -->
    <div class="mq" aria-label="Service areas">
        <div class="mq-t">
            <span>JCI Accreditation &amp; Readiness</span><span>Clinical Quality Improvement</span><span>Healthcare Epidemiology &amp; Infection Prevention</span><span>Patient Safety &amp; Clinical Governance</span><span>Hospital Commissioning &amp; Operations</span><span>Medical Tourism &amp; International Healthcare</span><span>Healthcare Capacity Building</span><span>Aesthetic Medicine &amp; Plastic Surgery</span><span>Webinars &amp; Seminars</span><span>Occupational Medicine &amp; Employee Health</span>
            <span aria-hidden="true">JCI Accreditation &amp; Readiness</span><span aria-hidden="true">Clinical Quality Improvement</span><span aria-hidden="true">Healthcare Epidemiology &amp; Infection Prevention</span><span aria-hidden="true">Patient Safety &amp; Clinical Governance</span>
            <span aria-hidden="true">Hospital Commissioning &amp; Operations</span><span aria-hidden="true">Medical Tourism &amp; International Healthcare</span><span aria-hidden="true">Healthcare Capacity Building</span><span aria-hidden="true">Aesthetic Medicine &amp; Plastic Surgery</span>
            <span aria-hidden="true">Webinars &amp; Seminars</span><span aria-hidden="true">Occupational Medicine &amp; Employee Health</span>
        </div>
    </div>

    <!-- STATS -->
    <div class="wrap stats-w">
        <div class="stats">
            <div class="st" data-r="up"><span class="sti"><svg class="ico"><use href="#rx-clock"/></svg></span>
                <div class="n"><span data-count="25">25</span><sup>+</sup></div>
                <p>Years of experience in healthcare leadership</p>
            </div>
            <div class="st" data-r="up" style="--d:.1s"><span class="sti"><svg class="ico"><use href="#rx-layers"/></svg></span>
                <div class="n"><span data-count="10">10</span></div>
                <p>Consulting service areas</p>
            </div>
            <div class="st" data-r="up" style="--d:.2s"><span class="sti"><svg class="ico"><use href="#rx-globe"/></svg></span>
                <div class="n"><span data-count="3">3</span></div>
                <p>Priority markets: USA, GCC &amp; Southeast Asia</p>
            </div>
            <div class="st" data-r="up" style="--d:.3s"><span class="sti"><svg class="ico"><use href="#rx-steps"/></svg></span>
                <div class="n"><span data-count="5">5</span></div>
                <p>Step approach, from assessment to sustained results</p>
            </div>
        </div>
    </div>

    <!-- SERVICES EXPLORER -->
    <section class="sec svs" id="rhx-services">
        <div class="wrap">
            <div class="sv-hd">
                <div><span class="eye" data-r="up">Our Expertise</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">Comprehensive Healthcare <em>Consulting Solutions</em></h2>
                    <p class="lead" data-r="up" style="--d:.16s">Helping healthcare organizations improve performance, strengthen governance and prepare for internationally recognized healthcare standards.</p>
                </div>
                <a class="btn" href="#rhx-cta" data-r="up">Schedule a Consultation <svg class="ico"><use href="#rx-arrow"/></svg></a>
            </div>
            <div class="sv">
                <div class="sv-tabs" role="tablist" data-r="left">
                    <span class="sv-ind" aria-hidden="true"></span>
                    <button type="button" class="sv-tab on" role="tab" aria-selected="true" data-t="0"><span class="nm">01</span>JCI Accreditation &amp; Readiness<svg class="ico"><use href="#rx-arrow"/></svg></button>
                    <button type="button" class="sv-tab" role="tab" aria-selected="false" data-t="1"><span class="nm">02</span>Clinical Quality Improvement<svg class="ico"><use href="#rx-arrow"/></svg></button>
                    <button type="button" class="sv-tab" role="tab" aria-selected="false" data-t="2"><span class="nm">03</span>Healthcare Epidemiology &amp; Infection Prevention<svg class="ico"><use href="#rx-arrow"/></svg></button>
                    <button type="button" class="sv-tab" role="tab" aria-selected="false" data-t="3"><span class="nm">04</span>Patient Safety &amp; Clinical Governance<svg class="ico"><use href="#rx-arrow"/></svg></button>
                    <button type="button" class="sv-tab" role="tab" aria-selected="false" data-t="4"><span class="nm">05</span>Hospital Commissioning &amp; Operations<svg class="ico"><use href="#rx-arrow"/></svg></button>
                    <button type="button" class="sv-tab" role="tab" aria-selected="false" data-t="5"><span class="nm">06</span>Medical Tourism &amp; International Healthcare<svg class="ico"><use href="#rx-arrow"/></svg></button>
                    <button type="button" class="sv-tab" role="tab" aria-selected="false" data-t="6"><span class="nm">07</span>Occupational Medicine &amp; Employee Health<svg class="ico"><use href="#rx-arrow"/></svg></button>
                    <button type="button" class="sv-tab" role="tab" aria-selected="false" data-t="7"><span class="nm">08</span>Aesthetic Medicine &amp; Plastic Surgery<svg class="ico"><use href="#rx-arrow"/></svg></button>
                </div>
                <div class="sv-panels" data-r="up" style="--d:.15s">
                    <div class="sv-p on" role="tabpanel">
                        <div class="sv-im"><img src="{{RHX_UPLOADS}}2026/11/svc-accreditation-2.jpg" alt="Clinical leaders meeting around a conference table" loading="lazy" decoding="async"></div>
                        <div class="sv-b"><span class="sv-ic"><svg class="ico"><use href="#rx-shield"/></svg></span>
                            <h3 class="h3">JCI Accreditation &amp; Readiness</h3>
                            <p>Preparing healthcare organizations for accreditation through gap assessments, readiness planning and quality improvement strategies.</p>
                            <div class="acr"><b>Additional Accreditation &amp; Credentials Readiness</b>
                                <div class="acr-ch"><a href="#rhx-accr" data-acr="1">AAA</a><a href="#rhx-accr" data-acr="2">ISO 15189</a><a href="#rhx-accr" data-acr="3">CAP</a><a href="#rhx-accr" data-acr="4">MAGNET</a></div>
                            </div><a class="lnk" href="#rhx-accr" data-acr="0">Explore Accreditation Readiness <svg class="ico"><use href="#rx-arrow"/></svg></a></div>
                    </div>
                    <div class="sv-p" role="tabpanel">
                        <div class="sv-im"><img src="{{RHX_UPLOADS}}2026/11/svc-clinical-quality.jpg" alt="Medical team collaborating on healthcare data" loading="lazy" decoding="async"></div>
                        <div class="sv-b"><span class="sv-ic"><svg class="ico"><use href="#rx-chart"/></svg></span>
                            <h3 class="h3">Clinical Quality Improvement</h3>
                            <p>Data-driven, outcome-focused quality initiatives, with dashboards and KPIs that drive measurable improvement in hospital-acquired conditions, readmissions and patient experience.</p><a class="lnk" href="/services/clinical-quality-improvement/">Explore Service <svg class="ico"><use href="#rx-arrow"/></svg></a></div>
                    </div>
                    <div class="sv-p" role="tabpanel">
                        <div class="sv-im"><img src="{{RHX_UPLOADS}}2026/11/svc-infection-prevention.jpg" alt="Infection prevention specialists in protective equipment" loading="lazy" decoding="async"></div>
                        <div class="sv-b"><span class="sv-ic"><svg class="ico"><use href="#rx-micro"/></svg></span>
                            <h3 class="h3">Healthcare Epidemiology &amp; Infection Prevention</h3>
                            <p>Developing effective infection prevention programmes, surveillance systems and strategies to reduce healthcare-associated infections.</p><a class="lnk" href="#">Explore Service <svg class="ico"><use href="#rx-arrow"/></svg></a></div>
                    </div>
                    <div class="sv-p" role="tabpanel">
                        <div class="sv-im"><img src="{{RHX_UPLOADS}}2026/11/svc-patient-safety.jpg" alt="Nurse and physician reviewing a patient safety record" loading="lazy" decoding="async"></div>
                        <div class="sv-b"><span class="sv-ic"><svg class="ico"><use href="#rx-heart"/></svg></span>
                            <h3 class="h3">Patient Safety &amp; Clinical Governance</h3>
                            <p>Building reliable patient safety systems, strengthening accountability and improving clinical risk management.</p><a class="lnk" href="#">Explore Service <svg class="ico"><use href="#rx-arrow"/></svg></a></div>
                    </div>
                    <div class="sv-p" role="tabpanel">
                        <div class="sv-im"><img src="{{RHX_UPLOADS}}2026/11/svc-commissioning.jpg" alt="Project team reviewing hospital construction plans" loading="lazy" decoding="async"></div>
                        <div class="sv-b"><span class="sv-ic"><svg class="ico"><use href="#rx-build"/></svg></span>
                            <h3 class="h3">Hospital Commissioning &amp; Operations</h3>
                            <p>Commissioning and recommissioning of healthcare facilities through a 14-phase road map, from governance and regulatory readiness to a safe operational launch, with a defined output at every phase.</p>
                            <div class="acr"><b>14-Phase Commissioning Road Map</b><ul><li><svg class="ico"><use href="#rx-check"/></svg><span>Governance, licensing, infrastructure, infection prevention and equipment commissioning</span></li><li><svg class="ico"><use href="#rx-check"/></svg><span>Clinical services, policies, workforce, supply chain, emergency drills and simulation</span></li><li><svg class="ico"><use href="#rx-check"/></svg><span>Go/No-Go assessment, controlled opening and 30/60/90-day performance dashboard</span></li></ul></div><a class="lnk" href="#">Explore Service <svg class="ico"><use href="#rx-arrow"/></svg></a></div>
                    </div>
                    <div class="sv-p" role="tabpanel">
                        <div class="sv-im"><img src="{{RHX_UPLOADS}}2026/11/svc-medical-tourism.jpg" alt="Modern international hospital concourse" loading="lazy" decoding="async"></div>
                        <div class="sv-b"><span class="sv-ic"><svg class="ico"><use href="#rx-globe"/></svg></span>
                            <h3 class="h3">Medical Tourism &amp; International Healthcare</h3>
                            <p>Helping healthcare organizations strengthen international standards, develop institutional capabilities and prepare for international patients.</p><a class="lnk" href="#">Explore Service <svg class="ico"><use href="#rx-arrow"/></svg></a></div>
                    </div>
                    <div class="sv-p" role="tabpanel">
                        <div class="sv-im"><img src="{{RHX_UPLOADS}}2026/12/workers-inspecting-factory-in-protective-gear-2026-09-24-23-04-00-utc.jpg" alt="Workers in protective gear completing a workplace safety inspection" loading="lazy" decoding="async"></div>
                        <div class="sv-b"><span class="sv-ic"><svg class="ico"><use href="#rx-brief"/></svg></span>
                            <h3 class="h3">Occupational Medicine &amp; Employee Health</h3>
                            <p>Managing and monitoring employee health, assessing workplace injury and illness, and keeping your workplace compliant with laws and safety standards, so employees return to work safely.</p><a class="lnk" href="#">Explore Service <svg class="ico"><use href="#rx-arrow"/></svg></a></div>
                    </div>
                    <div class="sv-p" role="tabpanel">
                        <div class="sv-im"><img src="{{RHX_UPLOADS}}2026/12/treatment-room-interior-with-medical-equipment-and-2026-09-23-22-04-00-utc.jpg" alt="Modern aesthetic medicine clinic treatment room" loading="lazy" decoding="async"></div>
                        <div class="sv-b"><span class="sv-ic"><svg class="ico"><use href="#rx-spark"/></svg></span>
                            <h3 class="h3">Aesthetic Medicine &amp; Plastic Surgery</h3>
                            <p>A phased roadmap for aesthetic clinics, from strategic planning, licensing and clinical governance to safety protocols, workforce competency, mock survey, go-live and post-opening stabilization.</p><a class="lnk" href="#">Explore Service <svg class="ico"><use href="#rx-arrow"/></svg></a></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ACCREDITATION & CREDENTIALS READINESS (tabs) -->
    <section class="sec acc on-dk" id="rhx-accr">
        <div class="wrap">
            <div class="ac-hd">
                <div><span class="eye lt" data-r="up">JCI Accreditation &amp; Readiness</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">Additional Accreditation &amp; <em>Credentials Readiness</em></h2>
                </div>
                <p class="lead" data-r="up" style="--d:.16s">Alongside JCI, we help hospitals, laboratories and nursing services prepare for other internationally recognized accreditation and credentialing programs. Select a program to see how we support readiness.</p>
            </div>
            <div class="ac-tabs" role="tablist" aria-label="Accreditation and credentialing programs" data-r="up" style="--d:.2s">
                <button type="button" class="ac-tab on" role="tab" id="rhx-act0" aria-controls="rhx-acp0" aria-selected="true" tabindex="0"><img class="ac-tb" src="{{RHX_UPLOADS}}2026/11/jci-badge.webp" alt="" aria-hidden="true" loading="lazy" decoding="async"><span class="ac-tt"><b>JCI</b><span>Joint Commission International</span></span></button>
                <button type="button" class="ac-tab" role="tab" id="rhx-act1" aria-controls="rhx-acp1" aria-selected="false" tabindex="-1"><img class="ac-tb" src="{{RHX_UPLOADS}}2026/11/aaalog.png" alt="" aria-hidden="true" loading="lazy" decoding="async"><span class="ac-tt"><b>AAA</b><span>American Accreditation Association</span></span></button>
                <button type="button" class="ac-tab" role="tab" id="rhx-act2" aria-controls="rhx-acp2" aria-selected="false" tabindex="-1"><img class="ac-tb" src="{{RHX_UPLOADS}}2026/11/ISO-badge.png" alt="" aria-hidden="true" loading="lazy" decoding="async"><span class="ac-tt"><b>ISO 15189</b><span>Medical Laboratories Assessment</span></span></button>
                <button type="button" class="ac-tab" role="tab" id="rhx-act3" aria-controls="rhx-acp3" aria-selected="false" tabindex="-1"><img class="ac-tb" src="{{RHX_UPLOADS}}2026/11/Gold-CAP-Accredited-Seal-Emblem.png" alt="" aria-hidden="true" loading="lazy" decoding="async"><span class="ac-tt"><b>CAP</b><span>College of American Pathologists</span></span></button>
                <button type="button" class="ac-tab" role="tab" id="rhx-act4" aria-controls="rhx-acp4" aria-selected="false" tabindex="-1"><img class="ac-tb" src="{{RHX_UPLOADS}}2026/11/Magnet-badge.png" alt="" aria-hidden="true" loading="lazy" decoding="async"><span class="ac-tt"><b>MAGNET</b><span>Nursing Credentialing Preparation</span></span></button>
            </div>
            <div class="ac-panels" data-r="up" style="--d:.28s">
                <div class="ac-p on" role="tabpanel" id="rhx-acp0" aria-labelledby="rhx-act0">
                    <div class="ac-im"><img src="{{RHX_UPLOADS}}2026/11/assessment.jpg" alt="Hospital corridor" style="object-position:center" loading="lazy"><span class="ac-bd"><img src="{{RHX_UPLOADS}}2026/11/jci-badge.webp" alt="JCI badge" loading="lazy"></span></div>
                    <div class="ac-b"><span class="ac-k">01 / 05 · Readiness program</span>
                        <h3 class="h3">Joint Commission International (JCI) Accreditation</h3>
                        <p>Readiness support for hospitals and healthcare organizations preparing for JCI accreditation, aligning clinical and management systems with international standards for quality and patient safety.</p><b class="ac-st">Readiness support includes</b>
                        <ul>
                            <li><svg class="ico"><use href="#rx-check"/></svg>Gap assessment against current JCI standards</li>
                            <li><svg class="ico"><use href="#rx-check"/></svg>International Patient Safety Goals implementation</li>
                            <li><svg class="ico"><use href="#rx-check"/></svg>Policy, plan and document readiness review</li>
                            <li><svg class="ico"><use href="#rx-check"/></svg>Mock tracers and staff survey preparation</li>
                        </ul><a class="btn" href="#rhx-cta">Discuss JCI Readiness <svg class="ico"><use href="#rx-arrow"/></svg></a></div>
                </div>
                <div class="ac-p" role="tabpanel" id="rhx-acp1" aria-labelledby="rhx-act1">
                    <div class="ac-im"><img src="{{RHX_UPLOADS}}2026/11/inspection.jpg" alt="Prepared operating room in a surgical center" style="object-position:center" loading="lazy"><span class="ac-bd"><img src="{{RHX_UPLOADS}}2026/11/aaalog.png" alt="AAA badge" loading="lazy"></span></div>
                    <div class="ac-b"><span class="ac-k">02 / 05 · Readiness program</span>
                        <h3 class="h3">American Accreditation Association (AAA)</h3>
                        <p>Preparation support for healthcare facilities pursuing accreditation through the American Accreditation Association, from understanding requirements to survey-ready processes.</p><b class="ac-st">Readiness support includes</b>
                        <ul>
                            <li><svg class="ico"><use href="#rx-check"/></svg>Requirements and eligibility review</li>
                            <li><svg class="ico"><use href="#rx-check"/></svg>Gap analysis and corrective action planning</li>
                            <li><svg class="ico"><use href="#rx-check"/></svg>Policies, credentialing files and records readiness</li>
                            <li><svg class="ico"><use href="#rx-check"/></svg>Pre-survey walkthrough and team briefing</li>
                        </ul><a class="btn" href="#rhx-cta">Discuss AAA Readiness <svg class="ico"><use href="#rx-arrow"/></svg></a></div>
                </div>
                <div class="ac-p" role="tabpanel" id="rhx-acp2" aria-labelledby="rhx-act2">
                    <div class="ac-im"><img src="{{RHX_UPLOADS}}2026/11/report-assess.jpg" alt="Laboratory scientist at work" style="object-position:30% center" loading="lazy"><span class="ac-bd"><img src="{{RHX_UPLOADS}}2026/11/ISO-badge.png" alt="ISO 15189 badge" loading="lazy"></span></div>
                    <div class="ac-b"><span class="ac-k">03 / 05 · Readiness program</span>
                        <h3 class="h3">ISO 15189: Medical Laboratories Assessment</h3>
                        <p>Support for medical laboratories working toward ISO 15189, the international standard for quality and competence in medical laboratories.</p><b class="ac-st">Readiness support includes</b>
                        <ul>
                            <li><svg class="ico"><use href="#rx-check"/></svg>Quality management system gap assessment</li>
                            <li><svg class="ico"><use href="#rx-check"/></svg>Method verification and validation documentation</li>
                            <li><svg class="ico"><use href="#rx-check"/></svg>Internal audit and management review preparation</li>
                            <li><svg class="ico"><use href="#rx-check"/></svg>Staff competence and training records</li>
                        </ul><a class="btn" href="#rhx-cta">Discuss ISO 15189 Readiness <svg class="ico"><use href="#rx-arrow"/></svg></a></div>
                </div>
                <div class="ac-p" role="tabpanel" id="rhx-acp3" aria-labelledby="rhx-act3">
                    <div class="ac-im"><img src="{{RHX_UPLOADS}}2026/11/lab-testing.jpg" alt="Laboratory testing workstation" style="object-position:85% center" loading="lazy"><span class="ac-bd"><img src="{{RHX_UPLOADS}}2026/11/Gold-CAP-Accredited-Seal-Emblem.png" alt="CAP badge" loading="lazy"></span></div>
                    <div class="ac-b"><span class="ac-k">04 / 05 · Readiness program</span>
                        <h3 class="h3">College of American Pathologists (CAP)</h3>
                        <p>Readiness support for laboratories preparing for CAP accreditation inspections, aligning day-to-day practice with CAP checklist requirements.</p><b class="ac-st">Readiness support includes</b>
                        <ul>
                            <li><svg class="ico"><use href="#rx-check"/></svg>Checklist-based readiness assessment</li>
                            <li><svg class="ico"><use href="#rx-check"/></svg>Proficiency testing and quality control review</li>
                            <li><svg class="ico"><use href="#rx-check"/></svg>Document control and record readiness</li>
                            <li><svg class="ico"><use href="#rx-check"/></svg>Mock inspection and corrective action follow-up</li>
                        </ul><a class="btn" href="#rhx-cta">Discuss CAP Readiness <svg class="ico"><use href="#rx-arrow"/></svg></a></div>
                </div>
                <div class="ac-p" role="tabpanel" id="rhx-acp4" aria-labelledby="rhx-act4">
                    <div class="ac-im"><img src="{{RHX_UPLOADS}}2026/11/nurse-roam.jpg" alt="Nurse and physician reviewing a record together" style="object-position:center" loading="lazy"><span class="ac-bd"><img src="{{RHX_UPLOADS}}2026/11/Magnet-badge.png" alt="MAGNET badge" loading="lazy"></span></div>
                    <div class="ac-b"><span class="ac-k">05 / 05 · Readiness program</span>
                        <h3 class="h3">MAGNET: Nursing Credentialing Preparation</h3>
                        <p>Preparation support for organizations pursuing Magnet Recognition for nursing excellence, awarded by the American Nurses Credentialing Center (ANCC).</p><b class="ac-st">Readiness support includes</b>
                        <ul>
                            <li><svg class="ico"><use href="#rx-check"/></svg>Organizational readiness and gap assessment</li>
                            <li><svg class="ico"><use href="#rx-check"/></svg>Nursing quality and outcome data structure</li>
                            <li><svg class="ico"><use href="#rx-check"/></svg>Shared governance and professional practice model</li>
                            <li><svg class="ico"><use href="#rx-check"/></svg>Evidence and documentation preparation</li>
                        </ul><a class="btn" href="#rhx-cta">Discuss MAGNET Readiness <svg class="ico"><use href="#rx-arrow"/></svg></a></div>
                </div>
            </div>
            <p class="ac-note">Radiant Healthcare Consultancy Group provides independent readiness and preparation support. Accreditation and recognition decisions are made solely by each accrediting organization.</p>
        </div>
    </section>

    <!-- WHO WE WORK WITH -->
    <section class="sec" id="rhx-serve">
        <div class="wrap">
            <div class="ww-hd">
                <div><span class="eye" data-r="up">Who We Work With</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">Supporting Healthcare Organizations <em>Across the Industry</em></h2>
                </div>
                <p class="lead" data-r="up" style="--d:.16s">From established healthcare systems to emerging medical institutions, we support organizations seeking stronger governance, improved quality and internationally aligned healthcare practices.</p>
            </div>
            <div class="ex">
                <a class="ex-p on" href="/industries/hospitals-healthcare-systems-industry/" data-r="up"><img src="{{RHX_UPLOADS}}2026/11/serve-hospitals.jpg" alt="Hospital corridor" loading="lazy" decoding="async"><span class="ex-c"><span><span class="k">01</span><b>Hospitals &amp; Healthcare Systems</b></span><span class="go"><svg class="ico"><use href="#rx-arrow"/></svg></span></span>
                </a>
                <a class="ex-p" href="/industries/clinics-surgical-centers-industry/" data-r="up" style="--d:.1s"><img src="{{RHX_UPLOADS}}2026/11/serve-surgical-centers.jpg" alt="Operating room in a surgical center" loading="lazy" decoding="async"><span class="ex-c"><span><span class="k">02</span><b>Clinics &amp; Surgical Centers</b></span>
                    <span class="go"><svg class="ico"><use href="#rx-arrow"/></svg></span>
                    </span>
                </a>
                <a class="ex-p" href="/industries/medical-laboratories-industry/" data-r="up" style="--d:.2s"><img src="{{RHX_UPLOADS}}2026/11/serve-laboratories.jpg" alt="Laboratory scientist at work" loading="lazy" decoding="async"><span class="ex-c"><span><span class="k">03</span><b>Medical Laboratories</b></span><span class="go"><svg class="ico"><use href="#rx-arrow"/></svg></span></span>
                </a>
                <a class="ex-p" href="/industries/healthcare-investors-developers-industry/" data-r="up" style="--d:.3s"><img src="{{RHX_UPLOADS}}2026/11/serve-investors.jpg" alt="Executives reviewing development plans" loading="lazy" decoding="async"><span class="ex-c"><span><span class="k">04</span><b>Healthcare Investors &amp; Developers</b></span>
                    <span class="go"><svg class="ico"><use href="#rx-arrow"/></svg></span>
                    </span>
                </a>
            </div>
            <div class="ex-all" data-r="up"><a class="btn ol" href="/industries/">View All 8 Industries <svg class="ico"><use href="#rx-arrow"/></svg></a></div>
        </div>
    </section>

    <!-- WHY RADIANT -->
    <section class="sec why on-dk">
        <div class="wrap why-g">
            <div class="why-im" data-r="maskup"><img data-px="0.07" src="{{RHX_UPLOADS}}2026/11/why-team-discussion.jpg" alt="Medical professionals discussing patient care" loading="lazy" decoding="async"></div>
            <div>
                <span class="eye lt" data-r="up">Why Radiant Healthcare</span>
                <h2 class="h2" data-r="up" style="--d:.08s">Experience That Translates Into <em>Measurable Healthcare Improvement</em></h2>
                <p class="lead" data-r="up" style="--d:.16s">Our consulting approach combines healthcare leadership experience, clinical quality expertise and international healthcare standards to help organizations move beyond compliance toward sustainable performance.</p>
                <div class="wf">
                    <div class="wfi" data-r="up"><span class="wi"><svg class="ico"><use href="#rx-users"/></svg></span><b>Healthcare Leadership Experience</b></div>
                    <div class="wfi" data-r="up" style="--d:.1s"><span class="wi"><svg class="ico"><use href="#rx-award"/></svg></span><b>Accreditation &amp; Quality Expertise</b></div>
                    <div class="wfi" data-r="up" style="--d:.2s"><span class="wi"><svg class="ico"><use href="#rx-chart"/></svg></span><b>Evidence-Based Improvement</b></div>
                    <div class="wfi" data-r="up" style="--d:.3s"><span class="wi"><svg class="ico"><use href="#rx-heart"/></svg></span><b>Sustainable Clinical Governance</b></div>
                </div>
            </div>
        </div>
    </section>

    <!-- LEADERSHIP -->
    <section class="sec" id="rhx-leader">
        <div class="wrap ld">
            <div>
                <span class="eye" data-r="up">Meet Our Leadership</span>
                <h2 class="h2" data-r="up" style="--d:.08s">Healthcare Leadership With a <em>Global Perspective</em></h2>
                <div class="ld-name" data-r="left" style="--d:.16s"><b>Dr. Ashraf Khan, MD, MPH, MBA</b><em>Executive Leadership. Physician, Healthcare Epidemiologist</em></div>
                <p class="big" data-r="up">Physician, healthcare epidemiologist and healthcare executive with over 25 years of experience in clinical quality, patient safety, infection prevention, preventive medicine and healthcare transformation.</p>
                <p data-r="up" style="--d:.08s">As CEO of Radiant Healthcare Consultancy Group, Dr. Ashraf Khan focuses on helping healthcare organizations strengthen clinical governance, improve patient outcomes and develop sustainable high-reliability systems.</p>
                <div class="creds" data-r="up" style="--d:.12s;margin:8px 0 30px"><span>MD</span><span>MPH</span><span>MBA</span></div>
                <a class="btn" href="/about-us/#ab-leader" data-r="up">Learn More About Our Leadership <svg class="ico"><use href="#rx-arrow"/></svg></a>
            </div>
            <div class="ld-ph" data-r="zoom" id="rhx-ldph">
                <div class="ld-fr"></div>
                <div class="ld-im"><img src="{{RHX_UPLOADS}}2026/11/a4ac0c6fb8cc361e14aec0b8831329b6.png" alt="Dr. Ashraf Khan" loading="lazy" decoding="async"></div>
                <div class="ld-tag"><b>Dr. Ashraf Khan, MD, MPH, MBA</b>Founder &amp; CEO</div>
            </div>
        </div>
        <div class="wrap ld-ev">
            <figure class="ld-evi ph-c" data-r="up" style="--bgi:url({{RHX_UPLOADS}}2026/12/5-enhance.png)"><img src="{{RHX_UPLOADS}}2026/12/5-enhance.png" alt="Dr. Ashraf Khan presenting at an international healthcare conference" loading="lazy"></figure>
            <div class="ld-evt">
                <span class="eye" data-r="up">Global Perspective</span>
                <h3 class="h3" data-r="up" style="--d:.08s">Sharing Knowledge With <em>International Audiences</em></h3>
                <p data-r="up" style="--d:.16s">From conference stages to bedside huddles, Dr. Khan shares practical experience in clinical quality, patient safety and infection prevention with healthcare leaders and clinical teams in the United States and abroad.</p>
                <a class="lnk" href="/about-us/" data-r="up" style="--d:.24s">About Radiant <svg class="ico"><use href="#rx-arrow"/></svg></a>
            </div>
        </div>
    </section>

    <!-- ADVISORY FACULTY -->
    <section class="sec fac" id="rhx-faculty">
        <div class="wrap">
            <div style="max-width:780px"><span class="eye" data-r="up">Advisory Faculty</span>
                <h2 class="h2" data-r="up" style="--d:.08s">International Clinical &amp; Accreditation <em>Advisory Faculty</em></h2>
                <p class="lead" data-r="up" style="--d:.16s">Our advisory faculty brings specialist expertise across clinical quality, accreditation and healthcare operations, organized by specialty.</p>
            </div>
            <div class="fac-g">
                <div class="fbox" data-r="up">
                    <h3 class="h3">By specialty</h3>
                    <p class="sub">Hover a specialty to highlight it</p>
                    <ul class="chips" data-chips>
                        <li>Accreditation and clinical governance</li>
                        <li>Infection prevention and epidemiology</li>
                        <li>Nursing quality</li>
                        <li>CSSD and operating-room management</li>
                        <li>Medication management and antimicrobial stewardship</li>
                        <li>Laboratory management, CAP and ISO 15189</li>
                        <li>Supply chain</li>
                        <li>Aesthetic medicine and plastic-surgery safety</li>
                        <li>Medical tourism</li>
                        <li>Healthcare leadership</li>
                    </ul>
                </div>
                <div class="fbox" data-r="up" style="--d:.12s">
                    <h3 class="h3">Faculty expertise</h3>
                    <p class="sub">Specialist areas and the countries our faculty represent</p>
                    <div class="flt" role="group" aria-label="Filter by country">
                        <button type="button" class="fb on" data-c="all">All</button><button type="button" class="fb" data-c="USA">USA</button><button type="button" class="fb" data-c="Australia">Australia</button><button type="button" class="fb" data-c="Philippines">Philippines</button>
                        <button type="button" class="fb" data-c="Saudi Arabia">Saudi Arabia</button><button type="button" class="fb" data-c="UAE">UAE</button>
                    </div>
                    <ul class="fx">
                        <li data-c="USA"><span>Accreditation / Quality / Infection Prevention</span><i>USA</i></li>
                        <li data-c="Australia"><span>CSSD / Operating Room Management</span><i>Australia</i></li>
                        <li data-c="USA"><span>Supply Chain / Quality</span><i>USA</i></li>
                        <li data-c="Philippines|USA"><span>Medication Management / Pharmacy</span><i>Philippines · USA</i></li>
                        <li data-c="Saudi Arabia|USA"><span>Nursing / Clinical Operations</span><i>Saudi Arabia · USA</i></li>
                        <li data-c="UAE|USA"><span>Laboratory Quality / ISO 15189</span><i>UAE · USA</i></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- APPROACH -->
    <section class="sec" id="rhx-approach">
        <div class="wrap">
            <div class="ap-hd"><span class="eye" data-r="up">Our Approach</span>
                <h2 class="h2" data-r="up" style="--d:.08s">Building Healthcare Systems That Deliver <em>Sustainable Results</em></h2>
            </div>
            <div class="ap" id="rhx-ap">
                <div class="ap-line">
                    <div class="ap-fill"></div>
                </div>
                <div class="ap-s">
                    <div class="ap-dot">01</div>
                    <h3 class="h3">Assess</h3>
                    <p>Evaluate current clinical systems, operational processes and accreditation readiness.</p>
                </div>
                <div class="ap-s">
                    <div class="ap-dot">02</div>
                    <h3 class="h3">Strategize</h3>
                    <p>Develop practical improvement plans aligned with organizational goals.</p>
                </div>
                <div class="ap-s">
                    <div class="ap-dot">03</div>
                    <h3 class="h3">Implement</h3>
                    <p>Support clinical teams in implementing quality, governance and patient safety initiatives.</p>
                </div>
                <div class="ap-s">
                    <div class="ap-dot">04</div>
                    <h3 class="h3">Measure</h3>
                    <p>Monitor performance through relevant indicators, audits and measurable outcomes.</p>
                </div>
                <div class="ap-s">
                    <div class="ap-dot">05</div>
                    <h3 class="h3">Sustain</h3>
                    <p>Strengthen organizational capabilities and embed continuous improvement.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- GLOBAL MARKETS -->
    <section class="sec gm on-dk">
        <div class="wrap">
            <div class="gm-hd">
                <div><span class="eye lt" data-r="up">International Reach</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">Supporting Healthcare Excellence <em>Across Global Markets</em></h2>
                </div>
            </div>
            <div class="gm-g">
                <div class="gmc" data-r="up"><span class="no">01</span><span class="pin"><svg class="ico"><use href="#rx-pin"/></svg></span>
                    <h3 class="h3">United States</h3>
                    <p>Supporting healthcare organizations with clinical quality, patient safety, operational performance and relevant accreditation readiness.</p>
                </div>
                <div class="gmc" data-r="up" style="--d:.12s"><span class="no">02</span><span class="pin"><svg class="ico"><use href="#rx-pin"/></svg></span>
                    <h3 class="h3">GCC Countries</h3>
                    <p>Helping healthcare institutions strengthen clinical governance, international accreditation readiness and healthcare development.</p>
                </div>
                <div class="gmc" data-r="up" style="--d:.24s"><span class="no">03</span><span class="pin"><svg class="ico"><use href="#rx-pin"/></svg></span>
                    <h3 class="h3">Southeast Asia</h3>
                    <p>Supporting healthcare capacity building, international standards and medical tourism readiness.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- BLOGS -->
    <section class="sec" id="rhx-blogs">
        <div class="wrap">
            <div class="bl-hd">
                <div style="max-width:760px"><span class="eye" data-r="up">Dr. Ashraf Khan – Blogs</span>
                    <h2 class="h2" data-r="up" style="--d:.08s">Perspectives on Healthcare Quality, Safety &amp; <em>Transformation</em></h2>
                    <p class="lead" data-r="up" style="--d:.16s">Articles by Dr. Ashraf Khan, MD, MPH, MBA, on accreditation, clinical quality, patient safety and international healthcare development.</p>
                </div>
                <a class="btn ol" href="/blogs/" data-r="up">View All Blogs <svg class="ico"><use href="#rx-arrow"/></svg></a></div>
            {{RHX_BLOGS}}
        </div>
    </section>

    <!-- CTA + FORM -->
    <section class="sec cta on-dk" id="rhx-cta">
        <div class="wrap cta-g">
            <div>
                <span class="eye lt" data-r="up">Schedule a Consultation</span>
                <h2 class="h2" data-r="up" style="--d:.08s">Ready to Advance the <em>Quality</em> of Your Healthcare Organization?</h2>
                <p class="lead" data-r="up" style="--d:.16s">Connect with Radiant Healthcare Consultancy Group to discuss your accreditation readiness, clinical quality, patient safety and healthcare transformation goals.</p>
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
                    <label class="ff w sel"><select name="interest"><option value="" selected disabled>Select a service area</option><option>JCI Accreditation &amp; Readiness</option><option>Clinical Quality Improvement</option><option>Healthcare Epidemiology &amp; Infection Prevention</option><option>Patient Safety &amp; Clinical Governance</option><option>Hospital Commissioning &amp; Operations</option><option>Medical Tourism &amp; International Healthcare</option><option>Healthcare Capacity Building</option><option>Aesthetic Medicine &amp; Plastic Surgery</option><option>Webinars &amp; Seminars</option><option>Occupational Medicine &amp; Employee Health</option><option>Other</option></select><span class="fl">Area of interest</span></label>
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
	function rhx_home_files() {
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
		$name = str_replace( '_', '-', RHX_HOME_TAG ) . '-' . substr( md5( rhx_home_css() . rhx_home_js() ), 0, 10 ); // changes when CSS/JS are edited
		$css  = $dir . '/' . $name . '.css';
		$js   = $dir . '/' . $name . '.js';
		if ( ! file_exists( $css ) || ! file_exists( $js ) ) {
			if ( ! wp_mkdir_p( $dir ) ) {
				return $res;
			}
			if ( false === @file_put_contents( $css, rhx_home_css() ) || false === @file_put_contents( $js, rhx_home_js() ) ) { // phpcs:ignore
				return $res;
			}
		}
		$res = array( $url . '/' . $name . '.css', $url . '/' . $name . '.js' );
		return $res;
	}

	function rhx_home_enqueue() {
		$f = rhx_home_files();
		if ( ! $f ) {
			return false;
		}
		wp_enqueue_style( 'rhx-manrope', 'https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap', array(), null );
		wp_enqueue_style( 'rhx_home', $f[0], array( 'rhx-manrope' ), null );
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
			if ( preg_match( '/\[' . RHX_HOME_TAG . '[\s\]\/]/', $hay ) ) {
				rhx_home_enqueue();
			}
		},
		20
	);

	/*
	 * Homepage blog section: latest WordPress posts (dynamic).
	 * EDIT HERE: how many posts to show (1 featured + 3 in "Latest articles" + 4 in "More from the blog").
	 * The featured post is the newest one, or a post marked "Stick to the top of the blog".
	 */
	if ( ! function_exists( 'radiant_homeblog_count' ) ) {
	function radiant_homeblog_count() {
		return 8;
	}
	}

	if ( ! function_exists( 'radiant_homeblog_mins' ) ) {
	function radiant_homeblog_mins( $p ) {
		return max( 1, (int) ceil( str_word_count( wp_strip_all_tags( strip_shortcodes( (string) $p->post_content ) ) ) / 220 ) );
	}
	}

	if ( ! function_exists( 'radiant_homeblog_cat' ) ) {
	function radiant_homeblog_cat( $p ) {
		foreach ( (array) get_the_category( $p->ID ) as $c ) {
			if ( 'uncategorized' !== $c->slug ) {
				return '<span class="lc">' . esc_html( $c->name ) . '</span>';
			}
		}
		return '<span class="lc">Article</span>';
	}
	}

	if ( ! function_exists( 'radiant_homeblog_mt' ) ) {
	function radiant_homeblog_mt( $p ) {
		return '<span class="mt"><time datetime="' . esc_attr( get_the_date( 'c', $p ) ) . '">' . esc_html( get_the_date( '', $p ) ) . '</time> · ' . radiant_homeblog_mins( $p ) . ' min read</span>';
	}
	}

	/** The post's own photo: its featured image, else the first image inside the post content. Returns array( 'id' => attachment ID or 0, 'url' => image URL ), or null when the post has no photo at all. */
	if ( ! function_exists( 'radiant_homeblog_pic' ) ) {
	function radiant_homeblog_pic( $post ) {
		static $cache = array();
		$post = get_post( $post );
		if ( ! $post ) {
			return null;
		}
		if ( array_key_exists( $post->ID, $cache ) ) {
			return $cache[ $post->ID ];
		}
		$r  = null;
		$id = (int) get_post_thumbnail_id( $post );
		if ( $id ) {
			$r = array( 'id' => $id, 'url' => (string) wp_get_attachment_image_url( $id, 'large' ) );
		} elseif ( preg_match( '/<img\b[^>]*>/i', (string) $post->post_content, $m ) ) {
			$tag = $m[0];
			$url = '';
			if ( preg_match( '/\bwp-image-(\d+)\b/', $tag, $k ) && wp_attachment_is_image( (int) $k[1] ) ) {
				$id = (int) $k[1];
			}
			if ( preg_match( '/\bsrc\s*=\s*(["\'])(.*?)\1/is', $tag, $s ) ) {
				$url = trim( html_entity_decode( $s[2], ENT_QUOTES ) );
			}
			if ( ! $id && '' !== $url && 0 !== strpos( $url, 'data:' ) ) {
				$id = (int) attachment_url_to_postid( preg_replace( '/-\d+x\d+(?=\.[a-z0-9]{3,4}$)/i', '', strtok( $url, '?' ) ) );
				if ( $id && ! wp_attachment_is_image( $id ) ) {
					$id = 0;
				}
			}
			if ( $id ) {
				$url = (string) wp_get_attachment_image_url( $id, 'large' );
			}
			if ( '' !== $url && 0 !== strpos( $url, 'data:' ) ) {
				$r = array( 'id' => $id, 'url' => $url );
			}
		}
		$cache[ $post->ID ] = $r;
		return $r;
	}
	}

	if ( ! function_exists( 'radiant_homeblog_img' ) ) {
	function radiant_homeblog_img( $p, $size, $sizes, $badge = '' ) {
		$pic = radiant_homeblog_pic( $p );
		$id  = $pic ? $pic['id'] : 0;
		$o   = '<span class="im">' . $badge;
		if ( $pic && ! $id ) { // photo from the post content that is not in the Media Library
			$o .= '<img src="' . esc_url( $pic['url'] ) . '" alt="' . esc_attr( html_entity_decode( wp_strip_all_tags( get_the_title( $p ) ), ENT_QUOTES ) ) . '" loading="lazy" decoding="async">';
		}
		if ( $id ) {
			$alt = trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) );
			$o  .= wp_get_attachment_image(
				$id,
				$size,
				false,
				array(
					'alt'      => '' !== $alt ? $alt : wp_strip_all_tags( get_the_title( $p ) ),
					'loading'  => 'lazy',
					'decoding' => 'async',
					'sizes'    => $sizes,
				)
			);
		}
		return $o . '</span>';
	}
	}

	if ( ! function_exists( 'radiant_homeblog_excerpt' ) ) {
	function radiant_homeblog_excerpt( $p, $n ) {
		$t = has_excerpt( $p ) ? $p->post_excerpt : strip_shortcodes( (string) $p->post_content );
		return wp_trim_words( trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( $t ) ) ), $n, '…' );
	}
	}

	/** The blog section's cards, built from the latest published posts. */
	if ( ! function_exists( 'radiant_homeblog_html' ) ) {
	function radiant_homeblog_html() {
		$posts = get_posts(
			array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'posts_per_page'      => radiant_homeblog_count(),
				'ignore_sticky_posts' => false,
				'suppress_filters'    => false,
			)
		);
		// get_posts() ignores sticky posts, so put a sticky post first by hand.
		$sticky = array_filter( array_map( 'intval', (array) get_option( 'sticky_posts' ) ) );
		if ( $sticky ) {
			$st = get_posts( array( 'post_type' => 'post', 'post_status' => 'publish', 'post__in' => $sticky, 'posts_per_page' => 1 ) );
			if ( $st ) {
				$posts = array_values( array_filter( $posts, function ( $x ) use ( $st ) { return $x->ID !== $st[0]->ID; } ) );
				array_unshift( $posts, $st[0] );
				$posts = array_slice( $posts, 0, radiant_homeblog_count() );
			}
		}
		if ( ! $posts ) {
			return '<p class="lead" data-r="up">New articles will appear here soon.</p>';
		}
		$f    = array_shift( $posts );
		$list = array_splice( $posts, 0, 3 );
		$grid = $posts;
		$o    = '<div class="bl-top"' . ( $list ? '' : ' style="grid-template-columns:1fr;max-width:760px"' ) . '>';
		$o   .= '<a class="feat" href="' . esc_url( get_permalink( $f ) ) . '" data-r="up">'
			. radiant_homeblog_img( $f, 'large', '(max-width: 960px) 100vw, 640px', '<span class="badge">Featured</span>' )
			. '<span class="tx">' . radiant_homeblog_cat( $f ) . radiant_homeblog_mt( $f )
			. '<h3 class="h3">' . esc_html( wp_strip_all_tags( get_the_title( $f ) ) ) . '</h3>'
			. '<p>' . esc_html( radiant_homeblog_excerpt( $f, 40 ) ) . '</p>'
			. '<span class="lnk">Read Article <svg class="ico"><use href="#rx-arrow"/></svg></span></span></a>';
		if ( $list ) {
			$o .= '<div class="bl-list" data-r="up" style="--d:.1s"><h3 class="bl-t">Latest articles</h3>';
			foreach ( $list as $p ) {
				$o .= '<a class="br" href="' . esc_url( get_permalink( $p ) ) . '">' . radiant_homeblog_img( $p, 'medium_large', '184px' )
					. '<span class="tx">' . radiant_homeblog_cat( $p ) . '<h3 class="h3">' . esc_html( wp_strip_all_tags( get_the_title( $p ) ) ) . '</h3>' . radiant_homeblog_mt( $p ) . '</span></a>';
			}
			$o .= '</div>';
		}
		$o .= '</div>';
		if ( $grid ) {
			$o .= '<h3 class="bl-t bl-t2" data-r="up">More from the blog</h3><div class="bl-grid">';
			foreach ( $grid as $i => $p ) {
				$o .= '<a class="bc" href="' . esc_url( get_permalink( $p ) ) . '" data-r="up" style="--d:' . number_format( $i * 0.08, 2 ) . 's">'
					. radiant_homeblog_img( $p, 'medium_large', '(max-width: 600px) 120px, (max-width: 960px) 50vw, 300px' )
					. '<span class="tx">' . radiant_homeblog_cat( $p ) . radiant_homeblog_mt( $p )
					. '<h3 class="h3">' . esc_html( wp_strip_all_tags( get_the_title( $p ) ) ) . '</h3>'
					. '<span class="lnk">Read Article <svg class="ico"><use href="#rx-arrow"/></svg></span></span></a>';
			}
			$o .= '</div>';
		}
		return $o;
	}
	}

	function rhx_home_render() {
		$out = '';
		if ( ! wp_style_is( 'rhx_home', 'done' ) ) {
			// CSS not in <head> (e.g. shortcode inside a template): print it inline so nothing flashes unstyled.
			$out .= '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&amp;display=swap">';
			$out .= '<style id="rhx_home-css">' . rhx_home_css() . '</style>';
		}
		$up     = wp_upload_dir();
		$tokens = array( '{{RHX_UPLOADS}}' => esc_url( trailingslashit( $up['baseurl'] ) ) );
		if ( function_exists( 'rhx_home_tokens' ) ) {
			$tokens = array_merge( $tokens, rhx_home_tokens() );
		}
		$tokens['{{RHX_BLOGS}}'] = radiant_homeblog_html();
		$out .= strtr( rhx_home_markup(), $tokens );
		// Hide scroll-reveal items straight away; show everything if the JS never runs.
		$out .= '<script>(function(){var R=document.getElementById("rhx");if(!R)return;R.classList.add("js");setTimeout(function(){if(!R.dataset.ready)R.classList.remove("js")},4000)})();</script>';
		$f = rhx_home_files();
		if ( $f ) {
			wp_enqueue_script( 'rhx_home', $f[1], array(), null, true );
		} else {
			$out .= '<script>' . rhx_home_js() . '</script>';
		}
		return $out;
	}

	add_action(
		'init',
		function () {
			add_shortcode( RHX_HOME_TAG, 'rhx_home_render' );
		}
	);

endif;
