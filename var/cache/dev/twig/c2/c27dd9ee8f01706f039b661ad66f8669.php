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

/* categorie/new.html.twig */
class __TwigTemplate_85b8cdffdc9660ef0e6de3fe27e24b9c extends Template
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
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "categorie/new.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "categorie/new.html.twig"));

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

";
        // line 239
        yield from $this->unwrap()->yieldBlock('body', $context, $blocks);
        // line 253
        yield "    <!-- Javascript -->
    <script src=\"";
        // line 254
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/jquery/jquery.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 255
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/bootstrap/js/bootstrap.bundle.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 256
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/simplebar/simplebar.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 257
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/charts/Chart.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 258
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/js/chart.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 259
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/jvectormap/jquery-jvectormap-2.0.3.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 260
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/jvectormap/jquery-jvectormap-world-mill.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 261
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/js/vector-map.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 262
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/daterangepicker/moment.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 263
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/daterangepicker/daterangepicker.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 264
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/js/date-range.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 265
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/toastr/toastr.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 266
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/js/sleek.js"), "html", null, true);
        yield "\"></script>
    <link href=\"";
        // line 267
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/options/optionswitch.css"), "html", null, true);
        yield "\" rel=\"stylesheet\">
    <script src=\"";
        // line 268
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/options/optionswitcher.js"), "html", null, true);
        yield "\"></script>
      </body>
</html>";
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    // line 239
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 240
        yield "
<div class=\"card card-default\">
                                <div class=\"card-header card-header-border-bottom\">
                                    <h2>Ajouter une catègorie</h2>
                                </div>
                                <div class=\"card-body\">
                                    ";
        // line 246
        yield Twig\Extension\CoreExtension::include($this->env, $context, "categorie/_form.html.twig");
        yield "

                                  
                                </div>
                            </div>

";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "categorie/new.html.twig";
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
        return array (  436 => 246,  428 => 240,  415 => 239,  401 => 268,  397 => 267,  393 => 266,  389 => 265,  385 => 264,  381 => 263,  377 => 262,  373 => 261,  369 => 260,  365 => 259,  361 => 258,  357 => 257,  353 => 256,  349 => 255,  345 => 254,  342 => 253,  340 => 239,  304 => 206,  295 => 200,  239 => 147,  231 => 142,  222 => 136,  214 => 131,  205 => 125,  196 => 119,  153 => 79,  113 => 42,  100 => 32,  94 => 29,  88 => 26,  83 => 24,  79 => 23,  73 => 20,  69 => 19,  49 => 1,);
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

{% block body %}

<div class=\"card card-default\">
                                <div class=\"card-header card-header-border-bottom\">
                                    <h2>Ajouter une catègorie</h2>
                                </div>
                                <div class=\"card-body\">
                                    {{ include('categorie/_form.html.twig') }}

                                  
                                </div>
                            </div>

{% endblock %}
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
</html>", "categorie/new.html.twig", "C:\\Users\\Dhia\\Downloads\\InnovaHealth-int\\InnovaHealth-int\\templates\\categorie\\new.html.twig");
    }
}
