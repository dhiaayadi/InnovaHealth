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

/* offre/statistique.html.twig */
class __TwigTemplate_6b96966967f153d38ab55eea6ee7645e extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "offre/statistique.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "offre/statistique.html.twig"));

        // line 1
        yield "<!DOCTYPE html>
<html lang=\"en\" dir=\"ltr\">
<head>
    <meta charset=\"utf-8\" />
    <meta http-equiv=\"X-UA-Compatible\" content=\"IE=edge\" />
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\" />
    <meta name=\"description\" content=\"Sleek Dashboard - Free Bootstrap 4 Admin Dashboard Template and UI Kit. It is very powerful bootstrap admin dashboard, which allows you to build products like admin panels, content management systems and CRMs etc.\">
    <title>Liste des Offres et Sponsors - Sleek Admin Dashboard</title>

    <!-- GOOGLE FONTS -->
    <link href=\"https://fonts.googleapis.com/css?family=Montserrat:400,500|Poppins:400,500,600,700|Roboto:400,500\" rel=\"stylesheet\" />
    <link href=\"https://cdn.materialdesignicons.com/4.4.95/css/materialdesignicons.min.css\" rel=\"stylesheet\" />

    <!-- PLUGINS CSS STYLE -->
    <link href=\"";
        // line 15
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/simplebar/simplebar.css"), "html", null, true);
        yield "\" rel=\"stylesheet\" />
    <link href=\"";
        // line 16
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/nprogress/nprogress.css"), "html", null, true);
        yield "\" rel=\"stylesheet\" />

    <!-- DataTables CSS -->
    <link rel=\"stylesheet\" type=\"text/css\" href=\"https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css\">

    <!-- SLEEK CSS -->
    <link id=\"sleek-css\" rel=\"stylesheet\" href=\"";
        // line 22
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/css/sleek.css"), "html", null, true);
        yield "\" />

    <!-- FAVICON -->
    <link href=\"";
        // line 25
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/img/favicon.png"), "html", null, true);
        yield "\" rel=\"shortcut icon\" />

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
      <script src=\"https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js\"></script>
      <script src=\"https://oss.maxcdn.com/respond/1.4.2/respond.min.js\"></script>
    <![endif]-->
    <script src=\"";
        // line 32
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/nprogress/nprogress.js"), "html", null, true);
        yield "\"></script>
</head>

