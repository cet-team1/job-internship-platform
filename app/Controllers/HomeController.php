<?php
/**
 * Home (S1-BE-10, Pages): the band with the search and the link to Browse
 * Jobs / Internships; How it works; the newest Open posts; and a call to
 * register for a guest.
 */
final class HomeController
{
    /** How many of the newest Open posts Home shows (Section 16). */
    private const LATEST_POST_COUNT = 6;

    public function index(): void
    {
        // A page is linked only once it exists (Unbuilt pages), and a logged-in
        // visitor would only be sent back from Register and Login (Guest routes).
        $isGuest = Auth::user() === null;
        $hasBrowse = Router::isBuilt('/posts');

        View::render('public/home', [
            'title'       => trans('nav.home'),
            'scripts'     => ['home'],
            // The layout opens the page on the light-blue band (Home hero).
            'band'        => true,
            // The band's search sends the visitor to Browse with these filters
            // (FR7); without Browse there is no search and no link to it.
            'search'      => $hasBrowse
                ? ['types' => PostController::typeOptions(), 'cities' => PostController::cityOptions()]
                : null,
            'posts'       => PostController::present((new Post())->latest(self::LATEST_POST_COUNT)),
            'hasBrowse'   => $hasBrowse,
            'hasRegister' => $isGuest && Router::isBuilt('/register'),
            'hasLogin'    => $isGuest && Router::isBuilt('/login'),
        ]);
    }
}
