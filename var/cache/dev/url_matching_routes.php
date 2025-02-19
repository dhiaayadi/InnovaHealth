<?php

/**
 * This file has been auto-generated
 * by the Symfony Routing Component.
 */

return [
    false, // $matchHost
    [ // $staticRoutes
        '/_profiler' => [[['_route' => '_profiler_home', '_controller' => 'web_profiler.controller.profiler::homeAction'], null, null, null, true, false, null]],
        '/_profiler/search' => [[['_route' => '_profiler_search', '_controller' => 'web_profiler.controller.profiler::searchAction'], null, null, null, false, false, null]],
        '/_profiler/search_bar' => [[['_route' => '_profiler_search_bar', '_controller' => 'web_profiler.controller.profiler::searchBarAction'], null, null, null, false, false, null]],
        '/_profiler/phpinfo' => [[['_route' => '_profiler_phpinfo', '_controller' => 'web_profiler.controller.profiler::phpinfoAction'], null, null, null, false, false, null]],
        '/_profiler/xdebug' => [[['_route' => '_profiler_xdebug', '_controller' => 'web_profiler.controller.profiler::xdebugAction'], null, null, null, false, false, null]],
        '/_profiler/open' => [[['_route' => '_profiler_open_file', '_controller' => 'web_profiler.controller.profiler::openAction'], null, null, null, false, false, null]],
        '/admin/login' => [[['_route' => 'app_admin_login', '_controller' => 'App\\Controller\\AdminController::login'], null, null, null, false, false, null]],
        '/admin/logout' => [[['_route' => 'app_admin_logout', '_controller' => 'App\\Controller\\AdminController::logout'], null, null, null, false, false, null]],
        '/admin/dashboard' => [[['_route' => 'app_admin_dashboard', '_controller' => 'App\\Controller\\AdminController::dashboard'], null, null, null, false, false, null]],
        '/admin/add-user' => [[['_route' => 'app_admin_add_user', '_controller' => 'App\\Controller\\AdminController::addUser'], null, null, null, false, false, null]],
        '/admin/users' => [[['_route' => 'app_admin_users', '_controller' => 'App\\Controller\\AdminController::listUsers'], null, null, null, false, false, null]],
        '/founder/request-access' => [[['_route' => 'app_founder_request_access', '_controller' => 'App\\Controller\\FounderController::requestAccess'], null, null, null, false, false, null]],
        '/front' => [[['_route' => 'app_front', '_controller' => 'App\\Controller\\FrontOffreController::index'], null, null, null, false, false, null]],
        '/offre' => [[['_route' => 'app_offre', '_controller' => 'App\\Controller\\OffreController::index'], null, null, null, false, false, null]],
        '/offre/ajouter' => [[['_route' => 'app_offre_ajouter', '_controller' => 'App\\Controller\\OffreController::ajouter'], null, null, null, false, false, null]],
        '/offre/liste' => [[['_route' => 'app_offre_liste', '_controller' => 'App\\Controller\\OffreController::liste'], null, null, null, false, false, null]],
        '/fronte' => [[['_route' => 'app_fronte', '_controller' => 'App\\Controller\\OffreController::index2'], null, null, null, false, false, null]],
        '/offres' => [[['_route' => 'app_offres', '_controller' => 'App\\Controller\\OffreController::offres'], null, null, null, false, false, null]],
        '/panier' => [[['_route' => 'app_panier', '_controller' => 'App\\Controller\\OffreController::panier'], null, null, null, false, false, null]],
        '/register' => [[['_route' => 'app_register', '_controller' => 'App\\Controller\\RegistrationController::register'], null, null, null, false, false, null]],
        '/profile' => [[['_route' => 'app_profile', '_controller' => 'App\\Controller\\RegistrationController::editProfile'], null, null, null, false, false, null]],
        '/reset-password' => [[['_route' => 'app_forgot_password_request', '_controller' => 'App\\Controller\\ResetPasswordController::request'], null, null, null, false, false, null]],
        '/reset-password/check-email' => [[['_route' => 'app_check_email', '_controller' => 'App\\Controller\\ResetPasswordController::checkEmail'], null, null, null, false, false, null]],
        '/login' => [[['_route' => 'app_login', '_controller' => 'App\\Controller\\SecurityController::login'], null, null, null, false, false, null]],
        '/logout' => [[['_route' => 'app_logout', '_controller' => 'App\\Controller\\SecurityController::logout'], null, null, null, false, false, null]],
        '/index' => [[['_route' => 'app_index', '_controller' => 'App\\Controller\\UtilisateurController::index'], null, null, null, false, false, null]],
    ],
    [ // $regexpList
        0 => '{^(?'
                .'|/_(?'
                    .'|error/(\\d+)(?:\\.([^/]++))?(*:38)'
                    .'|wdt/([^/]++)(*:57)'
                    .'|profiler/(?'
                        .'|font/([^/\\.]++)\\.woff2(*:98)'
                        .'|([^/]++)(?'
                            .'|/(?'
                                .'|search/results(*:134)'
                                .'|router(*:148)'
                                .'|exception(?'
                                    .'|(*:168)'
                                    .'|\\.css(*:181)'
                                .')'
                            .')'
                            .'|(*:191)'
                        .')'
                    .')'
                .')'
                .'|/admin/users/([^/]++)/(?'
                    .'|edit(*:231)'
                    .'|delete(*:245)'
                .')'
                .'|/founder/reset\\-password/([^/]++)(*:287)'
                .'|/offre/(?'
                    .'|modifier/([^/]++)(*:322)'
                    .'|supprimer/([^/]++)(*:348)'
                    .'|ajouter\\-au\\-panier/([^/]++)(*:384)'
                .')'
                .'|/sponsor/(?'
                    .'|modifier/([^/]++)(*:422)'
                    .'|supprimer/([^/]++)(*:448)'
                .')'
                .'|/panier/(?'
                    .'|supprimer/([^/]++)(*:486)'
                    .'|diminuer\\-quantite/([^/]++)(*:521)'
                    .'|augmenter\\-quantite/([^/]++)(*:557)'
                .')'
                .'|/verify/email/([^/]++)/([^/]++)(*:597)'
                .'|/reset\\-password/reset(?:/([^/]++))?(*:641)'
            .')/?$}sDu',
    ],
    [ // $dynamicRoutes
        38 => [[['_route' => '_preview_error', '_controller' => 'error_controller::preview', '_format' => 'html'], ['code', '_format'], null, null, false, true, null]],
        57 => [[['_route' => '_wdt', '_controller' => 'web_profiler.controller.profiler::toolbarAction'], ['token'], null, null, false, true, null]],
        98 => [[['_route' => '_profiler_font', '_controller' => 'web_profiler.controller.profiler::fontAction'], ['fontName'], null, null, false, false, null]],
        134 => [[['_route' => '_profiler_search_results', '_controller' => 'web_profiler.controller.profiler::searchResultsAction'], ['token'], null, null, false, false, null]],
        148 => [[['_route' => '_profiler_router', '_controller' => 'web_profiler.controller.router::panelAction'], ['token'], null, null, false, false, null]],
        168 => [[['_route' => '_profiler_exception', '_controller' => 'web_profiler.controller.exception_panel::body'], ['token'], null, null, false, false, null]],
        181 => [[['_route' => '_profiler_exception_css', '_controller' => 'web_profiler.controller.exception_panel::stylesheet'], ['token'], null, null, false, false, null]],
        191 => [[['_route' => '_profiler', '_controller' => 'web_profiler.controller.profiler::panelAction'], ['token'], null, null, false, true, null]],
        231 => [[['_route' => 'app_admin_edit_user', '_controller' => 'App\\Controller\\AdminController::editUser'], ['id'], null, null, false, false, null]],
        245 => [[['_route' => 'app_admin_delete_user', '_controller' => 'App\\Controller\\AdminController::deleteUser'], ['id'], null, null, false, false, null]],
        287 => [[['_route' => 'app_founder_reset_password', '_controller' => 'App\\Controller\\FounderController::resetFounderPassword'], ['token'], null, null, false, true, null]],
        322 => [[['_route' => 'app_offre_modifier', '_controller' => 'App\\Controller\\OffreController::modifier'], ['id'], null, null, false, true, null]],
        348 => [[['_route' => 'app_offre_supprimer', '_controller' => 'App\\Controller\\OffreController::supprimer'], ['id'], null, null, false, true, null]],
        384 => [[['_route' => 'app_offre_ajouter_panier', '_controller' => 'App\\Controller\\OffreController::ajouterAuPanier'], ['id'], ['POST' => 0], null, false, true, null]],
        422 => [[['_route' => 'app_sponsor_modifier', '_controller' => 'App\\Controller\\OffreController::modifierSponsor'], ['id'], null, null, false, true, null]],
        448 => [[['_route' => 'app_sponsor_supprimer', '_controller' => 'App\\Controller\\OffreController::supprimerSponsor'], ['id'], null, null, false, true, null]],
        486 => [[['_route' => 'app_panier_supprimer', '_controller' => 'App\\Controller\\OffreController::supprimerDuPanier'], ['id'], ['POST' => 0], null, false, true, null]],
        521 => [[['_route' => 'app_panier_diminuer_quantite', '_controller' => 'App\\Controller\\OffreController::diminuerQuantite'], ['id'], ['POST' => 0], null, false, true, null]],
        557 => [[['_route' => 'app_panier_augmenter_quantite', '_controller' => 'App\\Controller\\OffreController::augmenterQuantite'], ['id'], ['POST' => 0], null, false, true, null]],
        597 => [[['_route' => 'app_verify_email', '_controller' => 'App\\Controller\\RegistrationController::verifyUserEmail'], ['id', 'token'], null, null, false, true, null]],
        641 => [
            [['_route' => 'app_reset_password', 'token' => null, '_controller' => 'App\\Controller\\ResetPasswordController::reset'], ['token'], null, null, false, true, null],
            [null, null, null, null, false, false, 0],
        ],
    ],
    null, // $checkCondition
];
