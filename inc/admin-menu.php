<?php
/**
 * منوی مدیریت قالب Albaloo.
 *
 * یک منوی سطح‌بالای واحد در پیشخوان می‌سازد و یک «نقطه‌ی اتصال» برای افزونه‌های
 * همراه فراهم می‌کند تا صفحاتشان را به‌جای منوی مجزا، زیرِ همین منو ثبت کنند.
 *
 * افزونه‌ها می‌توانند به دو روش زیرمنو اضافه کنند:
 *   1) استفاده از ثابت ALBALOO_ADMIN_MENU_SLUG به‌عنوان والدِ add_submenu_page().
 *   2) هوک‌شدن به اکشن 'albaloo_admin_menu' که اسلاگ والد را پاس می‌دهد.
 *
 * برای اطمینان از اینکه منوی قالب قبل از افزونه‌ها ثبت شده، افزونه‌ها باید
 * روی 'admin_menu' با اولویت بزرگ‌تر از ۱۰ (مثلاً ۲۰) زیرمنو اضافه کنند.
 *
 * @package Albaloo
 * @since   1.1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * اسلاگ منوی سطح‌بالای قالب؛ افزونه‌ها از این به‌عنوان والد استفاده می‌کنند.
 */
if ( ! defined( 'ALBALOO_ADMIN_MENU_SLUG' ) ) {
	define( 'ALBALOO_ADMIN_MENU_SLUG', 'albaloo-dashboard' );
}

if ( ! function_exists( 'albaloo_register_admin_menu' ) ) {
	/**
	 * ثبت منوی سطح‌بالای قالب و زیرمنوهای اختصاصی آن.
	 *
	 * @return void
	 */
	function albaloo_register_admin_menu() {
		add_menu_page(
			__( 'قالب آلبالو', 'albaloo' ),
			__( 'قالب آلبالو', 'albaloo' ),
			'edit_theme_options',
			ALBALOO_ADMIN_MENU_SLUG,
			'albaloo_render_dashboard_page',
			'dashicons-store',
			59
		);

		add_submenu_page(
			ALBALOO_ADMIN_MENU_SLUG,
			__( 'پیشخوان قالب', 'albaloo' ),
			__( 'پیشخوان', 'albaloo' ),
			'edit_theme_options',
			ALBALOO_ADMIN_MENU_SLUG,
			'albaloo_render_dashboard_page'
		);

		/**
		 * به افزونه‌های همراه اجازه می‌دهد صفحاتشان را زیرِ منوی قالب ثبت کنند.
		 *
		 * @param string $parent_slug اسلاگ منوی والد قالب.
		 */
		do_action( 'albaloo_admin_menu', ALBALOO_ADMIN_MENU_SLUG );
	}
}
add_action( 'admin_menu', 'albaloo_register_admin_menu' );

if ( ! function_exists( 'albaloo_render_dashboard_page' ) ) {
	/**
	 * صفحه‌ی پیشخوان قالب: خوش‌آمد، لینک‌های سریع و افزونه‌های متصل‌شده.
	 *
	 * @return void
	 */
	function albaloo_render_dashboard_page() {
		if ( ! current_user_can( 'edit_theme_options' ) ) {
			return;
		}
		$theme = wp_get_theme();
		?>
		<div class="wrap" dir="rtl">
			<h1><?php esc_html_e( 'قالب آلبالو', 'albaloo' ); ?></h1>
			<p style="max-width:640px;">
				<?php
				printf(
					/* translators: %s: شماره نسخه قالب */
					esc_html__( 'به پیشخوان قالب فروشگاهی آلبالو خوش آمدید (نسخه %s). از این‌جا به تنظیمات قالب و افزونه‌های همراه دسترسی دارید.', 'albaloo' ),
					esc_html( $theme->get( 'Version' ) )
				);
				?>
			</p>

			<h2><?php esc_html_e( 'دسترسی سریع', 'albaloo' ); ?></h2>
			<p>
				<a class="button button-primary" href="<?php echo esc_url( admin_url( 'site-editor.php' ) ); ?>">
					<?php esc_html_e( 'ویرایشگر سایت', 'albaloo' ); ?>
				</a>
				<a class="button" href="<?php echo esc_url( admin_url( 'site-editor.php?path=%2Fwp_template' ) ); ?>">
					<?php esc_html_e( 'قالب‌ها (Templates)', 'albaloo' ); ?>
				</a>
				<a class="button" href="<?php echo esc_url( admin_url( 'themes.php?page=gutenberg-edit-site' ) ); ?>">
					<?php esc_html_e( 'سبک‌ها و رنگ‌ها', 'albaloo' ); ?>
				</a>
				<?php if ( class_exists( 'WooCommerce' ) ) : ?>
					<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=wc-admin' ) ); ?>">
						<?php esc_html_e( 'ووکامرس', 'albaloo' ); ?>
					</a>
				<?php endif; ?>
			</p>

			<h2><?php esc_html_e( 'افزونه‌های همراه', 'albaloo' ); ?></h2>
			<p style="max-width:640px;">
				<?php esc_html_e( 'صفحات تنظیماتِ افزونه‌های سازگار با آلبالو در همین منو (سمت راست) زیرِ «قالب آلبالو» نمایش داده می‌شوند.', 'albaloo' ); ?>
			</p>
			<?php
			/**
			 * به افزونه‌ها اجازه می‌دهد محتوا/کارت خود را در صفحه‌ی پیشخوان قالب نمایش دهند.
			 */
			do_action( 'albaloo_dashboard_content' );
			?>
		</div>
		<?php
	}
}
