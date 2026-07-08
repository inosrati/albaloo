=== Albaloo ===

Contributors: inosrati
Requires at least: 6.5
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 2.0.0
License: GNU General Public License v2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html
Tags: e-commerce, full-site-editing, block-patterns, translation-ready, rtl-language-support, custom-colors, custom-logo, featured-images

Albaloo یک قالب بلاکی (Full Site Editing) سبک، سریع و کاملاً راست‌به‌چپ برای وردپرس است که به‌طور ویژه برای فروشگاه‌های ووکامرس فارسی طراحی شده است.

== Description ==

Albaloo is a lightweight, fast, fully right-to-left (RTL) block theme built for WordPress Full Site Editing and WooCommerce, part of the Albaloo online-education platform. It ships with a Persian-first design driven by the IRANSansX variable webfont (loaded centrally by the Albaloo Core plugin), curated block patterns (hero, featured products, store features) and complete WooCommerce templates (shop, product, cart, checkout, product search).

ویژگی‌ها:

* پشتیبانی کامل از ویرایشگر سایت (FSE) و theme.json نسخه ۳
* راست‌به‌چپ (RTL) و فارسی به‌صورت پیش‌فرض با فونت متغیر ایران‌سنس (IRANSansX) که افزونه‌ی Albaloo Core به‌صورت مرکزی بارگذاری می‌کند (با وزیرمتن به‌عنوان جایگزین)
* سازگار با ووکامرس: قالب فروشگاه، صفحه محصول، سبد خرید، تسویه‌حساب و نتایج جستجوی محصول
* الگوهای بلاکی آماده: بخش قهرمان، محصولات ویژه، مزایای فروشگاه
* پالت رنگ، تایپوگرافی سیال و مقیاس فاصله‌گذاری قابل تنظیم
* بهینه برای سرعت؛ بیشتر استایل‌ها از طریق theme.json مدیریت می‌شوند

== Installation ==

1. پوشه `albaloo` را در مسیر `wp-content/themes/` قرار دهید.
2. از پیشخوان وردپرس به بخش «نمایش > پوسته‌ها» بروید و «Albaloo» را فعال کنید.
3. برای امکانات فروشگاهی، افزونه WooCommerce را نصب و فعال کنید.
4. با «نمایش > ویرایشگر» می‌توانید سربرگ، پابرگ و قالب‌ها را شخصی‌سازی کنید.

== Frequently Asked Questions ==

= آیا این قالب به ووکامرس نیاز دارد؟ =

خیر، قالب بدون ووکامرس هم به‌عنوان یک قالب بلاگ/سایت معمولی کار می‌کند، اما قالب‌ها و الگوهای فروشگاهی تنها با فعال بودن WooCommerce نمایش داده می‌شوند.

= چطور فونت را تغییر دهم؟ =

فونت پیش‌فرض ایران‌سنس (IRANSansX) است که توسط افزونه‌ی Albaloo Core بارگذاری می‌شود. از بخش «سبک‌ها» در ویرایشگر سایت می‌توانید فونت را به وزیرمتن یا فونت سیستمی تغییر دهید. برای استفاده از حالت‌های نقطه‌ی فارسی، کلاس `dots-1` تا `dots-8` را در بخش Advanced بلاک به کار ببرید.

== Copyright ==

Albaloo, (C) 2024 Ismail Nosrati
Albaloo is distributed under the terms of the GNU GPL.

Vazirmatn font
Copyright 2018-2024 The Vazirmatn Project Authors (https://github.com/rastikerdar/vazirmatn)
License: SIL Open Font License, 1.1 — https://scripts.sil.org/OFL
Source: https://github.com/rastikerdar/vazirmatn

IRANSansX (IRANSans Variable) font
Proprietary font by Fontiran (https://fontiran.com). NOT GPL-licensed.
Bundled and loaded by the Albaloo Core plugin. See
plugins/albaloo-core/assets/fonts/LICENSE-IRANSansX.txt before redistributing.

== Changelog ==

= 2.0.0 =
* ری‌برند به «آلبالو».
* اتصال فونت پیش‌فرض قالب به فونت متغیر ایران‌سنس (IRANSansX) که افزونه‌ی Albaloo Core به‌صورت مرکزی با هندل `albaloo-font` بارگذاری می‌کند (با وزیرمتن به‌عنوان جایگزین).

= 1.1.0 =
* افزودن منوی مدیریت واحد «قالب آلبالو» در پیشخوان با صفحه‌ی پیشخوان و دسترسی سریع.
* فراهم‌کردن نقطه‌ی اتصال برای افزونه‌های همراه (ثابت `ALBALOO_ADMIN_MENU_SLUG` و اکشن `albaloo_admin_menu`) تا صفحاتشان زیرِ همین منو ثبت شوند.

= 1.0.0 =
* Initial release.
