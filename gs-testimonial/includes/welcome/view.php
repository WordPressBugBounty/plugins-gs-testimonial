<?php
namespace GSTM;

/**
 * Protect direct access
 */
if ( ! defined( 'ABSPATH' ) ) exit;

/** @var array $releases Latest releases, from Welcome::get_changelog(). */

$docs_url    = tracked_url( 'https://docs.gsplugins.com/gs-testimonial-slider/', 'welcome-page' );
$demo_url    = tracked_url( 'https://testimonial.gsplugins.com/', 'welcome-page' );
$product_url = tracked_url( 'https://www.gsplugins.com/product/gs-testimonial-slider/', 'welcome-page' );
$video_id    = 'Fa27Y9WC2zA'; // The video embedded in readme.txt.
$is_pro      = gstm_fs()->is_paying_or_trial();

$doc = function( $path, $label ) {
    return '<a href="' . esc_url( tracked_url( 'https://docs.gsplugins.com/gs-testimonial-slider/' . $path, 'welcome-page' ) ) . '" target="_blank" rel="noopener">' . $label . '</a>';
};

$faqs = [
    [
        'q' => __( 'How do I add a new testimonial?', 'gs-testimonial' ),
        'a' => '<p>' . __( 'Go to <b>Solid Testimonials &gt; Add New</b>. Enter a title and the testimonial text, set the reviewer\'s photo as the <b>Reviewer Image</b>, then fill in the reviewer\'s name, designation and rating. Assign a category or tag if you like and publish.', 'gs-testimonial' ) . '</p>'
            . '<p>' . __( 'Pro adds the reviewer\'s company, email, address, phone, website and video URL, a company logo and social profile links.', 'gs-testimonial' ) . '</p>'
            . '<p>' . sprintf(
                /* translators: %s: documentation link */
                __( 'See %s for a step-by-step guide.', 'gs-testimonial' ),
                $doc( 'manage-the-testimonials/add-new-testimonial/', __( 'Add a new testimonial', 'gs-testimonial' ) )
            ) . '</p>',
    ],
    [
        'q' => __( 'How many testimonials can I add?', 'gs-testimonial' ),
        'a' => '<p>' . __( 'As many as you need. There is no limit in the free version.', 'gs-testimonial' ) . '</p>',
    ],
    [
        'q' => __( 'What size should the reviewer photo be?', 'gs-testimonial' ),
        'a' => '<p>' . __( 'Square photos work best, and 400 × 400 pixels looks sharp on every device. WordPress creates smaller sizes automatically, and you can pick the image size in the shortcode settings.', 'gs-testimonial' ) . '</p>',
    ],
    [
        'q' => __( 'Can I show star ratings?', 'gs-testimonial' ),
        'a' => '<p>' . __( 'Yes. Give each testimonial a rating and it shows as stars. You can hide ratings in any shortcode. Pro adds other rating icons, such as hearts and thumbs up.', 'gs-testimonial' ) . '</p>',
    ],
    [
        'q' => __( 'Can I add video testimonials?', 'gs-testimonial' ),
        'a' => '<p>' . __( 'Yes, with Pro. Each testimonial gets a Video URL field, and Pro includes designs that play the video in a popup.', 'gs-testimonial' ) . '</p>',
    ],
    [
        'q' => __( 'Can I show different testimonials on different pages?', 'gs-testimonial' ),
        'a' => '<p>' . __( 'Yes. Create a shortcode for each page and, in its <b>Query</b> tab, choose which categories to include or exclude. For example, one for your homepage and one for each service page. Pro can also choose by tag, author or star rating.', 'gs-testimonial' ) . '</p>',
    ],
    [
        'q' => __( 'Can I duplicate a shortcode?', 'gs-testimonial' ),
        'a' => '<p>' . __( 'Yes. Click <b>Clone</b> next to any shortcode in <b>Solid Testimonials &gt; Shortcodes</b> to copy it with all its settings, then change what you need.', 'gs-testimonial' ) . '</p>',
    ],
    [
        'q' => __( 'Does it work with Elementor, Divi and other page builders?', 'gs-testimonial' ),
        'a' => '<p>' . __( 'Yes. It has a Gutenberg block and native widgets or modules for Elementor, Divi, WPBakery, Beaver Builder, Oxygen and the Newspaper theme. In any other builder, paste the shortcode into an HTML or shortcode element.', 'gs-testimonial' ) . '</p>'
            . '<p>' . sprintf(
                /* translators: %s: documentation link */
                __( 'See the %s.', 'gs-testimonial' ),
                $doc( 'page-builder-support/gutenberg/', __( 'page builder guides', 'gs-testimonial' ) )
            ) . '</p>',
    ],
    [
        'q' => __( 'Will it slow down my site?', 'gs-testimonial' ),
        'a' => '<p>' . __( 'No. The plugin loads its scripts and styles only on pages that show testimonials.', 'gs-testimonial' ) . '</p>',
    ],
    [
        'q' => __( 'How do I use the shortcode in a theme template?', 'gs-testimonial' ),
        'a' => '<p>' . __( 'Use this code and replace 1 with your shortcode\'s ID:', 'gs-testimonial' ) . '</p>'
            . '<p><code>' . esc_html( "<?php echo do_shortcode( '[gs_testimonial id=1]' ); ?>" ) . '</code></p>',
    ],
    [
        'q' => __( 'How do I change the templates?', 'gs-testimonial' ),
        'a' => '<p>' . __( 'Copy any file from the plugin\'s <code>templates</code> folder to a <code>solid-testimonials</code> folder in your child theme and edit it there.', 'gs-testimonial' ) . '</p>'
            . '<p>' . sprintf(
                /* translators: %s: documentation link */
                __( 'See %s for the full steps.', 'gs-testimonial' ),
                $doc( 'template-override/', __( 'Template override', 'gs-testimonial' ) )
            ) . '</p>',
    ],
    [
        'q' => __( 'What is the difference between the free and Pro versions?', 'gs-testimonial' ),
        'a' => '<p>' . __( 'The free version gives you grid, list and carousel views with 6 designs, unlimited testimonials, star ratings, categories and tags, the shortcode builder with live preview, and one testimonial form with name, email, testimonial, rating and photo fields. Pro adds:', 'gs-testimonial' ) . '</p>'
            . '<ul>'
            . '<li>' . __( 'Masonry, filter and ticker views, and 13 more designs including popup and video popup designs.', 'gs-testimonial' ) . '</li>'
            . '<li>' . __( 'Extra reviewer details, a company logo and social profile links.', 'gs-testimonial' ) . '</li>'
            . '<li>' . __( 'Author image shapes, grayscale image effects and reverse carousel direction.', 'gs-testimonial' ) . '</li>'
            . '<li>' . __( 'Drag-and-drop custom order, unlimited testimonial forms with every field, video reviews, form themes, reCAPTCHA and email notifications.', 'gs-testimonial' ) . '</li>'
            . '<li>' . __( 'Priority email support.', 'gs-testimonial' ) . '</li>'
            . '</ul>'
            . '<p><a href="' . esc_url( $product_url ) . '" target="_blank" rel="noopener">' . __( 'See Pro features and plans', 'gs-testimonial' ) . '</a></p>',
    ],
];

