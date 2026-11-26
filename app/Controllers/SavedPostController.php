<?php
/**
 * Saved Jobs (FR10): the student saves and unsaves posts through Fetch
 * (save.js) and sees them on the Saved Jobs page.
 *
 * The router has already checked the role and the CSRF token of every POST.
 * The student ID comes from the session, so a student only ever reads and
 * changes their own saved posts (Section 9.6).
 */
final class SavedPostController
{
    public function index(): void
    {
        $result = (new SavedPost())->paginateForStudent(StudentController::studentId(), $_GET['page'] ?? null);
        $cards = PostController::present($result['items']);

        foreach ($result['items'] as $index => $item) {
            $cards[$index] += [
                'closed'      => (bool) $item['post_closed'],
                'saved_on'    => trans('student.saved.saved_on', ['date' => formatDate($item['saved_at'])]),
                'unsave_path' => "/api/student/posts/{$item['job_id']}/unsave",
            ];
        }

        View::render('student/saved', [
            'title'      => trans('nav.saved_jobs'),
            'scripts'    => ['api', 'save'],
            'jsStrings'  => ['student.saved.count', 'student.saved.none'],
            'posts'      => $cards,
            'pagination' => $result['pagination'],
        ]);
    }

    /** A Closed or Expired post, or one of a Suspended company, can't be saved (Save Closed). */
    public function save(int $id): void
    {
        $post = (new Post())->findById($id) ?? abort(404);

        // data tells save.js that the server refused, so the Save button goes.
        if ($post['post_closed']) {
            View::json(false, trans('student.saved.closed'), ['saved' => false], status: 422);
        }

        (new SavedPost())->save(StudentController::studentId(), $id);
        View::json(true, trans('student.saved.saved'), ['saved' => true]);
    }

    /** Unsave always works, also on a Closed post (Save Closed). */
    public function unsave(int $id): void
    {
        (new Post())->findById($id) ?? abort(404);

        (new SavedPost())->unsave(StudentController::studentId(), $id);
        View::json(true, trans('student.saved.removed'), ['saved' => false]);
    }
}
