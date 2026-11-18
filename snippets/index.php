<?php

// Config
$config   = pwConfig::load('pwquote');
$settings = $config['content'];
$defaults = $config['defaults'];

// Custom Background
pwSnippet::customCss($block);

// Section + Grid open
echo pwSnippet::sectionOpen('quote', $block, $settings);
echo pwSnippet::gridOpen($block);

// with an image: the image and the quote in a box over its edge (phones:
// one below the other); its look: Project Wizard › Quote › Design
$image = $block->image()->toFile();
if ($image):
	$ratio = in_array($defaults['item-image-ratio'] ?? '3-4', ['original', '3-4', '4-5', '1-1'], true) ? ($defaults['item-image-ratio'] ?? '3-4') : '3-4';
	$box   = in_array($defaults['item-box-position'] ?? 'middle', ['top', 'middle', 'bottom'], true) ? ($defaults['item-box-position'] ?? 'middle') : 'middle';
	echo '<div data-quote-media data-image-position="'.($block->imageposition()->value() === 'right' ? 'right' : 'left').'" data-ratio="'.$ratio.'" data-box-position="'.$box.'">'."\n";
	echo '<div data-field="quote-image"><img src="'.$image->resize(1200)->url().'" srcset="'.$image->srcset([480, 800, 1200, 1600]).'" sizes="(min-width: 768px) 45vw, 100vw" alt="'.esc((string) $image->imageDescription()->value(), 'attr').'" loading="lazy"></div>'."\n";
	echo '<div data-quote-box>'."\n";
endif;

// Quote
snippet('quote', ['content' => $block]);

if ($image):
	echo '</div></div>'."\n";
endif;

// Close
echo pwSnippet::gridClose();
echo pwSnippet::sectionClose();
