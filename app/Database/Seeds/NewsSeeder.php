<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class NewsSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $articles = [
            [
                'title'      => 'Technology News',
                'slug'       => 'technology-news',
                'body'       => 'Technology is changing the world with new innovations and developments in software and AI.',
                'created_at' => date('Y-m-d H:i:s', strtotime('-1 hour')),
                'updated_at' => $now,
            ],
            [
                'title'      => 'Science Discovery',
                'slug'       => 'science-discovery',
                'body'       => 'Marine scientists mapped thriving deep-sea ecosystems using autonomous underwater cameras.',
                'created_at' => date('Y-m-d H:i:s', strtotime('-2 hours')),
                'updated_at' => $now,
            ],
            [
                'title'      => 'Sports Update',
                'slug'       => 'sports-update',
                'body'       => 'Youth athletics leagues adopted new rest and recovery schedules for the upcoming season.',
                'created_at' => date('Y-m-d H:i:s', strtotime('-3 hours')),
                'updated_at' => $now,
            ],
            [
                'title'      => 'Business Brief',
                'slug'       => 'business-brief',
                'body'       => 'Local manufacturers are opening modular micro-factories to speed up regional deliveries.',
                'created_at' => date('Y-m-d H:i:s', strtotime('-4 hours')),
                'updated_at' => $now,
            ],
            [
                'title'      => 'World Transit',
                'slug'       => 'world-transit',
                'body'       => 'Upgraded regional rail lines cut daily intercity commute times by nearly 20 minutes.',
                'created_at' => date('Y-m-d H:i:s', strtotime('-5 hours')),
                'updated_at' => $now,
            ],
            [
                'title'      => 'Health Tip',
                'slug'       => 'health-tip',
                'body'       => 'Sleep researchers recommend 15 minutes of morning sunlight to support daily focus.',
                'created_at' => date('Y-m-d H:i:s', strtotime('-6 hours')),
                'updated_at' => $now,
            ],
        ];

        $newsBuilder = $this->db->table('news');
        foreach ($articles as $article) {
            if ($newsBuilder->where('slug', $article['slug'])->countAllResults() === 0) {
                $newsBuilder->insert($article);
            }
        }

        $userBuilder = $this->db->table('users');
        if ($userBuilder->where('username', 'admin')->countAllResults() === 0) {
            $userBuilder->insert([
                'username'      => 'admin',
                'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
                'created_at'    => $now,
                'updated_at'    => $now,
            ]);
        }
    }
}
