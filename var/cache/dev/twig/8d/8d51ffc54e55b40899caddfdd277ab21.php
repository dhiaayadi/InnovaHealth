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

/* offre/listepatient.html.twig */
class __TwigTemplate_b6b0544a48751d0317bc8e01b8814072 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "offre/listepatient.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "offre/listepatient.html.twig"));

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

    <!-- SLEEK CSS -->
    <link id=\"sleek-css\" rel=\"stylesheet\" href=\"";
        // line 19
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/css/sleek.css"), "html", null, true);
        yield "\" />

    <!-- FAVICON -->
    <link href=\"";
        // line 22
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/img/favicon.png"), "html", null, true);
        yield "\" rel=\"shortcut icon\" />

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
      <script src=\"https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js\"></script>
      <script src=\"https://oss.maxcdn.com/respond/1.4.2/respond.min.js\"></script>
    <![endif]-->
    <script src=\"";
        // line 29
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
        // line 59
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
        // line 82
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_offre_ajouter");
        yield "\">
                                            <span class=\"nav-text\">Ajouter Offre</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a class=\"sidenav-item-link\" href=\"";
        // line 87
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
    <div class=\"content\">
        <div class=\"row\">
            <div class=\"col-lg-12\">
                <div class=\"card card-default\">
                    <div class=\"card-header card-header-border-bottom\">
                        <h2>Liste des Commandes</h2>
                    </div>
                    <div class=\"card-body\">
                   <table class=\"table table-hover\" id=\"commandes-table\">
    <thead>
        <tr>
            <th scope=\"col\">#</th>
            <th scope=\"col\">Nom</th>
            <th scope=\"col\">Prénom</th>
            <th scope=\"col\">Montant Total</th>
            <th scope=\"col\">Adresse de Livraison</th>
            <th scope=\"col\">Adresse Email</th>
            <th scope=\"col\">Offres Achetées</th> <!-- Nouvelle colonne pour les offres -->
            <th scope=\"col\">Remarques</th>
            <th scope=\"col\">Actions</th>
        </tr>
    </thead>
    <tbody>
        ";
        // line 169
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["commandes"]) || array_key_exists("commandes", $context) ? $context["commandes"] : (function () { throw new RuntimeError('Variable "commandes" does not exist.', 169, $this->source); })()));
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
        foreach ($context['_seq'] as $context["_key"] => $context["commande"]) {
            // line 170
            yield "            <tr>
                <th scope=\"row\">";
            // line 171
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, false, 171), "html", null, true);
            yield "</th>
                <td>";
            // line 172
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["commande"], "nom", [], "any", false, false, false, 172), "html", null, true);
            yield "</td>
                <td>";
            // line 173
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["commande"], "prenom", [], "any", false, false, false, 173), "html", null, true);
            yield "</td>
                <td>";
            // line 174
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["commande"], "montantTotal", [], "any", false, false, false, 174), "html", null, true);
            yield "</td>
                <td>";
            // line 175
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["commande"], "adresseComplete", [], "any", false, false, false, 175), "html", null, true);
            yield "</td>
                <td>";
            // line 176
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["commande"], "adresseMail", [], "any", false, false, false, 176), "html", null, true);
            yield "</td>
                <td>
                    ";
            // line 178
            if ( !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, $context["commande"], "offres", [], "any", false, false, false, 178))) {
                // line 179
                yield "                        <ul>
                            ";
                // line 180
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["commande"], "offres", [], "any", false, false, false, 180));
                foreach ($context['_seq'] as $context["_key"] => $context["offre"]) {
                    // line 181
                    yield "                                <li>";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["offre"], "nom", [], "any", false, false, false, 181), "html", null, true);
                    yield " (";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["offre"], "prix", [], "any", false, false, false, 181), "html", null, true);
                    yield " €)</li> <!-- Afficher le nom et le prix de l'offre -->
                            ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['offre'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 183
                yield "                        </ul>
                    ";
            } else {
                // line 185
                yield "                        Aucune offre associée.
                    ";
            }
            // line 187
            yield "                </td>
                <td>";
            // line 188
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["commande"], "remarques", [], "any", false, false, false, 188), "html", null, true);
            yield "</td>
                <td>
                    <a href=\"";
            // line 190
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_commande_supprimer", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["commande"], "id", [], "any", false, false, false, 190)]), "html", null, true);
            yield "\" class=\"btn btn-sm btn-danger\" onclick=\"return confirm('Êtes-vous sûr de vouloir supprimer cette commande ?')\">Supprimer</a>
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
        // line 193
        if (!$context['_iterated']) {
            // line 194
            yield "            <tr>
                <td colspan=\"9\" class=\"text-center\">Aucune commande trouvée.</td>
            </tr>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['commande'], $context['_parent'], $context['_iterated'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 198
        yield "    </tbody>
</table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
    <!-- Javascript -->
    <script src=\"";
        // line 207
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/jquery/jquery.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 208
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/bootstrap/js/bootstrap.bundle.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 209
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/simplebar/simplebar.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 210
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/js/sleek.js"), "html", null, true);
        yield "\"></script>
    <link href=\"";
        // line 211
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/options/optionswitch.css"), "html", null, true);
        yield "\" rel=\"stylesheet\">
    <script src=\"";
        // line 212
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/options/optionswitcher.js"), "html", null, true);
        yield "\"></script>

    <script>
        document.getElementById('search-input').addEventListener('input', function() {
            const searchValue = this.value.toLowerCase();
            const rows = document.querySelectorAll('#offres-table tbody tr, #sponsors-table tbody tr');

            rows.forEach(row => {
                const cells = row.querySelectorAll('td');
                let match = false;
                cells.forEach(cell => {
                    if (cell.textContent.toLowerCase().includes(searchValue)) {
                        match = true;
                    }
                });
                if (match) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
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

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "offre/listepatient.html.twig";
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
        return array (  382 => 212,  378 => 211,  374 => 210,  370 => 209,  366 => 208,  362 => 207,  351 => 198,  342 => 194,  340 => 193,  324 => 190,  319 => 188,  316 => 187,  312 => 185,  308 => 183,  297 => 181,  293 => 180,  290 => 179,  288 => 178,  283 => 176,  279 => 175,  275 => 174,  271 => 173,  267 => 172,  263 => 171,  260 => 170,  242 => 169,  157 => 87,  149 => 82,  123 => 59,  90 => 29,  80 => 22,  74 => 19,  68 => 16,  64 => 15,  48 => 1,);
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
    <div class=\"content\">
        <div class=\"row\">
            <div class=\"col-lg-12\">
                <div class=\"card card-default\">
                    <div class=\"card-header card-header-border-bottom\">
                        <h2>Liste des Commandes</h2>
                    </div>
                    <div class=\"card-body\">
                   <table class=\"table table-hover\" id=\"commandes-table\">
    <thead>
        <tr>
            <th scope=\"col\">#</th>
            <th scope=\"col\">Nom</th>
            <th scope=\"col\">Prénom</th>
            <th scope=\"col\">Montant Total</th>
            <th scope=\"col\">Adresse de Livraison</th>
            <th scope=\"col\">Adresse Email</th>
            <th scope=\"col\">Offres Achetées</th> <!-- Nouvelle colonne pour les offres -->
            <th scope=\"col\">Remarques</th>
            <th scope=\"col\">Actions</th>
        </tr>
    </thead>
    <tbody>
        {% for commande in commandes %}
            <tr>
                <th scope=\"row\">{{ loop.index }}</th>
                <td>{{ commande.nom }}</td>
                <td>{{ commande.prenom }}</td>
                <td>{{ commande.montantTotal }}</td>
                <td>{{ commande.adresseComplete }}</td>
                <td>{{ commande.adresseMail }}</td>
                <td>
                    {% if commande.offres is not empty %}
                        <ul>
                            {% for offre in commande.offres %}
                                <li>{{ offre.nom }} ({{ offre.prix }} €)</li> <!-- Afficher le nom et le prix de l'offre -->
                            {% endfor %}
                        </ul>
                    {% else %}
                        Aucune offre associée.
                    {% endif %}
                </td>
                <td>{{ commande.remarques }}</td>
                <td>
                    <a href=\"{{ path('app_commande_supprimer', {'id': commande.id}) }}\" class=\"btn btn-sm btn-danger\" onclick=\"return confirm('Êtes-vous sûr de vouloir supprimer cette commande ?')\">Supprimer</a>
                </td>
            </tr>
        {% else %}
            <tr>
                <td colspan=\"9\" class=\"text-center\">Aucune commande trouvée.</td>
            </tr>
        {% endfor %}
    </tbody>
</table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
    <!-- Javascript -->
    <script src=\"{{ asset('back-office/plugins/jquery/jquery.min.js') }}\"></script>
    <script src=\"{{ asset('back-office/plugins/bootstrap/js/bootstrap.bundle.min.js') }}\"></script>
    <script src=\"{{ asset('back-office/plugins/simplebar/simplebar.min.js') }}\"></script>
    <script src=\"{{ asset('back-office/js/sleek.js') }}\"></script>
    <link href=\"{{ asset('back-office/options/optionswitch.css') }}\" rel=\"stylesheet\">
    <script src=\"{{ asset('back-office/options/optionswitcher.js') }}\"></script>

    <script>
        document.getElementById('search-input').addEventListener('input', function() {
            const searchValue = this.value.toLowerCase();
            const rows = document.querySelectorAll('#offres-table tbody tr, #sponsors-table tbody tr');

            rows.forEach(row => {
                const cells = row.querySelectorAll('td');
                let match = false;
                cells.forEach(cell => {
                    if (cell.textContent.toLowerCase().includes(searchValue)) {
                        match = true;
                    }
                });
                if (match) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>", "offre/listepatient.html.twig", "C:\\Users\\Dhia\\Downloads\\InnovaHealth-int\\InnovaHealth-int\\templates\\offre\\listepatient.html.twig");
    }
}
