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
        '/admin/users/ajax' => [[['_route' => 'app_get_users_ajax', '_controller' => 'App\\Controller\\AdminController::getUsersAjax'], null, null, null, false, false, null]],
        '/admin/add-user' => [[['_route' => 'app_admin_add_user', '_controller' => 'App\\Controller\\AdminController::addUser'], null, null, null, false, false, null]],
        '/admin/users' => [[['_route' => 'app_admin_users', '_controller' => 'App\\Controller\\AdminController::listUsers'], null, null, null, false, false, null]],
        '/categorie' => [[['_route' => 'app_categorie_index', '_controller' => 'App\\Controller\\CategorieController::index'], null, ['GET' => 0], null, false, false, null]],
        '/categorie/new' => [[['_route' => 'app_categorie_new', '_controller' => 'App\\Controller\\CategorieController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/depot/search' => [[['_route' => 'api_search', '_controller' => 'App\\Controller\\DossierMedicaleController::search'], null, ['GET' => 0], null, false, false, null]],
        '/dossierMedicale' => [[['_route' => 'app_dossierMedicale', '_controller' => 'App\\Controller\\DossierMedicaleController::index'], null, null, null, false, false, null]],
        '/add_dossierMedicale' => [[['_route' => 'add_dossierMedicale', '_controller' => 'App\\Controller\\DossierMedicaleController::add'], null, null, null, false, false, null]],
        '/afficher_dossierMedicale' => [[['_route' => 'afficher_dossierMedicale', '_controller' => 'App\\Controller\\DossierMedicaleController::afficheDossierMedicale'], null, null, null, false, false, null]],
        '/afficher_dossierMedicaleAdmin' => [[['_route' => 'afficher_dossierMedicaleAdmin', '_controller' => 'App\\Controller\\DossierMedicaleController::afficheDossierMedicaleAdmin'], null, null, null, false, false, null]],
        '/connect/facebook' => [[['_route' => 'connect_facebook_start', '_controller' => 'App\\Controller\\FacebookController::connectAction'], null, null, null, false, false, null]],
        '/connect/facebook/check' => [[['_route' => 'connect_facebook_check', '_controller' => 'App\\Controller\\FacebookController::connectCheckAction'], null, null, null, false, false, null]],
        '/back' => [[['_route' => 'app_back', '_controller' => 'App\\Controller\\FormationController::index'], null, null, null, false, false, null]],
        '/app_front' => [[['_route' => 'app_front', '_controller' => 'App\\Controller\\FormationController::indexfronte'], null, null, null, false, false, null]],
        '/ajouterFormation' => [[['_route' => 'app_ajouter_formation', '_controller' => 'App\\Controller\\FormationController::ajouterFormation'], null, null, null, false, false, null]],
        '/listeformations' => [[['_route' => 'app_formation_liste', '_controller' => 'App\\Controller\\FormationController::listeFormations'], null, null, null, false, false, null]],
        '/app_formation_liste_front' => [[['_route' => 'app_formation_liste_front', '_controller' => 'App\\Controller\\FormationController::listeFormationsFront'], null, null, null, false, false, null]],
        '/search_formations' => [[['_route' => 'search_formations', '_controller' => 'App\\Controller\\FormationController::searchFormations'], null, ['GET' => 0], null, false, false, null]],
        '/founder/request-access' => [[['_route' => 'app_founder_request_access', '_controller' => 'App\\Controller\\FounderController::requestAccess'], null, null, null, false, false, null]],
        '/' => [[['_route' => 'app_home', '_controller' => 'App\\Controller\\HomeController::index'], null, null, null, false, false, null]],
        '/send-test-email' => [[['_route' => 'send_test_email', '_controller' => 'App\\Controller\\HomeController::sendEmail'], null, null, null, false, false, null]],
        '/inscription/formation' => [[['_route' => 'app_inscription_formation_index', '_controller' => 'App\\Controller\\InscriptionFormationController::index'], null, ['GET' => 0], null, true, false, null]],
        '/inscription/formation/front' => [[['_route' => 'app_inscription_formation_index_front', '_controller' => 'App\\Controller\\InscriptionFormationController::indexFront'], null, ['GET' => 0], null, false, false, null]],
        '/offre' => [[['_route' => 'app_offre', '_controller' => 'App\\Controller\\OffreController::index'], null, null, null, false, false, null]],
        '/offre/ajouter' => [[['_route' => 'app_offre_ajouter', '_controller' => 'App\\Controller\\OffreController::ajouter'], null, null, null, false, false, null]],
        '/offre/liste' => [[['_route' => 'app_offre_liste', '_controller' => 'App\\Controller\\OffreController::liste'], null, null, null, false, false, null]],
        '/fronte' => [[['_route' => 'app_fronte', '_controller' => 'App\\Controller\\OffreController::index2'], null, null, null, false, false, null]],
        '/offres' => [[['_route' => 'app_offres', '_controller' => 'App\\Controller\\OffreController::offres'], null, null, null, false, false, null]],
        '/panier' => [[['_route' => 'app_panier', '_controller' => 'App\\Controller\\OffreController::panier'], null, null, null, false, false, null]],
        '/commande/new' => [[['_route' => 'app_commande_new', '_controller' => 'App\\Controller\\OffreController::new'], null, null, null, false, false, null]],
        '/offre/listes' => [[['_route' => 'app_offre_listes', '_controller' => 'App\\Controller\\OffreController::listePatient'], null, null, null, false, false, null]],
        '/statistique' => [[['_route' => 'app_offre_statistiques', '_controller' => 'App\\Controller\\OffreController::statistique'], null, null, null, false, false, null]],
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
        '/cal' => [[['_route' => 'cal', '_controller' => 'App\\Controller\\RendezVousController::cal'], null, null, null, false, false, null]],
        '/addrdv' => [[['_route' => 'add_rendezVous', '_controller' => 'App\\Controller\\RendezVousController::add'], null, null, null, false, false, null]],
        '/afficher_rendezVous' => [[['_route' => 'afficher_rendezVous', '_controller' => 'App\\Controller\\RendezVousController::AfficheRendezVous'], null, null, null, false, false, null]],
        '/afficherr_rendezVous' => [[['_route' => 'afficherr_rendezVous', '_controller' => 'App\\Controller\\RendezVousController::AfficheBRendezVous'], null, null, null, false, false, null]],
        '/search' => [[['_route' => 'app_search', '_controller' => 'App\\Controller\\RendezVousController::search'], null, null, null, false, false, null]],
        '/rendezvous/events' => [[['_route' => 'rendezvous_events', '_controller' => 'App\\Controller\\RendezVousController::getEvents'], null, ['GET' => 0], null, false, false, null]],
        '/rendezvous/update' => [[['_route' => 'rendezvous_update', '_controller' => 'App\\Controller\\RendezVousController::updateCalendar'], null, ['POST' => 0], null, false, false, null]],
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
        '/pourcentageservices' => [[['_route' => 'pourcentageservices', '_controller' => 'App\\Controller\\ServicesController::pourcentagSservices'], null, null, null, false, false, null]],
        '/statistiques/bundle' => [[['_route' => 'statistiques_bundle', '_controller' => 'App\\Controller\\StatisticController::statistiquesbundle'], null, null, null, false, false, null]],
        '/statistics' => [[['_route' => 'statistics', '_controller' => 'App\\Controller\\StatisticsController::statistics'], null, null, null, false, false, null]],
        '/index' => [[['_route' => 'app_index', '_controller' => 'App\\Controller\\UtilisateurController::index'], null, null, null, false, false, null]],
        '/dashboard' => [[['_route' => 'app_admin', '_controller' => 'App\\Controller\\aadminController::index'], null, null, null, false, false, null]],
        '/statistiques/bundles' => [[['_route' => 'statistiques_bundles', '_controller' => 'App\\Controller\\StatisticController::statistiquesbundle'], null, null, null, false, false, null]],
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
                            .'|toggle\\-(?'
                                .'|a(?'
                                    .'|ctivate(*:255)'
                                    .'|pprove(*:269)'
                                .')'
                                .'|block(*:283)'
                            .')'
                            .'|edit(*:296)'
                            .'|delete(*:310)'
                        .')'
                        .'|d_(?'
                            .'|rapport/([^/]++)(*:340)'
                            .'|R(?'
                                .'|apportMedicale/([^/]++)(*:375)'
                                .'|eponse/([^/]++)(*:398)'
                            .')'
                        .')'
                    .')'
                    .'|fficher_rapportMedicale1/([^/]++)(*:442)'
                .')'
                .'|/c(?'
                    .'|ategorie/([^/]++)(?'
                        .'|/edit(*:481)'
                        .'|(*:489)'
                    .')'
                    .'|ommande/supprimer/([^/]++)(*:524)'
                .')'
                .'|/i(?'
                    .'|mprimer/([^/]++)(*:554)'
                    .'|nscription/formation/(?'
                        .'|newFront/([^/]++)(*:603)'
                        .'|([^/]++)(?'
                            .'|/edit(*:627)'
                            .'|(*:635)'
                        .')'
                    .')'
                .')'
                .'|/s(?'
                    .'|how/([^/]++)(*:663)'
                    .'|upprimerFormation/([^/]++)(*:697)'
                    .'|ponsor/(?'
                        .'|modifier/([^/]++)(*:732)'
                        .'|supprimer/([^/]++)(*:758)'
                    .')'
                    .'|erviceet/([^/]++)(*:784)'
                .')'
                .'|/delete(?'
                    .'|_(?'
                        .'|a(?'
                            .'|b/(?'
                                .'|dossier/([^/]++)(*:832)'
                                .'|([^/]++)(?'
                                    .'|(*:851)'
                                    .'|/admin(*:865)'
                                .')'
                            .')'
                            .'|dh/([^/]++)(*:886)'
                        .')'
                        .'|services/([^/]++)(*:912)'
                    .')'
                    .'|rendez/([^/]++)(*:936)'
                .')'
                .'|/update(?'
                    .'|_(?'
                        .'|a(?'
                            .'|b/(?'
                                .'|dossier/([^/]++)(*:984)'
                                .'|([^/]++)(*:1000)'
                            .')'
                            .'|dh/([^/]++)(*:1021)'
                        .')'
                        .'|services/([^/]++)(*:1048)'
                    .')'
                    .'|rendez/([^/]++)(*:1073)'
                .')'
                .'|/modifierFormation/([^/]++)(*:1110)'
                .'|/founder/reset\\-password/([^/]++)(*:1152)'
                .'|/offre/(?'
                    .'|modifier/([^/]++)(*:1188)'
                    .'|supprimer/([^/]++)(*:1215)'
                    .'|ajouter\\-au\\-panier/([^/]++)(*:1252)'
                .')'
                .'|/panier/(?'
                    .'|supprimer/([^/]++)(*:1291)'
                    .'|diminuer\\-quantite/([^/]++)(*:1327)'
                    .'|augmenter\\-quantite/([^/]++)(*:1364)'
                .')'
                .'|/re(?'
                    .'|clamer/([^/]++)(*:1395)'
                    .'|set\\-password/reset(?:/([^/]++))?(*:1437)'
                .')'
                .'|/edit/([^/]++)(*:1461)'
                .'|/verify/email/([^/]++)/([^/]++)(*:1501)'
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
        255 => [[['_route' => 'app_admin_toggle_activate', '_controller' => 'App\\Controller\\AdminController::toggleActivate'], ['id'], null, null, false, false, null]],
        269 => [[['_route' => 'app_admin_toggle_approve', '_controller' => 'App\\Controller\\AdminController::toggleApprove'], ['id'], null, null, false, false, null]],
        283 => [[['_route' => 'app_admin_toggle_block', '_controller' => 'App\\Controller\\AdminController::toggleBlock'], ['id'], null, null, false, false, null]],
        296 => [[['_route' => 'app_admin_edit_user', '_controller' => 'App\\Controller\\AdminController::editUser'], ['id'], null, null, false, false, null]],
        310 => [[['_route' => 'app_admin_delete_user', '_controller' => 'App\\Controller\\AdminController::deleteUser'], ['id'], null, null, false, false, null]],
        340 => [[['_route' => 'add_rapport', '_controller' => 'App\\Controller\\DossierMedicaleController::sendMessage'], ['id'], null, null, false, true, null]],
        375 => [[['_route' => 'add_RapportMedicale', '_controller' => 'App\\Controller\\RapportMedicaleController::Add'], ['id'], null, null, false, true, null]],
        398 => [[['_route' => 'add_Reponse', '_controller' => 'App\\Controller\\ReponseController::Add'], ['id'], null, null, false, true, null]],
        442 => [[['_route' => 'afficher_rapportMedicale1', '_controller' => 'App\\Controller\\RapportMedicaleController::AfficheRapportMedicale1'], ['id'], null, null, false, true, null]],
        481 => [[['_route' => 'app_categorie_edit', '_controller' => 'App\\Controller\\CategorieController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        489 => [[['_route' => 'app_categorie_delete', '_controller' => 'App\\Controller\\CategorieController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        524 => [[['_route' => 'app_commande_supprimer', '_controller' => 'App\\Controller\\OffreController::supprimerCommande'], ['id'], null, null, false, true, null]],
        554 => [[['_route' => 'imprimer_dossier', '_controller' => 'App\\Controller\\DossierMedicaleController::imprimer'], ['id'], null, null, false, true, null]],
        603 => [[['_route' => 'app_inscription_formation_new_front', '_controller' => 'App\\Controller\\InscriptionFormationController::newFront'], ['id'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        627 => [[['_route' => 'app_inscription_formation_edit', '_controller' => 'App\\Controller\\InscriptionFormationController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        635 => [[['_route' => 'app_inscription_formation_delete', '_controller' => 'App\\Controller\\InscriptionFormationController::delete'], ['id'], ['POST' => 0, 'DELETE' => 1], null, false, true, null]],
        663 => [[['_route' => 'show_dossier', '_controller' => 'App\\Controller\\DossierMedicaleController::show'], ['id'], null, null, false, true, null]],
        697 => [[['_route' => 'app_formation_supprimer', '_controller' => 'App\\Controller\\FormationController::supprimerFormation'], ['id'], null, null, false, true, null]],
        732 => [[['_route' => 'app_sponsor_modifier', '_controller' => 'App\\Controller\\OffreController::modifierSponsor'], ['id'], null, null, false, true, null]],
        758 => [[['_route' => 'app_sponsor_supprimer', '_controller' => 'App\\Controller\\OffreController::supprimerSponsor'], ['id'], null, null, false, true, null]],
        784 => [[['_route' => 'serviceet', '_controller' => 'App\\Controller\\ServicesController::getServiceById'], ['id'], null, null, false, true, null]],
        832 => [[['_route' => 'delete_ab_dossier', '_controller' => 'App\\Controller\\DossierMedicaleController::delete'], ['id'], null, null, false, true, null]],
        851 => [[['_route' => 'delete_ab', '_controller' => 'App\\Controller\\ReclamationController::Delete'], ['id'], null, null, false, true, null]],
        865 => [[['_route' => 'delete_abadmin', '_controller' => 'App\\Controller\\ReclamationController::Deleteadmin'], ['id'], null, null, false, false, null]],
        886 => [[['_route' => 'delete_adh', '_controller' => 'App\\Controller\\ReponseController::Delete'], ['id'], null, null, false, true, null]],
        912 => [[['_route' => 'delete_services', '_controller' => 'App\\Controller\\ServicesController::delete'], ['id'], null, null, false, true, null]],
        936 => [[['_route' => 'deleterendez', '_controller' => 'App\\Controller\\RendezVousController::Delete'], ['id'], null, null, false, true, null]],
        984 => [[['_route' => 'update_ab_dossier', '_controller' => 'App\\Controller\\DossierMedicaleController::update'], ['id'], null, null, false, true, null]],
        1000 => [[['_route' => 'update_ab', '_controller' => 'App\\Controller\\ReclamationController::update'], ['id'], null, null, false, true, null]],
        1021 => [[['_route' => 'update_adh', '_controller' => 'App\\Controller\\ReponseController::update'], ['id'], null, null, false, true, null]],
        1048 => [[['_route' => 'update_services', '_controller' => 'App\\Controller\\ServicesController::update'], ['id'], null, null, false, true, null]],
        1073 => [[['_route' => 'updaterendez', '_controller' => 'App\\Controller\\RendezVousController::update'], ['id'], null, null, false, true, null]],
        1110 => [[['_route' => 'app_formation_modifier', '_controller' => 'App\\Controller\\FormationController::modifierFormation'], ['id'], null, null, false, true, null]],
        1152 => [[['_route' => 'app_founder_reset_password', '_controller' => 'App\\Controller\\FounderController::resetFounderPassword'], ['token'], null, null, false, true, null]],
        1188 => [[['_route' => 'app_offre_modifier', '_controller' => 'App\\Controller\\OffreController::modifier'], ['id'], null, null, false, true, null]],
        1215 => [[['_route' => 'app_offre_supprimer', '_controller' => 'App\\Controller\\OffreController::supprimer'], ['id'], null, null, false, true, null]],
        1252 => [[['_route' => 'app_offre_ajouter_panier', '_controller' => 'App\\Controller\\OffreController::ajouterAuPanier'], ['id'], ['POST' => 0], null, false, true, null]],
        1291 => [[['_route' => 'app_panier_supprimer', '_controller' => 'App\\Controller\\OffreController::supprimerDuPanier'], ['id'], ['POST' => 0], null, false, true, null]],
        1327 => [[['_route' => 'app_panier_diminuer_quantite', '_controller' => 'App\\Controller\\OffreController::diminuerQuantite'], ['id'], ['POST' => 0], null, false, true, null]],
        1364 => [[['_route' => 'app_panier_augmenter_quantite', '_controller' => 'App\\Controller\\OffreController::augmenterQuantite'], ['id'], ['POST' => 0], null, false, true, null]],
        1395 => [[['_route' => 'reclamer', '_controller' => 'App\\Controller\\ReclamationController::sendMessage'], ['id'], null, null, false, true, null]],
        1437 => [[['_route' => 'app_reset_password', 'token' => null, '_controller' => 'App\\Controller\\ResetPasswordController::reset'], ['token'], null, null, false, true, null]],
        1461 => [[['_route' => 'edit_Reponse', '_controller' => 'App\\Controller\\ReponseController::edit'], ['id'], null, null, false, true, null]],
        1501 => [
            [['_route' => 'app_verify_email', '_controller' => 'App\\Controller\\RegistrationController::verifyUserEmail'], ['id', 'token'], null, null, false, true, null],
            [null, null, null, null, false, false, 0],
        ],
    ],
    null, // $checkCondition
];
