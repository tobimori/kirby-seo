<?php

namespace tobimori\Seo\Field;

use Kirby\Cms\Page;
use Kirby\Cms\Site;
use Kirby\Form\Field\TogglesField;
use Kirby\Toolkit\Str;
use tobimori\Seo\Seo;

class SeoRobotsField extends TogglesField
{
	/**
	 * The value that applies with the `default` option
	 */
	public function inherited(): bool|null
	{
		$model = $this->model();

		if ($model instanceof Site) {
			return Seo::option('robots.index');
		}

		if (!$model instanceof Page) {
			return null;
		}

		return $model
			->metadata()
			->get('robots' . Str::ucfirst(Str::after($this->name(), 'robots')), ['fields'])
			->toBool();
	}

	public function props(): array
	{
		return [...parent::props(), 'inherited' => $this->inherited()];
	}

	/**
	 * Kirby applies the default only when a page is created, so existing pages
	 * would show no selected option (https://github.com/tobimori/kirby-seo/issues/89).
	 * The Panel and the comparison of content versions both use this value
	 */
	public function toFormValue(): string
	{
		return $this->value !== '' ? $this->value : (string)$this->default();
	}
}
