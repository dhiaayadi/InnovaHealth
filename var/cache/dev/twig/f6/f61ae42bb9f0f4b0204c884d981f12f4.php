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

/* formation/ajouterFormation.html.twig */
class __TwigTemplate_3ce023810f6ee48dfe478059affc65eb extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "formation/ajouterFormation.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "formation/ajouterFormation.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "formation/ajouterFormation.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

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
        yield "
                    
                            <div class=\"card card-default\">
                                <div class=\"card-header card-header-border-bottom\">
                                    <h2>Ajouter une Formation</h2>
                                </div>
                                <div class=\"card-body\">
                                    ";
        // line 13
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 13, $this->source); })()), 'form_start', ["attr" => ["novalidate" => "novalidate"]]);
        yield "

                                    <!-- Titre -->
                                    <div class=\"form-group row\">
                                        <label class=\"col-sm-3 col-form-label text-right\">";
        // line 17
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 17, $this->source); })()), "Titre", [], "any", false, false, false, 17), 'label');
        yield "</label>
                                        <div class=\"col-sm-9\">
                                            ";
        // line 19
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 19, $this->source); })()), "Titre", [], "any", false, false, false, 19), 'widget', ["attr" => ["class" => "form-control", "placeholder" => "Titre de la formation"]]);
        yield "
                                            ";
        // line 20
        if ( !Twig\Extension\CoreExtension::testEmpty($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 20, $this->source); })()), "Titre", [], "any", false, false, false, 20), 'errors'))) {
            // line 21
            yield "                                                <small class=\"form-text text-muted\">";
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 21, $this->source); })()), "Titre", [], "any", false, false, false, 21), 'errors');
            yield "</small>
                                            ";
        }
        // line 23
        yield "                                        </div>
                                    </div>

                                    <!-- Description -->
                                    <div class=\"form-group row\">
                                        <label class=\"col-sm-3 col-form-label text-right\">";
        // line 28
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 28, $this->source); })()), "Description", [], "any", false, false, false, 28), 'label');
        yield "</label>
                                        <div class=\"col-sm-9\">
                                            ";
        // line 30
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 30, $this->source); })()), "Description", [], "any", false, false, false, 30), 'widget', ["attr" => ["class" => "form-control", "rows" => 3, "placeholder" => "Description de la formation"]]);
        yield "
                                            ";
        // line 31
        if ( !Twig\Extension\CoreExtension::testEmpty($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 31, $this->source); })()), "Description", [], "any", false, false, false, 31), 'errors'))) {
            // line 32
            yield "                                                <small class=\"form-text text-muted\">";
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 32, $this->source); })()), "Description", [], "any", false, false, false, 32), 'errors');
            yield "</small>
                                            ";
        }
        // line 34
        yield "                                        </div>
                                    </div>

                                    <!-- Date Début et Fin -->
<div class=\"form-group row\">
    <label class=\"col-sm-3 col-form-label text-right\">";
        // line 39
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 39, $this->source); })()), "dateDebut", [], "any", false, false, false, 39), 'label');
        yield "</label>
    <div class=\"col-sm-3\">
        ";
        // line 41
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 41, $this->source); })()), "dateDebut", [], "any", false, false, false, 41), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
        ";
        // line 42
        if ( !Twig\Extension\CoreExtension::testEmpty($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 42, $this->source); })()), "dateDebut", [], "any", false, false, false, 42), 'errors'))) {
            // line 43
            yield "            <small class=\"form-text text-danger\">";
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 43, $this->source); })()), "dateDebut", [], "any", false, false, false, 43), 'errors');
            yield "</small>
        ";
        }
        // line 45
        yield "    </div>
    <label class=\"col-sm-3 col-form-label text-right\">";
        // line 46
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 46, $this->source); })()), "dateFin", [], "any", false, false, false, 46), 'label');
        yield "</label>
    <div class=\"col-sm-3\">
        ";
        // line 48
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 48, $this->source); })()), "dateFin", [], "any", false, false, false, 48), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
        ";
        // line 49
        if ( !Twig\Extension\CoreExtension::testEmpty($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 49, $this->source); })()), "dateFin", [], "any", false, false, false, 49), 'errors'))) {
            // line 50
            yield "            <small class=\"form-text text-danger\">";
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 50, $this->source); })()), "dateFin", [], "any", false, false, false, 50), 'errors');
            yield "</small>
        ";
        }
        // line 52
        yield "    </div>
