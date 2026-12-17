<?php
/**
 * Radiant Healthcare: Single blog post design
 * Shortcode: [radiant_blog_post]
 *
 * Standalone snippet. Works on its own (no other Radiant file needed).
 * Use either way:
 *   - Code Snippets plugin: new snippet, paste everything below the "<?php" line, "Run snippet everywhere", Activate.
 *   - Or upload this file to wp-content/mu-plugins/ (it then loads automatically).
 *
 * Put [radiant_blog_post] in an Elementor "Shortcode" widget inside an Elementor Pro Theme Builder
 * SINGLE POST template (conditions: Posts > All). It shows the post being viewed: title, categories,
 * date, reading time, featured image, the content you write in the post editor, tags, author box,
 * share buttons, an automatic "On this page" list from the post's headings, previous/next links,
 * related articles and a consultation call to action.
 *
 * Header and footer come from [radiant_header] / [radiant_footer].
 * Speed: the CSS and JS are written once to wp-content/uploads/radiant-snippets/ and loaded as cached
 * files. If that folder is not writable, they are printed inline instead (still works).
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'radiant_blogpost_render' ) ) :

	define( 'RADIANT_BLOGPOST_TAG', 'radiant_blog_post' );

	/**
	 * EDIT HERE.
	 * blog_url: address of the blog listing used in the breadcrumb. Leave '' to use the "Posts page"
	 *           chosen in Settings > Reading (recommended: a page called Blogs at /blogs/).
	 * author_*: shown on every post. Leave author_name '' to use each post's WordPress author instead.
	 *           author_bio '' uses the "Biographical Info" from the author's WordPress profile, if filled.
	 */
	if ( ! function_exists( 'radiant_blogpost_config' ) ) {
	function radiant_blogpost_config() {
		return array(
			'blog_url'     => '',
			'author_name'  => 'Dr. Ashraf Khan',
			'author_creds' => 'MD, MPH, MBA',
			'author_role'  => 'Founder & CEO, Radiant Healthcare Consultancy Group',
			'author_bio'   => 'Physician and healthcare epidemiologist with more than 25 years of experience in executive healthcare leadership, clinical quality, patient safety and international accreditation.',
			'author_photo' => '',
			'about_url'    => '/about-us/',
			'linkedin'     => 'https://www.linkedin.com/company/radiant-healthcare-consultancy-group/',
			'whatsapp'     => '+1 (609) 787-6450',
			'cta_url'      => '/contact-us/',
			'services_url' => '/#rhx-services',
			'related'      => 3,
		);
	}
	}

	/** Minified CSS. */
	if ( ! function_exists( 'radiant_blogpost_css' ) ) {
	function radiant_blogpost_css() {
		return <<<'RHX_CSS'
.rhx,.rhx *,.rhx *:before,.rhx *:after{box-sizing:border-box}.rhx{--nv: #142B4A;--dk: #0B1D33;--tl: #247C87;--td: #1B6169;--tlt: #6FC3CC;--gr: #F4F6F8;--tx: #374151;--ln: #E3E8ED;font-family:Manrope,Inter,DM Sans,sans-serif;color:var(--tx);line-height:1.65;font-size:16px;background:#fff;max-width:1600px;margin:0 auto;overflow-x:clip;-webkit-font-smoothing:antialiased}.rhx h1,.rhx h2,.rhx h3,.rhx h4,.rhx p,.rhx ul,.rhx li,.rhx figure{margin:0;padding:0;font-family:inherit}.rhx ul{list-style:none}.rhx a,.rhx a:hover,.rhx a:focus,.rhx a:visited{color:inherit;text-decoration:none}.rhx img{display:block;max-width:100%;border:0;border-radius:0;box-shadow:none}.rhx button:focus-visible,.rhx a:focus-visible{outline:2px solid var(--tl);outline-offset:3px}.rhx svg{display:block;flex:none}.rhx .ico{width:22px;height:22px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}.rhx .wrap{max-width:1240px;margin:0 auto;padding:0 clamp(20px,4vw,48px)}.rhx .sec{padding:clamp(72px,9vw,120px) 0;position:relative}.rhx .eye{display:inline-flex;align-items:center;gap:10px;font-size:12px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:var(--tl);margin-bottom:18px}.rhx .eye:before{content:"";width:28px;height:2px;background:currentColor;border-radius:2px}.rhx .eye.lt{color:var(--tlt)}.rhx .h2{font-size:clamp(30px,3.8vw,48px);line-height:1.1;font-weight:800;color:var(--nv);letter-spacing:-.025em;margin:0 0 18px}.rhx .h2 em{font-style:normal;color:var(--tl)}.rhx .on-dk .h2{color:#fff}.rhx .on-dk .h2 em{color:var(--tlt)}.rhx .h3{font-size:21px;line-height:1.3;font-weight:800;color:var(--nv);margin:0 0 10px;letter-spacing:-.01em}.rhx .lead{font-size:17px;line-height:1.7;max-width:640px}.rhx .btn{position:relative;display:inline-flex;align-items:center;gap:12px;padding:16px 30px;border-radius:999px;background:var(--tl);color:#fff;font-weight:700;font-size:15px;line-height:1.2;overflow:hidden;isolation:isolate;transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s}.rhx .btn:before{content:"";position:absolute;inset:0;background:var(--td);transform:scaleX(0);transform-origin:right;transition:transform .45s cubic-bezier(.7,0,.2,1);z-index:-1}.rhx .btn:hover{color:#fff;transform:translateY(-2px);box-shadow:0 14px 30px -12px #247c8799}.rhx .btn:hover:before{transform:scaleX(1);transform-origin:left}.rhx .btn .ico{width:18px;height:18px;transition:transform .35s}.rhx .btn:hover .ico{transform:translate(4px)}.rhx .btn.gh{background:transparent;box-shadow:inset 0 0 0 1.5px #ffffff73}.rhx .btn.gh:before{background:#fff}.rhx .btn.gh:hover{color:var(--nv);box-shadow:inset 0 0 0 1.5px #fff}.rhx .btn.ol{background:transparent;color:var(--nv);box-shadow:inset 0 0 0 1.5px #c9d5dd}.rhx .btn.ol:before{background:var(--nv)}.rhx .btn.ol:hover{color:#fff;box-shadow:inset 0 0 0 1.5px var(--nv)}.rhx .lnk{display:inline-flex;align-items:center;gap:8px;font-weight:700;font-size:15px;color:var(--tl)}.rhx .lnk .ico{width:17px;height:17px;transition:transform .3s}.rhx .lnk:hover{color:var(--td)}.rhx .lnk:hover .ico{transform:translate(5px)}.rhx.js [data-r]{opacity:0;transition:opacity .9s cubic-bezier(.2,.7,.2,1),transform .9s cubic-bezier(.2,.7,.2,1),clip-path 1.1s cubic-bezier(.7,0,.2,1);transition-delay:var(--d, 0s)}.rhx.js [data-r=up]{transform:translateY(36px)}.rhx.js [data-r=left]{transform:translate(-40px)}.rhx.js [data-r=right]{transform:translate(40px)}.rhx.js [data-r=zoom]{transform:scale(.94)}.rhx.js [data-r=mask]{opacity:1;clip-path:inset(0 100% 0 0 round 24px)}.rhx.js [data-r=maskup]{opacity:1;clip-path:inset(100% 0 0 0 round 24px)}.rhx.js [data-r].in{opacity:1;transform:none}.rhx.js [data-r^=mask].in{clip-path:inset(0 0 0 0 round 24px)}.rhx .tag{display:inline-flex;align-items:center;gap:10px;padding:8px 16px 8px 10px;border-radius:999px;background:#ffffff12;border:1px solid rgba(255,255,255,.14);font-size:12px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:#fff;margin-bottom:24px;justify-self:start}.rhx .tag i{width:8px;height:8px;border-radius:50%;background:var(--tlt);box-shadow:0 0 #6fc3cc99;animation:rhxPulse 2.2s infinite}.rhx .ht{font-size:clamp(36px,4.6vw,62px);line-height:1.05;font-weight:800;color:#fff;letter-spacing:-.03em;margin:0 0 22px}.rhx .ht em{font-style:normal;color:var(--tlt)}.rhx .hp{font-size:clamp(16px,1.3vw,18px);line-height:1.7;max-width:520px;margin:0 0 32px}.rhx .hbtns{display:flex;flex-wrap:wrap;gap:14px}.rhx .ticks{display:flex;flex-wrap:wrap;gap:10px 22px;margin-top:30px;font-size:14px;font-weight:600;color:#e2eaf1}.rhx .ticks span{display:inline-flex;align-items:center;gap:8px}.rhx .ticks .ico{width:16px;height:16px;color:var(--tlt);stroke-width:2.4}@media(max-width:600px){.rhx .ht{font-size:34px}}@media(max-width:600px){.rhx .hbtns .btn{flex:1 1 100%;justify-content:center}}@media(prefers-reduced-motion:reduce){.rhx *,.rhx *:before,.rhx *:after{animation:none!important;transition-duration:.01s!important;transition-delay:0s!important}}@media(prefers-reduced-motion:reduce){.rhx.js [data-r]{opacity:1;transform:none;clip-path:none}}@media(prefers-reduced-motion:reduce){.rhx.js .words .w{color:var(--nv)}}@media(prefers-reduced-motion:reduce){.rhx.js .chips li{opacity:1;transform:none}}.rhx .sp-hero{position:relative;background:var(--dk);color:#c3d0dc;padding:clamp(40px,5vw,64px) 0 clamp(64px,8vw,110px);overflow:hidden}.rhx .sp-hero:before{content:"";position:absolute;inset:-40px;background-image:radial-gradient(rgba(111,195,204,.22) 1px,transparent 1.4px);background-size:26px 26px;animation:rhxDrift 30s linear infinite;-webkit-mask-image:linear-gradient(115deg,#000,transparent 55%);mask-image:linear-gradient(115deg,#000,transparent 55%)}.rhx .sp-crumb{position:relative;display:flex;flex-wrap:wrap;align-items:center;gap:10px;font-size:13.5px;font-weight:600;color:#8fa3b7;margin-bottom:clamp(28px,4vw,48px)}.rhx .sp-crumb a:hover{color:var(--tlt)}.rhx .sp-crumb .ico{width:14px;height:14px;opacity:.6}.rhx .sp-crumb span[aria-current]{color:#fff}.rhx .sp-hero-g{position:relative;display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.02fr);gap:clamp(36px,5vw,80px);align-items:center}.rhx .sp-hero .ht{font-size:clamp(36px,4.4vw,58px)}@media(max-width:600px){.rhx .sp-hero .ht{font-size:34px}}.rhx .bl-hd{display:flex;justify-content:space-between;align-items:flex-end;gap:30px;flex-wrap:wrap;margin-bottom:44px}.rhx .bl-top{display:grid;grid-template-columns:minmax(0,1.08fr) minmax(0,1fr);gap:clamp(24px,3vw,40px);margin-bottom:clamp(48px,6vw,72px);align-items:start}.rhx .feat{display:flex;flex-direction:column;border-radius:24px;overflow:hidden;background:var(--gr);transition:box-shadow .4s,transform .45s cubic-bezier(.2,.7,.2,1)}.rhx .feat:hover{box-shadow:0 34px 70px -44px #0b1d338c;transform:translateY(-4px)}.rhx .feat .im{position:relative;aspect-ratio:16/9;overflow:hidden;background:#e9eef2}.rhx .feat .im img{width:100%;height:100%;object-fit:cover}.rhx .feat .tx{padding:clamp(24px,2.6vw,34px);display:flex;flex-direction:column}.rhx .feat .h3{font-size:clamp(21px,1.9vw,25px);line-height:1.25;margin:12px 0}.rhx .feat p{margin:0 0 20px;font-size:15.5px}.rhx .lc{display:inline-block;font-size:12px;font-weight:800;letter-spacing:.1em;text-transform:uppercase;color:var(--tl)}.rhx .mt{display:block;font-size:13px;font-weight:600;color:#7a8796;margin-top:6px}.rhx .badge{position:absolute;left:16px;bottom:16px;background:#fff;color:var(--nv);font-size:12px;font-weight:800;padding:7px 14px;border-radius:999px;letter-spacing:.06em;z-index:2;box-shadow:0 6px 16px -8px #0b1d3380}.rhx .bl-t{font-size:13px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:var(--nv);padding-bottom:14px;border-bottom:2px solid var(--nv);margin:0 0 4px}.rhx .bl-t2{margin-bottom:26px;border-bottom:1px solid var(--ln);position:relative}.rhx .bl-t2:after{content:"";position:absolute;left:0;bottom:-1px;width:64px;height:2px;background:var(--tl)}.rhx .br{display:grid;grid-template-columns:clamp(132px,14vw,184px) minmax(0,1fr);gap:20px;align-items:center;padding:20px 0;border-bottom:1px solid var(--ln)}.rhx .br:last-child{border-bottom:0}.rhx .br .im{aspect-ratio:16/9;border-radius:12px;overflow:hidden;background:var(--gr)}.rhx .br .im img,.rhx .bc .im img{width:100%;height:100%;object-fit:cover;transition:opacity .3s}.rhx .br .h3,.rhx .bc .h3{font-size:16.5px;line-height:1.38;margin:6px 0 0;transition:color .3s}.rhx .br:hover .h3,.rhx .bc:hover .h3{color:var(--tl)}.rhx .br:hover .im img,.rhx .bc:hover .im img{opacity:.88}.rhx .bl-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:22px}.rhx .bc{border-radius:18px;background:#fff;border:1px solid var(--ln);overflow:hidden;display:flex;flex-direction:column;transition:transform .45s cubic-bezier(.2,.7,.2,1),box-shadow .45s,border-color .4s}.rhx .bc:hover{transform:translateY(-5px);box-shadow:0 26px 46px -32px #0b1d338c;border-color:transparent}.rhx .bc .im{aspect-ratio:16/9;overflow:hidden;background:var(--gr)}.rhx .bc .tx{padding:18px 18px 20px;display:flex;flex-direction:column;flex:1}.rhx .bc .mt{margin:4px 0 0}.rhx .bc .h3{margin:10px 0 16px}.rhx .bc .lnk{margin-top:auto;font-size:14px}@media(max-width:960px){.rhx .bl-top{grid-template-columns:1fr}}@media(max-width:960px){.rhx .bl-grid{grid-template-columns:1fr 1fr}}@media(max-width:600px){.rhx .bl-grid{grid-template-columns:1fr;gap:0}}@media(max-width:600px){.rhx .bc{display:grid;grid-template-columns:120px minmax(0,1fr);gap:16px;align-items:center;border:0;border-bottom:1px solid var(--ln);border-radius:0;padding:16px 0;background:none}}@media(max-width:600px){.rhx .bc:hover{transform:none;box-shadow:none}}@media(max-width:600px){.rhx .bc .im{border-radius:10px}}@media(max-width:600px){.rhx .bc .tx{padding:0}}@media(max-width:600px){.rhx .bc .h3,.rhx .br .h3{font-size:15px;margin:4px 0 0}}@media(max-width:600px){.rhx .bc .lnk{display:none}}@media(max-width:600px){.rhx .br{grid-template-columns:120px minmax(0,1fr);gap:16px;padding:16px 0}}@media(max-width:600px){.rhx .br .im{border-radius:10px}}@media(max-width:600px){.rhx .lc{font-size:11px}}.rhx .feat .im,.rhx .br .im,.rhx .bc .im{position:relative;isolation:isolate;aspect-ratio:16/9;overflow:hidden;background:#eef2f5}.rhx .feat .im:before,.rhx .br .im:before,.rhx .bc .im:before{content:"";position:absolute;inset:-24px;background:var(--bgi, none) center/cover no-repeat;filter:blur(18px) saturate(1.1);opacity:.55;z-index:-1}.rhx .feat .im img,.rhx .br .im img,.rhx .bc .im img{position:relative;width:100%;height:100%;object-fit:contain;object-position:center;transform:none}@keyframes rhxFill{to{transform:scaleX(1)}}@keyframes rhxMq{to{transform:translate(-50%)}}@keyframes rhxBob{0%,to{transform:translateY(0)}50%{transform:translateY(-10px)}}@keyframes rhxSpin{to{transform:rotate(360deg)}}@keyframes rhxPulse{0%{box-shadow:0 0 #6fc3cc99}80%,to{box-shadow:0 0 0 10px #6fc3cc00}}@keyframes rhxRing{0%{transform:scale(1);opacity:.9}to{transform:scale(1.9);opacity:0}}@keyframes rhxDrift{to{transform:translate(26px,26px)}}@keyframes spIn{0%{opacity:0;transform:translateY(8px)}to{opacity:1;transform:none}}.rhx .rb-hero .hp{max-width:560px}.rhx .rb-hero .ht{font-size:clamp(34px,4.2vw,56px)}.rhx .rb-hero .sp-hero-g{align-items:end}.rhx form.rb-s{position:relative;display:flex;align-items:center;max-width:480px;background:#ffffff0f;border:1px solid rgba(255,255,255,.16);border-radius:999px;padding:6px 6px 6px 22px;transition:border-color .3s,background .3s}.rhx form.rb-s:focus-within{border-color:var(--tlt);background:#ffffff17}.rhx form.rb-s input[type=search]{flex:1;min-width:0;background:none;border:0;outline:0;box-shadow:none;color:#fff;font:600 15px/1.4 inherit;font-family:inherit;padding:10px 0;margin:0;-webkit-appearance:none;appearance:none}.rhx form.rb-s input[type=search]::placeholder{color:#8fa3b7;opacity:1}.rhx form.rb-s input[type=search]::-webkit-search-cancel-button{display:none}.rhx form.rb-s button{flex:none;display:grid;place-items:center;width:46px;height:46px;border-radius:50%;background:var(--tl);color:#fff;border:0;padding:0;cursor:pointer;transition:background .3s,transform .3s}.rhx form.rb-s button:hover,.rhx form.rb-s button:focus{background:var(--td);color:#fff;transform:scale(1.05)}.rhx form.rb-s button .ico{width:19px;height:19px}.rhx .rb-tp{position:relative;background:#ffffff0a;border:1px solid rgba(255,255,255,.12);border-radius:24px;padding:26px 26px 18px;backdrop-filter:blur(6px)}.rhx .rb-tp b.t{display:block;font-size:12px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:var(--tlt);margin-bottom:10px}.rhx .rb-tp ul{display:grid;grid-template-columns:1fr 1fr;gap:0 22px}.rhx .rb-tp li a{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px 0;border-bottom:1px solid rgba(255,255,255,.08);color:#dbe5ee;font-size:14.5px;font-weight:600;transition:color .3s,padding .3s}.rhx .rb-tp li a em{font-style:normal;flex:none;min-width:30px;text-align:center;font-size:12px;font-weight:800;color:#8fa3b7;background:#ffffff0d;border-radius:999px;padding:3px 9px;transition:background .3s,color .3s}.rhx .rb-tp li a:hover{color:#fff;padding-left:6px}.rhx .rb-tp li a:hover em,.rhx .rb-tp li a.cur em{background:var(--tl);color:#fff}.rhx .rb-tp li a.cur{color:#fff}.rhx .rb-hd{display:flex;justify-content:space-between;align-items:flex-end;gap:20px;flex-wrap:wrap;margin-bottom:34px}.rhx .rb-hd .h2{margin:0}.rhx .rb-hd .cnt{font-size:14px;font-weight:600;color:#7a8796}.rhx .rb-im{position:relative;isolation:isolate;overflow:hidden;background:#eef2f5}.rhx .rb-im:before{content:"";position:absolute;inset:-24px;background:var(--bgi,none) center/cover no-repeat;filter:blur(18px) saturate(1.1);opacity:.55;z-index:-1}.rhx .rb-im img{position:relative;width:100%;height:100%;object-fit:contain;object-position:center;transition:transform .8s cubic-bezier(.2,.7,.2,1)}.rhx .rb-im.ph{background:linear-gradient(135deg,var(--nv),var(--dk));display:grid;place-items:center;color:var(--tlt)}.rhx .rb-im.ph:before{display:none}.rhx .rb-im.ph .ico{width:44px;height:44px;opacity:.55;stroke-width:1.4}.rhx a.rb-ft{display:grid;grid-template-columns:minmax(0,1.15fr) minmax(0,1fr);border-radius:28px;overflow:hidden;background:var(--gr);margin-bottom:clamp(36px,4vw,52px);transition:box-shadow .45s,transform .45s cubic-bezier(.2,.7,.2,1)}.rhx a.rb-ft:hover{box-shadow:0 40px 80px -50px #0b1d33a6;transform:translateY(-4px)}.rhx a.rb-ft .rb-im{min-height:340px;aspect-ratio:16/10}.rhx a.rb-ft:hover .rb-im img{transform:scale(1.03)}.rhx a.rb-ft .tx{padding:clamp(28px,3.4vw,52px);display:flex;flex-direction:column;justify-content:center}.rhx a.rb-ft .h3{font-size:clamp(24px,2.3vw,32px);line-height:1.2;letter-spacing:-.02em;margin:14px 0;transition:color .3s}.rhx a.rb-ft:hover .h3{color:var(--tl)}.rhx a.rb-ft p{font-size:16px;margin:0 0 22px;color:#4b5563}.rhx .rb-ft .badge{left:20px;top:20px;bottom:auto}.rhx .rb-meta{display:flex;flex-wrap:wrap;align-items:center;gap:6px 16px;font-size:13px;font-weight:600;color:#7a8796}.rhx .rb-meta span{display:inline-flex;align-items:center;gap:6px}.rhx .rb-meta .ico{width:15px;height:15px;color:var(--tl)}.rhx a.rb-ft .rb-meta{margin-bottom:24px}.rhx .rb-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:clamp(20px,2.2vw,30px)}.rhx a.rb-c{display:flex;flex-direction:column;border-radius:22px;background:#fff;border:1px solid var(--ln);overflow:hidden;transition:transform .45s cubic-bezier(.2,.7,.2,1),box-shadow .45s,border-color .4s}.rhx a.rb-c:hover{transform:translateY(-6px);box-shadow:0 30px 54px -34px #0b1d338c;border-color:transparent}.rhx a.rb-c .rb-im{aspect-ratio:16/10}.rhx a.rb-c:hover .rb-im img{transform:scale(1.04)}.rhx a.rb-c .tx{display:flex;flex-direction:column;flex:1;padding:22px 24px 24px}.rhx a.rb-c .top{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap}.rhx a.rb-c .top .mt{margin:0}.rhx a.rb-c .h3{font-size:19px;line-height:1.32;margin:12px 0 10px;transition:color .3s;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden}.rhx a.rb-c:hover .h3{color:var(--tl)}.rhx a.rb-c p{font-size:14.5px;line-height:1.65;color:#5b6573;margin:0 0 18px;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden}.rhx a.rb-c .ft{margin-top:auto;display:flex;align-items:center;justify-content:space-between;gap:12px;padding-top:16px;border-top:1px solid var(--ln)}.rhx a.rb-c .ft .rb-meta{font-size:12.5px}.rhx a.rb-c .go{display:grid;place-items:center;width:38px;height:38px;border-radius:50%;background:#eaf3f4;color:var(--tl);transition:background .3s,color .3s,transform .3s}.rhx a.rb-c .go .ico{width:17px;height:17px}.rhx a.rb-c:hover .go{background:var(--tl);color:#fff;transform:rotate(-45deg)}.rhx .rb-grid>a.rb-c:last-child:nth-child(3n+1){grid-column:1/-1;display:grid;grid-template-columns:minmax(0,1.15fr) minmax(0,1fr)}.rhx .rb-grid>a.rb-c:last-child:nth-child(3n+1) .rb-im{aspect-ratio:auto;min-height:260px}.rhx .rb-grid>a.rb-c:last-child:nth-child(3n+1) .tx{padding:clamp(24px,3vw,40px);justify-content:center}.rhx .rb-grid>a.rb-c:last-child:nth-child(3n+1) .h3{font-size:clamp(20px,1.9vw,26px)}.rhx .rb-pg{display:flex;justify-content:center;flex-wrap:wrap;gap:8px;margin-top:clamp(40px,5vw,64px)}.rhx .rb-pg .page-numbers{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-width:48px;height:48px;padding:0 16px;border-radius:999px;border:1px solid var(--ln);font-weight:700;font-size:15px;color:var(--nv);background:#fff;transition:background .3s,color .3s,border-color .3s}.rhx .rb-pg a.page-numbers:hover{border-color:var(--tl);color:var(--tl)}.rhx .rb-pg .page-numbers.current{background:var(--nv);border-color:var(--nv);color:#fff}.rhx .rb-pg .page-numbers.dots{border:0;min-width:24px;padding:0}.rhx .rb-pg .page-numbers .ico{width:17px;height:17px}.rhx .rb-empty{text-align:center;max-width:560px;margin:0 auto;padding:40px 0}.rhx .rb-empty .pi{display:grid;place-items:center;width:72px;height:72px;border-radius:22px;background:#eaf3f4;color:var(--tl);margin:0 auto 22px}.rhx .rb-empty .pi .ico{width:30px;height:30px}.rhx .rb-empty p{margin:0 0 26px}.rhx .rb-cta{padding:0 0 clamp(72px,9vw,120px)}.rhx .rb-cta-in{position:relative;overflow:hidden;border-radius:32px;background:var(--dk);color:#c3d0dc;padding:clamp(36px,5vw,72px);display:grid;grid-template-columns:minmax(0,1fr) auto;gap:30px 60px;align-items:center}.rhx .rb-cta-in:before{content:"";position:absolute;inset:0;background-image:radial-gradient(rgba(111,195,204,.2) 1px,transparent 1.4px);background-size:24px 24px;-webkit-mask-image:linear-gradient(100deg,transparent 35%,#000);mask-image:linear-gradient(100deg,transparent 35%,#000)}.rhx .rb-cta-in:after{content:"";position:absolute;right:-120px;top:-160px;width:420px;height:420px;border-radius:50%;background:radial-gradient(circle,#247c8759,transparent 70%)}.rhx .rb-cta-in>*{position:relative;z-index:1}.rhx .rb-cta-in .h2{color:#fff;margin-bottom:14px;font-size:clamp(28px,3vw,42px)}.rhx .rb-cta-in .h2 em{color:var(--tlt)}.rhx .rb-cta-in p{margin:0;max-width:560px}.rhx .rb-cta-in .hbtns{justify-content:flex-end}.rhx .rp-prog{position:fixed;left:0;right:0;top:0;height:3px;z-index:9990;pointer-events:none}.rhx .rp-prog i{display:block;height:100%;width:100%;background:linear-gradient(90deg,var(--tl),var(--tlt));transform:scaleX(0);transform-origin:left;will-change:transform}.rhx .rp-hero{padding-bottom:clamp(150px,16vw,230px)}.rhx .rp-hd{position:relative;max-width:920px}.rhx .rp-cats{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:22px}.rhx .rp-cats a{display:inline-flex;align-items:center;gap:8px;padding:7px 14px;border-radius:999px;background:#ffffff12;border:1px solid rgba(255,255,255,.14);font-size:12px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:#fff;transition:background .3s,border-color .3s}.rhx .rp-cats a:first-child:before{content:"";width:7px;height:7px;border-radius:50%;background:var(--tlt)}.rhx .rp-cats a:hover{background:var(--tl);border-color:var(--tl);color:#fff}.rhx .rp-hero .ht{font-size:clamp(32px,4vw,54px);line-height:1.1;margin-bottom:20px}.rhx .rp-hero .hp{max-width:760px;margin-bottom:30px}.rhx .rp-by{display:flex;flex-wrap:wrap;align-items:center;gap:14px 28px}.rhx .rp-au{display:flex;align-items:center;gap:14px}.rhx .rp-av{flex:none;display:grid;place-items:center;width:52px;height:52px;border-radius:50%;background:linear-gradient(135deg,var(--tl),var(--td));color:#fff;font-weight:800;font-size:17px;letter-spacing:.02em;box-shadow:0 0 0 4px #ffffff14}.rhx .rp-av img{width:100%;height:100%;border-radius:50%;object-fit:cover}.rhx .rp-au b{display:block;color:#fff;font-size:15.5px;line-height:1.3}.rhx .rp-au small{display:block;font-size:13px;color:#8fa3b7;font-weight:600}.rhx .rp-by .rb-meta{color:#b5c3d0;font-size:14px;gap:8px 22px}.rhx .rp-by .rb-meta .ico{color:var(--tlt)}.rhx .rp-by .sep{width:1px;height:34px;background:#ffffff26}.rhx .rp-fig{position:relative;margin:calc(-1*clamp(110px,13vw,190px)) 0 0;z-index:2}.rhx .rp-fig .rb-im{border-radius:28px;aspect-ratio:21/9;box-shadow:0 50px 90px -50px #0b1d33b3}.rhx .rp-fig figcaption{font-size:13px;color:#7a8796;margin-top:12px;text-align:center}.rhx .rp-nofig{height:0}.rhx .rp-body{padding:clamp(44px,5vw,72px) 0 clamp(64px,8vw,100px)}.rhx .rp-g{display:grid;grid-template-columns:56px minmax(0,1fr) 300px;gap:clamp(28px,3.6vw,56px);align-items:start}.rhx .rp-share{position:sticky;top:var(--rp-top,120px);display:flex;flex-direction:column;align-items:center;gap:10px}.rhx .rp-share>span{font-size:11px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:#7a8796;writing-mode:vertical-rl;transform:rotate(180deg);margin-bottom:6px}.rhx .rp-share a,.rhx .rp-share button{position:relative;display:grid;place-items:center;width:44px;height:44px;border-radius:50%;border:1px solid var(--ln);background:#fff;color:var(--nv);padding:0;cursor:pointer;transition:background .3s,color .3s,border-color .3s,transform .3s}.rhx .rp-share a:hover,.rhx .rp-share button:hover,.rhx .rp-share button:focus{background:var(--tl);border-color:var(--tl);color:#fff;transform:translateY(-2px)}.rhx .rp-share .ico,.rhx .rp-share svg.brand{width:18px;height:18px}.rhx svg.brand{fill:currentColor}.rhx .rp-share button.ok{background:var(--tl);border-color:var(--tl);color:#fff}.rhx .rp-share button em{position:absolute;left:calc(100% + 10px);top:50%;transform:translateY(-50%);white-space:nowrap;font-style:normal;font-size:12px;font-weight:700;background:var(--nv);color:#fff;padding:5px 10px;border-radius:8px;opacity:0;pointer-events:none;transition:opacity .3s}.rhx .rp-share button.ok em{opacity:1}.rhx .rp-c{font-size:17.5px;line-height:1.85;color:var(--tx);max-width:760px;overflow-wrap:break-word}.rhx .rp-c>*:first-child{margin-top:0}.rhx .rp-c p{margin:0 0 1.35em}.rhx .rp-c>p:first-child:first-letter{float:left;font-size:4.1em;line-height:.86;font-weight:800;color:var(--nv);margin:.06em .1em 0 0}.rhx .rp-c h2,.rhx .rp-c h3,.rhx .rp-c h4,.rhx .rp-c h5,.rhx .rp-c h6{color:var(--nv);font-weight:800;letter-spacing:-.02em;scroll-margin-top:var(--rp-top,120px)}.rhx .rp-c h2{font-size:clamp(25px,2.3vw,31px);line-height:1.22;margin:1.9em 0 .7em;padding-top:.2em}.rhx .rp-c h2:before{content:"";display:block;width:40px;height:3px;border-radius:3px;background:var(--tl);margin-bottom:18px}.rhx .rp-c h3{font-size:clamp(20px,1.8vw,23px);line-height:1.3;margin:1.6em 0 .6em}.rhx .rp-c h4{font-size:18.5px;line-height:1.35;margin:1.5em 0 .5em}.rhx .rp-c a{color:var(--tl);text-decoration:underline;text-decoration-thickness:1.5px;text-underline-offset:3px;text-decoration-color:#247c8766;transition:color .3s,text-decoration-color .3s}.rhx .rp-c a:hover{color:var(--td);text-decoration-color:currentColor}.rhx .rp-c strong,.rhx .rp-c b{color:var(--nv);font-weight:800}.rhx .rp-c ul,.rhx .rp-c ol{margin:0 0 1.4em;padding:0 0 0 1.4em}.rhx .rp-c ul{list-style:none;padding-left:0}.rhx .rp-c ul>li{position:relative;padding-left:30px;margin:0 0 .55em}.rhx .rp-c ul>li:before{content:"";position:absolute;left:4px;top:.72em;width:9px;height:9px;border-radius:3px;background:var(--tl);transform:rotate(45deg)}.rhx .rp-c ol{list-style:none;counter-reset:rpo;padding-left:0}.rhx .rp-c ol>li{position:relative;padding-left:44px;margin:0 0 .7em;counter-increment:rpo}.rhx .rp-c ol>li:before{content:counter(rpo);position:absolute;left:0;top:.15em;width:30px;height:30px;border-radius:50%;background:#eaf3f4;color:var(--tl);font-size:14px;font-weight:800;line-height:30px;text-align:center}.rhx .rp-c li>ul,.rhx .rp-c li>ol{margin:.5em 0 0}.rhx .rp-c blockquote{position:relative;margin:1.8em 0;padding:28px 30px 28px 34px;border-left:4px solid var(--tl);background:var(--gr);border-radius:0 20px 20px 0;font-size:1.12em;line-height:1.65;color:var(--nv);font-weight:600}.rhx .rp-c blockquote p:last-child{margin:0}.rhx .rp-c blockquote cite{display:block;margin-top:12px;font-size:14px;font-style:normal;font-weight:700;color:var(--tl)}.rhx .rp-c img{height:auto;border-radius:18px}.rhx .rp-c figure{margin:2em 0}.rhx .rp-c figcaption,.rhx .rp-c .wp-caption-text{font-size:13.5px;color:#7a8796;text-align:center;margin-top:10px;line-height:1.5}.rhx .rp-c .aligncenter{margin-left:auto;margin-right:auto}.rhx .rp-c .alignleft{float:left;margin:.4em 28px 1em 0;max-width:50%}.rhx .rp-c .alignright{float:right;margin:.4em 0 1em 28px;max-width:50%}.rhx .rp-c .alignwide,.rhx .rp-c .alignfull{max-width:none}.rhx .rp-c hr{border:0;height:1px;background:var(--ln);margin:2.4em 0}.rhx .rp-c table{width:100%;border-collapse:collapse;margin:1.8em 0;font-size:15px}.rhx .rp-c .wp-block-table{overflow-x:auto;margin:1.8em 0}.rhx .rp-c .wp-block-table table{margin:0}.rhx .rp-c th,.rhx .rp-c td{border:1px solid var(--ln);padding:12px 16px;text-align:left;vertical-align:top}.rhx .rp-c th,.rhx .rp-c thead td{background:var(--nv);color:#fff;font-weight:700;border-color:var(--nv)}.rhx .rp-c tr:nth-child(2n) td{background:#f8fafb}.rhx .rp-c code{background:var(--gr);border-radius:6px;padding:2px 7px;font-size:.88em}.rhx .rp-c pre{background:var(--dk);color:#e2eaf1;border-radius:16px;padding:22px;overflow-x:auto;font-size:14px;margin:1.8em 0}.rhx .rp-c pre code{background:none;padding:0}.rhx .rp-c iframe,.rhx .rp-c video{max-width:100%;border-radius:16px}.rhx .rp-c .wp-block-embed__wrapper{position:relative}.rhx .rp-c:after{content:"";display:table;clear:both}.rhx .rp-tags{display:flex;flex-wrap:wrap;align-items:center;gap:10px;margin:44px 0 0;padding-top:28px;border-top:1px solid var(--ln)}.rhx .rp-tags b{font-size:12px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:var(--nv);margin-right:6px}.rhx .rp-tags a{display:inline-block;padding:7px 15px;border-radius:999px;background:var(--gr);font-size:13.5px;font-weight:600;color:var(--nv);transition:background .3s,color .3s}.rhx .rp-tags a:hover{background:var(--tl);color:#fff}.rhx .rp-ab{display:grid;grid-template-columns:auto minmax(0,1fr);gap:24px;margin-top:40px;padding:32px;border-radius:24px;background:var(--gr);border:1px solid var(--ln)}.rhx .rp-ab .rp-av{width:76px;height:76px;font-size:24px;box-shadow:0 0 0 5px #fff}.rhx .rp-ab small.k{display:block;font-size:11.5px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:var(--tl);margin-bottom:4px}.rhx .rp-ab .h3{margin:0 0 2px;font-size:20px}.rhx .rp-ab .rl{display:block;font-size:14px;font-weight:600;color:#7a8796;margin-bottom:12px}.rhx .rp-ab p{font-size:15.5px;margin:0 0 16px}.rhx .rp-ab .lks{display:flex;flex-wrap:wrap;gap:10px 22px;align-items:center}.rhx .rp-ab .lks a.li{display:inline-flex;align-items:center;gap:8px;font-size:14px;font-weight:700;color:var(--nv);transition:color .3s}.rhx .rp-ab .lks a.li:hover{color:#0a66c2}.rhx .rp-ab .lks svg.brand{width:17px;height:17px;color:#0a66c2}.rhx .rp-pn{display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-top:40px}.rhx .rp-pn a{display:flex;flex-direction:column;gap:6px;padding:22px 24px;border-radius:20px;border:1px solid var(--ln);background:#fff;transition:border-color .3s,transform .3s,box-shadow .3s}.rhx .rp-pn a:hover{border-color:var(--tl);transform:translateY(-3px);box-shadow:0 20px 40px -28px #0b1d3380}.rhx .rp-pn a.nx{text-align:right;align-items:flex-end;grid-column:2}.rhx .rp-pn small{display:inline-flex;align-items:center;gap:8px;font-size:12px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:var(--tl)}.rhx .rp-pn small .ico{width:16px;height:16px}.rhx .rp-pn a.pv small .ico{transform:rotate(180deg)}.rhx .rp-pn b{font-size:16px;line-height:1.4;color:var(--nv);display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}.rhx .rp-side{position:sticky;top:var(--rp-top,120px);display:flex;flex-direction:column;gap:22px}.rhx details.rp-toc{border:1px solid var(--ln);border-radius:22px;background:#fff;padding:22px 22px 14px}.rhx details.rp-toc summary{list-style:none;display:flex;align-items:center;justify-content:space-between;cursor:pointer;font-size:12px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:var(--nv);margin-bottom:10px}.rhx details.rp-toc summary::-webkit-details-marker{display:none}.rhx details.rp-toc summary .ico{width:18px;height:18px;color:var(--tl);transition:transform .3s}.rhx details.rp-toc[open] summary .ico{transform:rotate(180deg)}.rhx .rp-toc ol{list-style:none;margin:0;padding:0;max-height:min(52vh,460px);overflow-y:auto;border-left:2px solid var(--ln)}.rhx .rp-toc li a{display:block;padding:8px 0 8px 16px;margin-left:-2px;border-left:2px solid transparent;font-size:14px;line-height:1.45;font-weight:600;color:#5b6573;transition:color .25s,border-color .25s}.rhx .rp-toc li.l3 a{padding-left:30px;font-size:13.5px;font-weight:500}.rhx .rp-toc li a:hover{color:var(--tl)}.rhx .rp-toc li a.on{color:var(--nv);border-left-color:var(--tl)}.rhx .rp-toc[hidden]{display:none}.rhx .rp-mc{position:relative;overflow:hidden;border-radius:22px;background:var(--dk);color:#c3d0dc;padding:28px 24px}.rhx .rp-mc:before{content:"";position:absolute;inset:0;background-image:radial-gradient(rgba(111,195,204,.2) 1px,transparent 1.4px);background-size:22px 22px;-webkit-mask-image:linear-gradient(160deg,transparent 30%,#000);mask-image:linear-gradient(160deg,transparent 30%,#000)}.rhx .rp-mc>*{position:relative}.rhx .rp-mc b.t{display:block;color:#fff;font-size:19px;line-height:1.3;font-weight:800;margin-bottom:10px}.rhx .rp-mc p{font-size:14.5px;margin:0 0 20px}.rhx .rp-mc .btn{width:100%;justify-content:center;padding:14px 20px;font-size:14.5px}.rhx .rp-mc .wa{display:flex;align-items:center;justify-content:center;gap:8px;margin-top:12px;font-size:13.5px;font-weight:700;color:#dbe5ee;transition:color .3s}.rhx .rp-mc .wa:hover{color:#25d366}.rhx .rp-mc .wa svg.brand{width:16px;height:16px}.rhx .rp-rel{background:var(--gr)}.rhx .rp-rel+.rb-cta{padding-top:clamp(72px,9vw,120px);background:var(--gr)}@media(max-width:1100px){.rhx .rp-g{grid-template-columns:minmax(0,1fr) 280px}.rhx .rp-share{grid-column:1/-1;position:static;flex-direction:row;justify-content:flex-start;order:-1}.rhx .rp-share>span{writing-mode:horizontal-tb;transform:none;margin:0 6px 0 0}.rhx .rp-share button em{left:50%;top:auto;bottom:calc(100% + 8px);transform:translate(-50%)}}@media(max-width:960px){.rhx .rb-hero .sp-hero-g{grid-template-columns:1fr}.rhx .rb-tp ul{grid-template-columns:1fr 1fr}.rhx a.rb-ft{grid-template-columns:1fr}.rhx a.rb-ft .rb-im{min-height:0}.rhx .rb-grid{grid-template-columns:1fr 1fr}.rhx .rb-grid>a.rb-c:last-child:nth-child(3n+1){grid-column:auto;display:flex}.rhx .rb-grid>a.rb-c:last-child:nth-child(3n+1) .rb-im{aspect-ratio:16/10;min-height:0}.rhx .rb-grid>a.rb-c:last-child:nth-child(odd){grid-column:1/-1}.rhx .rb-cta-in{grid-template-columns:1fr}.rhx .rb-cta-in .hbtns{justify-content:flex-start}.rhx .rp-g{grid-template-columns:minmax(0,1fr)}.rhx .rp-side{position:static;order:-1}.rhx .rp-mc{display:none}.rhx .rp-fig .rb-im{aspect-ratio:16/9}}@media(max-width:600px){.rhx .rb-tp{padding:20px 18px 10px}.rhx .rb-tp ul,.rhx .rb-grid{grid-template-columns:1fr}.rhx .rb-grid>a.rb-c:last-child:nth-child(odd){grid-column:auto}.rhx a.rb-ft .tx{padding:24px 22px 26px}.rhx a.rb-c .tx{padding:20px 20px 22px}.rhx .rb-pg .page-numbers{min-width:42px;height:42px;padding:0 12px;font-size:14px}.rhx .rb-pg .page-numbers.prev em,.rhx .rb-pg .page-numbers.next em{display:none}.rhx .rb-cta-in{border-radius:24px}.rhx .rb-cta-in .hbtns .btn{width:100%;justify-content:center}.rhx .rp-hero .ht{font-size:30px}.rhx .rp-by .sep{display:none}.rhx .rp-fig .rb-im{border-radius:18px;aspect-ratio:4/3}.rhx .rp-c{font-size:16.5px;line-height:1.8}.rhx .rp-c .alignleft,.rhx .rp-c .alignright{float:none;margin:1.4em auto;max-width:100%}.rhx .rp-c blockquote{padding:22px 20px 22px 22px}.rhx .rp-c table{display:block;overflow-x:auto;font-size:14px}.rhx .rp-ab{grid-template-columns:1fr;padding:26px 22px}.rhx .rp-pn{grid-template-columns:1fr}.rhx .rp-pn a.nx{grid-column:auto}}
RHX_CSS;
	}
	}

	/** Minified JS. */
	if ( ! function_exists( 'radiant_blogpost_js' ) ) {
	function radiant_blogpost_js() {
		return <<<'RHX_JS'
(function(){var o=document.getElementById("rhx");if(!o||o.dataset.ready)return;o.dataset.ready="1",o.classList.add("js");var y=[].slice.call(o.querySelectorAll("[data-r]"));if("IntersectionObserver"in window){var g=new IntersectionObserver(function(e){e.forEach(function(n){n.isIntersecting&&(n.target.classList.add("in"),g.unobserve(n.target))})},{rootMargin:"0px 0px -8% 0px",threshold:.08});y.forEach(function(e){g.observe(e)})}else y.forEach(function(e){e.classList.add("in")});function m(){var e=document.getElementById("rhx-hd"),n=e?e.getBoundingClientRect().bottom:0;return Math.max(0,Math.round(n))}window.rhxBlogHb=m;var l=o.querySelector(".rp-prog"),w=l&&l.querySelector("i"),d=o.querySelector(".rp-c");function p(){var e=m();return o.style.setProperty("--rp-top",e+24+"px"),l&&(l.style.top=e+"px"),e}function b(){if(!(!w||!d)){var e=d.getBoundingClientRect(),n=window.innerHeight,t=p(),r=e.height-(n-t)*.6,f=r>0?Math.min(1,Math.max(0,(t-e.top)/r)):0;w.style.transform="scaleX("+f.toFixed(4)+")"}}var i=o.querySelector(".rp-toc"),C=i&&i.querySelector("ol"),x=d?[].slice.call(d.querySelectorAll("h2,h3")):[],s=[];if(i&&x.length>=2){var E={};x.forEach(function(e,n){var t=(e.textContent||"").trim();if(t){if(!e.id){for(var r=t.toLowerCase().replace(/[^a-z0-9]+/g,"-").replace(/^-+|-+$/g,"").slice(0,60)||"section-"+(n+1),f=r,S=2;E[r]||document.getElementById(r);)r=f+"-"+S++;e.id=r}E[e.id]=1;var v=document.createElement("li");v.className=e.tagName==="H3"?"l3":"l2";var c=document.createElement("a");c.href="#"+e.id,c.textContent=t,v.appendChild(c),C.appendChild(v),s.push([e,c]),c.addEventListener("click",function(q){q.preventDefault();var k=e.getBoundingClientRect().top+window.pageYOffset-p()-20;window.scrollTo({top:k,behavior:"smooth"}),history.replaceState&&history.replaceState(null,"","#"+e.id),window.innerWidth<=960&&(i.open=!1)})}}),i.hidden=!1,window.innerWidth<=960&&(i.open=!1)}function L(){if(s.length){var e=p()+60,n=null;s.forEach(function(t){t[0].getBoundingClientRect().top<=e&&(n=t)}),s.forEach(function(t){t[1].classList.toggle("on",t===n)})}}var h=!1;function u(){h||(h=!0,requestAnimationFrame(function(){h=!1,b(),L()}))}window.addEventListener("scroll",u,{passive:!0}),window.addEventListener("resize",u),u(),setTimeout(u,600);var a=o.querySelector(".rp-share button[data-copy]");a&&a.addEventListener("click",function(){var e=a.getAttribute("data-copy");function n(){a.classList.add("ok"),setTimeout(function(){a.classList.remove("ok")},1800)}navigator.clipboard&&window.isSecureContext?navigator.clipboard.writeText(e).then(n,t):t();function t(){var r=document.createElement("textarea");r.value=e,r.setAttribute("readonly",""),r.style.position="fixed",r.style.opacity="0",document.body.appendChild(r),r.select();try{document.execCommand("copy"),n()}catch{}document.body.removeChild(r)}}),[].forEach.call(o.querySelectorAll(".rp-share a[data-pop]"),function(e){e.addEventListener("click",function(n){var t=window.open(e.href,"rhxshare","width=620,height=640");if(t){try{t.opener=null}catch{}n.preventDefault()}})})})();
RHX_JS;
	}
	}

	/** Icons used on the page (inline SVG sprite). */
	if ( ! function_exists( 'radiant_blogpost_svg' ) ) {
	function radiant_blogpost_svg() {
		return '<svg width="0" height="0" style="position:absolute" aria-hidden="true"><defs>'
			. '<symbol id="rb-arrow" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></symbol>'
			. '<symbol id="rb-right" viewBox="0 0 24 24"><path d="M9 6l6 6-6 6"/></symbol>'
			. '<symbol id="rb-down" viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"/></symbol>'
			. '<symbol id="rb-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></symbol>'
			. '<symbol id="rb-cal" viewBox="0 0 24 24"><rect x="3.5" y="5" width="17" height="15.5" rx="3"/><path d="M3.5 10h17M8 3v4M16 3v4"/></symbol>'
			. '<symbol id="rb-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/></symbol>'
			. '<symbol id="rb-doc" viewBox="0 0 24 24"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5M9 13h6M9 17h6"/></symbol>'
			. '<symbol id="rb-mail" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="M4 7l8 6 8-6"/></symbol>'
			. '<symbol id="rb-link" viewBox="0 0 24 24"><path d="M10 14a4.5 4.5 0 0 0 6.4 0l3-3a4.5 4.5 0 0 0-6.4-6.4l-1 1"/><path d="M14 10a4.5 4.5 0 0 0-6.4 0l-3 3a4.5 4.5 0 0 0 6.4 6.4l1-1"/></symbol>'
			. '<symbol id="rb-refresh" viewBox="0 0 24 24"><path d="M20 11a8 8 0 0 0-14.6-4.5L4 8M4 4v4h4M4 13a8 8 0 0 0 14.6 4.5L20 16M20 20v-4h-4"/></symbol>'
			. '</defs></svg>';
	}
	}

	/** Brand icons (filled). */
	if ( ! function_exists( 'radiant_blogpost_brand' ) ) {
	function radiant_blogpost_brand( $which ) {
		if ( 'li' === $which ) {
			return '<svg class="brand" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.14 1.45-2.14 2.94v5.67H9.35V9h3.41v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28zM5.34 7.43a2.06 2.06 0 1 1 0-4.13 2.06 2.06 0 0 1 0 4.13zM7.12 20.45H3.56V9h3.56v11.45zM22.22 0H1.77C.79 0 0 .77 0 1.73v20.54C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.73V1.73C24 .77 23.2 0 22.22 0z"/></svg>';
		}
		return '<svg class="brand" viewBox="0 0 24 24" aria-hidden="true"><path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.21 3.08c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35zM12.05 21.8h-.01a9.8 9.8 0 0 1-5-1.37l-.36-.21-3.72.98 1-3.63-.24-.37a9.8 9.8 0 0 1-1.5-5.22c0-5.42 4.41-9.83 9.84-9.83 2.63 0 5.1 1.03 6.95 2.88a9.77 9.77 0 0 1 2.88 6.95c0 5.42-4.41 9.83-9.84 9.83zm8.37-18.2A11.76 11.76 0 0 0 12.05.13C5.5.13.17 5.46.17 12c0 2.09.55 4.13 1.59 5.93L.07 24l6.22-1.63a11.82 11.82 0 0 0 5.75 1.47h.01c6.54 0 11.87-5.33 11.87-11.87 0-3.17-1.23-6.15-3.48-8.39z"/></svg>';
	}
	}

	/** Address of the blog listing: the "Posts page" from Settings > Reading, else the value in the config. */
	if ( ! function_exists( 'radiant_blogpost_blog_url' ) ) {
	function radiant_blogpost_blog_url() {
		$c = radiant_blogpost_config();
		if ( ! empty( $c['blog_url'] ) ) {
			return 0 === strpos( $c['blog_url'], '/' ) ? home_url( $c['blog_url'] ) : $c['blog_url'];
		}
		$pid = (int) get_option( 'page_for_posts' );
		if ( $pid && 'page' === get_option( 'show_on_front' ) ) {
			return get_permalink( $pid );
		}
		return home_url( '/blogs/' );
	}
	}

	/** Make "/path/" links follow the site address. */
	if ( ! function_exists( 'radiant_blogpost_url' ) ) {
	function radiant_blogpost_url( $u ) {
		return ( is_string( $u ) && 0 === strpos( $u, '/' ) ) ? home_url( $u ) : $u;
	}
	}

	/** Reading time in minutes (about 220 words a minute). */
	if ( ! function_exists( 'radiant_blogpost_mins' ) ) {
	function radiant_blogpost_mins( $post ) {
		$words = str_word_count( wp_strip_all_tags( strip_shortcodes( (string) $post->post_content ) ) );
		return max( 1, (int) ceil( $words / 220 ) );
	}
	}

	/** Short summary: the post's excerpt if written, else the first words of the content. */
	if ( ! function_exists( 'radiant_blogpost_excerpt' ) ) {
	function radiant_blogpost_excerpt( $post, $words = 26 ) {
		$t = has_excerpt( $post ) ? $post->post_excerpt : strip_shortcodes( (string) $post->post_content );
		$t = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( $t ) ) );
		return wp_trim_words( $t, $words, '…' );
	}
	}

	/** First category (not "Uncategorized"), or null. */
	if ( ! function_exists( 'radiant_blogpost_cat' ) ) {
	function radiant_blogpost_cat( $post ) {
		$cats = get_the_category( $post->ID );
		foreach ( (array) $cats as $c ) {
			if ( (int) get_option( 'default_category' ) !== (int) $c->term_id || count( $cats ) === 1 ) {
				return ( 'uncategorized' === $c->slug ) ? null : $c;
			}
		}
		return null;
	}
	}

	/** The post's own photo: its featured image, else the first image inside the post content. Returns array( 'id' => attachment ID or 0, 'url' => image URL ), or null when the post has no photo at all. */
	if ( ! function_exists( 'radiant_blogpost_pic' ) ) {
	function radiant_blogpost_pic( $post ) {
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

	/** Post photo (featured image, else first image in the content) (contain + soft blurred fill, so any photo shape works) or a neutral placeholder. */
	if ( ! function_exists( 'radiant_blogpost_img' ) ) {
	function radiant_blogpost_img( $post, $size = 'large', $eager = false, $sizes = '(max-width: 600px) 100vw, (max-width: 960px) 50vw, 400px' ) {
		$pic = radiant_blogpost_pic( $post );
		if ( ! $pic ) {
			return '<span class="rb-im ph"><svg class="ico"><use href="#rb-doc"/></svg></span>';
		}
		$id = $pic['id'];
		if ( ! $id ) { // photo from the post content that is not in the Media Library
			return '<span class="rb-im" style="--bgi:url(\'' . esc_url( $pic['url'] ) . '\')"><img class="rb-img" src="' . esc_url( $pic['url'] ) . '" alt="' . esc_attr( html_entity_decode( wp_strip_all_tags( get_the_title( $post ) ), ENT_QUOTES ) ) . '" loading="' . ( $eager ? 'eager' : 'lazy' ) . '" decoding="async"></span>';
		}
		$src = wp_get_attachment_image_url( $id, 'medium' );
		$alt = trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) );
		$img = wp_get_attachment_image(
			$id,
			$size,
			false,
			array(
				'alt'      => '' !== $alt ? $alt : get_the_title( $post ),
				'loading'  => $eager ? 'eager' : 'lazy',
				'decoding' => 'async',
				'sizes'    => $sizes,
				'class'    => 'rb-img',
			)
		);
		return '<span class="rb-im" style="--bgi:url(\'' . esc_url( $src ) . '\')">' . $img . '</span>';
	}
	}

	/** Date + reading time line. */
	if ( ! function_exists( 'radiant_blogpost_meta' ) ) {
	function radiant_blogpost_meta( $post, $date = true ) {
		$m = radiant_blogpost_mins( $post );
		$o = '<span class="rb-meta">';
		if ( $date ) {
			$o .= '<span><svg class="ico"><use href="#rb-cal"/></svg><time datetime="' . esc_attr( get_the_date( 'c', $post ) ) . '">' . esc_html( get_the_date( '', $post ) ) . '</time></span>';
		}
		$o .= '<span><svg class="ico"><use href="#rb-clock"/></svg>' . esc_html( sprintf( '%d min read', $m ) ) . '</span></span>';
		return $o;
	}
	}

	/** One article card. */
	if ( ! function_exists( 'radiant_blogpost_card' ) ) {
	function radiant_blogpost_card( $post, $i = 0 ) {
		$cat = radiant_blogpost_cat( $post );
		$d   = $i ? ' style="--d:' . esc_attr( number_format( ( $i % 3 ) * 0.08, 2 ) ) . 's"' : '';
		return '<a class="rb-c" href="' . esc_url( get_permalink( $post ) ) . '" data-r="up"' . $d . '>'
			. radiant_blogpost_img( $post )
			. '<span class="tx"><span class="top">' . ( $cat ? '<span class="lc">' . esc_html( $cat->name ) . '</span>' : '<span class="lc">Article</span>' ) . '</span>'
			. '<h3 class="h3">' . esc_html( get_the_title( $post ) ) . '</h3>'
			. '<p>' . esc_html( radiant_blogpost_excerpt( $post, 24 ) ) . '</p>'
			. '<span class="ft">' . radiant_blogpost_meta( $post ) . '<span class="go" aria-hidden="true"><svg class="ico"><use href="#rb-arrow"/></svg></span></span></span></a>';
	}
	}

	/** Closing consultation band. */
	if ( ! function_exists( 'radiant_blogpost_cta' ) ) {
	function radiant_blogpost_cta() {
		$c = radiant_blogpost_config();
		return '<section class="rb-cta"><div class="wrap"><div class="rb-cta-in" data-r="up">'
			. '<div><span class="eye lt">Work With Radiant</span><h2 class="h2">Turn Insight Into <em>Measurable Improvement</em></h2>'
			. '<p>Talk to our team about accreditation readiness, clinical quality, patient safety or international healthcare development.</p></div>'
			. '<div class="hbtns"><a class="btn" href="' . esc_url( radiant_blogpost_url( $c['cta_url'] ) ) . '">Schedule a Consultation <svg class="ico"><use href="#rb-arrow"/></svg></a>'
			. '<a class="btn gh" href="' . esc_url( radiant_blogpost_url( $c['services_url'] ) ) . '">Explore Our Services</a></div>'
			. '</div></div></section>';
	}
	}

	/** Write the CSS/JS to uploads once (cached by the browser). Returns [css_url, js_url] or false. */
	if ( ! function_exists( 'radiant_blogpost_files' ) ) {
	function radiant_blogpost_files() {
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
		$name = str_replace( '_', '-', RADIANT_BLOGPOST_TAG ) . '-' . substr( md5( radiant_blogpost_css() . radiant_blogpost_js() ), 0, 10 ); // changes when CSS/JS are edited
		$css  = $dir . '/' . $name . '.css';
		$js   = $dir . '/' . $name . '.js';
		if ( ! file_exists( $css ) || ! file_exists( $js ) ) {
			if ( ! wp_mkdir_p( $dir ) ) {
				return $res;
			}
			if ( false === @file_put_contents( $css, radiant_blogpost_css() ) || false === @file_put_contents( $js, radiant_blogpost_js() ) ) { // phpcs:ignore
				return $res;
			}
		}
		$res = array( $url . '/' . $name . '.css', $url . '/' . $name . '.js' );
		return $res;
	}
	}

	if ( ! function_exists( 'radiant_blogpost_enqueue' ) ) {
	function radiant_blogpost_enqueue() {
		$f = radiant_blogpost_files();
		if ( ! $f ) {
			return false;
		}
		wp_enqueue_style( 'rhx-manrope', 'https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap', array(), null );
		wp_enqueue_style( RADIANT_BLOGPOST_TAG, $f[0], array( 'rhx-manrope' ), null );
		return true;
	}
	}

	/** CSS + JS around the markup. */
	if ( ! function_exists( 'radiant_blogpost_wrap' ) ) {
	function radiant_blogpost_wrap( $html ) {
		$out = '';
		if ( ! wp_style_is( RADIANT_BLOGPOST_TAG, 'done' ) ) {
			// CSS not in <head> yet: print it inline so nothing flashes unstyled.
			$out .= '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&amp;display=swap">';
			$out .= '<style id="' . esc_attr( RADIANT_BLOGPOST_TAG ) . '-css">' . radiant_blogpost_css() . '</style>';
		}
		$out .= $html;
		// Hide scroll-reveal items straight away; show everything if the JS never runs.
		$out .= '<script>(function(){var R=document.getElementById("rhx");if(!R)return;R.classList.add("js");setTimeout(function(){if(!R.dataset.ready)R.classList.remove("js")},4000)})();</script>';
		$f = radiant_blogpost_files();
		if ( $f && ! ( defined( 'ELEMENTOR_VERSION' ) && isset( $_GET['elementor-preview'] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			wp_enqueue_script( RADIANT_BLOGPOST_TAG, $f[1], array(), null, true );
		} else {
			$out .= '<script>' . radiant_blogpost_js() . '</script>';
		}
		return $out;
	}
	}

	/** The post to show: the one being viewed; in the Elementor editor (template preview), the latest post. */
	if ( ! function_exists( 'radiant_blogpost_post' ) ) {
	function radiant_blogpost_post() {
		$p = get_queried_object();
		if ( $p instanceof WP_Post && 'post' === $p->post_type ) {
			return $p;
		}
		$p = get_post();
		if ( $p instanceof WP_Post && 'post' === $p->post_type ) {
			return $p;
		}
		$latest = get_posts(
			array(
				'post_type'      => 'post',
				'posts_per_page' => 1,
				'post_status'    => 'publish',
			)
		);
		return $latest ? $latest[0] : null;
	}
	}

	/** The post body, run through WordPress's normal content filters (blocks, embeds, paragraphs). */
	if ( ! function_exists( 'radiant_blogpost_content' ) ) {
	function radiant_blogpost_content( $post ) {
		static $busy = false;
		if ( $busy ) {
			return ''; // never render inside itself
		}
		if ( post_password_required( $post ) ) {
			return get_the_password_form( $post );
		}
		$busy = true;
		$prev = isset( $GLOBALS['post'] ) ? $GLOBALS['post'] : null;
		$GLOBALS['post'] = $post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
		setup_postdata( $post );
		// A post designed with Elementor: let Elementor print it.
		if ( class_exists( '\Elementor\Plugin' ) && 'builder' === get_post_meta( $post->ID, '_elementor_edit_mode', true ) ) {
			$html = \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $post->ID, true );
		} else {
			$html = apply_filters( 'the_content', get_the_content( null, false, $post ) ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals
			$html = str_replace( ']]>', ']]&gt;', $html );
		}
		$GLOBALS['post'] = $prev; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
		if ( $prev instanceof WP_Post ) {
			setup_postdata( $prev );
		}
		$busy = false;
		return $html;
	}
	}

	/** Author name, credentials, role, bio, initials, photo. */
	if ( ! function_exists( 'radiant_blogpost_author' ) ) {
	function radiant_blogpost_author( $post ) {
		$c    = radiant_blogpost_config();
		$name = '' !== $c['author_name'] ? $c['author_name'] : get_the_author_meta( 'display_name', $post->post_author );
		$bio  = '' !== $c['author_bio'] ? $c['author_bio'] : get_the_author_meta( 'description', $post->post_author );
		$ini  = '';
		foreach ( preg_split( '/\s+/', preg_replace( '/^(dr|mr|mrs|ms|prof)\.?\s+/i', '', trim( $name ) ) ) as $w ) {
			if ( '' !== $w && strlen( $ini ) < 2 ) {
				$ini .= strtoupper( substr( $w, 0, 1 ) );
			}
		}
		$photo = '' !== $c['author_photo'] ? '<img src="' . esc_url( radiant_blogpost_url( $c['author_photo'] ) ) . '" alt="' . esc_attr( $name ) . '">' : esc_html( $ini );
		return array(
			'name'  => $name,
			'creds' => $c['author_creds'],
			'role'  => $c['author_role'],
			'bio'   => $bio,
			'av'    => $photo,
		);
	}
	}

	/** Related posts: same categories first, then the latest. */
	if ( ! function_exists( 'radiant_blogpost_related' ) ) {
	function radiant_blogpost_related( $post ) {
		$c    = radiant_blogpost_config();
		$n    = max( 0, (int) $c['related'] );
		$out  = array();
		$skip = array( $post->ID );
		if ( ! $n ) {
			return $out;
		}
		$cats = wp_get_post_categories( $post->ID );
		if ( $cats ) {
			$out = get_posts(
				array(
					'post_type'           => 'post',
					'posts_per_page'      => $n,
					'category__in'        => $cats,
					'post__not_in'        => $skip,
					'ignore_sticky_posts' => true,
					'no_found_rows'       => true,
				)
			);
		}
		if ( count( $out ) < $n ) {
			foreach ( $out as $p ) {
				$skip[] = $p->ID;
			}
			$out = array_merge(
				$out,
				get_posts(
					array(
						'post_type'           => 'post',
						'posts_per_page'      => $n - count( $out ),
						'post__not_in'        => $skip,
						'ignore_sticky_posts' => true,
						'no_found_rows'       => true,
					)
				)
			);
		}
		return $out;
	}
	}

	if ( ! function_exists( 'radiant_blogpost_render' ) ) {
	function radiant_blogpost_render() {
		$post = radiant_blogpost_post();
		if ( ! $post ) {
			return '';
		}
		$c     = radiant_blogpost_config();
		$blog  = radiant_blogpost_blog_url();
		$url   = get_permalink( $post );
		$title = get_the_title( $post );
		$cats  = get_the_category( $post->ID );
		$cats  = array_values(
			array_filter(
				(array) $cats,
				function ( $t ) {
					return 'uncategorized' !== $t->slug;
				}
			)
		);
		$au    = radiant_blogpost_author( $post );
		$body  = radiant_blogpost_content( $post );

		$o  = '<div class="rhx rp" id="rhx">' . radiant_blogpost_svg();
		$o .= '<div class="rp-prog" aria-hidden="true"><i></i></div>';

		// Hero.
		$o .= '<section class="sp-hero rp-hero"><div class="wrap">';
		$o .= '<nav class="sp-crumb" aria-label="Breadcrumb"><a href="' . esc_url( home_url( '/' ) ) . '">Home</a><svg class="ico"><use href="#rb-right"/></svg><a href="' . esc_url( $blog ) . '">Blogs</a>';
		if ( $cats ) {
			$o .= '<svg class="ico"><use href="#rb-right"/></svg><a href="' . esc_url( get_category_link( $cats[0] ) ) . '">' . esc_html( $cats[0]->name ) . '</a>';
		}
		$o .= '</nav><div class="rp-hd">';
		if ( $cats ) {
			$o .= '<div class="rp-cats" data-r="up">';
			foreach ( array_slice( $cats, 0, 3 ) as $cat ) {
				$o .= '<a href="' . esc_url( get_category_link( $cat ) ) . '">' . esc_html( $cat->name ) . '</a>';
			}
			$o .= '</div>';
		} else {
			$o .= '<span class="tag" data-r="up"><i></i>Dr Ashraf Khan - Blogs</span>';
		}
		$o .= '<h1 class="ht" data-r="up" style="--d:.08s">' . esc_html( $title ) . '</h1>';
		if ( has_excerpt( $post ) ) {
			$o .= '<p class="hp" data-r="up" style="--d:.14s">' . esc_html( wp_strip_all_tags( $post->post_excerpt ) ) . '</p>';
		}
		$o .= '<div class="rp-by" data-r="up" style="--d:.2s"><span class="rp-au"><span class="rp-av" aria-hidden="true">' . $au['av'] . '</span><span><b>' . esc_html( $au['name'] ) . ( '' !== $au['creds'] ? ', ' . esc_html( $au['creds'] ) : '' ) . '</b><small>' . esc_html( $au['role'] ) . '</small></span></span>';
		$meta = radiant_blogpost_meta( $post );
		if ( (int) get_the_modified_date( 'U', $post ) - (int) get_the_date( 'U', $post ) > DAY_IN_SECONDS ) {
			$meta = substr( $meta, 0, -7 ) . '<span><svg class="ico"><use href="#rb-refresh"/></svg>Updated ' . esc_html( get_the_modified_date( '', $post ) ) . '</span></span>';
		}
		$o .= '<span class="sep" aria-hidden="true"></span>' . $meta;
		$o .= '</div></div></div></section>';

		// Featured image.
		if ( has_post_thumbnail( $post ) ) {
			$cap = wp_get_attachment_caption( get_post_thumbnail_id( $post ) );
			$o  .= '<div class="wrap"><figure class="rp-fig" data-r="zoom">' . radiant_blogpost_img( $post, 'full', true, '(max-width: 1240px) 100vw, 1180px' )
				. ( $cap ? '<figcaption>' . esc_html( $cap ) . '</figcaption>' : '' ) . '</figure></div>';
		} else {
			$o = str_replace( 'class="sp-hero rp-hero"', 'class="sp-hero rp-hero" style="padding-bottom:clamp(56px,7vw,96px)"', $o );
		}

		// Body.
		$enc = rawurlencode( $url );
		$o  .= '<section class="rp-body"><div class="wrap rp-g">';
		$o  .= '<div class="rp-share" aria-label="Share this article"><span>Share</span>'
			. '<a href="https://www.linkedin.com/sharing/share-offsite/?url=' . $enc . '" target="_blank" rel="noopener noreferrer" data-pop aria-label="Share on LinkedIn">' . radiant_blogpost_brand( 'li' ) . '</a>'
			. '<a href="https://wa.me/?text=' . rawurlencode( $title . ' ' . $url ) . '" target="_blank" rel="noopener noreferrer" aria-label="Share on WhatsApp">' . radiant_blogpost_brand( 'wa' ) . '</a>'
			. '<a href="mailto:?subject=' . rawurlencode( $title ) . '&amp;body=' . $enc . '" aria-label="Share by email"><svg class="ico"><use href="#rb-mail"/></svg></a>'
			. '<button type="button" data-copy="' . esc_attr( $url ) . '" aria-label="Copy link"><svg class="ico"><use href="#rb-link"/></svg><em>Link copied</em></button></div>';

		$o .= '<article class="rp-art"><div class="rp-c">' . $body . '</div>';

		$tags = get_the_tags( $post->ID );
		if ( $tags ) {
			$o .= '<div class="rp-tags"><b>Topics</b>';
			foreach ( $tags as $t ) {
				$o .= '<a href="' . esc_url( get_tag_link( $t ) ) . '">' . esc_html( $t->name ) . '</a>';
			}
			$o .= '</div>';
		}

		$o .= '<div class="rp-ab" data-r="up"><span class="rp-av" aria-hidden="true">' . $au['av'] . '</span><div><small class="k">About the author</small>'
			. '<h2 class="h3">' . esc_html( $au['name'] ) . ( '' !== $au['creds'] ? ', ' . esc_html( $au['creds'] ) : '' ) . '</h2>'
			. ( '' !== $au['role'] ? '<span class="rl">' . esc_html( $au['role'] ) . '</span>' : '' )
			. ( '' !== trim( (string) $au['bio'] ) ? '<p>' . esc_html( $au['bio'] ) . '</p>' : '' )
			. '<div class="lks">' . ( '' !== $c['about_url'] ? '<a class="lnk" href="' . esc_url( radiant_blogpost_url( $c['about_url'] ) ) . '">More About Dr. Khan <svg class="ico"><use href="#rb-arrow"/></svg></a>' : '' )
			. ( '' !== $c['linkedin'] ? '<a class="li" href="' . esc_url( $c['linkedin'] ) . '" target="_blank" rel="noopener noreferrer">' . radiant_blogpost_brand( 'li' ) . 'Follow Radiant on LinkedIn</a>' : '' )
			. '</div></div></div>';

		// Previous / next (older / newer).
		$prev = get_adjacent_post( false, '', true );
		$next = get_adjacent_post( false, '', false );
		if ( get_queried_object_id() !== $post->ID ) {
			$prev = null;
			$next = null;
		}
		if ( $prev || $next ) {
			$o .= '<nav class="rp-pn" aria-label="More articles">';
			if ( $prev ) {
				$o .= '<a class="pv" href="' . esc_url( get_permalink( $prev ) ) . '"><small><svg class="ico"><use href="#rb-arrow"/></svg>Previous article</small><b>' . esc_html( get_the_title( $prev ) ) . '</b></a>';
			}
			if ( $next ) {
				$o .= '<a class="nx" href="' . esc_url( get_permalink( $next ) ) . '"><small>Next article<svg class="ico"><use href="#rb-arrow"/></svg></small><b>' . esc_html( get_the_title( $next ) ) . '</b></a>';
			}
			$o .= '</nav>';
		}
		$o .= '</article>';

		// Sidebar: contents + consultation card.
		$wa  = preg_replace( '/[^0-9]/', '', (string) $c['whatsapp'] );
		$o  .= '<aside class="rp-side"><details class="rp-toc" open hidden><summary>On this page <svg class="ico"><use href="#rb-down"/></svg></summary><ol></ol></details>'
			. '<div class="rp-mc"><span class="eye lt">Talk to Our Team</span><b class="t">Need support with quality, safety or accreditation?</b>'
			. '<p>Tell us where your organization is today and we will arrange a time to talk.</p>'
			. '<a class="btn" href="' . esc_url( radiant_blogpost_url( $c['cta_url'] ) ) . '">Schedule a Consultation <svg class="ico"><use href="#rb-arrow"/></svg></a>'
			. ( $wa ? '<a class="wa" href="https://wa.me/' . esc_attr( $wa ) . '" target="_blank" rel="noopener noreferrer">' . radiant_blogpost_brand( 'wa' ) . 'WhatsApp ' . esc_html( $c['whatsapp'] ) . '</a>' : '' )
			. '</div></aside>';
		$o .= '</div></section>';

		// Related.
		$rel = radiant_blogpost_related( $post );
		if ( $rel ) {
			$o .= '<section class="sec rp-rel"><div class="wrap"><div class="rb-hd" data-r="up"><div><span class="eye">Keep Reading</span><h2 class="h2">Related <em>Articles</em></h2></div>'
				. '<a class="btn ol" href="' . esc_url( $blog ) . '">View All Blogs <svg class="ico"><use href="#rb-arrow"/></svg></a></div><div class="rb-grid">';
			foreach ( $rel as $i => $p ) {
				$o .= radiant_blogpost_card( $p, $i );
			}
			$o .= '</div></div></section>';
		}

		$o .= radiant_blogpost_cta();
		$o .= '</div>';
		return radiant_blogpost_wrap( $o );
	}
	}

	/** Load the CSS in <head> on single posts (and on pages whose content contains the shortcode). */
	add_action(
		'wp_enqueue_scripts',
		function () {
			if ( is_singular( 'post' ) ) {
				radiant_blogpost_enqueue();
				return;
			}
			if ( ! is_singular() ) {
				return;
			}
			$id  = get_queried_object_id();
			$hay = (string) get_post_field( 'post_content', $id );
			$el  = get_post_meta( $id, '_elementor_data', true );
			if ( is_string( $el ) ) {
				$hay .= $el;
			}
			if ( preg_match( '/\[' . RADIANT_BLOGPOST_TAG . '[\s\]\/]/', $hay ) ) {
				radiant_blogpost_enqueue();
			}
		},
		20
	);

	add_action(
		'init',
		function () {
			add_shortcode( RADIANT_BLOGPOST_TAG, 'radiant_blogpost_render' );
		}
	);

endif;
