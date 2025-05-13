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

/* rendezVous/updaterendezVous.html.twig */
class __TwigTemplate_2c6f85eaa9edf869657e1acc73273492 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "rendezVous/updaterendezVous.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "rendezVous/updaterendezVous.html.twig"));

        // line 1
        yield "<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"UTF-8\">
    <title>Modifier un Rendez-vous</title>

    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <link rel=\"shortcut icon\" href=\"/front-office/images/favicon.png\">

    <!-- Stylesheets -->
    <link rel=\"stylesheet\" href=\"/front-office/plugins/bootstrap/bootstrap.min.css\">
    <link rel=\"stylesheet\" href=\"/front-office/plugins/icofont/icofont.min.css\">
    <link rel=\"stylesheet\" href=\"/front-office/css/style.css\">

    <style>
        .form-label {
            font-weight: 600;
        }
        .card {
            background-color: #ffffff;
            border-radius: 10px;
        }
        .btn-primary {
            background-color: #007bff;
            border: none;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body id=\"top\">

<header class=\"py-3 bg-light border-bottom\">
    <div class=\"container d-flex justify-content-between align-items-center\">
        <a href=\"";
        // line 36
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_index");
        yield "\" class=\"navbar-brand\">
            <img src=\"/front-office/images/logo.png\" alt=\"Logo\" style=\"height: 40px;\">
        </a>
        <nav>
            <a href=\"";
        // line 40
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_index");
        yield "\" class=\"btn btn-outline-primary btn-sm\">Accueil</a>
            <a href=\"";
        // line 41
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("afficher_rendezVous");
        yield "\" class=\"btn btn-outline-secondary btn-sm\">Mes rendez-vous</a>
        </nav>
    </div>
</header>

<!-- MAIN CONTENT -->
<section class=\"section\">
    <div class=\"container mt-5\">
        <div class=\"row justify-content-center\">
            <div class=\"col-md-8\">
                <div class=\"card shadow-sm p-4\">
                    <h2 class=\"text-center mb-4\">Modifier un Rendez-vous</h2>

                    ";
        // line 54
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 54, $this->source); })()), 'form_start', ["attr" => ["novalidate" => "novalidate", "class" => "needs-validation"]]);
        yield "

                        <div class=\"form-group mb-3\">
                            ";
        // line 57
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 57, $this->source); })()), "services", [], "any", false, false, false, 57), 'label', ["label_attr" => ["class" => "form-label"], "label" => "Service"]);
        yield "
                            ";
        // line 58
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 58, $this->source); })()), "services", [], "any", false, false, false, 58), 'widget', ["attr" => ["class" => ("form-control" . (((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 58, $this->source); })()), "services", [], "any", false, false, false, 58), "vars", [], "any", false, false, false, 58), "errors", [], "any", false, false, false, 58)) > 0)) ? (" is-invalid") : ("")))]]);
        yield "
                            <div class=\"invalid-feedback\">";
        // line 59
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 59, $this->source); })()), "services", [], "any", false, false, false, 59), 'errors');
        yield "</div>
                        </div>

                        <div class=\"form-group mb-3\">
                            ";
        // line 63
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 63, $this->source); })()), "NomClient", [], "any", false, false, false, 63), 'label', ["label_attr" => ["class" => "form-label"], "label" => "Nom du Client"]);
        yield "
                            ";
        // line 64
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 64, $this->source); })()), "NomClient", [], "any", false, false, false, 64), 'widget', ["attr" => ["class" => ("form-control" . (((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 64, $this->source); })()), "NomClient", [], "any", false, false, false, 64), "vars", [], "any", false, false, false, 64), "errors", [], "any", false, false, false, 64)) > 0)) ? (" is-invalid") : ("")))]]);
        yield "
                            <div class=\"invalid-feedback\">";
        // line 65
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 65, $this->source); })()), "NomClient", [], "any", false, false, false, 65), 'errors');
        yield "</div>
                        </div>

                        <div class=\"form-group mb-3\">
                            ";
        // line 69
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 69, $this->source); })()), "title", [], "any", false, false, false, 69), 'label', ["label_attr" => ["class" => "form-label"], "label" => "Titre"]);
        yield "
                            ";
        // line 70
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 70, $this->source); })()), "title", [], "any", false, false, false, 70), 'widget', ["attr" => ["class" => ("form-control" . (((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 70, $this->source); })()), "title", [], "any", false, false, false, 70), "vars", [], "any", false, false, false, 70), "errors", [], "any", false, false, false, 70)) > 0)) ? (" is-invalid") : ("")))]]);
        yield "
                            <div class=\"invalid-feedback\">";
        // line 71
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 71, $this->source); })()), "title", [], "any", false, false, false, 71), 'errors');
        yield "</div>
                        </div>

                        <div class=\"form-group mb-3\">
                            ";
        // line 75
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 75, $this->source); })()), "start", [], "any", false, false, false, 75), 'label', ["label_attr" => ["class" => "form-label"], "label" => "Date et Heure de Début"]);
        yield "
                            ";
        // line 76
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 76, $this->source); })()), "start", [], "any", false, false, false, 76), 'widget', ["attr" => ["class" => ("form-control" . (((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 76, $this->source); })()), "start", [], "any", false, false, false, 76), "vars", [], "any", false, false, false, 76), "errors", [], "any", false, false, false, 76)) > 0)) ? (" is-invalid") : ("")))]]);
        yield "
                            <div class=\"invalid-feedback\">";
        // line 77
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 77, $this->source); })()), "start", [], "any", false, false, false, 77), 'errors');
        yield "</div>
                        </div>

                        <div class=\"form-group mb-3\">
                            ";
        // line 81
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 81, $this->source); })()), "end", [], "any", false, false, false, 81), 'label', ["label_attr" => ["class" => "form-label"], "label" => "Date et Heure de Fin"]);
        yield "
                            ";
        // line 82
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 82, $this->source); })()), "end", [], "any", false, false, false, 82), 'widget', ["attr" => ["class" => ("form-control" . (((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 82, $this->source); })()), "end", [], "any", false, false, false, 82), "vars", [], "any", false, false, false, 82), "errors", [], "any", false, false, false, 82)) > 0)) ? (" is-invalid") : ("")))]]);
        yield "
                            <div class=\"invalid-feedback\">";
        // line 83
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 83, $this->source); })()), "end", [], "any", false, false, false, 83), 'errors');
        yield "</div>
                        </div>

                        <div class=\"form-group mb-3\">
                            ";
        // line 87
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 87, $this->source); })()), "telephone", [], "any", false, false, false, 87), 'label', ["label_attr" => ["class" => "form-label"], "label" => "Téléphone"]);
        yield "
                            ";
        // line 88
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 88, $this->source); })()), "telephone", [], "any", false, false, false, 88), 'widget', ["attr" => ["class" => ("form-control" . (((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 88, $this->source); })()), "telephone", [], "any", false, false, false, 88), "vars", [], "any", false, false, false, 88), "errors", [], "any", false, false, false, 88)) > 0)) ? (" is-invalid") : ("")))]]);
        yield "
                            <div class=\"invalid-feedback\">";
        // line 89
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 89, $this->source); })()), "telephone", [], "any", false, false, false, 89), 'errors');
        yield "</div>
                        </div>

                        <div class=\"form-group mb-3\">
                            ";
        // line 93
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 93, $this->source); })()), "lieu", [], "any", false, false, false, 93), 'label', ["label_attr" => ["class" => "form-label"], "label" => "Lieu"]);
        yield "
                            ";
        // line 94
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 94, $this->source); })()), "lieu", [], "any", false, false, false, 94), 'widget', ["attr" => ["class" => ("form-control" . (((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 94, $this->source); })()), "lieu", [], "any", false, false, false, 94), "vars", [], "any", false, false, false, 94), "errors", [], "any", false, false, false, 94)) > 0)) ? (" is-invalid") : ("")))]]);
        yield "
                            <div class=\"invalid-feedback\">";
        // line 95
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 95, $this->source); })()), "lieu", [], "any", false, false, false, 95), 'errors');
        yield "</div>
                        </div>

                        <div class=\"form-group mb-4\">
                            ";
        // line 99
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 99, $this->source); })()), "adresse", [], "any", false, false, false, 99), 'label', ["label_attr" => ["class" => "form-label"], "label" => "Adresse"]);
        yield "
                            ";
        // line 100
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 100, $this->source); })()), "adresse", [], "any", false, false, false, 100), 'widget', ["attr" => ["class" => ("form-control" . (((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 100, $this->source); })()), "adresse", [], "any", false, false, false, 100), "vars", [], "any", false, false, false, 100), "errors", [], "any", false, false, false, 100)) > 0)) ? (" is-invalid") : ("")))]]);
        yield "
                            <div class=\"invalid-feedback\">";
        // line 101
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 101, $this->source); })()), "adresse", [], "any", false, false, false, 101), 'errors');
        yield "</div>
                        </div>

                        <button type=\"submit\" class=\"btn btn-primary w-100\">Mettre à jour</button>

                    ";
        // line 106
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 106, $this->source); })()), 'form_end');
        yield "
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class=\"footer section gray-bg mt-5 py-4\">
    <div class=\"container text-center\">
        <p class=\"mb-0\">&copy; 2024 Plateforme Médicale | Développé avec Symfony</p>
    </div>
