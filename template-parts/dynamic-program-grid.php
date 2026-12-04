<?php
/**
 * Dynamic Interactivity API program grid rendered after REST filter updates.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="up-programmes-groups" data-wp-bind--hidden="!state.showDynamic" hidden>
	<template data-wp-each--section="state.dynamicSections">
		<div class="up-programmes-group">
			<h2
				class="up-programmes-group__title"
				data-wp-text="context.section.name"
				data-wp-bind--hidden="!state.showGroupHeading"
			></h2>
			<div class="up-programs-grid">
				<template data-wp-each--card="context.section.cards">
					<article class="up-program-card">
						<a
							class="up-program-card__link"
							data-wp-bind--href="context.card.url"
							data-wp-bind--data-track="context.card.trackJson"
						>
							<div class="up-program-card__media">
								<img
									class="up-program-card__image"
									data-wp-bind--src="context.card.imageUrl"
									data-wp-bind--alt="context.card.imageAlt"
									loading="lazy"
								/>
							</div>
							<div class="up-program-card__body">
								<h3 class="up-program-card__title" data-wp-text="context.card.title"></h3>
								<div class="up-program-card__rule" aria-hidden="true"></div>
								<dl class="up-program-card__meta">
									<div class="up-program-card__meta-item">
										<dt><?php esc_html_e( 'Academic Year', 'university-programs' ); ?></dt>
										<dd data-wp-text="context.card.academicYear"></dd>
									</div>
									<div class="up-program-card__meta-item">
										<dt><?php esc_html_e( 'Duration', 'university-programs' ); ?></dt>
										<dd data-wp-text="context.card.duration"></dd>
									</div>
								</dl>
							</div>
						</a>
					</article>
				</template>
			</div>
		</div>
	</template>
</div>
