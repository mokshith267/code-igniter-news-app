<?php

namespace App\Controllers;

use App\Models\NewsModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class News extends BaseController
{
    protected $helpers = ['form', 'url'];

    private NewsModel $newsModel;

    public function __construct()
    {
        $this->newsModel = new NewsModel();
    }

    public function index(): string
    {
        $data = [
            'news_list' => $this->newsModel->getNews(),
            'title'     => 'News archive',
        ];

        return view('templates/header', $data)
            . view('news/index')
            . view('templates/footer');
    }

    public function show(?string $slug = null): string
    {
        $news = $slug !== null ? $this->newsModel->getNews($slug) : null;

        if ($news === null) {
            throw new PageNotFoundException('Cannot find the news item: ' . $slug);
        }

        $data = [
            'news'  => $news,
            'title' => $news['title'],
        ];

        return view('templates/header', $data)
            . view('news/view')
            . view('templates/footer');
    }

    public function new(): string|RedirectResponse
    {
        if (! session()->get('user')) {
            return redirect()->to(site_url('login'))
                ->with('error', 'Please log in to create news.');
        }

        return view('templates/header', ['title' => 'Create a news item'])
            . view('news/create')
            . view('templates/footer');
    }

    public function create(): string|RedirectResponse
    {
        if (! session()->get('user')) {
            return redirect()->to(site_url('login'))
                ->with('error', 'Please log in to create news.');
        }

        $post = $this->request->getPost(['title', 'body']);
        $data = [
            'title' => trim((string) ($post['title'] ?? '')),
            'body'  => trim((string) ($post['body'] ?? '')),
        ];
        $data['slug'] = $this->newsModel->generateUniqueSlug($data['title']);

        if (! $this->newsModel->insert($data)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->newsModel->errors());
        }

        return redirect()->to(site_url('/'))
            ->with('message', 'News item created successfully.');
    }

    public function edit(string $slug): string|RedirectResponse
    {
        if (! session()->get('user')) {
            return redirect()->to(site_url('login'))
                ->with('error', 'Please log in to edit news.');
        }

        $news = $this->newsModel->getNews($slug);
        if ($news === null) {
            throw new PageNotFoundException('Cannot find the news item: ' . $slug);
        }

        return view('templates/header', ['title' => 'Edit a news item'])
            . view('news/edit', ['news' => $news])
            . view('templates/footer');
    }

    public function update(string $slug): RedirectResponse
    {
        if (! session()->get('user')) {
            return redirect()->to(site_url('login'))
                ->with('error', 'Please log in to update news.');
        }

        $news = $this->newsModel->getNews($slug);
        if ($news === null) {
            throw new PageNotFoundException('Cannot find the news item: ' . $slug);
        }

        $post = $this->request->getPost(['title', 'body']);
        $data = [
            'title' => trim((string) ($post['title'] ?? '')),
            'body'  => trim((string) ($post['body'] ?? '')),
        ];
        $data['slug'] = ($data['title'] !== $news['title'])
            ? $this->newsModel->generateUniqueSlug($data['title'], (int) $news['id'])
            : $news['slug'];

        if (! $this->newsModel->update((int) $news['id'], $data)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->newsModel->errors());
        }

        return redirect()->to(site_url('news/' . $data['slug']))
            ->with('message', 'News item updated successfully.');
    }

    public function delete(string $slug): RedirectResponse
    {
        if (! session()->get('user')) {
            return redirect()->to(site_url('login'))
                ->with('error', 'Please log in to delete news.');
        }

        $news = $this->newsModel->getNews($slug);
        if ($news === null) {
            throw new PageNotFoundException('Cannot find the news item: ' . $slug);
        }

        $this->newsModel->delete((int) $news['id']);

        return redirect()->to(site_url('/'))
            ->with('message', 'News item deleted.');
    }
}
