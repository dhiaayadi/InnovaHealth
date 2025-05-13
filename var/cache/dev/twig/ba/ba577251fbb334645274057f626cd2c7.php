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

/* offre/modifierSponsor.html.twig */
class __TwigTemplate_00e0d0d68ab948f39300802e68a6c7d3 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "offre/modifierSponsor.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "offre/modifierSponsor.html.twig"));

        // line 1
        yield "<!DOCTYPE html>
<html lang=\"en\" dir=\"ltr\">
<head>
    <meta charset=\"utf-8\" />
    <meta http-equiv=\"X-UA-Compatible\" content=\"IE=edge\" />
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\" />
    <meta name=\"description\" content=\"Sleek Dashboard - Free Bootstrap 4 Admin Dashboard Template and UI Kit. It is very powerful bootstrap admin dashboard, which allows you to build products like admin panels, content management systems and CRMs etc.\">
    <title>Modifier un Sponsor - Sleek Admin Dashboard</title>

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
                            <a class=\"sidenav-item-link\" href=\"javascript:void(0)\" data-toggle=\"collapse\" data-target=\"#sponsors\" aria-expanded=\"false\" aria-controls=\"sponsors\">
                                <i class=\"mdi mdi-account-group\"></i>
                                <span class=\"nav-text\">Sponsors</span> <b class=\"caret\"></b>
                            </a>
                            <ul class=\"collapse\" id=\"sponsors\" data-parent=\"#sidebar-menu\">
                                <div class=\"sub-menu\">
                                    <li>
                                        <a class=\"sidenav-item-link\" href=\"";
        // line 82
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_offre_ajouter");
        yield "\">
                                            <span class=\"nav-text\">Ajouter Sponsor</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a class=\"sidenav-item-link\" href=\"";
        // line 87
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_offre_liste");
        yield "\">
                                            <span class=\"nav-text\">Liste des Sponsors</span>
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
                        <div class=\"col-lg-8 mx-auto\">
                            <div class=\"card card-default\">
                                <div class=\"card-header card-header-border-bottom\">
                                    <h2>Modifier un Sponsor</h2>
                                </div>
                                <div class=\"card-body\">
                                    ";
        // line 154
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 154, $this->source); })()), 'form_start', ["attr" => ["class" => "form-horizontal"]]);
        yield "

                                        <!-- Nom du Sponsor -->
                                      <!-- Nom du sponsor -->
<div class=\"form-group row\">
    <div class=\"col-sm-3 text-right\">
        ";
        // line 160
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 160, $this->source); })()), "nom", [], "any", false, false, false, 160), 'label', ["label_attr" => ["class" => "col-form-label"], "label" => "Nom du sponsor"]);
        yield "
    </div>
    <div class=\"col-sm-9\">
        ";
        // line 163
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 163, $this->source); })()), "nom", [], "any", false, false, false, 163), 'widget', ["attr" => ["class" => "form-control", "placeholder" => "Entrez le nom du sponsor"]]);
        yield "
        ";
        // line 164
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 164, $this->source); })()), "nom", [], "any", false, false, false, 164), 'errors');
        yield " <!-- Afficher les erreurs ici -->
    </div>
</div>

<!-- Logo du sponsor -->
<div class=\"form-group row\">
    <div class=\"col-sm-3 text-right\">
        ";
        // line 171
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 171, $this->source); })()), "logo", [], "any", false, false, false, 171), 'label', ["label_attr" => ["class" => "col-form-label"], "label" => "Logo du sponsor"]);
        yield "
    </div>
    <div class=\"col-sm-9\">
        ";
        // line 174
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 174, $this->source); })()), "logo", [], "any", false, false, false, 174), 'widget', ["attr" => ["class" => "form-control-file"]]);
        yield "
        ";
        // line 175
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 175, $this->source); })()), "logo", [], "any", false, false, false, 175), 'errors');
        yield " <!-- Afficher les erreurs ici -->
    </div>
</div>

<!-- Site web du sponsor -->
<div class=\"form-group row\">
    <div class=\"col-sm-3 text-right\">
        ";
        // line 182
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 182, $this->source); })()), "siteweb", [], "any", false, false, false, 182), 'label', ["label_attr" => ["class" => "col-form-label"], "label" => "Site web du sponsor"]);
        yield "
    </div>
    <div class=\"col-sm-9\">
        ";
        // line 185
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 185, $this->source); })()), "siteweb", [], "any", false, false, false, 185), 'widget', ["attr" => ["class" => "form-control", "placeholder" => "Entrez l'URL du site web"]]);
        yield "
        ";
        // line 186
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 186, $this->source); })()), "siteweb", [], "any", false, false, false, 186), 'errors');
        yield " <!-- Afficher les erreurs ici -->
    </div>
</div>

<!-- Contact du sponsor -->
<div class=\"form-group row\">
    <div class=\"col-sm-3 text-right\">
        ";
        // line 193
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 193, $this->source); })()), "contact", [], "any", false, false, false, 193), 'label', ["label_attr" => ["class" => "col-form-label"], "label" => "Contact du sponsor"]);
        yield "
    </div>
    <div class=\"col-sm-9\">
        ";
        // line 196
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 196, $this->source); })()), "contact", [], "any", false, false, false, 196), 'widget', ["attr" => ["class" => "form-control", "placeholder" => "Entrez l'adresse e-mail de contact"]]);
        yield "
        ";
        // line 197
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 197, $this->source); })()), "contact", [], "any", false, false, false, 197), 'errors');
        yield " <!-- Afficher les erreurs ici -->
    </div>
