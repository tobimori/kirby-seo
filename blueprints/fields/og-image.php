<?php

use Kirby\Cms\App;

return function (App $kirby) {
	$blueprint = [
		'type' => 'filepicker',
		'multiple' => false,
		'uploads' => [],
		'query' => 'model.images'
	];

	if ($parent = App::instance()->option('tobimori.seo.files.parent')) {
		$blueprint['uploads'] = [
			'parent' => $parent
		];
		$blueprint['query'] = "{$parent}.images";
	}

	if ($template = App::instance()->option('tobimori.seo.files.template')) {
		$blueprint['uploads'] = [
			...$blueprint['uploads'],
			'template' => $template
		];

		$blueprint['query'] = "{$blueprint['query']}.filterBy('template', '{$template}')";
	} else {
		$blueprint['query'] = "{$blueprint['query']}.filterBy('isResizable', true)";
	}

	return $blueprint;
};
