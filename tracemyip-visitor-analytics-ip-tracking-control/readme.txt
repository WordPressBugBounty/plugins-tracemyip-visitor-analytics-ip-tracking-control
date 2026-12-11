=== TraceMyIP - Visitor IP Tracker, Page View Statistics & Email Alerts ===
Contributors: TraceMyIP
Tags: visitor tracking, ip tracker, visitor stats, website analytics, postviews
Requires at least: 2.0.4
Tested up to: 7.2
Requires PHP: 7.2
Stable tag: 2.76
License: GPLv2 (or later)
License URI: http://www.gnu.org/licenses/gpl-2.0.html
Donate link: https://www.paypal.com/donate/?hosted_button_id=TND7BL8C3KFEW
Plugin URI: https://www.tracemyip.org

Track visitor IPs and page views with local WordPress statistics. Add advanced visitor tracking, email alerts and access controls with TraceMyIP.org.

== Description ==

The official TraceMyIP.org plugin for WordPress combines local visitor IP statistics and page view tracking with an advanced online visitor tracking service. Use the built-in UnFiltered Stats without account registration, or connect the TraceMyIP.org Visitor Tracker for detailed visitor activity, IP history, email alerts and website access controls. You can use either tracking system independently or both together.

= Local visitor statistics with UnFiltered Stats =

UnFiltered Stats records page views in your WordPress database. No TraceMyIP.org account or hosted tracker code is required for local tracking. The dashboard provides a view of recorded website activity, including traffic that may differ from the filtered statistics in the online TraceMyIP console.

* View hits and distinct IP counts for recent activity, today, yesterday, the last 7 days and this month.
* Use daily traffic charts with separate or combined series for posts, pages, custom post types, media, other content, bots and unique visits.
* Add a post views counter to WordPress admin lists for posts, pages and supported custom post types.
* Review popular content and the most active IPv4 and IPv6 addresses (IPv6 depends on hosting support).
* Exclude detected bots and crawlers, logged-in users, guests and selected IP addresses from new local records.
* Select cookie-based or cookieless recording, configure the unique visit interval, date and time formats, and choose how long to retain IP data and aggregated statistics.
* Use local maintenance controls to clean old data, delete all tracking data or reset local settings.

The dashboard and its detailed statistics are available to users with the manage_options capability (normally site administrators). A hit is a recorded page load, not necessarily a human visit. IP counts are not counts of individual people. Local tracking can miss requests that never execute its tracking script. Bot detection is based on identifiable signals and is not exhaustive.

