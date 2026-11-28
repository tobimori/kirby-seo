<?php

namespace tobimori\Seo\Field;

use Kirby\Cms\Page;
use Kirby\Cms\Site;
use Kirby\Content\VersionId;
use Kirby\Form\Field\DisplayField;
use Kirby\Toolkit\Str;
use tobimori\Seo\Seo;

class SeoPreviewField extends DisplayField
{
	public function api(): array
	{
		$field = $this;

		return [
			[
				'pattern' => '',
				'method' => 'GET',
				// @mago-expect lint:prefer-static-closure
				'action' => fn () => ['meta' => $field->meta()]
			]
		];
	}

	/**
	 * Preview data from the unsaved changes of the model
	 */
	public function meta(): array|null
	{
		$model = $this->model();

		// the site has no meta data of its own, so the preview shows the home page
		$page = $model instanceof Site ? $model->homePage() : $model;

		if (!$page instanceof Page) {
			return null;
		}

		/** @var array<string, mixed> */
		return VersionId::render('changes', static function () use ($page) {
			$meta = $page->metadata();

			return [
				'page' => $page->slug(),
				'url' => $meta->canonicalUrl(),
				'pageTitle' => Str::unhtml($page->title()->toString()),
				'title' => $meta->metaTitle()->toString(),
				'description' => $meta->metaDescription()->toString(),
				'ogSiteName' => $meta->ogSiteName()->toString(),
				'ogTitle' => $meta->ogTitle()->toString(),
				'ogDescription' => $meta->ogDescription()->toString(),
				'ogImage' => $meta->ogImage(),
				'cropOgImage' => $meta->cropOgImage()->toBool(),
				'panelUrl' => "{$page->panel()->url(true)}?tab=seo"
			];
		});
	}

	public function props(): array
	{
		return [
			...parent::props(),
			'isSite' => $this->model() instanceof Site,
			'options' => array_map(
				static fn (string $item) => [
					'value' => $item,
					'text' => Seo::translate("seo.sections.preview.{$item}")
				],
				Seo::option('previews')
			)
		];
	}
}
