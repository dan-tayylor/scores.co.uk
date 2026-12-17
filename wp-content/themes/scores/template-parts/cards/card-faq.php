<?php
/**
 * FAQ Card.
 *
 * @package scores
 * @since 1.0.0
 */

$question  = $args['question'];
$answer    = $args['answer'];
$answer_id = wp_unique_id( 'faq-answer-' );
?>

<div class="accordion-card dt:mb-6 dt:overflow-hidden dt:bg-white dt:rounded-lg dt:border dt:border-mist dt:px-6 dt:transition-all dt:duration-300 dt:ease-in-out">
	<button type="button" class="accordion-title dt:flex dt:w-full dt:items-start dt:justify-between dt:gap-6 dt:border-0 dt:bg-transparent dt:py-5 dt:text-left dt:cursor-pointer" aria-expanded="false" aria-controls="<?php echo esc_attr( $answer_id ); ?>">
		<span class="dt:text-lg dt:font-semibold"><?php echo esc_html( $question ); ?></span>
		<span class="plus-minus dt:relative dt:mt-1.5 dt:h-4 dt:w-4 dt:shrink-0" aria-hidden="true">
			<span class="plus-toggle dt:absolute dt:top-0 dt:h-full dt:w-0.5 dt:bg-green dt:transition-transform dt:duration-300 dt:ease-in-out"></span>
			<span class="dt:absolute dt:h-full dt:w-0.5 dt:rotate-90 dt:bg-green"></span>
		</span>
	</button>
	<div id="<?php echo esc_attr( $answer_id ); ?>" class="accordion-body dt:h-0 dt:transition-all dt:duration-300 dt:ease-in-out" aria-hidden="true">
		<div class="accordion-inner dt:opacity-0 dt:transition-opacity dt:duration-500 dt:ease-in-out">
			<div class="prose dt:pb-6 dt:pr-6 dt:text-neutral-600"><?php echo wp_kses_post( $answer ); ?></div>
		</div>
	</div>
</div>