<body class=\"header-fixed sidebar-fixed sidebar-dark header-light\" id=\"body\">
    <script>
        NProgress.configure({ showSpinner: false });
        NProgress.start();
    </script>

    <!-- ==================================== ——— WRAPPER ===================================== -->
    <div class=\"wrapper\">
        <!-- Github Link -->
        <a href=\"https://github.com/tafcoder/sleek-dashboard\" target=\"_blank\" class=\"github-link\">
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

        <!-- ==================================== ——— LEFT SIDEBAR WITH OUT FOOTER ===================================== -->
        <aside class=\"left-sidebar bg-sidebar\">
            <div id=\"sidebar\" class=\"sidebar sidebar-with-footer\">
                <!-- Application Brand -->
                <div class=\"app-brand\">
                    <a href=\"";
        // line 62
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_dashboard");
        yield "\" title=\"Sleek Dashboard\">
                    
                        <svg class=\"brand-icon\" xmlns=\"http://www.w3.org/2000/svg\" preserveAspectRatio=\"xMidYMid\" width=\"30\" height=\"33\" viewBox=\"0 0 30 33\">
                            <g fill=\"none\" fill-rule=\"evenodd\">
                                <path class=\"logo-fill-blue\" fill=\"#7DBCFF\" d=\"M0 4v25l8 4V0zM22 4v25l8 4V0z\" />
                                <path class=\"logo-fill-white\" fill=\"#FFF\" d=\"M11 4v25l8 4V0z\" />
                            </g>
                        </svg>
                        <span class=\"brand-name text-truncate\">Sleek Dashboard</span>
                    </a>
                </div>

                <!-- Sidebar Menu -->
                <div class=\"\" data-simplebar style=\"height: 100%;\">
                    <ul class=\"nav sidebar-inner\" id=\"sidebar-menu\">
                        <!-- Sidebar items here -->
                        <li class=\"has-sub\">
                            <a class=\"sidenav-item-link\" href=\"javascript:void(0)\" data-toggle=\"collapse\" data-target=\"#offres\" aria-expanded=\"false\" aria-controls=\"offres\">
                                <i class=\"mdi mdi-email-mark-as-unread\"></i>
                                <span class=\"nav-text\">Offres</span> <b class=\"caret\"></b>
                            </a>
                            <ul class=\"collapse\" id=\"offres\" data-parent=\"#sidebar-menu\">
                                <div class=\"sub-menu\">
                                    <li>
                                        <a class=\"sidenav-item-link\" href=\"";
        // line 86
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_offre_ajouter");
        yield "\">
                                            <span class=\"nav-text\">Ajouter Offre</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a class=\"sidenav-item-link\" href=\"";
        // line 91
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_offre_liste");
        yield "\">
                                            <span class=\"nav-text\">Liste des Offres</span>
                                        </a>
                                    </li>
                                </div>
                            </ul>
                        </li>
                    </ul>
                </div>

                <!-- Sidebar Footer -->
                <div class=\"sidebar-footer\">
                    <hr class=\"separator mb-0\" />
                    <div class=\"sidebar-footer-content\">
                        <h6 class=\"text-uppercase\">Cpu Uses <span class=\"float-right\">40%</span></h6>
                        <div class=\"progress progress-xs\">
                            <div class=\"progress-bar active\" style=\"width: 40%;\" role=\"progressbar\"></div>
                        </div>
                        <h6 class=\"text-uppercase\">Memory Uses <span class=\"float-right\">65%</span></h6>
                        <div class=\"progress progress-xs\">
                            <div class=\"progress-bar progress-bar-warning\" style=\"width: 65%;\" role=\"progressbar\"></div>
                        </div>
                    </div>
                </div>
            </div>
        </aside>

        <!-- ==================================== ——— PAGE WRAPPER ===================================== -->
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

            <!-- ==================================== ——— CONTENT WRAPPER ===================================== -->
            <div class=\"content-wrapper\">
           ";
        // line 150
        yield from $this->unwrap()->yieldBlock('body', $context, $blocks);
        // line 199
        yield "
    <!-- Javascript -->
    <script src=\"";
        // line 201
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/jquery/jquery.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 202
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/bootstrap/js/bootstrap.bundle.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 203
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/simplebar/simplebar.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 204
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/js/sleek.js"), "html", null, true);
        yield "\"></script>
    <link href=\"";
        // line 205
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/options/optionswitch.css"), "html", null, true);
        yield "\" rel=\"stylesheet\">
    <script src=\"";
        // line 206
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/options/optionswitcher.js"), "html", null, true);
        yield "\"></script>

    <!-- DataTables JS -->
    <script type=\"text/javascript\" src=\"https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js\"></script>
<script src=\"https://cdn.jsdelivr.net/npm/chart.js\"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('salesChart').getContext('2d');

        // Créer un dégradé pour l'arrière-plan de la ligne
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(54, 162, 235, 0.6)'); // Bleu clair
        gradient.addColorStop(1, 'rgba(54, 162, 235, 0)');   // Transparent

        const salesChart = new Chart(ctx, {
            type: 'line', // Type de graphique (ligne)
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'], // Mois de l'année
                datasets: [{
                    label: 'Nombre d\\'offres',
                    data: ";
        // line 226
        yield json_encode((isset($context["offresParMois"]) || array_key_exists("offresParMois", $context) ? $context["offresParMois"] : (function () { throw new RuntimeError('Variable "offresParMois" does not exist.', 226, $this->source); })()));
        yield ", // Données dynamiques
                    backgroundColor: gradient, // Dégradé pour l'arrière-plan
                    borderColor: 'rgba(54, 162, 235, 1)', // Couleur de la ligne
                    borderWidth: 3, // Épaisseur de la ligne
                    pointRadius: 5, // Taille des points
                    pointBackgroundColor: 'rgba(54, 162, 235, 1)', // Couleur des points
                    pointBorderColor: '#fff', // Bordure des points
                    pointHoverRadius: 7, // Taille des points au survol
                    fill: true, // Remplir l'arrière-plan sous la ligne
                    tension: 0.4 // Courbure de la ligne
                }]
            },
            options: {
                responsive: true, // Rendre le graphique responsive
                maintainAspectRatio: false, // Ne pas maintenir le ratio d'aspect
                scales: {
                    y: {
                        beginAtZero: true, // Commencer l'axe Y à 0
                        grid: {
                            color: 'rgba(200, 200, 200, 0.2)' // Couleur de la grille de l'axe Y
                        },
                        ticks: {
                            color: '#666', // Couleur des étiquettes de l'axe Y
                            font: {
                                size: 12
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false // Masquer la grille de l'axe X
                        },
                        ticks: {
                            color: '#666', // Couleur des étiquettes de l'axe X
                            font: {
                                size: 12
                            }
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: true, // Afficher la légende
                        position: 'top',
                        labels: {
                            color: '#666', // Couleur du texte de la légende
                            font: {
                                size: 14
                            }
                        }
                    },
                    title: {
                        display: true,
                        text: 'Statistiques annuelles des offres', // Titre du graphique
                        color: '#333', // Couleur du titre
                        font: {
                            size: 18,
                            weight: 'bold'
                        }
                    }
                },
                animation: {
                    duration: 1000, // Durée de l'animation
                    easing: 'easeInOutQuad' // Type d'animation
                }
            }
        });
    });
