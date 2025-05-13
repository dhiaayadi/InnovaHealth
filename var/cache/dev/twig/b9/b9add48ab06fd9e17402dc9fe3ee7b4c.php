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

/* offre/ajouterOffre.html.twig */
class __TwigTemplate_fa353cf163b551e5233225dafb9b689b extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "offre/ajouterOffre.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "offre/ajouterOffre.html.twig"));

        // line 1
        yield "<!DOCTYPE html>
<html lang=\"fr\" dir=\"ltr\">
<head>
    <meta charset=\"utf-8\" />
    <meta http-equiv=\"X-UA-Compatible\" content=\"IE=edge\" />
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\" />
    <meta name=\"description\" content=\"Sleek Dashboard - Free Bootstrap 4 Admin Dashboard Template and UI Kit.\">
    <title>Offre Form - Sleek Admin Dashboard</title>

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

    <!-- Flatpickr CSS -->
    <link rel=\"stylesheet\" href=\"https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css\">

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
      <script src=\"https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js\"></script>
      <script src=\"https://oss.maxcdn.com/respond/1.4.2/respond.min.js\"></script>
    <![endif]-->
</head>

<body class=\"header-fixed sidebar-fixed sidebar-dark header-light\" id=\"body\">
    <script src=\"";
        // line 35
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/nprogress/nprogress.js"), "html", null, true);
        yield "\"></script>
    <script>
        NProgress.configure({ showSpinner: false });
        NProgress.start();
    </script>

    <!-- Flatpickr JS -->
    <script src=\"https://cdn.jsdelivr.net/npm/flatpickr\"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Configurer flatpickr pour les champs de date
            flatpickr('.flatpickr', {
                dateFormat: 'Y-m-d', // Format de date sans heure
                enableTime: false, // Désactive la sélection de l'heure
                locale: 'fr', // Langue française
            });

            // Définir la date de début à la date actuelle
            const dateDebutInput = document.getElementById('offre_dateDebut');
            if (dateDebutInput && !dateDebutInput.value) {
                const now = new Date();
                const formattedDate = now.toISOString().slice(0, 10); // Format YYYY-MM-DD
                dateDebutInput.value = formattedDate;
            }

            // Définir la date de fin à la date actuelle + 7 jours
            const dateFinInput = document.getElementById('offre_dateFin');
            if (dateFinInput && !dateFinInput.value) {
                const now = new Date();
                now.setDate(now.getDate() + 7); // Ajouter 7 jours
                const formattedDate = now.toISOString().slice(0, 10); // Format YYYY-MM-DD
                dateFinInput.value = formattedDate;
            }
        });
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
        // line 92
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
        // line 115
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_offre_ajouter");
        yield "\">
                                            <span class=\"nav-text\">Ajouter Offre</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a class=\"sidenav-item-link\" href=\"";
        // line 120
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
                            <input type=\"text\" name=\"query\" id=\"search-input\" class=\"form-control\" placeholder=\"'button', 'chart' etc.\" autofocus autocomplete=\"off\" />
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
                        <div class=\"col-lg-8 mx-auto\">
                            <div class=\"card card-default\">
                                <div class=\"card-header card-header-border-bottom\">
                                    <h2>Formulaire d'Offre</h2>
                                </div>
                                <div class=\"card-body\">
                                    <!-- Affichage des messages flash -->
                                    ";
        // line 188
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 188, $this->source); })()), "flashes", ["error"], "method", false, false, false, 188));
        foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
            // line 189
            yield "                                        <div class=\"alert alert-danger\">
                                            ";
            // line 190
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["message"], "html", null, true);
            yield "
                                        </div>
                                    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 193
        yield "                                    ";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 193, $this->source); })()), "flashes", ["success"], "method", false, false, false, 193));
        foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
            // line 194
            yield "                                        <div class=\"alert alert-success\">
                                            ";
            // line 195
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["message"], "html", null, true);
            yield "
                                        </div>
                                    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 198
        yield "
                                    <!-- Formulaire d'Offre -->
                                    ";
        // line 200
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["offreForm"]) || array_key_exists("offreForm", $context) ? $context["offreForm"] : (function () { throw new RuntimeError('Variable "offreForm" does not exist.', 200, $this->source); })()), 'form_start', ["attr" => ["class" => "form-horizontal", "novalidate" => "novalidate"]]);
        yield "

                                    <!-- Titre -->
                                    <div class=\"form-group row\">
                                        <label class=\"col-sm-3 col-form-label text-right\">";
        // line 204
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["offreForm"]) || array_key_exists("offreForm", $context) ? $context["offreForm"] : (function () { throw new RuntimeError('Variable "offreForm" does not exist.', 204, $this->source); })()), "Titre", [], "any", false, false, false, 204), 'label');
        yield "</label>
                                        <div class=\"col-sm-9\">
                                            ";
        // line 206
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["offreForm"]) || array_key_exists("offreForm", $context) ? $context["offreForm"] : (function () { throw new RuntimeError('Variable "offreForm" does not exist.', 206, $this->source); })()), "Titre", [], "any", false, false, false, 206), 'widget', ["attr" => ["class" => "form-control", "placeholder" => "Titre de l'offre", "id" => "offre_titre"]]);
        yield "
                                            ";
        // line 207
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["offreForm"]) || array_key_exists("offreForm", $context) ? $context["offreForm"] : (function () { throw new RuntimeError('Variable "offreForm" does not exist.', 207, $this->source); })()), "Titre", [], "any", false, false, false, 207), 'errors');
        yield "
                                        </div>
                                    </div>

                                    <!-- Description -->
                                    <div class=\"form-group row\">
                                        <label class=\"col-sm-3 col-form-label text-right\">";
        // line 213
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["offreForm"]) || array_key_exists("offreForm", $context) ? $context["offreForm"] : (function () { throw new RuntimeError('Variable "offreForm" does not exist.', 213, $this->source); })()), "Description", [], "any", false, false, false, 213), 'label');
        yield "</label>
                                        <div class=\"col-sm-9\">
                                            ";
        // line 215
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["offreForm"]) || array_key_exists("offreForm", $context) ? $context["offreForm"] : (function () { throw new RuntimeError('Variable "offreForm" does not exist.', 215, $this->source); })()), "Description", [], "any", false, false, false, 215), 'widget', ["attr" => ["class" => "form-control", "rows" => 3, "placeholder" => "Description de l'offre", "id" => "offre_description"]]);
        yield "
                                            ";
        // line 216
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["offreForm"]) || array_key_exists("offreForm", $context) ? $context["offreForm"] : (function () { throw new RuntimeError('Variable "offreForm" does not exist.', 216, $this->source); })()), "Description", [], "any", false, false, false, 216), 'errors');
        yield "
                                        </div>
                                    </div>

                                    <!-- Date Début -->
                                    <div class=\"form-group row\">
                                        <label class=\"col-sm-3 col-form-label text-right\">";
        // line 222
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["offreForm"]) || array_key_exists("offreForm", $context) ? $context["offreForm"] : (function () { throw new RuntimeError('Variable "offreForm" does not exist.', 222, $this->source); })()), "dateDebut", [], "any", false, false, false, 222), 'label');
        yield "</label>
                                        <div class=\"col-sm-3\">
                                            ";
        // line 224
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["offreForm"]) || array_key_exists("offreForm", $context) ? $context["offreForm"] : (function () { throw new RuntimeError('Variable "offreForm" does not exist.', 224, $this->source); })()), "dateDebut", [], "any", false, false, false, 224), 'widget', ["attr" => ["class" => "form-control flatpickr", "id" => "offre_dateDebut"]]);
        yield "
                                            ";
        // line 225
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["offreForm"]) || array_key_exists("offreForm", $context) ? $context["offreForm"] : (function () { throw new RuntimeError('Variable "offreForm" does not exist.', 225, $this->source); })()), "dateDebut", [], "any", false, false, false, 225), 'errors');
        yield "
                                        </div>
                                    </div>

                                    <!-- Date Fin -->
                                    <div class=\"form-group row\">
                                        <label class=\"col-sm-3 col-form-label text-right\">";
        // line 231
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["offreForm"]) || array_key_exists("offreForm", $context) ? $context["offreForm"] : (function () { throw new RuntimeError('Variable "offreForm" does not exist.', 231, $this->source); })()), "dateFin", [], "any", false, false, false, 231), 'label');
        yield "</label>
                                        <div class=\"col-sm-3\">
                                            ";
        // line 233
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["offreForm"]) || array_key_exists("offreForm", $context) ? $context["offreForm"] : (function () { throw new RuntimeError('Variable "offreForm" does not exist.', 233, $this->source); })()), "dateFin", [], "any", false, false, false, 233), 'widget', ["attr" => ["class" => "form-control flatpickr", "id" => "offre_dateFin"]]);
        yield "
                                            ";
        // line 234
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["offreForm"]) || array_key_exists("offreForm", $context) ? $context["offreForm"] : (function () { throw new RuntimeError('Variable "offreForm" does not exist.', 234, $this->source); })()), "dateFin", [], "any", false, false, false, 234), 'errors');
        yield "
                                        </div>
                                    </div>

                                    <!-- Remise -->
                                    <div class=\"form-group row\">
                                        <label class=\"col-sm-3 col-form-label text-right\">";
        // line 240
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["offreForm"]) || array_key_exists("offreForm", $context) ? $context["offreForm"] : (function () { throw new RuntimeError('Variable "offreForm" does not exist.', 240, $this->source); })()), "remise", [], "any", false, false, false, 240), 'label');
        yield "</label>
                                        <div class=\"col-sm-9\">
                                            ";
        // line 242
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["offreForm"]) || array_key_exists("offreForm", $context) ? $context["offreForm"] : (function () { throw new RuntimeError('Variable "offreForm" does not exist.', 242, $this->source); })()), "remise", [], "any", false, false, false, 242), 'widget', ["attr" => ["class" => "form-control", "placeholder" => "Remise en %", "id" => "offre_remise"]]);
        yield "
                                            ";
        // line 243
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["offreForm"]) || array_key_exists("offreForm", $context) ? $context["offreForm"] : (function () { throw new RuntimeError('Variable "offreForm" does not exist.', 243, $this->source); })()), "remise", [], "any", false, false, false, 243), 'errors');
        yield "
                                        </div>
                                    </div>

                                    <!-- Prix -->
                                    <div class=\"form-group row\">
                                        <label class=\"col-sm-3 col-form-label text-right\">";
        // line 249
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["offreForm"]) || array_key_exists("offreForm", $context) ? $context["offreForm"] : (function () { throw new RuntimeError('Variable "offreForm" does not exist.', 249, $this->source); })()), "prix", [], "any", false, false, false, 249), 'label');
        yield "</label>
                                        <div class=\"col-sm-9\">
                                            ";
        // line 251
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["offreForm"]) || array_key_exists("offreForm", $context) ? $context["offreForm"] : (function () { throw new RuntimeError('Variable "offreForm" does not exist.', 251, $this->source); })()), "prix", [], "any", false, false, false, 251), 'widget', ["attr" => ["class" => "form-control", "placeholder" => "Prix de l'offre", "id" => "offre_prix"]]);
        yield "
                                            ";
        // line 252
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["offreForm"]) || array_key_exists("offreForm", $context) ? $context["offreForm"] : (function () { throw new RuntimeError('Variable "offreForm" does not exist.', 252, $this->source); })()), "prix", [], "any", false, false, false, 252), 'errors');
        yield "
                                        </div>
                                    </div>

                                    <!-- Image -->
                                    <div class=\"form-group row\">
                                        <label class=\"col-sm-3 col-form-label text-right\">";
        // line 258
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["offreForm"]) || array_key_exists("offreForm", $context) ? $context["offreForm"] : (function () { throw new RuntimeError('Variable "offreForm" does not exist.', 258, $this->source); })()), "image", [], "any", false, false, false, 258), 'label');
        yield "</label>
                                        <div class=\"col-sm-9\">
                                            ";
        // line 260
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["offreForm"]) || array_key_exists("offreForm", $context) ? $context["offreForm"] : (function () { throw new RuntimeError('Variable "offreForm" does not exist.', 260, $this->source); })()), "image", [], "any", false, false, false, 260), 'widget', ["attr" => ["class" => "form-control-file", "id" => "offre_image"]]);
        yield "
                                            ";
        // line 261
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["offreForm"]) || array_key_exists("offreForm", $context) ? $context["offreForm"] : (function () { throw new RuntimeError('Variable "offreForm" does not exist.', 261, $this->source); })()), "image", [], "any", false, false, false, 261), 'errors');
        yield "
                                        </div>
                                    </div>

                                    <!-- Sponsor -->
                                    <div class=\"form-group row\">
                                        <label class=\"col-sm-3 col-form-label text-right\">";
        // line 267
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["offreForm"]) || array_key_exists("offreForm", $context) ? $context["offreForm"] : (function () { throw new RuntimeError('Variable "offreForm" does not exist.', 267, $this->source); })()), "Sponsor", [], "any", false, false, false, 267), 'label');
        yield "</label>
                                        <div class=\"col-sm-9\">
                                            ";
        // line 269
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["offreForm"]) || array_key_exists("offreForm", $context) ? $context["offreForm"] : (function () { throw new RuntimeError('Variable "offreForm" does not exist.', 269, $this->source); })()), "Sponsor", [], "any", false, false, false, 269), 'widget', ["attr" => ["class" => "form-control", "id" => "offre_sponsor"]]);
        yield "
                                            ";
        // line 270
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["offreForm"]) || array_key_exists("offreForm", $context) ? $context["offreForm"] : (function () { throw new RuntimeError('Variable "offreForm" does not exist.', 270, $this->source); })()), "Sponsor", [], "any", false, false, false, 270), 'errors');
        yield "
                                        </div>
                                    </div>

                                    <!-- Boutons -->
                                    <div class=\"form-group row\">
                                        <div class=\"col-sm-12 text-right\">
                                            <button type=\"submit\" class=\"btn btn-primary\">Soumettre l'offre</button>
                                            <button type=\"button\" class=\"btn btn-secondary\" onclick=\"window.location.href='";
        // line 278
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_offre_liste");
        yield "'\">Annuler</button>
                                        </div>
                                    </div>

                                    ";
        // line 282
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["offreForm"]) || array_key_exists("offreForm", $context) ? $context["offreForm"] : (function () { throw new RuntimeError('Variable "offreForm" does not exist.', 282, $this->source); })()), 'form_end');
        yield "

                                    <hr>

                                    <!-- Formulaire de Sponsor -->
                                    ";
        // line 287
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["sponsorForm"]) || array_key_exists("sponsorForm", $context) ? $context["sponsorForm"] : (function () { throw new RuntimeError('Variable "sponsorForm" does not exist.', 287, $this->source); })()), 'form_start', ["attr" => ["class" => "form-horizontal", "novalidate" => "novalidate"]]);
        yield "

                                    <!-- Nom -->
                                    <div class=\"form-group row\">
                                        <label class=\"col-sm-3 col-form-label text-right\">";
        // line 291
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["sponsorForm"]) || array_key_exists("sponsorForm", $context) ? $context["sponsorForm"] : (function () { throw new RuntimeError('Variable "sponsorForm" does not exist.', 291, $this->source); })()), "nom", [], "any", false, false, false, 291), 'label');
        yield "</label>
                                        <div class=\"col-sm-9\">
                                            ";
        // line 293
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["sponsorForm"]) || array_key_exists("sponsorForm", $context) ? $context["sponsorForm"] : (function () { throw new RuntimeError('Variable "sponsorForm" does not exist.', 293, $this->source); })()), "nom", [], "any", false, false, false, 293), 'widget', ["attr" => ["class" => "form-control", "placeholder" => "Nom du sponsor"]]);
        yield "
                                            ";
        // line 294
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["sponsorForm"]) || array_key_exists("sponsorForm", $context) ? $context["sponsorForm"] : (function () { throw new RuntimeError('Variable "sponsorForm" does not exist.', 294, $this->source); })()), "nom", [], "any", false, false, false, 294), 'errors');
        yield "
                                        </div>
                                    </div>

                                    <!-- Logo -->
                                    <div class=\"form-group row\">
                                        <label class=\"col-sm-3 col-form-label text-right\">";
        // line 300
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["sponsorForm"]) || array_key_exists("sponsorForm", $context) ? $context["sponsorForm"] : (function () { throw new RuntimeError('Variable "sponsorForm" does not exist.', 300, $this->source); })()), "logo", [], "any", false, false, false, 300), 'label');
        yield "</label>
                                        <div class=\"col-sm-9\">
                                            ";
        // line 302
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["sponsorForm"]) || array_key_exists("sponsorForm", $context) ? $context["sponsorForm"] : (function () { throw new RuntimeError('Variable "sponsorForm" does not exist.', 302, $this->source); })()), "logo", [], "any", false, false, false, 302), 'widget', ["attr" => ["class" => "form-control-file"]]);
        yield "
                                            ";
        // line 303
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["sponsorForm"]) || array_key_exists("sponsorForm", $context) ? $context["sponsorForm"] : (function () { throw new RuntimeError('Variable "sponsorForm" does not exist.', 303, $this->source); })()), "logo", [], "any", false, false, false, 303), 'errors');
        yield "
                                        </div>
                                    </div>

                                    <!-- Site web -->
                                    <div class=\"form-group row\">
                                        <label class=\"col-sm-3 col-form-label text-right\">";
        // line 309
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["sponsorForm"]) || array_key_exists("sponsorForm", $context) ? $context["sponsorForm"] : (function () { throw new RuntimeError('Variable "sponsorForm" does not exist.', 309, $this->source); })()), "siteweb", [], "any", false, false, false, 309), 'label');
        yield "</label>
                                        <div class=\"col-sm-9\">
                                            ";
        // line 311
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["sponsorForm"]) || array_key_exists("sponsorForm", $context) ? $context["sponsorForm"] : (function () { throw new RuntimeError('Variable "sponsorForm" does not exist.', 311, $this->source); })()), "siteweb", [], "any", false, false, false, 311), 'widget', ["attr" => ["class" => "form-control", "placeholder" => "Site web du sponsor"]]);
        yield "
                                            ";
        // line 312
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["sponsorForm"]) || array_key_exists("sponsorForm", $context) ? $context["sponsorForm"] : (function () { throw new RuntimeError('Variable "sponsorForm" does not exist.', 312, $this->source); })()), "siteweb", [], "any", false, false, false, 312), 'errors');
        yield "
                                        </div>
                                    </div>

                                    <!-- Contact -->
                                    <div class=\"form-group row\">
                                        <label class=\"col-sm-3 col-form-label text-right\">";
        // line 318
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["sponsorForm"]) || array_key_exists("sponsorForm", $context) ? $context["sponsorForm"] : (function () { throw new RuntimeError('Variable "sponsorForm" does not exist.', 318, $this->source); })()), "contact", [], "any", false, false, false, 318), 'label');
        yield "</label>
                                        <div class=\"col-sm-9\">
                                            ";
        // line 320
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["sponsorForm"]) || array_key_exists("sponsorForm", $context) ? $context["sponsorForm"] : (function () { throw new RuntimeError('Variable "sponsorForm" does not exist.', 320, $this->source); })()), "contact", [], "any", false, false, false, 320), 'widget', ["attr" => ["class" => "form-control", "placeholder" => "Contact du sponsor"]]);
        yield "
                                            ";
        // line 321
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["sponsorForm"]) || array_key_exists("sponsorForm", $context) ? $context["sponsorForm"] : (function () { throw new RuntimeError('Variable "sponsorForm" does not exist.', 321, $this->source); })()), "contact", [], "any", false, false, false, 321), 'errors');
        yield "
                                        </div>
                                    </div>

                                    <!-- Boutons -->
                                    <div class=\"form-group row\">
                                        <div class=\"col-sm-12 text-right\">
                                            <button type=\"submit\" class=\"btn btn-primary\">Soumettre le sponsor</button>
                                        </div>
                                    </div>

                                    ";
        // line 332
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["sponsorForm"]) || array_key_exists("sponsorForm", $context) ? $context["sponsorForm"] : (function () { throw new RuntimeError('Variable "sponsorForm" does not exist.', 332, $this->source); })()), 'form_end');
        yield "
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
        // line 343
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/jquery/jquery.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 344
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/bootstrap/js/bootstrap.bundle.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 345
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/simplebar/simplebar.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 346
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/js/sleek.js"), "html", null, true);
        yield "\"></script>
    <link href=\"";
        // line 347
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/options/optionswitch.css"), "html", null, true);
        yield "\" rel=\"stylesheet\">
    <script src=\"";
        // line 348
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
        return "offre/ajouterOffre.html.twig";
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
        return array (  584 => 348,  580 => 347,  576 => 346,  572 => 345,  568 => 344,  564 => 343,  550 => 332,  536 => 321,  532 => 320,  527 => 318,  518 => 312,  514 => 311,  509 => 309,  500 => 303,  496 => 302,  491 => 300,  482 => 294,  478 => 293,  473 => 291,  466 => 287,  458 => 282,  451 => 278,  440 => 270,  436 => 269,  431 => 267,  422 => 261,  418 => 260,  413 => 258,  404 => 252,  400 => 251,  395 => 249,  386 => 243,  382 => 242,  377 => 240,  368 => 234,  364 => 233,  359 => 231,  350 => 225,  346 => 224,  341 => 222,  332 => 216,  328 => 215,  323 => 213,  314 => 207,  310 => 206,  305 => 204,  298 => 200,  294 => 198,  285 => 195,  282 => 194,  277 => 193,  268 => 190,  265 => 189,  261 => 188,  190 => 120,  182 => 115,  156 => 92,  96 => 35,  80 => 22,  74 => 19,  68 => 16,  64 => 15,  48 => 1,);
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
    <title>Offre Form - Sleek Admin Dashboard</title>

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

    <!-- Flatpickr CSS -->
    <link rel=\"stylesheet\" href=\"https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css\">

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
      <script src=\"https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js\"></script>
      <script src=\"https://oss.maxcdn.com/respond/1.4.2/respond.min.js\"></script>
    <![endif]-->
