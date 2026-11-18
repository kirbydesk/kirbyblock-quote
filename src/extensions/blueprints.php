<?php return [
	'blocks/pwquote' => pwBlueprint::main('pwquote', fn($cfg) => [
		'name' => 'kirbyblock-quote.name',
		'icon' => 'quote',
		'contentFields' => [
			'quote' => [
				'extends'      => 'pagewizard/fields/quote',
				'label'        => 'pw.field.quote',
				'placeholder'  => 'pw.field.quote.placeholder',
				'align'        => $cfg['fields']['align-quote'],
				'size'         => $cfg['fields']['size-quote'] ?? null,
				'sizeOptions'  => $cfg['field-options']['quote']['sizes'] ?? null,
				'alignOptions' => $cfg['field-options']['quote']['align'] ?? null,
				// editor mode from the Project Wizard (today only "textarea" is allowed)
				'writerModes'  => $cfg['field-options']['quote']['mode'] ?? ['textarea'],
				'defaultMode'  => $cfg['fields']['mode-quote'] ?? null,
			],
			'author' => [
				'extends' => 'pagewizard/fields/author',
				'align'   => $cfg['fields']['align-author'],
			],
			// an image beside the quote (optional): the quote in a box over
			// its edge (its look: Project Wizard › Quote › Design)
			'image' => [
				'extends' => 'pagewizard/fields/image',
				'uploads' => 'pwImage',
				'query'   => 'page.images.template("pwImage")',
			],
			'imagePosition' => [
				'label'    => 'kirbyblock-quote.image-position',
				'type'     => 'toggles',
				'default'  => 'left',
				'required' => true,
				'options'  => [
					['value' => 'left', 'text' => ['*' => 'kirbyblock-quote.image-position.left']],
					['value' => 'right', 'text' => ['*' => 'kirbyblock-quote.image-position.right']],
				],
			],
		],
	]),
];
