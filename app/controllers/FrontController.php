<?php
// app/controllers/FrontController.php

class FrontController
{
    // ── Home ─────────────────────────────────────────────
    public static function home($app, PDO $pdo, array $cfg): void
    {
        $page     = max(1, (int)($app->request()->query->page ?? 1));
        $perPage  = $cfg['per_page'];
        $offset   = ($page - 1) * $perPage;

        $total = $pdo->query("SELECT COUNT(*) FROM posts WHERE status='published'")->fetchColumn();
        $posts = $pdo->prepare("
            SELECT p.*, u.name AS author_name, c.name AS cat_name, c.slug AS cat_slug
            FROM posts p
            JOIN users u ON u.id = p.user_id
            JOIN categories c ON c.id = p.category_id
            WHERE p.status='published'
            ORDER BY p.published_at DESC
            LIMIT :lim OFFSET :off
        ");
        $posts->bindValue(':lim', $perPage, PDO::PARAM_INT);
        $posts->bindValue(':off', $offset,  PDO::PARAM_INT);
        $posts->execute();
        $posts = $posts->fetchAll();

        $categories = $pdo->query("SELECT c.*, COUNT(p.id) AS post_count
            FROM categories c
            LEFT JOIN posts p ON p.category_id = c.id AND p.status='published'
            WHERE c.parent_id IS NULL
            GROUP BY c.id ORDER BY c.name")->fetchAll();

        $pages = ceil($total / $perPage);

        require ROOT . '/app/views/front/home.php';
    }

    // ── Category ─────────────────────────────────────────
    public static function category($app, PDO $pdo, array $cfg, string $slug): void
    {
        $cat = $pdo->prepare("SELECT * FROM categories WHERE slug = ?");
        $cat->execute([$slug]);
        $cat = $cat->fetch();
        if (!$cat) { http_response_code(404); require ROOT . '/app/views/front/404.php'; return; }

        $page    = max(1, (int)($app->request()->query->page ?? 1));
        $perPage = $cfg['per_page'];
        $offset  = ($page - 1) * $perPage;

        $total = $pdo->prepare("SELECT COUNT(*) FROM posts WHERE category_id=? AND status='published'");
        $total->execute([$cat->id]);
        $total = $total->fetchColumn();

        $posts = $pdo->prepare("
            SELECT p.*, u.name AS author_name
            FROM posts p JOIN users u ON u.id = p.user_id
            WHERE p.category_id = :cat_id AND p.status='published'
            ORDER BY p.published_at DESC LIMIT :lim OFFSET :off
        ");
        $posts->bindValue(':cat_id', $cat->id, PDO::PARAM_INT);
        $posts->bindValue(':lim', $perPage, PDO::PARAM_INT);
        $posts->bindValue(':off', $offset,  PDO::PARAM_INT);
        $posts->execute();
        $posts = $posts->fetchAll();

        $categories = $pdo->query("SELECT c.*, COUNT(p.id) AS post_count
            FROM categories c LEFT JOIN posts p ON p.category_id=c.id AND p.status='published'
            WHERE c.parent_id IS NULL GROUP BY c.id ORDER BY c.name")->fetchAll();

        $pages = ceil($total / $perPage);
        require ROOT . '/app/views/front/category.php';
    }

    // ── Single Post ───────────────────────────────────────
    public static function post($app, PDO $pdo, array $cfg, string $slug): void
    {
        $post = $pdo->prepare("
            SELECT p.*, u.name AS author_name, c.name AS cat_name, c.slug AS cat_slug
            FROM posts p JOIN users u ON u.id=p.user_id JOIN categories c ON c.id=p.category_id
            WHERE p.slug=? AND p.status='published'
        ");
        $post->execute([$slug]);
        $post = $post->fetch();
        if (!$post) { http_response_code(404); require ROOT . '/app/views/front/404.php'; return; }

        // increment views
        $pdo->prepare("UPDATE posts SET views=views+1 WHERE id=?")->execute([$post->id]);

        // track unique view
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        $exists = $pdo->prepare("SELECT id FROM post_views WHERE post_id=? AND ip_address=? AND created_at > NOW()-INTERVAL 1 DAY");
        $exists->execute([$post->id, $ip]);
        if (!$exists->fetch()) {
            $pdo->prepare("INSERT INTO post_views (post_id,ip_address,user_agent) VALUES (?,?,?)")
                ->execute([$post->id, $ip, $_SERVER['HTTP_USER_AGENT'] ?? '']);
        }

        $comments = $pdo->prepare("SELECT * FROM comments WHERE post_id=? AND status='approved' ORDER BY created_at ASC");
        $comments->execute([$post->id]);
        $comments = $comments->fetchAll();

        $tags = $pdo->prepare("SELECT t.* FROM tags t JOIN post_tag pt ON pt.tag_id=t.id WHERE pt.post_id=?");
        $tags->execute([$post->id]);
        $tags = $tags->fetchAll();

        $related = $pdo->prepare("
            SELECT p.*, c.name AS cat_name, c.slug AS cat_slug
            FROM posts p JOIN categories c ON c.id=p.category_id
            WHERE p.category_id=? AND p.id<>? AND p.status='published'
            ORDER BY RAND() LIMIT 3
        ");
        $related->execute([$post->category_id, $post->id]);
        $related = $related->fetchAll();

        $categories = $pdo->query("SELECT c.*, COUNT(p.id) AS post_count
            FROM categories c LEFT JOIN posts p ON p.category_id=c.id AND p.status='published'
            WHERE c.parent_id IS NULL GROUP BY c.id ORDER BY c.name")->fetchAll();

        $flash = session_flash('comment_success');
        require ROOT . '/app/views/front/post.php';
    }

    // ── Add Comment ───────────────────────────────────────
    public static function addComment($app, PDO $pdo, array $cfg, string $slug): void
    {
        $post = $pdo->prepare("SELECT id FROM posts WHERE slug=? AND status='published'");
        $post->execute([$slug]);
        $post = $post->fetch();
        if (!$post) { http_response_code(404); exit; }

        $req  = $app->request();
        $name    = trim($req->data->name ?? '');
        $email   = trim($req->data->email ?? '');
        $content = trim($req->data->content ?? '');

        if ($name && $email && $content) {
            $user = auth();
            $pdo->prepare("INSERT INTO comments (post_id,user_id,name,email,content,status) VALUES (?,?,?,?,?,'pending')")
                ->execute([$post->id, $user->id ?? null, $name, $email, $content]);
            session_flash('comment_success', 'Tu comentario está pendiente de aprobación.');
        }

        header('Location: ' . base_url('post/' . $slug));
        exit;
    }
}