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

/* Back office/user_list.html.twig */
class __TwigTemplate_b20133f07f0fac3a545429aecf8e12ab extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "Back office/user_list.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "Back office/user_list.html.twig"));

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
        // line 27
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/plugins/toastr/toastr.min.css"), "html", null, true);
        yield "\">
    
    <!-- DataTables CSS -->
    <link rel=\"stylesheet\" type=\"text/css\" href=\"https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css\">
    
    <!-- SLEEK CSS -->
    <link id=\"sleek-css\" rel=\"stylesheet\" href=\"";
        // line 33
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/css/sleek.css"), "html", null, true);
        yield "\" />
  
    <!-- FAVICON -->
    <link href=\"";
        // line 36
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
        // line 46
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
        // line 83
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
              <!-- Your sidebar menu items here -->
            </ul>
          </div>

          
      </aside>

      <!-- ====================================
        ——— PAGE WRAPPER
      ===================================== -->
      <div class=\"page-wrapper\">
        <!-- Header -->
        <header class=\"main-header\" id=\"header\">
          <nav class=\"navbar navbar-static-top navbar-expand-lg\">
            <!-- Sidebar toggle button -->
            <button id=\"sidebar-toggler\" class=\"sidebar-toggle\">
              <span class=\"sr-only\">Toggle navigation</span>
            </button>
            <!-- Search form -->
            <div class=\"search-form d-none d-lg-inline-block\">
              <div class=\"input-group\">
                <button type=\"button\" name=\"search\" id=\"search-btn\" class=\"btn btn-flat\">
                  <i class=\"mdi mdi-magnify\"></i>
                </button>
                <input type=\"text\" name=\"query\" id=\"search-input\" class=\"form-control\" placeholder=\"Rechercher...\" autofocus autocomplete=\"off\" />
              </div>
              <div id=\"search-results-container\">
                <ul id=\"search-results\"></ul>
              </div>
            </div>

            <div class=\"navbar-right\">
              <ul class=\"nav navbar-nav\">
                <!-- Notifications and User Account dropdowns here -->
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
              <div class=\"col-lg-12\">
                <div class=\"card card-default\">
                  <div class=\"card-header card-header-border-bottom\">
                    <h2>Liste des Utilisateurs</h2>
                   
<!-- Formulaire de recherche et tri -->
<div class=\"search-form mb-3\">
    <input type=\"text\" id=\"searchInput\" placeholder=\"Rechercher...\">
    <select id=\"sortFieldSelect\">
        <option value=\"id\">ID</option>
        <option value=\"nom\">Nom</option>
        <option value=\"prenom\">Prénom</option>
        <option value=\"age\">Age</option>
         <option value=\"numerotelephone\">Numéro de telephone</option>
        <option value=\"email\">Email</option>
        <option value=\"type\">Type</option>
    </select>
    <select id=\"sortDirectionSelect\">
        <option value=\"asc\">Croissant</option>
        <option value=\"desc\">Décroissant</option>
    </select>
</div>

<!-- Tableau des utilisateurs -->
<table class=\"table table-hover\">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Age</th>
            <th>Numéro de téléphone</th>
            <th>Email</th>
            <th>Type</th>
            <th>État</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody id=\"userTableBody\">
        <!-- Contenu dynamique chargé via AJAX -->
    </tbody>
</table>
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
      </div> <!-- End Page Wrapper -->
    </div> <!-- End Wrapper -->

    <!-- Javascript -->
    <script src=\"";
        // line 216
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/plugins/jquery/jquery.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 217
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/plugins/bootstrap/js/bootstrap.bundle.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 218
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/plugins/simplebar/simplebar.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 219
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/plugins/charts/Chart.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 220
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/js/chart.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 221
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/plugins/jvectormap/jquery-jvectormap-2.0.3.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 222
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/plugins/jvectormap/jquery-jvectormap-world-mill.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 223
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/js/vector-map.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 224
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/plugins/daterangepicker/moment.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 225
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/plugins/daterangepicker/daterangepicker.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 226
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/js/date-range.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 227
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/plugins/toastr/toastr.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 228
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/js/sleek.js"), "html", null, true);
        yield "\"></script>
    <link href=\"";
        // line 229
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/options/optionswitch.css"), "html", null, true);
        yield "\" rel=\"stylesheet\">
    <script src=\"";
        // line 230
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/options/optionswitcher.js"), "html", null, true);
        yield "\"></script>

    <!-- DataTables JS -->
    <script type=\"text/javascript\" src=\"https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js\"></script>

   <script src=\"";
        // line 235
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Back/plugins/jquery/jquery.min.js"), "html", null, true);
        yield "\"></script>
