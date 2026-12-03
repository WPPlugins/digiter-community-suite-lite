=== Digiter Community Suite Lite ===
Contributors: digiterorg
Tags: community, forum, discussion, members, moderation
Requires at least: 6.6
Tested up to: 7.1
Requires PHP: 8.2
Stable tag: 1.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Build a public community board with member topics, replies, search and WordPress moderation. Every Lite feature works without a license.

== Description ==

[Website: digiter.org](https://digiter.org/) | [Full version / Shop](https://digiter.org/shop/?product=digiter-community)

Give your website a place for questions, shared ideas and helpful conversations. Digiter Community Suite Lite adds a responsive discussion board to a WordPress page. Visitors can read published discussions. Signed-in WordPress members, including subscribers, can start topics and reply.

**Included and ready to use**

* Create a public community page from the dashboard or add [digiter_community_lite] to an existing public page.
* Write plain-text topics and replies using your WordPress account.
* Search published discussions and browse paginated topics and conversations.
* Review member submissions before publication, or allow immediate member publishing in Community Lite settings.
* Use the standard WordPress editor to approve, edit, trash and restore contributions.
* Close a topic to new replies and reopen it later. Closed published discussions remain readable.
* Choose your community name and introduction.
* Export discussions through WordPress Tools > Export. WordPress privacy tools include member contributions.

All included features work without a license, purchase, Digiter account or trial timer. There is no paid quota for members, topics or replies. The separate Full product is optional.

**Moderation and access**

By default, member topics and replies await administrator approval. Administrators can publish immediately. Only accounts with manage_options can manage the plugin's settings and moderate its content. Ordinary members submit through the community page. They cannot edit or delete other people's contributions or approve their own submissions. Contact the site's administrator to correct or remove a published contribution.

All published discussions are public. This is not a private group, support ticket system or private messaging service. A closed topic only blocks new replies. Use WordPress's account tools to invite or manage members. The plugin does not enable public account registration automatically.

Messages support plain text, up to 20,000 characters, and topic titles up to 160 characters. A short posting cooldown helps reduce repeated submissions. Site developers can adjust its seconds with the dgcs_lite_post_interval filter. These are input and abuse-prevention settings, not paid upgrade limits. No JavaScript or external service is required for the board.

**Data and privacy**

Topics and replies are stored locally as dedicated WordPress post types, dgcs_lite_topic and dgcs_lite_reply. Stored data includes the author's WordPress account ID, title, message, publication status, dates, parent topic and editor revisions. Public pages show the author's display name and contribution date. The plugin does not collect IP addresses or email addresses in discussion records, load remote avatars, send analytics, contact licensing servers or call external APIs.

WordPress personal-data export includes the requesting account's contributions. Personal-data erasure replaces that account's contribution titles and bodies with a removal notice, clears their author association and deletes the associated editor revisions. Other members' replies remain. Erasure does not edit independently stored website backups. Normal WordPress account deletion and reassignment choices are separate from privacy erasure. Deleting a user without reassigning content leaves any retained contributions attributed to “Former member”.

Deactivation and uninstall retain discussions, replies and settings to prevent accidental loss of community history. Reactivating the plugin restores their management screens. To remove the data intentionally, trash and permanently delete Topics and Replies before uninstalling. The generated community page is a normal WordPress page and can be removed through Pages. WordPress Tools > Export can export either discussion post type for a backup or transfer to another installation of this Lite plugin.

**Optional Full version**

Digiter Community Suite Full is a separate product with image posts, managed downloads and additional community features. Open [Digiter Shop](https://digiter.org/shop/?product=digiter-community), choose Digiter Community Suite, review the product and terms, and complete checkout. Download the Full ZIP and license from your order or Customer Account. In WordPress, use Plugins > Add Plugin > Upload Plugin, activate Full and enter its license. The Lite dashboard and Plugins list also provide the Shop link.

Lite and Full use separate storage and shortcodes. There is no automatic migration between editions. Export your Lite discussions before planning a move; a Lite WordPress export is not a Full-format import package. Lite can continue operating independently.

== Installation ==

1. Install and activate Digiter Community Suite Lite.
2. Open Community Lite in the WordPress administration menu.
3. Select Create public community page, or add [digiter_community_lite] to a published, public WordPress page. Choose a wide page layout in your theme if available.
4. Customize the community name, introduction and moderation setting.
5. Visit the page to start a discussion. Members sign in using their existing WordPress accounts.
6. Open Community Lite > Topics or Replies to review pending contributions. Use Publish to approve them.

== Frequently Asked Questions ==

= Do I need a license to use the Lite plugin? =
No. Topics, replies, search, moderation, settings, export and privacy integration work without any license. No feature in the Lite package expires.

= Why is my topic or reply not visible yet? =
Member contributions await administrator approval by default. An administrator can publish them from Topics or Replies. This moderation workflow is independent of licensing.

= Can visitors participate without an account? =
Visitors can read and search published discussions. Posting requires a signed-in WordPress account with the read capability, including the default Subscriber role. The plugin never changes your registration setting.

= Can I create a private community? =
This version is a public discussion board. Do not use it for confidential conversations. Password-protected and unpublished contributions are excluded from its public views.

= What happens when I remove the plugin? =
Discussions and settings stay in your WordPress database. Reactivate Lite to manage them again. To erase them, use the Topics and Replies Trash and permanent-delete controls before uninstalling.

== Screenshots ==

1. A public community board with published discussions, search and a member posting form, running without a license.
2. The Community Lite dashboard with setup, moderation, community settings and optional Full version information.

== Changelog ==

= 1.0.1 =
* Keep WordPress.org directory screenshots separate from the installable plugin package. Runtime features are unchanged.

= 1.0.0 =
* Initial release with public topics and replies, member posting, search, pagination, WordPress moderation, discussion closing, export and privacy-tool integration.

== Credits ==

Code, styles and the original Digiter Community support icon are provided by Digiter Team under GPLv2 or later. No third-party JavaScript, web fonts or remote graphics are bundled.