</script>
    
</body>
</html>";
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    // line 150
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

        // line 151
        yield "<div class=\"container\">
    <h1 class=\"mt-5\">Statistiques des offres</h1>

    <div class=\"row mt-4\">
        <div class=\"col-md-4\">
            <div class=\"card text-white bg-primary mb-3\">
                <div class=\"card-header\">Total des offres</div>
                <div class=\"card-body\">
                    <h5 class=\"card-title\">";
        // line 159
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["totalOffres"]) || array_key_exists("totalOffres", $context) ? $context["totalOffres"] : (function () { throw new RuntimeError('Variable "totalOffres" does not exist.', 159, $this->source); })()), "html", null, true);
        yield "</h5>
                    <p class=\"card-text\">Nombre total d'offres disponibles.</p>
                </div>
            </div>
        </div>

        <div class=\"col-md-4\">
            <div class=\"card text-white bg-success mb-3\">
                <div class=\"card-header\">Offres actives</div>
                <div class=\"card-body\">
                    <h5 class=\"card-title\">";
        // line 169
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["offresActives"]) || array_key_exists("offresActives", $context) ? $context["offresActives"] : (function () { throw new RuntimeError('Variable "offresActives" does not exist.', 169, $this->source); })()), "html", null, true);
        yield "</h5>
                    <p class=\"card-text\">Nombre d'offres actuellement actives.</p>
                </div>
            </div>
        </div>

        <div class=\"col-md-4\">
            <div class=\"card text-white bg-danger mb-3\">
                <div class=\"card-header\">Offres expirées</div>
                <div class=\"card-body\">
                    <h5 class=\"card-title\">";
        // line 179
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["offresExpirees"]) || array_key_exists("offresExpirees", $context) ? $context["offresExpirees"] : (function () { throw new RuntimeError('Variable "offresExpirees" does not exist.', 179, $this->source); })()), "html", null, true);
        yield "</h5>
                    <p class=\"card-text\">Nombre d'offres ayant expiré.</p>
                </div>
            </div>
        </div>
    </div>
</div>
     <div class=\"col-md-12\">
            <div class=\"card\">
                <div class=\"card-header\">
                    <h5 class=\"card-title\">Statistiques annuelles des offres</h5>
                </div>
                <div class=\"card-body\">
                     <canvas id=\"salesChart\" style=\"height: 400px;\"></canvas>
                </div>
            </div>
        </div>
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
        return "offre/statistique.html.twig";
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
        return array (  405 => 179,  392 => 169,  379 => 159,  369 => 151,  356 => 150,  273 => 226,  250 => 206,  246 => 205,  242 => 204,  238 => 203,  234 => 202,  230 => 201,  226 => 199,  224 => 150,  162 => 91,  154 => 86,  127 => 62,  94 => 32,  84 => 25,  78 => 22,  69 => 16,  65 => 15,  49 => 1,);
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
    <title>Liste des Offres et Sponsors - Sleek Admin Dashboard</title>

    <!-- GOOGLE FONTS -->
    <link href=\"https://fonts.googleapis.com/css?family=Montserrat:400,500|Poppins:400,500,600,700|Roboto:400,500\" rel=\"stylesheet\" />
    <link href=\"https://cdn.materialdesignicons.com/4.4.95/css/materialdesignicons.min.css\" rel=\"stylesheet\" />

    <!-- PLUGINS CSS STYLE -->
    <link href=\"{{ asset('back-office/plugins/simplebar/simplebar.css') }}\" rel=\"stylesheet\" />
    <link href=\"{{ asset('back-office/plugins/nprogress/nprogress.css') }}\" rel=\"stylesheet\" />

    <!-- DataTables CSS -->
    <link rel=\"stylesheet\" type=\"text/css\" href=\"https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css\">

    <!-- SLEEK CSS -->
    <link id=\"sleek-css\" rel=\"stylesheet\" href=\"{{ asset('back-office/css/sleek.css') }}\" />

    <!-- FAVICON -->
    <link href=\"{{ asset('back-office/img/favicon.png') }}\" rel=\"shortcut icon\" />

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
      <script src=\"https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js\"></script>
      <script src=\"https://oss.maxcdn.com/respond/1.4.2/respond.min.js\"></script>
    <![endif]-->
    <script src=\"{{ asset('back-office/plugins/nprogress/nprogress.js') }}\"></script>