</div>

                                    <!-- Lieu -->
                                    <div class=\"form-group row\">
                                        <label class=\"col-sm-3 col-form-label text-right\">";
        // line 57
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 57, $this->source); })()), "lieu", [], "any", false, false, false, 57), 'label');
        yield "</label>
                                        <div class=\"col-sm-9\">
                                            ";
        // line 59
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 59, $this->source); })()), "lieu", [], "any", false, false, false, 59), 'widget', ["attr" => ["class" => "form-control", "placeholder" => "Lieu de la formation"]]);
        yield "
                                            ";
        // line 60
        if ( !Twig\Extension\CoreExtension::testEmpty($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 60, $this->source); })()), "lieu", [], "any", false, false, false, 60), 'errors'))) {
            // line 61
            yield "                                                <small class=\"form-text text-muted\">";
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 61, $this->source); })()), "lieu", [], "any", false, false, false, 61), 'errors');
            yield "</small>
                                            ";
        }
        // line 63
        yield "                                        </div>
                                    </div>

                                    <!-- Prix -->
                                    <div class=\"form-group row\">
                                        <label class=\"col-sm-3 col-form-label text-right\">";
        // line 68
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 68, $this->source); })()), "prix", [], "any", false, false, false, 68), 'label');
        yield "</label>
                                        <div class=\"col-sm-9\">
                                            ";
        // line 70
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 70, $this->source); })()), "prix", [], "any", false, false, false, 70), 'widget', ["attr" => ["class" => "form-control", "placeholder" => "Prix de la formation"]]);
        yield "
                                            ";
        // line 71
        if ( !Twig\Extension\CoreExtension::testEmpty($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 71, $this->source); })()), "prix", [], "any", false, false, false, 71), 'errors'))) {
            // line 72
            yield "                                                <small class=\"form-text text-muted\">";
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 72, $this->source); })()), "prix", [], "any", false, false, false, 72), 'errors');
            yield "</small>
                                            ";
        }
        // line 74
        yield "                                        </div>
                                    </div>

                                    <!-- Categorie -->
                                   
                                      <div class=\"form-group row\">
    <label class=\"col-sm-3 col-form-label text-right\">";
        // line 80
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 80, $this->source); })()), "categorie", [], "any", false, false, false, 80), 'label');
        yield "</label>
    <div class=\"col-sm-9\">
        ";
        // line 82
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 82, $this->source); })()), "categorie", [], "any", false, false, false, 82), 'widget', ["attr" => ["class" => "form-control", "placeholder" => "Categorie"]]);
        yield "
        ";
        // line 83
        if ( !Twig\Extension\CoreExtension::testEmpty($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 83, $this->source); })()), "categorie", [], "any", false, false, false, 83), 'errors'))) {
            // line 84
            yield "            <small class=\"form-text text-muted\">";
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 84, $this->source); })()), "categorie", [], "any", false, false, false, 84), 'errors');
            yield "</small>
        ";
        }
        // line 86
        yield "    </div>
</div>
                                    <!-- Image -->
                                    <div class=\"form-group row\">
    <label class=\"col-sm-3 col-form-label text-right\">";
        // line 90
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 90, $this->source); })()), "image", [], "any", false, false, false, 90), 'label');
        yield "</label>
    <div class=\"col-sm-9\">
        ";
        // line 92
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 92, $this->source); })()), "image", [], "any", false, false, false, 92), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
        ";
        // line 93
        if ( !Twig\Extension\CoreExtension::testEmpty($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 93, $this->source); })()), "image", [], "any", false, false, false, 93), 'errors'))) {
            // line 94
            yield "            <small class=\"form-text text-danger\">";
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 94, $this->source); })()), "image", [], "any", false, false, false, 94), 'errors');
            yield "</small>
        ";
        }
        // line 96
        yield "    </div>
</div>


                                    <!-- Boutons -->
                                    <div class=\"form-group row\">
                                        <div class=\"col-sm-12 text-right\">
                                            <button type=\"submit\" class=\"btn btn-primary\">Soumettre</button>
                                         <button type=\"button\" class=\"btn btn-secondary\" onclick=\"window.location.href='";
        // line 104
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_back");
        yield "'\">Annuler</button>



                                        </div>
                                    </div>

                                    ";
        // line 111
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 111, $this->source); })()), 'form_end');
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
        return "formation/ajouterFormation.html.twig";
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
        return array (  293 => 111,  283 => 104,  273 => 96,  267 => 94,  265 => 93,  261 => 92,  256 => 90,  250 => 86,  244 => 84,  242 => 83,  238 => 82,  233 => 80,  225 => 74,  219 => 72,  217 => 71,  213 => 70,  208 => 68,  201 => 63,  195 => 61,  193 => 60,  189 => 59,  184 => 57,  177 => 52,  171 => 50,  169 => 49,  165 => 48,  160 => 46,  157 => 45,  151 => 43,  149 => 42,  145 => 41,  140 => 39,  133 => 34,  127 => 32,  125 => 31,  121 => 30,  116 => 28,  109 => 23,  103 => 21,  101 => 20,  97 => 19,  92 => 17,  85 => 13,  76 => 6,  63 => 5,  40 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}



