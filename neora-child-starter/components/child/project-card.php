<?php
/** Neora Studio — portfolio project card. */
declare(strict_types=1);
if ( ! defined( 'ABSPATH' ) ) { exit; }
$title = (string) ( $neora_args['title'] ?? 'Project title' );
$category = (string) ( $neora_args['category'] ?? 'Digital experience' );
$number = (string) ( $neora_args['number'] ?? '01' );
$style = sanitize_html_class( (string) ( $neora_args['visual'] ?? 'aurora' ) );
$href = (string) ( $neora_args['href'] ?? '#contact' );
?>
<a class="ns-project" href="<?php echo esc_url( $href ); ?>">
  <div class="ns-project__visual ns-project__visual--<?php echo esc_attr( $style ); ?>">
    <span class="ns-project__number"><?php echo esc_html( $number ); ?> / SELECTED WORK</span>
    <div class="ns-project-art" aria-hidden="true">
      <?php if ( 'atelier' === $style ) : ?>
        <div class="ns-art-atelier"><span>ATELIER</span><i></i><b>Objects<br>of meaning.</b></div>
      <?php elseif ( 'commerce' === $style ) : ?>
        <div class="ns-art-commerce"><span>FORM / FUNCTION</span><b>Less,<br>but better.</b><i></i><small>COLLECTION 01&nbsp; ↗</small></div>
      <?php else : ?>
        <div class="ns-art-aurora"><i></i><b>Beyond<br>the ordinary.</b><span>AN IMMERSIVE DIGITAL WORLD</span></div>
      <?php endif; ?>
    </div>
    <span class="ns-project__arrow" aria-hidden="true">↗</span>
  </div>
  <div class="ns-project__meta"><div><h3><?php echo esc_html( $title ); ?></h3><p><?php echo esc_html( $category ); ?></p></div><span class="ns-project__view">VIEW PROJECT&nbsp; ↗</span></div>
</a>
