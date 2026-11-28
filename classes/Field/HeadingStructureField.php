<?php

namespace tobimori\Seo\Field;

use DOMDocument;
use DOMXPath;
use Kirby\Cms\Page;
use Kirby\Form\Field\DisplayField;

class HeadingStructureField extends DisplayField
{
	public function api(): array
	{
		$field = $this;

		return [
			[
				'pattern' => '',
				'method' => 'GET',
				// @mago-expect lint:prefer-static-closure
				'action' => fn () => ['headings' => $field->headings()]
			]
		];
	}

	/**
	 * Headings of the rendered page with the unsaved changes
	 *
	 * @return array<array{level: int, text: string}>
	 */
	public function headings(): array
	{
		$model = $this->model();

		if (!$model instanceof Page) {
			return [];
		}

		// the encoding prefix makes libxml read the HTML as UTF-8
		$dom = new DOMDocument();
		$previous = libxml_use_internal_errors(true);
		$dom->loadHTML('<?xml encoding="UTF-8">' . $model->render(versionId: 'changes'), LIBXML_NOERROR | LIBXML_NOWARNING);
		libxml_clear_errors();
		libxml_use_internal_errors($previous);

		/** @var \DOMNodeList<\DOMElement> $headings */
		$headings = (new DOMXPath($dom))->query('//h1|//h2|//h3|//h4|//h5|//h6');
		$data = [];

		foreach ($headings as $heading) {
			$data[] = [
				'level' => (int)str_replace('h', '', $heading->nodeName),
				'text' => $heading->textContent
			];
		}

		return $data;
	}
}
