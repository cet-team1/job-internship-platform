<?php
/**
 * Browse Jobs / Internships with live search and filters (FR7, S1-BE-9).
 *
 * GET /posts renders the first results on the server; posts.js then asks
 * GET /api/posts/search with the same parameters (Section 16).
 */
final class PostController
{
    /**
     * The query parameters of both routes. Filters are not a form to correct,
     * so a value that fails its check is ignored: no filter instead of an error.
     */
    private const FILTER_FIELDS = [
        'q'        => [],
        'type'     => ['type' => 'option'],
        'category' => ['type' => 'option'],
        'location' => ['type' => 'option'],
    ];

    public function index(): void
    {
        $categories = (new Category())->all();
        $filters = self::filters($categories);
        $result = (new Post())->search(self::modelFilters($filters), $_GET['page'] ?? null);

        $categoryOptions = [];
        foreach ($categories as $category) {
            $categoryOptions[$category['category_id']] = Category::displayName($category['name'], $category['name_ar']);
        }

        View::render('public/posts', [
            'title'      => trans('nav.browse'),
            'scripts'    => ['api', 'posts'],
            'jsStrings'  => ['public.browse.count', 'public.browse.none', 'common.pages', 'common.previous_page', 'common.next_page'],
            'filters'    => $filters,
            'types'      => self::typeOptions(),
            'categories' => $categoryOptions,
            'cities'     => self::cityOptions(),
            'posts'      => self::present($result['items']),
            'pagination' => $result['pagination'],
        ]);
    }

    /**
     * Post details (FR7). A Closed post is shown too, marked Closed and
     * without Apply, to anyone who opens its URL; browse and search hide it
     * (D-Q27, Post details).
     */
    public function show(int $id): void
    {
        $post = (new Post())->findById($id) ?? abort(404);
        $isClosed = (bool) $post['post_closed'];

        // A guest is sent to the login page to apply, once it exists
        // (Unbuilt pages).
        $loginUrl = Auth::user() === null && !$isClosed && Router::isBuilt('/login') ? url('/login') : null;

        // A student who applied sees that, also on a Closed post; otherwise
        // an Open post has Apply (FR8, D-Q17).
        $studentId = Auth::studentId();
        $hasApplied = $studentId !== null && (new Application())->hasApplied($id, $studentId);
        $applyUrl = $studentId !== null && !$hasApplied && !$isClosed ? url("/posts/$id/apply") : null;

        // Save or Unsave (FR10). A Closed post shows Unsave only if the
        // student saved it, and no Save (Save Closed).
        $isSaved = $studentId !== null && (new SavedPost())->isSaved($studentId, $id);
        $save = $studentId !== null && (!$isClosed || $isSaved) ? [
            'saved'       => $isSaved,
            'closed'      => $isClosed,
            'save_path'   => "/api/student/posts/$id/save",
            'unsave_path' => "/api/student/posts/$id/unsave",
        ] : null;

        View::render('public/post', [
            'title'      => $post['title'],
            'scripts'    => $save === null ? [] : ['api', 'save'],
            'jsStrings'  => $save === null ? [] : ['student.saved.save', 'student.saved.unsave'],
            'post'       => [
                'title'        => $post['title'],
                'company_name' => $post['company_name'],
                'description'  => $post['description'],
                'type'         => trans("type.{$post['type']}"),
                'type_value'   => $post['type'],
                'category'     => Category::displayName($post['category_name'], $post['category_name_ar']),
                'location'     => trans("city.{$post['location']}"),
                'deadline'     => formatDate($post['deadline']),
            ],
            'isClosed'   => $isClosed,
            'loginUrl'   => $loginUrl,
            'applyUrl'   => $applyUrl,
            'hasApplied' => $hasApplied,
            'save'       => $save,
        ]);
    }

    /** The live search: the same results as index(), as data (Section 16). */
    public function search(): void
    {
        $filters = self::filters((new Category())->all());
        $result = (new Post())->search(self::modelFilters($filters), $_GET['page'] ?? null);

        // No message: the results are the answer (Fetch failures).
        View::json(true, '', [
            'items'      => self::present($result['items']),
            'pagination' => $result['pagination']->toArray(),
        ]);
    }

    /**
     * The checked query parameters, as the browser's form names them; null
     * for a missing or invalid one.
     *
     * @param list<array{category_id: int}> $categories
     * @return array{q: ?string, type: ?string, category: ?string, location: ?string}
     */
    private static function filters(array $categories): array
    {
        $validator = Validator::check($_GET, self::FILTER_FIELDS, [
            'type'     => Post::TYPES,
            'category' => array_column($categories, 'category_id'),
            'location' => cities(),
        ]);

        $errors = $validator->errors();
        $filters = [];

        foreach ($validator->values() as $name => $value) {
            $filters[$name] = isset($errors[$name]) ? null : $value;
        }

        return $filters;
    }

    /**
     * @param array{q: ?string, type: ?string, category: ?string, location: ?string} $filters
     * @return array{q: ?string, type: ?string, category_id: ?int, location: ?string}
     */
    private static function modelFilters(array $filters): array
    {
        return [
            'q'           => $filters['q'],
            'type'        => $filters['type'],
            'category_id' => $filters['category'] === null ? null : (int) $filters['category'],
            'location'    => $filters['location'],
        ];
    }

    /**
     * The post types for a filter, for Browse and Home's search.
     *
     * @return array<string, string> value => label
     */
    public static function typeOptions(): array
    {
        $options = [];
        foreach (Post::TYPES as $type) {
            $options[$type] = trans("type.$type");
        }

        return $options;
    }

    /**
     * The cities for a filter (D-Q23b), for Browse and Home's search.
     *
     * @return array<string, string> key => name
     */
    public static function cityOptions(): array
    {
        $options = [];
        foreach (cities() as $city) {
            $options[$city] = trans("city.$city");
        }

        return $options;
    }

    /**
     * The posts as the page shows them: translated and formatted once here,
     * for the PHP views (Browse, Home) and for posts.js alike. Plain text; the
     * view escapes it and posts.js inserts it with textContent.
     *
     * @param list<array<string, mixed>> $posts rows of Post::search() or Post::latest()
     * @return list<array<string, string|null>>
     */
    public static function present(array $posts): array
    {
        // The details page (#11) is a link only once it exists (Unbuilt pages).
        $hasDetails = Router::isBuilt('/posts/1');

        return array_map(static fn (array $post): array => [
            'url'          => $hasDetails ? url("/posts/{$post['job_id']}") : null,
            'title'        => $post['title'],
            'company_name' => $post['company_name'],
            'type'         => trans("type.{$post['type']}"),
            // The card's type stripe and icon (Redesign); posts.js copies it too.
            'type_value'   => $post['type'],
            'category'     => Category::displayName($post['category_name'], $post['category_name_ar']),
            'location'     => trans("city.{$post['location']}"),
            'deadline'     => trans('public.browse.deadline', ['date' => formatDate($post['deadline'])]),
        ], $posts);
    }
}
