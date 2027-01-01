<?php
/**
 * Manage Job Posts (FR6): a company adds, edits, closes and deletes its own
 * posts. It can't reopen a Closed post; only the admin can (Reopen).
 *
 * The router has already checked the role and the CSRF token of every POST;
 * each method that takes an ID checks that the post is the company's own
 * (Section 9.6).
 */
final class CompanyPostController
{
    /**
     * The post form's fields, in the order of the form. There is no status
     * field: editing never changes it (Edit Closed). Shared with the admin's
     * post page (D-Q20), so a post is checked in one place.
     */
    public const FIELDS = [
        'title'       => 'jobs.title',
        'type'        => 'jobs.type',
        'category_id' => 'jobs.category_id',
        'location'    => 'jobs.location',
        'deadline'    => 'jobs.deadline',
        'description' => 'jobs.description',
    ];

    public function index(): void
    {
        $result = (new Post())->paginateForCompany(self::companyId(), $_GET['page'] ?? null);

        // The details page is a link only once it exists (Unbuilt pages).
        $hasDetails = Router::isBuilt('/posts/1');

        $posts = array_map(static fn (array $post): array => [
            'id'        => $post['job_id'],
            'url'       => $hasDetails ? url("/posts/{$post['job_id']}") : null,
            'title'     => $post['title'],
            'type'      => trans("type.{$post['type']}"),
            'location'  => trans("city.{$post['location']}"),
            'deadline'  => formatDate($post['deadline']),
            // An Expired post shows Closed (D-Q27), but only an open one can
            // still be closed.
            'is_closed' => (bool) $post['post_closed'],
            'can_close' => $post['status'] === Post::STATUS_OPEN,
        ], $result['items']);

        View::render('company/posts', [
            'title'      => trans('nav.manage_posts'),
            'posts'      => $posts,
            'pagination' => $result['pagination'],
        ]);
    }

    public function create(): void
    {
        $this->showForm(null, (new Category())->all());
    }

    public function store(): void
    {
        $categories = (new Category())->all();
        $validator = Validator::check($_POST, self::FIELDS, self::allowedValues($categories));

        if (!$validator->passes()) {
            flash(Session::FLASH_ERROR, trans('common.fix_errors'));
            $this->showForm(null, $categories, $validator->values(), $validator->errors(), 422);
            return;
        }

        (new Post())->create(self::companyId(), $validator->values());
        flash(Session::FLASH_SUCCESS, trans('company.posts.created'));
        redirect('/company/posts');
    }

    /** Any of the company's own posts, Closed and Expired ones too (Edit Closed). */
    public function edit(int $id): void
    {
        $post = self::ownedPost($id);

        $this->showForm($id, (new Category())->all(), self::storedValues($post));
    }

    /**
     * The deadline must be today or later, as on create: that is how an
     * Expired post that is still open gets extended (Deadline edits).
     */
    public function update(int $id): void
    {
        self::ownedPost($id);

        $categories = (new Category())->all();
        $validator = Validator::check($_POST, self::FIELDS, self::allowedValues($categories));

        if (!$validator->passes()) {
            flash(Session::FLASH_ERROR, trans('common.fix_errors'));
            $this->showForm($id, $categories, $validator->values(), $validator->errors(), 422);
            return;
        }

        (new Post())->update($id, $validator->values());
        flash(Session::FLASH_SUCCESS, trans('common.posts.updated'));
        redirect('/company/posts');
    }

    public function close(int $id): void
    {
        self::ownedPost($id);

        if ((new Post())->close($id)) {
            flash(Session::FLASH_SUCCESS, trans('common.posts.closed'));
        } else {
            flash(Session::FLASH_WARNING, trans('common.posts.already_closed'));
        }

        redirect('/company/posts');
    }

    /** A post with applications is closed instead (D-Q8). */
    public function delete(int $id): void
    {
        self::ownedPost($id);

        if ((new Application())->existsForPost($id) || !(new Post())->delete($id)) {
            flash(Session::FLASH_ERROR, trans('common.posts.has_applications'));
        } else {
            flash(Session::FLASH_SUCCESS, trans('common.posts.deleted'));
        }

        redirect('/company/posts');
    }

