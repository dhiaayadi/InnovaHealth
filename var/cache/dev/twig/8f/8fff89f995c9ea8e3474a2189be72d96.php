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

/* formation/modifierFormation.html.twig */
class __TwigTemplate_4da58c2d434475604eee122a589db25d extends Template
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
        // line 1
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "formation/modifierFormation.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "formation/modifierFormation.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "formation/modifierFormation.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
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

        yield "Modifier Formation";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 5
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

        // line 6
        yield "    <h1>Modifier la Formation</h1>

    ";
        // line 8
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 8, $this->source); })()), 'form_start', ["attr" => ["class" => "form-horizontal"]]);
        yield "

    <!-- Titre -->
    <div class=\"form-group row\">
        <label class=\"col-sm-3 col-form-label text-right\">";
        // line 12
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 12, $this->source); })()), "Titre", [], "any", false, false, false, 12), 'label');
        yield "</label>
        <div class=\"col-sm-9\">
            ";
        // line 14
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 14, $this->source); })()), "Titre", [], "any", false, false, false, 14), 'widget', ["attr" => ["class" => "form-control", "placeholder" => "Titre de la formation"]]);
        yield "
        </div>
    </div>

    <!-- Description -->
    <div class=\"form-group row\">
        <label class=\"col-sm-3 col-form-label text-right\">";
        // line 20
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 20, $this->source); })()), "Description", [], "any", false, false, false, 20), 'label');
        yield "</label>
        <div class=\"col-sm-9\">
            ";
        // line 22
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 22, $this->source); })()), "Description", [], "any", false, false, false, 22), 'widget', ["attr" => ["class" => "form-control", "rows" => 3, "placeholder" => "Description de la formation"]]);
        yield "
        </div>
    </div>

    <!-- Date Début et Fin -->
    <div class=\"form-group row\">
        <label class=\"col-sm-3 col-form-label text-right\">";
        // line 28
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 28, $this->source); })()), "dateDebut", [], "any", false, false, false, 28), 'label');
        yield "</label>
        <div class=\"col-sm-3\">
            ";
        // line 30
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 30, $this->source); })()), "dateDebut", [], "any", false, false, false, 30), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
        </div>
        <label class=\"col-sm-3 col-form-label text-right\">";
        // line 32
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 32, $this->source); })()), "dateFin", [], "any", false, false, false, 32), 'label');
        yield "</label>
        <div class=\"col-sm-3\">
            ";
        // line 34
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 34, $this->source); })()), "dateFin", [], "any", false, false, false, 34), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
        </div>
    </div>

    <!-- Lieu -->
    <div class=\"form-group row\">
        <label class=\"col-sm-3 col-form-label text-right\">";
        // line 40
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 40, $this->source); })()), "lieu", [], "any", false, false, false, 40), 'label');
        yield "</label>
        <div class=\"col-sm-9\">
            ";
        // line 42
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 42, $this->source); })()), "lieu", [], "any", false, false, false, 42), 'widget', ["attr" => ["class" => "form-control", "placeholder" => "Lieu de la formation"]]);
        yield "
        </div>
    </div>

    <!-- Prix -->
    <div class=\"form-group row\">
        <label class=\"col-sm-3 col-form-label text-right\">";
        // line 48
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 48, $this->source); })()), "prix", [], "any", false, false, false, 48), 'label');
        yield "</label>
        <div class=\"col-sm-9\">
            ";
        // line 50
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 50, $this->source); })()), "prix", [], "any", false, false, false, 50), 'widget', ["attr" => ["class" => "form-control", "placeholder" => "Prix de la formation"]]);
        yield "
        </div>
    </div>

    <!-- Categorie -->
    <div class=\"form-group row\">
        <label class=\"col-sm-3 col-form-label text-right\">";
        // line 56
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 56, $this->source); })()), "id_Categorie", [], "any", false, false, false, 56), 'label');
        yield "</label>
        <div class=\"col-sm-9\">
            ";
        // line 58
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 58, $this->source); })()), "id_Categorie", [], "any", false, false, false, 58), 'widget', ["attr" => ["class" => "form-control", "placeholder" => "Categorie"]]);
        yield "
        </div>
    </div>

    <!-- Boutons -->
    <div class=\"form-group row\">
        <div class=\"col-sm-12 text-right\">
            <button type=\"submit\" class=\"btn btn-primary\">Modifier</button>
            <button type=\"button\" class=\"btn btn-secondary\" onclick=\"window.location.href='";
        // line 66
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_formation_liste");
        yield "'\">Annuler</button>
        </div>
    </div>

    ";
        // line 70
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 70, $this->source); })()), 'form_end');
        yield "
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
        return "formation/modifierFormation.html.twig";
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
        return array (  214 => 70,  207 => 66,  196 => 58,  191 => 56,  182 => 50,  177 => 48,  168 => 42,  163 => 40,  154 => 34,  149 => 32,  144 => 30,  139 => 28,  130 => 22,  125 => 20,  116 => 14,  111 => 12,  104 => 8,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Modifier Formation{% endblock %}

{% block body %}
    <h1>Modifier la Formation</h1>

    {{ form_start(form, {'attr': {'class': 'form-horizontal'}}) }}

    <!-- Titre -->
    <div class=\"form-group row\">
        <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(form.Titre) }}</label>
        <div class=\"col-sm-9\">
            {{ form_widget(form.Titre, {'attr': {'class': 'form-control', 'placeholder': 'Titre de la formation'}}) }}
        </div>
    </div>

    <!-- Description -->
    <div class=\"form-group row\">
        <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(form.Description) }}</label>
        <div class=\"col-sm-9\">
            {{ form_widget(form.Description, {'attr': {'class': 'form-control', 'rows': 3, 'placeholder': 'Description de la formation'}}) }}
        </div>
    </div>

    <!-- Date Début et Fin -->
    <div class=\"form-group row\">
        <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(form.dateDebut) }}</label>
        <div class=\"col-sm-3\">
            {{ form_widget(form.dateDebut, {'attr': {'class': 'form-control'}}) }}
        </div>
        <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(form.dateFin) }}</label>
        <div class=\"col-sm-3\">
            {{ form_widget(form.dateFin, {'attr': {'class': 'form-control'}}) }}
        </div>
    </div>

    <!-- Lieu -->
    <div class=\"form-group row\">
        <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(form.lieu) }}</label>
        <div class=\"col-sm-9\">
            {{ form_widget(form.lieu, {'attr': {'class': 'form-control', 'placeholder': 'Lieu de la formation'}}) }}
        </div>
    </div>

    <!-- Prix -->
    <div class=\"form-group row\">
        <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(form.prix) }}</label>
        <div class=\"col-sm-9\">
            {{ form_widget(form.prix, {'attr': {'class': 'form-control', 'placeholder': 'Prix de la formation'}}) }}
        </div>
    </div>

    <!-- Categorie -->
    <div class=\"form-group row\">
        <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(form.id_Categorie) }}</label>
        <div class=\"col-sm-9\">
            {{ form_widget(form.id_Categorie, {'attr': {'class': 'form-control', 'placeholder': 'Categorie'}}) }}
        </div>
    </div>

    <!-- Boutons -->
    <div class=\"form-group row\">
        <div class=\"col-sm-12 text-right\">
            <button type=\"submit\" class=\"btn btn-primary\">Modifier</button>
            <button type=\"button\" class=\"btn btn-secondary\" onclick=\"window.location.href='{{ path('app_formation_liste') }}'\">Annuler</button>
        </div>
    </div>

    {{ form_end(form) }}
{% endblock %}
", "formation/modifierFormation.html.twig", "/Users/elatebourbi/Desktop/pidev/formation/templates/formation/modifierFormation.html.twig");
    }
}