[Read more about UnFiltered Stats](https://www.tracemyip.org/learn/tracemyip-unfiltered-stats-for-wordpress-2981/).

= Advanced visitor tracking with TraceMyIP.org =

Connect an optional TraceMyIP.org account to use the hosted visitor tracking service. This is intended for publishers who need individual visitor activity rather than only cumulative website analytics. Features depend on your subscription and configuration.

* [Visitor IP tracking and website analytics](https://www.tracemyip.org/website-analytics.htm), with visitor history, traffic sources, IP geolocation and device information.
* [IP changes and visitor tagging](https://www.tracemyip.org/tools/online-address-book-web-contact-list/), with visitor activity across tracked projects.
* [Visitor email alerts](https://www.tracemyip.org/learn/website-visitor-ip-alerts-and-email-notifications-1481/), scheduled notifications and console sound alerts.
* [IP blocking and visitor access control](https://www.tracemyip.org/learn/how-to-block-an-ip-address-1017/) using a configured Page Tracker, including rule-based redirects and messages.
* [Link and campaign tracking](https://www.tracemyip.org/tools/link-click-tracker-ad-clicks-counter-ip-blocker/).
* [Privacy and GDPR configuration tools](https://www.tracemyip.org/GDPR-compliant-website-tracking-software.htm) and [cookieless tracking options](https://www.tracemyip.org/tools/cookie-free-tracking-analytics-eu-cookie-law-solution/).

UnFiltered Stats remains usable without an account. The hosted service is an optional part of the same integration and may provide additional data maintenance features in future releases. No hosted maintenance requirement is introduced by this version.

= External services and privacy =

The local statistics module stores recorded IP addresses, visitor identifiers, browser user-agent strings, content identifiers, bot and login indicators, timestamps and aggregated counts in the WordPress database. Cookie-based recording uses a last-visit cookie to calculate unique visits. Cookieless mode disables that unique visit calculation. Configure retention and exclusions to suit your site, and obtain any consent required for your use of visitor tracking. IP addresses and other identifiers may be personal data.

TraceMyIP.org is an external service. When you configure its Visitor Tracker or Page Tracker code, browsers load that code and send visitor and page activity information to TraceMyIP.org for analytics or configured visitor access rules. The hosted account, project, visitor history, alert and control features are processed by the service. Depending on tracking settings, data may include IP addresses, page URLs, referrers, browser and device information, cookies or other visitor identifiers. Free and premium subscriptions are available; some advanced features require a paid subscription.

The My Projects, User Guide, Unlock Features and My Current IP screens connect to TraceMyIP.org services. Opening My Current IP sends the WordPress and plugin versions and the base64-encoded WordPress administrator email address to the existing TraceMyIP tools URL. Base64 is not encryption. Opening an IP lookup link sends the selected IP address to the configured lookup provider (TraceMyIP by default). The existing hosted setup and review screens use Font Awesome resources from Cloudflare's CDN. Optional share links open Facebook, X or the local email application only when selected. Review invitations use local activity counters and do not send those counts to a review service.

* TraceMyIP [Terms of Service](https://www.tracemyip.org/tos.htm), [Privacy Policy](https://www.tracemyip.org/privacy.htm) and [GDPR Data Processing Addendum](https://www.tracemyip.org/gdpr-data-processing-addendum.htm).
* Cloudflare [Privacy Policy](https://www.cloudflare.com/privacypolicy/).

The plugin provides tracking configuration tools; installing it does not by itself establish compliance with privacy laws. Review your tracking choices, data retention and visitor notices before collecting data. Deactivation stops plugin tracking; uninstall removes plugin settings and local statistics on the installation where the cleanup runs. Back up any data you need before deleting the plugin.

== Installation ==

= Install and use local statistics =

1. In WordPress, go to Plugins > Add New Plugin and search for TraceMyIP.
2. Select Install Now, then Activate. Alternatively, upload the ZIP using Plugins > Add New Plugin > Upload Plugin.
3. Open Dashboard to view TraceMyIP UnFiltered Stats. Visit a public page to generate activity; logged-in or other excluded visits will not be recorded.
4. Go to TraceMyIP > UnFiltered Stats Settings (Local) > General. Make sure Enable UnFiltered Stats is selected. Choose Data Storage, date and time formats, view count columns and retention settings. Save Changes.
5. Use the Dashboard tab to select the reports and chart series, and Log Filtering to exclude unwanted traffic. Save Changes on each tab you edit.
6. To remove old local records or reset local settings, open Maintenance. Back up your data before using destructive actions.

Local statistics do not require an account. You do not need to complete the hosted setup below unless you want its features. UnFiltered Stats requires PHP 7.4 or higher; the existing plugin PHP requirement is 7.2 for the hosted integration.

= Optional: connect the TraceMyIP Visitor Tracker =

1. [Create a TraceMyIP account](https://www.tracemyip.org/tools/website-visitors-counter-traffic-tracker-statistics/index.php?sto=1) or sign in to an existing account. In My Projects, add a project or recover the tracker code for your site.
2. Generate a JavaScript Visitor Tracker code. In WordPress, open TraceMyIP > Visitor Tracker Setup (SaaS).
3. Paste the code into Visitor Tracker Code. Select the appropriate Tracker Icon Position, then click Update Settings. For an invisible tracker, use the Header script option and configure visibility in the hosted project.
4. Visit a public page, verify the tracker is loading and check activity in My Projects. For a visible tracker, verify the icon on the pages you intend to track. Use [the installation guide](https://www.tracemyip.org/learn/wordpress-visitor-tracking-plugin-1382/) for setup details and [cache troubleshooting](https://www.tracemyip.org/learn/website-caching-cdn-and-website-analytics-and-visitor-tracking-issues-2422/) if scripts fail to load.
5. If you need visitor access controls, create a Page Tracker in your hosted project, paste its JavaScript code into Page Tracker Code and click Update Settings. Configure rules in the hosted console.
6. Open TraceMyIP > My Projects to see hosted statistics or sign in directly at [TraceMyIP.org](https://www.tracemyip.org/). Configure privacy options in your account as appropriate.

== Frequently Asked Questions ==

= Do I need a TraceMyIP.org account? =

No, not for UnFiltered Stats. An account and a configured Visitor Tracker code are required for the optional hosted analytics and visitor alerts. A Page Tracker is required for hosted access control rules.

= Is the plugin free? =

The plugin and its local statistics module can be used without purchasing a subscription. TraceMyIP.org offers free and premium hosted plans. Check current features and limits on the service website before subscribing.

= Why do local and hosted visitor counts differ? =

They collect and filter traffic separately. Local hits represent recorded page activity, while the hosted service applies its own visitor detection and filtering. IP addresses can be shared or change over time, so distinct IP counts do not measure distinct people.

= Can I exclude bots and my own visits? =

Go to TraceMyIP > UnFiltered Stats Settings (Local) > Log Filtering. Choose Crawlers, AI Bots, Logged-in Users or Guests and enter IP addresses to exclude. The Crawlers and AI Bots switches currently use the same detection list. Changes affect new local records, not existing statistics or hosted filters.

= Can I count page views without cookies? =

Yes. Select the cookieless Data Storage option in General settings. Page views and IP statistics remain available, but unique visit tracking is disabled. This option affects local tracking, not the hosted service configuration.

= Can I display view counts in WordPress? =

Yes. In General settings, enable View Count Columns for Posts, Pages or available custom post types. Select the column position and save. The counts appear in the corresponding WordPress admin content lists.

= How do I get visitor activity email alerts? =

Set up the hosted Visitor Tracker. In your TraceMyIP console, locate a visitor, tag the visitor and use the Email Alerts control to select alert frequency. See the [visitor email alerts guide](https://www.tracemyip.org/learn/website-visitor-ip-alerts-and-email-notifications-1481/). Email alerts are not generated by UnFiltered Stats.

= Can I block visitor IP addresses? =

Yes, using a configured hosted Page Tracker and its access control rules. The local Log Filtering options exclude traffic from local recording; they do not block access to the website.

= How do I hide the hosted tracker icon? =

Use the Header script option under Tracker Icon Position and configure the invisible tracker in your TraceMyIP.org project if your subscription supports it. Follow the [invisible tracker guide](https://www.tracemyip.org/learn/how-to-make-a-visitor-tracker-invisible-91/). Do not hide the code with CSS as a substitute for the supported configuration.

= What if tracking stops working? =

Confirm that local tracking is enabled, that the visitor is not excluded and that the tracking script runs on the page. For hosted tracking, verify the saved code and project status. Follow the [WordPress troubleshooting guide](https://www.tracemyip.org/learn/wordpress-plugin-stopped-working-2671/) if caching, minification or script optimization interferes. Change cache settings only as needed and verify tracking again.

= Where can I get help? =

* [WordPress visitor tracker installation guide](https://www.tracemyip.org/learn/wordpress-visitor-tracking-plugin-1382/)
* [UnFiltered Stats documentation](https://www.tracemyip.org/learn/tracemyip-unfiltered-stats-for-wordpress-2981/)
* [TraceMyIP support](https://www.tracemyip.org/contact.htm)
* [WordPress support forum](https://wordpress.org/support/plugin/tracemyip-visitor-analytics-ip-tracking-control/)

== Screenshots ==

1. Website project dashboard. The configurable visitor statistics dashboard can be configured with more than 40 reports and variations available. It can also be configured to update the current number of site visitors, site performance and site access statistics at regular intervals.

2. Dashboard reports selection screen.

3. Project Summary screen, enables viewing all website and blog stats on a single page. These include current visitors online, today, yesterday, last 7 days, this month, and the total. Sound notifications are available when new visitors come to the site. The 30-day mini bar graph shows website page load activity over time.

4. Zoomable visitor map shows all visitors available in the real-time log. By clicking on each visitor icon, a new report is generated with detailed visitor activity, page view times, physical location, and other information. 

5. A variety of statistical graphic charts gives quick visualization of recurring visitor traffic, traffic sources, social engagement, and National vs. International traffic sources.

6. Visitor IP Log shows individual visitors and their activity on a page level. If a visitor is online, he or she will be highlighted. Visitors can be tagged and tracked for IP changes over an extended period of time. 

7. Page loads log provides detailed visitor and web page/blog activity information about every single page load in real-time. This includes visitor geolocation, ISP, organization, user agent, IP address changes, referrers, and landing pages

8. Individual WordPress Link and Page Tracking with optional Visitor Redirecting control

9. The Integrated WordPress Page Tracker module allows controlling visitor traffic and redirecting visitors based on custom redirect and messaging rules.

10. Some of the Page and Link Tracker rules can be triggered based on a variety of website and blog visitor data such as visitor's Current IP address, First IP address, Last or First IP address, Computer ID, Referrer URL, Referring subdomain, Referring search engine keywords, Landing page title, Landing page URL, Device types such as mobile, tablet and desktop, Device names such as iPad, iPhone, User agent strings, Device OS, Device OS version, Browsers, and other options.

11. Advanced General Data Protection Regulation (GDPR)(EU) 2016/679 regulation tools allow for flexible custom configuration that allows web publishers to maintain the ability to capture blog and website visitor tracking data with maximum efficiency and data management scalability.

12. Visitor Email Alerts - a highly configurable email alert system. Schedule immediate, daily, weekly, or monthly alerts to capture website visitor activity and email you the reports.

13. Visitor Console Alerts - the console alerts work together with email alerts and notify users of a tagged visitor activity. The console alerts can either be configured as real-time popup notifications or compact single-line notifications that can be opened to see a full list of recent visitor activity alerts.

14. UnFiltered Stats dashboard with local visitor IP counts, page view statistics, daily traffic charts and popular content reports.

== Upgrade Notice ==

= Version 2.68 =
* Notice: New methods in plugin WP database utilization. Please generate your site database backup

= Version 2.54 =
* Notice: Improved compatibility with current version of WordPress. Recommended full site backup before upgrade.

= Version 2.11 =
* Notice: Consequent versions will require PHP 7.2 or higher.

== Changelog ==

= Version 2.76 =
- Updated the plugin title, repository description, installation guide and search tags.
- Clarified account-free UnFiltered Stats and optional TraceMyIP.org tracking.
- Added an UnFiltered Stats dashboard screenshot.
- Improved review reminders for local and hosted tracker users, with fewer invitations and neutral review links.
- Limited the optional hosted tracker setup reminder to its settings screen.
- Restricted local statistics dashboard access, maintenance actions and IP lookup settings requests to users with administrator-level permissions.
- Retained the WordPress 7.2 compatibility declaration from the tested 2.75 baseline.

= Version 2.75  =
- Added new User Agent Browser and OS definitions
- Improved the browser and OS tracker data classifications
- Fixed an issue where excluded bots and crawlers could still be logged.
- Improved bot detection and filtering consistency.
- Added detection for Mediapartners-Google.
- Improved filtering of bots identified through HTTP headers.
- Verified that excluded bot visits are not recorded.

= Version 2.74  =
- Provisional setting correction

= Version 2.73  =
- Verify WordPress 7.0 full compatibility
- Updated GEO location DB data
- Minor UE tweaks
- Provisional checks for compatibility

= Version 2.72  =
- Verify WordPress 6.9 full compatibility
- Corrected versioning updates
- Improved the hits stats charts series and tooltip graphics
- Improved the hits stats charts highlighting for better visual differention between the series
- Added new social platform tracking definitions
- Added new social bookmarking tracking definitions

= Version 2.71 =
- Improved responsive layout for recent IP section
- Added new bot definitions to the core service
- Increased max number of IPs to be listed on UnFiltered Stats dashboard
- Optimized IPv6 address detection

= Version 2.70 =
- Incremental interface layout update
- User notification dialog changes

= Version 2.69 =
- Optimized UnFiltered Stats settings panel
- Adjusted Raw Access IP panel sorting to prioritize recently active IPs over the most active ones
- Added [Last 30 Days] option for UnFiltered stats Most Active IPs Panel
- Changed show recent Hits in last minutes to default to 60 minutes
- Removed Hits count row from non related post-types

= Version 2.68 =
- NEW! UnFiltered Stats Module tracking system for WordPress (BETA Release)
  (Feature set is subject to changes at any time)
- Optimized the SaaS primary console responsiveness
- Integration of UnFiltered Stats module with SaaS tracking
- Added options to selectively enable UnFiltered Stats dashboard widgets
- Added Bitcoin payments support for premium subscriptions
- Added new definitions for bots and scrapers
- Added definitions for AD blocking tracker requests

= Version 2.67 =
- Incremental push update rev for v2.65

= Version 2.66 =
- Provisional updates for 2.65 on WordPress v6.8

= Version 2.65 =
- Provisional updates for WordPress v6.8
- User dashboard notifications update
- Enhanced Page Tracker IP access control module
- Updated bots and proxies definitions
- Optimized server network resolution for faster user interface response
- Optimized GeoIP visitor tracker processing speed
- Allocated more CPU resources per server for premium subscribers
- Improved referrer parsing for all subscription levels

= Version 2.64 =
- Provision for support for WordPress v6.8
- Applied modification to improve the responsiveness of the dashboard
- Updated bots definitions
- Updated proxy definitions
- Improved dashboard compatibility with older and ubuntu website browsers
- Improved WordPress post view counter that groups post pages by URL or title

= Version 2.63 =
- Updated Geolocation engine
- Improved reliability of rendering visitor MAP avatars
- Increased loading performance of various reports
- Fixed issues with website analytics dashboard where charts did not render for some requests
- Implemented new dashboard for built-in affiliate program

= Version 2.62 =
- Functionality check and update for WordPress 6.7
- Improved console report loading performance
- Improved layout of elements on Page Loads report
- Improved cross compatibility between browsers

= Version 2.61 =
- Geographical positioning maps updates
- Improved visitor tracking code integration with WordPress templates
- Improved dashboard website analytics chart rendering
- Fixed issues with some long page URLs not figginwebsite stats dashboard panels
- Updates menu style for WordPress plugin integration

= Version 2.60 =
- Provisional update

= Version 2.59 =
- Added new feature allowing to add referrer notes to any link. This allows instantly visualize any specific link activity on traffic reports
- Added date and time of last visitor activity on some visitor cumulative stats reports
- Created a status notification on My Projects page with floating panel to jump to projects with active online visitors
- Optimized the "auto-update" feature on "My Projects" reports to produce more timely visual and sound notifications
- Fixed an issue with some browsers having difficulties with frequent data updates which caused some accounts to be logged out prematurely
- Implemented visual tweaks to improve user interface
- Implemented new features and user interface tips alerts which will be used from now on
- Updated GEO DB engine
- Improved integration for WordPress plugin

= Version 2.58 =
- Minor adjustments for WordPress version 6.6 compatibility
- NEW feature: New visitor activity Audio Alerts threshold setting. Set the minimum number of new visitors required to trigger sound notifications
- Corrections to WordPress interface integration
- Added Firefox compatibility tweaks and user instructions to enable users browse reports inside the WordPress console
- Added new bots definitions
- Updated GEO-IP tracking engine

= Version 2.57 =
- Verified WordPress version 6.5 compatibility
- Console notifications improvements
- Added new proxy and bot definitions

= Version 2.56 =
- Campaign data capture improvements
- Optimized search engine detection and added new definitions
- Corrected issues with search engine reporting
- Fixed an issue with a printable reports view
- Optimized loading times for user interface
- Added new proxy detection definitions
- Improved Page Tracker actions responsiveness

= Version 2.55 =
- User interface optimization
- Improved speed of loading reports and site access response
- New reporting servers configuration to optimize tracking performance
- Tracking engine revisions, modifications and improvements
- New Link & Page tracker PHP file for self hosted PHP tracking option
- New definitions for bots and proxy servers tracking
- Premium service GEO tracking updates to improve precision

= Version 2.54 =
- New project Dashboard with new graphics, website performance meter, and configurable charts!
- Updated and modified crawler definitions blocking module
- Added bot-crawler auto-blocking function to Page Tracker logs
- Fixed an issue with the "Entry Pages" report that did not perform properly on some projects
- Improved rendering of selective graphics charts
- Interface enhancement. Fixed an issue with a project menu being partially off-screen on some devices
- Fixed an issue with visitor IP maps where the map was not loading for older browser versions
- Improved tracker loading speed. The new tracking code loads independently of the website content, thus improving the page rendering speed.
- Added "National vs International" stats to HTML visitor tracker code reports
- Optimized "Came From" report for more accurate results

= Version 2.53 =
- Tracker code insertion fix for some templates that have missing body-level hooks
- Plugin description update

= Version 2.52 =
- Tracker code async script insertion change. Improves header script execution and speed for invisible tracking
- Provisional updates

= Version 2.51 =
- Added a new tracker header position to optimize the tracking for the invisible tracking feature
- Fixed an issue for Page Tracker not being properly loaded in some instances
- Added new PROXY server definitions
- Miscellaneous interface tweaks
- Verified compatibility with WordPress v6.3

= Version v2.50 =
- WordPress integration tweaks for MAC-based systems
- Added new proxy server detection definitions
- Improved some interface layout elements
- New Geo Location definition additions
- Added new GEO data for timezones
- Improved cookieless tracking features
- Various tracking engine improvements
- Verified compatibility with WordPress v6.2

= Version 2.49 =
- Improved visitor tracker loading speed
- Modified visitor tracker code to speed up website loading performance
- Increased console page loading speed
- Added new bots/crawler filter definitions
- Optimized proxy detection
- Corrected and added new timezone definitions
- Added new GeoIP territory definitions
- Performed minor WordPress plugin user interface modifications

= Version 2.48 =
- NEW visitor location GEO tracking module
- Interface tweaks to improve web browser compatibility
- Resolved an issue with visitor ISP/Organization blocking
- Improved visitor tracking engine processing speed
- New proxy detection engine definitions
- Updated referrer spamming definitions
- Server-side updates for WordPress plugin integration
- New basic HTML tracking code version to continue tracking full URL landing pages. If you use an HTML type code that has not been updated since August of 2022, please generate and use a new visitor tracker code
- Minor plugin interface modification

= Version 2.47 =
- Maintenance release
- Optimized a visitor tracker code parameter
- Updated list of proxy servers
- Minor updates to the user interface

= Version 2.46 =
- GEO data update on country, state, and city level
- Interface tweaks for individual device layouts
- Update of proxy servers' data
- Tracking engine speed optimizations
- Minor documentation revisions

= Version 2.45 =
- Updated GDPR country allocation list
- Minor interface adjustments
- Provisional update to fix a bug where some WP installations failed to load the tracker code
- Update for documentation

= Version 2.44 =
- Version update
- Minor text changes

= Version 2.43 =
- Improvements to the user interface
- Visitor tracking engine optimization
- WP Plugin user information update
- Search engine and spam referrer definitions update
- Provisional interface update for v2.42

= Version 2.42 =
- An update for WordPress multisite installation
- Enhancements for the user interface
- IP tracking engine improvements for premium-level subscriptions
- Referrer anti-spam definitions update

= Version 2.41 =
- Visitor IP parsing update
- Proxy servers database update
- Referrer spam engine improvements
- Provisionary WordPress plugin update
- User interface tweaks
- Visitor List report renders speed optimizations

= Version 2.40 =
- Provisionary plugin update

= Version 2.39 =
- Improved performance of real-time report updating for "My Projects" summary page
- Optimized and decreased memory consumption for real-time reporting
- Added minor graphic enhancement for the user interface
- Revised for compatibility with WordPress 5.9

= Version 2.38 =
- Fixed an issue with some hosted WordPress installations not properly utilizing the visitor tracker code
- Improved the performance of the visitor tracking routine for premium accounts
- Updated Computer ID detection algorithms
- Enhanced the notification timing for visitor email notifications
- Updated bot spamming database to prevent excessive log usage by bots
- Applied minor interface optimizations

= Version 2.37 =
- Enhanced visitor email alerts combo notifications
- Improved GEO reporting speeds for large data blocks
- Added new bot definitions for detecting and blocking
- Corrected a minor issue with an undefined variable
- Minor interface improvements

= Version 2.36 =
- New feature! Enhanced visitor email alerts
- Added new sounds to instant visitor alerts
- Implemented computer IDs exporting to a batch file
- Enhanced Computer ID tracking
- Various interface improvements
- Improved spam traffic filtering
- Added new definitions to user agents and bots
- Added new definitions to regional account settings
- Implemented page and link tracker optimizations

= Version 2.33 =
* Improved the loading speed of the project summary report page
* New feature: project order and grouping for My Projects report page
* Implemented instant search for multi-projects summary report
* Added last visitor IP and Country to the project summary report
* Improved IP tracking engine performance for 20+ countries for premium accounts
* Updated spam referrer filters
* Added interface layout modifications
* Fixed an issue with the navigation menu not responding in outdated browsers

= Version 2.32 =
* Reliability updates
* Improvements for WordPress visitor tracker code performance
* Updates for website and blog Geo location services
* Various tracking engine improvements

= Version 2.31 =
* Provisional compatibility update # 0701200421
* Improved console loading speeds
* Improved GEO location algorithms for premium subscriptions
* Improved Computer ID resolution accuracy

= Version 2.30 =
* Revisional vulnerability update # 0522200758

= Version 2.29 =
* Addressed plugin vulnerability routines

= Version 2.28 =
* Updated GEO tracking engine
* Improved visitor control redirect-to function
* Updated definitions for BOT filtering
* Improved interface loading speed
* Verified security and vulnerability routines

= Version 2.27 =
* Improved WP plugin interface responsiveness
* Updated BOTS definition
* Added new GEO location IP data
* Added new GDPR compliance options
* Various interface tweaks

= Version 2.26 =
* Improved the flow of the visitor tracker plugin setup
* Added new features and shortcuts to the WordPress plugin menu
* Added IPv4 & IPv6 status to the WordPress plugin menu
* Updated referrer spam definitions
* Upgraded all TraceMyIP servers to the latest hardware for increased performance
* Upgraded hardware network interfaces to reduce the latency
* Improved Visitor Tracker DNS resolution performance
* Improved IP address resolution accuracy
* Various user interface optimizations

= Version 2.25 =
* Minor bug corrections over v2.24

= Version 2.24 =
* Implemented password visibility toggle for authorized user management
* Added new [campaigns] drill down for visitor list
* Fixed an issue where some campaign visitors had an incorrect data aggregation
* Added new spam referrer definitions
* Logic improvements to the visitor tracker engine
* Minor interface adjustments for browser compatibility
* Updated proxy detection algorithms
* Updated WEB SPIDER definitions
* Added TraceMyIP menu items for the WordPress admin panel

= Version 2.23 =
- Improved the precision of tracking for premium-level subscribers
- Added new search engine definitions and improved SE detection
- Improved spam referrer log filter algorithms
- Corrected an issue with the deletion of some IP tracking tags
- Implemented new methods of tracking changes in IP addresses
- Updated bots and spam referrers definitions
- Improved instant visitor Ip address redirect module

= Version 2.22 =
* Implemented exporting tagged IPs via address book
* Updated proxy detection algorithms
* Added new definitions for bots blocking filters
* Improved bot detection and blocking
* Updated referrer spam filter definitions
* Improved GEO Tracking resolution for premium accounts
* Fixed an intermittent issue with Visitor Redirect Control Tokens

= Version 2.21 =
* Improved WordPress plugin user interface
* Updated BOT definitions
* Improved speed of visitor tracker resolution

= Version 2.20 =
* Implemented a new set of EU GDPR compliance tools
* Improved user interface graphical and responsiveness
* Added new OS and browser configuration detection algorithms
* Improved accuracy of visitor avatar data on GEO maps
* Added the ability to search the range of IP addresses by replacing the last digit of an IP with 0.
* Corrected an issue with reports generated in Excel when some columns were not assigned values
* Improved the RAW Log export layout for .CSV format

= Version 2.19 =
* PHP maintenance provisions
* Updated BOT definitions
* Improved layout/appearance in specific browsers

= Version 2.18 =
* Minor revisions
* Cumulative GEO tracking engine update

= Version 2.17 =
* Resolved an issue with an interface that prevented timely page updates within the WordPress dashboard
* Updated website visitor tracker IP spam referrer blocker list

= Version 2.16 =
* Improved accuracy of referrer keyword detection
* Updated list of spam IPs for auto-filtering
* Fixed a bug that occasionally caused Page Tracker editing issues

= Version 2.15 =
* Improved visitor tracker loading speed
* Optimized reverse DNS host query performance
* Improved TraceMyIP user interface loading times

= Version 2.14 =
* Provisional update to comply with WordPress version 4.7
* Updated IP tracing engine
* Improved account accessibility performance

= Version 2.13 =
* Updated visitor IP tracking engine
* Improved analytics reports rendering speeds

= Version 2.12 =
* Interface facelift rev 9.11
* Corrected issue with TraceMyIP not loading reports properly on SSL-enabled WordPress dashboards

= Version 2.11 =
* Minor reporting interface revisions

= Version 2.10 =
* Verified compatibility with the current WordPress version

= Version .09 =
* Verified compatibility with the current WordPress version
* Updated spam referrer blacklist
* Added new user agent detection definitions
* Conformed to TraceMyIP v9.01

= Version 2.08 =
* Verified compatibility with the current WordPress version
* Conformed to TraceMyIP v9.00

= Version 2.07 =
* Improved performance of Link & Page trackers for redirecting visitors based on a new set of rules.
* Improved GEO targeting precision
* Improved bots/spider detection and filtering
* Conformed to TraceMyIP v8.98

= Version 2.06 =
* Minor interface markup editing

= Version 2.05 =
* Finalized 2.04 to stable

= Version 2.04 =
* Improved browser scaling in embedded reporting

= Version 2.03 =
* Fixed visitor tracker input field bug that affected older Apple Safari browsers

= Version 2.02 =
* Improved browser response time for downloading reports

= Version 2.01 =
* Added SSL auto code compilation
* Improved precision of tracking devices that do not support JavaScript
* Conformed to TraceMyIP v8.94

= Version 1.00 =
* Initial stable release.