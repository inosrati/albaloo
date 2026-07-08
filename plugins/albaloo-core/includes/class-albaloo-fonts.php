<?php
/**
 * ماژول فونت افزونه‌ی Albaloo Core.
 *
 * فونت متغیر ایران‌سنس (IRANSansX) را به‌صورت مرکزی و «یک‌بار» برای کل سایت ثبت
 * می‌کند: فرانت، پیشخوان، ویرایشگر بلاک و صفحه‌ی ورود. ثبت با یک هندلِ ثابت
 * (ALBALOO_FONT_HANDLE) انجام می‌شود تا قالب و سایر افزونه‌ها بتوانند آن را
 * به‌عنوان وابستگی اعلام کنند و مرورگر فایل فونت را فقط یک‌بار دانلود کند.
 *
 * فونت «متغیر» است؛ یک فایل شامل کل بازه‌ی وزن (۱۰۰ تا ۱۰۰۰) و نیز محور «DOTS»
 * (۰ تا ۸) برای حالت‌های مختلف نقطه‌ی حروف فارسی. کلاس‌های کمکی dots-0..dots-8
 * در فایل CSS مشترک تعریف شده‌اند.
 *
 * @package Albaloo_Core
 */

// جلوگیری از دسترسی مستقیم به فایل.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Albaloo_Core_Fonts {

	/**
	 * نام خانواده‌ی فونت (مطابق نامِ داخل @font-face و theme.json قالب).
	 */
	const FONT_FAMILY = 'IRANSansX';

	public function __construct() {
		// فرانت‌اند.
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_font' ) );
		// پیشخوان مدیریت.
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin' ) );
		// ویرایشگر بلاک (هم در فرانت و هم داخل آیفریمِ ویرایشگر).
		add_action( 'enqueue_block_assets', array( $this, 'enqueue_font' ) );
		// صفحه‌ی ورود / ثبت‌نام.
		add_action( 'login_enqueue_scripts', array( $this, 'enqueue_login' ) );

		// preload فایل فونت برای شروع سریع‌تر رندر.
		add_action( 'wp_head', array( $this, 'preload_tag' ), 1 );
		add_action( 'admin_head', array( $this, 'preload_tag' ), 1 );
		add_action( 'login_head', array( $this, 'preload_tag' ), 1 );
	}

	/**
	 * آدرس فایل CSS مشترکِ فونت (شامل @font-face و کلاس‌های dots).
	 *
	 * @return string
	 */
	private function stylesheet_url() {
		return ALBALOO_CORE_URL . 'assets/fonts/iransans.css';
	}

	/**
	 * آدرس فایل woff2 فونت (برای preload).
	 *
	 * @return string
	 */
	private function woff2_url() {
		return ALBALOO_CORE_URL . 'assets/fonts/IRANSansXV.woff2';
	}

	/**
	 * ثبت هندلِ استایلِ فونت (فقط یک‌بار).
	 *
	 * @return void
	 */
	private function register() {
		if ( ! wp_style_is( ALBALOO_FONT_HANDLE, 'registered' ) ) {
			wp_register_style(
				ALBALOO_FONT_HANDLE,
				$this->stylesheet_url(),
				array(),
				ALBALOO_CORE_VERSION
			);
		}
	}

	/**
	 * بارگذاری فونت (فرانت و ویرایشگر).
	 *
	 * @return void
	 */
	public function enqueue_font() {
		$this->register();
		wp_enqueue_style( ALBALOO_FONT_HANDLE );
	}

	/**
	 * بارگذاری فونت در پیشخوان + اعمال فونت روی رابط مدیریت.
	 *
	 * @return void
	 */
	public function enqueue_admin() {
		$this->register();
		wp_enqueue_style( ALBALOO_FONT_HANDLE );

		$stack = '"' . self::FONT_FAMILY . '", Vazirmatn, Tahoma, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif';
		$css   = 'body.wp-admin,.wp-admin .wp-core-ui,#adminmenu,#wpadminbar,.wp-admin #wpbody-content,.wp-admin .wp-heading-inline,.wp-admin .wrap{font-family:' . $stack . '}';
		wp_add_inline_style( ALBALOO_FONT_HANDLE, $css );
	}

	/**
	 * بارگذاری فونت در صفحه‌ی ورود + اعمال آن روی فرم ورود.
	 *
	 * @return void
	 */
	public function enqueue_login() {
		$this->register();
		wp_enqueue_style( ALBALOO_FONT_HANDLE );

		$stack = '"' . self::FONT_FAMILY . '", Vazirmatn, Tahoma, sans-serif';
		wp_add_inline_style( ALBALOO_FONT_HANDLE, 'body.login,body.login #login form,body.login label,body.login .button{font-family:' . $stack . '}' );
	}

	/**
	 * چاپ تگ preload برای فایل فونت (نیازمند crossorigin چون فونت است).
	 *
	 * @return void
	 */
	public function preload_tag() {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin="anonymous" />' . "\n",
			esc_url( $this->woff2_url() )
		);
	}
}
