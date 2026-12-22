<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchemaTest extends TestCase
{
    use RefreshDatabase;

    private function graph(string $uri): array
    {
        // тестовый клиент обрезает слеш в конце адреса, а TrailingSlash ответил бы 301
        $html = $this->withoutMiddleware(\App\Http\Middleware\TrailingSlash::class)->get($uri)->assertOk()->getContent();
        $this->assertSame(1, preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m));

        return array_column(json_decode($m[1][0], true, flags: JSON_THROW_ON_ERROR)['@graph'], null, '@type');
    }

    public function test_service_page_has_business_service_and_breadcrumbs(): void
    {
        $g = $this->graph('/uslugi/gazon/');
        $this->assertSame('+375 (44) 517-30-50', $g['HomeAndConstructionBusiness']['telephone']);
        $this->assertSame('ул. Козыревская, 15, офис 604', $g['HomeAndConstructionBusiness']['address']['streetAddress']);
        $this->assertSame('20:00', $g['HomeAndConstructionBusiness']['openingHoursSpecification'][0]['closes']);
        $this->assertSame($g['HomeAndConstructionBusiness']['@id'], $g['Service']['provider']['@id']);
        $this->assertSame(['Главная', 'Услуги', 'Премиальные газоны'], array_column($g['BreadcrumbList']['itemListElement'], 'name'));
    }

    public function test_home_has_business_only(): void
    {
        $this->assertSame(['HomeAndConstructionBusiness'], array_keys($this->graph('/')));
    }
}
