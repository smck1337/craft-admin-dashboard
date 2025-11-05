<?php
/**
 * Main plugin class for SleekAdmin.
 *
 * @package SleekAdmin
 */

if ( ! class_exists( 'SleekAdmin' ) ) {
    /**
     * SleekAdmin class.
     */
    class SleekAdmin {
        /**
         * Holds the singleton instance.
         *
         * @var SleekAdmin|null
         */
        protected static $instance = null;

        /**
         * Initialize the plugin and return the singleton instance.
         *
         * @return SleekAdmin
         */
        public static function init() {
            if ( null === self::$instance ) {
                self::$instance = new self();
            }

            return self::$instance;
        }

        /**
         * Constructor.
         */
        public function __construct() {
            add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_styles' ) );
            add_action( 'wp_dashboard_setup', array( $this, 'setup_dashboard' ) );
        }

        /**
         * Enqueue admin styles for the dashboard only.
         *
         * @param string $hook Current admin page hook.
         */
        public function enqueue_admin_styles( $hook ) {
            if ( 'index.php' !== $hook ) {
                return;
            }

            wp_enqueue_style(
                'sleek-admin-styles',
                SLEEK_ADMIN_PLUGIN_URL . 'assets/css/admin-style.css',
                array(),
                SLEEK_ADMIN_VERSION
            );
        }

        /**
         * Configure the dashboard by removing defaults and adding custom widgets.
         */
        public function setup_dashboard() {
            global $wp_meta_boxes;

            if ( is_array( $wp_meta_boxes ) ) {
                foreach ( $wp_meta_boxes as $context => $priorities ) {
                    foreach ( $priorities as $priority => $boxes ) {
                        if ( ! empty( $wp_meta_boxes[ $context ][ $priority ] ) && is_array( $wp_meta_boxes[ $context ][ $priority ] ) ) {
                            foreach ( array_keys( $wp_meta_boxes[ $context ][ $priority ] ) as $id ) {
                                unset( $wp_meta_boxes[ $context ][ $priority ][ $id ] );
                            }
                        }
                    }
                }
            }

            wp_add_dashboard_widget( 'sleek_welcome_header', __( 'Welcome', 'sleek-admin' ), array( $this, 'render_welcome_header_widget' ) );
            wp_add_dashboard_widget( 'sleek_quick_stats', __( 'Quick Statistics', 'sleek-admin' ), array( $this, 'render_quick_stats_widget' ) );
            wp_add_dashboard_widget( 'sleek_quick_links', __( 'Quick Links', 'sleek-admin' ), array( $this, 'render_quick_links_widget' ) );
        }

        /**
         * Render the welcome header widget.
         */
        public function render_welcome_header_widget() {
            $current_user = wp_get_current_user();
            $user_name    = $current_user && $current_user->exists() ? $current_user->display_name : __( 'there', 'sleek-admin' );
            ?>
            <div class="bg-white p-6 shadow-lg rounded-xl mb-6">
                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <div>
                        <h2 class="text-3xl font-bold text-gray-800 mb-2"><?php echo esc_html( sprintf( __( 'Welcome back, %s!', 'sleek-admin' ), $user_name ) ); ?></h2>
                        <p class="text-md text-gray-500"><?php esc_html_e( "Here's what's new on your site today.", 'sleek-admin' ); ?></p>
                    </div>
                    <a class="inline-flex items-center bg-gray-900 text-white font-semibold py-2 px-5 rounded-full shadow-lg hover:bg-gray-700 transition-colors" href="<?php echo esc_url( admin_url( 'post-new.php' ) ); ?>">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m7-7H5"></path>
                        </svg>
                        <span><?php esc_html_e( 'New Post', 'sleek-admin' ); ?></span>
                    </a>
                </div>
            </div>
            <?php
        }

        /**
         * Render the quick stats widget.
         */
        public function render_quick_stats_widget() {
            $post_counts    = wp_count_posts( 'post' );
            $page_counts    = wp_count_posts( 'page' );
            $comment_counts = wp_count_comments();

            $stats = array(
                array(
                    'label' => __( 'Published Posts', 'sleek-admin' ),
                    'value' => isset( $post_counts->publish ) ? (int) $post_counts->publish : 0,
                    'icon'  => 'dashicons-admin-post',
                    'color' => 'blue',
                ),
                array(
                    'label' => __( 'Published Pages', 'sleek-admin' ),
                    'value' => isset( $page_counts->publish ) ? (int) $page_counts->publish : 0,
                    'icon'  => 'dashicons-admin-page',
                    'color' => 'emerald',
                ),
                array(
                    'label' => __( 'Total Comments', 'sleek-admin' ),
                    'value' => isset( $comment_counts->total_comments ) ? (int) $comment_counts->total_comments : 0,
                    'icon'  => 'dashicons-admin-comments',
                    'color' => 'purple',
                ),
            );
            ?>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <?php foreach ( $stats as $stat ) :
                    $color_classes = $this->get_color_classes( $stat['color'] );
                    ?>
                    <div class="bg-white p-6 rounded-xl shadow-lg">
                        <div class="flex items-center justify-between">
                            <div class="<?php echo esc_attr( $color_classes['background'] ); ?> <?php echo esc_attr( $color_classes['text'] ); ?> rounded-full p-2">
                                <span class="dashicons <?php echo esc_attr( $stat['icon'] ); ?> text-xl"></span>
                            </div>
                        </div>
                        <div class="mt-6">
                            <p class="text-sm font-medium text-gray-500 uppercase tracking-wider"><?php echo esc_html( $stat['label'] ); ?></p>
                            <p class="mt-2 text-4xl font-bold text-gray-900"><?php echo esc_html( number_format_i18n( $stat['value'] ) ); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php
        }

        /**
         * Render the quick links widget.
         */
        public function render_quick_links_widget() {
            $links = array(
                array(
                    'label' => __( 'Manage Themes', 'sleek-admin' ),
                    'url'   => admin_url( 'themes.php' ),
                ),
                array(
                    'label' => __( 'Customize', 'sleek-admin' ),
                    'url'   => admin_url( 'customize.php' ),
                ),
                array(
                    'label' => __( 'View Site', 'sleek-admin' ),
                    'url'   => home_url( '/' ),
                ),
                array(
                    'label' => __( 'Manage Plugins', 'sleek-admin' ),
                    'url'   => admin_url( 'plugins.php' ),
                ),
            );
            ?>
            <div class="bg-white p-6 rounded-xl shadow-lg">
                <h3 class="text-xl font-semibold text-gray-800 mb-4"><?php esc_html_e( 'Quick Links', 'sleek-admin' ); ?></h3>
                <ul class="divide-y divide-gray-200">
                    <?php foreach ( $links as $link ) : ?>
                        <li>
                            <a class="flex items-center justify-between py-4 group" href="<?php echo esc_url( $link['url'] ); ?>">
                                <span class="font-medium text-gray-700 group-hover:text-blue-600"><?php echo esc_html( $link['label'] ); ?></span>
                                <svg class="w-5 h-5 text-gray-400 group-hover:text-blue-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php
        }

        /**
         * Helper to map color names to Tailwind utility classes.
         *
         * @param string $color Color key.
         * @return array
         */
        protected function get_color_classes( $color ) {
            $map = array(
                'blue'   => array(
                    'background' => 'bg-blue-100',
                    'text'       => 'text-blue-600',
                ),
                'emerald' => array(
                    'background' => 'bg-emerald-100',
                    'text'       => 'text-emerald-600',
                ),
                'purple' => array(
                    'background' => 'bg-purple-100',
                    'text'       => 'text-purple-600',
                ),
            );

            return isset( $map[ $color ] ) ? $map[ $color ] : $map['blue'];
        }
    }
}
