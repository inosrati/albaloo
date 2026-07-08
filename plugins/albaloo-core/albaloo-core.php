<?php
/**
 * Plugin Name: Albaloo Core
 * Plugin URI:  https://github.com/inosrati/albaloo
 * Description: افزونه‌ی هسته‌ی پلتفرم آلبالو. قابلیت‌ها به‌صورت ماژول ارائه می‌شوند: فونت متغیر ایران‌سنس (IRANSansX) که یک‌بار و به‌صورت مرکزی برای کل سایت (فرانت، پیشخوان و ویرایشگر) بارگذاری می‌شود، و ماژول امنیت فروشگاه. تمام صفحات این افزونه زیرِ منوی واحد «قالب آلبالو» نمایش داده می‌شوند.
 * Version:     1.0.0
 * Author:      Ismail Nosrati
 * Author URI:  https://github.com/inosrati
 * Text Domain: albaloo-core
 * Domain Path: /languages
 * License:     GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 *
 * @package Albaloo_Core
 */

// جلوگیری از دسترسی مستقیم به فایل.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'ALBALOO_CORE_VERSION' ) ) {
	define( 'ALBALOO_CORE_VERSION', '1.0.0' );
}

// مسیر فایل اصلی افزونه؛ برای هوک‌های فعال‌سازی/غیرفعال‌سازی ماژول‌ها استفاده می‌شود.
if ( ! defined( 'ALBALOO_CORE_FILE' ) ) {
	define( 'ALBALOO_CORE_FILE', __FILE__ );
}

if ( ! defined( 'ALBALOO_CORE_DIR' ) ) {
	define( 'ALBALOO_CORE_DIR', plugin_dir_path( __FILE__ ) );
}

if ( ! defined( 'ALBALOO_CORE_URL' ) ) {
	define( 'ALBALOO_CORE_URL', plugin_dir_url( __FILE__ ) );
}

/**
 * هندل استایلِ فونت مشترک ایران‌سنس.
 *
 * قالب آلبالو و هر افزونه‌ی دیگری می‌توانند این هندل را به‌عنوان وابستگی
 * (dependency) اعلام کنند تا فونت دقیقاً یک‌بار و پیش از دارایی خودشان بارگذاری شود:
 *
 *     wp_enqueue_style( 'my-handle', $src, array( ALBALOO_FONT_HANDLE ) );
 */
if ( ! defined( 'ALBALOO_FONT_HANDLE' ) ) {
	define( 'ALBALOO_FONT_HANDLE', 'albaloo-font' );
}

// بارگذاری ماژول‌ها.
require_once ALBALOO_CORE_DIR . 'includes/class-albaloo-fonts.php';
require_once ALBALOO_CORE_DIR . 'includes/class-albaloo-security.php';

// نمونه‌سازی در زمانِ include (پیش از اکشن plugins_loaded) تا هوک‌های فعال‌سازی
// افزونه و نیز handle_custom_login_url (روی plugins_loaded) درست ثبت شوند.
new Albaloo_Core_Fonts();
new Albaloo_Core_Security();
