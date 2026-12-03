<?php
/**
 * Home (S1-BE-10, Pages): a short intro, the newest Open posts and links to
 * Browse Jobs / Internships, plus Register and Login for a guest.
 */
final class HomeController
{
    /** How many of the newest Open posts Home shows (Section 16). */
    private const LATEST_POST_COUNT = 6;

    public function index(): void
    {
        $links = [['/posts', 'nav.browse', 'button-primary']];

        // A logged-in visitor would only be sent back from these (Guest
        // routes); each one is shown once its page exists (Unbuilt pages).
        if (Auth::user() === null) {
            $links[] = ['/register', 'nav.register', 'button-secondary'];
            $links[] = ['/login', 'nav.login', 'button-secondary'];
        }

        $links = array_filter($links, static fn (array $link): bool => Router::isBuilt($link[0]));

        View::render('public/home', [
            'title' => trans('nav.home'),
            // The layout opens the page on the blue band (Home band).
            'band'  => true,
            'links' => $links,
            'posts' => PostController::present((new Post())->latest(self::LATEST_POST_COUNT)),
        ]);
    }
}
