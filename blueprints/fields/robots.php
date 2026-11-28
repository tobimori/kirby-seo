<?php

use Kirby\Cms\App;
use Kirby\Toolkit\I18n;
use Kirby\Toolkit\Str;
use tobimori\Seo\Seo;

return function (App $kirby) {
	if (!Seo::option('robots.active') || !Seo::option('robots.pageSettings')) {
		return [
			'type' => 'hidden'
		];
	}

	$fields = [
		'_robotsHeadline' => [
			'label' => 'seo.fields.robots.label',
			'type' => 'headline',
			'numbered' => false
		]
	];

	foreach (Seo::option('robots.types') as $robots) {
		$upper = Str::ucfirst($robots);

		$fields["robots{$upper}"] = [
			'label' => "seo.fields.robots.{$robots}.label",
			'type' => 'seo-robots',
			'help' => "seo.fields.robots.{$robots}.help",
			'width' => '1/1',
			'default' => 'default',
			'reset' => false,
			'options' => [
				'default' => I18n::translate('seo.fields.robots.default'),
				'true' => I18n::translate('seo.common.yes'),
				'false' => I18n::translate('seo.common.no')
			]
		];
	}

	$fields['_seoLine3'] = [
		'type' => 'line'
	];

	return [
		'type' => 'group',
		'fields' => $fields
	];
};
