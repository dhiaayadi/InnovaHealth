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

/* offre/modifierOffre.html.twig */
class __TwigTemplate_929527aa21ab78848f9d41d3acdad310 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "offre/modifierOffre.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "offre/modifierOffre.html.twig"));

        // line 1
        yield "<!DOCTYPE html>
<html lang=\"en\" dir=\"ltr\">
<head>
    <meta charset=\"utf-8\" />
    <meta http-equiv=\"X-UA-Compatible\" content=\"IE=edge\" />
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\" />
    <meta name=\"description\" content=\"Sleek Dashboard - Free Bootstrap 4 Admin Dashboard Template and UI Kit. It is very powerful bootstrap admin dashboard, which allows you to build products like admin panels, content management systems and CRMs etc.\">
    <title>Modifier une Offre - Sleek Admin Dashboard</title>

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
                    <a href=\"/index.html\" title=\"Sleek Dashboard\">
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
                        <h2>Modifier une Offre</h2>
                    </div>
                    <div class=\"card-body\">
                        ";
        // line 154
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 154, $this->source); })()), 'form_start', ["attr" => ["class" => "form-horizontal", "novalidate" => "novalidate"]]);
        yield "

                            <!-- Ligne 1 : Titre -->
                            <!-- Titre -->
<div class=\"form-group row\">
    <div class=\"col-sm-3 text-right\">
        ";
        // line 160
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 160, $this->source); })()), "Titre", [], "any", false, false, false, 160), 'label', ["label_attr" => ["class" => "col-form-label"], "label" => "Titre"]);
        yield "
    </div>
    <div class=\"col-sm-9\">
        ";
        // line 163
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 163, $this->source); })()), "Titre", [], "any", false, false, false, 163), 'widget', ["attr" => ["class" => "form-control", "placeholder" => "Entrez le titre de l'offre"]]);
        yield "
        ";
        // line 164
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 164, $this->source); })()), "Titre", [], "any", false, false, false, 164), 'errors');
        yield " <!-- Afficher les erreurs ici -->
    </div>
</div>

<!-- Description -->
<div class=\"form-group row\">
    <div class=\"col-sm-3 text-right\">
        ";
        // line 171
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 171, $this->source); })()), "Description", [], "any", false, false, false, 171), 'label', ["label_attr" => ["class" => "col-form-label"], "label" => "Description"]);
        yield "
    </div>
    <div class=\"col-sm-9\">
        ";
        // line 174
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 174, $this->source); })()), "Description", [], "any", false, false, false, 174), 'widget', ["attr" => ["class" => "form-control", "rows" => 3, "placeholder" => "Entrez la description de l'offre"]]);
        yield "
        ";
        // line 175
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 175, $this->source); })()), "Description", [], "any", false, false, false, 175), 'errors');
        yield " <!-- Afficher les erreurs ici -->
    </div>
</div>

<!-- Date de début -->
<div class=\"form-group row\">
    <div class=\"col-sm-3 text-right\">
        ";
        // line 182
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 182, $this->source); })()), "dateDebut", [], "any", false, false, false, 182), 'label', ["label_attr" => ["class" => "col-form-label"], "label" => "Date de début"]);
        yield "
    </div>
    <div class=\"col-sm-3\">
        ";
        // line 185
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 185, $this->source); })()), "dateDebut", [], "any", false, false, false, 185), 'widget', ["attr" => ["class" => "form-control flatpickr"]]);
        yield "
        ";
        // line 186
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 186, $this->source); })()), "dateDebut", [], "any", false, false, false, 186), 'errors');
        yield " <!-- Afficher les erreurs ici -->
    </div>
</div>

<!-- Date de fin -->
<div class=\"form-group row\">
    <div class=\"col-sm-3 text-right\">
        ";
        // line 193
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 193, $this->source); })()), "dateFin", [], "any", false, false, false, 193), 'label', ["label_attr" => ["class" => "col-form-label"], "label" => "Date de fin"]);
        yield "
    </div>
    <div class=\"col-sm-3\">
        ";
        // line 196
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 196, $this->source); })()), "dateFin", [], "any", false, false, false, 196), 'widget', ["attr" => ["class" => "form-control flatpickr"]]);
        yield "
        ";
        // line 197
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 197, $this->source); })()), "dateFin", [], "any", false, false, false, 197), 'errors');
        yield " <!-- Afficher les erreurs ici -->
    </div>
</div>

<!-- Remise -->
<div class=\"form-group row\">
    <div class=\"col-sm-3 text-right\">
        ";
        // line 204
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 204, $this->source); })()), "remise", [], "any", false, false, false, 204), 'label', ["label_attr" => ["class" => "col-form-label"], "label" => "Remise"]);
        yield "
    </div>
    <div class=\"col-sm-9\">
        ";
        // line 207
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 207, $this->source); })()), "remise", [], "any", false, false, false, 207), 'widget', ["attr" => ["class" => "form-control", "placeholder" => "Entrez la remise"]]);
        yield "
        ";
        // line 208
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 208, $this->source); })()), "remise", [], "any", false, false, false, 208), 'errors');
        yield " <!-- Afficher les erreurs ici -->
    </div>
