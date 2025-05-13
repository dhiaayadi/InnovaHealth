<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* Back office/index.html.twig */
class __TwigTemplate_065cb1756d2696a219707f75d1d1c378 extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "Back office/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "Back office/index.html.twig"));

        // line 1
        yield "<!DOCTYPE html>
<html lang=\"en\" dir=\"ltr\">
  <head>
    <meta charset=\"utf-8\" />
    <meta http-equiv=\"X-UA-Compatible\" content=\"IE=edge\" />
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\" />
    <meta name=\"description\" content=\"Sleek Dashboard - Free Bootstrap 4 Admin Dashboard Template and UI Kit. It is very powerful bootstrap admin dashboard, which allows you to build products like admin panels, content management systems and CRMs etc.\">
  
    <!-- theme meta -->
    <meta name=\"theme-name\" content=\"sleek\" />
    
    <title>InnovaHealth - Administration</title>
    
    <!-- GOOGLE FONTS -->
    <link href=\"https://fonts.googleapis.com/css?family=Montserrat:400,500|Poppins:400,500,600,700|Roboto:400,500\" rel=\"stylesheet\" />

    <link href=\"https://cdn.materialdesignicons.com/4.4.95/css/materialdesignicons.min.css\" rel=\"stylesheet\" />
  
    <!-- PLUGINS CSS STYLE -->
    <link rel=\"stylesheet\" href=\"";
        // line 20
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/plugins/simplebar/simplebar.css"), "html", null, true);
        yield "\"/>
    <link rel=\"stylesheet\" href=\"";
        // line 21
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/plugins/nprogress/nprogress.css"), "html", null, true);
        yield "\" />
  
    <!-- No Extra plugin used -->
    <link rel=\"stylesheet\" href=\"";
        // line 24
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/plugins/jvectormap/jquery-jvectormap-2.0.3.css"), "html", null, true);
        yield "\">
    <link rel=\"stylesheet\" href=\"";
        // line 25
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/plugins/daterangepicker/daterangepicker.css"), "html", null, true);
        yield "\">
    
    
    <link rel=\"stylesheet\" href=\"";
        // line 28
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/plugins/toastr/toastr.min.css"), "html", null, true);
        yield "\">
    
    
    
    
    
    

    <!-- SLEEK CSS -->
    <link id=\"sleek-css\" rel=\"stylesheet\" href=\"";
        // line 37
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/css/sleek.css"), "html", null, true);
        yield "\" />
  
    <!-- FAVICON -->
    <link href=\"";
        // line 40
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/img/favicon.png"), "html", null, true);
        yield "\" rel=\"shortcut icon\" />
  
    <!--
      HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries
    -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src=\"https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js\"></script>
      <script src=\"https://oss.maxcdn.com/respond/1.4.2/respond.min.js\"></script>
    <![endif]-->
    <script src=\"";
        // line 50
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/plugins/nprogress/nprogress.js"), "html", null, true);
        yield "\"></script>
  </head>

  <body class=\"header-fixed sidebar-fixed sidebar-dark header-light\" id=\"body\">
    <script>
      NProgress.configure({ showSpinner: false });
      NProgress.start();
    </script>

    <div id=\"toaster\"></div>

    <!-- ====================================
    ——— WRAPPER
    ===================================== -->
    <div class=\"wrapper\">

      <!-- Github Link -->
      <a href=\"https://github.com/tafcoder/sleek-dashboard\"  target=\"_blank\" class=\"github-link\">
        <svg width=\"70\" height=\"70\" viewBox=\"0 0 250 250\" aria-hidden=\"true\">
          <defs>
            <linearGradient id=\"grad1\" x1=\"0%\" y1=\"75%\" x2=\"100%\" y2=\"0%\">
              <stop offset=\"0%\" style=\"stop-color:#896def;stop-opacity:1\" />
              <stop offset=\"100%\" style=\"stop-color:#482271;stop-opacity:1\" />
            </linearGradient>
          </defs>
          <path d=\"M 0,0 L115,115 L115,115 L142,142 L250,250 L250,0 Z\" fill=\"url(#grad1)\"></path>
        </svg>
        <i class=\"mdi mdi-github-circle\"></i>
      </a>




        <!-- ====================================
          ——— LEFT SIDEBAR WITH OUT FOOTER
        ===================================== -->
        <aside class=\"left-sidebar bg-sidebar\">
          <div id=\"sidebar\" class=\"sidebar sidebar-with-footer\">
            <!-- Aplication Brand -->
            <div class=\"app-brand\">
              <a href=\"";
        // line 90
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_dashboard");
        yield "\" title=\"Sleek Dashboard\">
                <svg
                  class=\"brand-icon\"
                  xmlns=\"http://www.w3.org/2000/svg\"
                  preserveAspectRatio=\"xMidYMid\"
                  width=\"30\"
                  height=\"33\"
                  viewBox=\"0 0 30 33\">
                  <g fill=\"none\" fill-rule=\"evenodd\">
                    <path class=\"logo-fill-blue\" fill=\"#7DBCFF\" d=\"M0 4v25l8 4V0zM22 4v25l8 4V0z\" />
                    <path class=\"logo-fill-white\" fill=\"#FFF\" d=\"M11 4v25l8 4V0z\" />
                  </g>
                </svg>

                <span class=\"brand-name text-truncate\">Innova Health</span>
              </a>
            </div>

            <!-- begin sidebar scrollbar -->
            <div class=\"\" data-simplebar style=\"height: 100%;\">
              <!-- sidebar menu -->
              <ul class=\"nav sidebar-inner\" id=\"sidebar-menu\">
                

               
 <!-- <li class=\"section-title\">
                  UI Elements
                </li> -->
                <li class=\"has-sub\">
                  <a class=\"sidenav-item-link\" href=\"javascript:void(0)\" data-toggle=\"collapse\" data-target=\"#offres\"
                    aria-expanded=\"false\" aria-controls=\"offres\">
                    <i class=\"mdi mdi-email-mark-as-unread\"></i>
                    <span class=\"nav-text\">Offres</span> <b class=\"caret\"></b>
                  </a>
                
                 <ul class=\"collapse\" id=\"offres\" data-parent=\"#sidebar-menu\">
    <div class=\"sub-menu\">
        <li>
            <a class=\"sidenav-item-link\" href=\"";
        // line 128
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_offre_ajouter");
        yield "\">
                <span class=\"nav-text\">Ajouter Offre</span>
            </a>
        </li>

        <li>
            <a class=\"sidenav-item-link\" href=\"";
        // line 134
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_offre_liste");
        yield "\">
                <span class=\"nav-text\">Liste des Offres</span>
            </a>
        </li>

        <!-- Nouveau bouton pour la liste des patients -->
        <li>
            <a class=\"sidenav-item-link\" href=\"";
        // line 141
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_offre_listes");
        yield "\">
                <span class=\"nav-text\">Liste des Patients</span>
            </a>
        </li>
        <li>
        <a class=\"sidenav-item-link\" href=\"";
        // line 146
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_offre_statistiques");
        yield "\">
          <span class=\"nav-text\">Statistiques</span>
        </a>
      </li>
    </div>
</ul>
</li>
<!-- <li class=\"section-title\">
                  UI Elements
                </li> -->
                <li class=\"has-sub\">
                  <a class=\"sidenav-item-link\" href=\"javascript:void(0)\" data-toggle=\"collapse\" data-target=\"#rendezVous\"
                    aria-expanded=\"false\" aria-controls=\"rendezVous\">
                    <i class=\"mdi mdi-email-mark-as-unread\"></i>
                    <span class=\"nav-text\">rendezVous</span> <b class=\"caret\"></b>
                  </a>
                
                 <ul class=\"collapse\" id=\"rendezVous\" data-parent=\"#sidebar-menu\">
    <div class=\"sub-menu\">
       

        <li>
            <a class=\"sidenav-item-link\" href=\"";
        // line 168
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("add_services");
        yield "\">
                <span class=\"nav-text\">Ajouter Services</span>
            </a>
        </li>

        <!-- Nouveau bouton pour la liste des patients -->
        <li>
            <a class=\"sidenav-item-link\" href=\"";
        // line 175
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("afficherr_rendezVous");
        yield "\">
                <span class=\"nav-text\">Liste des RendezVous</span>
            </a>
        </li>
        <li>
        <a class=\"sidenav-item-link\" href=\"";
        // line 180
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_offre_statistiques");
        yield "\">
          <span class=\"nav-text\">Statistiques</span>
        </a>
      </li>
    </div>
