=== WP Email Template  ===
Contributors: a3rev, nguyencongtuan
Tags: wordpress email template, wordpress email, email, email template, contact, contact forms,  wp e-commerce email, woocommerce email, contact form 7, e-commerce email, comment forms, comments, forms
Requires at least: 6.0
Tested up to: 7.2
Stable tag: 2.8.9
License: GPLv3
License URI: http://www.gnu.org/licenses/gpl-3.0.html

Add a beautiful HTML Template to all WordPress and plugin generated emails. Send email options - SMTP, Gmail, Mandrill, SparkPost, GoDaddy Hosting supported.

== Description ==

WP Email Template 2 things - beautifully

1. Applies a responsive, customizable, optimized HTML email template to every email sent from your WordPress site including plugin generated emails.

2. Gets your beautiful / professional emails delivered. Easily Configure advanced email sending providers with any of these supported providers

* SMTP via your server
* Gmail SMTP
* Mandrill (API or SMTP)
* SparkPost (HTTP API or SMTP API)

= EMAIL TEMPLATE =

The plugin applies a HTML template to email sent from your WordPress site. The Template is optimized to show your HTML emails perfectly in the10 most popular email browsers.

* Apple iOS Devices
* MS Outlook
* Hotmail
* Apple Mail
* Yahoo! Mail
* Google Gmail
* Android Devices
* Windows Live Desktop
* Mozilla Thunderbird

= TEMPLATE EDIT OPTIONS =

* Option to Turn the Template ON | OFF. OFF to just use the plugin use to set up wp email sender without using the template (see below).
* Dynamic Template Width - admin can edit the 600px default width of the Template.
* Template Background colour selector
* Background Pattern ON | OFF setting.
* Upload and position Email Template Header image
* Header Image container background, border, and padding settings.
* Footer - add email template custom footer content via the WordPress editor.
* Follow us on - add links to social media site where users can follow you.
* Many more dynamic style options available in the Pro version.


= EMAIL SENDING OPTIONS =

The biggest issue users have are:

* Email Spammers make successful email delivery a very complicated and specialized function.
* WordPress by default uses your web hosts local mail server to send all WordPress and plugin generated emails.
* Emails sent from a web host local mail server have poor delivery rates because they have very little or no reputation.
* Configuring any type of email delivery provider will improve email delivery rates.

Every different Email Provider requires another plugin to configure. For example here are just a few of the available choices.

