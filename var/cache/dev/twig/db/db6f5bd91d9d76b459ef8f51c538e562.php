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

/* inscription_formation/_form.html.twig */
class __TwigTemplate_662c17d1bf69027e5e0cc7b8fa0f4939 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "inscription_formation/_form.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "inscription_formation/_form.html.twig"));

        // line 1
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 1, $this->source); })()), 'form_start', ["attr" => ["novalidate" => "novalidate"]]);
        yield "
<!-- Nom -->
<div class=\"form-group row\">
    <label class=\"col-sm-3 col-form-label text-right\">";
        // line 4
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 4, $this->source); })()), "nom", [], "any", false, false, false, 4), 'label');
        yield "</label>
    <div class=\"col-sm-9\">
        ";
        // line 6
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 6, $this->source); })()), "nom", [], "any", false, false, false, 6), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
        ";
        // line 7
        if ( !Twig\Extension\CoreExtension::testEmpty($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 7, $this->source); })()), "nom", [], "any", false, false, false, 7), 'errors'))) {
            // line 8
            yield "            <small class=\"form-text text-muted\">";
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 8, $this->source); })()), "nom", [], "any", false, false, false, 8), 'errors');
            yield "</small>
        ";
        }
        // line 10
        yield "    </div>
</div>

<!-- Prénom -->
<div class=\"form-group row\">
    <label class=\"col-sm-3 col-form-label text-right\">";
        // line 15
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 15, $this->source); })()), "prenom", [], "any", false, false, false, 15), 'label');
        yield "</label>
    <div class=\"col-sm-9\">
        ";
        // line 17
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 17, $this->source); })()), "prenom", [], "any", false, false, false, 17), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
        ";
        // line 18
        if ( !Twig\Extension\CoreExtension::testEmpty($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 18, $this->source); })()), "prenom", [], "any", false, false, false, 18), 'errors'))) {
            // line 19
            yield "            <small class=\"form-text text-muted\">";
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 19, $this->source); })()), "prenom", [], "any", false, false, false, 19), 'errors');
            yield "</small>
        ";
        }
        // line 21
        yield "    </div>
</div>

<!-- Email -->

<div class=\"form-group row\">
    <label class=\"col-sm-3 col-form-label text-right\">";
        // line 27
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 27, $this->source); })()), "email", [], "any", false, false, false, 27), 'label');
        yield "</label>
    <div class=\"col-sm-9\">
        ";
        // line 29
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 29, $this->source); })()), "email", [], "any", false, false, false, 29), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
        ";
        // line 30
        if ( !Twig\Extension\CoreExtension::testEmpty($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 30, $this->source); })()), "email", [], "any", false, false, false, 30), 'errors'))) {
            // line 31
            yield "            <small class=\"form-text text-muted\">";
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 31, $this->source); })()), "email", [], "any", false, false, false, 31), 'errors');
            yield "</small>
        ";
        }
        // line 33
        yield "    </div>
</div>

<!-- Téléphone -->
<div class=\"form-group row\">
    <label class=\"col-sm-3 col-form-label text-right\">";
        // line 38
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 38, $this->source); })()), "telephone", [], "any", false, false, false, 38), 'label');
        yield "</label>
    <div class=\"col-sm-9\">
        ";
        // line 40
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 40, $this->source); })()), "telephone", [], "any", false, false, false, 40), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
        ";
        // line 41
        if ( !Twig\Extension\CoreExtension::testEmpty($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 41, $this->source); })()), "telephone", [], "any", false, false, false, 41), 'errors'))) {
            // line 42
            yield "            <small class=\"form-text text-muted\">";
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 42, $this->source); })()), "telephone", [], "any", false, false, false, 42), 'errors');
            yield "</small>
        ";
        }
        // line 44
        yield "    </div>
</div>


            <!-- Boutons -->
            <div class=\"form-group row\">
                <div class=\"col-sm-12 text-right\">
                    <button type=\"submit\" class=\"btn btn-primary\">Confirmer</button>
                    <button type=\"button\" class=\"btn btn-secondary\" onclick=\"window.location.href='";
        // line 52
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_inscription_formation_index_front");
        yield "'\">Annuler</button>
                </div>
            </div>

           
";
        // line 57
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 57, $this->source); })()), 'form_end');
        yield "
";
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "inscription_formation/_form.html.twig";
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
        return array (  162 => 57,  154 => 52,  144 => 44,  138 => 42,  136 => 41,  132 => 40,  127 => 38,  120 => 33,  114 => 31,  112 => 30,  108 => 29,  103 => 27,  95 => 21,  89 => 19,  87 => 18,  83 => 17,  78 => 15,  71 => 10,  65 => 8,  63 => 7,  59 => 6,  54 => 4,  48 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{{ form_start(form, {'attr':{'novalidate':'novalidate'}}, {'attr': {'class': 'form-horizontal'}}) }}
<!-- Nom -->
<div class=\"form-group row\">
    <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(form.nom) }}</label>
    <div class=\"col-sm-9\">
        {{ form_widget(form.nom, {'attr': {'class': 'form-control'}}) }}
        {% if form_errors(form.nom) is not empty %}
            <small class=\"form-text text-muted\">{{ form_errors(form.nom) }}</small>
        {% endif %}
    </div>
</div>

<!-- Prénom -->
<div class=\"form-group row\">
    <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(form.prenom) }}</label>
    <div class=\"col-sm-9\">
        {{ form_widget(form.prenom, {'attr': {'class': 'form-control'}}) }}
        {% if form_errors(form.prenom) is not empty %}
            <small class=\"form-text text-muted\">{{ form_errors(form.prenom) }}</small>
        {% endif %}
    </div>
</div>

<!-- Email -->

<div class=\"form-group row\">
    <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(form.email) }}</label>
    <div class=\"col-sm-9\">
        {{ form_widget(form.email, {'attr': {'class': 'form-control'}}) }}
        {% if form_errors(form.email) is not empty %}
            <small class=\"form-text text-muted\">{{ form_errors(form.email) }}</small>
        {% endif %}
    </div>
</div>

<!-- Téléphone -->
<div class=\"form-group row\">
    <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(form.telephone) }}</label>
    <div class=\"col-sm-9\">
        {{ form_widget(form.telephone, {'attr': {'class': 'form-control'}}) }}
        {% if form_errors(form.telephone) is not empty %}
            <small class=\"form-text text-muted\">{{ form_errors(form.telephone) }}</small>
        {% endif %}
    </div>
</div>


            <!-- Boutons -->
            <div class=\"form-group row\">
                <div class=\"col-sm-12 text-right\">
                    <button type=\"submit\" class=\"btn btn-primary\">Confirmer</button>
                    <button type=\"button\" class=\"btn btn-secondary\" onclick=\"window.location.href='{{ path('app_inscription_formation_index_front') }}'\">Annuler</button>
                </div>
            </div>

           
{{ form_end(form) }}
", "inscription_formation/_form.html.twig", "/Users/elatebourbi/Desktop/pidev/formation/templates/inscription_formation/_form.html.twig");
    }
}
