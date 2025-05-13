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

/* rendezVous/indexx.html.twig */
class __TwigTemplate_cd7fe0c02729b52902fe4b7527b4aa5d extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "rendezVous/indexx.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "rendezVous/indexx.html.twig"));

        // line 1
        yield "<!DOCTYPE html>
<html lang=\"fr\" dir=\"ltr\">
<head>
    <meta charset=\"utf-8\" />
    <meta http-equiv=\"X-UA-Compatible\" content=\"IE=edge\" />
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\" />
    <meta name=\"description\" content=\"Sleek Dashboard - Free Bootstrap 4 Admin Dashboard Template and UI Kit.\">
    <title>Admin Dashboard - Sleek Admin Dashboard</title>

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
    <link href=\"";
        // line 17
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/jvectormap/jquery-jvectormap-2.0.3.css"), "html", null, true);
        yield "\" rel=\"stylesheet\" />
    <link href=\"";
        // line 18
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/daterangepicker/daterangepicker.css"), "html", null, true);
        yield "\" rel=\"stylesheet\" />
    <link href=\"";
        // line 19
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/toastr/toastr.min.css"), "html", null, true);
        yield "\" rel=\"stylesheet\" />

    <!-- SLEEK CSS -->
    <link id=\"sleek-css\" rel=\"stylesheet\" href=\"";
        // line 22
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/css/sleek.css"), "html", null, true);
        yield "\" />
    <link href=\"";
        // line 23
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/options/optionswitch.css"), "html", null, true);
        yield "\" rel=\"stylesheet\" />

    <!-- Flatpickr CSS -->
    <link rel=\"stylesheet\" href=\"https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css\">

    <!-- Font Awesome -->
    <link href=\"https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css\" rel=\"stylesheet\" />

    <!-- FAVICON -->
    <link href=\"";
        // line 32
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/img/favicon.png"), "html", null, true);
        yield "\" rel=\"shortcut icon\" />

    <!-- Custom Styles -->
    <style>
        .form-container, .table-container {
            background: white;
            padding: 40px 40px 30px;
            border-radius: 16px;
            width: 100%;
            max-width: 100%;
            box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.2);
            margin-bottom: 30px;
        }
        .card-header {
            padding: 10px 15px;
            background-color: #f7f7f7;
            border: none;
            text-align: center;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .card-body {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        .form-control, .form-check-input, .form-control-file {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
            box-sizing: border-box;
        }
        .form-control:focus {
            border-color: #4285f4;
            outline: none;
        }
        .form-check-input {
            margin-top: 3px;
        }
        .form-label {
            font-weight: 500;
            font-size: 14px;
        }
        .invalid-feedback {
            font-size: 12px;
            color: #dc3545;
            display: none;
        }
        .form-control:invalid, .form-control-file:invalid, select:invalid {
            border-color: #dc3545;
        }
        .form-control:invalid + .invalid-feedback,
        .form-control-file:invalid + .invalid-feedback,
        select:invalid + .invalid-feedback {
            display: block;
        }
        .btn {
            padding: 10px 20px;
            font-size: 16px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
        }
        .btn-primary {
            background-color: #4285f4;
            color: white;
        }
        .btn-success {
            background-color: #28a745;
            color: white;
        }
        .btn-danger {
            background-color: #dc3545;
            color: white;
        }
        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }
        .btn-close {
            font-size: 24px;
            border: none;
            background: transparent;
            color: #aaa;
            cursor: pointer;
        }
        .btn-close:hover {
            color: #333;
        }
        .card-footer {
            text-align: center;
            margin-top: 15px;
        }
        .card-footer button {
            margin: 0 10px;
        }
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .table th, .table td {
            vertical-align: middle;
        }
        .table .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }
        .pagination {
            justify-content: center;
        }
        .pagination .page-link {
            color: #4285f4;
        }
        .pagination .page-item.active .page-link {
            background-color: #4285f4;
            border-color: #4285f4;
            color: white;
        }
        @media (max-width: 768px) {
            .form-container, .table-container {
                width: 90%;
            }
            .form-group {
                gap: 8px;
            }
            .table-responsive {
                font-size: 14px;
            }
        }
    </style>

    <!-- HTML5 shim and Respond.js for IE8 support -->
    <!--[if lt IE 9]>
      <script src=\"https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js\"></script>
      <script src=\"https://oss.maxcdn.com/respond/1.4.2/respond.min.js\"></script>
    <![endif]-->
    <script src=\"";
        // line 186
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/nprogress/nprogress.js"), "html", null, true);
        yield "\"></script>