</ul>
</li>
            <li class=\"has-sub \">
                <a class=\"sidenav-item-link\" href=\"javascript:void(0)\" data-toggle=\"collapse\" data-target=\"#formation\"
                  aria-expanded=\"false\" aria-controls=\"formation\">
                  <i class=\"mdi mdi-pencil-box-multiple\"></i>
                  <span class=\"nav-text\">Formations</span> <b class=\"caret\"></b>
                </a>

                <ul class=\"collapse \" id=\"formation\" data-parent=\"#sidebar-menu\">
                  <div class=\"sub-menu\">
                    <li class=\"\">
                      <a class=\"sidenav-item-link\" href=\"";
        // line 197
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_ajouter_formation");
        yield "\">
                        <span class=\"nav-text\">Ajouter une formation</span>
                      </a>
                    </li>

                    <li class=\"\">
                      <a class=\"sidenav-item-link\" href=\"";
        // line 203
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_formation_liste");
        yield "\">
                        <span class=\"nav-text\">Afficher les formations</span>
                      </a>
                    </li>

                    <li class=\"\">
                      <a class=\"sidenav-item-link\" href=\"";
        // line 209
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_inscription_formation_index");
        yield "\">
                        <span class=\"nav-text\">Liste des participants</span>
                      </a>
    
                    <li class=\"\">
                      <a class=\"sidenav-item-link\" href=\"";
        // line 214
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_categorie_new");
        yield "\">
                        <span class=\"nav-text\">Ajouter catègorie</span>
                      </a>
                    </li>

                    <li class=\"\">
                      <a class=\"sidenav-item-link\" href=\"";
        // line 220
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_categorie_index");
        yield "\">
                        <span class=\"nav-text\">Afficher catègorie</span>
                      </a>
                    </li>
                    <li class=\"\">
                <a class=\"sidenav-item-link\" href=\"";
        // line 225
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("statistiques_bundles");
        yield "\">
                  <span class=\"nav-text\">Statistiques</span>
                </a>
              </li>
                  </div>
                </ul>
              </li>
<!-- <li class=\"section-title\">
                  UI Elements
                </li> -->
                <li class=\"has-sub\">
                  <a class=\"sidenav-item-link\" href=\"javascript:void(0)\" data-toggle=\"collapse\" data-target=\"#Reclamation\"
                    aria-expanded=\"false\" aria-controls=\"Reclamation\">
                    <i class=\"mdi mdi-email-mark-as-unread\"></i>
                    <span class=\"nav-text\">Reclamation</span> <b class=\"caret\"></b>
                  </a>
                
                 <ul class=\"collapse\" id=\"Reclamation\" data-parent=\"#sidebar-menu\">
    <div class=\"sub-menu\">
       

        <li>
            <a class=\"sidenav-item-link\" href=\"";
        // line 247
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("afficher_reponseAdmin");
        yield "\">
                <span class=\"nav-text\">Afficher les Réponses</span>
            </a>
        </li>

        <!-- Nouveau bouton pour la liste des patients -->
        <li>
            <a class=\"sidenav-item-link\" href=\"";
        // line 254
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_offre_listes");
        yield "\">
                <span class=\"nav-text\">Afficher les réclamations</span>
            </a>
        </li>
       
    </div>
