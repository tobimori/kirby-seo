<?php

namespace tobimori\Seo\Dialogs;

use Kirby\Cms\Find;
use Kirby\Cms\Page;
use Kirby\Cms\Site;
use Kirby\Exception\InvalidArgumentException;
use Kirby\Panel\Controller\DialogController;
use Kirby\Panel\Ui\Dialog;

final class UtmShareDialog extends DialogController
{
	public function __construct(
		public Page|Site $model
	) {
		parent::__construct();
	}

	public static function factory(string $path): static
	{
		$model = Find::parent($path);

		if (!$model instanceof Page && !$model instanceof Site) {
			throw new InvalidArgumentException(message: 'UTM links can only be created for pages and the site');
		}

		return new static($model);
	}

	public function load(): Dialog
	{
		return new Dialog(
			component: 'k-seo-utm-share-dialog',
			pageUrl: $this->model instanceof Site ? $this->model->homePage()?->url() : $this->model->url()
		);
	}
}
