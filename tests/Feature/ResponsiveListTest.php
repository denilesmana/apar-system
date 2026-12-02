<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

class ResponsiveListTest extends TestCase
{
    public function test_pagination_footer_is_rendered_as_markup(): void
    {
        $html = Blade::render(
            '<x-ui.responsive-list :footer="$footer"><x-slot:table></x-slot:table><x-slot:cards></x-slot:cards></x-ui.responsive-list>',
            ['footer' => '<nav class="pagination">Page 1</nav>'],
        );

        $this->assertStringContainsString('<nav class="pagination">Page 1</nav>', $html);
        $this->assertStringNotContainsString('&lt;nav', $html);
    }
}
