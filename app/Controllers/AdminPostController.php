<?php
/**
 * Manage Job Posts for the admin (FR6, FR12, D-Q20, S1-BE-6): every
 * company's posts. The admin views, edits, closes, reopens (Reopen) and
 * deletes any post, through the same Post methods and post form as the
 * company (Post methods); the admin does not add posts. Close, Reopen and
 * Delete are on the post page only (Admin posts).
 *
 * The router has already checked the role and the CSRF token of every POST.
 */
final class AdminPostController
{
    public function index(): void
    {
        $result = (new Post())->paginateAll($_GET['page'] ?? null);

        $posts = array_map(static fn (array $post): array => [
            'url'          => url("/admin/posts/{$post['job_id']}"),
            'title'        => $post['title'],
            'company_name' => $post['company_name'],
            'type'         => trans("type.{$post['type']}"),
            'deadline'     => formatDate($post['deadline']),
            'is_closed'    => (bool) $post['post_closed'],
        ], $result['items']);

        View::render('admin/posts', [
            'title'      => trans('nav.manage_posts'),
            'posts'      => $posts,
            'pagination' => $result['pagination'],
        ]);
    }

    /** {id} is the job_id; an unknown one is a 404 (Section 16, Errors). */
    public function show(int $id): void
    {
        $this->showPostPage(self::findPost($id), (new Category())->all());
    }

    /**
     * Saves the post's own fields under the company's rules: the deadline is
     * today or later, and the status never changes (Deadline edits, Edit
     * Closed).
     */
    public function update(int $id): void
    {
        $post = self::findPost($id);
        $categories = (new Category())->all();
        $validator = Validator::check($_POST, CompanyPostController::FIELDS, CompanyPostController::allowedValues($categories));

        if (!$validator->passes()) {
            flash(Session::FLASH_ERROR, trans('common.fix_errors'));
            $this->showPostPage($post, $categories, $validator->values(), $validator->errors(), 422);
            return;
        }

        (new Post())->update($id, $validator->values());
        flash(Session::FLASH_SUCCESS, trans('common.posts.updated'));
        redirect("/admin/posts/$id");
    }

    public function close(int $id): void
    {
        self::findPost($id);

        if ((new Post())->close($id)) {
            flash(Session::FLASH_SUCCESS, trans('common.posts.closed'));
        } else {
            flash(Session::FLASH_WARNING, trans('common.posts.already_closed'));
        }

        redirect("/admin/posts/$id");
    }

    /**
     * Reopen: only the admin may. A post that stays Closed (D-Q27) is
     * reopened anyway, and the message says why and what to do (Admin posts).
     */
    public function reopen(int $id): void
    {
        self::findPost($id);
        $posts = new Post();

        if (!$posts->reopen($id)) {
            flash(Session::FLASH_WARNING, trans('admin.posts.already_open'));
            redirect("/admin/posts/$id");
        }

        $message = self::reopenedMessage($posts->findForEdit($id));
        flash($message === 'admin.posts.reopened' ? Session::FLASH_SUCCESS : Session::FLASH_WARNING, trans($message));
        redirect("/admin/posts/$id");
    }

    /** A post with applications is closed instead (D-Q8). */
    public function delete(int $id): void
    {
        self::findPost($id);

        if ((new Application())->existsForPost($id) || !(new Post())->delete($id)) {
            flash(Session::FLASH_ERROR, trans('common.posts.has_applications'));
            redirect("/admin/posts/$id");
        }

        flash(Session::FLASH_SUCCESS, trans('common.posts.deleted'));
        redirect('/admin/posts');
    }

    /**
     * Shows the post page without a redirect: the post's status, company and
     * actions, then the post form.
     *
     * @param array<string, mixed>            $post       a row of Post::findForEdit()
     * @param list<array{category_id: int, name: string, name_ar: string}> $categories
     * @param array<string, string|null>|null $values     entered values, or null for the stored ones
     * @param array<string, string>           $errors     field name => message
     */
    private function showPostPage(array $post, array $categories, ?array $values = null, array $errors = [], int $status = 200): void
    {
        $id = (int) $post['job_id'];
        $company = (new Company())->findWithAccount((int) $post['company_id']) ?? abort(404);

        http_response_code($status);
        View::render('admin/post', [
            'title'   => $post['title'],
            'scripts' => ['validation'],
            'post'    => [
                'id'           => $id,
                'is_closed'    => (bool) $post['post_closed'],
                // Only an open post can be closed and only a closed one
                // reopened; an Expired post that is still open can be closed.
                'can_close'    => $post['status'] === Post::STATUS_OPEN,
                'can_reopen'   => $post['status'] === Post::STATUS_CLOSED,
                'company_name' => $company['company_name'],
                'company_url'  => url("/admin/companies/{$post['company_id']}"),
            ],
            'form'    => CompanyPostController::formData(
                "/admin/posts/$id",
                trans('common.posts.update'),
                '/admin/posts',
                $categories,
                $values ?? CompanyPostController::storedValues($post),
                $errors
            ),
        ]);
    }

    /**
     * The message after a reopen: a post that is still Closed (D-Q27) is
     * either one of a Suspended company or Expired, since its status is now
     * open.
     *
     * @param array<string, mixed>|null $post a row of Post::findForEdit(), or null if deleted since
     */
    private static function reopenedMessage(?array $post): string
    {
        if ($post === null || !(bool) $post['post_closed']) {
            return 'admin.posts.reopened';
        }

        $company = (new Company())->findWithAccount((int) $post['company_id']);

        return $company !== null && (int) $company['is_active'] === 0
            ? 'admin.posts.reopened_suspended'
            : 'admin.posts.reopened_expired';
    }

    /**
     * @return array<string, mixed> a row of Post::findForEdit()
     */
    private static function findPost(int $id): array
    {
        return (new Post())->findForEdit($id) ?? abort(404);
    }
}
