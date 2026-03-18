<?php
// app/controllers/AdminController.php

class AdminController
{
    // ── Auth ─────────────────────────────────────────────
    public static function loginForm($app): void
    {
        $flash = session_flash('error');
        require ROOT . '/app/views/admin/login.php';
    }

    public static function login($app, PDO $pdo): void
    {
        $req   = $app->request();
        $email = trim($req->data->email ?? '');
        $pass  = $req->data->password ?? '';

        $user = $pdo->prepare("SELECT u.*, r.name AS role_name FROM users u JOIN roles r ON r.id=u.role_id WHERE u.email=? AND u.is_active=1");
        $user->execute([$email]);
        $user = $user->fetch();

        if ($user && password_verify($pass, $user->password)) {
            $_SESSION['user'] = $user;
            $pdo->prepare("UPDATE users SET last_login_at=NOW() WHERE id=?")->execute([$user->id]);
            header('Location: ' . base_url('admin'));
        } else {
            session_flash('error', 'Credenciales incorrectas.');
            header('Location: ' . base_url('admin/login'));
        }
        exit;
    }

    public static function logout($app): void
    {
        session_destroy();
        header('Location: ' . base_url('admin/login'));
        exit;
    }

    // ── Dashboard ─────────────────────────────────────────
    public static function dashboard($app, PDO $pdo): void
    {
        require_auth();
        $stats = [
            'posts'    => $pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn(),
            'published'=> $pdo->query("SELECT COUNT(*) FROM posts WHERE status='published'")->fetchColumn(),
            'comments' => $pdo->query("SELECT COUNT(*) FROM comments WHERE status='pending'")->fetchColumn(),
            'users'    => $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
            'views'    => $pdo->query("SELECT SUM(views) FROM posts")->fetchColumn() ?: 0,
            'media'    => $pdo->query("SELECT COUNT(*) FROM media")->fetchColumn(),
        ];
        $recent_posts = $pdo->query("SELECT p.*,u.name AS author_name,c.name AS cat_name
            FROM posts p JOIN users u ON u.id=p.user_id JOIN categories c ON c.id=p.category_id
            ORDER BY p.created_at DESC LIMIT 5")->fetchAll();
        $recent_comments = $pdo->query("SELECT cm.*,p.title AS post_title,p.slug AS post_slug
            FROM comments cm JOIN posts p ON p.id=cm.post_id
            WHERE cm.status='pending' ORDER BY cm.created_at DESC LIMIT 5")->fetchAll();
        require ROOT . '/app/views/admin/dashboard.php';
    }

    // ── Posts ─────────────────────────────────────────────
    public static function posts($app, PDO $pdo): void
    {
        require_auth();
        $posts = $pdo->query("SELECT p.*,u.name AS author_name,c.name AS cat_name
            FROM posts p JOIN users u ON u.id=p.user_id JOIN categories c ON c.id=p.category_id
            ORDER BY p.created_at DESC")->fetchAll();
        require ROOT . '/app/views/admin/posts/index.php';
    }

    public static function postCreate($app, PDO $pdo): void
    {
        require_auth();
        $categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
        $tags       = $pdo->query("SELECT * FROM tags ORDER BY name")->fetchAll();
        $media      = $pdo->query("SELECT * FROM media ORDER BY created_at DESC LIMIT 30")->fetchAll();
        $flash      = session_flash('error');
        require ROOT . '/app/views/admin/posts/create.php';
    }

    public static function postStore($app, PDO $pdo): void
    {
        require_auth();
        $req = $app->request();
        $d   = $req->data;

        $slug = slugify($d->slug ?: $d->title);
        // ensure unique
        $exists = $pdo->prepare("SELECT id FROM posts WHERE slug=?");
        $exists->execute([$slug]);
        if ($exists->fetch()) $slug .= '-' . time();

        $featImg = self::handleFeaturedImage($req);

        $pdo->prepare("
            INSERT INTO posts (user_id,category_id,title,slug,excerpt,content,featured_image,status,published_at,meta_title,meta_description,canonical_url)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?)
        ")->execute([
            auth()->id,
            $d->category_id,
            $d->title,
            $slug,
            $d->excerpt ?? null,
            $d->content,
            $featImg,
            $d->status,
            $d->status === 'published' ? date('Y-m-d H:i:s') : null,
            $d->meta_title ?? null,
            $d->meta_description ?? null,
            $d->canonical_url ?? null,
        ]);
        $postId = $pdo->lastInsertId();

        self::syncTags($pdo, $postId, $d->tags ?? []);

        header('Location: ' . base_url('admin/posts'));
        exit;
    }

    public static function postEdit($app, PDO $pdo, $id): void
    {
        require_auth();
        $post       = $pdo->prepare("SELECT * FROM posts WHERE id=?");
        $post->execute([$id]); $post = $post->fetch();
        $categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
        $tags       = $pdo->query("SELECT * FROM tags ORDER BY name")->fetchAll();
        $media      = $pdo->query("SELECT * FROM media ORDER BY created_at DESC LIMIT 30")->fetchAll();
        $postTags   = $pdo->prepare("SELECT tag_id FROM post_tag WHERE post_id=?");
        $postTags->execute([$id]); $postTags = array_column($postTags->fetchAll(PDO::FETCH_ASSOC), 'tag_id');
        $flash      = session_flash('error');
        require ROOT . '/app/views/admin/posts/edit.php';
    }

    public static function postUpdate($app, PDO $pdo, $id): void
    {
        require_auth();
        $req = $app->request();
        $d   = $req->data;

        $slug = slugify($d->slug ?: $d->title);
        $exists = $pdo->prepare("SELECT id FROM posts WHERE slug=? AND id<>?");
        $exists->execute([$slug, $id]);
        if ($exists->fetch()) $slug .= '-' . time();

        $featImg = self::handleFeaturedImage($req);
        if (!$featImg) {
            $curr = $pdo->prepare("SELECT featured_image FROM posts WHERE id=?");
            $curr->execute([$id]); $featImg = $curr->fetchColumn();
        }

        $pdo->prepare("
            UPDATE posts SET category_id=?,title=?,slug=?,excerpt=?,content=?,featured_image=?,
            status=?,published_at=?,meta_title=?,meta_description=?,canonical_url=?,updated_at=NOW()
            WHERE id=?
        ")->execute([
            $d->category_id, $d->title, $slug, $d->excerpt ?? null, $d->content,
            $featImg, $d->status,
            $d->status === 'published' ? date('Y-m-d H:i:s') : null,
            $d->meta_title ?? null, $d->meta_description ?? null, $d->canonical_url ?? null,
            $id
        ]);

        self::syncTags($pdo, $id, $d->tags ?? []);

        header('Location: ' . base_url('admin/posts'));
        exit;
    }

