<?php

namespace tobimori\Seo\Field;

use Kirby\Form\Field\DisplayField;
use tobimori\Seo\License;

class SeoLicenseField extends DisplayField
{
	public function props(): array
	{
		/** @var License $license */
		$license = $this->kirby()->plugin('tobimori/seo')?->license();

		return [
			...parent::props(),
			'local' => $this->kirby()->system()->isLocal(),
			'state' => $license->state()
		];
	}
}
