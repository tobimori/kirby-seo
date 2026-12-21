<?php

use Kirby\Cms\App;
use Kirby\Toolkit\I18n;
use tobimori\Seo\Meta;
use tobimori\Seo\Seo;
use tobimori\Seo\Sitemap\Sitemap;
use tobimori\Seo\Sitemap\SitemapIndex;
use tobimori\Seo\Sitemap\SitemapUrl;

/**
 * @var \Kirby\Cms\App $kirby
 * @var \Kirby\Cms\Page $page
 * @var \tobimori\Seo\Sitemap\SitemapIndex|null $seoSitemapIndex
 */

$entries = ($seoSitemapIndex ?? SitemapIndex::instance())->forPage($page);
$isIndex = $entries instanceof SitemapIndex;
$kirby->response()->type('text/html');
?>
<!doctype html>
<html lang="<?= esc(Meta::normalizeLocale(Seo::option('sitemap.locale', 'en'))) ?>">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= $page->metadata()->title()->escape()->toString() ?></title>
	<style>
		body {
			font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", sans-serif;
			font-size: 0.875rem;
			color: #000;
			background-color: #f0f0f0;
			-webkit-font-smoothing: antialiased;
			-moz-osx-font-smoothing: grayscale;
			display: flex;
			align-items: center;
			justify-content: center;
			padding: 2rem;
			flex-direction: column;
		}

		.k-sitemap-body {
			max-width: 64rem;
			width: 100%;
		}

		h1 {
			font-size: 1.5rem;
			font-weight: 400;
			margin-top: 0;
			margin-bottom: 0.5rem;
		}

		.k-sitemap-body>p {
			color: rgb(115, 115, 115);
			margin-bottom: 2rem;
		}

		a {
			color: rgb(29, 84, 139);
		}

		.k-sitemap-credits {
			font-size: 0.75rem;
			margin-top: 1.5rem;
		}

		table {
			font-size: 0.875rem;
			border-collapse: collapse;
			width: 100%;
			table-layout: fixed;
			border-radius: 0.25rem;
			overflow: hidden;
			box-shadow: 0 1px 3px 0 #0000000d, 0 1px 2px 0 #00000006;
		}

		.k-sitemap-table-empty {
			box-shadow: none;
			border: rgb(204, 204, 204) 1px dashed;
			height: 2.25rem;
			padding: 0 0.75rem;
			border-radius: 0.25rem;
			color: rgb(104, 104, 104);
			display: flex;
			align-items: center;
		}

		th {
			text-align: left;
			font-family: "SFMono-Regular", Consolas, Liberation Mono, Menlo, Courier, monospace;
			color: rgb(115 115 115);
			background: rgb(250 250 250);
			font-weight: 400;
			font-size: 0.75rem;
		}

		th:not(:last-child),
		td:not(:last-child) {
			border-inline-end: 1px solid rgb(240 240 240);
		}

		th,
		tr:not(:last-child) td {
			border-block-end: 1px solid rgb(240 240 240);
		}

		th,
		td {
			height: 2.25rem;
			padding: 0 0.75rem;
		}

		td {
			background: #fff;
		}

		.k-sitemap-url {
			display: flex;
			align-items: center;
			gap: 0.5rem;
			min-width: 0;
		}

		.k-sitemap-url>a:first-child {
			overflow: hidden;
			text-overflow: ellipsis;
			white-space: nowrap;
			min-width: 0;
			direction: rtl;
			text-align: left;
		}

		.k-sitemap-alternates {
			display: flex;
			gap: 0.25rem;
			flex-shrink: 0;
		}

		.k-sitemap-alternate {
			display: inline-block;
			font-size: 0.625rem;
			line-height: 1;
			font-family: "SFMono-Regular", Consolas, Liberation Mono, Menlo, Courier, monospace;
			padding: 0.1875rem 0.3125rem;
			border-radius: 0.1875rem;
			background: rgb(240 240 240);
			color: rgb(80 80 80);
			text-decoration: none;
		}

		.k-sitemap-alternate:hover {
			background: rgb(220 220 220);
		}

		@media only screen and (max-width: 48rem) {
			.k-sitemap-secondary {
				display: none;
			}
		}
	</style>
