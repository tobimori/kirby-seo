<?php

namespace tobimori\Seo\Field;

use Exception;
use Kirby\Form\Field\DisplayField;
use tobimori\Seo\Seo;

class SeoSearchConsoleField extends DisplayField
{
	public function api(): array
	{
		$field = $this;

		return [
			[
				'pattern' => '',
				'method' => 'GET',
				// @mago-expect lint:prefer-static-closure
				'action' => function () use ($field) {
					$request = $field->kirby()->request();

					return [
						'status' => $field->status(),
						'data' => $field->data(
							metric: (string)$request->get('metric', 'clicks'),
							limit: (int)$request->get('limit', 10)
						)
					];
				}
			]
		];
	}

	public function data(string $metric, int $limit): array
	{
		$gsc = Seo::option('components.gsc');

		if (!$gsc::ready()) {
			return [];
		}

		try {
			return $gsc::queryForModel($this->model(), $metric, $limit, in_array($metric, ['position', 'query'], true));
		} catch (Exception) {
			return [];
		}
	}

	public function status(): string
	{
		$gsc = Seo::option('components.gsc');

		return match (true) {
			!$gsc::hasCredentials() => 'NO_CREDENTIALS',
			!$gsc::isConnected() => 'NOT_CONNECTED',
			!$gsc::property() => 'SELECT_PROPERTY',
			default => 'CONNECTED'
		};
	}
}