</head>

<body class=\"header-fixed sidebar-fixed sidebar-dark header-light\" id=\"body\">
    <script src=\"{{ asset('back-office/plugins/nprogress/nprogress.js') }}\"></script>
    <script>
        NProgress.configure({ showSpinner: false });
        NProgress.start();
    </script>

    <!-- Flatpickr JS -->
    <script src=\"https://cdn.jsdelivr.net/npm/flatpickr\"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Configurer flatpickr pour les champs de date
            flatpickr('.flatpickr', {
                dateFormat: 'Y-m-d', // Format de date sans heure
                enableTime: false, // Désactive la sélection de l'heure
                locale: 'fr', // Langue française
            });

            // Définir la date de début à la date actuelle
            const dateDebutInput = document.getElementById('offre_dateDebut');
            if (dateDebutInput && !dateDebutInput.value) {
                const now = new Date();
                const formattedDate = now.toISOString().slice(0, 10); // Format YYYY-MM-DD
                dateDebutInput.value = formattedDate;
            }

            // Définir la date de fin à la date actuelle + 7 jours
            const dateFinInput = document.getElementById('offre_dateFin');
            if (dateFinInput && !dateFinInput.value) {
                const now = new Date();
                now.setDate(now.getDate() + 7); // Ajouter 7 jours
                const formattedDate = now.toISOString().slice(0, 10); // Format YYYY-MM-DD
                dateFinInput.value = formattedDate;
            }
        });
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
                            <input type=\"text\" name=\"query\" id=\"search-input\" class=\"form-control\" placeholder=\"'button', 'chart' etc.\" autofocus autocomplete=\"off\" />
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
                        <div class=\"col-lg-8 mx-auto\">
                            <div class=\"card card-default\">
                                <div class=\"card-header card-header-border-bottom\">
                                    <h2>Formulaire d'Offre</h2>
                                </div>
                                <div class=\"card-body\">
                                    <!-- Affichage des messages flash -->
                                    {% for message in app.flashes('error') %}
                                        <div class=\"alert alert-danger\">
                                            {{ message }}
                                        </div>
                                    {% endfor %}
                                    {% for message in app.flashes('success') %}
                                        <div class=\"alert alert-success\">
                                            {{ message }}
                                        </div>
                                    {% endfor %}

                                    <!-- Formulaire d'Offre -->
                                    {{ form_start(offreForm, {'attr': {'class': 'form-horizontal', 'novalidate': 'novalidate'}}) }}

                                    <!-- Titre -->
                                    <div class=\"form-group row\">
                                        <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(offreForm.Titre) }}</label>
                                        <div class=\"col-sm-9\">
                                            {{ form_widget(offreForm.Titre, {'attr': {'class': 'form-control', 'placeholder': 'Titre de l\\'offre', 'id': 'offre_titre'}}) }}
                                            {{ form_errors(offreForm.Titre) }}
                                        </div>
                                    </div>

                                    <!-- Description -->
                                    <div class=\"form-group row\">
                                        <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(offreForm.Description) }}</label>
                                        <div class=\"col-sm-9\">
                                            {{ form_widget(offreForm.Description, {'attr': {'class': 'form-control', 'rows': 3, 'placeholder': 'Description de l\\'offre', 'id': 'offre_description'}}) }}
                                            {{ form_errors(offreForm.Description) }}
                                        </div>
                                    </div>

                                    <!-- Date Début -->
                                    <div class=\"form-group row\">
                                        <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(offreForm.dateDebut) }}</label>
                                        <div class=\"col-sm-3\">
                                            {{ form_widget(offreForm.dateDebut, {'attr': {'class': 'form-control flatpickr', 'id': 'offre_dateDebut'}}) }}
                                            {{ form_errors(offreForm.dateDebut) }}
                                        </div>
                                    </div>

                                    <!-- Date Fin -->
                                    <div class=\"form-group row\">
                                        <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(offreForm.dateFin) }}</label>
                                        <div class=\"col-sm-3\">
                                            {{ form_widget(offreForm.dateFin, {'attr': {'class': 'form-control flatpickr', 'id': 'offre_dateFin'}}) }}
                                            {{ form_errors(offreForm.dateFin) }}
                                        </div>
                                    </div>

                                    <!-- Remise -->
                                    <div class=\"form-group row\">
                                        <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(offreForm.remise) }}</label>
                                        <div class=\"col-sm-9\">
                                            {{ form_widget(offreForm.remise, {'attr': {'class': 'form-control', 'placeholder': 'Remise en %', 'id': 'offre_remise'}}) }}
                                            {{ form_errors(offreForm.remise) }}
                                        </div>
                                    </div>

                                    <!-- Prix -->
                                    <div class=\"form-group row\">
                                        <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(offreForm.prix) }}</label>
                                        <div class=\"col-sm-9\">
                                            {{ form_widget(offreForm.prix, {'attr': {'class': 'form-control', 'placeholder': 'Prix de l\\'offre', 'id': 'offre_prix'}}) }}
                                            {{ form_errors(offreForm.prix) }}
                                        </div>
                                    </div>

                                    <!-- Image -->
                                    <div class=\"form-group row\">
                                        <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(offreForm.image) }}</label>
                                        <div class=\"col-sm-9\">
                                            {{ form_widget(offreForm.image, {'attr': {'class': 'form-control-file', 'id': 'offre_image'}}) }}
                                            {{ form_errors(offreForm.image) }}
                                        </div>
                                    </div>

                                    <!-- Sponsor -->
                                    <div class=\"form-group row\">
                                        <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(offreForm.Sponsor) }}</label>
                                        <div class=\"col-sm-9\">
                                            {{ form_widget(offreForm.Sponsor, {'attr': {'class': 'form-control', 'id': 'offre_sponsor'}}) }}
                                            {{ form_errors(offreForm.Sponsor) }}
                                        </div>
                                    </div>

                                    <!-- Boutons -->
                                    <div class=\"form-group row\">
                                        <div class=\"col-sm-12 text-right\">
                                            <button type=\"submit\" class=\"btn btn-primary\">Soumettre l'offre</button>
                                            <button type=\"button\" class=\"btn btn-secondary\" onclick=\"window.location.href='{{ path('app_offre_liste') }}'\">Annuler</button>
                                        </div>
                                    </div>

                                    {{ form_end(offreForm) }}

                                    <hr>

                                    <!-- Formulaire de Sponsor -->
                                    {{ form_start(sponsorForm, {'attr': {'class': 'form-horizontal', 'novalidate': 'novalidate'}}) }}

                                    <!-- Nom -->
                                    <div class=\"form-group row\">
                                        <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(sponsorForm.nom) }}</label>
                                        <div class=\"col-sm-9\">
                                            {{ form_widget(sponsorForm.nom, {'attr': {'class': 'form-control', 'placeholder': 'Nom du sponsor'}}) }}
                                            {{ form_errors(sponsorForm.nom) }}
                                        </div>
                                    </div>

                                    <!-- Logo -->
                                    <div class=\"form-group row\">
                                        <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(sponsorForm.logo) }}</label>
                                        <div class=\"col-sm-9\">
                                            {{ form_widget(sponsorForm.logo, {'attr': {'class': 'form-control-file'}}) }}
                                            {{ form_errors(sponsorForm.logo) }}
                                        </div>
                                    </div>

                                    <!-- Site web -->
                                    <div class=\"form-group row\">
                                        <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(sponsorForm.siteweb) }}</label>
                                        <div class=\"col-sm-9\">
                                            {{ form_widget(sponsorForm.siteweb, {'attr': {'class': 'form-control', 'placeholder': 'Site web du sponsor'}}) }}
                                            {{ form_errors(sponsorForm.siteweb) }}
                                        </div>
                                    </div>

                                    <!-- Contact -->
                                    <div class=\"form-group row\">
                                        <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(sponsorForm.contact) }}</label>
                                        <div class=\"col-sm-9\">
                                            {{ form_widget(sponsorForm.contact, {'attr': {'class': 'form-control', 'placeholder': 'Contact du sponsor'}}) }}
                                            {{ form_errors(sponsorForm.contact) }}
                                        </div>
                                    </div>

                                    <!-- Boutons -->
                                    <div class=\"form-group row\">
                                        <div class=\"col-sm-12 text-right\">
                                            <button type=\"submit\" class=\"btn btn-primary\">Soumettre le sponsor</button>
                                        </div>
                                    </div>

                                    {{ form_end(sponsorForm) }}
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
    <script src=\"{{ asset('back-office/js/sleek.js') }}\"></script>
    <link href=\"{{ asset('back-office/options/optionswitch.css') }}\" rel=\"stylesheet\">
    <script src=\"{{ asset('back-office/options/optionswitcher.js') }}\"></script>
</body>
</html>", "offre/ajouterOffre.html.twig", "C:\\Users\\bilel\\Downloads\\InnovaHealth-newbranch\\InnovaHealth-newbranch\\templates\\offre\\ajouterOffre.html.twig");
    }
}