</head>

<body class=\"header-fixed sidebar-fixed sidebar-dark header-light\" id=\"body\">
    <script>
        NProgress.configure({ showSpinner: false });
        NProgress.start();
    </script>

    <!-- Flatpickr JS -->
    <script src=\"https://cdn.jsdelivr.net/npm/flatpickr\"></script>
    <!-- date-fns for relative time -->
    <script src=\"https://cdn.jsdelivr.net/npm/date-fns@2.30.0/dist/date-fns.min.js\"></script>

    <!-- WRAPPER -->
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

        <!-- LEFT SIDEBAR -->
        <aside class=\"left-sidebar bg-sidebar\">
            <div id=\"sidebar\" class=\"sidebar sidebar-with-footer\">
                <!-- Application Brand -->
                <div class=\"app-brand\">
                    <a href=\"/\">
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
                        <!-- Gestion Rendez-vous -->
                        <li class=\"has-sub\">
                            <a class=\"sidenav-item-link\" href=\"javascript:void(0)\" data-toggle=\"collapse\" data-target=\"#formations\" aria-expanded=\"false\" aria-controls=\"formations\">
                                <i class=\"mdi mdi-email-mark-as-unread\"></i>
                                <span class=\"nav-text\">Gestion Rendez-vous</span> <b class=\"caret\"></b>
                            </a>
                            <ul class=\"collapse\" id=\"formations\" data-parent=\"#sidebar-menu\">
                                <div class=\"sub-menu\">
                                    <li>
                                        <a href=\"";
        // line 244
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("add_services");
        yield "\">Ajouter Services</a>
                                    </li>
                                    <li>
                                        <a href=\"";
        // line 247
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("all_services");
        yield "\">Liste des Services</a>
                                    </li>
                                    <li>
                                        <a href=\"";
        // line 250
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("afficher_rendezVous");
        yield "\">Liste des Rendez-vous</a>
                                    </li>
                                    <li>
                                        <a href=\"";
        // line 253
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("statistics");
        yield "\">Dashboard des statistiques</a>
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

        <!-- PAGE WRAPPER -->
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
                            <input type=\"text\" name=\"query\" id=\"search-input\" class=\"form-control\" placeholder=\"'button', 'chart' etc.\" autofocus autocomplete=\"off\" />
                        </div>
                        <div id=\"search-results-container\">
                            <ul id=\"search-results\"></ul>
                        </div>
                    </div>

                    <div class=\"navbar-right\">
                        <ul class=\"nav navbar-nav\">
                            <!-- Add notifications or user account dropdowns here if needed -->
                        </ul>
                    </div>
                </nav>
            </header>

            <!-- CONTENT WRAPPER -->
            <div class=\"content-wrapper\">
                <div class=\"content\">
                    <div class=\"row\">
                        <div class=\"col-lg-10 mx-auto\">
                            <!-- Appointment List -->
                            <div class=\"table-container\">
                                <div class=\"card\">
                                    <div class=\"card-header\">
                                        <h3 class=\"mb-0\">Liste des Rendez-vous</h3>
                                    </div>
                                    <div class=\"card-body\">
                                        <!-- Search Form -->
                                        <div class=\"row mb-4\">
                                            <div class=\"col-md-6 offset-md-3\">
                                                <form action=\"";
        // line 323
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_search");
        yield "\" method=\"GET\" class=\"form-inline\">
                                                    <div class=\"input-group w-100\">
                                                        <input type=\"text\" id=\"search-input-rdv\" name=\"q\" class=\"form-control\" placeholder=\"Rechercher par nom...\" value=\"";
        // line 325
        yield (((array_key_exists("searchTerm", $context) &&  !(null === $context["searchTerm"]))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["searchTerm"], "html", null, true)) : (""));
        yield "\">
                                                        <div class=\"input-group-append\">
                                                            <button type=\"submit\" class=\"btn btn-primary\">
                                                                <i class=\"fas fa-search\"></i> Rechercher
                                                            </button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>

                                        <!-- Add Rendez-vous Button -->
                                        <div class=\"text-right mb-4\">
                                            <a href=\"";
        // line 338
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("add_rendezVous");
        yield "\" class=\"btn btn-success\">
                                                <i class=\"fas fa-plus\"></i> Ajouter un Rendez-vous
                                            </a>
                                        </div>

                                        <!-- Appointment Table -->
                                        <div class=\"table-responsive\">
                                            <table class=\"table table-striped\" id=\"rdv-table\">
                                                <thead>
                                                    <tr>
                                                        <th>Titre</th>
                                                        <th>Nom du Client</th>
                                                        <th>Date et Heure de Début</th>
                                                        <th>Date et Heure de Fin</th>
                                                        <th>Service</th>
                                                        <th>Lieu</th>
                                                        <th>Adresse</th>
                                                        <th>Téléphone</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    ";
        // line 360
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["RendezVous"]) || array_key_exists("RendezVous", $context) ? $context["RendezVous"] : (function () { throw new RuntimeError('Variable "RendezVous" does not exist.', 360, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["rendezVous"]) {
            // line 361
            yield "                                                        <tr>
                                                            <td>";
            // line 362
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["rendezVous"], "title", [], "any", false, false, false, 362), "html", null, true);
            yield "</td>
                                                            <td>";
            // line 363
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["rendezVous"], "nomClient", [], "any", false, false, false, 363), "html", null, true);
            yield "</td>
                                                            <td data-date=\"";
            // line 364
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["rendezVous"], "start", [], "any", false, false, false, 364), "c"), "html", null, true);
            yield "\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["rendezVous"], "start", [], "any", false, false, false, 364), "d/m/Y H:i"), "html", null, true);
            yield " (<span class=\"relative-time\"></span>)</td>
                                                            <td data-date=\"";
            // line 365
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["rendezVous"], "end", [], "any", false, false, false, 365), "c"), "html", null, true);
            yield "\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["rendezVous"], "end", [], "any", false, false, false, 365), "d/m/Y H:i"), "html", null, true);
            yield " (<span class=\"relative-time\"></span>)</td>
                                                            <td>";
            // line 366
            yield ((CoreExtension::getAttribute($this->env, $this->source, $context["rendezVous"], "services", [], "any", false, false, false, 366)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["rendezVous"], "services", [], "any", false, false, false, 366), "titre", [], "any", false, false, false, 366), "html", null, true)) : ("N/A"));
            yield "</td>
                                                            <td>";
            // line 367
            yield ((CoreExtension::getAttribute($this->env, $this->source, $context["rendezVous"], "lieu", [], "any", false, false, false, 367)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["rendezVous"], "lieu", [], "any", false, false, false, 367), "html", null, true)) : ("N/A"));
            yield "</td>
                                                            <td>";
            // line 368
            yield ((CoreExtension::getAttribute($this->env, $this->source, $context["rendezVous"], "adresse", [], "any", false, false, false, 368)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["rendezVous"], "adresse", [], "any", false, false, false, 368), "html", null, true)) : ("N/A"));
            yield "</td>
                                                            <td>";
            // line 369
            yield ((CoreExtension::getAttribute($this->env, $this->source, $context["rendezVous"], "telephone", [], "any", false, false, false, 369)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["rendezVous"], "telephone", [], "any", false, false, false, 369), "html", null, true)) : ("N/A"));
            yield "</td>
                                                            <td>
                                                                <a href=\"";
            // line 371
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("updaterendez", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["rendezVous"], "id", [], "any", false, false, false, 371)]), "html", null, true);
            yield "\" class=\"btn btn-sm\" style=\"background-color: #4169E1; color: white;\">
                                                                    <i class=\"fas fa-edit\"></i> Modifier
                                                                </a>
                                                                <a href=\"";
            // line 374
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("deleterendez", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["rendezVous"], "id", [], "any", false, false, false, 374)]), "html", null, true);
            yield "\" class=\"btn btn-danger btn-sm\" onclick=\"return confirm('Êtes-vous sûr de vouloir supprimer ce rendez-vous ?');\">
                                                                    <i class=\"fas fa-trash\"></i> Supprimer
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    ";
            $context['_iterated'] = true;
        }
        // line 379
        if (!$context['_iterated']) {
            // line 380
            yield "                                                        <tr>
                                                            <td colspan=\"9\" class=\"text-center\">Aucun rendez-vous trouvé.</td>
                                                        </tr>
                                                    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['rendezVous'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 384
        yield "                                                </tbody>
                                            </table>
                                        </div>

                                        <!-- Pagination -->
                                        <nav aria-label=\"Page navigation\">
                                            <ul class=\"pagination\">
                                                ";
        // line 391
        if (CoreExtension::getAttribute($this->env, $this->source, (isset($context["RendezVous"]) || array_key_exists("RendezVous", $context) ? $context["RendezVous"] : (function () { throw new RuntimeError('Variable "RendezVous" does not exist.', 391, $this->source); })()), "hasPreviousPage", [], "any", false, false, false, 391)) {
            // line 392
            yield "                                                    <li class=\"page-item\">
                                                        <a class=\"page-link\" href=\"";
            // line 393
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("afficher_rendezVous", ["page" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["RendezVous"]) || array_key_exists("RendezVous", $context) ? $context["RendezVous"] : (function () { throw new RuntimeError('Variable "RendezVous" does not exist.', 393, $this->source); })()), "previousPage", [], "any", false, false, false, 393)]), "html", null, true);
            yield "\" aria-label=\"Previous\">
                                                            <span aria-hidden=\"true\">«</span>
                                                        </a>
                                                    </li>
                                                ";
        } else {
            // line 398
            yield "                                                    <li class=\"page-item disabled\">
                                                        <a class=\"page-link\" href=\"#\" aria-label=\"Previous\">
                                                            <span aria-hidden=\"true\">«</span>
                                                        </a>
                                                    </li>
                                                ";
        }
        // line 404
        yield "
                                                ";
        // line 405
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["RendezVous"]) || array_key_exists("RendezVous", $context) ? $context["RendezVous"] : (function () { throw new RuntimeError('Variable "RendezVous" does not exist.', 405, $this->source); })()), "iteratePages", [], "any", false, false, false, 405));
        foreach ($context['_seq'] as $context["_key"] => $context["page"]) {
            // line 406
            yield "                                                    <li class=\"page-item ";
            yield (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["RendezVous"]) || array_key_exists("RendezVous", $context) ? $context["RendezVous"] : (function () { throw new RuntimeError('Variable "RendezVous" does not exist.', 406, $this->source); })()), "currentPage", [], "any", false, false, false, 406) == $context["page"])) ? ("active") : (""));
            yield "\">
                                                        <a class=\"page-link\" href=\"";
            // line 407
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("afficher_rendezVous", ["page" => $context["page"]]), "html", null, true);
            yield "\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["page"], "html", null, true);
            yield "</a>
                                                    </li>
                                                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['page'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 410
        yield "
                                                ";
        // line 411
        if (CoreExtension::getAttribute($this->env, $this->source, (isset($context["RendezVous"]) || array_key_exists("RendezVous", $context) ? $context["RendezVous"] : (function () { throw new RuntimeError('Variable "RendezVous" does not exist.', 411, $this->source); })()), "hasNextPage", [], "any", false, false, false, 411)) {
            // line 412
            yield "                                                    <li class=\"page-item\">
                                                        <a class=\"page-link\" href=\"";
            // line 413
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("afficher_rendezVous", ["page" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["RendezVous"]) || array_key_exists("RendezVous", $context) ? $context["RendezVous"] : (function () { throw new RuntimeError('Variable "RendezVous" does not exist.', 413, $this->source); })()), "nextPage", [], "any", false, false, false, 413)]), "html", null, true);
            yield "\" aria-label=\"Next\">
                                                            <span aria-hidden=\"true\">»</span>
                                                        </a>
                                                    </li>
                                                ";
        } else {
            // line 418
            yield "                                                    <li class=\"page-item disabled\">
                                                        <a class=\"page-link\" href=\"#\" aria-label=\"Next\">
                                                            <span aria-hidden=\"true\">»</span>
                                                        </a>
                                                    </li>
                                                ";
        }
        // line 424
        yield "                                            </ul>
                                        </nav>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Javascript -->
    <script src=\"";
        // line 437
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/jquery/jquery.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 438
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/bootstrap/js/bootstrap.bundle.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 439
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/simplebar/simplebar.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 440
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/charts/Chart.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 441
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/js/chart.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 442
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/jvectormap/jquery-jvectormap-2.0.3.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 443
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/jvectormap/jquery-jvectormap-world-mill.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 444
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/js/vector-map.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 445
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/daterangepicker/moment.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 446
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/daterangepicker/daterangepicker.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 447
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/js/date-range.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 448
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/toastr/toastr.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 449
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/js/sleek.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 450
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/options/optionswitcher.js"), "html", null, true);
        yield "\"></script>
    <script>
        // Update relative time for appointment dates
        document.addEventListener('DOMContentLoaded', function () {
            const relativeTimeSpans = document.querySelectorAll('.relative-time');
            relativeTimeSpans.forEach(span => {
                const td = span.closest('td');
                const date = new Date(td.getAttribute('data-date'));
                span.textContent = dateFns.distanceInWordsToNow(date, { locale: dateFns.locale.fr, addSuffix: true });
            });

            // Client-side search functionality
            const searchInput = document.getElementById('search-input-rdv');
            const table = document.getElementById('rdv-table');
            const rows = table.querySelectorAll('tbody tr');

            searchInput.addEventListener('input', function () {
                const searchTerm = this.value.toLowerCase();
                rows.forEach(row => {
                    const clientName = row.cells[1].textContent.toLowerCase(); // Search by nomClient (second column)
                    row.style.display = clientName.includes(searchTerm) ? '' : 'none';
                });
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
        return "rendezVous/indexx.html.twig";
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
        return array (  673 => 450,  669 => 449,  665 => 448,  661 => 447,  657 => 446,  653 => 445,  649 => 444,  645 => 443,  641 => 442,  637 => 441,  633 => 440,  629 => 439,  625 => 438,  621 => 437,  606 => 424,  598 => 418,  590 => 413,  587 => 412,  585 => 411,  582 => 410,  571 => 407,  566 => 406,  562 => 405,  559 => 404,  551 => 398,  543 => 393,  540 => 392,  538 => 391,  529 => 384,  520 => 380,  518 => 379,  508 => 374,  502 => 371,  497 => 369,  493 => 368,  489 => 367,  485 => 366,  479 => 365,  473 => 364,  469 => 363,  465 => 362,  462 => 361,  457 => 360,  432 => 338,  416 => 325,  411 => 323,  338 => 253,  332 => 250,  326 => 247,  320 => 244,  259 => 186,  102 => 32,  90 => 23,  86 => 22,  80 => 19,  76 => 18,  72 => 17,  68 => 16,  64 => 15,  48 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!DOCTYPE html>
<html lang=\"fr\" dir=\"ltr\">
<head>
    <meta charset=\"utf-8\" />
    <meta http-equiv=\"X-UA-Compatible\" content=\"IE=edge\" />
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\" />
    <meta name=\"description\" content=\"Sleek Dashboard - Free Bootstrap 4 Admin Dashboard Template and UI Kit.\">
    <title>Admin Dashboard - Sleek Admin Dashboard</title>

    <!-- GOOGLE FONTS -->
    <link href=\"https://fonts.googleapis.com/css?family=Montserrat:400,500|Poppins:400,500,600,700|Roboto:400,500\" rel=\"stylesheet\" />
    <link href=\"https://cdn.materialdesignicons.com/4.4.95/css/materialdesignicons.min.css\" rel=\"stylesheet\" />

    <!-- PLUGINS CSS STYLE -->
    <link href=\"{{ asset('back-office/plugins/simplebar/simplebar.css') }}\" rel=\"stylesheet\" />
    <link href=\"{{ asset('back-office/plugins/nprogress/nprogress.css') }}\" rel=\"stylesheet\" />
    <link href=\"{{ asset('back-office/plugins/jvectormap/jquery-jvectormap-2.0.3.css') }}\" rel=\"stylesheet\" />
    <link href=\"{{ asset('back-office/plugins/daterangepicker/daterangepicker.css') }}\" rel=\"stylesheet\" />
    <link href=\"{{ asset('back-office/plugins/toastr/toastr.min.css') }}\" rel=\"stylesheet\" />

    <!-- SLEEK CSS -->
    <link id=\"sleek-css\" rel=\"stylesheet\" href=\"{{ asset('back-office/css/sleek.css') }}\" />
    <link href=\"{{ asset('back-office/options/optionswitch.css') }}\" rel=\"stylesheet\" />

    <!-- Flatpickr CSS -->
    <link rel=\"stylesheet\" href=\"https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css\">

    <!-- Font Awesome -->
    <link href=\"https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css\" rel=\"stylesheet\" />

    <!-- FAVICON -->
    <link href=\"{{ asset('back-office/img/favicon.png') }}\" rel=\"shortcut icon\" />

    <!-- Custom Styles -->
    <style>
        .form-container, .table-container {
            background: white;
            padding: 40px 40px 30px;
            border-radius: 16px;
            width: 100%;
            max-width: 100%;
            box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.2);
            margin-bottom: 30px;
        }
        .card-header {
            padding: 10px 15px;
            background-color: #f7f7f7;
            border: none;
            text-align: center;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .card-body {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        .form-control, .form-check-input, .form-control-file {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
            box-sizing: border-box;
        }
        .form-control:focus {
            border-color: #4285f4;
            outline: none;
        }
        .form-check-input {
            margin-top: 3px;
        }
        .form-label {
            font-weight: 500;
            font-size: 14px;
        }
        .invalid-feedback {
            font-size: 12px;
            color: #dc3545;
            display: none;
        }
        .form-control:invalid, .form-control-file:invalid, select:invalid {
            border-color: #dc3545;
        }
        .form-control:invalid + .invalid-feedback,
        .form-control-file:invalid + .invalid-feedback,
        select:invalid + .invalid-feedback {
            display: block;
        }
        .btn {
            padding: 10px 20px;
            font-size: 16px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
        }
        .btn-primary {
            background-color: #4285f4;
            color: white;
        }
        .btn-success {
            background-color: #28a745;
            color: white;
        }
        .btn-danger {
            background-color: #dc3545;
            color: white;
        }
        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }
        .btn-close {
            font-size: 24px;
            border: none;
            background: transparent;
            color: #aaa;
            cursor: pointer;
        }
        .btn-close:hover {
            color: #333;
        }
        .card-footer {
            text-align: center;
            margin-top: 15px;
        }
        .card-footer button {
            margin: 0 10px;
        }
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .table th, .table td {
            vertical-align: middle;
        }
        .table .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }
        .pagination {
            justify-content: center;
        }
        .pagination .page-link {
            color: #4285f4;
        }
        .pagination .page-item.active .page-link {
            background-color: #4285f4;
            border-color: #4285f4;
            color: white;
        }
        @media (max-width: 768px) {
            .form-container, .table-container {
                width: 90%;
            }
            .form-group {
                gap: 8px;
            }
            .table-responsive {
                font-size: 14px;
            }
        }
    </style>

    <!-- HTML5 shim and Respond.js for IE8 support -->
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

    <!-- Flatpickr JS -->
    <script src=\"https://cdn.jsdelivr.net/npm/flatpickr\"></script>
    <!-- date-fns for relative time -->
    <script src=\"https://cdn.jsdelivr.net/npm/date-fns@2.30.0/dist/date-fns.min.js\"></script>

    <!-- WRAPPER -->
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

        <!-- LEFT SIDEBAR -->
        <aside class=\"left-sidebar bg-sidebar\">
            <div id=\"sidebar\" class=\"sidebar sidebar-with-footer\">
                <!-- Application Brand -->
                <div class=\"app-brand\">
                    <a href=\"/\">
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
                        <!-- Gestion Rendez-vous -->
                        <li class=\"has-sub\">
                            <a class=\"sidenav-item-link\" href=\"javascript:void(0)\" data-toggle=\"collapse\" data-target=\"#formations\" aria-expanded=\"false\" aria-controls=\"formations\">
                                <i class=\"mdi mdi-email-mark-as-unread\"></i>
                                <span class=\"nav-text\">Gestion Rendez-vous</span> <b class=\"caret\"></b>
                            </a>
                            <ul class=\"collapse\" id=\"formations\" data-parent=\"#sidebar-menu\">
                                <div class=\"sub-menu\">
                                    <li>
                                        <a href=\"{{ path('add_services') }}\">Ajouter Services</a>
                                    </li>
                                    <li>
                                        <a href=\"{{ path('all_services') }}\">Liste des Services</a>
                                    </li>
                                    <li>
                                        <a href=\"{{ path('afficher_rendezVous') }}\">Liste des Rendez-vous</a>
                                    </li>
                                    <li>
                                        <a href=\"{{ path('statistics') }}\">Dashboard des statistiques</a>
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

        <!-- PAGE WRAPPER -->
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
                            <input type=\"text\" name=\"query\" id=\"search-input\" class=\"form-control\" placeholder=\"'button', 'chart' etc.\" autofocus autocomplete=\"off\" />
                        </div>
                        <div id=\"search-results-container\">
                            <ul id=\"search-results\"></ul>
                        </div>
                    </div>

                    <div class=\"navbar-right\">
                        <ul class=\"nav navbar-nav\">
                            <!-- Add notifications or user account dropdowns here if needed -->
                        </ul>
                    </div>
                </nav>
            </header>

            <!-- CONTENT WRAPPER -->
            <div class=\"content-wrapper\">
                <div class=\"content\">
                    <div class=\"row\">
                        <div class=\"col-lg-10 mx-auto\">
                            <!-- Appointment List -->
                            <div class=\"table-container\">
                                <div class=\"card\">
                                    <div class=\"card-header\">
                                        <h3 class=\"mb-0\">Liste des Rendez-vous</h3>
                                    </div>
                                    <div class=\"card-body\">
                                        <!-- Search Form -->
                                        <div class=\"row mb-4\">
                                            <div class=\"col-md-6 offset-md-3\">
                                                <form action=\"{{ path('app_search') }}\" method=\"GET\" class=\"form-inline\">
                                                    <div class=\"input-group w-100\">
                                                        <input type=\"text\" id=\"search-input-rdv\" name=\"q\" class=\"form-control\" placeholder=\"Rechercher par nom...\" value=\"{{ searchTerm ?? '' }}\">
                                                        <div class=\"input-group-append\">
                                                            <button type=\"submit\" class=\"btn btn-primary\">
                                                                <i class=\"fas fa-search\"></i> Rechercher
                                                            </button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>

                                        <!-- Add Rendez-vous Button -->
                                        <div class=\"text-right mb-4\">
                                            <a href=\"{{ path('add_rendezVous') }}\" class=\"btn btn-success\">
                                                <i class=\"fas fa-plus\"></i> Ajouter un Rendez-vous
                                            </a>
                                        </div>

                                        <!-- Appointment Table -->
                                        <div class=\"table-responsive\">
                                            <table class=\"table table-striped\" id=\"rdv-table\">
                                                <thead>
                                                    <tr>
                                                        <th>Titre</th>
                                                        <th>Nom du Client</th>
                                                        <th>Date et Heure de Début</th>
                                                        <th>Date et Heure de Fin</th>
                                                        <th>Service</th>
                                                        <th>Lieu</th>
                                                        <th>Adresse</th>
                                                        <th>Téléphone</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    {% for rendezVous in RendezVous %}
                                                        <tr>
                                                            <td>{{ rendezVous.title }}</td>
                                                            <td>{{ rendezVous.nomClient }}</td>
                                                            <td data-date=\"{{ rendezVous.start|date('c') }}\">{{ rendezVous.start|date('d/m/Y H:i') }} (<span class=\"relative-time\"></span>)</td>
                                                            <td data-date=\"{{ rendezVous.end|date('c') }}\">{{ rendezVous.end|date('d/m/Y H:i') }} (<span class=\"relative-time\"></span>)</td>
                                                            <td>{{ rendezVous.services ? rendezVous.services.titre : 'N/A' }}</td>
                                                            <td>{{ rendezVous.lieu ?: 'N/A' }}</td>
                                                            <td>{{ rendezVous.adresse ?: 'N/A' }}</td>
                                                            <td>{{ rendezVous.telephone ?: 'N/A' }}</td>
                                                            <td>
                                                                <a href=\"{{ path('updaterendez', {'id': rendezVous.id}) }}\" class=\"btn btn-sm\" style=\"background-color: #4169E1; color: white;\">
                                                                    <i class=\"fas fa-edit\"></i> Modifier
                                                                </a>
                                                                <a href=\"{{ path('deleterendez', {'id': rendezVous.id}) }}\" class=\"btn btn-danger btn-sm\" onclick=\"return confirm('Êtes-vous sûr de vouloir supprimer ce rendez-vous ?');\">
                                                                    <i class=\"fas fa-trash\"></i> Supprimer
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    {% else %}
                                                        <tr>
                                                            <td colspan=\"9\" class=\"text-center\">Aucun rendez-vous trouvé.</td>
                                                        </tr>
                                                    {% endfor %}
                                                </tbody>
                                            </table>
                                        </div>

                                        <!-- Pagination -->
                                        <nav aria-label=\"Page navigation\">
                                            <ul class=\"pagination\">
                                                {% if RendezVous.hasPreviousPage %}
                                                    <li class=\"page-item\">
                                                        <a class=\"page-link\" href=\"{{ path('afficher_rendezVous', {'page': RendezVous.previousPage}) }}\" aria-label=\"Previous\">
                                                            <span aria-hidden=\"true\">«</span>
                                                        </a>
                                                    </li>
                                                {% else %}
                                                    <li class=\"page-item disabled\">
                                                        <a class=\"page-link\" href=\"#\" aria-label=\"Previous\">
                                                            <span aria-hidden=\"true\">«</span>
                                                        </a>
                                                    </li>
                                                {% endif %}

                                                {% for page in RendezVous.iteratePages %}
                                                    <li class=\"page-item {{ RendezVous.currentPage == page ? 'active' : '' }}\">
                                                        <a class=\"page-link\" href=\"{{ path('afficher_rendezVous', {'page': page}) }}\">{{ page }}</a>
                                                    </li>
                                                {% endfor %}

                                                {% if RendezVous.hasNextPage %}
                                                    <li class=\"page-item\">
                                                        <a class=\"page-link\" href=\"{{ path('afficher_rendezVous', {'page': RendezVous.nextPage}) }}\" aria-label=\"Next\">
                                                            <span aria-hidden=\"true\">»</span>
                                                        </a>
                                                    </li>
                                                {% else %}
                                                    <li class=\"page-item disabled\">
                                                        <a class=\"page-link\" href=\"#\" aria-label=\"Next\">
                                                            <span aria-hidden=\"true\">»</span>
                                                        </a>
                                                    </li>
                                                {% endif %}
                                            </ul>
                                        </nav>
                                    </div>
                                </div>
                            </div>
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
    <script src=\"{{ asset('back-office/plugins/charts/Chart.min.js') }}\"></script>
    <script src=\"{{ asset('back-office/js/chart.js') }}\"></script>
    <script src=\"{{ asset('back-office/plugins/jvectormap/jquery-jvectormap-2.0.3.min.js') }}\"></script>
    <script src=\"{{ asset('back-office/plugins/jvectormap/jquery-jvectormap-world-mill.js') }}\"></script>
    <script src=\"{{ asset('back-office/js/vector-map.js') }}\"></script>
    <script src=\"{{ asset('back-office/plugins/daterangepicker/moment.min.js') }}\"></script>
    <script src=\"{{ asset('back-office/plugins/daterangepicker/daterangepicker.js') }}\"></script>
    <script src=\"{{ asset('back-office/js/date-range.js') }}\"></script>
    <script src=\"{{ asset('back-office/plugins/toastr/toastr.min.js') }}\"></script>
    <script src=\"{{ asset('back-office/js/sleek.js') }}\"></script>
    <script src=\"{{ asset('back-office/options/optionswitcher.js') }}\"></script>
    <script>
        // Update relative time for appointment dates
        document.addEventListener('DOMContentLoaded', function () {
            const relativeTimeSpans = document.querySelectorAll('.relative-time');
            relativeTimeSpans.forEach(span => {
                const td = span.closest('td');
                const date = new Date(td.getAttribute('data-date'));
                span.textContent = dateFns.distanceInWordsToNow(date, { locale: dateFns.locale.fr, addSuffix: true });
            });

            // Client-side search functionality
            const searchInput = document.getElementById('search-input-rdv');
            const table = document.getElementById('rdv-table');
            const rows = table.querySelectorAll('tbody tr');

            searchInput.addEventListener('input', function () {
                const searchTerm = this.value.toLowerCase();
                rows.forEach(row => {
                    const clientName = row.cells[1].textContent.toLowerCase(); // Search by nomClient (second column)
                    row.style.display = clientName.includes(searchTerm) ? '' : 'none';
                });
            });
        });
    </script>
</body>
</html>", "rendezVous/indexx.html.twig", "C:\\Users\\Dhia\\Downloads\\InnovaHealth-int\\InnovaHealth-int\\templates\\rendezVous\\indexx.html.twig");
    }
}