<script>
\$(document).ready(function () {
    function loadUsers() {
        let search = \$('#searchInput').val();
        let sortField = \$('#sortFieldSelect').val();
        let sortDirection = \$('#sortDirectionSelect').val();

        \$.ajax({
            url: '";
        // line 244
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_get_users_ajax");
        yield "',
            type: 'GET',
            data: {
                search: search,
                sortField: sortField,
                sortDirection: sortDirection
            },
            success: function (response) {
                let userTableBody = \$('#userTableBody');
                userTableBody.empty(); // Effacer le contenu précédent

                if (response.length === 0) {
                    userTableBody.append('<tr><td colspan=\"8\">Aucun utilisateur trouvé.</td></tr>');
                } else {
                    \$.each(response, function (index, user) {
                      let isActive = user.isActive ? 'Activer' : 'Désactiver';
                        let isBlockedText = user.isBlocked ? 'Bloqué' : 'Débloqué';
                        let isBlockedClass = user.isBlocked ? 'btn-danger' : 'btn-success';
                        let isApproved = user.isApproved ? 'Refuser' : 'Approuver';
                        userTableBody.append(`
                            <tr>
                                <td>\${user.id}</td>
                                <td>\${user.nom}</td>
                                <td>\${user.prenom}</td>
                                <td>\${user.age}</td>
                                <td>\${user.numerotelephone}</td>
                                <td>\${user.email}</td>
                                <td>\${user.type}</td>
                                <td>
                                    <button class=\"btn btn-sm \${user.isActive ? 'btn-success' : 'btn-danger'}\" 
                                            onclick=\"toggleActivate(\${user.id})\">
                                        \${user.isActive ? 'Actif' : 'Désactivé'}
                                    </button>
                                    <button class=\"btn btn-sm \${isBlockedClass}\" 
                                        onclick=\"toggleBlock(\${user.id})\">
                                    \${isBlockedText}
                                </button>
                                </td>
                                <td>
                                    <a href=\"\${user.editLink}\" class=\"btn btn-primary\">Modifier</a>
                                    <a href=\"\${user.deleteLink}\" class=\"btn btn-danger\" onclick=\"return confirm('Êtes-vous sûr ?');\">Supprimer</a>
                                </td>
                            </tr>
                        `);
                    });
                }
            },
            error: function () {
                alert('Erreur lors du chargement des utilisateurs.');
            }
        });
    }

    // Charger les utilisateurs au chargement de la page
    loadUsers();
    // Événements pour les actions
    function toggleActivate(userId) {
        \$.ajax({
            url: `";
        // line 302
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_toggle_activate", ["id" => 0]);
        yield "`.replace('0', userId),
            type: 'POST',
            success: function () {
                loadUsers(); // Mettre à jour la table
            },
            error: function () {
                alert('Erreur lors de la modification de l’état.');
            }
        });
    }

    function toggleBlock(userId) {
        \$.ajax({
            url: `";
        // line 315
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_toggle_block", ["id" => 0]);
        yield "`.replace('0', userId),
            type: 'POST',
            success: function () {
                loadUsers();
            },
            error: function () {
                alert('Erreur lors du blocage/déblocage.');
            }
        });
    }

    function toggleApprove(userId) {
        \$.ajax({
            url: `";
        // line 328
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_toggle_approve", ["id" => 0]);
        yield "`.replace('0', userId),
            type: 'POST',
            success: function () {
                loadUsers();
            },
            error: function () {
                alert('Erreur lors de l’approbation.');
            }
        });
    }


    // Appliquer la recherche et le tri dynamiquement
    \$('#searchInput, #sortFieldSelect, #sortDirectionSelect').on('change keyup', function () {
        loadUsers();
    });
});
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
        return "Back office/user_list.html.twig";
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
        return array (  461 => 328,  445 => 315,  429 => 302,  368 => 244,  356 => 235,  348 => 230,  344 => 229,  340 => 228,  336 => 227,  332 => 226,  328 => 225,  324 => 224,  320 => 223,  316 => 222,  312 => 221,  308 => 220,  304 => 219,  300 => 218,  296 => 217,  292 => 216,  156 => 83,  116 => 46,  103 => 36,  97 => 33,  88 => 27,  83 => 25,  79 => 24,  73 => 21,  69 => 20,  48 => 1,);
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
    
    <!-- DataTables CSS -->
    <link rel=\"stylesheet\" type=\"text/css\" href=\"https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css\">
    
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
              <!-- Your sidebar menu items here -->
            </ul>
          </div>

          
      </aside>

      <!-- ====================================
        ——— PAGE WRAPPER
      ===================================== -->
      <div class=\"page-wrapper\">
        <!-- Header -->
        <header class=\"main-header\" id=\"header\">
          <nav class=\"navbar navbar-static-top navbar-expand-lg\">
            <!-- Sidebar toggle button -->
            <button id=\"sidebar-toggler\" class=\"sidebar-toggle\">
              <span class=\"sr-only\">Toggle navigation</span>
            </button>
            <!-- Search form -->
            <div class=\"search-form d-none d-lg-inline-block\">
              <div class=\"input-group\">
                <button type=\"button\" name=\"search\" id=\"search-btn\" class=\"btn btn-flat\">
                  <i class=\"mdi mdi-magnify\"></i>
                </button>
                <input type=\"text\" name=\"query\" id=\"search-input\" class=\"form-control\" placeholder=\"Rechercher...\" autofocus autocomplete=\"off\" />
              </div>
              <div id=\"search-results-container\">
                <ul id=\"search-results\"></ul>
              </div>
            </div>

            <div class=\"navbar-right\">
              <ul class=\"nav navbar-nav\">
                <!-- Notifications and User Account dropdowns here -->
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
              <div class=\"col-lg-12\">
                <div class=\"card card-default\">
                  <div class=\"card-header card-header-border-bottom\">
                    <h2>Liste des Utilisateurs</h2>
                   
