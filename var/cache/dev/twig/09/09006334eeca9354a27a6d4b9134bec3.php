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

/* formation/modifierFormation.html.twig */
class __TwigTemplate_d2c0486015387c245f544d0ec36d1c7e extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "formation/modifierFormation.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "formation/modifierFormation.html.twig"));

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
    
    <title>Ecommerce - Sleek Admin Dashboard Template</title>
    <!-- GOOGLE FONTS -->
    <link href=\"https://fonts.googleapis.com/css?family=Montserrat:400,500|Poppins:400,500,600,700|Roboto:400,500\" rel=\"stylesheet\" />

    <link href=\"https://cdn.materialdesignicons.com/4.4.95/css/materialdesignicons.min.css\" rel=\"stylesheet\" />
  
    <!-- PLUGINS CSS STYLE -->
    <link href=\"";
        // line 19
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/simplebar/simplebar.css"), "html", null, true);
        yield "\" rel=\"stylesheet\" />
    <link href=\"";
        // line 20
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/nprogress/nprogress.css"), "html", null, true);
        yield "\" rel=\"stylesheet\" />
  
    <!-- No Extra plugin used -->
    <link href=\"";
        // line 23
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/jvectormap/jquery-jvectormap-2.0.3.css"), "html", null, true);
        yield "\" rel='stylesheet'>
    <link href=\"";
        // line 24
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/daterangepicker/daterangepicker.css"), "html", null, true);
        yield "\" rel='stylesheet'>
    
    <link href=\"";
        // line 26
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/toastr/toastr.min.css"), "html", null, true);
        yield "\" rel='stylesheet'>
    
    <!-- SLEEK CSS -->
    <link id=\"sleek-css\" rel=\"stylesheet\" href=\"";
        // line 29
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/css/sleek.css"), "html", null, true);
        yield "\" />
  
    <!-- FAVICON -->
    <link href=\"";
        // line 32
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/img/favicon.png"), "html", null, true);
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
        // line 42
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/nprogress/nprogress.js"), "html", null, true);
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
        // line 79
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
              <li class=\"has-sub active expand\">
                <a class=\"sidenav-item-link\" href=\"javascript:void(0)\" data-toggle=\"collapse\" data-target=\"#dashboard\"
                  aria-expanded=\"false\" aria-controls=\"dashboard\">
                  <i class=\"mdi mdi-view-dashboard-outline\"></i>
                  <span class=\"nav-text\">Dashboard</span> 
                </a>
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
        // line 119
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_ajouter_formation");
        yield "\">
                        <span class=\"nav-text\">Ajouter une formation</span>
                      </a>
                    </li>

                    <li class=\"\">
                      <a class=\"sidenav-item-link\" href=\"";
        // line 125
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_formation_liste");
        yield "\">
                        <span class=\"nav-text\">Afficher les formations</span>
                      </a>
                    </li>

                    <li class=\"\">
                      <a class=\"sidenav-item-link\" href=\"";
        // line 131
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_inscription_formation_index");
        yield "\">
                        <span class=\"nav-text\">Liste des participants</span>
                      </a>
    
                    <li class=\"\">
                      <a class=\"sidenav-item-link\" href=\"";
        // line 136
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_categorie_new");
        yield "\">
                        <span class=\"nav-text\">Ajouter catègorie</span>
                      </a>
                    </li>

                    <li class=\"\">
                      <a class=\"sidenav-item-link\" href=\"";
        // line 142
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_categorie_index");
        yield "\">
                        <span class=\"nav-text\">Afficher catègorie</span>
                      </a>
                    </li>
                    <li class=\"\">
                <a class=\"sidenav-item-link\" href=\"";
        // line 147
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("statistiques_bundles");
        yield "\">
                  <span class=\"nav-text\">Statistiques</span>
                </a>
              </li>
                  </div>
                </ul>
              </li>

              
                   
             
                
          

            <div class=\"sidebar-footer\">
              <hr class=\"separator mb-0\" />
              <div class=\"sidebar-footer-content\">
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
                <!-- User Account -->
                <li class=\"dropdown user-menu\">
                  <button href=\"#\" class=\"dropdown-toggle nav-link\" data-toggle=\"dropdown\">
                    <img src=\"";
        // line 200
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/img/user/user.png"), "html", null, true);
        yield "\" class=\"user-image\" alt=\"User Image\" />
                    <span class=\"d-none d-lg-inline-block\">Ela Tebourbi</span>
                  </button>
                  <ul class=\"dropdown-menu dropdown-menu-right\">
                    <!-- User image -->
                    <li class=\"dropdown-header\">
                      <img src=\"";
        // line 206
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/img/user/user.png"), "html", null, true);
        yield "\" class=\"img-circle\" alt=\"User Image\" />
                      <div class=\"d-inline-block\">
                        Ela Tebourbi <small class=\"pt-1\">iamabdus@gmail.com</small>
                      </div>
                    </li>

                    <li>
                      <a href=\"#\">
                        <i class=\"mdi mdi-account\"></i> My Profile
                      </a>
                    </li>
                    <li>
                      <a href=\"#\">
                        <i class=\"mdi mdi-email\"></i> Message
                      </a>
                    </li>
                    <li>
                      <a href=\"#\"> <i class=\"mdi mdi-diamond-stone\"></i> Projects </a>
                    </li>
                    <li class=\"right-sidebar-in\">
                      <a href=\"javascript:0\"> <i class=\"mdi mdi-settings\"></i> Setting </a>
                    </li>

                    <li class=\"dropdown-footer\">
                      <a href=\"#\"> <i class=\"mdi mdi-logout\"></i> Log Out </a>
                    </li>
                  </ul>
                </li>
              </ul>
            </div>
          </nav>
        </header>


  <body>
    <div class=\"container mt-5\">
      <h1>Modifier la Formation</h1>

      <form method=\"post\" action=\"";
        // line 244
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_formation_modifier", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["formation"]) || array_key_exists("formation", $context) ? $context["formation"] : (function () { throw new RuntimeError('Variable "formation" does not exist.', 244, $this->source); })()), "id", [], "any", false, false, false, 244)]), "html", null, true);
        yield "\" enctype=\"multipart/form-data\" novalidate class=\"form-horizontal\">

        <!-- Titre -->
        <div class=\"form-group row\">
          <label class=\"col-sm-3 col-form-label text-right\">Titre de la formation</label>
          <div class=\"col-sm-9\">
            <input type=\"text\" class=\"form-control\" name=\"Titre\" placeholder=\"Titre de la formation\" value=\"";
        // line 250
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["formation"]) || array_key_exists("formation", $context) ? $context["formation"] : (function () { throw new RuntimeError('Variable "formation" does not exist.', 250, $this->source); })()), "Titre", [], "any", false, false, false, 250), "html", null, true);
        yield "\">
            ";
        // line 251
        if ($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 251, $this->source); })()), "Titre", [], "any", false, false, false, 251), 'errors')) {
            // line 252
            yield "              <small class=\"form-text text-muted\">";
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 252, $this->source); })()), "Titre", [], "any", false, false, false, 252), 'errors');
            yield "</small>
            ";
        }
        // line 254
        yield "          </div>
        </div>

        <!-- Description -->
        <div class=\"form-group row\">
          <label class=\"col-sm-3 col-form-label text-right\">Description de la formation</label>
          <div class=\"col-sm-9\">
            <textarea class=\"form-control\" rows=\"3\" name=\"Description\" placeholder=\"Description de la formation\">";
        // line 261
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["formation"]) || array_key_exists("formation", $context) ? $context["formation"] : (function () { throw new RuntimeError('Variable "formation" does not exist.', 261, $this->source); })()), "Description", [], "any", false, false, false, 261), "html", null, true);
        yield "</textarea>
            ";
        // line 262
        if ($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 262, $this->source); })()), "Description", [], "any", false, false, false, 262), 'errors')) {
            // line 263
            yield "              <small class=\"form-text text-muted\">";
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 263, $this->source); })()), "Description", [], "any", false, false, false, 263), 'errors');
            yield "</small>
            ";
        }
        // line 265
        yield "          </div>
        </div>

       <!-- Date Début et Fin -->