    public static function postDelete($app, PDO $pdo, $id): void
    {
        require_auth();
        $pdo->prepare("DELETE FROM posts WHERE id=?")->execute([$id]);
        header('Location: ' . base_url('admin/posts'));
        exit;
    }

    // ── Categories ────────────────────────────────────────
    public static function categories($app, PDO $pdo): void
    {
        require_auth();
        $categories = $pdo->query("SELECT c.*, p.name AS parent_name, COUNT(po.id) AS post_count
            FROM categories c
            LEFT JOIN categories p ON p.id=c.parent_id
            LEFT JOIN posts po ON po.category_id=c.id
            GROUP BY c.id ORDER BY c.name")->fetchAll();
        require ROOT . '/app/views/admin/categories/index.php';
    }

    public static function categoryCreate($app, PDO $pdo): void
    {
        require_auth();
        $parents = $pdo->query("SELECT * FROM categories WHERE parent_id IS NULL ORDER BY name")->fetchAll();
        require ROOT . '/app/views/admin/categories/create.php';
    }

    public static function categoryStore($app, PDO $pdo): void
    {
        require_auth();
        $d    = $app->request()->data;
        $slug = slugify($d->slug ?: $d->name);
        $pdo->prepare("INSERT INTO categories (name,slug,description,parent_id) VALUES (?,?,?,?)")
            ->execute([$d->name, $slug, $d->description ?? null, $d->parent_id ?: null]);
        header('Location: ' . base_url('admin/categories'));
        exit;
    }

    public static function categoryEdit($app, PDO $pdo, $id): void
    {
        require_auth();
        $cat     = $pdo->prepare("SELECT * FROM categories WHERE id=?"); $cat->execute([$id]); $cat = $cat->fetch();
        $parents = $pdo->query("SELECT * FROM categories WHERE parent_id IS NULL ORDER BY name")->fetchAll();
        require ROOT . '/app/views/admin/categories/edit.php';
    }

    public static function categoryUpdate($app, PDO $pdo, $id): void
    {
        require_auth();
        $d    = $app->request()->data;
        $slug = slugify($d->slug ?: $d->name);
        $pdo->prepare("UPDATE categories SET name=?,slug=?,description=?,parent_id=? WHERE id=?")
            ->execute([$d->name, $slug, $d->description ?? null, $d->parent_id ?: null, $id]);
        header('Location: ' . base_url('admin/categories'));
        exit;
    }

    public static function categoryDelete($app, PDO $pdo, $id): void
    {
        require_auth();
        $pdo->prepare("DELETE FROM categories WHERE id=?")->execute([$id]);
        header('Location: ' . base_url('admin/categories'));
        exit;
    }

    // ── Comments ──────────────────────────────────────────
    public static function comments($app, PDO $pdo): void
    {
        require_auth();
        $comments = $pdo->query("SELECT cm.*,p.title AS post_title,p.slug AS post_slug
            FROM comments cm JOIN posts p ON p.id=cm.post_id
            ORDER BY cm.created_at DESC")->fetchAll();
        require ROOT . '/app/views/admin/comments/index.php';
    }

    public static function commentApprove($app, PDO $pdo, $id): void
    {
        require_auth();
        $pdo->prepare("UPDATE comments SET status='approved' WHERE id=?")->execute([$id]);
        header('Location: ' . base_url('admin/comments'));
        exit;
    }

    public static function commentDelete($app, PDO $pdo, $id): void
    {
        require_auth();
        $pdo->prepare("DELETE FROM comments WHERE id=?")->execute([$id]);
        header('Location: ' . base_url('admin/comments'));
        exit;
    }

    // ── Media ─────────────────────────────────────────────
    public static function media($app, PDO $pdo): void
    {
        require_auth();
        $media = $pdo->query("SELECT m.*,u.name AS uploader FROM media m LEFT JOIN users u ON u.id=m.uploaded_by ORDER BY m.created_at DESC")->fetchAll();
        $flash = session_flash('success');
        require ROOT . '/app/views/admin/media/index.php';
    }

    public static function mediaUpload($app, PDO $pdo): void
    {
        require_auth();
        if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
            $ext    = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','gif','webp','pdf','mp4','svg'];
            if (in_array($ext, $allowed)) {
                $fname  = uniqid('media_') . '.' . $ext;
                $dest   = ROOT . '/public/uploads/' . $fname;
                move_uploaded_file($_FILES['file']['tmp_name'], $dest);
                $pdo->prepare("INSERT INTO media (file_name,path,alt_text,uploaded_by) VALUES (?,?,?,?)")
                    ->execute([$_FILES['file']['name'], 'uploads/' . $fname, $app->request()->data->alt_text ?? '', auth()->id]);
                session_flash('success', 'Archivo subido correctamente.');
            }
        }
        header('Location: ' . base_url('admin/media'));
        exit;
    }

    public static function mediaDelete($app, PDO $pdo, $id): void
    {
        require_auth();
        $m = $pdo->prepare("SELECT path FROM media WHERE id=?"); $m->execute([$id]); $m = $m->fetch();
        if ($m) {
            @unlink(ROOT . '/public/' . $m->path);
            $pdo->prepare("DELETE FROM media WHERE id=?")->execute([$id]);
        }
        header('Location: ' . base_url('admin/media'));
        exit;
    }

    // ── Users ─────────────────────────────────────────────
    public static function users($app, PDO $pdo): void
    {
        require_auth();
        $users = $pdo->query("SELECT u.*,r.name AS role_name FROM users u JOIN roles r ON r.id=u.role_id ORDER BY u.created_at DESC")->fetchAll();
        require ROOT . '/app/views/admin/users/index.php';
    }

    public static function userCreate($app, PDO $pdo): void
    {
        require_auth();
        $roles = $pdo->query("SELECT * FROM roles ORDER BY name")->fetchAll();
        require ROOT . '/app/views/admin/users/create.php';
    }

    public static function userStore($app, PDO $pdo): void
    {
        require_auth();
        $d = $app->request()->data;
        $pdo->prepare("INSERT INTO users (role_id,name,email,password) VALUES (?,?,?,?)")
            ->execute([$d->role_id, $d->name, $d->email, password_hash($d->password, PASSWORD_BCRYPT)]);
        header('Location: ' . base_url('admin/users'));
        exit;
    }

    public static function userEdit($app, PDO $pdo, $id): void
    {
        require_auth();
        $user  = $pdo->prepare("SELECT * FROM users WHERE id=?"); $user->execute([$id]); $user = $user->fetch();
        $roles = $pdo->query("SELECT * FROM roles ORDER BY name")->fetchAll();
        require ROOT . '/app/views/admin/users/edit.php';
    }

    public static function userUpdate($app, PDO $pdo, $id): void
    {
        require_auth();
        $d = $app->request()->data;
        if (!empty($d->password)) {
            $pdo->prepare("UPDATE users SET role_id=?,name=?,email=?,password=?,updated_at=NOW() WHERE id=?")
                ->execute([$d->role_id, $d->name, $d->email, password_hash($d->password, PASSWORD_BCRYPT), $id]);
        } else {
            $pdo->prepare("UPDATE users SET role_id=?,name=?,email=?,updated_at=NOW() WHERE id=?")
                ->execute([$d->role_id, $d->name, $d->email, $id]);
        }
        header('Location: ' . base_url('admin/users'));
        exit;
    }

    public static function userDelete($app, PDO $pdo, $id): void
    {
        require_auth();
        $pdo->prepare("DELETE FROM users WHERE id=?")->execute([$id]);
        header('Location: ' . base_url('admin/users'));
        exit;
    }

    // ── Private Helpers ───────────────────────────────────
    private static function handleFeaturedImage($req): ?string
    {
        if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['featured_image']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg','jpeg','png','gif','webp'])) {
                $fname = uniqid('feat_') . '.' . $ext;
                move_uploaded_file($_FILES['featured_image']['tmp_name'], ROOT . '/public/uploads/' . $fname);
                return 'uploads/' . $fname;
            }
        }
        return null;
    }

    private static function syncTags(PDO $pdo, $postId, $tags): void
    {
        $pdo->prepare("DELETE FROM post_tag WHERE post_id=?")->execute([$postId]);
        if (!is_array($tags)) $tags = [];
        foreach ($tags as $tagName) {
            $tagName = trim($tagName);
            if (!$tagName) continue;
            $tag = $pdo->prepare("SELECT id FROM tags WHERE name=?"); $tag->execute([$tagName]);
            $tag = $tag->fetch();
            if (!$tag) {
                $pdo->prepare("INSERT INTO tags (name,slug) VALUES (?,?)")->execute([$tagName, slugify($tagName)]);
                $tagId = $pdo->lastInsertId();
            } else { $tagId = $tag->id; }
            $pdo->prepare("INSERT IGNORE INTO post_tag (post_id,tag_id) VALUES (?,?)")->execute([$postId, $tagId]);
        }
    }
}
