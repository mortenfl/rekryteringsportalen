<?php
/**
 * Imports Perla's content from demo/content (migrated from perlasthlm.se).
 *
 * Safe to run on the live site: existing pages are left alone unless "update pages"
 * is chosen, and prices/menu/FAQ/workshops are only created when missing.
 * Used by the "Kom igång" page and by `wp perla import`.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

/**
 * Importer.
 */
class Perla_Importer {

	/**
	 * Log lines.
	 *
	 * @var string[]
	 */
	public $log = array();

	/**
	 * Options.
	 *
	 * @var array<string,bool>
	 */
	private $opts;

	/**
	 * Content data.
	 *
	 * @var array
	 */
	private $data;

	/**
	 * Constructor.
	 *
	 * @param array $opts update_pages, images, products, menus, front, settings, structured, redirects.
	 */
	public function __construct( $opts = array() ) {
		$this->opts = wp_parse_args(
			array_map( 'perla_bool', $opts ),
			array(
				'pages'        => true,
				'update_pages' => false,
				'images'       => false,
				'products'     => false,
				'menus'        => true,
				'front'        => true,
				'settings'     => false,
				'structured'   => true,
				'redirects'    => true,
			)
		);
		$file       = PERLA_DIR . '/demo/content/content.json';
		$this->data = file_exists( $file ) ? (array) json_decode( (string) file_get_contents( $file ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	}

	/**
	 * Runs the import.
	 *
	 * @return string[] Log.
	 */
	public function run() {
		if ( ! $this->data ) {
			$this->log[] = __( 'Hittade inget innehåll att importera.', 'perla' );
			return $this->log;
		}
		if ( $this->opts['settings'] ) {
			$count = perla_import_mods( $this->data['settings'] ?? array() );
			/* translators: %d: count */
			$this->log[] = sprintf( __( 'Inställningar: %d värden sparade.', 'perla' ), $count );
		}
		if ( $this->opts['structured'] ) {
			$this->import_prices();
			$this->import_menu();
			$this->import_faq();
			$this->import_events();
		}
		if ( $this->opts['pages'] ) {
			$this->import_pages();
			$this->import_posts();
		}
		if ( $this->opts['products'] ) {
			$this->import_products();
		}
		if ( $this->opts['images'] ) {
			$this->import_theme_images();
		}
		if ( $this->opts['menus'] ) {
			$this->import_menus();
		}
		if ( $this->opts['front'] ) {
			$this->set_front_page();
		}
		if ( $this->opts['redirects'] ) {
			$this->import_redirects();
		}
		do_action( 'perla_content_imported', $this );
		return $this->log;
	}

	/**
	 * Gets or creates a term, storing its position for ordering.
	 *
	 * @param string $name     Name.
	 * @param string $taxonomy Taxonomy.
	 * @param int    $order    Order.
	 * @return int Term ID.
	 */
	private function term( $name, $taxonomy, $order = 0 ) {
		$term = get_term_by( 'name', $name, $taxonomy );
		if ( ! $term ) {
			$created = wp_insert_term( $name, $taxonomy );
			if ( is_wp_error( $created ) ) {
				return 0;
			}
			$id = (int) $created['term_id'];
		} else {
			$id = (int) $term->term_id;
		}
		update_term_meta( $id, 'perla_order', $order );
		return $id;
	}

	/**
	 * Finds a post by title within a post type (and optionally a term).
	 *
	 * @param string $title     Title.
	 * @param string $post_type Post type.
	 * @param int    $term_id   Term ID.
	 * @param string $taxonomy  Taxonomy.
	 * @return int
	 */
	private function find( $title, $post_type, $term_id = 0, $taxonomy = '' ) {
		$args = array(
			'post_type'      => $post_type,
			'post_status'    => 'any',
			'title'          => $title,
			'posts_per_page' => 1,
			'fields'         => 'ids',
		);
		if ( $term_id ) {
			$args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				array(
					'taxonomy' => $taxonomy,
					'terms'    => $term_id,
				),
			);
		}
		$ids = get_posts( $args );
		return $ids ? (int) $ids[0] : 0;
	}

	/**
	 * Price list.
	 */
	private function import_prices() {
		$created = 0;
		foreach ( (array) ( $this->data['prices'] ?? array() ) as $g => $group ) {
			$term = $this->term( $group['cat'], 'perla_price_cat', $g );
			foreach ( $group['items'] as $i => list( $name, $price, $prefix ) ) {
				if ( $this->find( $name, 'perla_price', $term, 'perla_price_cat' ) ) {
					continue;
				}
				$id = wp_insert_post(
					array(
						'post_type'   => 'perla_price',
						'post_status' => 'publish',
						'post_title'  => $name,
						'menu_order'  => $i,
					)
				);
				if ( $id && ! is_wp_error( $id ) ) {
					update_post_meta( $id, '_perla_price', $price );
					update_post_meta( $id, '_perla_prefix', $prefix );
					wp_set_object_terms( $id, array( $term ), 'perla_price_cat' );
					++$created;
				}
			}
		}
		/* translators: %d: count */
		$this->log[] = sprintf( __( 'Prislista: %d nya priser.', 'perla' ), $created );
	}

	/**
	 * Café menu.
	 */
	private function import_menu() {
		$created = 0;
		foreach ( (array) ( $this->data['menu'] ?? array() ) as $g => $group ) {
			$term = $this->term( $group['cat'], 'perla_menu_cat', $g );
			foreach ( $group['items'] as $i => $name ) {
				if ( $this->find( $name, 'perla_menu_item', $term, 'perla_menu_cat' ) ) {
					continue;
				}
				$id = wp_insert_post(
					array(
						'post_type'   => 'perla_menu_item',
						'post_status' => 'publish',
						'post_title'  => $name,
						'menu_order'  => $i,
					)
				);
				if ( $id && ! is_wp_error( $id ) ) {
					wp_set_object_terms( $id, array( $term ), 'perla_menu_cat' );
					++$created;
				}
			}
		}
		/* translators: %d: count */
		$this->log[] = sprintf( __( 'Cafémeny: %d nya rader.', 'perla' ), $created );
	}

	/**
	 * FAQ.
	 */
	private function import_faq() {
		$created = 0;
		$cats    = array();
		foreach ( (array) ( $this->data['faq'] ?? array() ) as $i => $item ) {
			if ( ! isset( $cats[ $item['cat'] ] ) ) {
				$cats[ $item['cat'] ] = $this->term( $item['cat'], 'perla_faq_cat', count( $cats ) );
			}
			if ( $this->find( $item['q'], 'perla_faq' ) ) {
				continue;
			}
			$id = wp_insert_post(
				array(
					'post_type'    => 'perla_faq',
					'post_status'  => 'publish',
					'post_title'   => $item['q'],
					'post_content' => wp_kses_post( $item['a'] ),
					'menu_order'   => $i,
				)
			);
			if ( $id && ! is_wp_error( $id ) ) {
				wp_set_object_terms( $id, array( $cats[ $item['cat'] ] ), 'perla_faq_cat' );
				++$created;
			}
		}
		/* translators: %d: count */
		$this->log[] = sprintf( __( 'FAQ: %d nya frågor.', 'perla' ), $created );
	}

	/**
	 * Workshops with dates.
	 */
	private function import_events() {
		$created = 0;
		foreach ( (array) ( $this->data['events'] ?? array() ) as $event ) {
			$exists = get_posts(
				array(
					'post_type'      => 'perla_event',
					'post_status'    => 'any',
					'title'          => $event['title'],
					'meta_key'       => '_perla_start', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
					'meta_value'     => $event['start'], // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
					'fields'         => 'ids',
					'posts_per_page' => 1,
				)
			);
			if ( $exists ) {
				continue;
			}
			$id = wp_insert_post(
				array(
					'post_type'    => 'perla_event',
					'post_status'  => 'publish',
					'post_title'   => $event['title'],
					'post_excerpt' => $event['excerpt'] ?? '',
				)
			);
			if ( $id && ! is_wp_error( $id ) ) {
				update_post_meta( $id, '_perla_start', $event['start'] );
				update_post_meta( $id, '_perla_end', $event['end'] ? $event['end'] : $event['start'] );
				update_post_meta( $id, '_perla_price', $event['price'] );
				update_post_meta( $id, '_perla_seats', $event['seats'] );
				update_post_meta( $id, '_perla_page', $event['page'] );
				++$created;
				if ( ! empty( $event['note'] ) ) {
					$this->log[] = $event['title'] . ' ' . $event['start'] . ': ' . $event['note'];
				}
			}
		}
		/* translators: %d: count */
		$this->log[] = sprintf( __( 'Workshops: %d nya datum.', 'perla' ), $created );
	}

	/**
	 * Downloads an image from perlasthlm.se into the media library (or finds it there).
	 *
	 * @param string $url URL.
	 * @return int Attachment ID or 0.
	 */
	private function attachment( $url ) {
		if ( ! $url ) {
			return 0;
		}
		$id = perla_attachment_for_url( $url );
		if ( $id || ! $this->opts['images'] ) {
			return (int) $id;
		}
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';
		$id = media_sideload_image( $url, 0, null, 'id' );
		if ( is_wp_error( $id ) ) {
			return 0;
		}
		update_post_meta( $id, '_perla_source_url', $url );
		return (int) $id;
	}

	/**
	 * Downloads the default images of Theme Adjustments (hero, cards) so they get srcset.
	 */
	private function import_theme_images() {
		$count = 0;
		foreach ( perla_defaults() as $key => $value ) {
			if ( is_string( $value ) && str_starts_with( $value, PERLA_UPLOADS ) && $this->attachment( $value ) ) {
				++$count;
			}
		}
		/* translators: %d: count */
		$this->log[] = sprintf( __( 'Startsidans bilder: %d i mediebiblioteket.', 'perla' ), $count );
	}

	/**
	 * Replaces image URLs in content with local attachments when available.
	 *
	 * @param string $content Content.
	 * @return string
	 */
	private function localize_images( $content ) {
		if ( ! preg_match_all( '#' . preg_quote( PERLA_UPLOADS, '#' ) . '[^"\']+#', $content, $m ) ) {
			return $content;
		}
		foreach ( array_unique( $m[0] ) as $url ) {
			$id = $this->attachment( $url );
			if ( $id ) {
				$local   = wp_get_attachment_image_url( $id, 'large' );
				$content = str_replace( $url, (string) $local, $content );
				$content = str_replace( '<!-- wp:image {"sizeSlug":"large"} -->' . "\n" . '<figure class="wp-block-image size-large"><img src="' . $local . '"', '<!-- wp:image {"id":' . $id . ',"sizeSlug":"large"} -->' . "\n" . '<figure class="wp-block-image size-large"><img src="' . $local . '" class="wp-image-' . $id . '"', $content );
			}
		}
		return $content;
	}

	/**
	 * Pages.
	 */
	private function import_pages() {
		$created = 0;
		$updated = 0;
		$keys    = array(
			'label'      => '_perla_exp_label',
			'price_from' => '_perla_exp_price',
			'duration'   => '_perla_exp_duration',
			'group_min'  => '_perla_exp_group_min',
			'group_max'  => '_perla_exp_group_max',
			'age'        => '_perla_exp_age',
			'packages'   => '_perla_exp_packages',
			'fika'       => '_perla_exp_fika',
			'slots'      => '_perla_exp_slots',
			'cta'        => '_perla_exp_cta',
			'featured'   => '_perla_exp_featured',
			'order'      => '_perla_exp_order',
			'includes'   => '_perla_exp_includes',
		);
		foreach ( (array) ( $this->data['pages'] ?? array() ) as $order => $page ) {
			$existing = get_page_by_path( $page['slug'] );
			if ( $existing && ! $this->opts['update_pages'] ) {
				$id = $existing->ID;
			} else {
				$postarr = array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_title'   => $page['title'],
					'post_name'    => $page['slug'],
					'post_content' => $this->localize_images( $page['content'] ),
					'post_excerpt' => $page['excerpt'] ?? '',
					'menu_order'   => $order,
				);
				if ( $existing ) {
					$postarr['ID'] = $existing->ID;
					// Pages built with Elementor are switched to the imported block content.
					delete_post_meta( $existing->ID, '_elementor_edit_mode' );
					$id = wp_update_post( wp_slash( $postarr ) );
					++$updated;
				} else {
					$id = wp_insert_post( wp_slash( $postarr ) );
					++$created;
				}
				if ( ! $id || is_wp_error( $id ) ) {
					continue;
				}
				update_post_meta( $id, '_wp_page_template', $page['template'] ?? 'default' );
			}

			// Experience data is filled in when missing, even for existing pages.
			if ( ! empty( $page['experience'] ) ) {
				if ( ! $existing || $this->opts['update_pages'] || ! get_post_meta( $id, '_perla_exp_label', true ) ) {
					update_post_meta( $id, '_wp_page_template', 'templates/template-experience.php' );
					foreach ( $page['experience'] as $key => $value ) {
						if ( ! isset( $keys[ $key ] ) ) {
							continue;
						}
						$value = 'featured' === $key ? ( $value ? '1' : '' ) : $value;
						update_post_meta( $id, $keys[ $key ], is_array( $value ) ? $value : (string) $value );
					}
					if ( ! empty( $page['excerpt'] ) && ( $this->opts['update_pages'] || ! get_post_meta( $id, '_perla_exp_summary', true ) ) ) {
						update_post_meta( $id, '_perla_exp_summary', $page['excerpt'] );
					}
				}
				if ( ! has_post_thumbnail( $id ) && ! empty( $page['image'] ) ) {
					$thumb = $this->attachment( $page['image'] );
					if ( $thumb ) {
						set_post_thumbnail( $id, $thumb );
					}
				}
			}
		}
		/* translators: 1: created, 2: updated */
		$this->log[] = sprintf( __( 'Sidor: %1$d nya, %2$d uppdaterade.', 'perla' ), $created, $updated );
	}

