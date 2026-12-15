<?php

namespace Tests\Feature;

use App\Models\Estimate;
use Tests\TestCase;

class EstimatePdfTest extends TestCase
{
    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function room(array $overrides = []): array
    {
        return array_merge(['length' => 4.5, 'width' => 4, 'finish' => 'matte', 'extras' => [], 'perimeter' => []], $overrides);
    }

    public function test_estimate_uses_the_same_prices_as_the_calculator(): void
    {
        $estimate = Estimate::fromRooms([
            $this->room(),
            $this->room(['length' => 2, 'width' => 2]),
            $this->room([
                'length' => 5,
                'width' => 4,
                'finish' => 'gloss',
                'extras' => ['lights' => 2, 'pipes' => 1, 'curtain' => 3],
                'perimeter' => ['shadow' => true],
            ]),
        ], config('homepage.pricing'), config('homepage.calculator.labels'));

        // Film: 18 m² × 25 ₾; a 4 m² room pays the 180 ₾ minimum; 20 m² × 40. Every m² adds 50 ₾ of work.
        // Room 3 also has 2 lights (24), 1 pipe (10), 3 m of curtain niche (330) and 18 m of shadow profile (396).
        $this->assertSame([1350.0, 380.0, 2560.0], array_column($estimate->rooms, 'total'));
        $this->assertSame(4290.0, $estimate->total);
        $this->assertSame(42.0, $estimate->area);
        $this->assertSame(config('homepage.calculator.labels.minimum'), $estimate->rooms[1]['lines'][0]['note']);
    }

    public function test_tile_and_porcelain_walls_are_charged_along_the_perimeter(): void
    {
        $estimate = Estimate::fromRooms([
            $this->room(),
            $this->room(['wall' => 'plaster']),
            $this->room(['wall' => 'tile']),
            $this->room(['wall' => 'porcelain']),
        ], config('homepage.pricing'), config('homepage.calculator.labels'));

        // Each room has 17 m of wall: plain walls add nothing, tile adds 17 × 3 ₾, porcelain 17 × 6 ₾.
        $this->assertSame([1350.0, 1350.0, 1401.0, 1452.0], array_column($estimate->rooms, 'total'));
        $this->assertCount(2, $estimate->rooms[1]['lines']);
        $this->assertSame(config('homepage.pricing.walls.tile.name'), $estimate->rooms[2]['lines'][2]['label']);
        $this->assertSame(17.0, $estimate->rooms[2]['lines'][2]['quantity']);
    }

    public function test_it_downloads_the_estimate_as_a_pdf(): void
    {
        $response = $this->post(route('estimate.pdf'), [
            'rooms' => json_encode([$this->room(['wall' => 'tile', 'extras' => ['lights' => 4]])]),
        ]);

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringContainsString('attachment; filename="plafondi-estimate-', $response->headers->get('Content-Disposition'));
        $this->assertStringStartsWith('%PDF-', $response->getContent());
    }

    public function test_it_rejects_prices_that_are_not_in_the_config(): void
    {
        $response = $this->post(route('estimate.pdf'), [
            'rooms' => json_encode([$this->room(['finish' => 'gold', 'wall' => 'marble', 'extras' => ['stars' => 3]])]),
        ]);

        $response->assertSessionHasErrors(['rooms.0.finish', 'rooms.0.wall', 'rooms.0.extras']);
    }

    public function test_it_requires_rooms(): void
    {
        $this->post(route('estimate.pdf'), ['rooms' => 'not json'])->assertSessionHasErrors('rooms');
    }
}