</head>

<body class=\"header-fixed sidebar-fixed sidebar-dark header-light\" id=\"body\">
    <script>
        NProgress.configure({ showSpinner: false });
        NProgress.start();
    </script>

    <!-- ==================================== ——— WRAPPER ===================================== -->
    <div class=\"wrapper\">
        <!-- Github Link -->
        <a href=\"https://github.com/tafcoder/sleek-dashboard\" target=\"_blank\" class=\"github-link\">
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

        <!-- ==================================== ——— LEFT SIDEBAR WITH OUT FOOTER ===================================== -->
        <aside class=\"left-sidebar bg-sidebar\">
            <div id=\"sidebar\" class=\"sidebar sidebar-with-footer\">
                <!-- Application Brand -->
                <div class=\"app-brand\">
                    <a href=\"{{ path('app_admin_dashboard')}}\" title=\"Sleek Dashboard\">
                    
                        <svg class=\"brand-icon\" xmlns=\"http://www.w3.org/2000/svg\" preserveAspectRatio=\"xMidYMid\" width=\"30\" height=\"33\" viewBox=\"0 0 30 33\">
                            <g fill=\"none\" fill-rule=\"evenodd\">
                                <path class=\"logo-fill-blue\" fill=\"#7DBCFF\" d=\"M0 4v25l8 4V0zM22 4v25l8 4V0z\" />
                                <path class=\"logo-fill-white\" fill=\"#FFF\" d=\"M11 4v25l8 4V0z\" />
                            </g>
                        </svg>
                        <span class=\"brand-name text-truncate\">Sleek Dashboard</span>
                    </a>
                </div>

                <!-- Sidebar Menu -->
                <div class=\"\" data-simplebar style=\"height: 100%;\">
                    <ul class=\"nav sidebar-inner\" id=\"sidebar-menu\">
                        <!-- Sidebar items here -->
                        <li class=\"has-sub\">
                            <a class=\"sidenav-item-link\" href=\"javascript:void(0)\" data-toggle=\"collapse\" data-target=\"#offres\" aria-expanded=\"false\" aria-controls=\"offres\">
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
                                </div>
                            </ul>
                        </li>
                    </ul>
                </div>

                <!-- Sidebar Footer -->
                <div class=\"sidebar-footer\">
                    <hr class=\"separator mb-0\" />
                    <div class=\"sidebar-footer-content\">
                        <h6 class=\"text-uppercase\">Cpu Uses <span class=\"float-right\">40%</span></h6>
                        <div class=\"progress progress-xs\">
                            <div class=\"progress-bar active\" style=\"width: 40%;\" role=\"progressbar\"></div>
                        </div>
                        <h6 class=\"text-uppercase\">Memory Uses <span class=\"float-right\">65%</span></h6>
                        <div class=\"progress progress-xs\">
                            <div class=\"progress-bar progress-bar-warning\" style=\"width: 65%;\" role=\"progressbar\"></div>
                        </div>
                    </div>
                </div>
            </div>
        </aside>

        <!-- ==================================== ——— PAGE WRAPPER ===================================== -->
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

            <!-- ==================================== ——— CONTENT WRAPPER ===================================== -->
            <div class=\"content-wrapper\">
           {% block body %}
