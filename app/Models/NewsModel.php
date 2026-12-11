<?php

namespace App\Models;

use CodeIgniter\Model;

class NewsModel extends Model
{
    protected $table            = 'news';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['title', 'slug', 'body'];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'title' => 'required|min_length[3]|max_length[128]',
        'body'  => 'required|min_length[10]|max_length[5000]',
    ];

    /**
     * Fetch all news items or a single news item by slug.
     *
     * @return array<string, mixed>|list<array<string, mixed>>|null
     */
    public function getNews(?string $slug = null): ?array
    {
        if ($slug === null) {
            return $this->orderBy('created_at', 'DESC')
                ->orderBy('id', 'DESC')
                ->findAll();
        }

        return $this->where('slug', $slug)->first();
    }

    /**
     * Generate a unique URL-friendly slug from the given title.
     */
    public function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        helper('url');

        $baseSlug = url_title($title, '-', true);
        if ($baseSlug === '') {
            $baseSlug = 'article-' . time();
        }

        $slug   = $baseSlug;
        $suffix = 2;

        while (true) {
            $builder = $this->where('slug', $slug);
            if ($ignoreId !== null) {
                $builder->where('id !=', $ignoreId);
            }

            if ($builder->countAllResults() === 0) {
                return $slug;
            }

            $slug = $baseSlug . '-' . $suffix;
            $suffix++;
        }
    }
}
