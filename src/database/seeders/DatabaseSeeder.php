<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Work;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'password' => Hash::make('password123'),
            ]
        );

        $bannerPath = $this->copySeedFile('sample-banner.jpg');
        $illustrationPath = $this->copySeedFile('sample-illustration.jpg');
        $webAppPath = $this->copySeedFile('sample-webapp.jpg');
        $otherPath = $this->copySeedFile('sample-other.jpg');

        Work::query()->updateOrCreate(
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
                'list_image_path' => $bannerPath,
                'detail_image_path' => $bannerPath,
                'is_featured' => true,
                'sort_order' => 1,
            ]
        );

        Work::query()->updateOrCreate(
            ['title' => 'サンプルイラスト 01'],
            [
                'genre' => 'illustrations',
                'status' => 'published',
                'type' => '自主制作',
                'duration_start' => '2026-02',
                'duration_end' => '2026-02',
                'about' => 'イラスト制作のサンプルです。',
                'point' => '線画のトーンと配色バランスを調整しました。',
                'target' => 'ポートフォリオ閲覧者',
                'purpose' => 'ビジュアル表現の幅の提示',
                'information_architecture' => 'メインビジュアル → 制作意図・工程。',
                'design' => 'シンプルで視認性の高い配色。',
                'tools' => ['Procreate', 'Photoshop'],
                'list_image_path' => $illustrationPath,
                'detail_image_path' => $illustrationPath,
                'is_featured' => false,
                'sort_order' => 1,
            ]
        );

        $webApp = Work::query()->updateOrCreate(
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
                'list_image_path' => $webAppPath,
                'detail_image_path' => $webAppPath,
                'is_featured' => true,
                'sort_order' => 1,
                'url' => 'https://example.com',
                'github_url' => 'https://github.com/example/portfolio',
                'tech_stack' => ['Laravel', 'PHP', 'Tailwind CSS'],
            ]
        );

        Work::query()->updateOrCreate(
            ['title' => 'サンプルその他 01'],
            [
                'genre' => 'others',
                'status' => 'published',
                'type' => '自主制作',
                'duration_start' => '2026-04',
                'duration_end' => '2026-05',
                'about' => 'その他の制作物サンプルです。',
                'point' => '用途に合わせた構成とレイアウトの整理。',
                'target' => '閲覧者全般',
                'purpose' => '制作実績の網羅的な掲載',
                'information_architecture' => '概要 → 制作のポイント。',
                'design' => '余白を活かした読みやすいレイアウト。',
                'tools' => ['Figma'],
                'list_image_path' => $otherPath,
                'detail_image_path' => $otherPath,
                'is_featured' => false,
                'sort_order' => 1,
            ]
        );

        $webApp->flows()->delete();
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

    private function copySeedFile(string $filename): ?string
    {
        $source = database_path('seeders/files/' . $filename);
        if (! File::exists($source)) {
            return null;
        }

        $target = 'works/thumbnails/' . $filename;
        Storage::disk('public')->put($target, File::get($source));

        return $target;
    }
}