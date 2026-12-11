<?php
/**
 * Welcome, Get Started and What's New pages
 *
 * Layout and type use EventON's utility classes from wp-admin.css (evodfx, evogap10, evofz14 …).
 * The <style> block below only holds what those classes don't cover: colors, grids, states and step lines.
 *
 * @author 		AJDE
 * @category 	Admin
 * @package 	EventON/Admin
 * @version     2.6.1
*/

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class EVO_Welcome_Page {

	/** Hook suffixes (screen ids) of the pages this class registers, keyed about|start|new */
	private $hooks = array();

	/** Option holding the last version whose welcome screen was seen (drives "updated" wording) */
	const SEEN_OPTION = 'evo_lite_welcome_seen_version';

	/**
	 * Reusable class bundles built from EventON utility classes (wp-admin.css).
	 * The evow-* name carries only what the utilities can't (colors, sizes, states).
	 */
	const BTN    = 'evow-btn evodifx evofxaic evofxjcc evogap10 evobr50 evotdn evocurp evolh1 evoff_1';
	const LINK   = 'evow-link evodifx evofxaic evogap5 evotdn';
	const PILL   = 'evow-pill evodifx evofxaic evobr50 evopad5-15 evoff_1 evofw700 evoclw';
	const CHIP   = 'evow-chip evodifx evofxaic evogap5 evofz12 evofw700 evobr50 evotdn';
	const TYPE   = 'evow-type evodib evofz13 evoclw evobr50 evotac evolh15';
	const CIRCLE = 'evow-circle evodfx evofxaic evofxjcc evofx00a evobr50p evoff_1 evofw700';
	const HEAD   = 'evoff_1 evofw700';

	public function __construct() {
		add_action( 'admin_menu', array( $this, 'admin_menus' ) );
		add_action( 'admin_head', array( $this, 'admin_head' ) );
		add_action( 'admin_init', array( $this, 'welcome' ) );
		add_action( 'in_admin_header', array( $this, 'hide_notices' ), 1000 );
		add_filter( 'admin_body_class', array( $this, 'body_class' ) );
	}

	/**
	 * Current plugin version.
	 * EVO_VERSION is not guaranteed to be defined in Lite; on PHP 8 an undefined
	 * constant is a fatal error, which is what blanked the old Changelog/Getting Started pages.
	 */
	private function version() {
		if ( function_exists( 'EVO' ) && ! empty( EVO()->version ) ) return EVO()->version;
		return defined( 'EVO_VERSION' ) ? EVO_VERSION : '';
	}

	/* ------------------------------------------------------------------ */
	/*  Menus, notices, body class                                          */
	/* ------------------------------------------------------------------ */

	public function admin_menus() {
		$welcome = esc_html__( 'Welcome to EventON Lite', 'eventon' );
		$start   = esc_html__( 'Get Started with EventON Lite', 'eventon' );
		$new     = esc_html__( "What's New in EventON Lite", 'eventon' );

		$this->hooks['about'] = add_dashboard_page( $welcome, $welcome, 'manage_options', 'evo-about', array( $this, 'about_screen' ) );
		$this->hooks['start'] = add_dashboard_page( $start, $start, 'manage_options', 'evo-getting-started', array( $this, 'getting_started_screen' ) );
		// slug kept as evo-changelog so existing links keep working
		$this->hooks['new']   = add_dashboard_page( $new, $new, 'manage_options', 'evo-changelog', array( $this, 'changelog_screen' ) );

		foreach ( $this->hooks as $hook ) {
			if ( ! $hook ) continue;
			add_action( 'admin_print_styles-' . $hook, array( $this, 'page_styles' ) );
			add_action( 'admin_footer-' . $hook, array( $this, 'page_scripts' ) );
		}
	}

	/** Hide the pages from the Dashboard submenu (still reachable by URL) */
	public function admin_head() {
		remove_submenu_page( 'index.php', 'evo-about' );
		remove_submenu_page( 'index.php', 'evo-getting-started' );
		remove_submenu_page( 'index.php', 'evo-changelog' );
	}

	private function current_key() {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( ! $screen ) return '';
		$key = array_search( $screen->id, $this->hooks, true );
		return false === $key ? '' : $key;
	}

	/** Keep other plugins' notices off these onboarding pages */
	public function hide_notices() {
		if ( ! $this->current_key() ) return;
		remove_all_actions( 'admin_notices' );
		remove_all_actions( 'all_admin_notices' );
	}

	/** Lets the pages go edge to edge inside wp-admin */
	public function body_class( $classes ) {
		$key = $this->current_key();
		return $key ? $classes . ' evow-screen evow-screen-' . $key . ' ' : $classes;
	}

	/* ------------------------------------------------------------------ */
	/*  Styles + scripts                                                    */
	/* ------------------------------------------------------------------ */

	/**
	 * Page-specific CSS, printed before wp-admin.css and WordPress core styles.
	 * Resets are written as `.evow :where(p)` = one class of weight: strong enough to beat
	 * core's bare `p{margin:1em 0}` / `h1{margin:.67em 0}` (which load later), and equal to
	 * EventON utilities like evomarb10, which win because wp-admin.css loads after this.
	 * Responsive overrides are prefixed with .evow so they beat the utilities.
	 */
	public function page_styles() {
		?>
		<style id="evow-styles">
		ul#adminmenu a.wp-has-current-submenu::after, ul#adminmenu>li.current>a.current::after {
		    border-right-color: #5fc5f4!important;
		}
			/* full-bleed inside wp-admin */
		.evow-screen #wpcontent{padding-left:0}
		.evow-screen #wpbody-content{padding-bottom:0}
		.evow-screen #wpfooter{position:relative;margin-top:0;margin-bottom:0;background:#f9d083;color:#0d2236}
		.evow-screen #wpfooter p{margin:0}
		.evow-screen.evow-screen-about #wpwrap{background:#7fd0f6}
		.evow-screen.evow-screen-start #wpwrap,.evow-screen.evow-screen-new #wpwrap{background:#d2effc}

		.evow{
			--w-sky:#5cc4f4;--w-sky-2:#7fd0f6;--w-sky-pale:#d2effc;--w-blue:var(--evo_color_prime,#00aafb);--w-blue-ink:#00689e;
			--w-glass:rgba(0,104,170,.12);--w-glass-2:rgba(0,104,170,.2);
			--w-yellow:#ffc21a;--w-yellow-2:#ffb000;--w-ink:#0d2236;--w-muted:#3f5468;--w-line:rgba(13,34,54,.12);
			--w-green:#18803a;--w-red:#c62828;--w-fixed:#e0661f;--w-imp:#0067c0;--w-grey:#5f6670;
			color:var(--w-ink);font-size:15px;line-height:1.55;min-height:calc(100vh - 32px);
			font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",var(--evo_main_font,'Noto Sans'),Roboto,sans-serif}
		.evow *{box-sizing:border-box}
		/* resets: one class of weight, beats core's bare h1/p, ties (and loses to) utilities */
		.evow :where(a){color:var(--w-blue-ink)}
		.evow :where(h1,h2,h3,h4){color:inherit;padding:0;margin:0;line-height:1.15}
		.evow :where(p){margin:0;font-size:inherit;line-height:inherit}
		.evow :where(ul,ol,li){margin:0;padding:0;list-style:none}
		.evow :where(code){font-size:12px;background:rgba(255,255,255,.7);border-radius:4px;padding:1px 5px}
		.evow :focus-visible{outline:2px solid var(--w-ink);outline-offset:2px}
		.evow-main{max-width:1120px;padding:56px 48px 40px;gap:40px}
		.evow-about{background:linear-gradient(180deg,var(--w-sky) 0%,var(--w-sky-2) 100%)}
		.evow-start,.evow-new{background:var(--w-sky-pale)}
		.evow-muted{color:var(--w-muted)}
		.evow-glass{background:var(--w-glass)}

		/* top bar */
		.evow-top{background:var(--w-sky);min-height:64px}
		.evow-brand svg{width:32px;height:32px}
		.evow-brand svg,.evow-brand svg *{fill:#fff}
		.evow-brand svg [stroke]:not([stroke="none"]){stroke:#fff}
		.evow-nav{margin-left:auto}
		.evow-nav a{font-weight:600;padding:0 18px;min-height:42px;white-space:nowrap}
		.evow-nav a:hover{background:rgba(255,255,255,.18)}
		.evow-nav a[aria-current="page"]{background:#fff;color:var(--w-ink)!important}
		.evow-gear{width:44px;height:44px;color:var(--w-ink)!important}
		.evow-gear:hover{background:rgba(255,255,255,.25)}
		.evow-gear svg{width:24px;height:24px}

		/* buttons (layout in self::BTN) */
		.evow-btn{min-height:52px;padding:0 28px;font-weight:600;font-size:16px;border:2px solid transparent;transition:transform .15s,box-shadow .15s,background .15s}
		.evow-btn svg{width:20px;height:20px}
		.evow-btn:hover{transform:translateY(-1px)}
		.evow-btn.yellow{background:var(--w-yellow);color:var(--w-ink)!important;min-width:220px}
		.evow-btn.yellow:hover{background:var(--w-yellow-2);box-shadow:0 10px 24px rgba(0,60,110,.2)}
		.evow-btn.glass{background:var(--w-glass-2);color:var(--w-ink)!important}
		.evow-btn.glass:hover{background:rgba(0,104,170,.3)}
		.evow-btn.blue{background:#0a9de6;color:#fff!important}
		.evow-btn.blue:hover{background:#0089cc}
		.evow-btn.outline{border-color:var(--w-ink);color:var(--w-ink)!important;background:transparent;min-height:44px;padding:0 20px;font-size:14px}
		.evow-btn.outline:hover{background:rgba(255,255,255,.25)}
		.evow-btn.white{background:#fff;color:var(--w-ink)!important;border-color:var(--w-line);min-height:46px;padding:0 22px;font-size:15px}
		.evow-btn.sm{min-height:44px;padding:0 22px;font-size:15px}
		.evow-link{font-weight:600;min-height:36px}
		.evow-link:hover{text-decoration:underline}
		.evow-link svg{width:16px;height:16px}

		/* pills, chips, type labels (layout in their bundles) */
		.evow-pill{background:var(--w-glass-2);align-self:flex-start;white-space:nowrap}
		.evow-chip{padding:3px 10px;background:rgba(255,255,255,.7);color:var(--w-ink);white-space:nowrap}
		.evow-chip.done{background:#dcf3e3;color:var(--w-green)}
		.evow-chip.next{background:#fff1c2;color:#7a5500}
		.evow-chip svg{width:14px;height:14px;stroke-width:3}
		.evow-type{font-weight:600;padding:3px 12px;white-space:nowrap}
		.t-new .evow-type,.evow-type.t-new{background:var(--w-green)}
		.t-improved .evow-type,.evow-type.t-improved{background:var(--w-imp)}
		.t-fixed .evow-type,.evow-type.t-fixed{background:var(--w-fixed)}
		.t-security .evow-type,.evow-type.t-security{background:var(--w-red)}
		.t-removed .evow-type,.t-dev .evow-type,.t-other .evow-type,.evow-type.t-other,.evow-type.t-dev,.evow-type.t-removed{background:var(--w-grey)}

		/* welcome */
		.evow-hero h1{letter-spacing:-.01em;max-width:860px}
		.evow-hero .sub{font-size:22px;max-width:860px}
		.evow-newscard{max-width:640px}
		.evow-newslist li{align-items:baseline}
		.evow-newslist code{color:var(--w-ink)}
		.evow-newslist a{color:#fff}
		.evow-hsteps{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:24px}
		.evow-hstep-head h3{white-space:nowrap}
		.evow-hstep-head:after{content:'';flex:1;height:4px;border-radius:2px;background:var(--w-ink);min-width:24px}
		.evow-hsteps li:last-child .evow-hstep-head:after{display:none}
		.evow-circle{width:36px;height:36px;border:3px solid var(--w-ink)}
		.evow-circle svg{width:20px;height:20px}
		.is-next .evow-circle{background:var(--w-yellow)}
		.evow-hsteps p{max-width:300px}
		.evow-hsteps .evow-btn,.evow-hsteps .evow-link{align-self:flex-start}
		.evow-strip{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px 24px}
		.evow-help a{color:var(--w-ink)!important;min-height:44px}
		.evow-help a:hover strong{text-decoration:underline}
		.evow-help svg{width:22px;height:22px;color:var(--w-blue-ink);margin-top:1px}
		.evow-help strong{font-size:15px}
		.evow-help small{color:var(--w-muted)}
		.evow-more p{max-width:560px}
		.evow-more .evow-btn.yellow{min-width:0}

		/* footer */
		.evow-foot .credit{color:var(--w-ink)!important;letter-spacing:.08em;padding-bottom:2px}
		.evow-foot .credit:hover{text-decoration:underline}
		.evow-social a{width:44px;height:44px;background:rgba(255,255,255,.6);color:var(--w-ink)!important}
		.evow-social a:hover{background:#fff}
		.evow-social svg{width:20px;height:20px;fill:currentColor}

		/* get started + what's new */
		.evow-pagehead p{max-width:720px}
		.evow-meter{letter-spacing:.04em}
		.evow-meter .track{height:12px;background:rgba(0,150,220,.18)}
		.evow-meter .fill{background:var(--w-sky)}
		.evow-cols{display:grid;grid-template-columns:minmax(0,1fr) 290px;gap:40px;align-items:start}
		.evow-side{top:48px}
		.evow-sidelist a{padding:12px 0;border-top:1px solid var(--w-line)}
		.evow-sidelist li:first-child a{border-top:0}
		.evow-vsteps>li{display:grid;grid-template-columns:60px minmax(0,1fr);gap:28px;padding-bottom:28px}
		.evow-vsteps>li:before{content:'';position:absolute;left:29px;top:60px;bottom:0;width:3px;background:var(--w-ink)}
		.evow-vsteps>li:last-child:before{display:none}
		.evow-vsteps .evow-circle{width:60px;height:60px;font-size:20px}
		.evow-vsteps .evow-circle svg{width:30px;height:30px}
		.evow-card{box-shadow:0 1px 2px rgba(13,34,54,.04)}
		.evow-vsteps .is-next .evow-card{box-shadow:0 0 0 3px var(--w-yellow),0 14px 32px rgba(13,34,54,.08)}
		.evow-ticks{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px 28px}
		.evow-ticks li:before{content:'';width:7px;height:7px;border-radius:50%;background:var(--w-blue);margin-top:8px;flex:none}
		.evow-ticks strong{color:var(--w-ink);font-weight:600}
		.evow-codes{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:12px}
		.evow-code{background:var(--w-sky-pale)}
		.evow-code small{margin-top:-6px}
		.evow-code code{overflow-wrap:break-word}
		.evow-copy{align-self:flex-start;background:var(--w-ink);padding:0 14px;min-height:34px;font-weight:600;font-family:inherit}
		.evow-copy.copied,.evow-btn.copied{background:var(--w-green)!important;color:#fff!important}

		/* what's new */
		.evow-newhead .evow-pagehead{flex:1 1 420px}
		.evow-vcard{padding:18px 24px;box-shadow:0 10px 30px rgba(13,34,54,.06)}
		.evow-vcard:before{content:'';position:absolute;left:0;top:0;bottom:0;width:6px;background:var(--w-sky)}
		.evow-vcard .num{border-color:var(--w-line)}
		.evow-vcard .lbl{letter-spacing:.08em}
		.evow-release{scroll-margin-top:48px}
		.evow-items li{display:grid;grid-template-columns:92px minmax(0,1fr);gap:12px;align-items:baseline;border-top:1px solid var(--w-line)}
		.evow-items li:first-child{border-top:0}
		.evow-items .evow-type,.evow-counts .evow-type{justify-self:start;font-size:12px;padding:1px 10px}
		details.evow-release>summary{list-style:none;cursor:pointer;display:flex;flex-wrap:wrap;align-items:center;gap:6px 12px}
		details.evow-release>summary::-webkit-details-marker{display:none}
		details.evow-release>summary .chev{margin-left:auto;width:34px;height:34px;background:var(--w-sky-pale);transition:transform .2s}
		details.evow-release>summary .chev svg{width:18px;height:18px}
		details.evow-release[open]>summary .chev{transform:rotate(180deg)}
		details.evow-release[open] .evow-items{margin-top:12px}

		/* Below these widths the utilities can't help (they aren't responsive), so overrides stay here */
		@media (max-width:1100px){.evow .evow-hsteps{grid-template-columns:minmax(0,1fr)}.evow-hstep-head:after{display:none}}
		@media (max-width:960px){.evow .evow-cols{grid-template-columns:minmax(0,1fr)}.evow .evow-side{position:static}}
		@media (max-width:782px){
			.evow{min-height:calc(100vh - 46px)}
			.evow .evow-main{padding:32px 18px 28px;gap:28px}
			.evow .evow-top{padding:10px 14px}.evow .evow-nav{margin-left:0;width:100%;overflow:auto}.evow .evow-nav a{padding:0 12px}
			.evow .evow-hero h1{font-size:30px}.evow .evow-hero .sub{font-size:18px}
			.evow .evow-pagehead h1{font-size:28px}
			.evow .evow-newscard,.evow .evow-strip{padding:22px 20px}
			.evow .evow-ticks{grid-template-columns:minmax(0,1fr)}
			.evow .evow-vsteps>li{grid-template-columns:44px minmax(0,1fr);gap:14px}
			.evow .evow-vsteps>li:before{left:21px;top:44px}
			.evow .evow-vsteps .evow-circle{width:44px;height:44px}
			.evow .evow-items li{grid-template-columns:minmax(0,1fr);gap:6px}
			.evow .evow-newslist li{flex-direction:column;gap:4px;font-size:16px}
			.evow .evow-vcard{flex:1 1 100%}
			.evow .evow-meter{flex-wrap:wrap;gap:10px}.evow-meter .track{flex-basis:100%;order:3}
		}
		@media (prefers-reduced-motion:reduce){.evow *{transition:none!important}}
		</style>
		<?php
	}

	public function page_scripts() {
		?>
		<script>
		document.addEventListener('click', function(e){
			var b = e.target.closest('.evow [data-copy]'); if(!b) return;
			e.preventDefault();
			var t = b.getAttribute('data-copy'), label = b.innerHTML, done = function(){
				b.textContent = '<?php echo esc_js( __( 'Copied!', 'eventon' ) ); ?>'; b.classList.add('copied');
				setTimeout(function(){ b.innerHTML = label; b.classList.remove('copied'); }, 1600);
			};
			if (navigator.clipboard && window.isSecureContext) { navigator.clipboard.writeText(t).then(done); }
			else { var a=document.createElement('textarea'); a.value=t; document.body.appendChild(a); a.select(); try{document.execCommand('copy');done();}catch(err){} a.remove(); }
		});
		</script>
		<?php
	}

	/* ------------------------------------------------------------------ */
	/*  Shared pieces                                                       */
	/* ------------------------------------------------------------------ */

	private function icon( $name ) {
		$p = array(
			'plus'  => '<path d="M12 5v14M5 12h14"/>',
			'arrow' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
			'check' => '<path d="M5 12.5l4.5 4.5L19 7.5"/>',
			'cog'   => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z"/>',
			'book'  => '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20V3H6.5A2.5 2.5 0 0 0 4 5.5z"/><path d="M4 19.5A2.5 2.5 0 0 0 6.5 22H20v-5"/>',
			'video' => '<rect x="3" y="5" width="14" height="14" rx="2"/><path d="M17 10l4-2v8l-4-2"/>',
			'chat'  => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
			'code'  => '<path d="M16 18l6-6-6-6M8 6l-6 6 6 6"/>',
			'chev'  => '<path d="M6 9l6 6 6-6"/>',
			'ext'   => '<path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/>',
		);
		return '<svg class="evofx00a" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' . ( isset( $p[ $name ] ) ? $p[ $name ] : '' ) . '</svg>';
	}

	/** Top bar shared by all three pages */
	private function topbar( $active ) {
		$tabs = array(
			'evo-about'           => __( 'Welcome', 'eventon' ),
			'evo-getting-started' => __( 'Get Started', 'eventon' ),
			'evo-changelog'       => __( "What's New", 'eventon' ),
		);
		?>
		<header class="evow-top evodfx evofxww evofxaic evogap20 evopad10-20">
			<a class="evow-brand evodfx evofxaic evogap10 evoff_1 evofw700 evofz18 evoclwi evotdn" href="<?php echo esc_url( admin_url( 'index.php?page=evo-about' ) ); ?>">
				<?php if ( function_exists( 'EVO' ) && isset( EVO()->evo_admin ) ) echo EVO()->evo_admin->get_svg_el(); // phpcs:ignore -- internal SVG ?>
				<span>EventON Lite</span>
			</a>
			<nav class="evow-nav evodfx evofxaic evogap5" aria-label="<?php esc_attr_e( 'EventON Lite onboarding', 'eventon' ); ?>">
				<?php foreach ( $tabs as $slug => $label ) : ?>
					<a class="evodifx evofxaic evobr50 evoff_1 evofz14 evoclwi evotdn" href="<?php echo esc_url( admin_url( 'index.php?page=' . $slug ) ); ?>"<?php echo $active === $slug ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $label ); ?></a>
				<?php endforeach; ?>
			</nav>
			<a class="evow-gear evodfx evofxaic evofxjcc evobr15" href="<?php echo esc_url( admin_url( 'admin.php?page=eventon' ) ); ?>" aria-label="<?php esc_attr_e( 'EventON Lite settings', 'eventon' ); ?>" title="<?php esc_attr_e( 'Settings', 'eventon' ); ?>"><?php echo $this->icon( 'cog' ); ?></a>
		</header>
		<?php
	}

	private function footer() {
		?>
		<footer class="evow-foot evodfx evofxww evofxaife evofxjcsb evogap10 evow100p evopad20">
			<a class="credit evofz13 evofw700 evottu evotdn evolh14" href="https://www.ashanjay.com" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Product of AshanJay Designs LLC', 'eventon' ); ?></a>
			<div class="evow-social evodfx evogap10">
				<a class="evodfx evofxaic evofxjcc evobr50p" href="https://www.facebook.com/myeventon" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'EventON on Facebook', 'eventon' ); ?>"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M13.5 22v-8h2.7l.4-3.2h-3.1V8.8c0-.9.3-1.5 1.6-1.5h1.6V4.4c-.3 0-1.3-.1-2.4-.1-2.4 0-4 1.4-4 4.1v2.4H7.6V14h2.7v8z"/></svg></a>
				<a class="evodfx evofxaic evofxjcc evobr50p" href="https://x.com/myeventon" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'EventON on X', 'eventon' ); ?>"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M17.8 3h3.1l-6.8 7.7L22 21h-6.2l-4.9-6.4L5.3 21H2.2l7.2-8.2L1.8 3h6.4l4.4 5.8zm-1.1 16.2h1.7L7.4 4.7H5.6z"/></svg></a>
			</div>
		</footer>
		<?php
	}

	/** Live setup status so the pages act as a checklist */
	private function setup_status() {
		global $wpdb;

		$counts     = wp_count_posts( 'ajde_events' );
		$has_events = $counts && ( (int) $counts->publish + (int) $counts->future ) > 0;

		$has_page = (bool) $wpdb->get_var( $wpdb->prepare(
			"SELECT ID FROM {$wpdb->posts}
			 WHERE post_status = 'publish' AND post_type NOT IN ('revision','ajde_events')
			 AND ( post_content LIKE %s OR post_content LIKE %s ) LIMIT 1",
			'%' . $wpdb->esc_like( '[add_eventon' ) . '%',
			'%' . $wpdb->esc_like( '<!-- wp:eventon' ) . '%'
		) );

		// EventON stores its main settings in this option once they've been saved
		$has_settings = ! empty( get_option( 'evcal_options_evcal_1' ) );

		return array( 'event' => $has_events, 'page' => $has_page, 'settings' => $has_settings );
	}

	private function next_step( $s ) {
		foreach ( $s as $k => $done ) if ( ! $done ) return $k;
		return '';
	}

	private function shortcodes() {
		return array(
			array( __( 'Event calendar', 'eventon' ), __( 'This month, with month switcher', 'eventon' ), '[add_eventon]' ),
			array( __( 'Upcoming list', 'eventon' ),  __( 'The next 3 months in one list', 'eventon' ),   '[add_eventon_list number_of_months="3"]' ),
			array( __( 'Tiles', 'eventon' ),          __( 'Events as image tiles', 'eventon' ),           '[add_eventon tiles="yes"]' ),
		);
	}

	private function help_links() {
		return array(
			'docs'   => array( 'book',  __( 'Documentation', 'eventon' ),       __( 'Step-by-step guides', 'eventon' ),         'https://docs.myeventon.com' ),
			'video'  => array( 'video', __( 'Video tutorials', 'eventon' ),     __( 'Watch it done in minutes', 'eventon' ),    'https://www.youtube.com/playlist?list=PLj0uAR9EylGrROSEOpT6WuL_ZkRgEIhLq' ),
			'gen'    => array( 'code',  __( 'Shortcode generator', 'eventon' ), __( 'Build custom calendar views', 'eventon' ), 'https://www.myeventon.com/documentation/shortcode-generator/' ),
			'forum'  => array( 'chat',  __( 'Support forum', 'eventon' ),       __( 'Ask the community and team', 'eventon' ),  'https://wordpress.org/support/plugin/eventon-lite/' ),
		);
	}

	/** One help link: icon + title + subline (used in the welcome strip and the Get Started sidebar) */
	private function help_item( $l ) {
		return sprintf(
			'<a class="evodfx evofxaifs evogap10 evotdn" href="%1$s" target="_blank" rel="noopener noreferrer">%2$s<span><strong class="evodb">%3$s</strong><small class="evodb evofz13">%4$s</small></span></a>',
			esc_url( $l[3] ), $this->icon( $l[0] ), esc_html( $l[1] ), esc_html( $l[2] )
		);
	}

	/* ------------------------------------------------------------------ */
	/*  Welcome                                                             */
	/* ------------------------------------------------------------------ */

	public function about_screen() {
		$version = $this->version();
		$seen    = get_option( self::SEEN_OPTION );
		$updated = ! empty( $_GET['evo-updated'] ) || ( $seen && version_compare( $seen, $version, '<' ) );
		if ( $seen !== $version ) update_option( self::SEEN_OPTION, $version, false );

		$s      = $this->setup_status();
		$next   = $this->next_step( $s );
		$log    = $this->get_changelog();
		$latest = $log ? $log[0] : null;

		$steps = array(
			'event'    => array( __( 'Create an event', 'eventon' ),   __( 'Title, date and time. Add a location to show a map.', 'eventon' ),       __( 'Add event', 'eventon' ),       admin_url( 'post-new.php?post_type=ajde_events' ) ),
			'page'     => array( __( 'Show it on a page', 'eventon' ), __( 'Paste the shortcode into any page or Shortcode block.', 'eventon' ),    __( 'Copy shortcode', 'eventon' ),  '' ),
			'settings' => array( __( 'Make it yours', 'eventon' ),     __( 'Match your colors and fonts, and translate calendar text.', 'eventon' ), __( 'Open settings', 'eventon' ),   admin_url( 'admin.php?page=eventon' ) ),
		);
		?>
		<div class="evow evow-about evodfx evofxdrc">
			<?php $this->topbar( 'evo-about' ); ?>
			<main class="evow-main evodfx evofxdrc evofx_1 evow100p">

				<section class="evow-hero evodfx evofxdrc evogap15">
					<span class="<?php echo self::PILL; ?> evofz16"><?php echo esc_html( sprintf( __( 'Version %s', 'eventon' ), $version ) ); ?></span>
					<h1 class="<?php echo self::HEAD; ?> evofz42 evoclw"><?php echo $updated ? esc_html__( 'Thank you for updating EventON Lite.', 'eventon' ) : esc_html__( 'Thank you for installing EventON Lite.', 'eventon' ); ?></h1>
					<p class="sub evoclw evolh14"><?php esc_html_e( 'We hope you will enjoy EventON Lite, the event calendar plugin for WordPress!', 'eventon' ); ?></p>
					<div class="evodfx evofxww evogap10 evomart20">
						<a class="<?php echo self::BTN; ?> yellow" href="<?php echo esc_url( admin_url( 'post-new.php?post_type=ajde_events' ) ); ?>"><?php echo $this->icon( 'plus' ); ?><?php echo $s['event'] ? esc_html__( 'Add an event', 'eventon' ) : esc_html__( 'Add your first event', 'eventon' ); ?></a>
						<a class="<?php echo self::BTN; ?> glass" href="<?php echo esc_url( admin_url( 'admin.php?page=eventon' ) ); ?>"><?php esc_html_e( 'Open Settings', 'eventon' ); ?></a>
					</div>
				</section>

				<?php if ( $latest ) : ?>
				<section class="evow-newscard evow-glass evodfx evofxdrc evogap20 evobr25 evopad30" aria-labelledby="evow-news-h">
					<div class="evodfx evofxjcsb evofxaic evogap10">
						<h2 id="evow-news-h" class="<?php echo self::HEAD; ?> evofz24 evoclw"><?php esc_html_e( "What's New", 'eventon' ); ?></h2>
						<span class="<?php echo self::PILL; ?> evofz14"><?php echo esc_html( 'v ' . $latest['version'] ); ?></span>
					</div>
					<ul class="evow-newslist evodfx evofxdrc evogap10">
						<?php foreach ( $this->sort_items( $latest['items'], 4 ) as $it ) : ?>
							<li class="t-<?php echo esc_attr( $it['type'] ); ?> evodfx evogap10 evoclw evofz16"><span class="<?php echo self::TYPE; ?>"><?php echo esc_html( $this->type_label( $it['type'] ) ); ?></span><span><?php echo $this->format_line( $it['text'] ); // escaped ?></span></li>
						<?php endforeach; ?>
					</ul>
					<a class="<?php echo self::BTN; ?> outline evomart10" href="<?php echo esc_url( admin_url( 'index.php?page=evo-changelog' ) ); ?>" style="align-self:flex-start"><?php esc_html_e( "See everything that's new", 'eventon' ); ?><?php echo $this->icon( 'arrow' ); ?></a>
				</section>
				<?php endif; ?>

				<section aria-labelledby="evow-gs-h">
					<h2 class="<?php echo self::HEAD; ?> evofz30 evomarb25" id="evow-gs-h"><?php esc_html_e( 'Get Started', 'eventon' ); ?></h2>
					<ol class="evow-hsteps">
						<?php $n = 0; foreach ( $steps as $key => $st ) : $n++; $done = $s[ $key ]; ?>
							<li class="<?php echo $done ? 'is-done' : ( $key === $next ? 'is-next' : '' ); ?> evodfx evofxdrc evogap10">
								<div class="evow-hstep-head evodfx evofxaic evogap15">
									<span class="<?php echo self::CIRCLE; ?>"><?php echo $done ? $this->icon( 'check' ) : (int) $n; ?><span class="screen-reader-text"><?php echo $done ? esc_html__( 'Done:', 'eventon' ) : ''; ?></span></span>
									<h3 class="<?php echo self::HEAD; ?> evofz18"><?php echo esc_html( $st[0] ); ?></h3>
								</div>
								<p class="evofz16 evolh14"><?php echo esc_html( $st[1] ); ?></p>
								<?php if ( 'page' === $key ) : ?>
									<button type="button" class="<?php echo self::BTN; ?> evomart5 <?php echo $key === $next ? 'glass sm' : 'outline'; ?>" data-copy="[add_eventon]"><?php echo esc_html( $st[2] ); ?></button>
								<?php elseif ( $key === $next ) : ?>
									<a class="<?php echo self::BTN; ?> glass sm evomart5" href="<?php echo esc_url( $st[3] ); ?>"><?php echo esc_html( $st[2] ); ?><?php echo $this->icon( 'arrow' ); ?></a>
								<?php else : ?>
									<a class="<?php echo self::LINK; ?> evomart5" href="<?php echo esc_url( $st[3] ); ?>" style="color:var(--w-ink)"><?php echo esc_html( $st[2] ); ?><?php echo $this->icon( 'arrow' ); ?></a>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ol>
					<p class="evomart20"><a class="<?php echo self::LINK; ?>" style="color:var(--w-ink)" href="<?php echo esc_url( admin_url( 'index.php?page=evo-getting-started' ) ); ?>"><?php esc_html_e( 'Open the full setup guide', 'eventon' ); ?><?php echo $this->icon( 'arrow' ); ?></a></p>
				</section>

				<nav class="evow-strip evow-help evow-glass evobr25 evopad25" aria-label="<?php esc_attr_e( 'Help and resources', 'eventon' ); ?>">
					<?php foreach ( $this->help_links() as $l ) echo $this->help_item( $l ); // escaped ?>
				</nav>

				<section class="evow-more evodfx evofxww evofxaic evofxjcsb evogap20">
					<div>
						<h2 class="<?php echo self::HEAD; ?> evofz30 evoclw evomarb5"><?php esc_html_e( 'Need more?', 'eventon' ); ?></h2>
						<p class="evofz18 evoclw evolh14"><?php esc_html_e( 'Upgrade to EventON and unlock its addons, like RSVP, Tickets, Front-end Submissions and Seat Charts.', 'eventon' ); ?></p>
					</div>
					<div class="evodfx evofxww evogap10">
						<a class="<?php echo self::BTN; ?> blue" href="<?php echo esc_url( admin_url( 'admin.php?page=eventon-extend' ) ); ?>"><?php esc_html_e( 'Why go pro?', 'eventon' ); ?></a>
						<a class="<?php echo self::BTN; ?> yellow" href="https://www.myeventon.com/addons/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Browse Addons', 'eventon' ); ?><?php echo $this->icon( 'ext' ); ?></a>
					</div>
				</section>
			</main>
			<?php $this->footer(); ?>
		</div>
		<?php
	}

	/* ------------------------------------------------------------------ */
	/*  Get Started                                                         */
	/* ------------------------------------------------------------------ */

	public function getting_started_screen() {
		$s     = $this->setup_status();
		$next  = $this->next_step( $s );
		$done  = count( array_filter( $s ) );
		$total = count( $s );
		$pct   = (int) round( $done / $total * 100 );
		$help  = $this->help_links();

		$cls = function ( $k ) use ( $s, $next ) { return $s[ $k ] ? 'is-done' : ( $k === $next ? 'is-next' : '' ); };
		$chip = function ( $k ) use ( $s, $next ) {
			if ( $s[ $k ] ) return '<span class="' . self::CHIP . ' done">' . esc_html__( 'Done', 'eventon' ) . '</span>';
			if ( $k === $next ) return '<span class="' . self::CHIP . ' next">' . esc_html__( 'Up next', 'eventon' ) . '</span>';
			return '';
		};
		$circle = function ( $k, $n ) use ( $s ) {
			return '<span class="' . self::CIRCLE . '">' . ( $s[ $k ] ? $this->icon( 'check' ) . '<span class="screen-reader-text">' . esc_html__( 'Done', 'eventon' ) . '</span>' : (int) $n ) . '</span>';
		};
		$btn = function ( $k ) use ( $next ) { return $k === $next ? 'yellow sm' : 'white'; };

		// shared class strings
		$card    = 'evow-card evobgclw evobr25 evopad25';
		$title   = 'evodfx evofxww evofxaic evogap10 evomarb10';
		$ticks   = 'evow-ticks evomart15 evomarb20';
		$tick    = 'evodfx evofxaifs evogap10 evow-muted evofz14';
		$actions = 'evodfx evofxww evofxaic evogap15';
		?>
		<div class="evow evow-start evodfx evofxdrc">
			<?php $this->topbar( 'evo-getting-started' ); ?>
			<main class="evow-main evodfx evofxdrc evofx_1 evow100p">

				<section class="evow-pagehead">
					<h1 class="<?php echo self::HEAD; ?> evofz36"><?php echo $done === $total ? esc_html__( 'Your calendar is live', 'eventon' ) : esc_html__( 'Setup guide to EventON Lite', 'eventon' ); ?></h1>
					<p class="evofz18 evow-muted evomart10"><?php esc_html_e( 'Three short steps. Each one ticks itself off as you finish it, so you can come back any time.', 'eventon' ); ?></p>
				</section>

				<div class="evow-meter evodfx evofxaic evogap20 evoff_1 evofw700 evofz14 evottu">
					<span><?php esc_html_e( 'Setup checklist', 'eventon' ); ?></span>
					<span class="track evofx_1 evobr50 evoofh" role="progressbar" aria-valuemin="0" aria-valuemax="<?php echo (int) $total; ?>" aria-valuenow="<?php echo (int) $done; ?>" aria-label="<?php esc_attr_e( 'Setup progress', 'eventon' ); ?>"><span class="fill evodb evoh100p evobr50" style="width:<?php echo esc_attr( $pct ); ?>%"></span></span>
					<span><?php echo esc_html( sprintf( __( '%1$d of %2$d done', 'eventon' ), $done, $total ) ); ?></span>
				</div>

				<div class="evow-cols">
					<ol class="evow-vsteps">

						<li class="<?php echo esc_attr( $cls( 'event' ) ); ?> evoposr">
							<?php echo $circle( 'event', 1 ); // escaped ?>
							<div class="<?php echo esc_attr( $card ); ?>">
								<div class="<?php echo esc_attr( $title ); ?>"><h2 class="<?php echo self::HEAD; ?> evofz24"><?php esc_html_e( 'Create your first event', 'eventon' ); ?></h2><?php echo $chip( 'event' ); ?></div>
								<p class="evow-muted"><?php esc_html_e( 'Go to Events › Add New. Give it a title, a start and end date and time, then publish. Everything else is optional:', 'eventon' ); ?></p>
								<ul class="<?php echo esc_attr( $ticks ); ?>">
									<li class="<?php echo esc_attr( $tick ); ?>"><span><strong><?php esc_html_e( 'Time options', 'eventon' ); ?></strong> — <?php esc_html_e( 'all day, hide end time, or repeat daily, weekly, monthly or yearly', 'eventon' ); ?></span></li>
									<li class="<?php echo esc_attr( $tick ); ?>"><span><strong><?php esc_html_e( 'Location', 'eventon' ); ?></strong> — <?php esc_html_e( 'saved once, reused anywhere, shown on a Google map', 'eventon' ); ?></span></li>
									<li class="<?php echo esc_attr( $tick ); ?>"><span><strong><?php esc_html_e( 'Organizer', 'eventon' ); ?></strong> — <?php esc_html_e( 'name and contact details on the event card', 'eventon' ); ?></span></li>
									<li class="<?php echo esc_attr( $tick ); ?>"><span><strong><?php esc_html_e( 'On click', 'eventon' ); ?></strong> — <?php esc_html_e( 'slide down details, open a lightbox, or go to a link', 'eventon' ); ?></span></li>
								</ul>
								<div class="<?php echo esc_attr( $actions ); ?>">
									<a class="<?php echo self::BTN; ?> <?php echo esc_attr( $btn( 'event' ) ); ?>" href="<?php echo esc_url( admin_url( 'post-new.php?post_type=ajde_events' ) ); ?>"><?php echo $this->icon( 'plus' ); ?><?php esc_html_e( 'Add new event', 'eventon' ); ?></a>
									<a class="<?php echo self::LINK; ?>" href="<?php echo esc_url( admin_url( 'edit.php?post_type=ajde_events' ) ); ?>"><?php esc_html_e( 'View all events', 'eventon' ); ?><?php echo $this->icon( 'arrow' ); ?></a>
								</div>
							</div>
						</li>

						<li class="<?php echo esc_attr( $cls( 'page' ) ); ?> evoposr">
							<?php echo $circle( 'page', 2 ); // escaped ?>
							<div class="<?php echo esc_attr( $card ); ?>">
								<div class="<?php echo esc_attr( $title ); ?>"><h2 class="<?php echo self::HEAD; ?> evofz24"><?php esc_html_e( 'Show the calendar on a page', 'eventon' ); ?></h2><?php echo $chip( 'page' ); ?></div>
								<p class="evow-muted"><?php esc_html_e( 'Pick a layout and copy its shortcode. Paste it into any page or post — in the block editor, add a Shortcode block first.', 'eventon' ); ?></p>
								<div class="evow-codes evomart15 evomarb20">
									<?php foreach ( $this->shortcodes() as $sc ) : ?>
										<div class="evow-code evodfx evofxdrc evogap10 evobr15 evopad15">
											<strong class="evofz14"><?php echo esc_html( $sc[0] ); ?></strong>
											<small class="evofz13 evow-muted"><?php echo esc_html( $sc[1] ); ?></small>
											<code class="evobgclw evobr8 evopad7"><?php echo esc_html( $sc[2] ); ?></code>
											<button type="button" class="evow-copy evobrn evobr50 evofz13 evocurp evoclw" data-copy="<?php echo esc_attr( $sc[2] ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Copy the %s shortcode', 'eventon' ), $sc[0] ) ); ?>"><?php esc_html_e( 'Copy', 'eventon' ); ?></button>
										</div>
									<?php endforeach; ?>
								</div>
								<div class="<?php echo esc_attr( $actions ); ?>">
									<a class="<?php echo self::BTN; ?> <?php echo esc_attr( $btn( 'page' ) ); ?>" href="<?php echo esc_url( admin_url( 'post-new.php?post_type=page' ) ); ?>"><?php echo $this->icon( 'plus' ); ?><?php esc_html_e( 'Create a page', 'eventon' ); ?></a>
									<a class="<?php echo self::LINK; ?>" href="<?php echo esc_url( $help['gen'][3] ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'More shortcode options', 'eventon' ); ?><?php echo $this->icon( 'arrow' ); ?></a>
								</div>
							</div>
						</li>

						<li class="<?php echo esc_attr( $cls( 'settings' ) ); ?> evoposr">
							<?php echo $circle( 'settings', 3 ); // escaped ?>
							<div class="<?php echo esc_attr( $card ); ?>">
								<div class="<?php echo esc_attr( $title ); ?>"><h2 class="<?php echo self::HEAD; ?> evofz24"><?php esc_html_e( 'Make it yours', 'eventon' ); ?></h2><?php echo $chip( 'settings' ); ?></div>
								<p class="evow-muted"><?php esc_html_e( 'In EventON Lite settings, make the calendar look like it belongs on your site, then save.', 'eventon' ); ?></p>
								<ul class="<?php echo esc_attr( $ticks ); ?>">
									<li class="<?php echo esc_attr( $tick ); ?>"><span><strong><?php esc_html_e( 'Appearance', 'eventon' ); ?></strong> — <?php esc_html_e( 'colors and fonts to match your theme', 'eventon' ); ?></span></li>
									<li class="<?php echo esc_attr( $tick ); ?>"><span><strong><?php esc_html_e( 'Language', 'eventon' ); ?></strong> — <?php esc_html_e( 'rename or translate any calendar text', 'eventon' ); ?></span></li>
									<li class="<?php echo esc_attr( $tick ); ?>"><span><strong><?php esc_html_e( 'Event card', 'eventon' ); ?></strong> — <?php esc_html_e( 'choose and order what shows when an event opens', 'eventon' ); ?></span></li>
									<li class="<?php echo esc_attr( $tick ); ?>"><span><strong><?php esc_html_e( 'Google Maps', 'eventon' ); ?></strong> — <?php esc_html_e( 'add your API key so location maps load', 'eventon' ); ?></span></li>
								</ul>
								<div class="<?php echo esc_attr( $actions ); ?>">
									<a class="<?php echo self::BTN; ?> <?php echo esc_attr( $btn( 'settings' ) ); ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=eventon' ) ); ?>"><?php echo $this->icon( 'cog' ); ?><?php esc_html_e( 'Open settings', 'eventon' ); ?></a>
								</div>
							</div>
						</li>
					</ol>

					<aside class="evow-side evow-help evodfx evofxdrc evogap10 evoposst">
						<h2 class="<?php echo self::HEAD; ?> evofz18 evomarb5"><?php esc_html_e( 'Need a hand?', 'eventon' ); ?></h2>
						<ul class="evow-sidelist">
							<?php foreach ( $help as $l ) echo '<li>' . $this->help_item( $l ) . '</li>'; // escaped ?>
						</ul>
						<div class="evobgclw evobr20 evopad20 evomart15">
							<h2 class="<?php echo self::HEAD; ?> evofz18"><?php esc_html_e( 'Ready for more?', 'eventon' ); ?></h2>
							<p class="evofz14 evow-muted evomart5 evomarb15">
								<a href="https://myeventon.com/full"><?php esc_html_e( 'EventON Full', 'eventon' ); ?></a>
								<?php esc_html_e( 'brings extended features and ability to use all EventON Addons for even more features.', 'eventon' ); ?>
							</p>
							<a class="<?php echo self::BTN; ?> blue sm" href="<?php echo esc_url( admin_url( 'admin.php?page=eventon-extend' ) ); ?>"><?php esc_html_e( 'Why go pro?', 'eventon' ); ?></a>
						</div>
					</aside>
				</div>
			</main>
			<?php $this->footer(); ?>
		</div>
		<?php
	}

	/* ------------------------------------------------------------------ */
	/*  What's New (formerly Changelog)                                     */
	/* ------------------------------------------------------------------ */

	private function find_readme() {
		$base = trailingslashit( AJDE_EVCAL_PATH );
		foreach ( array( 'readme.txt', 'README.txt', '__README.txt' ) as $name ) {
			if ( is_readable( $base . $name ) ) return $base . $name;
		}
		return '';
	}

	private function normalize_type( $label ) {
		$map = array(
			'added' => 'new', 'new' => 'new', 'add' => 'new',
			'fixed' => 'fixed', 'fix' => 'fixed', 'fixes' => 'fixed',
			'updated' => 'improved', 'update' => 'improved', 'improved' => 'improved', 'improvement' => 'improved',
			'changed' => 'improved', 'tweak' => 'improved', 'tweaked' => 'improved', 'enhanced' => 'improved',
			'removed' => 'removed', 'security' => 'security', 'dev' => 'dev', 'developer' => 'dev',
		);
		$label = strtolower( $label );
		return isset( $map[ $label ] ) ? $map[ $label ] : 'other';
	}

	/** Parse readme changelog into [ [version, date, items => [ [type, text] ] ] ] */
	private function get_changelog() {
		$cache_key = 'evo_whatsnew_' . md5( $this->version() );
		$cached    = get_transient( $cache_key );
		if ( is_array( $cached ) ) return $cached;

		$file = $this->find_readme();
		if ( ! $file ) return array();
		$raw = file_get_contents( $file );
		if ( false === $raw ) return array();

		$parts = preg_split( '/^==\s*Changelog\s*==\s*$/mi', $raw );
		if ( count( $parts ) < 2 ) return array();
		$log = preg_split( '/^==\s*[^=]+?\s*==\s*$/m', $parts[1] ); // stop at next == Section ==
		$log = $log[0];

		$types    = 'added|add|new|fixed|fix|fixes|updated|update|improved|improvement|changed|tweak|tweaked|enhanced|removed|security|dev|developer';
		$versions = array();
		$cur      = -1;

		foreach ( preg_split( '/\r\n|\r|\n/', $log ) as $line ) {
			$line = trim( $line );
			if ( '' === $line ) continue;

			if ( preg_match( '/^=+\s*(.+?)\s*=+$/', $line, $m ) ) {
				$heading    = $m[1];
				$versions[] = array(
					'version' => preg_match( '/\d+(?:\.\d+)+/', $heading, $vm ) ? $vm[0] : $heading,
					'date'    => preg_match( '/\(([^)]+)\)/', $heading, $dm ) ? $dm[1] : '',
					'items'   => array(),
				);
				$cur = count( $versions ) - 1;
				continue;
			}
			if ( $cur < 0 ) continue;

			$line = ltrim( $line, "*-• \t" );
			$type = 'other';
			if ( preg_match( '/^(' . $types . ')\s*[:\-–]\s*(.+)$/i', $line, $tm ) ) {
				$type = $this->normalize_type( $tm[1] );
				$line = $tm[2];
			}
			$versions[ $cur ]['items'][] = array( 'type' => $type, 'text' => $line );
		}

		set_transient( $cache_key, $versions, DAY_IN_SECONDS );
		return $versions;
	}

	/** Light markdown for one changelog line, escaped first */
	private function format_line( $text ) {
		$text = esc_html( $text );
		$text = preg_replace( '/`(.+?)`/', '<code>$1</code>', $text );
		$text = preg_replace( '/\*\*(.+?)\*\*/', '<strong>$1</strong>', $text );
		$text = preg_replace_callback( '/\[(.+?)\]\((.+?)\)/', function ( $m ) {
			return '<a href="' . esc_url( html_entity_decode( $m[2] ) ) . '" target="_blank" rel="noopener noreferrer">' . $m[1] . '</a>';
		}, $text );
		return $text;
	}

	private function type_labels() {
		return array(
			'new'      => __( 'New', 'eventon' ),
			'improved' => __( 'Improved', 'eventon' ),
			'fixed'    => __( 'Fixed', 'eventon' ),
			'security' => __( 'Security', 'eventon' ),
			'removed'  => __( 'Removed', 'eventon' ),
			'dev'      => __( 'Developers', 'eventon' ),
			'other'    => __( 'Other', 'eventon' ),
		);
	}

	private function type_label( $type ) {
		$l = $this->type_labels();
		return isset( $l[ $type ] ) ? $l[ $type ] : $l['other'];
	}

	/** Items ordered New → Improved → Fixed → … ; optional limit */
	private function sort_items( $items, $limit = 0 ) {
		$order = array_flip( array_keys( $this->type_labels() ) );
		foreach ( $items as $i => &$it ) $it['_i'] = $i;
		unset( $it );
		usort( $items, function ( $a, $b ) use ( $order ) {
			$d = $order[ $a['type'] ] - $order[ $b['type'] ];
			return $d ? $d : $a['_i'] - $b['_i'];
		} );
		return $limit ? array_slice( $items, 0, $limit ) : $items;
	}

	private function render_counts( $items ) {
		$counts = array();
		foreach ( $items as $it ) $counts[ $it['type'] ] = isset( $counts[ $it['type'] ] ) ? $counts[ $it['type'] ] + 1 : 1;
		echo '<span class="evow-counts evodfx evofxww evogap5">';
		foreach ( $this->type_labels() as $type => $label ) {
			if ( empty( $counts[ $type ] ) ) continue;
			echo '<span class="' . self::TYPE . ' t-' . esc_attr( $type ) . '">' . esc_html( $counts[ $type ] . ' ' . $label ) . '</span>';
		}
		echo '</span>';
	}

	private function render_items( $items ) {
		echo '<ul class="evow-items evodfx evofxdrc evomart10">';
		foreach ( $this->sort_items( $items ) as $it ) {
			echo '<li class="t-' . esc_attr( $it['type'] ) . ' evofz14 evopad5-0"><span class="' . self::TYPE . '">' . esc_html( $this->type_label( $it['type'] ) ) . '</span><span>' . $this->format_line( $it['text'] ) . '</span></li>'; // escaped in format_line
		}
		echo '</ul>';
	}

	private function anchor( $version ) {
		return 'v-' . sanitize_title( str_replace( '.', '-', $version ) );
	}

	public function changelog_screen() {
		$log     = $this->get_changelog();
		$latest  = $log ? $log[0] : null;
		$current = $this->version();
		$is_cur  = $latest && version_compare( $current, $latest['version'], '>=' );
		$online  = 'https://wordpress.org/plugins/eventon-lite/#developers';
		$card    = 'evow-card evow-release evobgclw evobr20 evopad20';
		?>
		<div class="evow evow-new evodfx evofxdrc">
			<?php $this->topbar( 'evo-changelog' ); ?>
			<main class="evow-main evodfx evofxdrc evofx_1 evow100p">

				<section class="evow-newhead evodfx evofxww evofxaic evofxjcsb evogap20">
					<div class="evow-pagehead">
						<h1 class="<?php echo self::HEAD; ?> evofz36"><?php esc_html_e( "What's new in EventON Lite", 'eventon' ); ?></h1>
						<p class="evofz18 evow-muted evomart10"><?php esc_html_e( "Every update in plain words: what's new, what got better and what we fixed.", 'eventon' ); ?></p>
					</div>
					<?php if ( $latest ) : ?>
						<aside class="evow-vcard evodfx evofxaic evogap20 evobgclw evobr20 evoposr evoofh" aria-label="<?php esc_attr_e( 'Latest version', 'eventon' ); ?>">
							<div class="num evodfx evofxdrc evopadr20 evoborderr">
								<span class="lbl evoff_1 evofw700 evofz12 evottu evow-muted"><?php esc_html_e( 'Latest version', 'eventon' ); ?></span>
								<b class="evoff_1 evofz42 evolh1"><?php echo esc_html( $latest['version'] ); ?></b>
							</div>
							<div class="evodfx evofxdrc evofxaifs evogap10">
								<?php if ( $latest['date'] ) : ?><span class="evofz14 evow-muted"><?php echo esc_html( sprintf( __( 'Released %s', 'eventon' ), $latest['date'] ) ); ?></span><?php endif; ?>
								<?php if ( $is_cur ) : ?><span class="<?php echo self::CHIP; ?> done"><?php echo $this->icon( 'check' ); ?><?php esc_html_e( "You're up to date", 'eventon' ); ?></span>
								<?php elseif ( $current ) : ?><a class="<?php echo self::CHIP; ?> next" href="<?php echo esc_url( admin_url( 'plugins.php' ) ); ?>"><?php echo esc_html( sprintf( __( 'You have %s — update', 'eventon' ), $current ) ); ?></a><?php endif; ?>
							</div>
						</aside>
					<?php endif; ?>
				</section>

				<?php if ( ! $latest ) : ?>
					<div class="evow-card evobgclw evobr25 evopad25">
						<h2 class="<?php echo self::HEAD; ?> evofz24"><?php esc_html_e( 'Release notes are not available right now', 'eventon' ); ?></h2>
						<p class="evomart5 evomarb20"><?php esc_html_e( 'We could not find the changelog in the plugin folder. You can always read it online.', 'eventon' ); ?></p>
						<a class="<?php echo self::BTN; ?> yellow sm" href="<?php echo esc_url( $online ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'View changelog online', 'eventon' ); ?><?php echo $this->icon( 'ext' ); ?></a>
					</div>
				<?php else : ?>
					<div class="evodfx evofxdrc evogap10">
						<article class="<?php echo esc_attr( $card ); ?>" id="<?php echo esc_attr( $this->anchor( $latest['version'] ) ); ?>">
							<div class="evodfx evofxww evofxaic evogap10">
								<h2 class="<?php echo self::HEAD; ?> evofz24"><?php echo esc_html( sprintf( __( 'Version %s', 'eventon' ), $latest['version'] ) ); ?></h2>
								<?php $this->render_counts( $latest['items'] ); ?>
							</div>
							<?php $this->render_items( $latest['items'] ); ?>
						</article>

						<?php foreach ( array_slice( $log, 1 ) as $rel ) : ?>
							<details class="<?php echo esc_attr( $card ); ?>" id="<?php echo esc_attr( $this->anchor( $rel['version'] ) ); ?>">
								<summary>
									<h2 class="<?php echo self::HEAD; ?> evofz18"><?php echo esc_html( $rel['version'] ); ?></h2>
									<?php if ( $rel['date'] ) : ?><span class="evofz14 evow-muted"><?php echo esc_html( $rel['date'] ); ?></span><?php endif; ?>
									<?php $this->render_counts( $rel['items'] ); ?>
									<span class="chev evodfx evofxaic evofxjcc evobr50p"><?php echo $this->icon( 'chev' ); ?></span>
								</summary>
								<?php $this->render_items( $rel['items'] ); ?>
							</details>
						<?php endforeach; ?>

						<p class="evotac evomart10"><a class="<?php echo self::LINK; ?>" href="<?php echo esc_url( $online ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Full history on WordPress.org', 'eventon' ); ?><?php echo $this->icon( 'arrow' ); ?></a></p>
					</div>
				<?php endif; ?>
			</main>
			<?php $this->footer(); ?>
		</div>
		<?php
	}

	/* ------------------------------------------------------------------ */
	/*  Activation redirect                                                 */
	/* ------------------------------------------------------------------ */

	public function welcome() {
		if ( ! get_transient( '_evo_activation_redirect' ) ) return;
		delete_transient( '_evo_activation_redirect' );

		if ( get_option( '_evo_needs_update' ) == 1 ) return;
		if ( is_network_admin() || isset( $_GET['activate-multi'] ) || defined( 'IFRAME_REQUEST' ) ) return;
		if ( isset( $_GET['action'] ) && 'upgrade-plugin' === $_GET['action'] && isset( $_GET['plugin'] ) && strstr( $_GET['plugin'], 'eventon.php' ) ) return;

		// update dynamic styles file for eventon
		EVO()->evo_admin->generate_dynamic_styles_file();

		wp_safe_redirect( admin_url( 'index.php?page=evo-about' ) );
		exit;
	}
}

new EVO_Welcome_Page();