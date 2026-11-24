<?php

namespace App\Containers\AppSection\Profile\Tests\Functional;

use App\Containers\AppSection\Authentication\Actions\Api\WebClient\IssueTokenAction;
use App\Containers\AppSection\Authentication\Values\UserCredential;
use App\Containers\AppSection\Blog\Models\Category;
use App\Containers\AppSection\Blog\Models\Post;
use App\Containers\AppSection\Contact\Models\ContactMessage;
use App\Containers\AppSection\Profile\Models\Profile;
use App\Containers\AppSection\Project\Models\Project;
use App\Containers\AppSection\Resume\Models\Experience;
use App\Containers\AppSection\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Storage;
use Laravel\Passport\ClientRepository;
use Tests\TestCase;

final class PersonalWebsiteTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = false;
    private string $clientId;
    private string $clientSecret;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->withoutMiddleware(ThrottleRequests::class);
        $this->seed(\App\Ship\Seeders\PersonalWebsiteSeeder::class);
        $client = app(ClientRepository::class)->createPasswordGrantClient('Functional tests', 'users', true);
        $this->clientId = $client->getKey();
        $this->clientSecret = $client->plainSecret;
        config([
            'appSection-authentication.clients.web.id' => $this->clientId,
            'appSection-authentication.clients.web.secret' => $this->clientSecret,
        ]);
    }

    private function url(string $path): string
    {
        return 'http://127.0.0.1:8000' . $path;
    }

    // Passport's guard caches its user. Each simulated request needs a fresh guard,
    // matching the separate application lifecycle of real PHP HTTP requests.
    public function call($method, $uri, $parameters = [], $cookies = [], $files = [], $server = [], $content = null)
    {
        $this->app['auth']->forgetGuards();

        return parent::call($method, $uri, $parameters, $cookies, $files, $server, $content);
    }

    private function token(bool $admin = true): string
    {
        return app(IssueTokenAction::class)->run(UserCredential::create(
            $admin ? 'admin@example.com' : 'user@example.com',
            $admin ? 'Admin12345!' : 'User12345!',
        ))->accessToken;
    }

    private function headers(?string $token = null): array
    {
        return ['Accept' => 'application/json', 'Authorization' => 'Bearer ' . ($token ?? $this->token())];
    }

    private function grant(array $values): \Illuminate\Testing\TestResponse
    {
        return $this->post($this->url('/v1/oauth/token'), $values + [
            'client_id' => $this->clientId,
            'client_secret' => $this->clientSecret,
        ], ['Accept' => 'application/json']);
    }

    public function test_admin_web_pages_require_a_web_login(): void
    {
        foreach (['/admin', '/admin/profile', '/admin/projects', '/admin/posts/create', '/admin/messages'] as $path) {
            $this->get($this->url($path))->assertRedirect($this->url('/admin/login'));
        }
    }

    public function test_every_admin_resource_requires_a_bearer_token(): void
    {
        foreach (['dashboard', 'profile', 'projects', 'posts', 'categories', 'skills', 'experiences', 'messages'] as $resource) {
            $this->getJson($this->url('/v1/admin/' . $resource))->assertUnauthorized();
        }
        $this->postJson($this->url('/v1/admin/posts'), [])->assertUnauthorized();
        $this->patchJson($this->url('/v1/admin/projects/1'), [])->assertUnauthorized();
        $this->deleteJson($this->url('/v1/admin/messages/1'))->assertUnauthorized();
    }

    public function test_an_authenticated_non_admin_gets_403(): void
    {
        $headers = $this->headers($this->token(false));
        foreach (['dashboard', 'profile', 'projects', 'posts', 'categories', 'skills', 'experiences', 'messages'] as $resource) {
            $this->getJson($this->url('/v1/admin/' . $resource), $headers)->assertForbidden();
        }
        $this->postJson($this->url('/v1/admin/posts'), ['title' => 'No access'], $headers)->assertForbidden();
    }

    public function test_invalid_post_returns_422_and_does_not_create_a_record(): void
    {
        $count = Post::count();
        $this->postJson($this->url('/v1/admin/posts'), [
            'title' => '', 'excerpt' => 'Example', 'content' => 'Example', 'category_id' => Category::first()->id,
        ], $this->headers())->assertUnprocessable()->assertJsonValidationErrors('title');
        $this->assertSame($count, Post::count());
    }

    public function test_post_author_and_publication_date_are_server_owned(): void
    {
        $this->postJson($this->url('/v1/admin/posts'), [
            'title' => 'Spoofed author', 'excerpt' => 'Example', 'content' => 'Example',
            'category_id' => Category::first()->id, 'author_id' => User::where('email', 'user@example.com')->value('id'),
            'published_at' => now()->toIso8601String(),
        ], $this->headers())->assertUnprocessable()->assertJsonValidationErrors(['author_id', 'published_at']);
        $this->assertDatabaseMissing('posts', ['title' => 'Spoofed author']);
    }

    public function test_public_blog_has_six_items_per_page_and_only_public_metadata(): void
    {
        $first = $this->getJson($this->url('/v1/blog/posts'))->assertOk()
            ->assertJsonCount(6, 'data')->assertJsonPath('meta.pagination.total', 8)
            ->assertJsonPath('meta.pagination.total_pages', 2)
            ->assertJsonMissingPath('data.0.content')->assertJsonMissingPath('data.0.author_id')
            ->assertJsonMissingPath('data.0.author.email')->json('data');
        $second = $this->getJson($this->url('/v1/blog/posts?page=2'))->assertOk()->assertJsonCount(2, 'data')->json('data');
        $this->assertCount(8, array_unique(array_column([...$first, ...$second], 'id')));
        $dates = array_column([...$first, ...$second], 'published_at');
        $sorted = $dates;
        rsort($sorted);
        $this->assertSame($sorted, $dates);
    }

    public function test_public_search_category_and_pagination_work_together_on_the_server(): void
    {
        $this->getJson($this->url('/v1/blog/posts?search=database&category=databases&limit=1&page=1'))
            ->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('meta.pagination.total', 2)
            ->assertJsonPath('data.0.slug', 'database-relationships');
        $this->getJson($this->url('/v1/blog/posts?search=database&category=databases&limit=1&page=2'))
            ->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('meta.pagination.total', 2)
            ->assertJsonPath('data.0.slug', 'database-indexes');
        $this->getJson($this->url('/v1/blog/posts?search=zz-no-match'))->assertOk()->assertJsonCount(0, 'data')
            ->assertJsonPath('meta.pagination.total', 0);
    }

    public function test_draft_posts_cannot_leak_through_list_search_counts_or_detail(): void
    {
        $draft = Post::where('is_published', false)->firstOrFail();
        $draft->update(['title' => 'DraftOnlySecretMarker', 'excerpt' => 'DraftOnlySecretMarker']);
        $this->getJson($this->url('/v1/blog/posts?search=DraftOnlySecretMarker'))
            ->assertOk()->assertJsonCount(0, 'data')->assertJsonPath('meta.pagination.total', 0);
        $this->getJson($this->url('/v1/blog/posts?is_published=false&limit=20'))
            ->assertOk()->assertJsonPath('meta.pagination.total', 8)->assertDontSee('DraftOnlySecretMarker');
        $this->getJson($this->url('/v1/blog/posts/' . $draft->slug))->assertNotFound();
        $this->get($this->url('/blog/' . $draft->slug))->assertNotFound();
        $categories = $this->getJson($this->url('/v1/blog/categories'))->assertOk()->json('data');
        $this->assertSame(8, array_sum(array_column($categories, 'posts_count')));
    }

    public function test_public_detail_returns_full_plain_text_for_a_published_post(): void
    {
        $post = Post::where('is_published', true)->firstOrFail();
        $post->update(['content' => '<script>alert("example")</script> Plain text.']);
        $this->getJson($this->url('/v1/blog/posts/' . $post->slug))->assertOk()
            ->assertJsonPath('data.content', '<script>alert("example")</script> Plain text.');
        $this->getJson($this->url('/v1/blog/posts/not-a-real-post'))->assertNotFound();
    }

    public function test_public_query_parameters_are_validated_and_cannot_disable_pagination(): void
    {
        foreach (['limit=21', 'limit=0', 'page=0', 'search[]=x', 'category[]=x'] as $query) {
            $this->getJson($this->url('/v1/blog/posts?' . $query))->assertUnprocessable();
        }
    }

    public function test_admin_can_create_publish_find_and_hide_a_blog_post(): void
    {
        $headers = $this->headers();
        $post = $this->postJson($this->url('/v1/admin/posts'), [
            'title' => 'A real acceptance example', 'excerpt' => 'AcceptanceUniqueMarker', 'content' => 'Plain article content.',
            'category_id' => Category::first()->id,
        ], $headers)->assertCreated()->assertJsonPath('data.is_published', false)
            ->assertJsonPath('data.published_at', null)->json('data');
        $this->assertSame(User::where('email', 'admin@example.com')->value('id'), $post['author_id']);
        $this->getJson($this->url('/v1/blog/posts/' . $post['slug']))->assertNotFound();
        $published = $this->patchJson($this->url('/v1/admin/posts/' . $post['id']), ['is_published' => true], $headers)
            ->assertOk()->assertJsonPath('data.is_published', true)->json('data');
        $this->assertNotNull($published['published_at']);
        $this->getJson($this->url('/v1/blog/posts?search=AcceptanceUniqueMarker'))->assertOk()->assertJsonCount(1, 'data');
        $this->patchJson($this->url('/v1/admin/posts/' . $post['id']), ['is_published' => false], $headers)->assertOk();
        $this->getJson($this->url('/v1/blog/posts/' . $post['slug']))->assertNotFound();
        $this->getJson($this->url('/v1/blog/posts?search=AcceptanceUniqueMarker'))->assertOk()->assertJsonCount(0, 'data');
        $this->deleteJson($this->url('/v1/admin/posts/' . $post['id']), [], $headers)->assertNoContent();
    }

    public function test_first_publication_date_is_retained_when_a_post_is_republished(): void
    {
        $post = Post::where('is_published', false)->firstOrFail();
        $headers = $this->headers();
        $first = $this->patchJson($this->url('/v1/admin/posts/' . $post->id), ['is_published' => true], $headers)->assertOk()->json('data.published_at');
        $this->patchJson($this->url('/v1/admin/posts/' . $post->id), ['is_published' => false], $headers)->assertOk();
        $this->travel(1)->days();
        $this->patchJson($this->url('/v1/admin/posts/' . $post->id), ['is_published' => true], $headers)->assertOk()->assertJsonPath('data.published_at', $first);
    }

    public function test_project_crud_controls_public_visibility_and_returns_real_404s(): void
    {
        $headers = $this->headers();
        $project = $this->postJson($this->url('/v1/admin/projects'), [
            'title' => 'Acceptance Project', 'summary' => 'A test project.', 'description' => 'A useful description.',
            'technologies' => ['Laravel', 'MySQL'], 'is_featured' => true,
        ], $headers)->assertCreated()->assertJsonPath('data.is_published', false)->json('data');
        $this->get($this->url('/projects/' . $project['slug']))->assertNotFound();
        $this->get($this->url('/'))->assertDontSee('Acceptance Project');
        $this->patchJson($this->url('/v1/admin/projects/' . $project['id']), ['is_published' => true], $headers)->assertOk();
        $this->get($this->url('/projects/' . $project['slug']))->assertOk();
        $this->get($this->url('/'))->assertSee('Acceptance Project');
        $this->patchJson($this->url('/v1/admin/projects/' . $project['id']), ['is_published' => false], $headers)->assertOk();
        $this->get($this->url('/projects/' . $project['slug']))->assertNotFound();
        $this->get($this->url('/projects'))->assertDontSee('Acceptance Project');
        $this->deleteJson($this->url('/v1/admin/projects/' . $project['id']), [], $headers)->assertNoContent();
        $this->getJson($this->url('/v1/admin/projects/' . $project['id']), $headers)->assertNotFound();
    }

    public function test_slugs_are_unique_on_create_and_update_can_keep_its_own_slug(): void
    {
        $post = Post::firstOrFail();
        $headers = $this->headers();
        $this->postJson($this->url('/v1/admin/posts'), [
            'title' => 'Duplicate slug', 'slug' => $post->slug, 'excerpt' => 'Example', 'content' => 'Example', 'category_id' => $post->category_id,
        ], $headers)->assertUnprocessable()->assertJsonValidationErrors('slug');
        $this->patchJson($this->url('/v1/admin/posts/' . $post->id), ['slug' => $post->slug], $headers)->assertOk();
    }

    public function test_category_with_related_posts_cannot_be_deleted(): void
    {
        $headers = $this->headers();
        $category = Category::has('posts')->firstOrFail();
        $this->deleteJson($this->url('/v1/admin/categories/' . $category->id), [], $headers)->assertUnprocessable();
        $this->assertDatabaseHas('categories', ['id' => $category->id]);
        $empty = $this->postJson($this->url('/v1/admin/categories'), ['name' => 'Empty category'], $headers)->assertCreated()->json('data');
        $this->deleteJson($this->url('/v1/admin/categories/' . $empty['id']), [], $headers)->assertNoContent();
    }

    public function test_contact_form_stores_an_unread_message_without_accepting_read_status(): void
    {
        $this->post($this->url('/contact'), [
            'name' => 'Example Visitor', 'email' => 'visitor@example.com', 'subject' => 'Acceptance contact',
            'message' => 'A message stored by the web form.', 'is_read' => true,
        ])->assertRedirect($this->url('/contact'))->assertSessionHas('success');
        $this->assertDatabaseHas('contact_messages', ['email' => 'visitor@example.com', 'subject' => 'Acceptance contact', 'is_read' => false]);
        $message = ContactMessage::where('subject', 'Acceptance contact')->firstOrFail();
        $headers = $this->headers();
        $this->getJson($this->url('/v1/admin/messages/' . $message->id), $headers)->assertOk()->assertJsonPath('data.is_read', false);
        $this->assertFalse($message->fresh()->is_read);
        $this->patchJson($this->url('/v1/admin/messages/' . $message->id), ['is_read' => true], $headers)->assertOk()->assertJsonPath('data.is_read', true);
        $this->deleteJson($this->url('/v1/admin/messages/' . $message->id), [], $headers)->assertNoContent();
    }

    public function test_contact_validation_preserves_input_and_creates_no_message(): void
    {
        $before = ContactMessage::count();
        $this->from($this->url('/contact'))->post($this->url('/contact'), [
            'name' => 'Keep this name', 'email' => 'invalid', 'subject' => 'Keep this subject', 'message' => 'Keep this message',
        ])->assertRedirect($this->url('/contact'))->assertSessionHasErrors('email')->assertSessionHasInput('name', 'Keep this name');
        $this->assertSame($before, ContactMessage::count());
    }

    public function test_image_uploads_validate_type_size_and_replace_only_the_old_image(): void
    {
        $project = Project::firstOrFail();
        $otherPath = Project::whereKeyNot($project->id)->firstOrFail()->cover_image;
        $oldPath = $project->cover_image;
        $headers = $this->headers();
        $this->post($this->url('/v1/admin/projects/' . $project->id), [
            '_method' => 'PATCH', 'cover_image' => UploadedFile::fake()->create('bad.svg', 5, 'image/svg+xml'),
        ], $headers)->assertUnprocessable()->assertJsonValidationErrors('cover_image');
        $this->post($this->url('/v1/admin/projects/' . $project->id), [
            '_method' => 'PATCH', 'cover_image' => UploadedFile::fake()->image('large.jpg')->size(2049),
        ], $headers)->assertUnprocessable()->assertJsonValidationErrors('cover_image');
        $this->post($this->url('/v1/admin/projects/' . $project->id), [
            '_method' => 'PATCH', 'cover_image' => UploadedFile::fake()->image('original-name.png'),
        ], $headers)->assertOk();
        $newPath = $project->fresh()->cover_image;
        $this->assertStringStartsWith('projects/', $newPath);
        $this->assertStringNotContainsString('original-name', $newPath);
        Storage::disk('public')->assertExists($newPath);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($otherPath);
    }

    public function test_experience_dates_are_checked_and_current_roles_have_no_end_date(): void
    {
        $headers = $this->headers();
        $this->postJson($this->url('/v1/admin/experiences'), [
            'company' => 'Example', 'position' => 'Developer', 'started_at' => '2026-05-01', 'ended_at' => '2026-04-01',
        ], $headers)->assertUnprocessable()->assertJsonValidationErrors('ended_at');
        $experience = Experience::firstOrFail();
        $this->patchJson($this->url('/v1/admin/experiences/' . $experience->id), ['is_current' => true], $headers)
            ->assertOk()->assertJsonPath('data.ended_at', null);
    }

    public function test_profile_changes_and_dashboard_counts_use_the_database(): void
    {
        $headers = $this->headers();
        $this->patchJson($this->url('/v1/admin/profile'), ['full_name' => 'Updated Example'], $headers)->assertOk()->assertJsonPath('data.full_name', 'Updated Example');
        $this->get($this->url('/'))->assertOk()->assertSee('Updated Example');
        $this->getJson($this->url('/v1/admin/dashboard'), $headers)->assertOk()
            ->assertJsonPath('data.total_projects', Project::count())
            ->assertJsonPath('data.published_projects', Project::where('is_published', true)->count())
            ->assertJsonPath('data.published_posts', 8)
            ->assertJsonPath('data.unread_messages', ContactMessage::where('is_read', false)->count());
    }

    public function test_web_login_stores_tokens_server_side_and_logout_revokes_them(): void
    {
        $this->post($this->url('/admin/login'), ['email' => 'admin@example.com', 'password' => 'Admin12345!'])
            ->assertRedirect($this->url('/admin'));
        $this->assertAuthenticated('web');
        $access = session('oauth.access_token');
        $refresh = session('oauth.refresh_token');
        $this->assertNotEmpty($access);
        $this->assertNotEmpty($refresh);
        $this->get($this->url('/admin'))->assertOk()->assertSee($access, false)->assertDontSee($refresh, false)->assertDontSee($this->clientSecret, false);
        $this->post($this->url('/admin/logout'))->assertRedirect($this->url('/admin/login'));
        $this->assertGuest('web');
        $this->getJson($this->url('/v1/admin/projects'), $this->headers($access))->assertUnauthorized();
        $this->grant(['grant_type' => 'refresh_token', 'refresh_token' => $refresh])->assertStatus(400);
    }

    public function test_refresh_works_and_api_logout_revokes_access_and_refresh_tokens(): void
    {
        $issued = $this->grant(['grant_type' => 'password', 'username' => 'admin@example.com', 'password' => 'Admin12345!'])
            ->assertOk()->assertJsonStructure(['access_token', 'refresh_token', 'expires_in'])->json();
        $refreshed = $this->grant(['grant_type' => 'refresh_token', 'refresh_token' => $issued['refresh_token']])
            ->assertOk()->assertJsonStructure(['access_token', 'refresh_token'])->json();
        $this->assertNotSame($issued['access_token'], $refreshed['access_token']);
        $headers = $this->headers($refreshed['access_token']);
        $this->getJson($this->url('/v1/admin/projects'), $headers)->assertOk();
        $this->postJson($this->url('/v1/logout'), [], $headers)->assertStatus(202);
        $this->getJson($this->url('/v1/admin/projects'), $headers)->assertUnauthorized();
        $this->grant(['grant_type' => 'refresh_token', 'refresh_token' => $refreshed['refresh_token']])->assertStatus(400);
    }
}