</div>

<!-- Prix -->
<div class=\"form-group row\">
    <div class=\"col-sm-3 text-right\">
        ";
        // line 215
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 215, $this->source); })()), "prix", [], "any", false, false, false, 215), 'label', ["label_attr" => ["class" => "col-form-label"], "label" => "Prix"]);
        yield "
    </div>
    <div class=\"col-sm-9\">
        ";
        // line 218
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 218, $this->source); })()), "prix", [], "any", false, false, false, 218), 'widget', ["attr" => ["class" => "form-control", "placeholder" => "Entrez le prix"]]);
        yield "
        ";
        // line 219
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 219, $this->source); })()), "prix", [], "any", false, false, false, 219), 'errors');
        yield " <!-- Afficher les erreurs ici -->
    </div>
</div>

<!-- Sponsor -->
<div class=\"form-group row\">
    <div class=\"col-sm-3 text-right\">
        ";
        // line 226
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 226, $this->source); })()), "Sponsor", [], "any", false, false, false, 226), 'label', ["label_attr" => ["class" => "col-form-label"], "label" => "Nom du Sponsor"]);
        yield "
    </div>
    <div class=\"col-sm-9\">
        ";
        // line 229
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 229, $this->source); })()), "Sponsor", [], "any", false, false, false, 229), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
        ";
        // line 230
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 230, $this->source); })()), "Sponsor", [], "any", false, false, false, 230), 'errors');
        yield " <!-- Afficher les erreurs ici -->
    </div>
</div>

<!-- Image -->
<div class=\"form-group row\">
    <div class=\"col-sm-3 text-right\">
        ";
        // line 237
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 237, $this->source); })()), "image", [], "any", false, false, false, 237), 'label', ["label_attr" => ["class" => "col-form-label"], "label" => "Image"]);
        yield "
    </div>
    <div class=\"col-sm-9\">
        ";
        // line 240
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 240, $this->source); })()), "image", [], "any", false, false, false, 240), 'widget', ["attr" => ["class" => "form-control-file"]]);
        yield "
        ";
        // line 241
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 241, $this->source); })()), "image", [], "any", false, false, false, 241), 'errors');
        yield " <!-- Afficher les erreurs ici -->
    </div>
