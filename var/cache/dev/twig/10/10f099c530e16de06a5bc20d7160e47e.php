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

/* formation/ajouterFormation.html.twig */
class __TwigTemplate_8a5b0f2dee2cd9786c0ca87bb69060fd extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "formation/ajouterFormation.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "formation/ajouterFormation.html.twig"));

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

        <!-- ====================================
          ——— CONTENT WRAPPER
        ===================================== -->
        <div class=\"content-wrapper\">
          <div class=\"content\">
            <div class=\"row\">
              <div class=\"col-12\">
                <div class=\"card card-default\">
                  <div class=\"card-header card-header-border-bottom\">
                    <h2>Ajouter une Formation</h2>
                  </div>
                  <div class=\"card-body\">
                    ";
        // line 251
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 251, $this->source); })()), 'form_start', ["attr" => ["novalidate" => "novalidate"]]);
        yield "

                    <!-- Titre -->
                    <div class=\"form-group row\">
                      <label class=\"col-sm-3 col-form-label text-right\">";
        // line 255
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 255, $this->source); })()), "Titre", [], "any", false, false, false, 255), 'label');
        yield "</label>
                      <div class=\"col-sm-9\">
                        ";
        // line 257
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 257, $this->source); })()), "Titre", [], "any", false, false, false, 257), 'widget', ["attr" => ["class" => "form-control", "placeholder" => "Titre de la formation"]]);
        yield "
                        ";
        // line 258
        if ( !Twig\Extension\CoreExtension::testEmpty($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 258, $this->source); })()), "Titre", [], "any", false, false, false, 258), 'errors'))) {
            // line 259
            yield "                          <small class=\"form-text text-muted\">";
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 259, $this->source); })()), "Titre", [], "any", false, false, false, 259), 'errors');
            yield "</small>
                        ";
        }
        // line 261
        yield "                      </div>
                    </div>

                    <!-- Description -->
                    <div class=\"form-group row\">
                      <label class=\"col-sm-3 col-form-label text-right\">";
        // line 266
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 266, $this->source); })()), "Description", [], "any", false, false, false, 266), 'label');
        yield "</label>
                      <div class=\"col-sm-9\">
                        ";
        // line 268
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 268, $this->source); })()), "Description", [], "any", false, false, false, 268), 'widget', ["attr" => ["class" => "form-control", "rows" => 3, "placeholder" => "Description de la formation"]]);
        yield "
                        ";
        // line 269
        if ( !Twig\Extension\CoreExtension::testEmpty($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 269, $this->source); })()), "Description", [], "any", false, false, false, 269), 'errors'))) {
            // line 270
            yield "                          <small class=\"form-text text-muted\">";
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 270, $this->source); })()), "Description", [], "any", false, false, false, 270), 'errors');
            yield "</small>
                        ";
        }
        // line 272
        yield "                      </div>
                    </div>

                    <!-- Date Début et Fin -->
                    <div class=\"form-group row\">
                      <label class=\"col-sm-3 col-form-label text-right\">";
        // line 277
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 277, $this->source); })()), "dateDebut", [], "any", false, false, false, 277), 'label');
        yield "</label>
                      <div class=\"col-sm-3\">
                        ";
        // line 279
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 279, $this->source); })()), "dateDebut", [], "any", false, false, false, 279), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
                        ";
        // line 280
        if ( !Twig\Extension\CoreExtension::testEmpty($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 280, $this->source); })()), "dateDebut", [], "any", false, false, false, 280), 'errors'))) {
            // line 281
            yield "                          <small class=\"form-text text-danger\">";
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 281, $this->source); })()), "dateDebut", [], "any", false, false, false, 281), 'errors');
            yield "</small>
                        ";
        }
        // line 283
        yield "                      </div>
                      <label class=\"col-sm-3 col-form-label text-right\">";
        // line 284
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 284, $this->source); })()), "dateFin", [], "any", false, false, false, 284), 'label');
        yield "</label>
                      <div class=\"col-sm-3\">
                        ";
        // line 286
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 286, $this->source); })()), "dateFin", [], "any", false, false, false, 286), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
                        ";
        // line 287
        if ( !Twig\Extension\CoreExtension::testEmpty($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 287, $this->source); })()), "dateFin", [], "any", false, false, false, 287), 'errors'))) {
            // line 288
            yield "                          <small class=\"form-text text-danger\">";
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 288, $this->source); })()), "dateFin", [], "any", false, false, false, 288), 'errors');
            yield "</small>
                        ";
        }
        // line 290
        yield "                      </div>
                    </div>

                    <!-- Lieu -->
                    <div class=\"form-group row\">
                      <label class=\"col-sm-3 col-form-label text-right\">";
        // line 295
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 295, $this->source); })()), "lieu", [], "any", false, false, false, 295), 'label');
        yield "</label>
                      <div class=\"col-sm-9\">
                        ";
        // line 297
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 297, $this->source); })()), "lieu", [], "any", false, false, false, 297), 'widget', ["attr" => ["class" => "form-control", "placeholder" => "Lieu de la formation"]]);
        yield "
                        ";
        // line 298
        if ( !Twig\Extension\CoreExtension::testEmpty($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 298, $this->source); })()), "lieu", [], "any", false, false, false, 298), 'errors'))) {
            // line 299
            yield "                          <small class=\"form-text text-muted\">";
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 299, $this->source); })()), "lieu", [], "any", false, false, false, 299), 'errors');
            yield "</small>
                        ";
        }
        // line 301
        yield "                      </div>
                    </div>

                    <!-- Prix -->
                    <div class=\"form-group row\">
                      <label class=\"col-sm-3 col-form-label text-right\">";
        // line 306
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 306, $this->source); })()), "prix", [], "any", false, false, false, 306), 'label');
        yield "</label>
                      <div class=\"col-sm-9\">
                        ";
        // line 308
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 308, $this->source); })()), "prix", [], "any", false, false, false, 308), 'widget', ["attr" => ["class" => "form-control", "placeholder" => "Prix de la formation"]]);
        yield "
                        ";
        // line 309
        if ( !Twig\Extension\CoreExtension::testEmpty($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 309, $this->source); })()), "prix", [], "any", false, false, false, 309), 'errors'))) {
            // line 310
            yield "                          <small class=\"form-text text-muted\">";
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 310, $this->source); })()), "prix", [], "any", false, false, false, 310), 'errors');
            yield "</small>
                        ";
        }
        // line 312
        yield "                      </div>
                    </div>

                    <!-- Categorie -->
                    <div class=\"form-group row\">
                      <label class=\"col-sm-3 col-form-label text-right\">";
        // line 317
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 317, $this->source); })()), "categorie", [], "any", false, false, false, 317), 'label');
        yield "</label>
                      <div class=\"col-sm-9\">
                        ";
        // line 319
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 319, $this->source); })()), "categorie", [], "any", false, false, false, 319), 'widget', ["attr" => ["class" => "form-control", "placeholder" => "Categorie"]]);
        yield "
                        ";
        // line 320
        if ( !Twig\Extension\CoreExtension::testEmpty($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 320, $this->source); })()), "categorie", [], "any", false, false, false, 320), 'errors'))) {
            // line 321
            yield "                          <small class=\"form-text text-muted\">";
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 321, $this->source); })()), "categorie", [], "any", false, false, false, 321), 'errors');
            yield "</small>
                        ";
        }
        // line 323
        yield "                      </div>
                    </div>

                    <!-- Image -->
                    <div class=\"form-group row\">
                      <label class=\"col-sm-3 col-form-label text-right\">";
        // line 328
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 328, $this->source); })()), "image", [], "any", false, false, false, 328), 'label');
        yield "</label>
                      <div class=\"col-sm-9\">
                        ";
        // line 330
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 330, $this->source); })()), "image", [], "any", false, false, false, 330), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
                        ";
        // line 331
        if ( !Twig\Extension\CoreExtension::testEmpty($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 331, $this->source); })()), "image", [], "any", false, false, false, 331), 'errors'))) {
            // line 332
            yield "                          <small class=\"form-text text-danger\">";
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 332, $this->source); })()), "image", [], "any", false, false, false, 332), 'errors');
            yield "</small>
                        ";
        }
        // line 334
        yield "                      </div>
                    </div>

                    <!-- Boutons -->
                    <div class=\"form-group row\">
                      <div class=\"col-sm-12 text-right\">
                        <button type=\"submit\" class=\"btn btn-primary\">Soumettre</button>
                        <button type=\"button\" class=\"btn btn-secondary\" onclick=\"window.location.href='";
        // line 341
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_back");
        yield "'\">Annuler</button>
                      </div>
                    </div>

                    ";
        // line 345
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 345, $this->source); })()), 'form_end');
        yield "
                  </div>
                </div>
              </div>
            </div>
          </div> <!-- End Content -->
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

    <!-- Javascript -->
    <script src=\"";
        // line 370
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/jquery/jquery.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 371
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/bootstrap/js/bootstrap.bundle.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 372
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/simplebar/simplebar.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 373
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/charts/Chart.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 374
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/js/chart.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 375
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/jvectormap/jquery-jvectormap-2.0.3.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 376
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/jvectormap/jquery-jvectormap-world-mill.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 377
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/js/vector-map.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 378
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/daterangepicker/moment.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 379
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/daterangepicker/daterangepicker.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 380
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/js/date-range.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 381
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/toastr/toastr.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 382
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/js/sleek.js"), "html", null, true);
        yield "\"></script>
    <link href=\"";
        // line 383
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/options/optionswitch.css"), "html", null, true);
        yield "\" rel=\"stylesheet\">
    <script src=\"";
        // line 384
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
        return "formation/ajouterFormation.html.twig";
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
        return array (  639 => 384,  635 => 383,  631 => 382,  627 => 381,  623 => 380,  619 => 379,  615 => 378,  611 => 377,  607 => 376,  603 => 375,  599 => 374,  595 => 373,  591 => 372,  587 => 371,  583 => 370,  555 => 345,  548 => 341,  539 => 334,  533 => 332,  531 => 331,  527 => 330,  522 => 328,  515 => 323,  509 => 321,  507 => 320,  503 => 319,  498 => 317,  491 => 312,  485 => 310,  483 => 309,  479 => 308,  474 => 306,  467 => 301,  461 => 299,  459 => 298,  455 => 297,  450 => 295,  443 => 290,  437 => 288,  435 => 287,  431 => 286,  426 => 284,  423 => 283,  417 => 281,  415 => 280,  411 => 279,  406 => 277,  399 => 272,  393 => 270,  391 => 269,  387 => 268,  382 => 266,  375 => 261,  369 => 259,  367 => 258,  363 => 257,  358 => 255,  351 => 251,  303 => 206,  294 => 200,  238 => 147,  230 => 142,  221 => 136,  213 => 131,  204 => 125,  195 => 119,  152 => 79,  112 => 42,  99 => 32,  93 => 29,  87 => 26,  82 => 24,  78 => 23,  72 => 20,  68 => 19,  48 => 1,);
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

        <!-- ====================================
          ——— CONTENT WRAPPER
        ===================================== -->
        <div class=\"content-wrapper\">
          <div class=\"content\">
            <div class=\"row\">
              <div class=\"col-12\">
                <div class=\"card card-default\">
                  <div class=\"card-header card-header-border-bottom\">
                    <h2>Ajouter une Formation</h2>
                  </div>
                  <div class=\"card-body\">
                    {{ form_start(form, {'attr':{'novalidate':'novalidate'}}, {'attr': {'class': 'form-horizontal'}}) }}

                    <!-- Titre -->
                    <div class=\"form-group row\">
                      <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(form.Titre) }}</label>
                      <div class=\"col-sm-9\">
                        {{ form_widget(form.Titre, {'attr': {'class': 'form-control', 'placeholder': 'Titre de la formation'}}) }}
                        {% if form_errors(form.Titre) is not empty %}
                          <small class=\"form-text text-muted\">{{ form_errors(form.Titre) }}</small>
                        {% endif %}
                      </div>
                    </div>

                    <!-- Description -->
                    <div class=\"form-group row\">
                      <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(form.Description) }}</label>
                      <div class=\"col-sm-9\">
                        {{ form_widget(form.Description, {'attr': {'class': 'form-control', 'rows': 3, 'placeholder': 'Description de la formation'}}) }}
                        {% if form_errors(form.Description) is not empty %}
                          <small class=\"form-text text-muted\">{{ form_errors(form.Description) }}</small>
                        {% endif %}
                      </div>
                    </div>

                    <!-- Date Début et Fin -->
                    <div class=\"form-group row\">
                      <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(form.dateDebut) }}</label>
                      <div class=\"col-sm-3\">
                        {{ form_widget(form.dateDebut, {'attr': {'class': 'form-control'}}) }}
                        {% if form_errors(form.dateDebut) is not empty %}
                          <small class=\"form-text text-danger\">{{ form_errors(form.dateDebut) }}</small>
                        {% endif %}
                      </div>
                      <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(form.dateFin) }}</label>
                      <div class=\"col-sm-3\">
                        {{ form_widget(form.dateFin, {'attr': {'class': 'form-control'}}) }}
                        {% if form_errors(form.dateFin) is not empty %}
                          <small class=\"form-text text-danger\">{{ form_errors(form.dateFin) }}</small>
                        {% endif %}
                      </div>
                    </div>

                    <!-- Lieu -->
                    <div class=\"form-group row\">
                      <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(form.lieu) }}</label>
                      <div class=\"col-sm-9\">
                        {{ form_widget(form.lieu, {'attr': {'class': 'form-control', 'placeholder': 'Lieu de la formation'}}) }}
                        {% if form_errors(form.lieu) is not empty %}
                          <small class=\"form-text text-muted\">{{ form_errors(form.lieu) }}</small>
                        {% endif %}
                      </div>
                    </div>

                    <!-- Prix -->
                    <div class=\"form-group row\">
                      <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(form.prix) }}</label>
                      <div class=\"col-sm-9\">
                        {{ form_widget(form.prix, {'attr': {'class': 'form-control', 'placeholder': 'Prix de la formation'}}) }}
                        {% if form_errors(form.prix) is not empty %}
                          <small class=\"form-text text-muted\">{{ form_errors(form.prix) }}</small>
                        {% endif %}
                      </div>
                    </div>

                    <!-- Categorie -->
                    <div class=\"form-group row\">
                      <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(form.categorie) }}</label>
                      <div class=\"col-sm-9\">
                        {{ form_widget(form.categorie, {'attr': {'class': 'form-control', 'placeholder': 'Categorie'}}) }}
                        {% if form_errors(form.categorie) is not empty %}
                          <small class=\"form-text text-muted\">{{ form_errors(form.categorie) }}</small>
                        {% endif %}
                      </div>
                    </div>

                    <!-- Image -->
                    <div class=\"form-group row\">
                      <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(form.image) }}</label>
                      <div class=\"col-sm-9\">
                        {{ form_widget(form.image, {'attr': {'class': 'form-control'}}) }}
                        {% if form_errors(form.image) is not empty %}
                          <small class=\"form-text text-danger\">{{ form_errors(form.image) }}</small>
                        {% endif %}
                      </div>
                    </div>

                    <!-- Boutons -->
                    <div class=\"form-group row\">
                      <div class=\"col-sm-12 text-right\">
                        <button type=\"submit\" class=\"btn btn-primary\">Soumettre</button>
                        <button type=\"button\" class=\"btn btn-secondary\" onclick=\"window.location.href='{{ path('app_back') }}'\">Annuler</button>
                      </div>
                    </div>

                    {{ form_end(form) }}
                  </div>
                </div>
              </div>
            </div>
          </div> <!-- End Content -->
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
</html>", "formation/ajouterFormation.html.twig", "C:\\Users\\bilel\\Downloads\\InnovaHealth-newbranch\\InnovaHealth-newbranch\\templates\\formation\\ajouterFormation.html.twig");
    }
}