</ul>
</li>
              
                   
                <!-- <li class=\"section-title\">
                  UI Elements
                </li> -->

                <li class=\"has-sub \">
                  <a class=\"sidenav-item-link\" href=\"javascript:void(0)\" data-toggle=\"collapse\" data-target=\"#components\"
                    aria-expanded=\"false\" aria-controls=\"components\">
                    <i class=\"mdi mdi-folder-multiple-outline\"></i>
                    <span class=\"nav-text\">Utilisateurs</span> <b class=\"caret\"></b>
                  </a>

                  <ul class=\"collapse \" id=\"components\" data-parent=\"#sidebar-menu\">
                    <div class=\"sub-menu\">
                      <li class=\"\">
                        <a class=\"sidenav-item-link\" href=\"";
        // line 278
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_users");
        yield "\">
                          <span class=\"nav-text\">Liste des Utilisateurs</span>
                        </a>
                      </li>

                      <li class=\"\">
                        <a class=\"sidenav-item-link\"  href=\"";
        // line 284
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_add_user");
        yield "\">
                          <span class=\"nav-text\">Ajouter utilisateur</span>
                        </a>
                      </li>
                      <li class=\"\">
                        <a class=\"sidenav-item-link\"  href=\"";
        // line 289
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_dashboard");
        yield "\">
                          <span class=\"nav-text\">Statistiques utilisateurs</span>
                        </a>
                      </li>
                      </li>
                     

                <!-- <li class=\"section-title\">
                  Documentation
                </li> -->
              </ul>
            </div>

            <div class=\"sidebar-footer\">
              <hr class=\"separator mb-0\" />
              <div class=\"sidebar-footer-content\">
                <h6 class=\"text-uppercase\">
                  Administrateurs <span class=\"float-right\">";
        // line 306
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((int) floor((((isset($context["admin_count"]) || array_key_exists("admin_count", $context) ? $context["admin_count"] : (function () { throw new RuntimeError('Variable "admin_count" does not exist.', 306, $this->source); })()) * 100) / (isset($context["total_users"]) || array_key_exists("total_users", $context) ? $context["total_users"] : (function () { throw new RuntimeError('Variable "total_users" does not exist.', 306, $this->source); })()))), "html", null, true);
        yield "%</span>
                </h6>

                <div class=\"progress progress-xs\">
      <div class=\"progress-bar active\" style=\"width: ";
        // line 310
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber((int) floor((((isset($context["admin_count"]) || array_key_exists("admin_count", $context) ? $context["admin_count"] : (function () { throw new RuntimeError('Variable "admin_count" does not exist.', 310, $this->source); })()) * 100) / (isset($context["total_users"]) || array_key_exists("total_users", $context) ? $context["total_users"] : (function () { throw new RuntimeError('Variable "total_users" does not exist.', 310, $this->source); })()))), 2), "html", null, true);
        yield "%;\" role=\"progressbar\"></div>
    </div>

                <h6 class=\"text-uppercase\">
                 Patients <span class=\"float-right\">";
        // line 314
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((int) floor((((isset($context["patient_count"]) || array_key_exists("patient_count", $context) ? $context["patient_count"] : (function () { throw new RuntimeError('Variable "patient_count" does not exist.', 314, $this->source); })()) * 100) / (isset($context["total_users"]) || array_key_exists("total_users", $context) ? $context["total_users"] : (function () { throw new RuntimeError('Variable "total_users" does not exist.', 314, $this->source); })()))), "html", null, true);
        yield "%</span>
                </h6>

                 <div class=\"progress progress-xs\">
      <div class=\"progress-bar progress-bar-warning\" style=\"width: ";
        // line 318
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber((int) floor((((isset($context["patient_count"]) || array_key_exists("patient_count", $context) ? $context["patient_count"] : (function () { throw new RuntimeError('Variable "patient_count" does not exist.', 318, $this->source); })()) * 100) / (isset($context["total_users"]) || array_key_exists("total_users", $context) ? $context["total_users"] : (function () { throw new RuntimeError('Variable "total_users" does not exist.', 318, $this->source); })()))), 2), "html", null, true);
        yield "%;\" role=\"progressbar\"></div>
    </div>
                <h6 class=\"text-uppercase\">
                 Medecins <span class=\"float-right\">";
        // line 321
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((int) floor((((isset($context["medecin_count"]) || array_key_exists("medecin_count", $context) ? $context["medecin_count"] : (function () { throw new RuntimeError('Variable "medecin_count" does not exist.', 321, $this->source); })()) * 100) / (isset($context["total_users"]) || array_key_exists("total_users", $context) ? $context["total_users"] : (function () { throw new RuntimeError('Variable "total_users" does not exist.', 321, $this->source); })()))), "html", null, true);
        yield "%</span>
                </h6>

                <div class=\"progress progress-xs\">
      <div class=\"progress-bar progress-bar-warning\" style=\"width: ";
        // line 325
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber((int) floor((((isset($context["medecin_count"]) || array_key_exists("medecin_count", $context) ? $context["medecin_count"] : (function () { throw new RuntimeError('Variable "medecin_count" does not exist.', 325, $this->source); })()) * 100) / (isset($context["total_users"]) || array_key_exists("total_users", $context) ? $context["total_users"] : (function () { throw new RuntimeError('Variable "total_users" does not exist.', 325, $this->source); })()))), 2), "html", null, true);
        yield "%;\" role=\"progressbar\"></div>
    </div>
              </div>
            </div>
          </div>
        </aside>
        


          <!-- ====================================
        ——— PAGE WRAPPER
        ===================================== -->
        <div class=\"page-wrapper\">
          
          <!-- Header -->
          <header class=\"main-header \" id=\"header\">
            <nav class=\"navbar navbar-static-top navbar-expand-lg\">
              <!-- Sidebar toggle button -->
              <button id=\"sidebar-toggler\" class=\"sidebar-toggle\">
                <span class=\"sr-only\">Toggle navigation</span>
              </button>
              <!-- search form -->
              <div class=\"search-form d-none d-lg-inline-block\">
                <div class=\"input-group\">
                  <button type=\"button\" name=\"search\" id=\"search-btn\" class=\"btn btn-flat\">
                    <i class=\"mdi mdi-magnify\"></i>
                  </button>
                  <input type=\"text\" name=\"query\" id=\"search-input\" class=\"form-control\" placeholder=\"'button', 'chart' etc.\"
                    autofocus autocomplete=\"off\" />
                </div>
                <div id=\"search-results-container\">
                  <ul id=\"search-results\"></ul>
                </div>
              </div>

              <div class=\"navbar-right \">
                <ul class=\"nav navbar-nav\">
                  <li class=\"dropdown notifications-menu custom-dropdown\">
                    <button class=\"dropdown-toggle notify-toggler custom-dropdown-toggler\">
                      <i class=\"mdi mdi-bell-outline\"></i>
                    </button>

                    <div class=\"card card-default dropdown-notify dropdown-menu-right mb-0\">
                      <div class=\"card-header card-header-border-bottom px-3\">
                        <h2>Notifications</h2>
                      </div>

                      <div class=\"card-body px-0 py-3\">
                        <ul class=\"nav nav-tabs nav-style-border p-0 justify-content-between\" id=\"myTab\" role=\"tablist\">
                          <li class=\"nav-item mx-3 my-0 py-0\">
                            <a class=\"nav-link active pb-3\" id=\"home2-tab\" data-toggle=\"tab\" href=\"#home2\" role=\"tab\" aria-controls=\"home2\" aria-selected=\"true\">All (11)</a>
                          </li>

                          <li class=\"nav-item mx-3 my-0 py-0\">
                            <a class=\"nav-link pb-3\" id=\"profile2-tab\" data-toggle=\"tab\" href=\"#profile2\" role=\"tab\" aria-controls=\"profile2\" aria-selected=\"false\">Msgs (6)</a>
                          </li>

                          <li class=\"nav-item mx-3 my-0 py-0\">
                            <a class=\"nav-link pb-3\" id=\"contact2-tab\" data-toggle=\"tab\" href=\"#contact2\" role=\"tab\" aria-controls=\"contact2\" aria-selected=\"false\">Others (5)</a>
                          </li>
                        </ul>

                        <div class=\"tab-content\" id=\"myTabContent3\">
                          <div class=\"tab-pane fade show active\" id=\"home2\" role=\"tabpanel\" aria-labelledby=\"home2-tab\">
                            <ul class=\"list-unstyled\" data-simplebar style=\"height: 360px\">
                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">
                                  <div class=\"position-relative mr-3\">
                                    <img class=\"rounded-circle\" src=\"";
        // line 393
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/img/user/u2.jpg"), "html", null, true);
        yield "\" alt=\"Image\">
                                    <span class=\"status away\"></span> 
                                  </div>
                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Aaren</h4>
                                      <p class=\"last-msg\">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nam itaque doloremque odio, eligendi delectus vitae.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 30 min ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification media-active\">
                                  <div class=\"position-relative mr-3\">
                                    <img class=\"rounded-circle\" src=\"";
        // line 412
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/img/user/u1.jpg"), "html", null, true);
        yield "\" alt=\"Image\">
                                    <span class=\"status active\"></span>
                                  </div>
                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Abril</h4>
                                      <p class=\"last-msg\">Donec mattis augue a nisl consequat, nec imperdiet ex rutrum. Fusce et vehicula enim. Sed in enim eu odio vehic.</p>

                                      <span class=\"font-size-12 font-weight-medium text-white\">
                                        <i class=\"mdi mdi-clock-outline\"></i> Just now...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">
                                  <div class=\"position-relative mr-3\">
                                    <img class=\"rounded-circle\" src=\"assets/img/user/u5.jpg\" alt=\"Image\">
                                    <span class=\"status away\"></span>
                                  </div>
                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Emma</h4>
                                      <p class=\"last-msg\">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nam itaque doloremque odio, eligendi delectus vitae.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 1 hrs ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification event-active\">

                                  <div class=\"d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-info text-white\">
                                    <i class=\"mdi mdi-calendar-check font-size-20\"></i>
                                  </div>

                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">New event added</h4>
                                      <p class=\"last-msg font-size-14\">03/Jan/2020 (1pm - 2pm)</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 10 min ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">

                                  <div class=\"d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-warning text-white\">
                                    <i class=\"mdi mdi-chart-areaspline font-size-20\"></i>
                                  </div>

                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Sales report</h4>
                                      <p class=\"last-msg font-size-14\">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nam itaque doloremque odio, eligendi delectus vitae.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 1 hrs ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">

                                  <div class=\"d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-primary text-white\">
                                    <i class=\"mdi mdi-account-multiple-check font-size-20\"></i>
                                  </div>

                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Add request</h4>
                                      <p class=\"last-msg font-size-14\">Add Dany Jones as your contact consequat nec imperdiet ex rutrum. Fusce et vehicula enim. Sed in enim.</p>

                                      <button type=\"button\" class=\"my-1 btn btn-sm btn-success\">Accept</button>
                                      <button type=\"button\" class=\"my-1 btn btn-sm btn-secondary\">Delete</button>

                                      <span class=\"font-size-12 font-weight-medium text-secondary d-block\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 5 min ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">

                                  <div class=\"d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-danger text-white\">
                                    <i class=\"mdi mdi-server-network-off font-size-20\"></i>
                                  </div>

                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Server overloaded</h4>
                                      <p class=\"last-msg font-size-14\">Donec mattis augue a nisl consequat, nec imperdiet ex rutrum. Fusce et vehicula enim. Sed in enim eu odio vehic.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 30 min ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">

                                  <div class=\"d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-purple text-white\">
                                    <i class=\"mdi mdi-playlist-check font-size-20\"></i>
                                  </div>

                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Task complete</h4>
                                      <p class=\"last-msg font-size-14\">Nam ut nisi erat. Ut quis tortor varius, hendrerit arcu quis, congue nisl. In scelerisque, sem ut ve.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 2 hrs ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                            </ul>
                          </div>

                          <div class=\"tab-pane fade\" id=\"profile2\" role=\"tabpanel\" aria-labelledby=\"profile2-tab\">
                            <ul class=\"list-unstyled\" data-simplebar style=\"height: 360px\">
                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">
                                  <div class=\"position-relative mr-3\">
                                    <img class=\"rounded-circle\" src=\"assets/img/user/u6.jpg\" alt=\"Image\">
                                    <span class=\"status away\"></span>
                                  </div>
                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">William</h4>
                                      <p class=\"last-msg\">Donec mattis augue a nisl consequat, nec imperdiet ex rutrum. Fusce et vehicula enim. Sed in enim eu odio vehic.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 1 hrs ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">
                                  <div class=\"position-relative mr-3\">
                                    <img class=\"rounded-circle\" src=\"assets/img/user/u7.jpg\" alt=\"Image\">
                                    <span class=\"status away\"></span>
                                  </div>
                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Camble</h4>
                                      <p class=\"last-msg\">Nam ut nisi erat. Ut quis tortor varius, hendrerit arcu quis, congue nisl. In scelerisque, sem ut ve.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 1 hrs ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification media-active\">
                                  <div class=\"position-relative mr-3\">
                                    <img class=\"rounded-circle\" src=\"assets/img/user/u1.jpg\" alt=\"Image\">
                                    <span class=\"status active\"></span>
                                  </div>
                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Abril</h4>
                                      <p class=\"last-msg\">Donec mattis augue a nisl consequat, nec imperdiet ex rutrum. Fusce et vehicula enim. Sed in enim eu odio vehic.</p>

                                      <span class=\"font-size-12 font-weight-medium text-white\">
                                        <i class=\"mdi mdi-clock-outline\"></i> Just now...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">
                                  <div class=\"position-relative mr-3\">
                                    <img class=\"rounded-circle\" src=\"assets/img/user/u2.jpg\" alt=\"Image\">
                                    <span class=\"status away\"></span>
                                  </div>
                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Aaren</h4>
                                      <p class=\"last-msg\">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nam itaque doloremque odio, eligendi delectus vitae.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 1 hrs ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">
                                  <div class=\"position-relative mr-3\">
                                    <img class=\"rounded-circle\" src=\"assets/img/user/u5.jpg\" alt=\"Image\">
                                    <span class=\"status away\"></span>
                                  </div>
                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Emma</h4>
                                      <p class=\"last-msg\">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nam itaque doloremque odio, eligendi delectus vitae.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 1 hrs ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                            </ul>
                          </div>

                          <div class=\"tab-pane fade\" id=\"contact2\" role=\"tabpanel\" aria-labelledby=\"contact2-tab\">
                            <ul class=\"list-unstyled\" data-simplebar style=\"height: 360px\">
                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification event-active\">

                                  <div class=\"d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-info text-white\">
                                    <i class=\"mdi mdi-calendar-check font-size-20\"></i>
                                  </div>

                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">New event added</h4>
                                      <p class=\"last-msg font-size-14\">03/Jan/2020 (1pm - 2pm)</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 10 min ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">

                                  <div class=\"d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-warning text-white\">
                                    <i class=\"mdi mdi-chart-areaspline font-size-20\"></i>
                                  </div>

                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Sales report</h4>
                                      <p class=\"last-msg font-size-14\">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nam itaque doloremque odio, eligendi delectus vitae.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 1 hrs ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">

                                  <div class=\"d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-primary text-white\">
                                    <i class=\"mdi mdi-account-multiple-check font-size-20\"></i>
                                  </div>

                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Add request</h4>
                                      <p class=\"last-msg font-size-14\">Add Dany Jones as your contact consequat nec imperdiet ex rutrum. Fusce et vehicula enim. Sed in enim.</p>

                                      <button type=\"button\" class=\"my-1 btn btn-sm btn-success\">Accept</button>
                                      <button type=\"button\" class=\"my-1 btn btn-sm btn-secondary\">Delete</button>

                                      <span class=\"font-size-12 font-weight-medium text-secondary d-block\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 5 min ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">

                                  <div class=\"d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-danger text-white\">
                                    <i class=\"mdi mdi-server-network-off font-size-20\"></i>
                                  </div>

                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Server overloaded</h4>
                                      <p class=\"last-msg font-size-14\">Donec mattis augue a nisl consequat, nec imperdiet ex rutrum. Fusce et vehicula enim. Sed in enim eu odio vehic.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 30 min ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">

                                  <div class=\"d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-purple text-white\">
                                    <i class=\"mdi mdi-playlist-check font-size-20\"></i>
                                  </div>

                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Task complete</h4>
                                      <p class=\"last-msg font-size-14\">Nam ut nisi erat. Ut quis tortor varius, hendrerit arcu quis, congue nisl. In scelerisque, sem ut ve.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 2 hrs ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>
                            </ul>
                          </div>
                        </div>
                      </div>
                    </div>

                    <ul class=\"dropdown-menu dropdown-menu-right d-none\">
                      <li class=\"dropdown-header\">You have 5 notifications</li>
                      <li>
                        <a href=\"#\">
                          <i class=\"mdi mdi-account-plus\"></i> New user registered
                          <span class=\" font-size-12 d-inline-block float-right\"><i class=\"mdi mdi-clock-outline\"></i> 10 AM</span>
                        </a>
                      </li>
                      <li>
                        <a href=\"#\">
                          <i class=\"mdi mdi-account-remove\"></i> User deleted
                          <span class=\" font-size-12 d-inline-block float-right\"><i class=\"mdi mdi-clock-outline\"></i> 07 AM</span>
                        </a>
                      </li>
                      <li>
                        <a href=\"#\">
                          <i class=\"mdi mdi-chart-areaspline\"></i> Sales report is ready
                          <span class=\" font-size-12 d-inline-block float-right\"><i class=\"mdi mdi-clock-outline\"></i> 12 PM</span>
                        </a>
                      </li>
                      <li>
                        <a href=\"#\">
                          <i class=\"mdi mdi-account-supervisor\"></i> New client
                          <span class=\" font-size-12 d-inline-block float-right\"><i class=\"mdi mdi-clock-outline\"></i> 10 AM</span>
                        </a>
                      </li>
                      <li>
                        <a href=\"#\">
                          <i class=\"mdi mdi-server-network-off\"></i> Server overloaded
                          <span class=\" font-size-12 d-inline-block float-right\"><i class=\"mdi mdi-clock-outline\"></i> 05 AM</span>
                        </a>
                      </li>
                      <li class=\"dropdown-footer\">
                        <a class=\"text-center\" href=\"#\"> View All </a>
                      </li>
                    </ul>
                  </li>
                  <li class=\"right-sidebar-in right-sidebar-2-menu\">
                    <i class=\"mdi mdi-settings mdi-spin\"></i>
                  </li>
                  <!-- User Account -->
                  <li class=\"dropdown user-menu\">
                    <button href=\"#\" class=\"dropdown-toggle nav-link\" data-toggle=\"dropdown\">
                      <img src=\"";
        // line 806
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/img/user/user.png"), "html", null, true);
        yield "\" class=\"user-image\" alt=\"User Image\" />
                      <span class=\"d-none d-lg-inline-block\">";
        // line 807
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["user"]) || array_key_exists("user", $context) ? $context["user"] : (function () { throw new RuntimeError('Variable "user" does not exist.', 807, $this->source); })()), "nom", [], "any", false, false, false, 807), "html", null, true);
        yield " ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["user"]) || array_key_exists("user", $context) ? $context["user"] : (function () { throw new RuntimeError('Variable "user" does not exist.', 807, $this->source); })()), "prenom", [], "any", false, false, false, 807), "html", null, true);
        yield "</span>
                    </button>
                    <ul class=\"dropdown-menu dropdown-menu-right\">
                      <!-- User image -->
                      <li class=\"dropdown-header\">
                        <img src=\"";
        // line 812
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/img/user/user.png"), "html", null, true);
        yield "\" class=\"img-circle\" alt=\"User Image\" />
                        <div class=\"d-inline-block\">
                          ";
        // line 814
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["user"]) || array_key_exists("user", $context) ? $context["user"] : (function () { throw new RuntimeError('Variable "user" does not exist.', 814, $this->source); })()), "nom", [], "any", false, false, false, 814), "html", null, true);
        yield " ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["user"]) || array_key_exists("user", $context) ? $context["user"] : (function () { throw new RuntimeError('Variable "user" does not exist.', 814, $this->source); })()), "prenom", [], "any", false, false, false, 814), "html", null, true);
        yield " <small class=\"pt-1\">";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["user"]) || array_key_exists("user", $context) ? $context["user"] : (function () { throw new RuntimeError('Variable "user" does not exist.', 814, $this->source); })()), "email", [], "any", false, false, false, 814), "html", null, true);
        yield "</small>
                          <small class=\"pt-1\"> ";
        // line 815
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["user"]) || array_key_exists("user", $context) ? $context["user"] : (function () { throw new RuntimeError('Variable "user" does not exist.', 815, $this->source); })()), "numerotelephone", [], "any", false, false, false, 815), "html", null, true);
        yield "</small>
                        </div>
                      </li>

                     

                      <li class=\"dropdown-footer\">
                     <ul>
        <li><a class=\"mdi mdi-logout\" href=\"";
        // line 823
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_logout");
        yield "\">Log Out</a></li>
    </ul>