<div class=\"form-group row\">
  <label class=\"col-sm-3 col-form-label text-right\">Date de début</label>
  <div class=\"col-sm-3\">
    <input type=\"date\" class=\"form-control\" name=\"dateDebut\" value=\"";
        // line 272
        yield ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["formation"]) || array_key_exists("formation", $context) ? $context["formation"] : (function () { throw new RuntimeError('Variable "formation" does not exist.', 272, $this->source); })()), "dateDebut", [], "any", false, false, false, 272)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["formation"]) || array_key_exists("formation", $context) ? $context["formation"] : (function () { throw new RuntimeError('Variable "formation" does not exist.', 272, $this->source); })()), "dateDebut", [], "any", false, false, false, 272), "Y-m-d"), "html", null, true)) : (""));
        yield "\">
    ";
        // line 273
        if ($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 273, $this->source); })()), "dateDebut", [], "any", false, false, false, 273), 'errors')) {
            // line 274
            yield "      <small class=\"form-text text-danger\">";
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 274, $this->source); })()), "dateDebut", [], "any", false, false, false, 274), 'errors');
            yield "</small>
    ";
        }
        // line 276
        yield "  </div>
  <label class=\"col-sm-3 col-form-label text-right\">Date de fin</label>
  <div class=\"col-sm-3\">
    <input type=\"date\" class=\"form-control\" name=\"dateFin\" value=\"";
        // line 279
        yield ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["formation"]) || array_key_exists("formation", $context) ? $context["formation"] : (function () { throw new RuntimeError('Variable "formation" does not exist.', 279, $this->source); })()), "dateFin", [], "any", false, false, false, 279)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["formation"]) || array_key_exists("formation", $context) ? $context["formation"] : (function () { throw new RuntimeError('Variable "formation" does not exist.', 279, $this->source); })()), "dateFin", [], "any", false, false, false, 279), "Y-m-d"), "html", null, true)) : (""));
        yield "\">
    ";
        // line 280
        if ($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 280, $this->source); })()), "dateFin", [], "any", false, false, false, 280), 'errors')) {
            // line 281
            yield "      <small class=\"form-text text-danger\">";
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 281, $this->source); })()), "dateFin", [], "any", false, false, false, 281), 'errors');
            yield "</small>
    ";
        }
        // line 283
        yield "  </div>