</footer>

<!-- Scripts -->
<script src=\"/front-office/plugins/jquery/jquery.js\"></script>
<script src=\"/front-office/plugins/bootstrap/bootstrap.min.js\"></script>
<script src=\"/front-office/js/script.js\"></script>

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
        return "rendezVous/updaterendezVous.html.twig";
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
        return array (  239 => 106,  231 => 101,  227 => 100,  223 => 99,  216 => 95,  212 => 94,  208 => 93,  201 => 89,  197 => 88,  193 => 87,  186 => 83,  182 => 82,  178 => 81,  171 => 77,  167 => 76,  163 => 75,  156 => 71,  152 => 70,  148 => 69,  141 => 65,  137 => 64,  133 => 63,  126 => 59,  122 => 58,  118 => 57,  112 => 54,  96 => 41,  92 => 40,  85 => 36,  48 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"UTF-8\">
    <title>Modifier un Rendez-vous</title>

    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <link rel=\"shortcut icon\" href=\"/front-office/images/favicon.png\">

    <!-- Stylesheets -->
    <link rel=\"stylesheet\" href=\"/front-office/plugins/bootstrap/bootstrap.min.css\">
    <link rel=\"stylesheet\" href=\"/front-office/plugins/icofont/icofont.min.css\">
    <link rel=\"stylesheet\" href=\"/front-office/css/style.css\">

    <style>
        .form-label {
            font-weight: 600;
        }
        .card {
            background-color: #ffffff;
            border-radius: 10px;
        }
        .btn-primary {
            background-color: #007bff;
            border: none;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body id=\"top\">

<header class=\"py-3 bg-light border-bottom\">
    <div class=\"container d-flex justify-content-between align-items-center\">
        <a href=\"{{ path('app_index') }}\" class=\"navbar-brand\">
            <img src=\"/front-office/images/logo.png\" alt=\"Logo\" style=\"height: 40px;\">
        </a>
        <nav>
            <a href=\"{{ path('app_index') }}\" class=\"btn btn-outline-primary btn-sm\">Accueil</a>
            <a href=\"{{ path('afficher_rendezVous') }}\" class=\"btn btn-outline-secondary btn-sm\">Mes rendez-vous</a>
        </nav>
    </div>
</header>

<!-- MAIN CONTENT -->
<section class=\"section\">
    <div class=\"container mt-5\">
        <div class=\"row justify-content-center\">
            <div class=\"col-md-8\">
                <div class=\"card shadow-sm p-4\">
                    <h2 class=\"text-center mb-4\">Modifier un Rendez-vous</h2>

                    {{ form_start(form, {'attr': {'novalidate': 'novalidate', 'class': 'needs-validation'}}) }}

                        <div class=\"form-group mb-3\">
                            {{ form_label(form.services, 'Service', {'label_attr': {'class': 'form-label'}}) }}
                            {{ form_widget(form.services, {'attr': {'class': 'form-control' ~ (form.services.vars.errors|length > 0 ? ' is-invalid' : '')}}) }}
                            <div class=\"invalid-feedback\">{{ form_errors(form.services) }}</div>
                        </div>

                        <div class=\"form-group mb-3\">
                            {{ form_label(form.NomClient, 'Nom du Client', {'label_attr': {'class': 'form-label'}}) }}
                            {{ form_widget(form.NomClient, {'attr': {'class': 'form-control' ~ (form.NomClient.vars.errors|length > 0 ? ' is-invalid' : '')}}) }}
                            <div class=\"invalid-feedback\">{{ form_errors(form.NomClient) }}</div>
                        </div>

                        <div class=\"form-group mb-3\">
                            {{ form_label(form.title, 'Titre', {'label_attr': {'class': 'form-label'}}) }}
                            {{ form_widget(form.title, {'attr': {'class': 'form-control' ~ (form.title.vars.errors|length > 0 ? ' is-invalid' : '')}}) }}
                            <div class=\"invalid-feedback\">{{ form_errors(form.title) }}</div>
                        </div>

                        <div class=\"form-group mb-3\">
                            {{ form_label(form.start, 'Date et Heure de Début', {'label_attr': {'class': 'form-label'}}) }}
                            {{ form_widget(form.start, {'attr': {'class': 'form-control' ~ (form.start.vars.errors|length > 0 ? ' is-invalid' : '')}}) }}
                            <div class=\"invalid-feedback\">{{ form_errors(form.start) }}</div>
                        </div>

                        <div class=\"form-group mb-3\">
                            {{ form_label(form.end, 'Date et Heure de Fin', {'label_attr': {'class': 'form-label'}}) }}
                            {{ form_widget(form.end, {'attr': {'class': 'form-control' ~ (form.end.vars.errors|length > 0 ? ' is-invalid' : '')}}) }}
                            <div class=\"invalid-feedback\">{{ form_errors(form.end) }}</div>
                        </div>

                        <div class=\"form-group mb-3\">
                            {{ form_label(form.telephone, 'Téléphone', {'label_attr': {'class': 'form-label'}}) }}
                            {{ form_widget(form.telephone, {'attr': {'class': 'form-control' ~ (form.telephone.vars.errors|length > 0 ? ' is-invalid' : '')}}) }}
                            <div class=\"invalid-feedback\">{{ form_errors(form.telephone) }}</div>
                        </div>

                        <div class=\"form-group mb-3\">
                            {{ form_label(form.lieu, 'Lieu', {'label_attr': {'class': 'form-label'}}) }}
                            {{ form_widget(form.lieu, {'attr': {'class': 'form-control' ~ (form.lieu.vars.errors|length > 0 ? ' is-invalid' : '')}}) }}
                            <div class=\"invalid-feedback\">{{ form_errors(form.lieu) }}</div>
                        </div>

                        <div class=\"form-group mb-4\">
                            {{ form_label(form.adresse, 'Adresse', {'label_attr': {'class': 'form-label'}}) }}
                            {{ form_widget(form.adresse, {'attr': {'class': 'form-control' ~ (form.adresse.vars.errors|length > 0 ? ' is-invalid' : '')}}) }}
                            <div class=\"invalid-feedback\">{{ form_errors(form.adresse) }}</div>
                        </div>

                        <button type=\"submit\" class=\"btn btn-primary w-100\">Mettre à jour</button>

                    {{ form_end(form) }}
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class=\"footer section gray-bg mt-5 py-4\">
    <div class=\"container text-center\">
        <p class=\"mb-0\">&copy; 2024 Plateforme Médicale | Développé avec Symfony</p>
    </div>
</footer>

<!-- Scripts -->
<script src=\"/front-office/plugins/jquery/jquery.js\"></script>
<script src=\"/front-office/plugins/bootstrap/bootstrap.min.js\"></script>
<script src=\"/front-office/js/script.js\"></script>

</body>
</html>", "rendezVous/updaterendezVous.html.twig", "C:\\Users\\Dhia\\Downloads\\InnovaHealth-int\\InnovaHealth-int\\templates\\rendezVous\\updaterendezVous.html.twig");
    }
}