<div class=\"container\">
    <h1 class=\"mt-5\">Statistiques des offres</h1>

    <div class=\"row mt-4\">
        <div class=\"col-md-4\">
            <div class=\"card text-white bg-primary mb-3\">
                <div class=\"card-header\">Total des offres</div>
                <div class=\"card-body\">
                    <h5 class=\"card-title\">{{ totalOffres }}</h5>
                    <p class=\"card-text\">Nombre total d'offres disponibles.</p>
                </div>
            </div>
        </div>

        <div class=\"col-md-4\">
            <div class=\"card text-white bg-success mb-3\">
                <div class=\"card-header\">Offres actives</div>
                <div class=\"card-body\">
                    <h5 class=\"card-title\">{{ offresActives }}</h5>
                    <p class=\"card-text\">Nombre d'offres actuellement actives.</p>
                </div>
            </div>
        </div>

        <div class=\"col-md-4\">
            <div class=\"card text-white bg-danger mb-3\">
                <div class=\"card-header\">Offres expirées</div>
                <div class=\"card-body\">
                    <h5 class=\"card-title\">{{ offresExpirees }}</h5>
                    <p class=\"card-text\">Nombre d'offres ayant expiré.</p>
                </div>
            </div>
        </div>
    </div>
</div>
     <div class=\"col-md-12\">
            <div class=\"card\">
                <div class=\"card-header\">
                    <h5 class=\"card-title\">Statistiques annuelles des offres</h5>
                </div>
                <div class=\"card-body\">
                     <canvas id=\"salesChart\" style=\"height: 400px;\"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
{% endblock %}

    <!-- Javascript -->
    <script src=\"{{ asset('back-office/plugins/jquery/jquery.min.js') }}\"></script>
    <script src=\"{{ asset('back-office/plugins/bootstrap/js/bootstrap.bundle.min.js') }}\"></script>
    <script src=\"{{ asset('back-office/plugins/simplebar/simplebar.min.js') }}\"></script>
    <script src=\"{{ asset('back-office/js/sleek.js') }}\"></script>
    <link href=\"{{ asset('back-office/options/optionswitch.css') }}\" rel=\"stylesheet\">
    <script src=\"{{ asset('back-office/options/optionswitcher.js') }}\"></script>

    <!-- DataTables JS -->
    <script type=\"text/javascript\" src=\"https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js\"></script>
<script src=\"https://cdn.jsdelivr.net/npm/chart.js\"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('salesChart').getContext('2d');

        // Créer un dégradé pour l'arrière-plan de la ligne
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(54, 162, 235, 0.6)'); // Bleu clair
        gradient.addColorStop(1, 'rgba(54, 162, 235, 0)');   // Transparent

        const salesChart = new Chart(ctx, {
            type: 'line', // Type de graphique (ligne)
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'], // Mois de l'année
                datasets: [{
                    label: 'Nombre d\\'offres',
                    data: {{ offresParMois|json_encode|raw }}, // Données dynamiques
                    backgroundColor: gradient, // Dégradé pour l'arrière-plan
                    borderColor: 'rgba(54, 162, 235, 1)', // Couleur de la ligne
                    borderWidth: 3, // Épaisseur de la ligne
                    pointRadius: 5, // Taille des points
                    pointBackgroundColor: 'rgba(54, 162, 235, 1)', // Couleur des points
                    pointBorderColor: '#fff', // Bordure des points
                    pointHoverRadius: 7, // Taille des points au survol
                    fill: true, // Remplir l'arrière-plan sous la ligne
                    tension: 0.4 // Courbure de la ligne
                }]
            },
            options: {
                responsive: true, // Rendre le graphique responsive
                maintainAspectRatio: false, // Ne pas maintenir le ratio d'aspect
                scales: {
                    y: {
                        beginAtZero: true, // Commencer l'axe Y à 0
                        grid: {
                            color: 'rgba(200, 200, 200, 0.2)' // Couleur de la grille de l'axe Y
                        },
                        ticks: {
                            color: '#666', // Couleur des étiquettes de l'axe Y
                            font: {
                                size: 12
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false // Masquer la grille de l'axe X
                        },
                        ticks: {
                            color: '#666', // Couleur des étiquettes de l'axe X
                            font: {
                                size: 12
                            }
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: true, // Afficher la légende
                        position: 'top',
                        labels: {
                            color: '#666', // Couleur du texte de la légende
                            font: {
                                size: 14
                            }
                        }
                    },
                    title: {
                        display: true,
                        text: 'Statistiques annuelles des offres', // Titre du graphique
                        color: '#333', // Couleur du titre
                        font: {
                            size: 18,
                            weight: 'bold'
                        }
                    }
                },
                animation: {
                    duration: 1000, // Durée de l'animation
                    easing: 'easeInOutQuad' // Type d'animation
                }
            }
        });
    });
</script>
    
</body>
</html>", "offre/statistique.html.twig", "C:\\Users\\Dhia\\Downloads\\InnovaHealth-int\\InnovaHealth-int\\templates\\offre\\statistique.html.twig");
    }
}
