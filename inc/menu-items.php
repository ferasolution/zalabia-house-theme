<?php
/**
 * Menu items: a simple post type the client edits in WP Admin > Menu items.
 *
 * Title = dish name, Excerpt = short description, Featured image = photo,
 * Order (Page Attributes) = position on the menu.
 *
 * @package zalabia-house
 */

defined( 'ABSPATH' ) || exit;

/**
 * Category choices.
 *
 * @return array
 */
function zh_menu_categories() {
	return array(
		'sweet'  => __( 'Zalabia and desserts', 'zalabia-house' ),
		'coffee' => __( 'Coffee', 'zalabia-house' ),
		'tea'    => __( 'Tea', 'zalabia-house' ),
	);
}

/**
 * Illustration styles used by the pair builder.
 *
 * @return array
 */
function zh_menu_arts() {
	return array(
		'syrup'  => 'Zalabia: syrup',
		'choc'   => 'Zalabia: chocolate',
		'pista'  => 'Zalabia: pistachio',
		'lotus'  => 'Zalabia: Lotus',
		'cinn'   => 'Zalabia: cinnamon sugar',
		'cream'  => 'Zalabia: cream and strawberry',
		'latte'  => 'Drink: latte',
		'esp'    => 'Drink: espresso',
		'arabic' => 'Drink: Arabic coffee',
		'ice'    => 'Drink: iced coffee',
		'karak'  => 'Drink: karak',
		'mint'   => 'Drink: mint tea',
	);
}

/**
 * Register the post type.
 */
function zh_register_menu_items() {
	register_post_type(
		'zh_menu_item',
		array(
			'labels'       => array(
				'name'          => __( 'Menu items', 'zalabia-house' ),
				'singular_name' => __( 'Menu item', 'zalabia-house' ),
				'add_new_item'  => __( 'Add menu item', 'zalabia-house' ),
				'edit_item'     => __( 'Edit menu item', 'zalabia-house' ),
				'all_items'     => __( 'All menu items', 'zalabia-house' ),
			),
			'public'       => false,
			'show_ui'      => true,
			'show_in_rest' => false,
			'menu_icon'    => 'dashicons-coffee',
			'menu_position'=> 20,
			'supports'     => array( 'title', 'excerpt', 'thumbnail', 'page-attributes' ),
		)
	);
}
add_action( 'init', 'zh_register_menu_items' );

/**
 * Meta box with price, category, badge and illustration.
 */
function zh_menu_meta_box() {
	add_meta_box( 'zh_menu_details', __( 'Menu details', 'zalabia-house' ), 'zh_menu_meta_box_html', 'zh_menu_item', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'zh_menu_meta_box' );

/**
 * Meta box markup.
 *
 * @param WP_Post $post Post.
 */
function zh_menu_meta_box_html( $post ) {
	wp_nonce_field( 'zh_menu_save', 'zh_menu_nonce' );
	$price = get_post_meta( $post->ID, 'zh_price', true );
	$cat   = get_post_meta( $post->ID, 'zh_cat', true );
	$badge = get_post_meta( $post->ID, 'zh_badge', true );
	$art   = get_post_meta( $post->ID, 'zh_art', true );
	?>
	<p><label><strong><?php esc_html_e( 'Price in USD', 'zalabia-house' ); ?></strong><br>
	<input type="number" step="0.01" min="0" name="zh_price" value="<?php echo esc_attr( $price ); ?>" style="width:160px"></label></p>
	<p><label><strong><?php esc_html_e( 'Category', 'zalabia-house' ); ?></strong><br>
	<select name="zh_cat">
		<?php foreach ( zh_menu_categories() as $k => $label ) : ?>
			<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $cat, $k ); ?>><?php echo esc_html( $label ); ?></option>
		<?php endforeach; ?>
	</select></label></p>
	<p><label><strong><?php esc_html_e( 'Badge (optional)', 'zalabia-house' ); ?></strong><br>
	<input type="text" name="zh_badge" value="<?php echo esc_attr( $badge ); ?>" placeholder="Best seller" style="width:260px"></label></p>
	<p><label><strong><?php esc_html_e( 'Drawing used in "Build a pair"', 'zalabia-house' ); ?></strong><br>
	<select name="zh_art">
		<?php foreach ( zh_menu_arts() as $k => $label ) : ?>
			<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $art, $k ); ?>><?php echo esc_html( $label ); ?></option>
		<?php endforeach; ?>
	</select></label></p>
	<p class="description"><?php esc_html_e( 'Write the short description in the Excerpt box and set the photo as the Featured image. Use Order (in Page Attributes) to sort the menu, lowest first.', 'zalabia-house' ); ?></p>
	<?php
}