<!-- Formulaire de recherche et tri -->
<div class=\"search-form mb-3\">
    <input type=\"text\" id=\"searchInput\" placeholder=\"Rechercher...\">
    <select id=\"sortFieldSelect\">
        <option value=\"id\">ID</option>
        <option value=\"nom\">Nom</option>
        <option value=\"prenom\">Prénom</option>
        <option value=\"age\">Age</option>
         <option value=\"numerotelephone\">Numéro de telephone</option>
        <option value=\"email\">Email</option>
        <option value=\"type\">Type</option>
    </select>
    <select id=\"sortDirectionSelect\">
        <option value=\"asc\">Croissant</option>
        <option value=\"desc\">Décroissant</option>
    </select>
</div>

<!-- Tableau des utilisateurs -->
<table class=\"table table-hover\">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Age</th>
            <th>Numéro de téléphone</th>
            <th>Email</th>
            <th>Type</th>
            <th>État</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody id=\"userTableBody\">
        <!-- Contenu dynamique chargé via AJAX -->
    </tbody>
</table>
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
      </div> <!-- End Page Wrapper -->
    </div> <!-- End Wrapper -->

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
    <script src=\"{{ asset('Back/plugins/toastr/toastr.min.js')}}\"></script>
    <script src=\"{{ asset('Back/js/sleek.js')}}\"></script>
    <link href=\"{{ asset('Back/options/optionswitch.css')}}\" rel=\"stylesheet\">
    <script src=\"{{ asset('Back/options/optionswitcher.js')}}\"></script>

    <!-- DataTables JS -->
    <script type=\"text/javascript\" src=\"https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js\"></script>

   <script src=\"{{ asset('Back/plugins/jquery/jquery.min.js')}}\"></script>
