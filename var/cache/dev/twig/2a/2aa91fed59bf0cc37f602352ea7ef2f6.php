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

/* formation/supprimerFormation.html.twig */
class __TwigTemplate_8947520d73e880ff512dd50356fb65a8 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "formation/supprimerFormation.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "formation/supprimerFormation.html.twig"));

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
    
    <title>Supprimer Formation</title>

    <!-- GOOGLE FONTS -->
    <link href=\"https://fonts.googleapis.com/css?family=Montserrat:400,500|Poppins:400,500,600,700|Roboto:400,500\" rel=\"stylesheet\" />

    <link href=\"https://cdn.materialdesignicons.com/4.4.95/css/materialdesignicons.min.css\" rel=\"stylesheet\" />
  
    <!-- PLUGINS CSS STYLE -->
    <link href=\"";
        // line 20
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/simplebar/simplebar.css"), "html", null, true);
        yield "\" rel=\"stylesheet\" />
    <link href=\"";
        // line 21
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/nprogress/nprogress.css"), "html", null, true);
        yield "\" rel=\"stylesheet\" />
  
    <!-- No Extra plugin used -->
    <link href=\"";
        // line 24
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/jvectormap/jquery-jvectormap-2.0.3.css"), "html", null, true);
        yield "\" rel='stylesheet'>
    <link href=\"";
        // line 25
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/daterangepicker/daterangepicker.css"), "html", null, true);
        yield "\" rel='stylesheet'>
    
    <link href=\"";
        // line 27
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/toastr/toastr.min.css"), "html", null, true);
        yield "\" rel='stylesheet'>
    
    <!-- SLEEK CSS -->
    <link id=\"sleek-css\" rel=\"stylesheet\" href=\"";
        // line 30
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/css/sleek.css"), "html", null, true);
        yield "\" />
    
    <!-- FAVICON -->
    <link href=\"";
        // line 33
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/img/favicon.png"), "html", null, true);
        yield "\" rel=\"shortcut icon\" />
  </head>

  <body class=\"header-fixed sidebar-fixed sidebar-dark header-light\" id=\"body\">
    <script>
      NProgress.configure({ showSpinner: false });
      NProgress.start();
    </script>

    <div id=\"toaster\"></div>

    <div class=\"wrapper\">
      <!-- Sidebar -->
      <aside class=\"left-sidebar bg-sidebar\">
        <div id=\"sidebar\" class=\"sidebar sidebar-with-footer\">
          <div class=\"app-brand\">
            <a href=\"/back\" title=\"Innova Health Dashboard\">
              <svg class=\"brand-icon\" xmlns=\"http://www.w3.org/2000/svg\" preserveAspectRatio=\"xMidYMid\" width=\"30\" height=\"33\" viewBox=\"0 0 30 33\">
                <g fill=\"none\" fill-rule=\"evenodd\">
                  <path class=\"logo-fill-blue\" fill=\"#7DBCFF\" d=\"M0 4v25l8 4V0zM22 4v25l8 4V0z\" />
                  <path class=\"logo-fill-white\" fill=\"#FFF\" d=\"M11 4v25l8 4V0z\" />
                </g>
              </svg>
              <span class=\"brand-name text-truncate\">Innova Health</span>
            </a>
          </div>

          <div class=\"\" data-simplebar style=\"height: 100%;\">
            <ul class=\"nav sidebar-inner\" id=\"sidebar-menu\">
              <!-- Sidebar content -->
            </ul>
          </div>
        </div>
      </aside>

      <div class=\"page-wrapper\">
        <!-- Header -->
        <header class=\"main-header\" id=\"header\">
          <!-- Navbar content -->
        </header>

        <!-- Content Wrapper -->
        <div class=\"content-wrapper\">
          <div class=\"content\">
            <div class=\"row\">
              <div class=\"col-12\">
                <div class=\"card\">
                  <div class=\"card-header\">
                    <h4 class=\"card-title\">Êtes-vous sûr de vouloir supprimer cette formation ?</h4>
                  </div>
                  <div class=\"card-body\">
                    <div>
                      <p><strong>Nom de la formation:</strong> ";
        // line 85
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["formation"]) || array_key_exists("formation", $context) ? $context["formation"] : (function () { throw new RuntimeError('Variable "formation" does not exist.', 85, $this->source); })()), "nom", [], "any", false, false, false, 85), "html", null, true);
        yield "</p>
                      <p><strong>Description:</strong> ";
        // line 86
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["formation"]) || array_key_exists("formation", $context) ? $context["formation"] : (function () { throw new RuntimeError('Variable "formation" does not exist.', 86, $this->source); })()), "description", [], "any", false, false, false, 86), "html", null, true);
        yield "</p>
                      <p><strong>Date:</strong> ";
        // line 87
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["formation"]) || array_key_exists("formation", $context) ? $context["formation"] : (function () { throw new RuntimeError('Variable "formation" does not exist.', 87, $this->source); })()), "date", [], "any", false, false, false, 87), "d/m/Y"), "html", null, true);
        yield "</p>
                    </div>

                    <form method=\"post\" action=\"";
        // line 90
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_formation_supprimer", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["formation"]) || array_key_exists("formation", $context) ? $context["formation"] : (function () { throw new RuntimeError('Variable "formation" does not exist.', 90, $this->source); })()), "id", [], "any", false, false, false, 90)]), "html", null, true);
        yield "\">
                      <button class=\"btn btn-danger\" type=\"submit\">Supprimer</button>
                    </form>

                    <a href=\"";
        // line 94
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_formation_liste");
        yield "\" class=\"btn btn-secondary\">Annuler</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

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
      </div>
    </div>

    <script src=\"";
        // line 118
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/jquery/jquery.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 119
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/bootstrap/js/bootstrap.bundle.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 120
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/simplebar/simplebar.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 121
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/charts/Chart.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 122
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/js/chart.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 123
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/jvectormap/jquery-jvectormap-2.0.3.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 124
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/jvectormap/jquery-jvectormap-world-mill.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 125
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/js/vector-map.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 126
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/daterangepicker/moment.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 127
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/daterangepicker/daterangepicker.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 128
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/js/date-range.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 129
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/toastr/toastr.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 130
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/js/sleek.js"), "html", null, true);
        yield "\"></script>
    <link href=\"";
        // line 131
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/options/optionswitch.css"), "html", null, true);
        yield "\" rel=\"stylesheet\">
    <script src=\"";
        // line 132
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/options/optionswitcher.js"), "html", null, true);
        yield "\"></script>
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
        return "formation/supprimerFormation.html.twig";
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
        return array (  259 => 132,  255 => 131,  251 => 130,  247 => 129,  243 => 128,  239 => 127,  235 => 126,  231 => 125,  227 => 124,  223 => 123,  219 => 122,  215 => 121,  211 => 120,  207 => 119,  203 => 118,  176 => 94,  169 => 90,  163 => 87,  159 => 86,  155 => 85,  100 => 33,  94 => 30,  88 => 27,  83 => 25,  79 => 24,  73 => 21,  69 => 20,  48 => 1,);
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
    
    <title>Supprimer Formation</title>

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
  </head>

  <body class=\"header-fixed sidebar-fixed sidebar-dark header-light\" id=\"body\">
    <script>
      NProgress.configure({ showSpinner: false });
      NProgress.start();
    </script>

    <div id=\"toaster\"></div>

    <div class=\"wrapper\">
      <!-- Sidebar -->
      <aside class=\"left-sidebar bg-sidebar\">
        <div id=\"sidebar\" class=\"sidebar sidebar-with-footer\">
          <div class=\"app-brand\">
            <a href=\"/back\" title=\"Innova Health Dashboard\">
              <svg class=\"brand-icon\" xmlns=\"http://www.w3.org/2000/svg\" preserveAspectRatio=\"xMidYMid\" width=\"30\" height=\"33\" viewBox=\"0 0 30 33\">
                <g fill=\"none\" fill-rule=\"evenodd\">
                  <path class=\"logo-fill-blue\" fill=\"#7DBCFF\" d=\"M0 4v25l8 4V0zM22 4v25l8 4V0z\" />
                  <path class=\"logo-fill-white\" fill=\"#FFF\" d=\"M11 4v25l8 4V0z\" />
                </g>
              </svg>
              <span class=\"brand-name text-truncate\">Innova Health</span>
            </a>
          </div>

          <div class=\"\" data-simplebar style=\"height: 100%;\">
            <ul class=\"nav sidebar-inner\" id=\"sidebar-menu\">
              <!-- Sidebar content -->
            </ul>
          </div>
        </div>
      </aside>

      <div class=\"page-wrapper\">
        <!-- Header -->
        <header class=\"main-header\" id=\"header\">
          <!-- Navbar content -->
        </header>

        <!-- Content Wrapper -->
        <div class=\"content-wrapper\">
          <div class=\"content\">
            <div class=\"row\">
              <div class=\"col-12\">
                <div class=\"card\">
                  <div class=\"card-header\">
                    <h4 class=\"card-title\">Êtes-vous sûr de vouloir supprimer cette formation ?</h4>
                  </div>
                  <div class=\"card-body\">
                    <div>
                      <p><strong>Nom de la formation:</strong> {{ formation.nom }}</p>
                      <p><strong>Description:</strong> {{ formation.description }}</p>
                      <p><strong>Date:</strong> {{ formation.date|date('d/m/Y') }}</p>
                    </div>

                    <form method=\"post\" action=\"{{ path('app_formation_supprimer', {'id': formation.id}) }}\">
                      <button class=\"btn btn-danger\" type=\"submit\">Supprimer</button>
                    </form>

                    <a href=\"{{ path('app_formation_liste') }}\" class=\"btn btn-secondary\">Annuler</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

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
      </div>
    </div>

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
</html>
", "formation/supprimerFormation.html.twig", "C:\\Users\\Dhia\\Downloads\\InnovaHealth-int\\InnovaHealth-int\\templates\\formation\\supprimerFormation.html.twig");
    }
}
