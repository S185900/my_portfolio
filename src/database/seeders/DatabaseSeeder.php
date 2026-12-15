<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Work;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. 管理者ログイン用ユーザー
        User::query()->firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'password' => Hash::make('password123'),
            ]
        );

        // 2. サンプル作品（ジャンル別・公開済み）
        $banner = Work::query()->firstOrCreate(
            ['title' => 'サンプルバナー 01'],
            [
                'genre' => 'banners',
                'status' => 'published',
                'type' => '自主制作',
                'duration_start' => '2026-01',
                'duration_end' => '2026-02',
                'about' => 'キャンペーン訴求用のバナー制作サンプルです。',
                'point' => '視線誘導と余白のバランスを意識しました。',
                'target' => '20〜30代のWebユーザー',
                'purpose' => 'クリック率の向上と世界観の訴求',
                'information_architecture' => 'キャッチコピー → 訴求ポイント → CTAの順で構成。',
                'design' => 'コントラストを効かせつつ可読性を確保。',
                'tools' => ['Photoshop', 'Figma'],
                'is_featured' => true,
                'sort_order' => 1,
            ]
        );

        $webApp = Work::query()->firstOrCreate(
            ['title' => 'サンプルWebアプリ 01'],
            [
                'genre' => 'web-apps',
                'status' => 'published',
                'type' => '自主制作',
                'duration_start' => '2026-03',
                'duration_end' => '2026-04',
                'about' => 'ポートフォリオ／作品管理用のWebアプリケーションサンプルです。',
                'point' => '管理画面と公開画面の責務分離とレスポンシブ対応。',
                'target' => '採用担当者・制作依頼を検討中のユーザー',
                'purpose' => '制作物の一覧性と詳細の分かりやすい伝達',
                'information_architecture' => 'トップ → ジャンル一覧／作品詳細 → 制作背景・User Flow。',
                'design' => 'モノトーンとブランドカラーを組み合わせた落ち着いた構成。',
                'tools' => ['Figma'],
                'is_featured' => true,
                'sort_order' => 1,
                'url' => 'https://example.com',
                'github_url' => 'https://github.com/example/portfolio',
                'tech_stack' => ['Laravel', 'PHP', 'Tailwind CSS'],
            ]
        );

        if ($webApp->flows()->count() === 0) {
            $webApp->flows()->createMany([
                [
                    'page_title' => 'Top',
                    'description' => 'ヒーローセクションとSelected Worksで全体像を把握できます。',
                    'sort_order' => 1,
                ],
                [
                    'page_title' => '遷移画面 1',
                    'description' => 'ジャンル別の作品一覧から各制作物の概要を確認できます。',
                    'sort_order' => 2,
                ],
            ]);
        }
    }
}