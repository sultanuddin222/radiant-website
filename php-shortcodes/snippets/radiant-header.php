<?php
/**
 * Radiant Healthcare: Global header
 * Shortcode: [radiant_header]
 *
 * Standalone snippet. Works on its own (no other Radiant file needed).
 * Use either way:
 *   - Code Snippets plugin: new snippet, paste everything below the "<?php" line, "Run snippet everywhere", Activate.
 *   - Or upload this file to wp-content/mu-plugins/ (it then loads automatically).
 * Put [radiant_header] at the top of every page: best in an Elementor Pro Theme Builder "Header" template (Display on: Entire Site), with a Shortcode widget.
 *
 * Speed: the CSS and JS are written once to wp-content/uploads/radiant-snippets/ and loaded as
 * cached files on every front-end page (this is a global element). If that folder is not
 * writable, they are printed inline instead (still works).
 * Images come from this site's uploads folder: wp-content/uploads/<year>/<month>/<file name>.
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'rhx_header_render' ) ) :

	define( 'RHX_HEADER_TAG', 'radiant_header' );

	/**
	 * EDIT HERE: header content. Links starting with "/" are relative to your site's home URL,
	 * links starting with "#" jump to a section on the current page (or the homepage if the page doesn't have it).
	 * Icons: shield, chart, micro, heart, build, globe, users, spark, screen, brief, clinic, lab, gov, grid.
	 * 'industries' is the Industries dropdown: the first item is the overview page, the rest are the 8 industry pages.
	 */
	if ( ! function_exists( 'rhx_header_config' ) ) {
	function rhx_header_config() {
		return array(
			'email'    => 'info@radconsultgrp.com',
			'phone'    => '+1 (609) 787-6450', // leave empty ('') to hide
			'linkedin' => 'https://www.linkedin.com/company/radiant-healthcare-consultancy-group/', // LinkedIn icon; '' to hide
			'cta'      => array( 'Schedule a Consultation', '/contact-us/' ),
			'before'   => array(
				array( 'Home', '/' ),
				array( 'About Us', '/about-us/' ),
			),
			'services' => array(
				array( 'JCI Accreditation & Readiness', '/services/jci-accreditation-readiness/', 'shield' ),
				array( 'Clinical Quality Improvement', '/services/clinical-quality-improvement/', 'chart' ),
				array( 'Epidemiology & Infection Prevention', '/services/epidemiology-infection-prevention/', 'micro' ),
				array( 'Patient Safety & Clinical Governance', '/services/patient-safety-clinical-governance/', 'heart' ),
				array( 'Hospital Commissioning & Operations', '/services/hospital-commissioning-operations/', 'build' ),
				array( 'Medical Tourism & International Healthcare', '/services/medical-tourism/', 'globe' ),
				array( 'Healthcare Capacity Building', '/services/healthcare-capacity-building/', 'users' ),
				array( 'Aesthetic Medicine & Plastic Surgery', '/services/aesthetic-medicine-plastic-surgery/', 'spark' ),
				array( 'Webinars & Seminars', '/services/webinars-seminars/', 'screen' ),
				array( 'Occupational Medicine & Employee Health', '/services/occupational-medicine-employee-health/', 'brief' ),
			),
			'industries' => array(
				array( 'All Industries', '/industries/', 'grid' ),
				array( 'Hospitals & Healthcare Systems', '/industries/hospitals-healthcare-systems-industry/', 'build' ),
				array( 'Clinics & Surgical Centers', '/industries/clinics-surgical-centers-industry/', 'clinic' ),
				array( 'Medical Laboratories', '/industries/medical-laboratories-industry/', 'lab' ),
				array( 'Healthcare Investors & Developers', '/industries/healthcare-investors-developers-industry/', 'brief' ),
				array( 'Government & Public Health', '/industries/government-public-health-industry/', 'gov' ),
				array( 'International & Medical Tourism Providers', '/industries/international-medical-tourism-providers-industry/', 'globe' ),
				array( 'Aesthetic Medicine & Plastic Surgery', '/industries/aesthetic-medicine-plastic-surgery-industry/', 'spark' ),
				array( 'Employers & Corporate Health', '/industries/employers-corporate-health-industry/', 'users' ),
			),
			'after'    => array(
				array( 'Medical Tourism', '/medical-tourism/' ),
				array( 'Blogs', '/blogs/' ),
				array( 'Contact', '/contact-us/' ),
			),
		);
	}
	}

	if ( ! function_exists( 'rhx_header_url' ) ) {
	function rhx_header_url( $u ) {
		return ( '/' === substr( $u, 0, 1 ) ) ? esc_url( home_url( $u ) ) : esc_url( $u );
	}
	}

	if ( ! function_exists( 'rhx_header_tokens' ) ) {
	function rhx_header_tokens() {
		$c     = rhx_header_config();
		$links = function ( $list ) {
			$h = '';
			foreach ( $list as $l ) {
				$h .= '<a href="' . rhx_header_url( $l[1] ) . '">' . esc_html( $l[0] ) . '</a>';
			}
			return $h;
		};
		$svc = '';
		foreach ( $c['services'] as $s ) {
			$svc .= '                            <a href="' . rhx_header_url( $s[1] ) . '"><span class="mi"><svg class="ico"><use href="#rhg-' . esc_attr( $s[2] ) . '"/></svg></span>' . esc_html( $s[0] ) . "</a>\n";
		}
		$ind = '';
		foreach ( $c['industries'] as $i => $s ) {
			$ind .= '                            <a' . ( 0 === $i ? ' class="mm-all"' : '' ) . ' href="' . rhx_header_url( $s[1] ) . '"><span class="mi"><svg class="ico"><use href="#rhg-' . esc_attr( $s[2] ) . '"/></svg></span>' . esc_html( $s[0] ) . ( 0 === $i ? '<svg class="ico mm-go"><use href="#rhg-arrow"/></svg>' : '' ) . "</a>\n";
		}
		$ind = $ind ? '<div class="dd dd-in"><button type="button" class="ddb" aria-expanded="false">Industries <svg class="ico"><use href="#rhg-down"/></svg></button>' . "\n" . '                        <div class="mm">' . "\n" . rtrim( $ind ) . "\n" . '                        </div>' . "\n" . '                    </div>' : '';
		return array(
			'{{RHX_INDUSTRIES}}' => $ind,
			'{{RHX_HOME}}'       => esc_url( home_url( '/' ) ),
			'{{RHX_EMAIL}}'      => $c['email'] ? '<span><a href="mailto:' . antispambot( sanitize_email( $c['email'] ) ) . '">' . antispambot( sanitize_email( $c['email'] ) ) . '</a></span>' : '', // antispambot(): encoded against email harvesters
			'{{RHX_PHONE}}'      => ( $c['phone'] ? '<span><a href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', $c['phone'] ) ) . '">' . esc_html( $c['phone'] ) . '</a></span>' : '' )
				. ( ! empty( $c['linkedin'] ) ? '<a class="u-li" href="' . esc_url( $c['linkedin'] ) . '" target="_blank" rel="noopener noreferrer" aria-label="Radiant Healthcare on LinkedIn (opens in a new tab)"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.14 1.45-2.14 2.94v5.67H9.35V9h3.41v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28zM5.34 7.43a2.06 2.06 0 1 1 0-4.13 2.06 2.06 0 0 1 0 4.13zM7.12 20.45H3.56V9h3.56v11.45zM22.22 0H1.77C.79 0 0 .77 0 1.73v20.54C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.73V1.73C24 .77 23.2 0 22.22 0z"/></svg></a>' : '' ),
			'{{RHX_CTA_LABEL}}'  => esc_html( $c['cta'][0] ),
			'{{RHX_CTA_URL}}'    => rhx_header_url( $c['cta'][1] ),
			'{{RHX_NAV_BEFORE}}' => $links( $c['before'] ),
			'{{RHX_SERVICES}}'   => rtrim( $svc ),
			'{{RHX_NAV_AFTER}}'  => $links( $c['after'] ),
		);
	}
	}

	/** Minified CSS. */
	if ( ! function_exists( 'rhx_header_css' ) ) {
	function rhx_header_css() {
		return <<<'RHX_CSS'
#rhx-gh,#rhx-gh *,#rhx-gh *:before,#rhx-gh *:after{box-sizing:border-box}#rhx-gh{--nv: #142B4A;--dk: #0B1D33;--tl: #247C87;--td: #1B6169;--tlt: #6FC3CC;--gr: #F4F6F8;--tx: #374151;--ln: #E3E8ED;font-family:Manrope,Inter,DM Sans,sans-serif;color:var(--tx);line-height:1.65;font-size:16px;background:#fff;max-width:1600px;margin:0 auto;overflow-x:clip;-webkit-font-smoothing:antialiased}#rhx-gh h1,#rhx-gh h2,#rhx-gh h3,#rhx-gh h4,#rhx-gh p,#rhx-gh ul,#rhx-gh li,#rhx-gh figure{margin:0;padding:0;font-family:inherit}#rhx-gh ul{list-style:none}#rhx-gh a,#rhx-gh a:hover,#rhx-gh a:focus,#rhx-gh a:visited{color:inherit;text-decoration:none}#rhx-gh img{display:block;max-width:100%;border:0;border-radius:0;box-shadow:none}#rhx-gh button,#rhx-gh button:hover,#rhx-gh button:focus,#rhx-gh [type=button],#rhx-gh [type=submit]{background:none;border:0;color:inherit;padding:0;margin:0;border-radius:0;font:inherit;white-space:normal;text-transform:none;letter-spacing:inherit;cursor:pointer;line-height:inherit;box-shadow:none;text-align:inherit}#rhx-gh button:focus-visible,#rhx-gh a:focus-visible{outline:2px solid var(--tl);outline-offset:3px}#rhx-gh svg{display:block;flex:none}#rhx-gh .ico{width:22px;height:22px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}#rhx-gh .wrap{max-width:1240px;margin:0 auto;padding:0 clamp(20px,4vw,48px)}#rhx-gh .btn{position:relative;display:inline-flex;align-items:center;gap:12px;padding:16px 30px;border-radius:999px;background:var(--tl);color:#fff;font-weight:700;font-size:15px;line-height:1.2;overflow:hidden;isolation:isolate;transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s}#rhx-gh .btn:before{content:"";position:absolute;inset:0;background:var(--td);transform:scaleX(0);transform-origin:right;transition:transform .45s cubic-bezier(.7,0,.2,1);z-index:-1}#rhx-gh .btn:hover{color:#fff;transform:translateY(-2px);box-shadow:0 14px 30px -12px #247c8799}#rhx-gh .btn:hover:before{transform:scaleX(1);transform-origin:left}#rhx-gh .btn .ico{width:18px;height:18px;transition:transform .35s}#rhx-gh .btn:hover .ico{transform:translate(4px)}#rhx-gh .hx{position:sticky;top:0;z-index:60;background:#fff;transition:box-shadow .3s}#rhx-gh .hx.sc{box-shadow:0 10px 30px -18px #0b1d3359}#rhx-gh .util{background:var(--dk);color:#b9c6d3;font-size:13px;overflow:hidden;max-height:44px;transition:max-height .35s}#rhx-gh .hx.sc .util{max-height:0}#rhx-gh .util .wrap{display:flex;justify-content:space-between;align-items:center;gap:20px;height:40px}#rhx-gh .util b{color:#fff;font-weight:600}#rhx-gh .util a{color:var(--tlt);font-weight:700}#rhx-gh .util a:hover{color:#fff}#rhx-gh .util .u-r{display:flex;gap:22px;align-items:center}#rhx-gh .bar .wrap{display:flex;align-items:center;gap:28px;height:86px;transition:height .35s}#rhx-gh .hx.sc .bar .wrap{height:70px}#rhx-gh .logo img{height:64px;width:auto;transition:height .35s}#rhx-gh .hx.sc .logo img{height:52px}#rhx-gh .nav{display:flex;align-items:center;gap:4px;margin-left:auto}#rhx-gh .nav>a,#rhx-gh .nav .dd>button.ddb{position:relative;display:inline-flex;align-items:center;gap:6px;padding:10px 13px;font-size:15px;font-weight:600;color:var(--nv);border-radius:10px}#rhx-gh .nav>a:after,#rhx-gh .nav .dd>button.ddb:after{content:"";position:absolute;left:13px;right:13px;bottom:4px;height:2px;background:var(--tl);transform:scaleX(0);transform-origin:left;transition:transform .35s}#rhx-gh .nav>a:hover,#rhx-gh .nav .dd>button.ddb:hover{color:var(--tl)}#rhx-gh .nav>a:hover:after,#rhx-gh .nav .dd:hover>button.ddb:after{transform:scaleX(1)}#rhx-gh .nav .ddb .ico{width:14px;height:14px;transition:transform .3s}#rhx-gh .dd{position:relative}#rhx-gh .dd:hover .ddb .ico,#rhx-gh .dd.op .ddb .ico{transform:rotate(180deg)}#rhx-gh .mm{position:absolute;top:100%;left:50%;width:560px;padding:12px;background:#fff;border-radius:20px;box-shadow:0 30px 60px -20px #0b1d334d;border:1px solid var(--ln);display:grid;grid-template-columns:1fr 1fr;gap:4px;opacity:0;visibility:hidden;transform:translate(-50%,10px);transition:.3s}#rhx-gh .dd:hover .mm,#rhx-gh .dd:focus-within .mm{opacity:1;visibility:visible;transform:translate(-50%)}#rhx-gh .mm a{display:flex;align-items:center;gap:12px;padding:12px;border-radius:12px;font-size:14px;font-weight:600;color:var(--nv);line-height:1.35;transition:background .25s}#rhx-gh .mm a span.mi{width:36px;height:36px;border-radius:10px;background:#eaf3f4;color:var(--tl);display:grid;place-items:center;flex:none;transition:.25s}#rhx-gh .mm a span.mi .ico{width:18px;height:18px}#rhx-gh .mm a:hover{background:var(--gr)}#rhx-gh .mm a:hover span.mi{background:var(--tl);color:#fff}#rhx-gh .nav>a.hcta{margin-left:10px;padding:13px 24px;color:#fff;border-radius:999px;font-weight:700}#rhx-gh .nav>a.hcta:after{display:none}#rhx-gh .nav>a.hcta:hover{color:#fff}#rhx-gh button.burger{display:none;width:46px;height:46px;border-radius:12px;background:var(--gr);margin-left:auto;position:relative}#rhx-gh button.burger span{position:absolute;left:13px;right:13px;height:2px;background:var(--nv);border-radius:2px;transition:.3s}#rhx-gh button.burger span:nth-child(1){top:16px}#rhx-gh button.burger span:nth-child(2){top:22px}#rhx-gh button.burger span:nth-child(3){top:28px}#rhx-gh .hx.open button.burger span:nth-child(1){top:22px;transform:rotate(45deg)}#rhx-gh .hx.open button.burger span:nth-child(2){opacity:0}#rhx-gh .hx.open button.burger span:nth-child(3){top:22px;transform:rotate(-45deg)}#rhx-gh .prog{position:absolute;left:0;bottom:0;height:3px;width:100%;background:var(--tl);transform-origin:left;transform:scaleX(var(--sp, 0))}@media(max-width:1100px){#rhx-gh .nav>a,#rhx-gh .nav .dd>button.ddb{padding:10px 9px;font-size:14px}#rhx-gh .nav>a.hcta{display:none}}@media(max-width:960px){#rhx-gh .util .u-r span{display:none}#rhx-gh button.burger{display:block}#rhx-gh .bar .wrap{height:74px}#rhx-gh .logo img{height:54px}#rhx-gh .nav{position:absolute;left:0;right:0;top:100%;background:#fff;flex-direction:column;align-items:stretch;gap:0;padding:8px 20px 22px;box-shadow:0 24px 40px -20px #0b1d3359;border-top:1px solid var(--ln);max-height:0;overflow:hidden;opacity:0;visibility:hidden;transition:max-height .45s,opacity .3s,visibility 0s .45s;margin:0}#rhx-gh .hx.open .nav{max-height:calc(100vh - 80px);overflow-y:auto;opacity:1;visibility:visible;transition:max-height .45s,opacity .3s}#rhx-gh .nav>a,#rhx-gh .nav .dd>button.ddb{width:100%;padding:15px 4px;font-size:16px;border-bottom:1px solid var(--ln);border-radius:0;justify-content:space-between}#rhx-gh .nav>a:after,#rhx-gh .nav .dd>button.ddb:after{display:none}#rhx-gh .mm{position:static;width:auto;transform:none;opacity:1;visibility:visible;box-shadow:none;border:0;grid-template-columns:1fr;padding:0;max-height:0;overflow:hidden;transition:max-height .4s;border-radius:0}#rhx-gh .dd:hover .mm,#rhx-gh .dd:focus-within .mm{transform:none}#rhx-gh .dd.op .mm{max-height:520px;padding:6px 0}#rhx-gh .dd:not(.op):hover .ddb .ico{transform:none}#rhx-gh .nav>a.hcta{display:inline-flex;justify-content:center;margin:18px 0 0;border-bottom:0;padding:15px 24px}}@media(max-width:600px){#rhx-gh .util{display:none}}#rhx-gh .mm a.cur{background:var(--gr)}#rhx-gh .mm a.cur span.mi{background:var(--tl);color:#fff}#rhx-gh{background:transparent}#rhx-gh .hx{position:fixed;top:var(--wp-admin--admin-bar--height,0px);left:0;right:0;max-width:1600px;margin:0 auto;z-index:999}#rhx-gh .rhx-sp{height:126px}@media(max-width:960px){#rhx-gh .rhx-sp{height:114px}#rhx-gh .dd.op .mm{max-height:820px}}@media(max-width:600px){#rhx-gh .rhx-sp{height:74px}}#rhx-gh .util .u-r span a{color:inherit;font-weight:inherit}#rhx-gh .util .u-r span a:hover{color:#fff}#rhx-gh .nav>a.cur{color:var(--tl)}#rhx-gh .nav>a.cur:after{transform:scaleX(1)}#rhx-gh .util a.u-li{display:inline-grid;place-items:center;width:24px;height:24px;border-radius:6px;color:#b9c6d3}#rhx-gh .util a.u-li:hover{color:#fff;background:#0a66c2}#rhx-gh .util a.u-li svg{width:14px;height:14px;fill:currentColor}#rhx-gh .hx.rhx-nt,#rhx-gh .hx.rhx-nt *{transition:none!important}#rhx-gh .rhx-sp{overflow-anchor:none}#rhx-gh .mm a.mm-all{grid-column:1/-1;background:var(--gr)}#rhx-gh .mm a.mm-all .mm-go{width:16px;height:16px;margin-left:auto;color:var(--tl);transition:transform .25s}#rhx-gh .mm a.mm-all:hover .mm-go{transform:translate(4px)}#rhx-gh .nav .dd>button.ddb.cur{color:var(--tl)}#rhx-gh .nav .dd>button.ddb.cur:after{transform:scaleX(1)}@media(max-width:960px){#rhx-gh .mm a.mm-all{background:none}}
RHX_CSS;
	}
	}

	/** Minified JS. */
	if ( ! function_exists( 'rhx_header_js' ) ) {
	function rhx_header_js() {
		return <<<'RHX_JS'
(function(){function x(i){document.readyState!=="loading"?i():document.addEventListener("DOMContentLoaded",i)}x(function(){var i=document.getElementById("rhx-gh");if(!i||i.dataset.ready)return;i.dataset.ready="1";var t=document.getElementById("rhx-hd"),A=i.querySelector(".rhx-sp"),l=t.querySelector(".burger"),v=t.querySelectorAll(".dd"),u=document.documentElement,B=(i.getAttribute("data-home")||"/").replace(/\/?$/,"/"),M=window.matchMedia&&matchMedia("(prefers-reduced-motion: reduce)").matches;function s(e){return e.replace(/\/+$/,"")||"/"}var a=s(location.pathname);function g(e){return s(e).split("/").pop()}var y=document.getElementById("wpadminbar"),w=-1;function f(){if(!t.classList.contains("open")){var e=t.classList.contains("sc");t.classList.add("rhx-nt"),e&&t.classList.remove("sc");var n=t.offsetHeight;e&&t.classList.add("sc"),t.offsetHeight,t.classList.remove("rhx-nt"),A.style.height=n+"px",w=window.innerWidth}}function d(){y&&(t.style.top=Math.max(0,y.getBoundingClientRect().bottom)+"px"),window.innerWidth!==w&&f();var e=Math.max(0,Math.round(t.getBoundingClientRect().bottom));u.style.setProperty("--rhx-hb",e+"px"),u.style.scrollPaddingTop=e+"px"}function S(){t.classList.remove("open"),l.setAttribute("aria-expanded","false")}l.addEventListener("click",function(){var e=t.classList.toggle("open");l.setAttribute("aria-expanded",e?"true":"false")}),Array.prototype.forEach.call(v,function(e){var n=e.querySelector(".ddb");n.addEventListener("click",function(){var o=e.classList.toggle("op");n.setAttribute("aria-expanded",o?"true":"false"),o&&Array.prototype.forEach.call(v,function(r){r!==e&&(r.classList.remove("op"),r.querySelector(".ddb").setAttribute("aria-expanded","false"))})})});function h(e,n){var o=0;if(e){var r=document.getElementById("sp-sub"),c=Math.max(0,t.getBoundingClientRect().bottom)+(r&&e.id!=="sp-top"?r.offsetHeight:0);o=e.getBoundingClientRect().top+window.pageYOffset-c+1}if(window.scrollTo({top:o,behavior:M||n?"auto":"smooth"}),e&&!n){var p=function(){window.removeEventListener("scrollend",p),setTimeout(function(){h(e,!0)},400)};"onscrollend"in window?window.addEventListener("scrollend",p):setTimeout(p,900)}}Array.prototype.forEach.call(t.querySelectorAll("a[href]"),function(e){var n=e.getAttribute("href");if(n.charAt(0)==="#"&&n.length>1&&!document.getElementById(n.slice(1))&&e.setAttribute("href",B+n),(e.closest(".mm")||e.parentNode.id==="rhx-nav"&&!e.classList.contains("hcta"))&&!e.hash&&e.origin===location.origin&&(s(e.pathname)===a||e.closest(".mm")&&a!=="/"&&g(e.pathname)===g(a))){e.classList.add("cur"),e.setAttribute("aria-current","page");var o=e.closest(".dd");o&&o.querySelector(".ddb").classList.add("cur")}e.addEventListener("click",function(r){if(!(e.origin!==location.origin||s(e.pathname)!==a)){var c=e.hash?document.getElementById(e.hash.slice(1)):null;e.hash&&!c||(r.preventDefault(),S(),h(c))}})});var m=!1;function L(){m=!1,d();var e=window.pageYOffset,n=u.scrollHeight-window.innerHeight;e>96?t.classList.add("sc"):e<56&&t.classList.remove("sc"),t.style.setProperty("--sp",(n>0?Math.min(Math.max(e/n,0),1):0).toFixed(4))}function E(){m||(m=!0,requestAnimationFrame(L))}if(window.addEventListener("scroll",E,{passive:!0}),window.addEventListener("resize",function(){d(),E()}),window.addEventListener("load",f),document.fonts&&document.fonts.ready&&document.fonts.ready.then(f),"ResizeObserver"in window&&new ResizeObserver(d).observe(t),d(),L(),location.hash.length>1){var b=document.getElementById(location.hash.slice(1));b&&window.addEventListener("load",function(){setTimeout(function(){h(b,!0)},450)})}})})();
RHX_JS;
	}
	}

	/** Markup. {{RHX_...}} placeholders are filled in when the shortcode renders. */
	if ( ! function_exists( 'rhx_header_markup' ) ) {
	function rhx_header_markup() {
		return <<<'RHX_HTML'
<div class="rhx rhx-gh" id="rhx-gh" data-home="{{RHX_HOME}}">
    <svg width="0" height="0" style="position:absolute" aria-hidden="true"><defs><symbol id="rhg-down" viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"/></symbol><symbol id="rhg-shield" viewBox="0 0 24 24"><path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6l8-3z"/><path d="M9 12l2 2 4-4"/></symbol><symbol id="rhg-chart" viewBox="0 0 24 24"><path d="M3 3v18h18"/><path d="M7 15l4-4 3 3 5-6"/></symbol><symbol id="rhg-micro" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4.5"/><path d="M12 2.5v3M12 18.5v3M2.5 12h3M18.5 12h3M5.3 5.3l2.1 2.1M16.6 16.6l2.1 2.1M5.3 18.7l2.1-2.1M16.6 7.4l2.1-2.1"/></symbol><symbol id="rhg-heart" viewBox="0 0 24 24"><path d="M12 20s-8-5-8-11a4.5 4.5 0 0 1 8-2.5A4.5 4.5 0 0 1 20 9c0 6-8 11-8 11z"/><path d="M7 11h3l1-2 2 4 1-2h3"/></symbol><symbol id="rhg-build" viewBox="0 0 24 24"><path d="M3 21h18M5 21V7l7-4 7 4v14"/><path d="M9 21v-5h6v5M9 10h.01M15 10h.01M12 10h.01"/></symbol><symbol id="rhg-globe" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/></symbol><symbol id="rhg-users" viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/><path d="M16 4.5a3.5 3.5 0 0 1 0 7M18 14a6 6 0 0 1 3.5 6"/></symbol><symbol id="rhg-spark" viewBox="0 0 24 24"><path d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8z"/><path d="M19 16l.8 2.2L22 19l-2.2.8L19 22l-.8-2.2L16 19l2.2-.8z"/></symbol><symbol id="rhg-screen" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/><path d="M10.5 8.5l3.5 1.5-3.5 1.5z"/></symbol><symbol id="rhg-brief" viewBox="0 0 24 24"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2M12 11v5M9.5 13.5h5"/></symbol><symbol id="rhg-clinic" viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M12 7v6M9 10h6M9 21v-4h6v4"/></symbol><symbol id="rhg-lab" viewBox="0 0 24 24"><path d="M9 3h6M10 3v6l-5.5 9.5A2 2 0 0 0 6.2 21h11.6a2 2 0 0 0 1.7-2.5L14 9V3"/><path d="M7.5 15h9"/></symbol><symbol id="rhg-gov" viewBox="0 0 24 24"><path d="M3 10l9-6 9 6M5 10v8M9.5 10v8M14.5 10v8M19 10v8M3 21h18"/></symbol><symbol id="rhg-grid" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></symbol><symbol id="rhg-arrow" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></symbol></defs></svg>
    <header class="hx" id="rhx-hd">
        <div class="util">
            <div class="wrap"><span><b>International Healthcare Consulting</b> · Florida, United States</span>
                <div class="u-r">{{RHX_EMAIL}}{{RHX_PHONE}}<a href="{{RHX_CTA_URL}}">{{RHX_CTA_LABEL}} →</a></div>
            </div>
        </div>
        <div class="bar">
            <div class="wrap">
                <a class="logo" href="{{RHX_HOME}}"><img src="{{RHX_UPLOADS}}2026/11/Radiant-Healthcare-Logo.png" alt="Radiant Healthcare Consultancy Group"></a>
                <button type="button" class="burger" aria-label="Open menu" aria-expanded="false" aria-controls="rhx-nav"><span></span><span></span><span></span></button>
                <nav class="nav" id="rhx-nav">
                    {{RHX_NAV_BEFORE}}
                    <div class="dd"><button type="button" class="ddb" aria-expanded="false">Services <svg class="ico"><use href="#rhg-down"/></svg></button>
                        <div class="mm">
{{RHX_SERVICES}}
                        </div>
                    </div>
                    {{RHX_INDUSTRIES}}
                    {{RHX_NAV_AFTER}}
                    <a class="btn hcta" href="{{RHX_CTA_URL}}">{{RHX_CTA_LABEL}}</a>
                </nav>
            </div>
        </div>
        <div class="prog" aria-hidden="true"></div>
    </header>
    <div class="rhx-sp" aria-hidden="true"></div>
</div>
RHX_HTML;
	}
	}

	/** Write the CSS/JS to uploads once (cached by the browser). Returns [css_url, js_url] or false. */
	if ( ! function_exists( 'rhx_header_files' ) ) {
	function rhx_header_files() {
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
		$name = str_replace( '_', '-', RHX_HEADER_TAG ) . '-' . substr( md5( rhx_header_css() . rhx_header_js() ), 0, 10 ); // changes when CSS/JS are edited
		$css  = $dir . '/' . $name . '.css';
		$js   = $dir . '/' . $name . '.js';
		if ( ! file_exists( $css ) || ! file_exists( $js ) ) {
			if ( ! wp_mkdir_p( $dir ) ) {
				return $res;
			}
			if ( false === @file_put_contents( $css, rhx_header_css() ) || false === @file_put_contents( $js, rhx_header_js() ) ) { // phpcs:ignore
				return $res;
			}
		}
		$res = array( $url . '/' . $name . '.css', $url . '/' . $name . '.js' );
		return $res;
	}
	}

	if ( ! function_exists( 'rhx_header_enqueue' ) ) {
	function rhx_header_enqueue() {
		$f = rhx_header_files();
		if ( ! $f ) {
			return false;
		}
		wp_enqueue_style( 'rhx-manrope', 'https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap', array(), null );
		wp_enqueue_style( 'rhx_header', $f[0], array( 'rhx-manrope' ), null );
		return true;
	}
	}

	/** Global element: load the CSS in <head> on every front-end page. */
	add_action(
		'wp_enqueue_scripts',
		function () {
			if ( ! is_admin() ) {
				rhx_header_enqueue();
			}
		},
		20
	);

	if ( ! function_exists( 'rhx_header_render' ) ) {
	function rhx_header_render() {
		$out = '';
		if ( ! wp_style_is( 'rhx_header', 'done' ) ) {
			// CSS not in <head> (e.g. shortcode inside a template): print it inline so nothing flashes unstyled.
			$out .= '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&amp;display=swap">';
			$out .= '<style id="rhx_header-css">' . rhx_header_css() . '</style>';
		}
		$up     = wp_upload_dir();
		$tokens = array( '{{RHX_UPLOADS}}' => esc_url( trailingslashit( $up['baseurl'] ) ) );
		if ( function_exists( 'rhx_header_tokens' ) ) {
			$tokens = array_merge( $tokens, rhx_header_tokens() );
		}
		$out .= strtr( rhx_header_markup(), $tokens );
		$f = rhx_header_files();
		if ( $f ) {
			wp_enqueue_script( 'rhx_header', $f[1], array(), null, true );
		} else {
			$out .= '<script>' . rhx_header_js() . '</script>';
		}
		return $out;
	}
	}

	add_action(
		'init',
		function () {
			add_shortcode( RHX_HEADER_TAG, 'rhx_header_render' );
		}
	);

endif;