</head>
<body>
	<div class="k-sitemap-body">
		<h1><?= $page->title()->escape()->toString() ?></h1>
		<p><?= I18n::template('seo.sitemap.description') ?> <a href="?format=xml">XML</a></p>

		<?php if ($entries->count() > 0): ?>
			<table>
				<thead>
					<tr>
						<th width="<?= $isIndex ? '66%' : '55%' ?>"><?= $isIndex ? I18n::template('seo.sitemap.index') : I18n::template('seo.sitemap.url') ?></th>
						<?php if (!$isIndex): ?>
							<th width="10%" class="k-sitemap-secondary"><?= I18n::template('seo.sitemap.priority') ?></th>
							<th width="15%" class="k-sitemap-secondary"><?= I18n::template('seo.sitemap.changefreq') ?></th>
						<?php endif ?>
						<th width="<?= $isIndex ? '33%' : '20%' ?>" class="k-sitemap-secondary"><?= I18n::template('seo.sitemap.lastUpdated') ?></th>
					</tr>
				</thead>
				<tbody>
					<?php $shownDefaultUrls = [];
					foreach ($entries as $entry): ?>
						<?php

						$loc = $entry->loc();
						$lastmod = $entry->lastmod() ?? '';
						$alternates = [];

						if ($entry instanceof SitemapUrl) {
							$defaultUrl = null;
							foreach ($entry->alternates() as $alternate) {
								if ($alternate['hreflang'] === 'x-default') {
									$defaultUrl = $alternate['href'];
									continue;
								}

								$alternates[] = $alternate;
							}

							if ($defaultUrl !== null) {
								if (isset($shownDefaultUrls[$defaultUrl])) {
									continue;
								}

								$shownDefaultUrls[$defaultUrl] = true;
								$loc = $defaultUrl;
							}
						}
						?>
						<tr>
							<td>
								<?php if ($entry instanceof Sitemap): ?>
									<a href="<?= esc($loc) ?>"><?= esc($entry->key() !== '' ? $entry->key() : $loc) ?></a>
								<?php else: ?>
									<div class="k-sitemap-url">
										<a target="_blank" rel="noopener nofollow" href="<?= esc($loc) ?>"><?= esc(preg_replace('#^https?://#', '', $loc) ?? $loc) ?></a>
										<?php if ($alternates !== []): ?>
											<div class="k-sitemap-alternates">
												<?php foreach ($alternates as $alternate): ?>
													<a class="k-sitemap-alternate" target="_blank" rel="noopener nofollow" href="<?= esc($alternate['href']) ?>"><?= esc($alternate['hreflang']) ?></a>
												<?php endforeach ?>
											</div>
										<?php endif ?>
									</div>
								<?php endif ?>
							</td>
							<?php if ($entry instanceof SitemapUrl): ?>
								<td class="k-sitemap-secondary"><?= esc($entry->priority() ?? '') ?></td>
								<td class="k-sitemap-secondary"><?= esc($entry->changefreq() ?? '') ?></td>
							<?php endif ?>
							<td class="k-sitemap-secondary"><?= esc(str_replace('T', ' ', substr($lastmod, 0, 16))) ?></td>
						</tr>
					<?php endforeach ?>
				</tbody>
			</table>
		<?php else: ?>
			<div class="k-sitemap-table-empty">
				<?= I18n::template('seo.sitemap.noEntries') ?>
			</div>
		<?php endif ?>

		<p class="k-sitemap-credits">
			<a target="_blank" rel="noopener nofollow" href="https://getkirby.com/plugins/tobimori/seo">Kirby SEO</a>
			<?php

			if ($version = App::plugin('tobimori/seo')?->version()) {
				echo 'v' . esc($version);
			}
			echo I18n::template('seo.sitemap.by');
			?>
			<a target="_blank" rel="noopener nofollow" href="https://andkindness.com/">Love &amp; Kindness</a>
		</p>
	</div>
</body>
</html>