    /**
     * The add form ($id null) or the edit form, shown without a redirect;
     * the layout prints the queued flash messages of this same request.
     *
     * @param list<array{category_id: int, name: string, name_ar: string}> $categories
     * @param array<string, string|null> $values entered or stored values
     * @param array<string, string>      $errors field name => message
     */
    private function showForm(?int $id, array $categories, array $values = [], array $errors = [], int $status = 200): void
    {
        http_response_code($status);
        View::render('company/post-form', [
            'title'   => trans($id === null ? 'company.posts.add' : 'common.posts.edit_title'),
            'scripts' => ['validation'],
            'form'    => self::formData(
                $id === null ? '/company/posts/create' : "/company/posts/$id/edit",
                trans($id === null ? 'company.posts.publish' : 'common.posts.update'),
                '/company/posts',
                $categories,
                $values,
                $errors
            ),
        ]);
    }

    /**
     * The data of partials/post-form: Manage Job Posts and the admin's post
     * page (D-Q20) print the same form.
     *
     * @param string $action the form's URL path
     * @param string $submit the label of the submit button
     * @param string $cancel the URL path of the Cancel link
     * @param list<array{category_id: int, name: string, name_ar: string}> $categories
     * @param array<string, string|null> $values entered or stored values
     * @param array<string, string>      $errors field name => message
     * @return array<string, mixed>
     */
    public static function formData(string $action, string $submit, string $cancel, array $categories, array $values, array $errors): array
    {
        $typeOptions = [];
        foreach (Post::TYPES as $type) {
            $typeOptions[$type] = trans("type.$type");
        }

        $categoryOptions = [];
        foreach ($categories as $category) {
            $categoryOptions[$category['category_id']] = Category::displayName($category['name'], $category['name_ar']);
        }

        $cityOptions = [];
        foreach (cities() as $city) {
            $cityOptions[$city] = trans("city.$city");
        }

        return [
            'action'     => $action,
            'submit'     => $submit,
            'cancel'     => $cancel,
            'fields'     => self::FIELDS,
            'rules'      => Validator::clientRules(self::FIELDS),
            'values'     => $values,
            'errors'     => $errors,
            'types'      => $typeOptions,
            'categories' => $categoryOptions,
            'cities'     => $cityOptions,
        ];
    }

    /**
     * A stored post's values for the edit form. Shared with the admin's post
     * page.
     *
     * @param array<string, mixed> $post a row of Post::findForEdit()
     * @return array<string, string>
     */
    public static function storedValues(array $post): array
    {
        $values = [];
        foreach (array_keys(self::FIELDS) as $name) {
            $values[$name] = (string) $post[$name];
        }

        return $values;
    }

    /**
     * The allowed values of the option fields: the fixed lists (D-Q9,
     * D-Q23b). Shared with the admin's post page.
     *
     * @param list<array{category_id: int}> $categories
     * @return array<string, list<int|string>>
     */
    public static function allowedValues(array $categories): array
    {
        return [
            'type'        => Post::TYPES,
            'category_id' => array_column($categories, 'category_id'),
            'location'    => cities(),
        ];
    }

    /**
     * The post, if it is the current company's: 404 for an unknown ID, 403
     * for another company's post (Section 16, Errors).
     *
     * @return array<string, mixed> a row of Post::findForEdit()
     */
    private static function ownedPost(int $id): array
    {
        $post = (new Post())->findForEdit($id) ?? abort(404);

        if ((int) $post['company_id'] !== self::companyId()) {
            abort(403);
        }

        return $post;
    }

    /**
     * The current company's company_id. Every company account has a profile
     * (User::create()), so a missing one is refused rather than guessed. Also
     * used by the other company pages.
     */
    public static function companyId(): int
    {
        return Auth::companyId() ?? abort(403);
    }
}