</li>
                      
                      
                  </li>
                </ul>
              </div>
            </nav>
          </header>

          
          <!-- ====================================
          ——— CONTENT WRAPPER
          ===================================== -->
          <div class=\"content-wrapper\">
            <div class=\"content\">





\t\t
                  <div id=\"bar_chart\"></div>
    
    <script type=\"text/javascript\" src=\"https://www.gstatic.com/charts/loader.js\"></script>
    <script type=\"text/javascript\">
        ";
        // line 850
        yield $this->extensions['CMEN\GoogleChartsBundle\Twig\GoogleChartsExtension']->gcDraw((isset($context["barchart"]) || array_key_exists("barchart", $context) ? $context["barchart"] : (function () { throw new RuntimeError('Variable "barchart" does not exist.', 850, $this->source); })()), "bar_chart");
        yield "
    </script>

\t\t<div class=\"row\">
\t\t\t<div class=\"col-xl-8 col-md-12\">
\t\t\t\t
                     <div id=\"line_chart\"></div>
    
    <script type=\"text/javascript\" src=\"https://www.gstatic.com/charts/loader.js\"></script>
    <script type=\"text/javascript\">
        ";
        // line 860
        yield $this->extensions['CMEN\GoogleChartsBundle\Twig\GoogleChartsExtension']->gcDraw((isset($context["userGrowthData"]) || array_key_exists("userGrowthData", $context) ? $context["userGrowthData"] : (function () { throw new RuntimeError('Variable "userGrowthData" does not exist.', 860, $this->source); })()), "line_chart");
        yield "
    </script>
                    
                        

\t\t\t</div>

\t\t\t  <div id=\"div_chart\"></div>
    
    <script type=\"text/javascript\" src=\"https://www.gstatic.com/charts/loader.js\"></script>
    <script type=\"text/javascript\">
        ";
        // line 871
        yield $this->extensions['CMEN\GoogleChartsBundle\Twig\GoogleChartsExtension']->gcDraw((isset($context["piechart"]) || array_key_exists("piechart", $context) ? $context["piechart"] : (function () { throw new RuntimeError('Variable "piechart" does not exist.', 871, $this->source); })()), "div_chart");
        yield "
    </script>

    
\t\t</div>

\t\t


