<?php
/**
 * Neora Child Starter — client identity, reusable components and homepage composition.
 *
 * @package NeoraChildStarter
 */
declare(strict_types=1);
if ( ! defined( 'ABSPATH' ) ) { exit; }

if ( ! defined( 'NEORA_CHILD_VERSION' ) ) { define( 'NEORA_CHILD_VERSION', '0.2.0' ); }
if ( ! defined( 'NEORA_CHILD_DIR' ) ) { define( 'NEORA_CHILD_DIR', get_stylesheet_directory() ); }
if ( ! defined( 'NEORA_CHILD_URI' ) ) { define( 'NEORA_CHILD_URI', get_stylesheet_directory_uri() ); }

if ( ! function_exists( 'neora_child_register_components' ) ) {
  function neora_child_register_components( object $registry ): void {
    if ( ! method_exists( $registry, 'register' ) ) { return; }
    $components = [
      'child/home-hero' => 'home-hero',
      'child/section-heading' => 'section-heading',
      'child/project-card' => 'project-card',
      'child/service-card' => 'service-card',
      'child/feature-item' => 'feature-item',
      'child/process-step' => 'process-step',
      'child/final-cta' => 'final-cta',
      'child/cta-banner' => 'cta-banner',
    ];
    foreach ( $components as $slug => $file ) {
      $registry->register( $slug, [
        'template' => 'components/child/' . $file,
        'defaults' => [],
      ] );
    }
  }
}

if ( ! function_exists( 'neora_child_allow_shortcodes' ) ) {
  function neora_child_allow_shortcodes( array $allowed ): array {
    foreach ( [ 'child/home-hero', 'child/section-heading', 'child/project-card', 'child/service-card', 'child/feature-item', 'child/process-step', 'child/final-cta', 'child/cta-banner' ] as $slug ) {
      if ( ! in_array( $slug, $allowed, true ) ) { $allowed[] = $slug; }
    }
    return $allowed;
  }
}

if ( ! function_exists( 'neora_child_enqueue_assets' ) ) {
  function neora_child_enqueue_assets(): void {
    $manifest_path = NEORA_CHILD_DIR . '/dist/.vite/manifest.json';
    $manifest = is_readable( $manifest_path ) ? json_decode( (string) file_get_contents( $manifest_path ), true ) : [];
    if ( ! is_array( $manifest ) ) { $manifest = []; }
    if ( isset( $manifest['src/styles/main.css']['file'] ) ) {
      $asset = (string) $manifest['src/styles/main.css']['file'];
      $path = NEORA_CHILD_DIR . '/dist/' . ltrim( $asset, '/' );
      wp_enqueue_style( 'neora-child-styles', NEORA_CHILD_URI . '/dist/' . ltrim( $asset, '/' ), [], is_readable( $path ) ? (string) filemtime( $path ) : NEORA_CHILD_VERSION );
    }
    if ( isset( $manifest['src/main.js']['file'] ) ) {
      $asset = (string) $manifest['src/main.js']['file'];
      $path = NEORA_CHILD_DIR . '/dist/' . ltrim( $asset, '/' );
      wp_enqueue_script( 'neora-child-main', NEORA_CHILD_URI . '/dist/' . ltrim( $asset, '/' ), [], is_readable( $path ) ? (string) filemtime( $path ) : NEORA_CHILD_VERSION, true );
    }
  }
}

add_action( 'neora_theme_register_components', 'neora_child_register_components', 10 );
add_filter( 'neora_theme_shortcode_allowed_components', 'neora_child_allow_shortcodes', 10 );
add_action( 'wp_enqueue_scripts', 'neora_child_enqueue_assets', 30 );
