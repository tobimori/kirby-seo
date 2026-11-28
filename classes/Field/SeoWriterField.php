<?php

namespace tobimori\Seo\Field;

use Closure;
use Kirby\Cms\Page;
use Kirby\Content\VersionId;
use Kirby\Form\Field\WriterField;
use Kirby\Http\Response;
use Kirby\Reflection\Attributes\Prop;
use Kirby\Toolkit\I18n;
use Kirby\Toolkit\Str;
use tobimori\Seo\Seo;

class SeoWriterField extends WriterField
{
	/**
	 * AI task for the field, e.g. `title` or `description`, or `false` to disable AI
	 */
	#[Prop]
	protected string|bool $ai = false;

	// the counter would be at the same place as the AI button
	protected bool $counter = false;
	protected bool $inline = true;
	protected array|bool|null $marks = false;
	protected array|bool|null $nodes = false;

	public function ai(): string|bool
	{
		$component = Seo::option('components.ai');

		return $component::enabled() && $component::permitted() ? $this->ai : false;
	}

	public function api(): array
	{
		$field = $this;

		return [
			[
				'pattern' => 'ai/stream',
				'method' => 'POST',
				// @mago-expect lint:prefer-static-closure
				'action' => function () use ($field) {
					$kirby = $field->kirby();
					$component = Seo::option('components.ai');

					if ($error = $component::denied()) {
						return $error;
					}

					if ($field->ai() === false) {
						return Response::json(['status' => 'error', 'message' => I18n::translate('seo.ai.error.disabled')], 404);
					}

					$data = $kirby->request()->body()->data();
					$lang = $kirby->api()->language();

					// the site uses the home page
					$model = $field->model();
					$page = $kirby->site()->visit($model instanceof Page ? $model : $kirby->site()->homePageId(), $lang);
					if ($lang) {
						$kirby->setCurrentLanguage($lang);
					}

					// inject data in snippets / rendering process
					$kirby->data = [
						'page' => $page,
						'site' => $kirby->site(),
						'kirby' => $kirby
					];

					// renders and reads the unsaved Panel changes, or the latest version without changes
					$component::sendStream(static fn (Closure $send) => VersionId::render('changes', static function () use ($component, $data, $send, $field) {
						foreach ($component::streamTask((string)$field->ai(), [
							'instructions' => $data['instructions'] ?? null,
							'edit' => $data['edit'] ?? null
						]) as $chunk) {
							$send($chunk);
						}
					}));
				}
			]
		];
	}

	public function placeholder(): string|null
	{
		$placeholder = $this->stringTemplateI18n($this->placeholder, safe: false);

		if ($placeholder === null) {
			return null;
		}

		if (Str::contains($placeholder, 'data-seo-template-variable')) {
			$placeholder = Str::unhtml($placeholder);
		}

		return str_replace(
			['{{ title }}', '{{ site.title }}'],
			[Seo::translate('seo.writerNodes.template.title'), Seo::translate('seo.writerNodes.template.siteTitle')],
			$placeholder
		);
	}
}
