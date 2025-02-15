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

/* inscription_formation/InscritFormationFronte.html.twig */
class __TwigTemplate_339b4b15c924f6c60bd3537a7d8663f7 extends Template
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

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 3
        return "basefront.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "inscription_formation/InscritFormationFronte.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "inscription_formation/InscritFormationFronte.html.twig"));

        $this->parent = $this->loadTemplate("basefront.html.twig", "inscription_formation/InscritFormationFronte.html.twig", 3);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "Nouvelle Inscription à la Formation";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 7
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

        // line 8
        yield "
    <div class=\"card card-default\">
        <div class=\"card-header card-header-border-bottom\">
            <h2>Formulaire d'Inscription à la Formation</h2>
        </div>
        <div class=\"card-body\">
            ";
        // line 14
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 14, $this->source); })()), 'form_start', ["attr" => ["novalidate" => "novalidate"]]);
        yield "

            <!-- Utilisateur -->
            <div class=\"form-group row\">
                <label class=\"col-sm-3 col-form-label text-right\">";
        // line 18
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 18, $this->source); })()), "User", [], "any", false, false, false, 18), 'label');
        yield "</label>
                <div class=\"col-sm-9\">
                    ";
        // line 20
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 20, $this->source); })()), "User", [], "any", false, false, false, 20), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
                    ";
        // line 21
        if ( !Twig\Extension\CoreExtension::testEmpty($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 21, $this->source); })()), "User", [], "any", false, false, false, 21), 'errors'))) {
            // line 22
            yield "                        <small class=\"form-text text-muted\">";
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 22, $this->source); })()), "User", [], "any", false, false, false, 22), 'errors');
            yield "</small>
                    ";
        }
        // line 24
        yield "                </div>
            </div>

            <!-- Formation -->
            <div class=\"form-group row\">
                <label class=\"col-sm-3 col-form-label text-right\">";
        // line 29
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 29, $this->source); })()), "Formation", [], "any", false, false, false, 29), 'label');
        yield "</label>
                <div class=\"col-sm-9\">
                    ";
        // line 31
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 31, $this->source); })()), "Formation", [], "any", false, false, false, 31), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
                    ";
        // line 32
        if ( !Twig\Extension\CoreExtension::testEmpty($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 32, $this->source); })()), "Formation", [], "any", false, false, false, 32), 'errors'))) {
            // line 33
            yield "                        <small class=\"form-text text-muted\">";
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 33, $this->source); })()), "Formation", [], "any", false, false, false, 33), 'errors');
            yield "</small>
                    ";
        }
        // line 35
        yield "                </div>
            </div>

            <!-- Boutons -->
            <div class=\"form-group row\">
                <div class=\"col-sm-12 text-right\">
                    <button type=\"submit\" class=\"btn btn-primary\">Soumettre</button>
                    <button type=\"button\" class=\"btn btn-secondary\" onclick=\"window.location.href='";
        // line 42
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_back");
        yield "'\">Annuler</button>
                </div>
            </div>

            ";
        // line 46
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 46, $this->source); })()), 'form_end');
        yield "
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
        return "inscription_formation/InscritFormationFronte.html.twig";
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
        return array (  172 => 46,  165 => 42,  156 => 35,  150 => 33,  148 => 32,  144 => 31,  139 => 29,  132 => 24,  126 => 22,  124 => 21,  120 => 20,  115 => 18,  108 => 14,  100 => 8,  87 => 7,  64 => 5,  41 => 3,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{# templates/inscription_formation/InscriptionFormation.html.twig #}

{% extends 'basefront.html.twig' %}

{% block title %}Nouvelle Inscription à la Formation{% endblock %}

{% block body %}

    <div class=\"card card-default\">
        <div class=\"card-header card-header-border-bottom\">
            <h2>Formulaire d'Inscription à la Formation</h2>
        </div>
        <div class=\"card-body\">
            {{ form_start(form, {'attr': {'novalidate': 'novalidate'}}) }}

            <!-- Utilisateur -->
            <div class=\"form-group row\">
                <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(form.User) }}</label>
                <div class=\"col-sm-9\">
                    {{ form_widget(form.User, {'attr': {'class': 'form-control'}}) }}
                    {% if form_errors(form.User) is not empty %}
                        <small class=\"form-text text-muted\">{{ form_errors(form.User) }}</small>
                    {% endif %}
                </div>
            </div>

            <!-- Formation -->
            <div class=\"form-group row\">
                <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(form.Formation) }}</label>
                <div class=\"col-sm-9\">
                    {{ form_widget(form.Formation, {'attr': {'class': 'form-control'}}) }}
                    {% if form_errors(form.Formation) is not empty %}
                        <small class=\"form-text text-muted\">{{ form_errors(form.Formation) }}</small>
                    {% endif %}
                </div>
            </div>

            <!-- Boutons -->
            <div class=\"form-group row\">
                <div class=\"col-sm-12 text-right\">
                    <button type=\"submit\" class=\"btn btn-primary\">Soumettre</button>
                    <button type=\"button\" class=\"btn btn-secondary\" onclick=\"window.location.href='{{ path('app_back') }}'\">Annuler</button>
                </div>
            </div>

            {{ form_end(form) }}
        </div>
    </div>

{% endblock %}
", "inscription_formation/InscritFormationFronte.html.twig", "/Users/elatebourbi/Desktop/pidev/formation/templates/inscription_formation/InscritFormationFronte.html.twig");
    }
}
