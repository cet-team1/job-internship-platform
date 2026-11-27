<?php
/**
 * Admin Dashboard (FR12, S1-BE-6, Admin dashboard): counts of users, posts
 * and applications, and links to the admin's management pages. Counts and
 * links only (Pages).
 *
 * The router has already checked the role (Role checks).
 */
final class AdminController
{
    public function dashboard(): void
    {
        $users = (new User())->countAll();
        $posts = (new Post())->countAll();
        $applications = (new Application())->countByStatus();

        // A link is shown only once its page exists (Unbuilt pages).
        $links = array_values(array_filter([
            ['/admin/users', 'nav.manage_users'],
            ['/admin/companies', 'nav.manage_companies'],
            ['/admin/posts', 'nav.manage_posts'],
            ['/admin/applications', 'nav.manage_applications'],
        ], static fn (array $link): bool => Router::isBuilt($link[0])));

        // Each total is the sum of its own tiles, so it always matches them.
        // Suspended accounts are already counted in their role.
        $users['all'] = $users[User::ROLE_STUDENT] + $users[User::ROLE_COMPANY] + $users[User::ROLE_ADMIN];
        $posts['all'] = $posts['open'] + $posts['closed'];

        View::render('admin/dashboard', [
            'title'            => trans('nav.admin_dashboard'),
            'users'            => $users,
            'posts'            => $posts,
            'applications'     => $applications,
            'applicationTotal' => array_sum($applications),
            'links'            => $links,
        ]);
    }
}