<script>
\$(document).ready(function () {
    function loadUsers() {
        let search = \$('#searchInput').val();
        let sortField = \$('#sortFieldSelect').val();
        let sortDirection = \$('#sortDirectionSelect').val();

        \$.ajax({
            url: '{{ path('app_get_users_ajax') }}',
            type: 'GET',
            data: {
                search: search,
                sortField: sortField,
                sortDirection: sortDirection
            },
            success: function (response) {
                let userTableBody = \$('#userTableBody');
                userTableBody.empty(); // Effacer le contenu précédent

                if (response.length === 0) {
                    userTableBody.append('<tr><td colspan=\"8\">Aucun utilisateur trouvé.</td></tr>');
                } else {
                    \$.each(response, function (index, user) {
                      let isActive = user.isActive ? 'Activer' : 'Désactiver';
                        let isBlockedText = user.isBlocked ? 'Bloqué' : 'Débloqué';
                        let isBlockedClass = user.isBlocked ? 'btn-danger' : 'btn-success';
                        let isApproved = user.isApproved ? 'Refuser' : 'Approuver';
                        userTableBody.append(`
                            <tr>
                                <td>\${user.id}</td>
                                <td>\${user.nom}</td>
                                <td>\${user.prenom}</td>
                                <td>\${user.age}</td>
                                <td>\${user.numerotelephone}</td>
                                <td>\${user.email}</td>
                                <td>\${user.type}</td>
                                <td>
                                    <button class=\"btn btn-sm \${user.isActive ? 'btn-success' : 'btn-danger'}\" 
                                            onclick=\"toggleActivate(\${user.id})\">
                                        \${user.isActive ? 'Actif' : 'Désactivé'}
                                    </button>
                                    <button class=\"btn btn-sm \${isBlockedClass}\" 
                                        onclick=\"toggleBlock(\${user.id})\">
                                    \${isBlockedText}
                                </button>
                                </td>
                                <td>
                                    <a href=\"\${user.editLink}\" class=\"btn btn-primary\">Modifier</a>
                                    <a href=\"\${user.deleteLink}\" class=\"btn btn-danger\" onclick=\"return confirm('Êtes-vous sûr ?');\">Supprimer</a>
                                </td>
                            </tr>
                        `);
                    });
                }
            },
            error: function () {
                alert('Erreur lors du chargement des utilisateurs.');
            }
        });
    }

    // Charger les utilisateurs au chargement de la page
    loadUsers();
    // Événements pour les actions
    function toggleActivate(userId) {
        \$.ajax({
            url: `{{ path('app_admin_toggle_activate', {'id': 0}) }}`.replace('0', userId),
            type: 'POST',
            success: function () {
                loadUsers(); // Mettre à jour la table
            },
            error: function () {
                alert('Erreur lors de la modification de l’état.');
            }
        });
    }

    function toggleBlock(userId) {
        \$.ajax({
            url: `{{ path('app_admin_toggle_block', {'id': 0}) }}`.replace('0', userId),
            type: 'POST',
            success: function () {
                loadUsers();
            },
            error: function () {
                alert('Erreur lors du blocage/déblocage.');
            }
        });
    }

    function toggleApprove(userId) {
        \$.ajax({
            url: `{{ path('app_admin_toggle_approve', {'id': 0}) }}`.replace('0', userId),
            type: 'POST',
            success: function () {
                loadUsers();
            },
            error: function () {
                alert('Erreur lors de l’approbation.');
            }
        });
    }


    // Appliquer la recherche et le tri dynamiquement
    \$('#searchInput, #sortFieldSelect, #sortDirectionSelect').on('change keyup', function () {
        loadUsers();
    });
});
</script>
  </body>
</html>", "Back office/user_list.html.twig", "C:\\Users\\bilel\\Downloads\\InnovaHealth-newbranch\\InnovaHealth-newbranch\\templates\\Back office\\user_list.html.twig");
    }
}