{% block body %}

                    
                            <div class=\"card card-default\">
                                <div class=\"card-header card-header-border-bottom\">
                                    <h2>Ajouter une Formation</h2>
                                </div>
                                <div class=\"card-body\">
                                    {{ form_start(form, {'attr':{'novalidate':'novalidate'}}, {'attr': {'class': 'form-horizontal'}}) }}

                                    <!-- Titre -->
                                    <div class=\"form-group row\">
                                        <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(form.Titre) }}</label>
                                        <div class=\"col-sm-9\">
                                            {{ form_widget(form.Titre, {'attr': {'class': 'form-control', 'placeholder': 'Titre de la formation'}}) }}
                                            {% if form_errors(form.Titre) is not empty %}
                                                <small class=\"form-text text-muted\">{{ form_errors(form.Titre) }}</small>
                                            {% endif %}
                                        </div>
                                    </div>

                                    <!-- Description -->
                                    <div class=\"form-group row\">
                                        <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(form.Description) }}</label>
                                        <div class=\"col-sm-9\">
                                            {{ form_widget(form.Description, {'attr': {'class': 'form-control', 'rows': 3, 'placeholder': 'Description de la formation'}}) }}
                                            {% if form_errors(form.Description) is not empty %}
                                                <small class=\"form-text text-muted\">{{ form_errors(form.Description) }}</small>
                                            {% endif %}
                                        </div>
                                    </div>

                                    <!-- Date Début et Fin -->
<div class=\"form-group row\">
    <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(form.dateDebut) }}</label>
    <div class=\"col-sm-3\">
        {{ form_widget(form.dateDebut, {'attr': {'class': 'form-control'}}) }}
        {% if form_errors(form.dateDebut) is not empty %}
            <small class=\"form-text text-danger\">{{ form_errors(form.dateDebut) }}</small>
        {% endif %}
    </div>
    <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(form.dateFin) }}</label>
    <div class=\"col-sm-3\">
        {{ form_widget(form.dateFin, {'attr': {'class': 'form-control'}}) }}
        {% if form_errors(form.dateFin) is not empty %}
            <small class=\"form-text text-danger\">{{ form_errors(form.dateFin) }}</small>
        {% endif %}
    </div>
</div>

                                    <!-- Lieu -->
                                    <div class=\"form-group row\">
                                        <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(form.lieu) }}</label>
                                        <div class=\"col-sm-9\">
                                            {{ form_widget(form.lieu, {'attr': {'class': 'form-control', 'placeholder': 'Lieu de la formation'}}) }}
                                            {% if form_errors(form.lieu) is not empty %}
                                                <small class=\"form-text text-muted\">{{ form_errors(form.lieu) }}</small>
                                            {% endif %}
                                        </div>
                                    </div>

                                    <!-- Prix -->
                                    <div class=\"form-group row\">
                                        <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(form.prix) }}</label>
                                        <div class=\"col-sm-9\">
                                            {{ form_widget(form.prix, {'attr': {'class': 'form-control', 'placeholder': 'Prix de la formation'}}) }}
                                            {% if form_errors(form.prix) is not empty %}
                                                <small class=\"form-text text-muted\">{{ form_errors(form.prix) }}</small>
                                            {% endif %}
                                        </div>
                                    </div>

                                    <!-- Categorie -->
                                   
                                      <div class=\"form-group row\">
    <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(form.categorie) }}</label>
    <div class=\"col-sm-9\">
        {{ form_widget(form.categorie, {'attr': {'class': 'form-control', 'placeholder': 'Categorie'}}) }}
        {% if form_errors(form.categorie) is not empty %}
            <small class=\"form-text text-muted\">{{ form_errors(form.categorie) }}</small>
        {% endif %}
    </div>
</div>
                                    <!-- Image -->
                                    <div class=\"form-group row\">
    <label class=\"col-sm-3 col-form-label text-right\">{{ form_label(form.image) }}</label>
    <div class=\"col-sm-9\">
        {{ form_widget(form.image, {'attr': {'class': 'form-control'}}) }}
        {% if form_errors(form.image) is not empty %}
            <small class=\"form-text text-danger\">{{ form_errors(form.image) }}</small>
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
                        
                
{% endblock %}", "formation/ajouterFormation.html.twig", "/Users/elatebourbi/Desktop/pidev/formation/templates/formation/ajouterFormation.html.twig");
    }
}