</div>

                                        <!-- Boutons de soumission -->
                                        <div class=\"form-group row\">
                                            <div class=\"col-sm-12 text-right\">
                                                <button type=\"submit\" class=\"btn btn-primary\">Modifier</button>
                                                <a href=\"";
        // line 205
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_offre_liste");
        yield "\" class=\"btn btn-secondary\">Annuler</a>
                                            </div>
                                        </div>

                                    ";
        // line 209
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 209, $this->source); })()), 'form_end');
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
        // line 220
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/jquery/jquery.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 221
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/bootstrap/js/bootstrap.bundle.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 222
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/plugins/simplebar/simplebar.min.js"), "html", null, true);
        yield "\"></script>
    <script src=\"";
        // line 223
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/js/sleek.js"), "html", null, true);
        yield "\"></script>
    <link href=\"";
        // line 224
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("back-office/options/optionswitch.css"), "html", null, true);
        yield "\" rel=\"stylesheet\">
    <script src=\"";
        // line 225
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
        return "offre/modifierSponsor.html.twig";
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
        return array (  355 => 225,  351 => 224,  347 => 223,  343 => 222,  339 => 221,  335 => 220,  321 => 209,  314 => 205,  303 => 197,  299 => 196,  293 => 193,  283 => 186,  279 => 185,  273 => 182,  263 => 175,  259 => 174,  253 => 171,  243 => 164,  239 => 163,  233 => 160,  224 => 154,  154 => 87,  146 => 82,  90 => 29,  80 => 22,  74 => 19,  68 => 16,  64 => 15,  48 => 1,);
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
    <title>Modifier un Sponsor - Sleek Admin Dashboard</title>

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
                            <a class=\"sidenav-item-link\" href=\"javascript:void(0)\" data-toggle=\"collapse\" data-target=\"#sponsors\" aria-expanded=\"false\" aria-controls=\"sponsors\">
                                <i class=\"mdi mdi-account-group\"></i>
                                <span class=\"nav-text\">Sponsors</span> <b class=\"caret\"></b>
                            </a>
                            <ul class=\"collapse\" id=\"sponsors\" data-parent=\"#sidebar-menu\">
                                <div class=\"sub-menu\">
                                    <li>
                                        <a class=\"sidenav-item-link\" href=\"{{ path('app_offre_ajouter') }}\">
                                            <span class=\"nav-text\">Ajouter Sponsor</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a class=\"sidenav-item-link\" href=\"{{ path('app_offre_liste') }}\">
                                            <span class=\"nav-text\">Liste des Sponsors</span>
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
                        <div class=\"col-lg-8 mx-auto\">
                            <div class=\"card card-default\">
                                <div class=\"card-header card-header-border-bottom\">
                                    <h2>Modifier un Sponsor</h2>
                                </div>
                                <div class=\"card-body\">
                                    {{ form_start(form, {'attr': {'class': 'form-horizontal'}}) }}

                                        <!-- Nom du Sponsor -->
                                      <!-- Nom du sponsor -->
<div class=\"form-group row\">
    <div class=\"col-sm-3 text-right\">
        {{ form_label(form.nom, 'Nom du sponsor', {'label_attr': {'class': 'col-form-label'}}) }}
    </div>
    <div class=\"col-sm-9\">
        {{ form_widget(form.nom, {'attr': {'class': 'form-control', 'placeholder': 'Entrez le nom du sponsor'}}) }}
        {{ form_errors(form.nom) }} <!-- Afficher les erreurs ici -->
    </div>
</div>

<!-- Logo du sponsor -->
<div class=\"form-group row\">
    <div class=\"col-sm-3 text-right\">
        {{ form_label(form.logo, 'Logo du sponsor', {'label_attr': {'class': 'col-form-label'}}) }}
    </div>
    <div class=\"col-sm-9\">
        {{ form_widget(form.logo, {'attr': {'class': 'form-control-file'}}) }}
        {{ form_errors(form.logo) }} <!-- Afficher les erreurs ici -->
    </div>
</div>

<!-- Site web du sponsor -->
<div class=\"form-group row\">
    <div class=\"col-sm-3 text-right\">
        {{ form_label(form.siteweb, 'Site web du sponsor', {'label_attr': {'class': 'col-form-label'}}) }}
    </div>
    <div class=\"col-sm-9\">
        {{ form_widget(form.siteweb, {'attr': {'class': 'form-control', 'placeholder': 'Entrez l\\'URL du site web'}}) }}
        {{ form_errors(form.siteweb) }} <!-- Afficher les erreurs ici -->
    </div>
</div>

<!-- Contact du sponsor -->
<div class=\"form-group row\">
    <div class=\"col-sm-3 text-right\">
        {{ form_label(form.contact, 'Contact du sponsor', {'label_attr': {'class': 'col-form-label'}}) }}
    </div>
    <div class=\"col-sm-9\">
        {{ form_widget(form.contact, {'attr': {'class': 'form-control', 'placeholder': 'Entrez l\\'adresse e-mail de contact'}}) }}
        {{ form_errors(form.contact) }} <!-- Afficher les erreurs ici -->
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
</html>", "offre/modifierSponsor.html.twig", "C:\\Users\\Dhia\\Downloads\\InnovaHealth-int\\InnovaHealth-int\\templates\\offre\\modifierSponsor.html.twig");
    }
}