</div>


        <!-- Lieu -->
        <div class=\"form-group row\">
          <label class=\"col-sm-3 col-form-label text-right\">Lieu de la formation</label>
          <div class=\"col-sm-9\">
            <input type=\"text\" class=\"form-control\" name=\"lieu\" placeholder=\"Lieu de la formation\" value=\"";
        // line 291
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["formation"]) || array_key_exists("formation", $context) ? $context["formation"] : (function () { throw new RuntimeError('Variable "formation" does not exist.', 291, $this->source); })()), "lieu", [], "any", false, false, false, 291), "html", null, true);
        yield "\">
            ";
        // line 292
        if ($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 292, $this->source); })()), "lieu", [], "any", false, false, false, 292), 'errors')) {
            // line 293
            yield "              <small class=\"form-text text-muted\">";
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 293, $this->source); })()), "lieu", [], "any", false, false, false, 293), 'errors');
            yield "</small>
            ";
        }
        // line 295
        yield "          </div>
        </div>

        <!-- Prix -->
        <div class=\"form-group row\">
          <label class=\"col-sm-3 col-form-label text-right\">Prix de la formation</label>
          <div class=\"col-sm-9\">
            <input type=\"text\" class=\"form-control\" name=\"prix\" placeholder=\"Prix de la formation\" value=\"";
        // line 302
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["formation"]) || array_key_exists("formation", $context) ? $context["formation"] : (function () { throw new RuntimeError('Variable "formation" does not exist.', 302, $this->source); })()), "prix", [], "any", false, false, false, 302), "html", null, true);
        yield "\">
            ";
        // line 303
        if ($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 303, $this->source); })()), "prix", [], "any", false, false, false, 303), 'errors')) {
            // line 304
            yield "              <small class=\"form-text text-muted\">";
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 304, $this->source); })()), "prix", [], "any", false, false, false, 304), 'errors');
            yield "</small>
            ";
        }
        // line 306
        yield "          </div>
        </div>

        <!-- Categorie -->
        <div class=\"form-group row\">
          <label class=\"col-sm-3 col-form-label text-right\">Catégorie</label>
          <div class=\"col-sm-9\">
            <input type=\"text\" class=\"form-control\" name=\"categorie\" placeholder=\"Catégorie\" value=\"";
        // line 313
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["formation"]) || array_key_exists("formation", $context) ? $context["formation"] : (function () { throw new RuntimeError('Variable "formation" does not exist.', 313, $this->source); })()), "categorie", [], "any", false, false, false, 313), "html", null, true);
        yield "\">
            ";
        // line 314
        if ($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 314, $this->source); })()), "categorie", [], "any", false, false, false, 314), 'errors')) {
            // line 315
            yield "              <small class=\"form-text text-muted\">";
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 315, $this->source); })()), "categorie", [], "any", false, false, false, 315), 'errors');
            yield "</small>
            ";
        }
        // line 317
        yield "          </div>
        </div>

        <!-- Image Actuelle et Nouvelle Image -->
        <div class=\"form-group row\">
          <label class=\"col-sm-3 col-form-label text-right\">Image actuelle</label>
          <div class=\"col-sm-9\">
            ";
        // line 324
        if (CoreExtension::getAttribute($this->env, $this->source, (isset($context["formation"]) || array_key_exists("formation", $context) ? $context["formation"] : (function () { throw new RuntimeError('Variable "formation" does not exist.', 324, $this->source); })()), "image", [], "any", false, false, false, 324)) {
            // line 325
            yield "              <img src=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("uploads/" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["formation"]) || array_key_exists("formation", $context) ? $context["formation"] : (function () { throw new RuntimeError('Variable "formation" does not exist.', 325, $this->source); })()), "image", [], "any", false, false, false, 325))), "html", null, true);
            yield "\" alt=\"Image de la formation\" style=\"width: 100px; height: auto;\">
            ";
        } else {
            // line 327
            yield "              <p>Aucune image téléchargée.</p>
            ";
        }
        // line 329
        yield "          </div>
        </div>

        <div class=\"form-group row\">
          <label class=\"col-sm-3 col-form-label text-right\">Nouvelle Image</label>
          <div class=\"col-sm-9\">
            <input type=\"file\" class=\"form-control\" name=\"image\">
            ";
        // line 336
        if ($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 336, $this->source); })()), "image", [], "any", false, false, false, 336), 'errors')) {
            // line 337
            yield "              <small class=\"form-text text-muted\">";
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 337, $this->source); })()), "image", [], "any", false, false, false, 337), 'errors');
            yield "</small>
            ";
        }
        // line 339
        yield "          </div>
        </div>

        <!-- Boutons -->
        <div class=\"form-group row\">
          <div class=\"col-sm-12 text-right\">
            <button type=\"submit\" class=\"btn btn-primary\">Modifier</button>
            <button type=\"button\" class=\"btn btn-secondary\" onclick=\"window.location.href='";
        // line 346
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_formation_liste");
        yield "'\">Annuler</button>
          </div>
        </div>

      </form>
    </div>

    <!-- Bootstrap JS & jQuery -->
   
    <!-- Javascript -->
    <script src=\"";
        // line 356
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/jquery/jquery.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 357
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/bootstrap/js/bootstrap.bundle.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 358
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/simplebar/simplebar.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 359
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/charts/Chart.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 360
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/js/chart.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 361
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/jvectormap/jquery-jvectormap-2.0.3.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 362
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/jvectormap/jquery-jvectormap-world-mill.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 363
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/js/vector-map.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 364
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/daterangepicker/moment.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 365
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/daterangepicker/daterangepicker.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 366
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/js/date-range.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 367
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/toastr/toastr.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 368
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/js/sleek.js"), "html", null, true);
        yield "\"></script>
    <link href=\"";
        // line 369
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/options/optionswitch.css"), "html", null, true);
        yield "\" rel=\"stylesheet\">
    <script src=\"";
        // line 370
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/options/optionswitcher.js"), "html", null, true);
        yield "\"></script>
  </body>