* Send Email via SMTP - [WP SMTP Mail](http://http://wordpress.org/plugins/wp-mail-smtp/), [WP SMPT](http://wordpress.org/plugins/wp-smtp/), [Easy WP SMTP](http://wordpress.org/plugins/easy-wp-smtp/)
* Send Email via Gmail SMTP - [SendPress Lite](http://wordpress.org/plugins/sendpress/) and any SMTP plugin if you know what you are doing.
* Send Email via Mandrill - [wpMandrill](http://wordpress.org/plugins/wpmandrill/)
* Send Email via SparkPost - [SparkPost](https://wordpress.org/plugins/sparkpost/)
* Send via WordPress default 'local mail server' if using GoDaddy Hosting - Auto Config WordPress default Email Sending - [SendPress Lite](http://wordpress.org/plugins/sendpress/)

At a3rev we want users to be able to

1. Create a Beautiful / Professional HTML Email template.
2. Auto apply that template to all emails sent from WordPress and installed plugins.
3. Easily configure a sending provider to get those emails delivered.
4. Do it all with one plugin, quickly and easily.

That is why we have added the Email Sending Provider Configuration Options so you can do all of that with just one plugin - WP Email Template.

= EMAIL FROM PLUGINS =

WP Email Template will not work with any plugin that:

1. Applies it's own HTML Email Template (WP Email Template is still applied but the 2 together will look bad).
2. Send it's emails via the php() function. WP Email Template is applied to all mail that goes through wp_mail()

Some of the better known plugins of the 1,000's of plugins that WP Email Template works beautifully with.

* Gravity Forms - see the screen shots - looks sensational with the default Gravity style.
* Contact Form 7 - see the screenshots
* Formidable Forms - both Lite and Pro Versions of that plugin
* WooCommerce - Version 2.3.9 and backward compatible to version 2.1.0. By default the plugin ignores WooCommerce email output - but you can choose to apply your WordPress Email Template to all Woocomerce emails to give you consistent branding across your entire site.
* WP e-Commerce - applies the template to every store generated email to customers and admins
* WP Mail SMPT - WP Email Template does not interfere with the way any WordPress or any plugin handles email output - it just applies the template to any output content.
* BackupBuddy - I love it when even my admin emails are branded - see the screenshots
* Wordfence - Branded security emails - nice.

= PREMIUM VERSION =

For those who want more advanced features there is a Premium version. View addition features at [WP EMAIL TEMPLATE PREMIUM](http://a3rev.com/shop/wp-email-template/)

= CONTRIBUTE =

When you download WP Email Template, you join our the a3rev Software community. Regardless of if you are a WordPress beginner or experienced developer if you are interested in contributing to the future development of this plugin head over to the WP Email Template public [GitHub Repository](https://github.com/a3rev/wp-email-template-lite) to find out how you can contribute.

Want to add a new language to WP Email Template! You can contribute via [translate.wordpress.org](https://translate.wordpress.org/projects/wp-plugins/wp-email-template)


== Installation ==

= Minimum Requirements =

* PHP version 7.4 or greater is recommended
* MySQL version 5.6 or greater is recommended

= Automatic installation =

Automatic installation is the easiest option as WordPress handles the file transfers itself and you don't even need to leave your web browser. To do an automatic install of WP Email Template, log in to your WordPress admin panel, navigate to the Plugins menu and click Add New.

In the search field type "WP Email Template" and click Search Plugins. Once you have found our plugin you can install it by simply clicking Install Now. After clicking that link you will be asked if you are sure you want to install the plugin. Click yes and WordPress will automatically complete the installation.

= Manual installation =

The manual installation method involves down loading our plugin and uploading it to your web server via your favorite FTP application.

1. Download the plugin file to your computer and unzip it
2. Using an FTP program, or your hosting control panel, upload the unzipped plugin folder to your WordPress installations wp-content/plugins/ directory.
3. Activate the plugin from the Plugins menu within the WordPress admin.


== Screenshots ==

1. WordPress blog comment notifications with the WP Email Template
2. Gravity Form email output with the WP Email Template
3. Contact Form 7 email output with the WP Email Template
4. WP e-Commerce Purchase Report with WP Email Template
5. WP Email Template applies to all email notifications generated from installed plugins to customers and admins e.g. BackupBuddy

== Usage ==

1. Install and activate the plugin

2. Go to WP Email menu on your wp-admin dashboard.

3. Go to the Template sub menu and add your template styling

4. Go to the Send WP Mail sub menu and configure your preferred email sending provider.

5. Enjoy.


== Changelog ==

= 2.8.9 - 2026/12/22 =
* This maintenance release has security hardening and bug fixes - please run this update now.
* Security - Tighten input and permission checks and escape output in the email template and the email sending options
* Fix - The plain text version of an email is now always made from that same email when several emails are sent together
* Fix - Errors returned by Mandrill and SparkPost are now handled and shown to administrators
* Fix - An email that Mandrill has queued or scheduled counts as sent, and one it has rejected is shown to administrators
* Fix - An email with an attachment that can't be found is now sent without that file by the Mandrill and SparkPost API, the same as WordPress does
* Fix - An emoji in a plain text email stays as it is when several emails are sent together
* Tweak - A plain text email that does not use the template is now sent as plain text, the same as WordPress does, with every sending option including the Mandrill and SparkPost API. A plugin that sends HTML emails has to declare the text/html content type
* Tweak - The clean up on deletion option also removes the saved SparkPost settings and the last sending error

= 2.8.8 - 2026/12/10 =
* Fix - WordPress 7.2: the a3 menu icon in the admin sidebar now lines up with its label instead of sitting too high
* Tweak - The admin menu stylesheet now loads with the plugin version, so browsers fetch the updated file after each update
* Tweak - Tested for compatibility with WordPress 7.2
* Tweak - Tested for compatibility with WooCommerce 11.3

= 2.8.7 - 2026/07/02 =
* Security - Add nonce verification to the send-test-email settings action
* Security - Remove the SSL-verification bypass on outbound Google API requests
* Tweak - Escape uploader hidden-field values and email header output

= 2.8.6 - 2026/03/31 =
* This maintenance release has bug fixes and compatibility with WordPress 7.0
* Tweak - Tested for compatibility with WordPress 7.0
* Tweak - Tested for compatibility with WooCommerce 10.6
* Tweak - Improved plugin initialization sequence for better reliability
* Fix - Resolved PHP warnings on image size registration when settings are not yet saved
* Fix - Resolved admin interface loading issue on taxonomy edit pages
* Framework - Updated LESS compiler for compatibility with PHP 8.2 onwards

= 2.8.5 - 2025/12/02 =
* This release has compatibility with WordPress 6.9.0, WooCommerce 10.3.5 plus apply HTML API for email content.
* Tweak - Tested for compatibility with WordPress 6.9.0
* Tweak - Tested for compatibility with WooCommerce 10.3.5
* Tweak - Apply HTML API for email content.

= 2.8.4 - 2025/09/09 =
* This release has a security vulnerability patch, plus compatibility with WordPress 6.8.2 and WooCommerce 10.1.2.
* Tweak - Tested for compatibility with WordPress 6.8.2
* Tweak - Tested for compatibility with WooCommerce 10.1.2
* Security - Fixed a Cross-Site Request Forgery (CSRF) vulnerability in AJAX requests

= 2.8.3 - 2024/07/13 =
* This release has various tweaks for compatibility with WordPress 6.6 and WooCommerce 8.9.3.
* Tweak - Tested for compatibility with WordPress 6.6
* Tweak - Tested for compatibility with WooCommerce 8.9.3

= Earlier versions =

The full changelog, back to 1.0.0, is in [changelog.txt](https://plugins.svn.wordpress.org/wp-email-template/trunk/changelog.txt).

== Upgrade Notice ==

= 2.8.9 =
This release includes security hardening for the email template and the email sending options.

= 2.8.8 =
This maintenance release fixes the position of the a3 menu icon in the admin sidebar on WordPress 7.2, and has compatibility with WordPress 7.2 and WooCommerce 11.3.

= 2.8.7 =
This release includes security hardening for the plugin settings pages.

= 2.8.6 =
This maintenance release has bug fixes and compatibility with WordPress 7.0

= 2.8.5 =
This release has compatibility with WordPress 6.9.0, WooCommerce 10.3.5 plus apply HTML API for email content.

= 2.8.4 =
This release has a security vulnerability patch, plus compatibility with WordPress 6.8.2 and WooCommerce 10.1.2.

= 2.8.3 =
This release has various tweaks for compatibility with WordPress 6.6 and WooCommerce 8.9.3

= 2.8.2 =
This maintenance release has plugin framework updates for compatibility with PHP 8.1 onwards, plus compatibility with WordPress 6.4.1 and WooCommerce 8.2

= 2.8.1 =
This maintenance release has a Tweak for compatibility with WordPress 6.4

= 2.8.0 =
This release has compatibility with WordPress 6.2.0, WooCommerce 7.6.0 plus declared compatibility with WooCommerce HPOS.

= 2.7.0 =
This feature release removes the fontawesome lib and replaces icons with SVGs plus adds Default Topography option to font controls and has compatibility with WooCommerce 7.2.

= 2.6.4 =
This maintenance release has 1 bug fix and compatibility with WooCommerce 7.1

= 2.6.3 =
This maintenance release has a security vulnerability patch, plus compatibility with WordPress major version 6.1.0 and WooCommerce version 7.0

= 2.6.2=
This security release follows a full security audit with code refactoring, security hardening including additional escaping and sanitizing and a bug fix from the last update.

= 2.6.1 =
This maintenance release has tweaks for border display in Outlook emails plus various code security hardening tweaks.

= 2.6.0 = 
This release has a new Google Fonts API Validation feature plus compatibility with WordPress major version 5.9

= 2.5.5 =
This maintenance release has check for compatibility with PHP version 8.x and WooCommerce 5.9

= 2.5.4 =
This maintenance release has code tweaks for compatibility with WordPress Major version 5.8, WooCommerce version 5.5.1 and some Security Hardening.

= 2.5.3 =
This maintenance release fixes a bug with sending via Mandrill API & SparkPost API

= 2.5.2 =
This maintenance release updates 23 deprecated jQuery functions for compatibility with the latest version of jQuery in WordPress 5.7

= 2.5.1 =
This maintenance release is for compatibility with WordPress 5.7

= 2.5.0 =
This feature release adds full template compatibility with the Post SMTP plugin, the template will be auto applied to all emails sent via PostSMTP

= 2.4.9 =
This is an important maintenance release that updates our scripts for compatibility with the latest version of jQuery released in WordPress 5.6

= 2.4.8 =
* This maintenance release is for compatibility with WooCommerce 4.8.0

= 2.4.7 =
This maintenance release has tweaks for compatibility with WordPress major version 5.6 and PHP version 7.4

= 2.4.6 =
This maintenance release has compatibility checks with WordPress 5.3.3 and 1 PHPMailer/ Exception bug fix.

= 2.4.5 =
This maintenance release has a PHP CLI patch plus compatibility with WooCommerce 4.7.0

= 2.4.4 =
This maintenance release adds template compatibility with the Post SMTP plugin when it is used to configure the email sender, plus compatibility with WordPress 5.5.1 and WooCommerce 4.4.1

= 2.4.3 =
This maintenance release is for compatibility with WordPress major version 5.5 and WooCommerce 4.3.1.

= 2.4.2 =
This maintenance release is for compatibility with WordPress 5.4, WooCommerce 4.0.1 and PHP 7.4

= 2.4.1 =
This maintenance release includes the completion of conversion to PHP composer, a fix for smpt api custom header, a security upgrade for a dependency script and compatibility with WordPress 5.3.2 and WooCommerce 3.9.2

= 2.4.0 =
This feature release is a major refactor of the plugins PHP to Composer PHP Dependency Manager, a Sparkpost bug fix and compatibility with WordPress 5.3.1 and WooCommerce 3.8.1

= 2.3.3 =
This maintenance update has a tweak for Gravity Forms table display in emails and a fix for template header image alignment

= 2.3.2 =
This maintenance update fixes Cloudflare minify blocking header and footer content from being loaded in emails.

= 2.3.1 =
This maintenance update is further tweaks in security hardening of the plugins code.

= 2.3.0 =
This upgrade follows a full security review of the plugins code. Harden code in line with industry best practices, plus a fix for a HTML bug in release version 2.2.11

= 2.2.11 =
This is a security upgrade - please run it now as it closes a possible HTML injection vulnerability

= 2.2.10 =
This is a maintenance upgrade to fix a potentially fatal error conflict with sites running PHP 7.3 plus compatibility with WordPress v 5.2.2 and a security tweak

= 2.2.9 =
This maintenance update fixes an issue with email notifications not showing email contents on servers that run PHP 7.3.0.

= 2.2.8 =
This maintenance update has tweaks for compatibility with WordPress 5.2.0 and WooCommerce 3.6.0 major new versions whilst maintaining backward compatibility

= 2.2.7 =
This maintenance update is for compatibility with WordPress 5.0.2, WooCommerce 3.5.3 and PHP 7.3. It also includes performance updates to the plugin framework.

= 2.2.6 =
Maintenance update fixes a validation bug, a plugin framework issue, increases max file size limit and compatibility with WooCommerce 3.4.3

= 2.2.5 =
Maintenance Update. Compatibility with WooCommerce 3.4.0, WordPress 4.9.6 and the new GDPR compliance requirements for users in the EU

= 2.2.4 =
Maintenance update.  Bug fix for Multisite Network activation issue plus compatibility with WordPress 4.9.5 and WooCommerce 3.3.5

= 2.2.3 =
Maintenance Update. 2 code tweaks to rectify email alignment and text decoration in some browsers.

= 2.2.2 =
Maintenance Update. This version updates the Plugin Framework to v 2.0.2, adds full compatibility with a3rev dashboard and WordPress v 4.9.4

= 2.2.1 =
Maintenance Update. Various tweaks for compatibility with WooCommerce version 3.2.1 and WordPress 4.8.2

= 2.2.0 =
Feature Update. 2 code tweaks for compatibility with WordPress major version 4.8.0 and WooCommerce version 3.0.8 and launch of the plugins public Github repo

= 2.1.4 =
Maintenance Update. 2 code tweaks for compatibility with WooCommerce 3.0.5 and WordPress 4.7.4

= 2.1.3 =
Maintenance Update. 1 Tweak and 1 Bug Fix for Simple HTML Dom lib introduced in version 2.3.2 and causing fatal error on some sites

= 2.1.2 =
Maintenance Update. 2 code tweaks for full compatibility with WordPress 4.7.3 and WooCommerce 3.0.3 with backward to WC 2.6.0

= 2.1.1 =
Maintenance Update. 3 code tweaks for compatibility with PHP 7.0 - plus tweaks for compatibility with WordPress v 4.7.3 and WooCommerce 2.6.14

= 2.1.0 =
Feature Upgrade. Added 2 new features, 5 code tweaks plus 2 bug fixes and full compatibility with WooCommerce version 2.6.6

= 2.0.6 =
Maintenance Update. 2 bug fixes. Blank email template preview and headers already sent warning

= 2.0.5 =
Maintenance Update. 1 Sparkpost sender bug fix and 1 translations text domain update for full compatibility with WordPress 4.6.1 and WooCommerce 2.6.4

= 2.0.4 =
Maintenance Update. 1 tweak for full compatibility with WooCommerce Version 2.6.2

= 2.0.3 =
Maintenance Update. Tweak and tested for full compatibility with WooCommerce version 2.6.1 and WordPress version 4.5.3

= 2.0.2 =
Maintenance Update. 1 bug fix with full compatibility with WordPress version 4.5.2

= 2.0.1 =
Maintenance Update. 2 tweaks and 3 bug fixes for content and footer fonts in Outlook and attachments error with Sparkpost API and full compatibility with WordPress v 4.5.2

= 2.0.0 =
Feature Upgrade. Added support for Font Line Height and Background Colours ON | OFF option

= 1.9.2 =
Maintenance Update. 1 bug fix for emails with attachment when email sender SparkPost HTTP API is configured as the sender

= 1.9.1 =
Maintenance Update. 1 Bug Fix for SparkPost HTTP API connect plus 1 tweak and full compatibility with Gravity Forms current version 1.9.18

= 1.9.0 =
Feature Upgrade. 7 new features to add full support for email sending provider SparkPost.

= 1.8.3 =
Maintenance Update. 4 Code Tweaks to fix a display issue with email template applied to Gravity Forms in Outlook 2013 and 2016

= 1.8.2 =
Maintenance Update. 2 Teaks for full compatibility with upcoming WordPress major version 4.5.0 and WooCommerce version 2.5.5

= 1.8.1 =
Maintenance Update. 4 substantial code tweaks and 1 bug fix plus full compatibility with WordPress version 4.4.2

= 1.8.0 =
Feature Upgrade with 5 new features, 2 code tweaks and 1 bug fix for full compatibility with WooCommerce v2.5.2

= 1.7.0 =
Feature Upgrade. New link header image option plus a Mandrill API bug fix and full compatibility with WordPress version 4.4.1

= 1.6.0 =
Feature Upgrade. 1 new features plus tweaks for full compatibility with WordPress Major Version 4.4 and WooCommerce version 2.4.11

= 1.5.0 =
New Features Upgrade. 3 new features and 1 border corner round bug fix.

= 1.4.2 =
Major Maintenance Upgrade. 6 Code Tweaks plus 2 bug fixes for full compatibility with WordPress v 4.3.0 and WooCommerce v 2.4.5

= 1.4.1 =
Important Maintenance Upgrade. 1 bug fix when upgradig to version 1.4.0

= 1.4.0 =
Major Feature Upgrade. Massive admin panel UI and UX upgrade. Includes 6 new features, 4 Tweaks and 1 bug fix plus full compatibility with WooCommerce Version 2.3.11

= 1.3.6 =
Important Maintenance Upgrade. 2 x major a3rev Plugin Framework Security Hardening Tweaks plus 1 https bug fix and full compatibility with WooCommerce Version 2.3.10

= 1.3.5 =
Maintenance Upgrade. Tweak for full compatibility with Formidable Forms plugin plus 1 custom template bug fix.

= 1.3.4 =
Maintenance Upgrade. 1 new bug fix for when Apply Template setting is switched OFF

= 1.3.3 =
Maintenance Upgrade. Various Tweaks on the plugins admin panel for new Pro version Template features and Tweaked for full compatibility with WordPress 4.2.2 includin 1 bug fix

= 1.3.2 =
Maintenance upgrade. Code tweaks for full compatibility with WordPress 4.2.0 and WooCommerce 2.3.8

= 1.3.1 =
Maintenance update - important header image display Bug fix.

= 1.3.0 =
Major new features release. Upgrade now for 2 new Features plus 1 Bug fix.

= 1.2.2 =
Upgrade now for full compatibility with WooCommerce Version 2.3.7 and WordPress version 4.1.1

= 1.2.1 =
Upgrade now for 1 Outlook internal padding display bug fix and a social share icon alignment in safari bug fix

= 1.2.0 =
Massive upgrade - 60+ hours dev work. Includes 8 new dynamic style settings, 3 default style tweaks, 1 bug fix and full compatibility with WordPress 4.1.0

= 1.1.4 =
Upgrade now for 1 Sass bug fix and full compatibility with WooCommerce v2.2.2

= 1.1.3 =
Upgrade now for full compatibility with WordPress 4.0 and WooCommerce 2.2

= 1.1.2.4 =
Upgrade you plugin now for 1 new Mandrill API BCC sender feature (send to multiple BCC addresses) and 2 bug fixes.

= 1.1.2.3 =
Upgrade now for a code tweak for Send method SMTP and Gmail SMTP

= 1.1.2.2 =
Update now for 2 important framework code tweaks to keep you plugin in tip top running order.

= 1.1.2.1 =
Update now full compatibility with WordPress version 3.9.1, WooCommerce version 2.1.9 and WP e-Commerce version 3.8.14.1

= 1.1.2 =
Major plugin upgrade - Easily configure and manage your WordPress email sending provider with the Send WP Emails features. 7 New features and 2 Tweaks.

= 1.1.1.1=
Upgrade now for wpMandrill conflict bug fix plus 2 Framework Tweaks.

= 1.1.1 =
Upgrade now for full compatibility with WooCommerce Version 2.1 and WordPress version 3.8.1. Includes full backward compatibly with WooCommerce versions 2.0 to 2.0.20.

= 1.1.0 =
Upgrade now for full a3rev Plugin Framework compatibility with WordPress version 3.8.0 and backwards. New admin interface full mobile and tablet responsive display.

= 1.0.9 =
Upgrade now for another admin panel intuitive app interface feature plus a Radio switch bug fix and Android platform bug fix

= 1.0.8 =
Upgrade you plugin now for the all new a3rev admin panel app type interface and the loads of new features the new interface allows us to implement.

= 1.0.7 =
Fix for PHP Public Static warnings in DE_BUG mode.

= 1.0.6 =
Major header image bug fix. Please update now.

= 1.0.5 =
Fix for paragraph spacing and background colour display in Yahoo Mail.