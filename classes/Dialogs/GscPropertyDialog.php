<?php

namespace tobimori\Seo\Dialogs;

use Kirby\Panel\Controller\DialogController;
use Kirby\Panel\Ui\Dialog\FormDialog;
use tobimori\Seo\Seo;

final class GscPropertyDialog extends DialogController
{
	public function load(): FormDialog
	{
		$gsc = Seo::option('components.gsc');

		$options = array_map(
			fn (array $property) => [
				'value' => $property['siteUrl'],
				'text' => str_starts_with($property['siteUrl'], 'sc-domain:')
					? substr($property['siteUrl'], 10) . ' (' . $this->i18n('seo.sections.searchConsole.scDomain') . ')'
					: $property['siteUrl']
			],
			$gsc::listProperties()
		);

		return new FormDialog(
			fields: [
				'property' => [
					'label' => $this->i18n('seo.sections.searchConsole.selectPropertyLabel'),
					'type' => 'select',
					'required' => true,
					'options' => $options,
					'empty' => false
				]
			],
			submitButton: $this->i18n('select'),
			value: [
				'property' => $gsc::property() ?? $gsc::findMatchingProperty($this->kirby->site()->url())
			]
		);
	}

	public function submit(): array
	{
		Seo::option('components.gsc')::setProperty((string)$this->request->get('property'));

		return [
			'event' => 'gsc.propertySelected'
		];
	}
}
