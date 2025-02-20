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
        '/categorie' => [[['_route' => 'app_categorie_index', '_controller' => 'App\\Controller\\CategorieController::index'], null, ['GET' => 0], null, false, false, null]],
        '/categorie/new' => [[['_route' => 'app_categorie_new', '_controller' => 'App\\Controller\\CategorieController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/dossierMedicale' => [[['_route' => 'app_dossierMedicale', '_controller' => 'App\\Controller\\DossierMedicaleController::index'], null, null, null, false, false, null]],
        '/add_dossierMedicale' => [[['_route' => 'add_dossierMedicale', '_controller' => 'App\\Controller\\DossierMedicaleController::Add'], null, null, null, false, false, null]],
        '/afficher_dossierMedicale' => [[['_route' => 'afficher_dossierMedicale', '_controller' => 'App\\Controller\\DossierMedicaleController::AfficheDossierMedicale'], null, null, null, false, false, null]],
        '/afficher_dossierMedicaleAdmin' => [[['_route' => 'afficher_dossierMedicaleAdmin', '_controller' => 'App\\Controller\\DossierMedicaleController::AfficheDossierMedicaleAdmin'], null, null, null, false, false, null]],
        '/back' => [[['_route' => 'app_back', '_controller' => 'App\\Controller\\FormationController::index'], null, null, null, false, false, null]],
        '/front1' => [[['_route' => 'app_front', '_controller' => 'App\\Controller\\FormationController::indexfronte'], null, null, null, false, false, null]],
        '/ajouterFormation' => [[['_route' => 'app_ajouter_formation', '_controller' => 'App\\Controller\\FormationController::ajouterFormation'], null, null, null, false, false, null]],
        '/listeformations' => [[['_route' => 'app_formation_liste', '_controller' => 'App\\Controller\\FormationController::listeFormations'], null, null, null, false, false, null]],
        '/app_formation_liste_front' => [[['_route' => 'app_formation_liste_front', '_controller' => 'App\\Controller\\FormationController::listeFormationsFront'], null, null, null, false, false, null]],
        '/founder/request-access' => [[['_route' => 'app_founder_request_access', '_controller' => 'App\\Controller\\FounderController::requestAccess'], null, null, null, false, false, null]],
        '/' => [[['_route' => 'app_home', '_controller' => 'App\\Controller\\HomeController::index'], null, null, null, false, false, null]],
        '/inscription/formation' => [[['_route' => 'app_inscription_formation_index', '_controller' => 'App\\Controller\\InscriptionFormationController::index'], null, ['GET' => 0], null, true, false, null]],
        '/inscription/formation/front' => [[['_route' => 'app_inscription_formation_index_front', '_controller' => 'App\\Controller\\InscriptionFormationController::indexFront'], null, ['GET' => 0], null, false, false, null]],
        '/offre' => [[['_route' => 'app_offre', '_controller' => 'App\\Controller\\OffreController::index'], null, null, null, false, false, null]],
        '/offre/ajouter' => [[['_route' => 'app_offre_ajouter', '_controller' => 'App\\Controller\\OffreController::ajouter'], null, null, null, false, false, null]],
        '/offre/liste' => [[['_route' => 'app_offre_liste', '_controller' => 'App\\Controller\\OffreController::liste'], null, null, null, false, false, null]],
        '/fronte' => [[['_route' => 'app_fronte', '_controller' => 'App\\Controller\\OffreController::index2'], null, null, null, false, false, null]],
        '/offres' => [[['_route' => 'app_offres', '_controller' => 'App\\Controller\\OffreController::offres'], null, null, null, false, false, null]],
        '/panier' => [[['_route' => 'app_panier', '_controller' => 'App\\Controller\\OffreController::panier'], null, null, null, false, false, null]],
        '/commande/new' => [[['_route' => 'app_commande_new', '_controller' => 'App\\Controller\\OffreController::commande'], null, null, null, false, false, null]],
        '/offre/listes' => [[['_route' => 'app_offre_listes', '_controller' => 'App\\Controller\\OffreController::listePatient'], null, null, null, false, false, null]],
        '/rapportMedicale' => [[['_route' => 'app_rapportMedicale', '_controller' => 'App\\Controller\\RapportMedicaleController::index'], null, null, null, false, false, null]],
        '/afficher_rapportMedicale' => [[['_route' => 'afficher_rapportMedicale', '_controller' => 'App\\Controller\\RapportMedicaleController::AfficheRapportMedicale'], null, null, null, false, false, null]],
        '/afficher_rapportMedicaleAdmin' => [[['_route' => 'afficher_rapportMedicaleAdmin', '_controller' => 'App\\Controller\\RapportMedicaleController::AfficheRapportMedicaleAdmin'], null, null, null, false, false, null]],
        '/indexx' => [[['_route' => 'app_indexx', '_controller' => 'App\\Controller\\ReclamationController::indexx'], null, null, null, false, false, null]],
        '/reclamation' => [[['_route' => 'app_reclamation', '_controller' => 'App\\Controller\\ReclamationController::index'], null, null, null, false, false, null]],
        '/add_reclamation' => [[['_route' => 'add_reclamation', '_controller' => 'App\\Controller\\ReclamationController::Add'], null, null, null, false, false, null]],
        '/afficher_reclamation' => [[['_route' => 'afficher_reclamation', '_controller' => 'App\\Controller\\ReclamationController::AfficheReclamation'], null, null, null, false, false, null]],
        '/afficher_reclamationFront' => [[['_route' => 'afficher_reclamationFront', '_controller' => 'App\\Controller\\ReclamationController::AfficheReclamationFront'], null, null, null, false, false, null]],
        '/register' => [[['_route' => 'app_register', '_controller' => 'App\\Controller\\RegistrationController::register'], null, null, null, false, false, null]],
        '/profile' => [[['_route' => 'app_profile', '_controller' => 'App\\Controller\\RegistrationController::editProfile'], null, null, null, false, false, null]],
        '/addrdv' => [[['_route' => 'add_rendezVous', '_controller' => 'App\\Controller\\RendezVousController::add'], null, null, null, false, false, null]],
        '/afficher_rendezVous' => [[['_route' => 'afficher_rendezVous', '_controller' => 'App\\Controller\\RendezVousController::AfficheRendezVous'], null, null, null, false, false, null]],
        '/search' => [[['_route' => 'app_search', '_controller' => 'App\\Controller\\RendezVousController::search'], null, null, null, false, false, null]],
        '/reponse' => [[['_route' => 'app_reponse', '_controller' => 'App\\Controller\\ReponseController::index'], null, null, null, false, false, null]],
        '/afficher_reponse' => [[['_route' => 'afficher_reponse', '_controller' => 'App\\Controller\\ReponseController::AfficheReponse'], null, null, null, false, false, null]],
        '/afficher_reponseAdmin' => [[['_route' => 'afficher_reponseAdmin', '_controller' => 'App\\Controller\\ReponseController::AfficheReponseAdmin'], null, null, null, false, false, null]],
        '/reset-password' => [[['_route' => 'app_forgot_password_request', '_controller' => 'App\\Controller\\ResetPasswordController::request'], null, null, null, false, false, null]],
        '/reset-password/check-email' => [[['_route' => 'app_check_email', '_controller' => 'App\\Controller\\ResetPasswordController::checkEmail'], null, null, null, false, false, null]],
        '/login' => [[['_route' => 'app_login', '_controller' => 'App\\Controller\\SecurityController::login'], null, null, null, false, false, null]],
        '/logout' => [[['_route' => 'app_logout', '_controller' => 'App\\Controller\\SecurityController::logout'], null, null, null, false, false, null]],
        '/services' => [[['_route' => 'app_services', '_controller' => 'App\\Controller\\ServicesController::index'], null, null, null, false, false, null]],
        '/add_services' => [[['_route' => 'add_services', '_controller' => 'App\\Controller\\ServicesController::add'], null, null, null, false, false, null]],
        '/allservices' => [[['_route' => 'all_services', '_controller' => 'App\\Controller\\ServicesController::getAllServices'], null, null, null, false, false, null]],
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
                .'|/a(?'
                    .'|d(?'
                        .'|min/users/([^/]++)/(?'
                            .'|edit(*:237)'
                            .'|delete(*:251)'
                        .')'
                        .'|d_(?'
                            .'|rapport/([^/]++)(*:281)'
                            .'|R(?'
                                .'|apportMedicale/([^/]++)(*:316)'
                                .'|eponse/([^/]++)(*:339)'
                            .')'
                        .')'
                    .')'
                    .'|fficher_rapportMedicale1/([^/]++)(*:383)'
                .')'
                .'|/c(?'
                    .'|ategorie/([^/]++)(?'
                        .'|(*:417)'
                        .'|/edit(*:430)'
                        .'|(*:438)'
                    .')'
                    .'|ommande/supprimer/([^/]++)(*:473)'
                .')'
                .'|/s(?'
                    .'|how/([^/]++)(*:499)'
                    .'|upprimerFormation/([^/]++)(*:533)'
                    .'|ponsor/(?'
                        .'|modifier/([^/]++)(*:568)'
                        .'|supprimer/([^/]++)(*:594)'
                    .')'
                    .'|ervice/([^/]++)(*:618)'
                .')'
                .'|/delete(?'
                    .'|_(?'
                        .'|a(?'
                            .'|b/(?'
                                .'|dossier/([^/]++)(*:666)'
                                .'|([^/]++)(?'
                                    .'|(*:685)'
                                    .'|/admin(*:699)'
                                .')'
                            .')'
                            .'|dh/([^/]++)(*:720)'
                        .')'
                        .'|services/([^/]++)(*:746)'
                    .')'
                    .'|rendez/([^/]++)(*:770)'
                .')'
                .'|/update(?'
                    .'|_(?'
                        .'|a(?'
                            .'|b/(?'
                                .'|dossier/([^/]++)(*:818)'
                                .'|([^/]++)(*:834)'
                            .')'
                            .'|dh/([^/]++)(*:854)'
                        .')'
                        .'|services/([^/]++)(*:880)'
                    .')'
                    .'|rendez/([^/]++)(*:904)'
                .')'
                .'|/modifierFormation/([^/]++)(*:940)'
                .'|/founder/reset\\-password/([^/]++)(*:981)'
                .'|/inscription/formation/(?'
                    .'|newFront/([^/]++)(*:1032)'
                    .'|([^/]++)(?'
                        .'|/edit(*:1057)'
                        .'|(*:1066)'
                    .')'
                .')'
                .'|/offre/(?'
                    .'|modifier/([^/]++)(*:1104)'
                    .'|supprimer/([^/]++)(*:1131)'
                    .'|ajouter\\-au\\-panier/([^/]++)(*:1168)'
                .')'
                .'|/panier/(?'
                    .'|supprimer/([^/]++)(*:1207)'
                    .'|diminuer\\-quantite/([^/]++)(*:1243)'
                    .'|augmenter\\-quantite/([^/]++)(*:1280)'
                .')'
                .'|/re(?'
                    .'|clamer/([^/]++)(*:1311)'
                    .'|set\\-password/reset(?:/([^/]++))?(*:1353)'
                .')'
                .'|/verify/email/([^/]++)/([^/]++)(*:1394)'
                .'|/edit/([^/]++)(*:1417)'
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
        237 => [[['_route' => 'app_admin_edit_user', '_controller' => 'App\\Controller\\AdminController::editUser'], ['id'], null, null, false, false, null]],
        251 => [[['_route' => 'app_admin_delete_user', '_controller' => 'App\\Controller\\AdminController::deleteUser'], ['id'], null, null, false, false, null]],
        281 => [[['_route' => 'add_rapport', '_controller' => 'App\\Controller\\DossierMedicaleController::sendMessage'], ['id'], null, null, false, true, null]],
        316 => [[['_route' => 'add_RapportMedicale', '_controller' => 'App\\Controller\\RapportMedicaleController::Add'], ['id'], null, null, false, true, null]],
        339 => [[['_route' => 'add_Reponse', '_controller' => 'App\\Controller\\ReponseController::Add'], ['id'], null, null, false, true, null]],
        383 => [[['_route' => 'afficher_rapportMedicale1', '_controller' => 'App\\Controller\\RapportMedicaleController::AfficheRapportMedicale1'], ['id'], null, null, false, true, null]],
        417 => [[['_route' => 'app_categorie_show', '_controller' => 'App\\Controller\\CategorieController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        430 => [[['_route' => 'app_categorie_edit', '_controller' => 'App\\Controller\\CategorieController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        438 => [[['_route' => 'app_categorie_delete', '_controller' => 'App\\Controller\\CategorieController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        473 => [[['_route' => 'app_commande_supprimer', '_controller' => 'App\\Controller\\OffreController::supprimerCommande'], ['id'], null, null, false, true, null]],
        499 => [[['_route' => 'show_dossier', '_controller' => 'App\\Controller\\DossierMedicaleController::show'], ['id'], null, null, false, true, null]],
        533 => [[['_route' => 'app_formation_supprimer', '_controller' => 'App\\Controller\\FormationController::supprimerFormation'], ['id'], null, null, false, true, null]],
        568 => [[['_route' => 'app_sponsor_modifier', '_controller' => 'App\\Controller\\OffreController::modifierSponsor'], ['id'], null, null, false, true, null]],
        594 => [[['_route' => 'app_sponsor_supprimer', '_controller' => 'App\\Controller\\OffreController::supprimerSponsor'], ['id'], null, null, false, true, null]],
        618 => [[['_route' => 'service_by_id', '_controller' => 'App\\Controller\\ServicesController::getServiceById'], ['id'], null, null, false, true, null]],
        666 => [[['_route' => 'delete_ab_dossier', '_controller' => 'App\\Controller\\DossierMedicaleController::Delete'], ['id'], null, null, false, true, null]],
        685 => [[['_route' => 'delete_ab', '_controller' => 'App\\Controller\\ReclamationController::Delete'], ['id'], null, null, false, true, null]],
        699 => [[['_route' => 'delete_abadmin', '_controller' => 'App\\Controller\\ReclamationController::Deleteadmin'], ['id'], null, null, false, false, null]],
        720 => [[['_route' => 'delete_adh', '_controller' => 'App\\Controller\\ReponseController::Delete'], ['id'], null, null, false, true, null]],
        746 => [[['_route' => 'delete_services', '_controller' => 'App\\Controller\\ServicesController::delete'], ['id'], null, null, false, true, null]],
        770 => [[['_route' => 'deleterendez', '_controller' => 'App\\Controller\\RendezVousController::Delete'], ['id'], null, null, false, true, null]],
        818 => [[['_route' => 'update_ab_dossier', '_controller' => 'App\\Controller\\DossierMedicaleController::update'], ['id'], null, null, false, true, null]],
        834 => [[['_route' => 'update_ab', '_controller' => 'App\\Controller\\ReclamationController::update'], ['id'], null, null, false, true, null]],
        854 => [[['_route' => 'update_adh', '_controller' => 'App\\Controller\\ReponseController::update'], ['id'], null, null, false, true, null]],
        880 => [[['_route' => 'update_services', '_controller' => 'App\\Controller\\ServicesController::update'], ['id'], null, null, false, true, null]],
        904 => [[['_route' => 'updaterendez', '_controller' => 'App\\Controller\\RendezVousController::update'], ['id'], null, null, false, true, null]],
        940 => [[['_route' => 'app_formation_modifier', '_controller' => 'App\\Controller\\FormationController::modifierFormation'], ['id'], null, null, false, true, null]],
        981 => [[['_route' => 'app_founder_reset_password', '_controller' => 'App\\Controller\\FounderController::resetFounderPassword'], ['token'], null, null, false, true, null]],
        1032 => [[['_route' => 'app_inscription_formation_new_front', '_controller' => 'App\\Controller\\InscriptionFormationController::newFront'], ['id'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        1057 => [[['_route' => 'app_inscription_formation_edit', '_controller' => 'App\\Controller\\InscriptionFormationController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        1066 => [[['_route' => 'app_inscription_formation_delete', '_controller' => 'App\\Controller\\InscriptionFormationController::delete'], ['id'], ['POST' => 0, 'DELETE' => 1], null, false, true, null]],
        1104 => [[['_route' => 'app_offre_modifier', '_controller' => 'App\\Controller\\OffreController::modifier'], ['id'], null, null, false, true, null]],
        1131 => [[['_route' => 'app_offre_supprimer', '_controller' => 'App\\Controller\\OffreController::supprimer'], ['id'], null, null, false, true, null]],
        1168 => [[['_route' => 'app_offre_ajouter_panier', '_controller' => 'App\\Controller\\OffreController::ajouterAuPanier'], ['id'], ['POST' => 0], null, false, true, null]],
        1207 => [[['_route' => 'app_panier_supprimer', '_controller' => 'App\\Controller\\OffreController::supprimerDuPanier'], ['id'], ['POST' => 0], null, false, true, null]],
        1243 => [[['_route' => 'app_panier_diminuer_quantite', '_controller' => 'App\\Controller\\OffreController::diminuerQuantite'], ['id'], ['POST' => 0], null, false, true, null]],
        1280 => [[['_route' => 'app_panier_augmenter_quantite', '_controller' => 'App\\Controller\\OffreController::augmenterQuantite'], ['id'], ['POST' => 0], null, false, true, null]],
        1311 => [[['_route' => 'reclamer', '_controller' => 'App\\Controller\\ReclamationController::sendMessage'], ['id'], null, null, false, true, null]],
        1353 => [[['_route' => 'app_reset_password', 'token' => null, '_controller' => 'App\\Controller\\ResetPasswordController::reset'], ['token'], null, null, false, true, null]],
        1394 => [[['_route' => 'app_verify_email', '_controller' => 'App\\Controller\\RegistrationController::verifyUserEmail'], ['id', 'token'], null, null, false, true, null]],
        1417 => [
            [['_route' => 'edit_Reponse', '_controller' => 'App\\Controller\\ReponseController::edit'], ['id'], null, null, false, true, null],
            [null, null, null, null, false, false, 0],
        ],
    ],
    null, // $checkCondition
];
