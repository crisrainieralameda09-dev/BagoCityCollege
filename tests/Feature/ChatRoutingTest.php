<?php

namespace Tests\Feature;

use Database\Factories\DepartmentFactory;
use Database\Seeders\FaqSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ChatRoutingTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_gemini_can_choose_a_published_department_page(): void
    {
        DepartmentFactory::new()->create(['name' => 'Information Systems', 'slug' => 'information-systems']);
        $this->fakeGemini(['answer' => 'Here is the department page.', 'destination_key' => 'department:information-systems']);

        $this->getJson(route('chat', ['q' => 'Where can I learn about Information Systems?']))
            ->assertOk()
            ->assertJsonPath('link', ['url' => '/departments/information-systems', 'label' => 'Information Systems']);

        Http::assertSent(fn (Request $request): bool => str_contains(
            $request['system_instruction']['parts'][0]['text'],
            'department:information-systems: Information Systems'
        ));
    }

    public function test_gemini_cannot_link_to_an_unpublished_destination(): void
    {
        DepartmentFactory::new()->create(['slug' => 'private-department', 'is_active' => false]);
        $this->fakeGemini(['answer' => 'I can help with department information.', 'destination_key' => 'department:private-department']);

        $this->getJson(route('chat', ['q' => 'Tell me about a department.']))
            ->assertOk()
            ->assertJsonPath('answer', 'I can help with department information.')
            ->assertJsonPath('link', null);

        Http::assertSent(fn (Request $request): bool => ! str_contains(
            $request['system_instruction']['parts'][0]['text'],
            'department:private-department'
        ));
    }

    public function test_faq_fallback_answers_without_using_the_stored_link(): void
    {
        config(['services.gemini.api_key' => null]);
        Http::preventStrayRequests();
        $this->seed(FaqSeeder::class);

        $this->getJson(route('chat', ['q' => 'How do I enroll at Bago City College?']))
            ->assertOk()
            ->assertJsonPath('answer', fn (string $answer): bool => str_contains($answer, 'fully accomplished application form'))
            ->assertJsonPath('link', null);

        Http::assertNothingSent();
    }

    /** @param array{answer: string, destination_key: string} $reply */
    private function fakeGemini(array $reply): void
    {
        config(['services.gemini.api_key' => 'test-key', 'services.gemini.model' => 'test-model']);
        Http::preventStrayRequests();
        Http::fake([
            'https://generativelanguage.googleapis.com/v1beta/models/test-model:generateContent?key=test-key' => Http::response([
                'candidates' => [['content' => ['parts' => [['text' => json_encode($reply)]]]]],
            ]),
        ]);
    }
}
