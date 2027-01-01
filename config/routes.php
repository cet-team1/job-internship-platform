<?php
/**
 * The route table (Section 16): method, URL, Controller@method and who may
 * call it. The router checks the access of every route; controllers still
 * check ownership (Section 9.6).
 *
 * {id} is a database ID and is passed to the method as an int. A route whose
 * controller is not built yet is a 404.
 */

return [
    // Public and shared
    ['GET',  '/',                               'HomeController@index',                Auth::ALL],
    ['GET',  '/posts',                          'PostController@index',                Auth::ALL],
    ['GET',  '/posts/{id}',                     'PostController@show',                 Auth::ALL],
    ['GET',  '/api/posts/search',               'PostController@search',               Auth::ALL],
    ['GET',  '/posts/{id}/apply',               'ApplicationController@create',        User::ROLE_STUDENT],
    ['POST', '/posts/{id}/apply',               'ApplicationController@store',         User::ROLE_STUDENT],
    ['GET',  '/register',                       'AuthController@register',             Auth::GUEST],
    ['GET',  '/register/student',               'AuthController@registerStudentForm',  Auth::GUEST],
    ['POST', '/register/student',               'AuthController@registerStudent',      Auth::GUEST],
    ['GET',  '/register/company',               'AuthController@registerCompanyForm',  Auth::GUEST],
    ['POST', '/register/company',               'AuthController@registerCompany',      Auth::GUEST],
    ['GET',  '/login',                          'AuthController@loginForm',            Auth::GUEST],
    ['POST', '/login',                          'AuthController@login',                Auth::GUEST],
    ['POST', '/logout',                         'AuthController@logout',               Auth::LOGGED_IN],
    ['GET',  '/forgot-password',                'PasswordRecoveryController@requestForm',     Auth::GUEST],
    ['POST', '/forgot-password',                'PasswordRecoveryController@request',         Auth::GUEST],
    // The link of the recovery email: it also works while someone is logged in.
    ['GET',  '/new-password',                   'PasswordRecoveryController@newPasswordForm', Auth::ALL],
    ['POST', '/new-password',                   'PasswordRecoveryController@saveNewPassword', Auth::ALL],
    ['POST', '/language',                       'LanguageController@switch',           Auth::ALL],
    // Who may download which CV (D-Q16) is checked in the controller.
    ['GET',  '/cvs/{id}',                       'CvController@download',               Auth::LOGGED_IN],
    ['POST', '/api/applications/{id}/status',   'ApplicationController@updateStatus',  [User::ROLE_COMPANY, User::ROLE_ADMIN]],

    // Student
    ['GET',  '/student',                        'StudentController@dashboard',         User::ROLE_STUDENT],
    ['GET',  '/student/profile',                'StudentController@profile',           User::ROLE_STUDENT],
    ['POST', '/student/profile',                'StudentController@updateProfile',     User::ROLE_STUDENT],
    ['POST', '/student/cvs/upload',             'CvController@upload',                 User::ROLE_STUDENT],
    ['POST', '/student/cvs/{id}/default',       'CvController@setDefault',             User::ROLE_STUDENT],
    ['POST', '/student/cvs/{id}/delete',        'CvController@delete',                 User::ROLE_STUDENT],
    ['GET',  '/student/saved',                  'SavedPostController@index',           User::ROLE_STUDENT],
    ['POST', '/api/student/posts/{id}/save',    'SavedPostController@save',            User::ROLE_STUDENT],
    ['POST', '/api/student/posts/{id}/unsave',  'SavedPostController@unsave',          User::ROLE_STUDENT],
    ['GET',  '/student/applications',           'StudentController@applications',      User::ROLE_STUDENT],
    ['GET',  '/student/applications/{id}',      'StudentController@application',       User::ROLE_STUDENT],

    // Company
    ['GET',  '/company',                        'CompanyController@dashboard',         User::ROLE_COMPANY],
    ['GET',  '/company/profile',                'CompanyController@profile',           User::ROLE_COMPANY],
    ['POST', '/company/profile',                'CompanyController@updateProfile',     User::ROLE_COMPANY],
    ['GET',  '/company/posts',                  'CompanyPostController@index',         User::ROLE_COMPANY],
    ['GET',  '/company/posts/create',           'CompanyPostController@create',        User::ROLE_COMPANY],
    ['POST', '/company/posts/create',           'CompanyPostController@store',         User::ROLE_COMPANY],
    ['GET',  '/company/posts/{id}/edit',        'CompanyPostController@edit',          User::ROLE_COMPANY],
    ['POST', '/company/posts/{id}/edit',        'CompanyPostController@update',        User::ROLE_COMPANY],
    ['POST', '/company/posts/{id}/close',       'CompanyPostController@close',         User::ROLE_COMPANY],
    ['POST', '/company/posts/{id}/delete',      'CompanyPostController@delete',        User::ROLE_COMPANY],
    ['GET',  '/company/applicants',             'ApplicantController@index',           User::ROLE_COMPANY],
    ['GET',  '/company/applicants/{id}',        'ApplicantController@show',            User::ROLE_COMPANY],

    // Admin
    ['GET',  '/admin',                          'AdminController@dashboard',           User::ROLE_ADMIN],
    ['GET',  '/admin/users',                    'AdminUserController@index',           User::ROLE_ADMIN],
    ['GET',  '/admin/users/create',             'AdminUserController@create',          User::ROLE_ADMIN],
    ['POST', '/admin/users/create',             'AdminUserController@store',           User::ROLE_ADMIN],
    ['GET',  '/admin/users/{id}',               'AdminUserController@show',            User::ROLE_ADMIN],
    ['POST', '/admin/users/{id}',               'AdminUserController@update',          User::ROLE_ADMIN],
    ['POST', '/admin/users/{id}/suspend',       'AdminUserController@suspend',         User::ROLE_ADMIN],
    ['POST', '/admin/users/{id}/activate',      'AdminUserController@activate',        User::ROLE_ADMIN],
    ['POST', '/admin/users/{id}/delete',        'AdminUserController@delete',          User::ROLE_ADMIN],
    ['GET',  '/admin/companies',                'AdminCompanyController@index',        User::ROLE_ADMIN],
    ['GET',  '/admin/companies/{id}',           'AdminCompanyController@show',         User::ROLE_ADMIN],
    ['POST', '/admin/companies/{id}',           'AdminCompanyController@update',       User::ROLE_ADMIN],
    ['GET',  '/admin/posts',                    'AdminPostController@index',           User::ROLE_ADMIN],
    ['GET',  '/admin/posts/{id}',               'AdminPostController@show',            User::ROLE_ADMIN],
    ['POST', '/admin/posts/{id}',               'AdminPostController@update',          User::ROLE_ADMIN],
    ['POST', '/admin/posts/{id}/close',         'AdminPostController@close',           User::ROLE_ADMIN],
    ['POST', '/admin/posts/{id}/reopen',        'AdminPostController@reopen',          User::ROLE_ADMIN],
    ['POST', '/admin/posts/{id}/delete',        'AdminPostController@delete',          User::ROLE_ADMIN],
    ['GET',  '/admin/applications',             'AdminApplicationController@index',    User::ROLE_ADMIN],
    ['GET',  '/admin/applications/{id}',        'AdminApplicationController@show',     User::ROLE_ADMIN],
    ['POST', '/admin/applications/{id}/delete', 'AdminApplicationController@delete',   User::ROLE_ADMIN],
];