</html>";
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "formation/modifierFormation.html.twig";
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
        return array (  604 => 370,  600 => 369,  596 => 368,  592 => 367,  588 => 366,  584 => 365,  580 => 364,  576 => 363,  572 => 362,  568 => 361,  564 => 360,  560 => 359,  556 => 358,  552 => 357,  548 => 356,  535 => 346,  526 => 339,  520 => 337,  518 => 336,  509 => 329,  505 => 327,  499 => 325,  497 => 324,  488 => 317,  482 => 315,  480 => 314,  476 => 313,  467 => 306,  461 => 304,  459 => 303,  455 => 302,  446 => 295,  440 => 293,  438 => 292,  434 => 291,  424 => 283,  418 => 281,  416 => 280,  412 => 279,  407 => 276,  401 => 274,  399 => 273,  395 => 272,  386 => 265,  380 => 263,  378 => 262,  374 => 261,  365 => 254,  359 => 252,  357 => 251,  353 => 250,  344 => 244,  303 => 206,  294 => 200,  238 => 147,  230 => 142,  221 => 136,  213 => 131,  204 => 125,  195 => 119,  152 => 79,  112 => 42,  99 => 32,  93 => 29,  87 => 26,  82 => 24,  78 => 23,  72 => 20,  68 => 19,  48 => 1,);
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
    
    <title>Ecommerce - Sleek Admin Dashboard Template</title>
    <!-- GOOGLE FONTS -->
    <link href=\"https://fonts.googleapis.com/css?family=Montserrat:400,500|Poppins:400,500,600,700|Roboto:400,500\" rel=\"stylesheet\" />

    <link href=\"https://cdn.materialdesignicons.com/4.4.95/css/materialdesignicons.min.css\" rel=\"stylesheet\" />
  
    <!-- PLUGINS CSS STYLE -->
    <link href=\"{{ asset('back-office/plugins/simplebar/simplebar.css')}}\" rel=\"stylesheet\" />
    <link href=\"{{ asset('back-office/plugins/nprogress/nprogress.css')}}\" rel=\"stylesheet\" />
  
    <!-- No Extra plugin used -->
    <link href=\"{{ asset('back-office/plugins/jvectormap/jquery-jvectormap-2.0.3.css')}}\" rel='stylesheet'>
    <link href=\"{{ asset('back-office/plugins/daterangepicker/daterangepicker.css')}}\" rel='stylesheet'>
    
    <link href=\"{{ asset('back-office/plugins/toastr/toastr.min.css')}}\" rel='stylesheet'>
    
    <!-- SLEEK CSS -->
    <link id=\"sleek-css\" rel=\"stylesheet\" href=\"{{ asset('back-office/css/sleek.css')}}\" />
  
    <!-- FAVICON -->
    <link href=\"{{ asset('back-office/img/favicon.png')}}\" rel=\"shortcut icon\" />
  
    <!--
      HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries
    -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src=\"https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js\"></script>
      <script src=\"https://oss.maxcdn.com/respond/1.4.2/respond.min.js\"></script>
    <![endif]-->
    <script src=\"{{ asset('back-office/plugins/nprogress/nprogress.js')}}\"></script>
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
              <li class=\"has-sub active expand\">
                <a class=\"sidenav-item-link\" href=\"javascript:void(0)\" data-toggle=\"collapse\" data-target=\"#dashboard\"
                  aria-expanded=\"false\" aria-controls=\"dashboard\">
                  <i class=\"mdi mdi-view-dashboard-outline\"></i>
                  <span class=\"nav-text\">Dashboard</span> 
                </a>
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

              
                   
             
                
          

            <div class=\"sidebar-footer\">
              <hr class=\"separator mb-0\" />
              <div class=\"sidebar-footer-content\">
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
                <!-- User Account -->
                <li class=\"dropdown user-menu\">
                  <button href=\"#\" class=\"dropdown-toggle nav-link\" data-toggle=\"dropdown\">
                    <img src=\"{{ asset('back-office/img/user/user.png')}}\" class=\"user-image\" alt=\"User Image\" />
                    <span class=\"d-none d-lg-inline-block\">Ela Tebourbi</span>
                  </button>
                  <ul class=\"dropdown-menu dropdown-menu-right\">
                    <!-- User image -->
                    <li class=\"dropdown-header\">
                      <img src=\"{{ asset('back-office/img/user/user.png')}}\" class=\"img-circle\" alt=\"User Image\" />
                      <div class=\"d-inline-block\">
                        Ela Tebourbi <small class=\"pt-1\">iamabdus@gmail.com</small>
                      </div>
                    </li>

                    <li>
                      <a href=\"#\">
                        <i class=\"mdi mdi-account\"></i> My Profile
                      </a>
                    </li>
                    <li>
                      <a href=\"#\">
                        <i class=\"mdi mdi-email\"></i> Message
                      </a>
                    </li>
                    <li>
                      <a href=\"#\"> <i class=\"mdi mdi-diamond-stone\"></i> Projects </a>
                    </li>
                    <li class=\"right-sidebar-in\">
                      <a href=\"javascript:0\"> <i class=\"mdi mdi-settings\"></i> Setting </a>
                    </li>

                    <li class=\"dropdown-footer\">
                      <a href=\"#\"> <i class=\"mdi mdi-logout\"></i> Log Out </a>
                    </li>
                  </ul>
                </li>
              </ul>
            </div>
          </nav>
        </header>


  <body>
    <div class=\"container mt-5\">
      <h1>Modifier la Formation</h1>

      <form method=\"post\" action=\"{{ path('app_formation_modifier', {'id': formation.id}) }}\" enctype=\"multipart/form-data\" novalidate class=\"form-horizontal\">

        <!-- Titre -->
        <div class=\"form-group row\">
          <label class=\"col-sm-3 col-form-label text-right\">Titre de la formation</label>
          <div class=\"col-sm-9\">
            <input type=\"text\" class=\"form-control\" name=\"Titre\" placeholder=\"Titre de la formation\" value=\"{{ formation.Titre }}\">
            {% if form_errors(form.Titre) %}
              <small class=\"form-text text-muted\">{{ form_errors(form.Titre) }}</small>
            {% endif %}
          </div>
        </div>

        <!-- Description -->
        <div class=\"form-group row\">
          <label class=\"col-sm-3 col-form-label text-right\">Description de la formation</label>
          <div class=\"col-sm-9\">
            <textarea class=\"form-control\" rows=\"3\" name=\"Description\" placeholder=\"Description de la formation\">{{ formation.Description }}</textarea>
            {% if form_errors(form.Description) %}
              <small class=\"form-text text-muted\">{{ form_errors(form.Description) }}</small>
            {% endif %}
          </div>
        </div>

       <!-- Date Début et Fin -->
