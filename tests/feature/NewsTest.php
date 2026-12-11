<?php

namespace Tests\Feature;

use App\Database\Seeds\NewsSeeder;
use App\Models\NewsModel;
use App\Models\UserModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class NewsTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $migrate   = true;
    protected $namespace = 'App';
    protected $seed      = NewsSeeder::class;
    protected $refresh   = true;

    public function testHomePageDisplaysNewsArchive(): void
    {
        $result = $this->get('/');

        $result->assertOK();
        $result->assertSee('News archive');
        $result->assertSee('View article');
        $result->assertSee('Create Account');
        $result->assertSee('Technology News');
        $result->assertSee('Sports Update');
    }

    public function testShowArticleAndMissingSlugReturns404(): void
    {
        $result = $this->get('/news/technology-news');
        $result->assertOK();
        $result->assertSee('Technology is changing the world with new innovations and developments in software and AI.');

        $this->expectException(\CodeIgniter\Exceptions\PageNotFoundException::class);
        $this->get('/news/does-not-exist');
    }

    public function testGuestIsRedirectedToLoginWhenAddingNews(): void
    {
        $result = $this->get('/news/new');
        $result->assertRedirectTo(site_url('login'));
    }

    public function testCreateAccountRegistersAndLogsInUser(): void
    {
        $security = config('Security');
        $token    = csrf_hash();
        $_COOKIE[$security->cookieName] = $token;

        $response = $this->post('/register', [
            $security->tokenName => $token,
            'username'           => 'reporter1',
            'password'           => 'secret123',
            'password_confirm'   => 'secret123',
        ]);

        $response->assertRedirectTo(site_url('/'));

        $users = new UserModel();
        $this->assertNotNull($users->findByUsername('reporter1'));
    }

    public function testModelUniqueSlugGeneration(): void
    {
        $model = new NewsModel();

        $slug1 = $model->generateUniqueSlug('Local Library Opens');
        $this->assertSame('local-library-opens', $slug1);

        $model->insert([
            'title' => 'Local Library Opens',
            'slug'  => $slug1,
            'body'  => 'The central library will stay open until 11 PM on weekdays.',
        ]);

        $slug2 = $model->generateUniqueSlug('Local Library Opens');
        $this->assertSame('local-library-opens-2', $slug2);
    }

    public function testAuthenticatedLoginCreateUpdateDeleteFlow(): void
    {
        $security = config('Security');

        // Login as seeded admin
        $token = csrf_hash();
        $_COOKIE[$security->cookieName] = $token;

        $loginResponse = $this->post('/login', [
            $security->tokenName => $token,
            'username'           => 'admin',
            'password'           => 'admin123',
        ]);
        $loginResponse->assertRedirectTo(site_url('/'));

        // Create news item while logged in
        $token = csrf_hash();
        $_COOKIE[$security->cookieName] = $token;

        $createResponse = $this->withSession(['user' => 'admin'])->post('/news', [
            $security->tokenName => $token,
            'title'              => 'Neighborhood Solar Milestone',
            'body'               => 'Residents celebrated the installation of the 500th rooftop solar array this week.',
        ]);

        $createResponse->assertRedirectTo(site_url('/'));

        $model   = new NewsModel();
        $created = $model->getNews('neighborhood-solar-milestone');
        $this->assertNotNull($created);

        // Update news item while logged in
        $token = csrf_hash();
        $_COOKIE[$security->cookieName] = $token;

        $updateResponse = $this->withSession(['user' => 'admin'])->post('/news/neighborhood-solar-milestone/update', [
            $security->tokenName => $token,
            'title'              => 'Neighborhood Solar Milestone 600',
            'body'               => 'Residents celebrated the installation of the 600th rooftop solar array this week.',
        ]);

        $updateResponse->assertRedirectTo(site_url('news/neighborhood-solar-milestone-600'));
        $this->assertNotNull($model->getNews('neighborhood-solar-milestone-600'));

        // Delete news item while logged in
        $token = csrf_hash();
        $_COOKIE[$security->cookieName] = $token;

        $deleteResponse = $this->withSession(['user' => 'admin'])->post('/news/neighborhood-solar-milestone-600/delete', [
            $security->tokenName => $token,
        ]);

        $deleteResponse->assertRedirectTo(site_url('/'));
        $this->assertNull($model->getNews('neighborhood-solar-milestone-600'));
    }
}