</div>
                            <!-- Boutons de soumission -->
                            <div class=\"form-group row\">
                                <div class=\"col-sm-12 text-right\">
                                    <button type=\"submit\" class=\"btn btn-primary\">Modifier</button>
                                    <a href=\"";
        // line 248
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_offre_liste");
        yield "\" class=\"btn btn-secondary\">Annuler</a>
                                </div>
                            </div>

                        ";
        // line 252
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 252, $this->source); })()), 'form_end');
        yield "
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

    <!-- Javascript -->
    <script src=\"";
        // line 261
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/jquery/jquery.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 262
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/bootstrap/js/bootstrap.bundle.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 263
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/simplebar/simplebar.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 264
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/js/sleek.js"), "html", null, true);
        yield "\"></script>
    <link href=\"";
        // line 265
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/options/optionswitch.css"), "html", null, true);
        yield "\" rel=\"stylesheet\">
    <script src=\"";
        // line 266
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/options/optionswitcher.js"), "html", null, true);
        yield "\"></script>
    <script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('form'); // Sélectionnez le formulaire

    form.addEventListener('submit', function (event) {
        let isValid = true;

        // Validation du titre
        const titre = document.getElementById('titre').value.trim();
        if (titre === '') {
            alert('Le titre est obligatoire.');
            isValid = false;
        } else if (titre.length < 5 || titre.length > 100) {
            alert('Le titre doit contenir entre 5 et 100 caractères.');
            isValid = false;
        }

        // Validation de la description
        const description = document.getElementById('description').value.trim();
        if (description === '') {
            alert('La description est obligatoire.');
            isValid = false;
        } else if (description.length < 10 || description.length > 1000) {
            alert('La description doit contenir entre 10 et 1000 caractères.');
            isValid = false;
        }

        // Validation de la date de début
        const dateDebut = document.getElementById('date-debut').value.trim();
        if (dateDebut === '') {
            alert('La date de début est obligatoire.');
            isValid = false;
        }

        // Validation de la date de fin
        const dateFin = document.getElementById('date-fin').value.trim();
        if (dateFin === '') {
            alert('La date de fin est obligatoire.');
            isValid = false;
        } else if (new Date(dateFin) <= new Date(dateDebut)) {
            alert('La date de fin doit être postérieure à la date de début.');
            isValid = false;
        }

        // Validation de la remise
        const remise = document.getElementById('remise').value.trim();
        if (remise === '') {
            alert('La remise est obligatoire.');
            isValid = false;
        } else if (isNaN(remise) || remise < 0 || remise > 100) {
            alert('La remise doit être un nombre compris entre 0 et 100.');
            isValid = false;
        }
        // Validation du prix
            if (prix === '' || isNaN(prix) || prix < 0) {
                alert('Le prix doit être un nombre positif.');
                isValid = false;
            }


        // Validation de l'image
        const image = document.getElementById('image').files[0];
        if (!image) {
            alert('L\\'image est obligatoire.');
            isValid = false;
        } else if (image.size > 5 * 1024 * 1024) { // 5 Mo
            alert('La taille de l\\'image ne doit pas dépasser 5 Mo.');
            isValid = false;
        } else if (!['image/jpeg', 'image/png', 'image/gif'].includes(image.type)) {
            alert('Veuillez télécharger une image valide (JPEG, PNG, GIF).');
            isValid = false;
        }

        // Empêcher la soumission du formulaire si une erreur est détectée
        if (!isValid) {
            event.preventDefault();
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
        return "offre/modifierOffre.html.twig";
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
        return array (  432 => 266,  428 => 265,  424 => 264,  420 => 263,  416 => 262,  412 => 261,  400 => 252,  393 => 248,  383 => 241,  379 => 240,  373 => 237,  363 => 230,  359 => 229,  353 => 226,  343 => 219,  339 => 218,  333 => 215,  323 => 208,  319 => 207,  313 => 204,  303 => 197,  299 => 196,  293 => 193,  283 => 186,  279 => 185,  273 => 182,  263 => 175,  259 => 174,  253 => 171,  243 => 164,  239 => 163,  233 => 160,  224 => 154,  154 => 87,  146 => 82,  90 => 29,  80 => 22,  74 => 19,  68 => 16,  64 => 15,  48 => 1,);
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
    <title>Modifier une Offre - Sleek Admin Dashboard</title>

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
                    <a href=\"/index.html\" title=\"Sleek Dashboard\">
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
                        <h2>Modifier une Offre</h2>
                    </div>
                    <div class=\"card-body\">
                        {{ form_start(form, {'attr': {'class': 'form-horizontal', 'novalidate': 'novalidate'}}) }}

                            <!-- Ligne 1 : Titre -->
                            <!-- Titre -->
<div class=\"form-group row\">
    <div class=\"col-sm-3 text-right\">
        {{ form_label(form.Titre, 'Titre', {'label_attr': {'class': 'col-form-label'}}) }}
    </div>
    <div class=\"col-sm-9\">
        {{ form_widget(form.Titre, {'attr': {'class': 'form-control', 'placeholder': 'Entrez le titre de l\\'offre'}}) }}
        {{ form_errors(form.Titre) }} <!-- Afficher les erreurs ici -->
    </div>
</div>

<!-- Description -->
<div class=\"form-group row\">
    <div class=\"col-sm-3 text-right\">
        {{ form_label(form.Description, 'Description', {'label_attr': {'class': 'col-form-label'}}) }}
    </div>
    <div class=\"col-sm-9\">
        {{ form_widget(form.Description, {'attr': {'class': 'form-control', 'rows': 3, 'placeholder': 'Entrez la description de l\\'offre'}}) }}
        {{ form_errors(form.Description) }} <!-- Afficher les erreurs ici -->
    </div>
</div>

<!-- Date de début -->
<div class=\"form-group row\">
    <div class=\"col-sm-3 text-right\">
        {{ form_label(form.dateDebut, 'Date de début', {'label_attr': {'class': 'col-form-label'}}) }}
    </div>
    <div class=\"col-sm-3\">
        {{ form_widget(form.dateDebut, {'attr': {'class': 'form-control flatpickr'}}) }}
        {{ form_errors(form.dateDebut) }} <!-- Afficher les erreurs ici -->
    </div>
</div>

<!-- Date de fin -->
<div class=\"form-group row\">
    <div class=\"col-sm-3 text-right\">
        {{ form_label(form.dateFin, 'Date de fin', {'label_attr': {'class': 'col-form-label'}}) }}
    </div>
    <div class=\"col-sm-3\">
        {{ form_widget(form.dateFin, {'attr': {'class': 'form-control flatpickr'}}) }}
        {{ form_errors(form.dateFin) }} <!-- Afficher les erreurs ici -->
    </div>
</div>

<!-- Remise -->
<div class=\"form-group row\">
    <div class=\"col-sm-3 text-right\">
        {{ form_label(form.remise, 'Remise', {'label_attr': {'class': 'col-form-label'}}) }}
    </div>
    <div class=\"col-sm-9\">
        {{ form_widget(form.remise, {'attr': {'class': 'form-control', 'placeholder': 'Entrez la remise'}}) }}
        {{ form_errors(form.remise) }} <!-- Afficher les erreurs ici -->
    </div>
</div>

<!-- Prix -->
<div class=\"form-group row\">
    <div class=\"col-sm-3 text-right\">
        {{ form_label(form.prix, 'Prix', {'label_attr': {'class': 'col-form-label'}}) }}
    </div>
    <div class=\"col-sm-9\">
        {{ form_widget(form.prix, {'attr': {'class': 'form-control', 'placeholder': 'Entrez le prix'}}) }}
        {{ form_errors(form.prix) }} <!-- Afficher les erreurs ici -->
    </div>
</div>

<!-- Sponsor -->
<div class=\"form-group row\">
    <div class=\"col-sm-3 text-right\">
        {{ form_label(form.Sponsor, 'Nom du Sponsor', {'label_attr': {'class': 'col-form-label'}}) }}
    </div>
    <div class=\"col-sm-9\">
        {{ form_widget(form.Sponsor, {'attr': {'class': 'form-control'}}) }}
        {{ form_errors(form.Sponsor) }} <!-- Afficher les erreurs ici -->
    </div>
</div>

<!-- Image -->
<div class=\"form-group row\">
    <div class=\"col-sm-3 text-right\">
        {{ form_label(form.image, 'Image', {'label_attr': {'class': 'col-form-label'}}) }}
    </div>
    <div class=\"col-sm-9\">
        {{ form_widget(form.image, {'attr': {'class': 'form-control-file'}}) }}
        {{ form_errors(form.image) }} <!-- Afficher les erreurs ici -->
    </div>
</div>
                            <!-- Boutons de soumission -->
                            <div class=\"form-group row\">
                                <div class=\"col-sm-12 text-right\">
                                    <button type=\"submit\" class=\"btn btn-primary\">Modifier</button>
                                    <a href=\"{{ path('app_offre_liste') }}\" class=\"btn btn-secondary\">Annuler</a>
                                </div>
                            </div>

                        {{ form_end(form) }}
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
document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('form'); // Sélectionnez le formulaire

    form.addEventListener('submit', function (event) {
        let isValid = true;

        // Validation du titre
        const titre = document.getElementById('titre').value.trim();
        if (titre === '') {
            alert('Le titre est obligatoire.');
            isValid = false;
        } else if (titre.length < 5 || titre.length > 100) {
            alert('Le titre doit contenir entre 5 et 100 caractères.');
            isValid = false;
        }

        // Validation de la description
        const description = document.getElementById('description').value.trim();
        if (description === '') {
            alert('La description est obligatoire.');
            isValid = false;
        } else if (description.length < 10 || description.length > 1000) {
            alert('La description doit contenir entre 10 et 1000 caractères.');
            isValid = false;
        }

        // Validation de la date de début
        const dateDebut = document.getElementById('date-debut').value.trim();
        if (dateDebut === '') {
            alert('La date de début est obligatoire.');
            isValid = false;
        }

        // Validation de la date de fin
        const dateFin = document.getElementById('date-fin').value.trim();
        if (dateFin === '') {
            alert('La date de fin est obligatoire.');
            isValid = false;
        } else if (new Date(dateFin) <= new Date(dateDebut)) {
            alert('La date de fin doit être postérieure à la date de début.');
            isValid = false;
        }

        // Validation de la remise
        const remise = document.getElementById('remise').value.trim();
        if (remise === '') {
            alert('La remise est obligatoire.');
            isValid = false;
        } else if (isNaN(remise) || remise < 0 || remise > 100) {
            alert('La remise doit être un nombre compris entre 0 et 100.');
            isValid = false;
        }
        // Validation du prix
            if (prix === '' || isNaN(prix) || prix < 0) {
                alert('Le prix doit être un nombre positif.');
                isValid = false;
            }


        // Validation de l'image
        const image = document.getElementById('image').files[0];
        if (!image) {
            alert('L\\'image est obligatoire.');
            isValid = false;
        } else if (image.size > 5 * 1024 * 1024) { // 5 Mo
            alert('La taille de l\\'image ne doit pas dépasser 5 Mo.');
            isValid = false;
        } else if (!['image/jpeg', 'image/png', 'image/gif'].includes(image.type)) {
            alert('Veuillez télécharger une image valide (JPEG, PNG, GIF).');
            isValid = false;
        }

        // Empêcher la soumission du formulaire si une erreur est détectée
        if (!isValid) {
            event.preventDefault();
        }
    });
});
</script>
</body>
</html>", "offre/modifierOffre.html.twig", "C:\\Users\\Dhia\\Downloads\\InnovaHealth-int\\InnovaHealth-int\\templates\\offre\\modifierOffre.html.twig");
    }
}