<div class=\"form-group row\">
  <label class=\"col-sm-3 col-form-label text-right\">Date de début</label>
  <div class=\"col-sm-3\">
    <input type=\"date\" class=\"form-control\" name=\"dateDebut\" value=\"{{ formation.dateDebut ? formation.dateDebut|date('Y-m-d') : '' }}\">
    {% if form_errors(form.dateDebut) %}
      <small class=\"form-text text-danger\">{{ form_errors(form.dateDebut) }}</small>
    {% endif %}
  </div>
  <label class=\"col-sm-3 col-form-label text-right\">Date de fin</label>
  <div class=\"col-sm-3\">
    <input type=\"date\" class=\"form-control\" name=\"dateFin\" value=\"{{ formation.dateFin ? formation.dateFin|date('Y-m-d') : '' }}\">
    {% if form_errors(form.dateFin) %}
      <small class=\"form-text text-danger\">{{ form_errors(form.dateFin) }}</small>
    {% endif %}
  </div>
</div>


        <!-- Lieu -->
        <div class=\"form-group row\">
          <label class=\"col-sm-3 col-form-label text-right\">Lieu de la formation</label>
          <div class=\"col-sm-9\">
            <input type=\"text\" class=\"form-control\" name=\"lieu\" placeholder=\"Lieu de la formation\" value=\"{{ formation.lieu }}\">
            {% if form_errors(form.lieu) %}
              <small class=\"form-text text-muted\">{{ form_errors(form.lieu) }}</small>
            {% endif %}
          </div>
        </div>

        <!-- Prix -->
        <div class=\"form-group row\">
          <label class=\"col-sm-3 col-form-label text-right\">Prix de la formation</label>
          <div class=\"col-sm-9\">
            <input type=\"text\" class=\"form-control\" name=\"prix\" placeholder=\"Prix de la formation\" value=\"{{ formation.prix }}\">
            {% if form_errors(form.prix) %}
              <small class=\"form-text text-muted\">{{ form_errors(form.prix) }}</small>
            {% endif %}
          </div>
        </div>

        <!-- Categorie -->
        <div class=\"form-group row\">
          <label class=\"col-sm-3 col-form-label text-right\">Catégorie</label>
          <div class=\"col-sm-9\">
            <input type=\"text\" class=\"form-control\" name=\"categorie\" placeholder=\"Catégorie\" value=\"{{ formation.categorie }}\">
            {% if form_errors(form.categorie) %}
              <small class=\"form-text text-muted\">{{ form_errors(form.categorie) }}</small>
            {% endif %}
          </div>
        </div>

        <!-- Image Actuelle et Nouvelle Image -->
        <div class=\"form-group row\">
          <label class=\"col-sm-3 col-form-label text-right\">Image actuelle</label>
          <div class=\"col-sm-9\">
            {% if formation.image %}
              <img src=\"{{ asset('uploads/' ~ formation.image) }}\" alt=\"Image de la formation\" style=\"width: 100px; height: auto;\">
            {% else %}
              <p>Aucune image téléchargée.</p>
            {% endif %}
          </div>
        </div>

        <div class=\"form-group row\">
          <label class=\"col-sm-3 col-form-label text-right\">Nouvelle Image</label>
          <div class=\"col-sm-9\">
            <input type=\"file\" class=\"form-control\" name=\"image\">
            {% if form_errors(form.image) %}
              <small class=\"form-text text-muted\">{{ form_errors(form.image) }}</small>
            {% endif %}
          </div>
        </div>

        <!-- Boutons -->
        <div class=\"form-group row\">
          <div class=\"col-sm-12 text-right\">
            <button type=\"submit\" class=\"btn btn-primary\">Modifier</button>
            <button type=\"button\" class=\"btn btn-secondary\" onclick=\"window.location.href='{{ path('app_formation_liste') }}'\">Annuler</button>
          </div>
        </div>

      </form>
    </div>

    <!-- Bootstrap JS & jQuery -->
   
    <!-- Javascript -->
    <script src=\"{{ asset('back-office/plugins/jquery/jquery.min.js')}}\"></script>
    <script src=\"{{ asset('back-office/plugins/bootstrap/js/bootstrap.bundle.min.js')}}\"></script>
    <script src=\"{{ asset('back-office/plugins/simplebar/simplebar.min.js')}}\"></script>
    <script src=\"{{ asset('back-office/plugins/charts/Chart.min.js')}}\"></script>
    <script src=\"{{ asset('back-office/js/chart.js')}}\"></script>
    <script src=\"{{ asset('back-office/plugins/jvectormap/jquery-jvectormap-2.0.3.min.js')}}\"></script>
    <script src=\"{{ asset('back-office/plugins/jvectormap/jquery-jvectormap-world-mill.js')}}\"></script>
    <script src=\"{{ asset('back-office/js/vector-map.js')}}\"></script>
    <script src=\"{{ asset('back-office/plugins/daterangepicker/moment.min.js')}}\"></script>
    <script src=\"{{ asset('back-office/plugins/daterangepicker/daterangepicker.js')}}\"></script>
    <script src=\"{{ asset('back-office/js/date-range.js')}}\"></script>
    <script src=\"{{ asset('back-office/plugins/toastr/toastr.min.js')}}\"></script>
    <script src=\"{{ asset('back-office/js/sleek.js')}}\"></script>
    <link href=\"{{ asset('back-office/options/optionswitch.css')}}\" rel=\"stylesheet\">
    <script src=\"{{ asset('back-office/options/optionswitcher.js')}}\"></script>
  </body>
</html>", "formation/modifierFormation.html.twig", "C:\\Users\\Dhia\\Downloads\\InnovaHealth-int\\InnovaHealth-int\\templates\\formation\\modifierFormation.html.twig");
    }
}
