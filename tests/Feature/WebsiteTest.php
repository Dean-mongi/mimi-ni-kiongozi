<?php
namespace Tests\Feature;
use Tests\TestCase;

class WebsiteTest extends TestCase
{
    public function test_each_page_has_a_separate_successful_route(): void
    {
        foreach (['/' => 'Welcome', '/home' => 'Home', '/about' => 'About us', '/contact' => 'Contact'] as $url => $title) {
            $this->get($url)->assertOk()->assertSee($title.' | Mimi Ni Kiongozi', false);
        }
    }
    public function test_vision_and_mission_are_preserved_exactly(): void
    {
        $this->get('/about')->assertSee(config('ngo.vision'))->assertSee(config('ngo.mission'));
    }
    public function test_contact_links_are_correct(): void
    {
        $this->get('/contact')->assertSee('Halima Mbaruku Masudi')->assertSee('tel:+255672723258', false)->assertSee('https://wa.me/255672723258', false);
    }
    public function test_programs_are_visible_on_home(): void
    {
        $response = $this->get('/home');
        foreach (config('ngo.programs') as $program) $response->assertSee($program['name']);
    }
    public function test_unknown_route_returns_not_found(): void
    {
        $this->get('/not-a-page')->assertNotFound();
    }
}