$tag_classes = [ 'added', 'improved', 'fixed', 'updated', 'removed' ];

?>
<div class="gstm-welcome">

    <header class="gstm-welcome__head">
        <div class="gstm-welcome__head-inner">
            <img class="gstm-welcome__logo" src="<?php echo esc_url( GSTM_PLUGIN_URI . '/assets/img/icon.svg' ); ?>" width="40" height="40" alt="<?php esc_attr_e( 'Solid Testimonials', 'gs-testimonial' ); ?>">
            <h1><?php esc_html_e( 'Welcome to Solid Testimonials', 'gs-testimonial' ); ?></h1>
            <span class="gstm-welcome__ver">v<?php echo esc_html( GSTM_VERSION ); ?></span>
            <?php if ( gstm_fs()->is_trial() ) : ?>
                <span class="gstm-welcome__ver is-pro"><?php esc_html_e( 'Pro trial', 'gs-testimonial' ); ?></span>
            <?php elseif ( $is_pro ) : ?>
                <span class="gstm-welcome__ver is-pro"><?php esc_html_e( 'Pro', 'gs-testimonial' ); ?></span>
            <?php endif; ?>
        </div>
    </header>

    <nav class="gstm-welcome__tabs" aria-label="<?php esc_attr_e( 'Welcome page sections', 'gs-testimonial' ); ?>">
        <div class="tabs">
            <a class="tab current" href="#overview" aria-current="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/></svg>
                <?php esc_html_e( 'Overview', 'gs-testimonial' ); ?>
            </a>
            <a class="tab" href="#usage">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6h11M9 12h11M9 18h11"/><path d="M4 6h.01M4 12h.01M4 18h.01"/></svg>
                <?php esc_html_e( 'Usage', 'gs-testimonial' ); ?>
            </a>
            <a class="tab" href="#faq">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M9.5 9a2.5 2.5 0 1 1 3.5 2.3c-.6.3-1 .9-1 1.6v.6"/><path d="M12 17h.01"/></svg>
                <?php esc_html_e( 'FAQ', 'gs-testimonial' ); ?>
            </a>
            <a class="tab" href="#reviews">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2.8l2.8 5.8 6.4.8-4.7 4.4 1.2 6.3L12 17l-5.7 3.1 1.2-6.3-4.7-4.4 6.4-.8z"/></svg>
                <?php esc_html_e( 'Reviews', 'gs-testimonial' ); ?>
            </a>
            <a class="tab" href="#changelog">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                <?php esc_html_e( 'Changelog', 'gs-testimonial' ); ?>
            </a>
            <span class="tabs-indicator"></span>
        </div>
    </nav>

    <div class="gstm-welcome__content">

        <section id="overview" class="welcome-hero">
            <div class="welcome-copy">
                <p class="kicker"><?php esc_html_e( 'Thanks for choosing Solid Testimonials', 'gs-testimonial' ); ?></p>
                <h2><?php esc_html_e( 'Let your happy customers do the selling.', 'gs-testimonial' ); ?></h2>
                <p><?php esc_html_e( 'Add each testimonial once with the reviewer\'s photo, name, designation and star rating, then show them anywhere as a testimonial slider or grid. Pick a design in the shortcode builder, see it in the live preview, and paste one shortcode or block.', 'gs-testimonial' ); ?></p>
                <div class="welcome-stats">
                    <div><b><?php echo $is_pro ? 19 : 6; ?></b><?php esc_html_e( 'designs included', 'gs-testimonial' ); ?></div>
                    <div><b>7</b><?php esc_html_e( 'page builder integrations', 'gs-testimonial' ); ?></div>
                    <div><b><?php esc_html_e( 'Unlimited', 'gs-testimonial' ); ?></b><?php esc_html_e( 'testimonials', 'gs-testimonial' ); ?></div>
                </div>
                <div class="welcome-ctas">
                    <a class="btn btn-brand" href="#usage"><?php esc_html_e( 'Get started', 'gs-testimonial' ); ?></a>
                    <a class="btn btn-outline" href="<?php echo esc_url( $docs_url ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Read the docs', 'gs-testimonial' ); ?></a>
                    <a class="btn btn-outline" href="<?php echo esc_url( $demo_url ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'See live demo', 'gs-testimonial' ); ?></a>
                </div>
            </div>

            <div class="video-frame" style="--gstm-video-thumb: url('<?php echo esc_url( 'https://img.youtube.com/vi/' . $video_id . '/hqdefault.jpg' ); ?>');">
                <div class="browser-chrome"><span></span><span></span><span></span></div>
                <button type="button" class="play-btn" aria-label="<?php esc_attr_e( 'Play video', 'gs-testimonial' ); ?>" data-video="<?php echo esc_attr( $video_id ); ?>" data-title="<?php esc_attr_e( 'Solid Testimonials video', 'gs-testimonial' ); ?>"></button>
                <div class="frame-title"><?php esc_html_e( 'See Solid Testimonials in action', 'gs-testimonial' ); ?></div>
                <div class="frame-sub"><?php esc_html_e( 'Video · GS Plugins', 'gs-testimonial' ); ?></div>
                <a class="yt-watch" href="<?php echo esc_url( 'https://www.youtube.com/watch?v=' . $video_id ); ?>" target="_blank" rel="noopener">▶ <?php esc_html_e( 'Watch on YouTube', 'gs-testimonial' ); ?></a>
            </div>
        </section>

        <section id="usage" class="block">
            <div class="block-head">
                <p class="kicker"><?php esc_html_e( 'Usage', 'gs-testimonial' ); ?></p>
                <h3><?php esc_html_e( 'Your first testimonial section in four steps', 'gs-testimonial' ); ?></h3>
                <p><?php echo wp_kses_post( __( 'Everything lives under <b>Solid Testimonials</b> in your dashboard menu. Come back here anytime you need a refresher.', 'gs-testimonial' ) ); ?></p>
            </div>
            <div class="usage-steps">
                <div class="usage-step">
                    <div class="num">1</div>
                    <h4><?php esc_html_e( 'Add your testimonials', 'gs-testimonial' ); ?></h4>
                    <p><?php echo wp_kses_post( sprintf(
                        /* translators: 1: "Solid Testimonials → Add New" link, 2: "Install Demo" link */
                        __( 'Go to %1$s and add the testimonial text, the reviewer\'s photo, name, designation and rating. Want to try things first? Use %2$s.', 'gs-testimonial' ),
                        '<a href="' . esc_url( admin_url( 'post-new.php?post_type=gs_testimonial' ) ) . '">' . __( 'Solid Testimonials → Add New', 'gs-testimonial' ) . '</a>',
                        '<a href="' . esc_url( admin_url( 'edit.php?post_type=gs_testimonial&page=gst-shortcodes#/demo-data' ) ) . '">' . __( 'Install Demo', 'gs-testimonial' ) . '</a>'
                    ) ); ?></p>
                </div>
                <div class="usage-step">
                    <div class="num">2</div>
                    <h4><?php esc_html_e( 'Create a shortcode', 'gs-testimonial' ); ?></h4>
                    <p><?php echo wp_kses_post( sprintf(
                        /* translators: %s: "Solid Testimonials → Shortcodes" link */
                        __( 'Open %s, click <b>Create New Shortcode</b> and pick a view and design. The live preview updates as you change settings.', 'gs-testimonial' ),
                        '<a href="' . esc_url( admin_url( 'edit.php?post_type=gs_testimonial&page=gst-shortcodes' ) ) . '">' . __( 'Solid Testimonials → Shortcodes', 'gs-testimonial' ) . '</a>'
                    ) ); ?></p>
                </div>
                <div class="usage-step">
                    <div class="num">3</div>
                    <h4><?php esc_html_e( 'Fine-tune and save', 'gs-testimonial' ); ?></h4>
                    <p><?php echo wp_kses_post( __( 'Set the design, columns per device and carousel options in <b>General</b>, colors in <b>Style</b>, and categories and order in <b>Query</b>, then save to get a shortcode like <code>[gs_testimonial id=1]</code>.', 'gs-testimonial' ) ); ?></p>
                </div>
                <div class="usage-step">
                    <div class="num">4</div>
                    <h4><?php esc_html_e( 'Place it anywhere', 'gs-testimonial' ); ?></h4>
                    <p><?php echo wp_kses_post( __( 'Paste the shortcode into any page or post, or use the Solid Testimonials block, the Elementor widget or the Divi module.', 'gs-testimonial' ) ); ?></p>
                </div>
            </div>
        </section>

        <section id="faq" class="block">
            <div class="block-head">
                <p class="kicker"><?php esc_html_e( 'FAQ', 'gs-testimonial' ); ?></p>
                <h3><?php esc_html_e( 'Before you write in to support', 'gs-testimonial' ); ?></h3>
                <p><?php esc_html_e( 'Answers to the questions we hear most often.', 'gs-testimonial' ); ?></p>
            </div>
            <div class="faq">
                <?php foreach ( $faqs as $index => $faq ) : ?>
                    <div class="faq-item<?php echo 0 === $index ? ' open' : ''; ?>">
                        <button type="button" class="faq-q" aria-expanded="<?php echo 0 === $index ? 'true' : 'false'; ?>">
                            <span><?php echo esc_html( $faq['q'] ); ?></span><span class="chev" aria-hidden="true">▾</span>
                        </button>
                        <div class="faq-a"><?php echo wp_kses_post( $faq['a'] ); ?></div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="docs-band">
                <div>
                    <h4><?php esc_html_e( 'Didn\'t find your answer?', 'gs-testimonial' ); ?></h4>
                    <p><?php esc_html_e( 'The full documentation covers every setting, template override and page-builder integration.', 'gs-testimonial' ); ?></p>
                </div>
                <a class="btn btn-brand" href="<?php echo esc_url( $docs_url ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Open full documentation', 'gs-testimonial' ); ?> ↗</a>
            </div>
        </section>

        <section id="reviews" class="block">
            <div class="block-head">
                <p class="kicker"><?php esc_html_e( 'Reviews', 'gs-testimonial' ); ?></p>
                <h3><?php esc_html_e( 'Enjoying Solid Testimonials?', 'gs-testimonial' ); ?></h3>
                <p><?php esc_html_e( 'A short review on WordPress.org helps other site owners find the plugin, and tells us what to build next.', 'gs-testimonial' ); ?></p>
            </div>
            <div class="reviews-actions">
                <a class="btn btn-brand" href="https://wordpress.org/support/plugin/gs-testimonial/reviews/#new-post" target="_blank" rel="noopener"><?php esc_html_e( 'Write a review', 'gs-testimonial' ); ?> ↗</a>
                <a class="btn btn-outline" href="https://wordpress.org/support/plugin/gs-testimonial/reviews/" target="_blank" rel="noopener"><?php esc_html_e( 'Read reviews on WordPress.org', 'gs-testimonial' ); ?> ↗</a>
                <a class="btn btn-outline" href="<?php echo esc_url( tracked_url( 'https://www.gsplugins.com/contact/', 'welcome-page' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Request a feature', 'gs-testimonial' ); ?> ↗</a>
            </div>
        </section>

        <section id="changelog" class="block">
            <div class="block-head">
                <p class="kicker"><?php esc_html_e( 'Changelog', 'gs-testimonial' ); ?></p>
                <h3><?php esc_html_e( 'What\'s new in Solid Testimonials', 'gs-testimonial' ); ?></h3>
                <p><?php esc_html_e( 'The latest releases at a glance.', 'gs-testimonial' ); ?></p>
            </div>
            <div class="changelog">
                <?php foreach ( $releases as $index => $release ) : ?>
                    <article class="release">
                        <div class="release-head">
                            <h4><?php echo esc_html( sprintf( __( 'Version %s', 'gs-testimonial' ), $release['version'] ) ); ?></h4>
                            <?php if ( 0 === $index ) : ?>
                                <span class="latest"><?php esc_html_e( 'Latest', 'gs-testimonial' ); ?></span>
                            <?php endif; ?>
                            <?php if ( $release['date'] ) : ?>
                                <time><?php echo esc_html( $release['date'] ); ?></time>
                            <?php endif; ?>
                        </div>
                        <ul>
                            <?php foreach ( $release['items'] as $item ) :
                                $tag_class = strtolower( $item['tag'] );
                                $tag_class = in_array( $tag_class, $tag_classes, true ) ? $tag_class : 'other';
                                ?>
                                <li>
                                    <?php if ( $item['tag'] ) : ?>
                                        <span class="tag <?php echo esc_attr( $tag_class ); ?>"><?php echo esc_html( $item['tag'] ); ?></span>
                                    <?php endif; ?>
                                    <span><?php echo wp_kses_post( Welcome::format_changelog_text( $item['text'] ) ); ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </article>
                <?php endforeach; ?>
            </div>
            <p class="changelog-more"><a href="https://wordpress.org/plugins/gs-testimonial/#developers" target="_blank" rel="noopener"><?php esc_html_e( 'View full changelog', 'gs-testimonial' ); ?> ↗</a></p>
        </section>

    </div>
</div>
