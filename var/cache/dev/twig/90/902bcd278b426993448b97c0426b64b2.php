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

/* formation/listeFormation.html.twig */
class __TwigTemplate_38a336e7861f28430064b8dae1209eba extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "formation/listeFormation.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "formation/listeFormation.html.twig"));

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
            <a href=\"/back\" title=\"Innova Health Dashboard\">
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
                    <h2>Liste des Formations</h2>
                  </div>
                  <input type=\"text\" class=\"form-control\" id=\"searchInput\" placeholder=\"Search&hellip;\">
                  <div class=\"card-body\">
                    <table class=\"table table-hover\" id=\"formations-table\">
                      <thead>
                        <tr>
                          <th>Formation ID</th>
                          <th>Image</th>
                          <th>Titre</th>
                          <th>Description</th>
                          <th>Date de début</th>
                          <th>Date de fin</th>
                          <th>Lieu</th>
                          <th>Prix</th>
                          <th>Categorie</th>
                          <th>Actions</th>
                        </tr>
                      </thead>
                      <tbody>
                        ";
        // line 268
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["formations"]) || array_key_exists("formations", $context) ? $context["formations"] : (function () { throw new RuntimeError('Variable "formations" does not exist.', 268, $this->source); })()));
        $context['_iterated'] = false;
        $context['loop'] = [
          'parent' => $context['_parent'],
          'index0' => 0,
          'index'  => 1,
          'first'  => true,
        ];
        if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
            $length = count($context['_seq']);
            $context['loop']['revindex0'] = $length - 1;
            $context['loop']['revindex'] = $length;
            $context['loop']['length'] = $length;
            $context['loop']['last'] = 1 === $length;
        }
        foreach ($context['_seq'] as $context["_key"] => $context["formation"]) {
            // line 269
            yield "                          <tr>
                            <th scope=\"row\">";
            // line 270
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, false, 270), "html", null, true);
            yield "</th>

                            <!-- Image -->
                            <td>
                              ";
            // line 274
            if (CoreExtension::getAttribute($this->env, $this->source, $context["formation"], "image", [], "any", false, false, false, 274)) {
                // line 275
                yield "                                <img src=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("uploads/" . CoreExtension::getAttribute($this->env, $this->source, $context["formation"], "image", [], "any", false, false, false, 275))), "html", null, true);
                yield "\" alt=\"Image de la formation\" style=\"width: 50px; height: auto;\">
                              ";
            } else {
                // line 277
                yield "                                <span>Aucune image</span>
                              ";
            }
            // line 279
            yield "                            </td>

                            <td>";
            // line 281
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["formation"], "Titre", [], "any", false, false, false, 281), "html", null, true);
            yield "</td>
                            <td>";
            // line 282
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["formation"], "Description", [], "any", false, false, false, 282), "html", null, true);
            yield "</td>
                            <td>";
            // line 283
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["formation"], "dateDebut", [], "any", false, false, false, 283), "d/m/Y"), "html", null, true);
            yield "</td>
                            <td>";
            // line 284
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["formation"], "dateFin", [], "any", false, false, false, 284), "d/m/Y"), "html", null, true);
            yield "</td>
                            <td>";
            // line 285
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["formation"], "lieu", [], "any", false, false, false, 285), "html", null, true);
            yield "</td>
                            <td>";
            // line 286
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["formation"], "prix", [], "any", false, false, false, 286), "html", null, true);
            yield "</td>
                            <td>";
            // line 287
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["formation"], "categorie", [], "any", false, false, false, 287), "html", null, true);
            yield "</td>
                            <td>
                              <a href=\"";
            // line 289
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_formation_modifier", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["formation"], "id", [], "any", false, false, false, 289)]), "html", null, true);
            yield "\" class=\"btn btn-sm btn-primary\">
                                <i class=\"fas fa-edit\"></i> Modifier
                              </a>
                              <a href=\"";
            // line 292
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_formation_supprimer", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["formation"], "id", [], "any", false, false, false, 292)]), "html", null, true);
            yield "\" class=\"btn btn-sm btn-danger\" onclick=\"return confirm('Êtes-vous sûr de vouloir supprimer cette formation ?')\">
                                <i class=\"fas fa-trash\"></i> Supprimer
                              </a>
                            </td>
                          </tr>
                        ";
            $context['_iterated'] = true;
            ++$context['loop']['index0'];
            ++$context['loop']['index'];
            $context['loop']['first'] = false;
            if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                --$context['loop']['revindex0'];
                --$context['loop']['revindex'];
                $context['loop']['last'] = 0 === $context['loop']['revindex0'];
            }
        }
        // line 297
        if (!$context['_iterated']) {
            // line 298
            yield "                          <tr>
                            <td colspan=\"10\" class=\"text-center\">Aucune formation trouvée.</td>
                          </tr>
                        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['formation'], $context['_parent'], $context['_iterated'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 302
        yield "                      </tbody>
                    </table>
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
        // line 328
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/jquery/jquery.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 329
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/bootstrap/js/bootstrap.bundle.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 330
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/simplebar/simplebar.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 331
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/charts/Chart.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 332
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/js/chart.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 333
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/jvectormap/jquery-jvectormap-2.0.3.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 334
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/jvectormap/jquery-jvectormap-world-mill.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 335
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/js/vector-map.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 336
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/daterangepicker/moment.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 337
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/daterangepicker/daterangepicker.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 338
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/js/date-range.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 339
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/toastr/toastr.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 340
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/js/sleek.js"), "html", null, true);
        yield "\"></script>
    <link href=\"";
        // line 341
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/options/optionswitch.css"), "html", null, true);
        yield "\" rel=\"stylesheet\">
    <script src=\"";
        // line 342
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/options/optionswitcher.js"), "html", null, true);
        yield "\"></script>

    <!-- Script pour la recherche -->
    <script>
      function filterTable() {
        const filter = document.getElementById('searchInput').value.toUpperCase();
        const rows = document.querySelectorAll('table tr');
        for (let i = 1; i < rows.length; i++) {
          const cols = rows[i].querySelectorAll('td');
          let visible = false;
          for (let j = 0; j < cols.length; j++) {
            const cell = cols[j];
            if (cell.innerText.toUpperCase().indexOf(filter) > -1) {
              visible = true;
              break;
            }
          }
          rows[i].style.display = visible ? '' : 'none';
        }
      }
      document.getElementById('searchInput').addEventListener('keyup', filterTable);
    </script>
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
        return "formation/listeFormation.html.twig";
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
        return array (  557 => 342,  553 => 341,  549 => 340,  545 => 339,  541 => 338,  537 => 337,  533 => 336,  529 => 335,  525 => 334,  521 => 333,  517 => 332,  513 => 331,  509 => 330,  505 => 329,  501 => 328,  473 => 302,  464 => 298,  462 => 297,  444 => 292,  438 => 289,  433 => 287,  429 => 286,  425 => 285,  421 => 284,  417 => 283,  413 => 282,  409 => 281,  405 => 279,  401 => 277,  395 => 275,  393 => 274,  386 => 270,  383 => 269,  365 => 268,  300 => 206,  291 => 200,  235 => 147,  227 => 142,  218 => 136,  210 => 131,  201 => 125,  192 => 119,  112 => 42,  99 => 32,  93 => 29,  87 => 26,  82 => 24,  78 => 23,  72 => 20,  68 => 19,  48 => 1,);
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
            <a href=\"/back\" title=\"Innova Health Dashboard\">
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
                    <h2>Liste des Formations</h2>
                  </div>
                  <input type=\"text\" class=\"form-control\" id=\"searchInput\" placeholder=\"Search&hellip;\">
                  <div class=\"card-body\">
                    <table class=\"table table-hover\" id=\"formations-table\">
                      <thead>
                        <tr>
                          <th>Formation ID</th>
                          <th>Image</th>
                          <th>Titre</th>
                          <th>Description</th>
                          <th>Date de début</th>
                          <th>Date de fin</th>
                          <th>Lieu</th>
                          <th>Prix</th>
                          <th>Categorie</th>
                          <th>Actions</th>
                        </tr>
                      </thead>
                      <tbody>
                        {% for formation in formations %}
                          <tr>
                            <th scope=\"row\">{{ loop.index }}</th>

                            <!-- Image -->
                            <td>
                              {% if formation.image %}
                                <img src=\"{{ asset('uploads/' ~ formation.image) }}\" alt=\"Image de la formation\" style=\"width: 50px; height: auto;\">
                              {% else %}
                                <span>Aucune image</span>
                              {% endif %}
                            </td>

                            <td>{{ formation.Titre }}</td>
                            <td>{{ formation.Description }}</td>
                            <td>{{ formation.dateDebut|date('d/m/Y') }}</td>
                            <td>{{ formation.dateFin|date('d/m/Y') }}</td>
                            <td>{{ formation.lieu }}</td>
                            <td>{{ formation.prix }}</td>
                            <td>{{ formation.categorie }}</td>
                            <td>
                              <a href=\"{{ path('app_formation_modifier', {'id': formation.id}) }}\" class=\"btn btn-sm btn-primary\">
                                <i class=\"fas fa-edit\"></i> Modifier
                              </a>
                              <a href=\"{{ path('app_formation_supprimer', {'id': formation.id}) }}\" class=\"btn btn-sm btn-danger\" onclick=\"return confirm('Êtes-vous sûr de vouloir supprimer cette formation ?')\">
                                <i class=\"fas fa-trash\"></i> Supprimer
                              </a>
                            </td>
                          </tr>
                        {% else %}
                          <tr>
                            <td colspan=\"10\" class=\"text-center\">Aucune formation trouvée.</td>
                          </tr>
                        {% endfor %}
                      </tbody>
                    </table>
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

    <!-- Script pour la recherche -->
    <script>
      function filterTable() {
        const filter = document.getElementById('searchInput').value.toUpperCase();
        const rows = document.querySelectorAll('table tr');
        for (let i = 1; i < rows.length; i++) {
          const cols = rows[i].querySelectorAll('td');
          let visible = false;
          for (let j = 0; j < cols.length; j++) {
            const cell = cols[j];
            if (cell.innerText.toUpperCase().indexOf(filter) > -1) {
              visible = true;
              break;
            }
          }
          rows[i].style.display = visible ? '' : 'none';
        }
      }
      document.getElementById('searchInput').addEventListener('keyup', filterTable);
    </script>
  </body>
</html>", "formation/listeFormation.html.twig", "C:\\Users\\Dhia\\Downloads\\InnovaHealth-int\\InnovaHealth-int\\templates\\formation\\listeFormation.html.twig");
    }
}