\t\t
    </div> <!-- End Content Wrapper -->
    
    
    <!-- Footer -->
    <footer class=\"footer mt-auto\">
      <div class=\"copyright bg-white\">
        <p>
          Copyright &copy; <span id=\"copy-year\"></span> a template by <a class=\"text-primary\" href=\"https://themefisher.com\" target=\"_blank\">Themefisher</a>.
        </p>
      </div>
      <script>
        var d = new Date();
        var year = d.getFullYear();
        document.getElementById(\"copy-year\").innerHTML = year;
      </script>
    </footer>

    </div> <!-- End Page Wrapper -->
  </div> <!-- End Wrapper -->
    <!-- <script type=\"module\">
      import 'https://cdn.jsdelivr.net/npm/@pwabuilder/pwaupdate';
      const el = document.createElement('pwa-update');
      document.body.appendChild(el);
    </script> -->
    <!-- Javascript -->
    <script src=\"";
        // line 906
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/plugins/jquery/jquery.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 907
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/plugins/bootstrap/js/bootstrap.bundle.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 908
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/plugins/simplebar/simplebar.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 909
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/plugins/charts/Chart.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 910
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/js/chart.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 911
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/plugins/jvectormap/jquery-jvectormap-2.0.3.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 912
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/plugins/jvectormap/jquery-jvectormap-world-mill.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 913
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/js/vector-map.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 914
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/plugins/daterangepicker/moment.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 915
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/plugins/daterangepicker/daterangepicker.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 916
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/js/date-range.js"), "html", null, true);
        yield "\"></script>
    <script src='\"";
        // line 917
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/plugins/toastr/toastr.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"assets/js/sleek.js\"></script>
  <link href=\"assets/options/optionswitch.css\" rel=\"stylesheet\">
<script src=\"assets/options/optionswitcher.js\"></script>
<script>
  const userGrowthData = {
    labels: [\"Jan\", \"Feb\", \"Mar\", \"Apr\", \"May\", \"Jun\", \"Jul\", \"Aug\", \"Sep\", \"Oct\", \"Nov\", \"Dec\"],
    datasets: [{
      label: 'Users',
      data: [";
        // line 926
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::join((isset($context["user_growth_data"]) || array_key_exists("user_growth_data", $context) ? $context["user_growth_data"] : (function () { throw new RuntimeError('Variable "user_growth_data" does not exist.', 926, $this->source); })()), ","), "html", null, true);
        yield "], // Données dynamiques
      backgroundColor: 'rgba(75, 192, 192, 0.2)',
      borderColor: 'rgba(75, 192, 192, 1)',
      borderWidth: 1
    }]
  };

  const ctx = document.getElementById('linechart').getContext('2d');
  new Chart(ctx, {
    type: 'line',
    data: userGrowthData,
    options: {
      scales: {
        y: {
          beginAtZero: true
        }
      }
    }
  });
</script>
<script>
  const userTypesData = {
    labels: [\"Admin\", \"Patient\", \"Médecin\"], // Types d'utilisateurs
    datasets: [{
      data: [";
        // line 950
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["admin_count"]) || array_key_exists("admin_count", $context) ? $context["admin_count"] : (function () { throw new RuntimeError('Variable "admin_count" does not exist.', 950, $this->source); })()), "html", null, true);
        yield ", ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["patient_count"]) || array_key_exists("patient_count", $context) ? $context["patient_count"] : (function () { throw new RuntimeError('Variable "patient_count" does not exist.', 950, $this->source); })()), "html", null, true);
        yield ", ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["medecin_count"]) || array_key_exists("medecin_count", $context) ? $context["medecin_count"] : (function () { throw new RuntimeError('Variable "medecin_count" does not exist.', 950, $this->source); })()), "html", null, true);
        yield "], // Données dynamiques
      backgroundColor: ['#4c84ff', '#80e1c1', '#8061ef'],
    }]
  };

  const ctx = document.getElementById('doChart').getContext('2d');
  new Chart(ctx, {
    type: 'doughnut',
    data: userTypesData,
  });
</script>

</body>
</html>

";
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Back office/index.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  1176 => 950,  1149 => 926,  1137 => 917,  1133 => 916,  1129 => 915,  1125 => 914,  1121 => 913,  1117 => 912,  1113 => 911,  1109 => 910,  1105 => 909,  1101 => 908,  1097 => 907,  1093 => 906,  1055 => 871,  1041 => 860,  1028 => 850,  998 => 823,  987 => 815,  979 => 814,  974 => 812,  964 => 807,  960 => 806,  563 => 412,  541 => 393,  470 => 325,  463 => 321,  457 => 318,  450 => 314,  443 => 310,  436 => 306,  416 => 289,  408 => 284,  399 => 278,  372 => 254,  362 => 247,  337 => 225,  329 => 220,  320 => 214,  312 => 209,  303 => 203,  294 => 197,  274 => 180,  266 => 175,  256 => 168,  231 => 146,  223 => 141,  213 => 134,  204 => 128,  163 => 90,  120 => 50,  107 => 40,  101 => 37,  89 => 28,  83 => 25,  79 => 24,  73 => 21,  69 => 20,  48 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!DOCTYPE html>
<html lang=\"en\" dir=\"ltr\">
  <head>
    <meta charset=\"utf-8\" />
    <meta http-equiv=\"X-UA-Compatible\" content=\"IE=edge\" />
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\" />
    <meta name=\"description\" content=\"Sleek Dashboard - Free Bootstrap 4 Admin Dashboard Template and UI Kit. It is very powerful bootstrap admin dashboard, which allows you to build products like admin panels, content management systems and CRMs etc.\">
  
    <!-- theme meta -->
    <meta name=\"theme-name\" content=\"sleek\" />
    
    <title>InnovaHealth - Administration</title>
    
    <!-- GOOGLE FONTS -->
    <link href=\"https://fonts.googleapis.com/css?family=Montserrat:400,500|Poppins:400,500,600,700|Roboto:400,500\" rel=\"stylesheet\" />

    <link href=\"https://cdn.materialdesignicons.com/4.4.95/css/materialdesignicons.min.css\" rel=\"stylesheet\" />
  
    <!-- PLUGINS CSS STYLE -->
    <link rel=\"stylesheet\" href=\"{{ asset('Back/plugins/simplebar/simplebar.css')}}\"/>
    <link rel=\"stylesheet\" href=\"{{ asset('Back/plugins/nprogress/nprogress.css')}}\" />
  
    <!-- No Extra plugin used -->
    <link rel=\"stylesheet\" href=\"{{ asset('Back/plugins/jvectormap/jquery-jvectormap-2.0.3.css')}}\">
    <link rel=\"stylesheet\" href=\"{{ asset('Back/plugins/daterangepicker/daterangepicker.css')}}\">
    
    
    <link rel=\"stylesheet\" href=\"{{ asset('Back/plugins/toastr/toastr.min.css')}}\">
    
    
    
    
    
    

    <!-- SLEEK CSS -->
    <link id=\"sleek-css\" rel=\"stylesheet\" href=\"{{ asset('Back/css/sleek.css')}}\" />
  
    <!-- FAVICON -->
    <link href=\"{{ asset('Back/img/favicon.png')}}\" rel=\"shortcut icon\" />
  
    <!--
      HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries
    -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src=\"https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js\"></script>
      <script src=\"https://oss.maxcdn.com/respond/1.4.2/respond.min.js\"></script>
    <![endif]-->
    <script src=\"{{ asset('Back/plugins/nprogress/nprogress.js')}}\"></script>
  </head>

  <body class=\"header-fixed sidebar-fixed sidebar-dark header-light\" id=\"body\">
    <script>
      NProgress.configure({ showSpinner: false });
      NProgress.start();
    </script>

    <div id=\"toaster\"></div>

    <!-- ====================================
    ——— WRAPPER
    ===================================== -->
    <div class=\"wrapper\">

      <!-- Github Link -->
      <a href=\"https://github.com/tafcoder/sleek-dashboard\"  target=\"_blank\" class=\"github-link\">
        <svg width=\"70\" height=\"70\" viewBox=\"0 0 250 250\" aria-hidden=\"true\">
          <defs>
            <linearGradient id=\"grad1\" x1=\"0%\" y1=\"75%\" x2=\"100%\" y2=\"0%\">
              <stop offset=\"0%\" style=\"stop-color:#896def;stop-opacity:1\" />
              <stop offset=\"100%\" style=\"stop-color:#482271;stop-opacity:1\" />
            </linearGradient>
          </defs>
          <path d=\"M 0,0 L115,115 L115,115 L142,142 L250,250 L250,0 Z\" fill=\"url(#grad1)\"></path>
        </svg>
        <i class=\"mdi mdi-github-circle\"></i>
      </a>




        <!-- ====================================
          ——— LEFT SIDEBAR WITH OUT FOOTER
        ===================================== -->
        <aside class=\"left-sidebar bg-sidebar\">
          <div id=\"sidebar\" class=\"sidebar sidebar-with-footer\">
            <!-- Aplication Brand -->
            <div class=\"app-brand\">
              <a href=\"{{ path('app_admin_dashboard')}}\" title=\"Sleek Dashboard\">
                <svg
                  class=\"brand-icon\"
                  xmlns=\"http://www.w3.org/2000/svg\"
                  preserveAspectRatio=\"xMidYMid\"
                  width=\"30\"
                  height=\"33\"
                  viewBox=\"0 0 30 33\">
                  <g fill=\"none\" fill-rule=\"evenodd\">
                    <path class=\"logo-fill-blue\" fill=\"#7DBCFF\" d=\"M0 4v25l8 4V0zM22 4v25l8 4V0z\" />
                    <path class=\"logo-fill-white\" fill=\"#FFF\" d=\"M11 4v25l8 4V0z\" />
                  </g>
                </svg>

                <span class=\"brand-name text-truncate\">Innova Health</span>
              </a>
            </div>

            <!-- begin sidebar scrollbar -->
            <div class=\"\" data-simplebar style=\"height: 100%;\">
              <!-- sidebar menu -->
              <ul class=\"nav sidebar-inner\" id=\"sidebar-menu\">
                

               
 <!-- <li class=\"section-title\">
                  UI Elements
                </li> -->
                <li class=\"has-sub\">
                  <a class=\"sidenav-item-link\" href=\"javascript:void(0)\" data-toggle=\"collapse\" data-target=\"#offres\"
                    aria-expanded=\"false\" aria-controls=\"offres\">
                    <i class=\"mdi mdi-email-mark-as-unread\"></i>
                    <span class=\"nav-text\">Offres</span> <b class=\"caret\"></b>
                  </a>
                
                 <ul class=\"collapse\" id=\"offres\" data-parent=\"#sidebar-menu\">
    <div class=\"sub-menu\">
        <li>
            <a class=\"sidenav-item-link\" href=\"{{ path('app_offre_ajouter') }}\">
                <span class=\"nav-text\">Ajouter Offre</span>
            </a>
        </li>

        <li>
            <a class=\"sidenav-item-link\" href=\"{{ path('app_offre_liste') }}\">
                <span class=\"nav-text\">Liste des Offres</span>
            </a>
        </li>

        <!-- Nouveau bouton pour la liste des patients -->
        <li>
            <a class=\"sidenav-item-link\" href=\"{{ path('app_offre_listes') }}\">
                <span class=\"nav-text\">Liste des Patients</span>
            </a>
        </li>
        <li>
        <a class=\"sidenav-item-link\" href=\"{{ path('app_offre_statistiques') }}\">
          <span class=\"nav-text\">Statistiques</span>
        </a>
      </li>
    </div>
</ul>
</li>
<!-- <li class=\"section-title\">
                  UI Elements
                </li> -->
                <li class=\"has-sub\">
                  <a class=\"sidenav-item-link\" href=\"javascript:void(0)\" data-toggle=\"collapse\" data-target=\"#rendezVous\"
                    aria-expanded=\"false\" aria-controls=\"rendezVous\">
                    <i class=\"mdi mdi-email-mark-as-unread\"></i>
                    <span class=\"nav-text\">rendezVous</span> <b class=\"caret\"></b>
                  </a>
                
                 <ul class=\"collapse\" id=\"rendezVous\" data-parent=\"#sidebar-menu\">
    <div class=\"sub-menu\">
       

        <li>
            <a class=\"sidenav-item-link\" href=\"{{ path('add_services') }}\">
                <span class=\"nav-text\">Ajouter Services</span>
            </a>
        </li>

        <!-- Nouveau bouton pour la liste des patients -->
        <li>
            <a class=\"sidenav-item-link\" href=\"{{ path('afficherr_rendezVous') }}\">
                <span class=\"nav-text\">Liste des RendezVous</span>
            </a>
        </li>
        <li>
        <a class=\"sidenav-item-link\" href=\"{{ path('app_offre_statistiques') }}\">
          <span class=\"nav-text\">Statistiques</span>
        </a>
      </li>
    </div>
</ul>
</li>
            <li class=\"has-sub \">
                <a class=\"sidenav-item-link\" href=\"javascript:void(0)\" data-toggle=\"collapse\" data-target=\"#formation\"
                  aria-expanded=\"false\" aria-controls=\"formation\">
                  <i class=\"mdi mdi-pencil-box-multiple\"></i>
                  <span class=\"nav-text\">Formations</span> <b class=\"caret\"></b>
                </a>

                <ul class=\"collapse \" id=\"formation\" data-parent=\"#sidebar-menu\">
                  <div class=\"sub-menu\">
                    <li class=\"\">
                      <a class=\"sidenav-item-link\" href=\"{{ path('app_ajouter_formation') }}\">
                        <span class=\"nav-text\">Ajouter une formation</span>
                      </a>
                    </li>

                    <li class=\"\">
                      <a class=\"sidenav-item-link\" href=\"{{ path('app_formation_liste') }}\">
                        <span class=\"nav-text\">Afficher les formations</span>
                      </a>
                    </li>

                    <li class=\"\">
                      <a class=\"sidenav-item-link\" href=\"{{ path('app_inscription_formation_index') }}\">
                        <span class=\"nav-text\">Liste des participants</span>
                      </a>
    
                    <li class=\"\">
                      <a class=\"sidenav-item-link\" href=\"{{ path('app_categorie_new') }}\">
                        <span class=\"nav-text\">Ajouter catègorie</span>
                      </a>
                    </li>

                    <li class=\"\">
                      <a class=\"sidenav-item-link\" href=\"{{ path('app_categorie_index') }}\">
                        <span class=\"nav-text\">Afficher catègorie</span>
                      </a>
                    </li>
                    <li class=\"\">
                <a class=\"sidenav-item-link\" href=\"{{ path('statistiques_bundles') }}\">
                  <span class=\"nav-text\">Statistiques</span>
                </a>
              </li>
                  </div>
                </ul>
              </li>
<!-- <li class=\"section-title\">
                  UI Elements
                </li> -->
                <li class=\"has-sub\">
                  <a class=\"sidenav-item-link\" href=\"javascript:void(0)\" data-toggle=\"collapse\" data-target=\"#Reclamation\"
                    aria-expanded=\"false\" aria-controls=\"Reclamation\">
                    <i class=\"mdi mdi-email-mark-as-unread\"></i>
                    <span class=\"nav-text\">Reclamation</span> <b class=\"caret\"></b>
                  </a>
                
                 <ul class=\"collapse\" id=\"Reclamation\" data-parent=\"#sidebar-menu\">
    <div class=\"sub-menu\">
       

        <li>
            <a class=\"sidenav-item-link\" href=\"{{ path('afficher_reponseAdmin') }}\">
                <span class=\"nav-text\">Afficher les Réponses</span>
            </a>
        </li>

        <!-- Nouveau bouton pour la liste des patients -->
        <li>
            <a class=\"sidenav-item-link\" href=\"{{ path('app_offre_listes') }}\">
                <span class=\"nav-text\">Afficher les réclamations</span>
            </a>
        </li>
       
    </div>
</ul>
</li>
              
                   
                <!-- <li class=\"section-title\">
                  UI Elements
                </li> -->

                <li class=\"has-sub \">
                  <a class=\"sidenav-item-link\" href=\"javascript:void(0)\" data-toggle=\"collapse\" data-target=\"#components\"
                    aria-expanded=\"false\" aria-controls=\"components\">
                    <i class=\"mdi mdi-folder-multiple-outline\"></i>
                    <span class=\"nav-text\">Utilisateurs</span> <b class=\"caret\"></b>
                  </a>

                  <ul class=\"collapse \" id=\"components\" data-parent=\"#sidebar-menu\">
                    <div class=\"sub-menu\">
                      <li class=\"\">
                        <a class=\"sidenav-item-link\" href=\"{{ path('app_admin_users') }}\">
                          <span class=\"nav-text\">Liste des Utilisateurs</span>
                        </a>
                      </li>

                      <li class=\"\">
                        <a class=\"sidenav-item-link\"  href=\"{{ path('app_admin_add_user') }}\">
                          <span class=\"nav-text\">Ajouter utilisateur</span>
                        </a>
                      </li>
                      <li class=\"\">
                        <a class=\"sidenav-item-link\"  href=\"{{ path('app_admin_dashboard') }}\">
                          <span class=\"nav-text\">Statistiques utilisateurs</span>
                        </a>
                      </li>
                      </li>
                     

                <!-- <li class=\"section-title\">
                  Documentation
                </li> -->
              </ul>
            </div>

            <div class=\"sidebar-footer\">
              <hr class=\"separator mb-0\" />
              <div class=\"sidebar-footer-content\">
                <h6 class=\"text-uppercase\">
                  Administrateurs <span class=\"float-right\">{{admin_count*100//total_users}}%</span>
                </h6>

                <div class=\"progress progress-xs\">
      <div class=\"progress-bar active\" style=\"width: {{ (admin_count * 100 // total_users)|number_format(2) }}%;\" role=\"progressbar\"></div>
    </div>

                <h6 class=\"text-uppercase\">
                 Patients <span class=\"float-right\">{{patient_count*100//total_users}}%</span>
                </h6>

                 <div class=\"progress progress-xs\">
      <div class=\"progress-bar progress-bar-warning\" style=\"width: {{ (patient_count * 100 // total_users)|number_format(2) }}%;\" role=\"progressbar\"></div>
    </div>
                <h6 class=\"text-uppercase\">
                 Medecins <span class=\"float-right\">{{medecin_count*100//total_users}}%</span>
                </h6>

                <div class=\"progress progress-xs\">
      <div class=\"progress-bar progress-bar-warning\" style=\"width: {{ (medecin_count * 100 // total_users)|number_format(2) }}%;\" role=\"progressbar\"></div>
    </div>
              </div>
            </div>
          </div>
        </aside>
        


          <!-- ====================================
        ——— PAGE WRAPPER
        ===================================== -->
        <div class=\"page-wrapper\">
          
          <!-- Header -->
          <header class=\"main-header \" id=\"header\">
            <nav class=\"navbar navbar-static-top navbar-expand-lg\">
              <!-- Sidebar toggle button -->
              <button id=\"sidebar-toggler\" class=\"sidebar-toggle\">
                <span class=\"sr-only\">Toggle navigation</span>
              </button>
              <!-- search form -->
              <div class=\"search-form d-none d-lg-inline-block\">
                <div class=\"input-group\">
                  <button type=\"button\" name=\"search\" id=\"search-btn\" class=\"btn btn-flat\">
                    <i class=\"mdi mdi-magnify\"></i>
                  </button>
                  <input type=\"text\" name=\"query\" id=\"search-input\" class=\"form-control\" placeholder=\"'button', 'chart' etc.\"
                    autofocus autocomplete=\"off\" />
                </div>
                <div id=\"search-results-container\">
                  <ul id=\"search-results\"></ul>
                </div>
              </div>

              <div class=\"navbar-right \">
                <ul class=\"nav navbar-nav\">
                  <li class=\"dropdown notifications-menu custom-dropdown\">
                    <button class=\"dropdown-toggle notify-toggler custom-dropdown-toggler\">
                      <i class=\"mdi mdi-bell-outline\"></i>
                    </button>

                    <div class=\"card card-default dropdown-notify dropdown-menu-right mb-0\">
                      <div class=\"card-header card-header-border-bottom px-3\">
                        <h2>Notifications</h2>
                      </div>

                      <div class=\"card-body px-0 py-3\">
                        <ul class=\"nav nav-tabs nav-style-border p-0 justify-content-between\" id=\"myTab\" role=\"tablist\">
                          <li class=\"nav-item mx-3 my-0 py-0\">
                            <a class=\"nav-link active pb-3\" id=\"home2-tab\" data-toggle=\"tab\" href=\"#home2\" role=\"tab\" aria-controls=\"home2\" aria-selected=\"true\">All (11)</a>
                          </li>

                          <li class=\"nav-item mx-3 my-0 py-0\">
                            <a class=\"nav-link pb-3\" id=\"profile2-tab\" data-toggle=\"tab\" href=\"#profile2\" role=\"tab\" aria-controls=\"profile2\" aria-selected=\"false\">Msgs (6)</a>
                          </li>

                          <li class=\"nav-item mx-3 my-0 py-0\">
                            <a class=\"nav-link pb-3\" id=\"contact2-tab\" data-toggle=\"tab\" href=\"#contact2\" role=\"tab\" aria-controls=\"contact2\" aria-selected=\"false\">Others (5)</a>
                          </li>
                        </ul>

                        <div class=\"tab-content\" id=\"myTabContent3\">
                          <div class=\"tab-pane fade show active\" id=\"home2\" role=\"tabpanel\" aria-labelledby=\"home2-tab\">
                            <ul class=\"list-unstyled\" data-simplebar style=\"height: 360px\">
                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">
                                  <div class=\"position-relative mr-3\">
                                    <img class=\"rounded-circle\" src=\"{{ asset('Back/img/user/u2.jpg')}}\" alt=\"Image\">
                                    <span class=\"status away\"></span> 
                                  </div>
                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Aaren</h4>
                                      <p class=\"last-msg\">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nam itaque doloremque odio, eligendi delectus vitae.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 30 min ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification media-active\">
                                  <div class=\"position-relative mr-3\">
                                    <img class=\"rounded-circle\" src=\"{{ asset('Back/img/user/u1.jpg')}}\" alt=\"Image\">
                                    <span class=\"status active\"></span>
                                  </div>
                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Abril</h4>
                                      <p class=\"last-msg\">Donec mattis augue a nisl consequat, nec imperdiet ex rutrum. Fusce et vehicula enim. Sed in enim eu odio vehic.</p>

                                      <span class=\"font-size-12 font-weight-medium text-white\">
                                        <i class=\"mdi mdi-clock-outline\"></i> Just now...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">
                                  <div class=\"position-relative mr-3\">
                                    <img class=\"rounded-circle\" src=\"assets/img/user/u5.jpg\" alt=\"Image\">
                                    <span class=\"status away\"></span>
                                  </div>
                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Emma</h4>
                                      <p class=\"last-msg\">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nam itaque doloremque odio, eligendi delectus vitae.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 1 hrs ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification event-active\">

                                  <div class=\"d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-info text-white\">
                                    <i class=\"mdi mdi-calendar-check font-size-20\"></i>
                                  </div>

                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">New event added</h4>
                                      <p class=\"last-msg font-size-14\">03/Jan/2020 (1pm - 2pm)</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 10 min ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">

                                  <div class=\"d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-warning text-white\">
                                    <i class=\"mdi mdi-chart-areaspline font-size-20\"></i>
                                  </div>

                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Sales report</h4>
                                      <p class=\"last-msg font-size-14\">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nam itaque doloremque odio, eligendi delectus vitae.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 1 hrs ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">

                                  <div class=\"d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-primary text-white\">
                                    <i class=\"mdi mdi-account-multiple-check font-size-20\"></i>
                                  </div>

                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Add request</h4>
                                      <p class=\"last-msg font-size-14\">Add Dany Jones as your contact consequat nec imperdiet ex rutrum. Fusce et vehicula enim. Sed in enim.</p>

                                      <button type=\"button\" class=\"my-1 btn btn-sm btn-success\">Accept</button>
                                      <button type=\"button\" class=\"my-1 btn btn-sm btn-secondary\">Delete</button>

                                      <span class=\"font-size-12 font-weight-medium text-secondary d-block\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 5 min ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">

                                  <div class=\"d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-danger text-white\">
                                    <i class=\"mdi mdi-server-network-off font-size-20\"></i>
                                  </div>

                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Server overloaded</h4>
                                      <p class=\"last-msg font-size-14\">Donec mattis augue a nisl consequat, nec imperdiet ex rutrum. Fusce et vehicula enim. Sed in enim eu odio vehic.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 30 min ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">

                                  <div class=\"d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-purple text-white\">
                                    <i class=\"mdi mdi-playlist-check font-size-20\"></i>
                                  </div>

                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Task complete</h4>
                                      <p class=\"last-msg font-size-14\">Nam ut nisi erat. Ut quis tortor varius, hendrerit arcu quis, congue nisl. In scelerisque, sem ut ve.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 2 hrs ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                            </ul>
                          </div>

                          <div class=\"tab-pane fade\" id=\"profile2\" role=\"tabpanel\" aria-labelledby=\"profile2-tab\">
                            <ul class=\"list-unstyled\" data-simplebar style=\"height: 360px\">
                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">
                                  <div class=\"position-relative mr-3\">
                                    <img class=\"rounded-circle\" src=\"assets/img/user/u6.jpg\" alt=\"Image\">
                                    <span class=\"status away\"></span>
                                  </div>
                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">William</h4>
                                      <p class=\"last-msg\">Donec mattis augue a nisl consequat, nec imperdiet ex rutrum. Fusce et vehicula enim. Sed in enim eu odio vehic.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 1 hrs ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">
                                  <div class=\"position-relative mr-3\">
                                    <img class=\"rounded-circle\" src=\"assets/img/user/u7.jpg\" alt=\"Image\">
                                    <span class=\"status away\"></span>
                                  </div>
                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Camble</h4>
                                      <p class=\"last-msg\">Nam ut nisi erat. Ut quis tortor varius, hendrerit arcu quis, congue nisl. In scelerisque, sem ut ve.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 1 hrs ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification media-active\">
                                  <div class=\"position-relative mr-3\">
                                    <img class=\"rounded-circle\" src=\"assets/img/user/u1.jpg\" alt=\"Image\">
                                    <span class=\"status active\"></span>
                                  </div>
                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Abril</h4>
                                      <p class=\"last-msg\">Donec mattis augue a nisl consequat, nec imperdiet ex rutrum. Fusce et vehicula enim. Sed in enim eu odio vehic.</p>

                                      <span class=\"font-size-12 font-weight-medium text-white\">
                                        <i class=\"mdi mdi-clock-outline\"></i> Just now...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">
                                  <div class=\"position-relative mr-3\">
                                    <img class=\"rounded-circle\" src=\"assets/img/user/u2.jpg\" alt=\"Image\">
                                    <span class=\"status away\"></span>
                                  </div>
                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Aaren</h4>
                                      <p class=\"last-msg\">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nam itaque doloremque odio, eligendi delectus vitae.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 1 hrs ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">
                                  <div class=\"position-relative mr-3\">
                                    <img class=\"rounded-circle\" src=\"assets/img/user/u5.jpg\" alt=\"Image\">
                                    <span class=\"status away\"></span>
                                  </div>
                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Emma</h4>
                                      <p class=\"last-msg\">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nam itaque doloremque odio, eligendi delectus vitae.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 1 hrs ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                            </ul>
                          </div>

                          <div class=\"tab-pane fade\" id=\"contact2\" role=\"tabpanel\" aria-labelledby=\"contact2-tab\">
                            <ul class=\"list-unstyled\" data-simplebar style=\"height: 360px\">
                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification event-active\">

                                  <div class=\"d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-info text-white\">
                                    <i class=\"mdi mdi-calendar-check font-size-20\"></i>
                                  </div>

                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">New event added</h4>
                                      <p class=\"last-msg font-size-14\">03/Jan/2020 (1pm - 2pm)</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 10 min ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">

                                  <div class=\"d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-warning text-white\">
                                    <i class=\"mdi mdi-chart-areaspline font-size-20\"></i>
                                  </div>

                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Sales report</h4>
                                      <p class=\"last-msg font-size-14\">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nam itaque doloremque odio, eligendi delectus vitae.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 1 hrs ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">

                                  <div class=\"d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-primary text-white\">
                                    <i class=\"mdi mdi-account-multiple-check font-size-20\"></i>
                                  </div>

                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Add request</h4>
                                      <p class=\"last-msg font-size-14\">Add Dany Jones as your contact consequat nec imperdiet ex rutrum. Fusce et vehicula enim. Sed in enim.</p>

                                      <button type=\"button\" class=\"my-1 btn btn-sm btn-success\">Accept</button>
                                      <button type=\"button\" class=\"my-1 btn btn-sm btn-secondary\">Delete</button>

                                      <span class=\"font-size-12 font-weight-medium text-secondary d-block\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 5 min ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">

                                  <div class=\"d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-danger text-white\">
                                    <i class=\"mdi mdi-server-network-off font-size-20\"></i>
                                  </div>

                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Server overloaded</h4>
                                      <p class=\"last-msg font-size-14\">Donec mattis augue a nisl consequat, nec imperdiet ex rutrum. Fusce et vehicula enim. Sed in enim eu odio vehic.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 30 min ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>

                              <li>
                                <a href=\"javscript:void(0)\" class=\"media media-message media-notification\">

                                  <div class=\"d-flex rounded-circle align-items-center justify-content-center mr-3 media-icon iconbox-45 bg-purple text-white\">
                                    <i class=\"mdi mdi-playlist-check font-size-20\"></i>
                                  </div>

                                  <div class=\"media-body d-flex justify-content-between\">
                                    <div class=\"message-contents\">
                                      <h4 class=\"title\">Task complete</h4>
                                      <p class=\"last-msg font-size-14\">Nam ut nisi erat. Ut quis tortor varius, hendrerit arcu quis, congue nisl. In scelerisque, sem ut ve.</p>

                                      <span class=\"font-size-12 font-weight-medium text-secondary\">
                                        <i class=\"mdi mdi-clock-outline\"></i> 2 hrs ago...
                                      </span>
                                    </div>
                                  </div>
                                </a>
                              </li>
                            </ul>
                          </div>
                        </div>
                      </div>
                    </div>

                    <ul class=\"dropdown-menu dropdown-menu-right d-none\">
                      <li class=\"dropdown-header\">You have 5 notifications</li>
                      <li>
                        <a href=\"#\">
                          <i class=\"mdi mdi-account-plus\"></i> New user registered
                          <span class=\" font-size-12 d-inline-block float-right\"><i class=\"mdi mdi-clock-outline\"></i> 10 AM</span>
                        </a>
                      </li>
                      <li>
                        <a href=\"#\">
                          <i class=\"mdi mdi-account-remove\"></i> User deleted
                          <span class=\" font-size-12 d-inline-block float-right\"><i class=\"mdi mdi-clock-outline\"></i> 07 AM</span>
                        </a>
                      </li>
                      <li>
                        <a href=\"#\">
                          <i class=\"mdi mdi-chart-areaspline\"></i> Sales report is ready
                          <span class=\" font-size-12 d-inline-block float-right\"><i class=\"mdi mdi-clock-outline\"></i> 12 PM</span>
                        </a>
                      </li>
                      <li>
                        <a href=\"#\">
                          <i class=\"mdi mdi-account-supervisor\"></i> New client
                          <span class=\" font-size-12 d-inline-block float-right\"><i class=\"mdi mdi-clock-outline\"></i> 10 AM</span>
                        </a>
                      </li>
                      <li>
                        <a href=\"#\">
                          <i class=\"mdi mdi-server-network-off\"></i> Server overloaded
                          <span class=\" font-size-12 d-inline-block float-right\"><i class=\"mdi mdi-clock-outline\"></i> 05 AM</span>
                        </a>
                      </li>
                      <li class=\"dropdown-footer\">
                        <a class=\"text-center\" href=\"#\"> View All </a>
                      </li>
                    </ul>
                  </li>
                  <li class=\"right-sidebar-in right-sidebar-2-menu\">
                    <i class=\"mdi mdi-settings mdi-spin\"></i>
                  </li>
                  <!-- User Account -->
                  <li class=\"dropdown user-menu\">
                    <button href=\"#\" class=\"dropdown-toggle nav-link\" data-toggle=\"dropdown\">
                      <img src=\"{{ asset('Back/img/user/user.png')}}\" class=\"user-image\" alt=\"User Image\" />
                      <span class=\"d-none d-lg-inline-block\">{{ user.nom }} {{ user.prenom }}</span>
                    </button>
                    <ul class=\"dropdown-menu dropdown-menu-right\">
                      <!-- User image -->
                      <li class=\"dropdown-header\">
                        <img src=\"{{ asset('Back/img/user/user.png')}}\" class=\"img-circle\" alt=\"User Image\" />
                        <div class=\"d-inline-block\">
                          {{ user.nom }} {{ user.prenom }} <small class=\"pt-1\">{{ user.email }}</small>
                          <small class=\"pt-1\"> {{ user.numerotelephone }}</small>
                        </div>
                      </li>

                     

                      <li class=\"dropdown-footer\">
                     <ul>
        <li><a class=\"mdi mdi-logout\" href=\"{{ path('app_logout') }}\">Log Out</a></li>
    </ul>
</li>
                      
                      
                  </li>
                </ul>
              </div>
            </nav>
          </header>

          
          <!-- ====================================
          ——— CONTENT WRAPPER
          ===================================== -->
          <div class=\"content-wrapper\">
            <div class=\"content\">





\t\t
                  <div id=\"bar_chart\"></div>
    
    <script type=\"text/javascript\" src=\"https://www.gstatic.com/charts/loader.js\"></script>
    <script type=\"text/javascript\">
        {{ gc_draw(barchart, 'bar_chart') }}
    </script>

\t\t<div class=\"row\">
\t\t\t<div class=\"col-xl-8 col-md-12\">
\t\t\t\t
                     <div id=\"line_chart\"></div>
    
    <script type=\"text/javascript\" src=\"https://www.gstatic.com/charts/loader.js\"></script>
    <script type=\"text/javascript\">
        {{ gc_draw(userGrowthData, 'line_chart') }}
    </script>
                    
                        

\t\t\t</div>

\t\t\t  <div id=\"div_chart\"></div>
    
    <script type=\"text/javascript\" src=\"https://www.gstatic.com/charts/loader.js\"></script>
    <script type=\"text/javascript\">
        {{ gc_draw(piechart, 'div_chart') }}
    </script>

    
\t\t</div>

\t\t


\t\t
    </div> <!-- End Content Wrapper -->
    
    
    <!-- Footer -->
    <footer class=\"footer mt-auto\">
      <div class=\"copyright bg-white\">
        <p>
          Copyright &copy; <span id=\"copy-year\"></span> a template by <a class=\"text-primary\" href=\"https://themefisher.com\" target=\"_blank\">Themefisher</a>.
        </p>
      </div>
      <script>
        var d = new Date();
        var year = d.getFullYear();
        document.getElementById(\"copy-year\").innerHTML = year;
      </script>
    </footer>

    </div> <!-- End Page Wrapper -->
  </div> <!-- End Wrapper -->
    <!-- <script type=\"module\">
      import 'https://cdn.jsdelivr.net/npm/@pwabuilder/pwaupdate';
      const el = document.createElement('pwa-update');
      document.body.appendChild(el);
    </script> -->
    <!-- Javascript -->
    <script src=\"{{ asset('Back/plugins/jquery/jquery.min.js')}}\"></script>
    <script src=\"{{ asset('Back/plugins/bootstrap/js/bootstrap.bundle.min.js')}}\"></script>
    <script src=\"{{ asset('Back/plugins/simplebar/simplebar.min.js')}}\"></script>
    <script src=\"{{ asset('Back/plugins/charts/Chart.min.js')}}\"></script>
    <script src=\"{{ asset('Back/js/chart.js')}}\"></script>
    <script src=\"{{ asset('Back/plugins/jvectormap/jquery-jvectormap-2.0.3.min.js')}}\"></script>
    <script src=\"{{ asset('Back/plugins/jvectormap/jquery-jvectormap-world-mill.js')}}\"></script>
    <script src=\"{{ asset('Back/js/vector-map.js')}}\"></script>
    <script src=\"{{ asset('Back/plugins/daterangepicker/moment.min.js')}}\"></script>
    <script src=\"{{ asset('Back/plugins/daterangepicker/daterangepicker.js')}}\"></script>
    <script src=\"{{ asset('Back/js/date-range.js')}}\"></script>
    <script src='\"{{ asset('Back/plugins/toastr/toastr.min.js')}}\"></script>
    <script src=\"assets/js/sleek.js\"></script>
  <link href=\"assets/options/optionswitch.css\" rel=\"stylesheet\">
<script src=\"assets/options/optionswitcher.js\"></script>
<script>
  const userGrowthData = {
    labels: [\"Jan\", \"Feb\", \"Mar\", \"Apr\", \"May\", \"Jun\", \"Jul\", \"Aug\", \"Sep\", \"Oct\", \"Nov\", \"Dec\"],
    datasets: [{
      label: 'Users',
      data: [{{ user_growth_data|join(',') }}], // Données dynamiques
      backgroundColor: 'rgba(75, 192, 192, 0.2)',
      borderColor: 'rgba(75, 192, 192, 1)',
      borderWidth: 1
    }]
  };

  const ctx = document.getElementById('linechart').getContext('2d');
  new Chart(ctx, {
    type: 'line',
    data: userGrowthData,
    options: {
      scales: {
        y: {
          beginAtZero: true
        }
      }
    }
  });
</script>
<script>
  const userTypesData = {
    labels: [\"Admin\", \"Patient\", \"Médecin\"], // Types d'utilisateurs
    datasets: [{
      data: [{{ admin_count }}, {{ patient_count }}, {{ medecin_count }}], // Données dynamiques
      backgroundColor: ['#4c84ff', '#80e1c1', '#8061ef'],
    }]
  };

  const ctx = document.getElementById('doChart').getContext('2d');
  new Chart(ctx, {
    type: 'doughnut',
    data: userTypesData,
  });
</script>

</body>
</html>

", "Back office/index.html.twig", "C:\\Users\\bilel\\Downloads\\InnovaHealth-newbranch\\InnovaHealth-newbranch\\templates\\Back office\\index.html.twig");
    }
}