	/**
	 * News posts.
	 */
	private function import_posts() {
		foreach ( (array) ( $this->data['posts'] ?? array() ) as $post ) {
			if ( get_page_by_path( $post['slug'], OBJECT, 'post' ) ) {
				continue;
			}
			$cat = $post['category'] ? (int) wp_create_category( $post['category'] ) : 0;
			wp_insert_post(
				wp_slash(
					array(
						'post_type'     => 'post',
						'post_status'   => 'publish',
						'post_title'    => $post['title'],
						'post_name'     => $post['slug'],
						'post_content'  => $this->localize_images( $post['content'] ),
						'post_date'     => $post['date'],
						'post_category' => $cat ? array( $cat ) : array(),
					)
				)
			);
			$this->log[] = __( 'Nyhet importerad:', 'perla' ) . ' ' . $post['title'];
		}
	}

	/**
	 * WooCommerce products from demo/content/products.csv.
	 */
	private function import_products() {
		if ( ! perla_has_woo() ) {
			$this->log[] = __( 'Produkter: WooCommerce är inte aktivt – hoppades över.', 'perla' );
			return;
		}
		$file = PERLA_DIR . '/demo/content/products.csv';
		$fh   = fopen( $file, 'r' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fopen
		if ( ! $fh ) {
			return;
		}
		$head    = fgetcsv( $fh, 0, ',', '"', '\\' );
		$created = 0;
		while ( ( $row = fgetcsv( $fh, 0, ',', '"', '\\' ) ) !== false ) { // phpcs:ignore Generic.CodeAnalysis.AssignmentInCondition.FoundInWhileCondition
			$r = array_combine( $head, $row );
			if ( ! $r || wc_get_product_id_by_sku( $r['SKU'] ) ) {
				continue;
			}
			$product = new WC_Product_Simple();
			$product->set_name( $r['Name'] );
			$product->set_sku( $r['SKU'] );
			$product->set_regular_price( $r['Regular price'] );
			$product->set_short_description( wp_kses_post( $r['Short description'] ) );
			$product->set_description( wp_kses_post( $r['Description'] ) );
			$product->set_status( 'publish' );
			$cat_ids = array();
			foreach ( array_filter( array_map( 'trim', explode( ',', $r['Categories'] ) ) ) as $cat ) {
				$slug = 'Presentkort' === $cat ? 'presenkort' : sanitize_title( $cat );
				$term = get_term_by( 'slug', $slug, 'product_cat' );
				if ( ! $term ) {
					$new  = wp_insert_term( $cat, 'product_cat', array( 'slug' => $slug ) );
					$term = is_wp_error( $new ) ? null : get_term( $new['term_id'], 'product_cat' );
				}
				if ( $term ) {
					$cat_ids[] = $term->term_id;
				}
			}
			$product->set_category_ids( $cat_ids );
			$images = array_filter( array_map( 'trim', explode( ',', $r['Images'] ) ) );
			if ( $images ) {
				$first = $this->attachment( (string) reset( $images ) );
				if ( $first ) {
					$product->set_image_id( $first );
				}
			}
			$product->save();
			++$created;
		}
		fclose( $fh ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose
		/* translators: %d: count */
		$this->log[] = sprintf( __( 'Produkter: %d nya.', 'perla' ), $created );
	}

	/**
	 * Navigation menus, linked to pages so they follow slug changes.
	 */
	private function import_menus() {
		$names     = array(
			'primary' => __( 'Huvudmeny', 'perla' ),
			'footer'  => __( 'Sidfot', 'perla' ),
			'legal'   => __( 'Sidfot – villkor', 'perla' ),
		);
		$locations = get_theme_mod( 'nav_menu_locations', array() );
		foreach ( $names as $location => $name ) {
			if ( ! empty( $locations[ $location ] ) && wp_get_nav_menu_object( $locations[ $location ] ) ) {
				continue;
			}
			$menu = wp_get_nav_menu_object( $name );
			if ( ! $menu ) {
				$menu_id = wp_create_nav_menu( $name );
				if ( is_wp_error( $menu_id ) ) {
					continue;
				}
				$this->menu_items( $menu_id, (array) ( $this->data['menus'][ $location ] ?? array() ), 0 );
			} else {
				$menu_id = $menu->term_id;
			}
			$locations[ $location ] = $menu_id;
			$this->log[]            = __( 'Meny skapad:', 'perla' ) . ' ' . $name;
		}
		set_theme_mod( 'nav_menu_locations', $locations );
	}

	/**
	 * Adds menu items recursively.
	 *
	 * @param int   $menu_id Menu ID.
	 * @param array $items   Items [label, url, children?].
	 * @param int   $parent_id Parent item ID.
	 */
	private function menu_items( $menu_id, $items, $parent_id ) {
		foreach ( $items as $pos => $item ) {
			$label = $item[0];
			$url   = $item[1];
			$args  = array(
				'menu-item-title'     => $label,
				'menu-item-status'    => 'publish',
				'menu-item-parent-id' => $parent_id,
				'menu-item-position'  => $pos + 1,
			);
			$page  = '/boka-bord/' === $url ? null : get_page_by_path( trim( $url, '/' ) );
			if ( $page ) {
				$args['menu-item-type']      = 'post_type';
				$args['menu-item-object']    = 'page';
				$args['menu-item-object-id'] = $page->ID;
			} else {
				$args['menu-item-type'] = 'custom';
				$args['menu-item-url']  = '/boka-bord/' === $url ? '#perla-booking' : home_url( $url );
			}
			if ( '/boka-bord/' === $url ) {
				$args['menu-item-classes'] = 'perla-menu-booking';
			}
			$id = wp_update_nav_menu_item( $menu_id, 0, $args );
			if ( ! is_wp_error( $id ) && ! empty( $item[2] ) ) {
				$this->menu_items( $menu_id, $item[2], $id );
			}
		}
	}

	/**
	 * Static front page and posts page.
	 */
	private function set_front_page() {
		$home = get_page_by_path( 'home' );
		$news = get_page_by_path( 'nyheter' );
		if ( $home ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $home->ID );
		}
		if ( $news ) {
			update_option( 'page_for_posts', $news->ID );
		}
		$this->log[] = __( 'Startsida och nyhetssida inställda.', 'perla' );
	}

	/**
	 * Redirects: into the Redirection plugin when active, otherwise handled by the theme.
	 */
	private function import_redirects() {
		$rows = perla_redirect_rules();
		if ( class_exists( 'Red_Item' ) && class_exists( 'Red_Group' ) && ! get_option( 'perla_redirects_imported' ) ) {
			$groups = Red_Group::get_all();
			$group  = $groups ? (int) $groups[0]['id'] : 1;
			$count  = 0;
			foreach ( $rows as $source => $target ) {
				$result = Red_Item::create(
					array(
						'url'         => $source,
						'action_data' => array( 'url' => $target ),
						'action_type' => 'url',
						'action_code' => 301,
						'match_type'  => 'url',
						'group_id'    => $group,
					)
				);
				$count += is_wp_error( $result ) ? 0 : 1;
			}
			update_option( 'perla_redirects_imported', 1, false );
			/* translators: %d: count */
			$this->log[] = sprintf( __( 'Omdirigeringar: %d tillagda i Redirection.', 'perla' ), $count );
			return;
		}
		/* translators: %d: count */
		$this->log[] = sprintf( __( 'Omdirigeringar: %d hanteras av temat (gäller bara adresser som annars ger 404).', 'perla' ), count( $rows ) );
	}
}
