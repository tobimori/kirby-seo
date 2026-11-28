<?php

use tobimori\Seo\Field\AltTextField;
use tobimori\Seo\Field\HeadingStructureField;
use tobimori\Seo\Field\SeoLicenseField;
use tobimori\Seo\Field\SeoPreviewField;
use tobimori\Seo\Field\SeoRobotsField;
use tobimori\Seo\Field\SeoSearchConsoleField;
use tobimori\Seo\Field\SeoWriterField;

return [
	'alt-text' => AltTextField::class,
	'heading-structure' => HeadingStructureField::class,
	'seo-license' => SeoLicenseField::class,
	'seo-preview' => SeoPreviewField::class,
	'seo-robots' => SeoRobotsField::class,
	'seo-search-console' => SeoSearchConsoleField::class,
	'seo-writer' => SeoWriterField::class
];
