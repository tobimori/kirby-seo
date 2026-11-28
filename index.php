<?php

// @mago-expect lint:no-error-control-operator
@include_once __DIR__ . '/vendor/autoload.php';

use Kirby\Cms\App;
use Kirby\Cms\Page;
use Kirby\Cms\Site;
use Kirby\Content\Field;
use Kirby\Data\Json;
use Kirby\Filesystem\Dir;
use Kirby\Filesystem\F;
use Kirby\Toolkit\A;
use Spatie\SchemaOrg\Schema;
use tobimori\Seo\Agents;
use tobimori\Seo\AltText;
use tobimori\Seo\Seo;

if (
	version_compare(App::version() ?? '0.0.0', '6.0.0', '<') === true ||
	version_compare(App::version() ?? '0.0.0', '7.0.0', '>=') === true
) {
	throw new Exception('Kirby SEO requires Kirby 6');
}

App::plugin(
	'tobimori/seo',
	license: fn (\Kirby\Plugin\Plugin $plugin) => new \tobimori\Seo\License($plugin),
	extends: [
		'options' => require __DIR__ . '/config/options.php',
		'areas' => require __DIR__ . '/config/areas.php',
		'api' => require __DIR__ . '/config/api.php',
		'siteMethods' => require __DIR__ . '/config/site-methods.php',
		'pageMethods' => require __DIR__ . '/config/page-methods.php',
		'hooks' => require __DIR__ . '/config/hooks.php',
		'routes' => require __DIR__ . '/config/routes.php',
		'fields' => require __DIR__ . '/config/fields.php',
		'fieldMethods' => [
			// Kirby binds field methods to the field, which fails for first-class callables
			// https://getkirby.com/docs/guide/updates/update-to-v6/plugin-developers#field-methods
			// @mago-expect lint:prefer-first-class-callable
			'toAltText' => fn (Field $field) => AltText::fromField($field)
		],
		'permissions' => [
			'ai' => true,
			'overview' => true
		],
		// field classes for Kirby Agents. Without the plugin, Kirby ignores this key and the classes are never loaded
		'tobimori.agents.fields' => [
			'alt-text' => Agents\AltTextField::class,
			'seo-writer' => Agents\SeoWriterField::class
		],
		'snippets' => [
			'seo/prompts/introduction' => __DIR__ . '/snippets/prompts/introduction.php',
			'seo/prompts/content' => __DIR__ . '/snippets/prompts/content.php',
			'seo/prompts/meta' => __DIR__ . '/snippets/prompts/meta.php',
			'seo/prompts/site-meta' => __DIR__ . '/snippets/prompts/site-meta.php',
			'seo/prompts/tasks/title' => __DIR__ . '/snippets/prompts/tasks/title.php',
			'seo/prompts/tasks/description' => __DIR__ . '/snippets/prompts/tasks/description.php',
			'seo/prompts/tasks/og-description' => __DIR__ . '/snippets/prompts/tasks/og-description.php',
			'seo/prompts/tasks/site-description' => __DIR__ . '/snippets/prompts/tasks/site-description.php',
			'seo/prompts/tasks/og-site-description' => __DIR__ . '/snippets/prompts/tasks/og-site-description.php',
			'seo/prompts/tasks/alt-text' => __DIR__ . '/snippets/prompts/tasks/alt-text.php',
			'seo/schemas' => __DIR__ . '/snippets/schemas.php',
			'seo/head' => __DIR__ . '/snippets/head.php',
			'seo/robots.txt' => __DIR__ . '/snippets/robots.txt.php'
		],
		'controllers' => [
			'llms.txt' => fn (Site $site, Page $page) => (new (Seo::option('components.agentic'))($site->homePage() ?? $page))->llmsTxtData()
		],
		'templates' => [
			'error.md' => __DIR__ . '/templates/error.md.php',
			'llms' => __DIR__ . '/templates/llms.php',
			'llms.txt' => __DIR__ . '/templates/llms.txt.php',
			'sitemap' => __DIR__ . '/templates/sitemap.php',
			'sitemap.xml' => __DIR__ . '/templates/sitemap.xml.php',
			'sitemap.xsl' => __DIR__ . '/templates/sitemap.xsl.php'
		],
		'blueprints' => [
			'seo' => require __DIR__ . '/blueprints/seo.php',
			'seo/site' => require __DIR__ . '/blueprints/seo.php',
			'seo/page' => require __DIR__ . '/blueprints/seo.php',
			'seo/fields/og-image' => require __DIR__ . '/blueprints/fields/og-image.php',
			'seo/fields/og-group' => __DIR__ . '/blueprints/fields/og-group.yml',
			'seo/fields/meta-group' => __DIR__ . '/blueprints/fields/meta-group.yml',
			'seo/fields/title-template' => __DIR__ . '/blueprints/fields/title-template.yml',
			'seo/fields/robots' => require __DIR__ . '/blueprints/fields/robots.php',
			'seo/fields/site-robots' => require __DIR__ . '/blueprints/fields/site-robots.php',
			'seo/fields/social-media' => require __DIR__ . '/blueprints/fields/social-media.php'
		],
		// get all files from /translations and register them as language files
		'translations' => A::keyBy(
			A::map(
				Dir::files(__DIR__ . '/translations'),
				function (string $file) {
					$translations = [];
					foreach (Json::read(__DIR__ . '/translations/' . $file) as $key => $value) {
						$translations["seo.{$key}"] = $value;
					}

					return A::merge(
						['lang' => F::name($file)],
						$translations
					);
				}
			),
			'lang'
		)
	]
);

if (!function_exists('schema')) {
	function schema(string $type)
	{
		if (!class_exists('Spatie\SchemaOrg\Schema')) {
			return null;
		}

		// @mago-expect analysis:string-member-selector
		return Schema::{$type}();
	}
}
