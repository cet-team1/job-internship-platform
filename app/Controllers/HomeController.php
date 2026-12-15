<?php
/**
 * Home (S1-BE-10, Pages): the band with the search and the links to Browse
 * Jobs / Internships, Register and Login; How it works; the newest Open
 * posts; and a call to register for a guest.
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
        $linkPaths = array_column($links, 0);
        $hasBrowse = in_array('/posts', $linkPaths, true);

        View::render('public/home', [
            'title'       => trans('nav.home'),
            'scripts'     => ['home'],
            // The layout opens the page on the light-blue band (Home hero).
            'band'        => true,
            'links'       => $links,
            // The band's search sends the visitor to Browse with these filters
            // (FR7); without Browse there is no search.
            'search'      => $hasBrowse
                ? ['types' => PostController::typeOptions(), 'cities' => PostController::cityOptions()]
                : null,
            'posts'       => PostController::present((new Post())->latest(self::LATEST_POST_COUNT)),
            'hasBrowse'   => $hasBrowse,
            'hasRegister' => in_array('/register', $linkPaths, true),
            'hasLogin'    => in_array('/login', $linkPaths, true),
        ]);
    }
}