/**
 * Save meta.
 *
 * @param int $post_id Post ID.
 */
function zh_menu_save( $post_id ) {
	if ( ! isset( $_POST['zh_menu_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['zh_menu_nonce'] ) ), 'zh_menu_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( isset( $_POST['zh_price'] ) ) {
		update_post_meta( $post_id, 'zh_price', round( max( 0, (float) wp_unslash( $_POST['zh_price'] ) ), 2 ) );
	}
	if ( isset( $_POST['zh_cat'] ) ) {
		$cat = sanitize_key( wp_unslash( $_POST['zh_cat'] ) );
		update_post_meta( $post_id, 'zh_cat', array_key_exists( $cat, zh_menu_categories() ) ? $cat : 'sweet' );
	}
	if ( isset( $_POST['zh_badge'] ) ) {
		update_post_meta( $post_id, 'zh_badge', sanitize_text_field( wp_unslash( $_POST['zh_badge'] ) ) );
	}
	if ( isset( $_POST['zh_art'] ) ) {
		$art = sanitize_key( wp_unslash( $_POST['zh_art'] ) );
		update_post_meta( $post_id, 'zh_art', array_key_exists( $art, zh_menu_arts() ) ? $art : 'syrup' );
	}
}
add_action( 'save_post_zh_menu_item', 'zh_menu_save' );

/**
 * Admin list columns.
 *
 * @param array $cols Columns.
 * @return array
 */
function zh_menu_columns( $cols ) {
	$new = array();
	foreach ( $cols as $k => $v ) {
		$new[ $k ] = $v;
		if ( 'title' === $k ) {
			$new['zh_price'] = __( 'Price', 'zalabia-house' );
			$new['zh_cat']   = __( 'Category', 'zalabia-house' );
			$new['zh_order'] = __( 'Order', 'zalabia-house' );
		}
	}
	return $new;
}
add_filter( 'manage_zh_menu_item_posts_columns', 'zh_menu_columns' );

/**
 * Admin list column values.
 *
 * @param string $col     Column.
 * @param int    $post_id Post ID.
 */
function zh_menu_column_value( $col, $post_id ) {
	if ( 'zh_price' === $col ) {
		echo esc_html( '$' . number_format( (float) get_post_meta( $post_id, 'zh_price', true ), 2 ) );
	} elseif ( 'zh_cat' === $col ) {
		$cats = zh_menu_categories();
		$c    = get_post_meta( $post_id, 'zh_cat', true );
		echo esc_html( isset( $cats[ $c ] ) ? $cats[ $c ] : '' );
	} elseif ( 'zh_order' === $col ) {
		echo esc_html( (string) get_post_field( 'menu_order', $post_id ) );
	}
}
add_action( 'manage_zh_menu_item_posts_custom_column', 'zh_menu_column_value', 10, 2 );

/**
 * Sample items so a fresh install shows a full menu. Runs once, on theme activation,
 * and only when there are no menu items yet.
 */
function zh_seed_menu() {
	if ( get_option( 'zh_menu_seeded' ) ) {
		return;
	}
	$existing = get_posts( array( 'post_type' => 'zh_menu_item', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids' ) );
	if ( $existing ) {
		update_option( 'zh_menu_seeded', 1 );
		return;
	}
	$items = array(
		array( 'Classic zalabia', 'Fried to order and dipped in warm, light syrup.', 6.99, 'sweet', 'syrup', 'House favourite', 'zalabia-bowl' ),
		array( 'Nutella zalabia', 'Warm Nutella over every piece. The one the kids always pick.', 8.49, 'sweet', 'choc', '', 'zalabia-caramel' ),
		array( 'Pistachio crunch', 'Syrup, crushed pistachio and a spoon of ashta cream on the side.', 8.99, 'sweet', 'pista', '', 'zalabia-wide' ),
		array( 'Lotus Biscoff', 'Melted Biscoff spread with crumbled Lotus biscuits.', 8.99, 'sweet', 'lotus', '', 'zalabia-caramel' ),
		array( 'Cinnamon sugar', 'Tossed hot in cinnamon sugar for a crisp, sparkly coat.', 6.99, 'sweet', 'cinn', '', 'zalabia-bowl' ),
		array( 'Strawberry cream', 'Fresh cream, strawberry sauce and fruit on top.', 8.99, 'sweet', 'cream', '', 'honey' ),
		array( 'Spanish latte', 'Double espresso with sweetened condensed milk, hot or iced.', 5.49, 'coffee', 'latte', 'Best seller', 'latte-top' ),
		array( 'Arabic coffee', 'Lightly roasted with cardamom, served in a dallah with dates.', 4.99, 'coffee', 'arabic', '', 'turkish-coffee' ),
		array( 'Iced caramel latte', 'Espresso, cold milk and caramel over ice.', 5.99, 'coffee', 'ice', '', 'latte-table' ),
		array( 'Espresso', 'A short, rich double shot. Simple and strong.', 3.49, 'coffee', 'esp', '', 'beans-tall' ),
		array( 'Karak chai', 'Strong black tea slow-cooked with milk, cardamom and saffron.', 3.99, 'tea', 'karak', 'Must try', 'karak' ),
		array( 'Moroccan mint tea', 'Green tea poured over fresh mint, sweetened the traditional way.', 3.99, 'tea', 'mint', '', 'mint-pour' ),
	);
	foreach ( $items as $i => $it ) {
		$id = wp_insert_post(
			array(
				'post_type'    => 'zh_menu_item',
				'post_status'  => 'publish',
				'post_title'   => $it[0],
				'post_excerpt' => $it[1],
				'menu_order'   => ( $i + 1 ) * 10,
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, 'zh_price', $it[2] );
			update_post_meta( $id, 'zh_cat', $it[3] );
			update_post_meta( $id, 'zh_art', $it[4] );
			update_post_meta( $id, 'zh_badge', $it[5] );
			update_post_meta( $id, 'zh_photo', $it[6] );
		}
	}
	update_option( 'zh_menu_seeded', 1 );
}
add_action( 'after_switch_theme', 'zh_seed_menu' );

/**
 * Menu items as plain data for the front page.
 *
 * @return array
 */
function zh_menu_data() {
	if ( zh_has_shop() ) {
		$shop = zh_shop_menu_data();
		if ( $shop ) {
			return $shop;
		}
	}
	$posts = get_posts(
		array(
			'post_type'   => 'zh_menu_item',
			'post_status' => 'publish',
			'numberposts' => 100,
			'orderby'     => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
		)
	);
	$out = array();
	foreach ( $posts as $p ) {
		$cat   = get_post_meta( $p->ID, 'zh_cat', true );
		$art   = get_post_meta( $p->ID, 'zh_art', true );
		$photo = get_the_post_thumbnail_url( $p, 'zh-card' );
		if ( ! $photo ) {
			$key   = sanitize_file_name( (string) get_post_meta( $p->ID, 'zh_photo', true ) );
			$key   = $key ? $key : ( 'sweet' === $cat ? 'zalabia-bowl' : ( 'tea' === $cat ? 'karak' : 'latte-top' ) );
			$photo = zh_media( $key . '.webp' );
		}
		$out[] = array(
			'id'  => 'm' . $p->ID,
			'n'   => wp_strip_all_tags( get_the_title( $p ) ),
			'd'   => wp_strip_all_tags( $p->post_excerpt ),
			'p'   => (float) get_post_meta( $p->ID, 'zh_price', true ),
			'c'   => array_key_exists( $cat, zh_menu_categories() ) ? $cat : 'sweet',
			'a'   => array_key_exists( $art, zh_menu_arts() ) ? $art : ( 'sweet' === $cat ? 'syrup' : 'latte' ),
			't'   => wp_strip_all_tags( (string) get_post_meta( $p->ID, 'zh_badge', true ) ),
			'img' => esc_url_raw( $photo ),
		);
	}
	return $out;
}

/**
 * One-time content fix: the client does not want rose water mentioned.
 * Runs once on any request after deploy and then marks itself done.
 */
function zh_fix_rose_water() {
	if ( get_option( 'zh_fix_rose_water' ) ) {
		return;
	}
	$posts = get_posts( array( 'post_type' => 'zh_menu_item', 'post_status' => 'any', 'numberposts' => -1 ) );
	foreach ( $posts as $p ) {
		if ( false === stripos( $p->post_excerpt, 'rose water' ) ) {
			continue;
		}
		$text = preg_replace( '/\s*(and\s+|with\s+)?(a\s+touch\s+of\s+)?rose\s+water/i', '', $p->post_excerpt );
		$text = preg_replace( '/light syrup\s*\./i', 'warm, light syrup.', $text );
		wp_update_post( array( 'ID' => $p->ID, 'post_excerpt' => trim( $text ) ) );
	}
	update_option( 'zh_fix_rose_water', 1 );
}
add_action( 'init', 'zh_fix_rose_water', 20 );
