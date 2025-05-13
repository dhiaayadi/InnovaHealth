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

/* reponse/indexAdmin.html.twig */
class __TwigTemplate_26d81525ac2ac9368fec622fa40ef534 extends Template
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
        return "admin.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "reponse/indexAdmin.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "reponse/indexAdmin.html.twig"));

        $this->parent = $this->loadTemplate("admin.html.twig", "reponse/indexAdmin.html.twig", 1);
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

        yield "Reclamation | Écotourisme";
        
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
        yield "<style>
    .parallax-window {
        background-color: #0000 !important;
    }
</style>



<!-- Fin de la section -->
<div class=\"card-body\">
    <h5 class=\"card-title\">Réponses aux réclamations</h5>

    <!-- Tableau des réponses aux réclamations -->
    ";
        // line 19
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["Reponse"]) || array_key_exists("Reponse", $context) ? $context["Reponse"] : (function () { throw new RuntimeError('Variable "Reponse" does not exist.', 19, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["response"]) {
            // line 20
            yield "    <div class=\"card mb-3\">
        <div class=\"card-body\">
            <h6 class=\"card-subtitle mb-2 text-muted\">Réclamation: <a href=\"";
            // line 22
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("afficher_reclamation", ["search" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["response"], "reclamations", [], "any", false, false, false, 22), "name", [], "any", false, false, false, 22)]), "html", null, true);
            yield "\">
    ";
            // line 23
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["response"], "reclamations", [], "any", false, false, false, 23), "name", [], "any", false, false, false, 23), "html", null, true);
            yield "
</a></h6>
            <p class=\"card-text\">contenu de     Reponse: ";
            // line 25
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["response"], "contenuReponse", [], "any", false, false, false, 25), "html", null, true);
            yield "</p>
            <h7 class=\"card-subtitle mb-2 text-muted\">date: ";
            // line 26
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["response"], "date", [], "any", false, false, false, 26), "d-m-Y"), "html", null, true);
            yield "</h7>

            <div class=\"btn-group\" role=\"group\" aria-label=\"Actions\">
                <a class=\"btn cur-p btn-danger\" href=\"";
            // line 29
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("delete_adh", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["response"], "id", [], "any", false, false, false, 29)]), "html", null, true);
            yield "\">Supprimer</a>
                <a class=\"btn cur-p btn-success\" href=\"";
            // line 30
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("update_adh", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["response"], "id", [], "any", false, false, false, 30)]), "html", null, true);
            yield "\">Mettre à jour</a>
              </div>
        </div>
    </div>
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['response'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 35
        yield "
    <div class=\"pagination\">
        ";
        // line 37
        yield $this->env->getRuntime('Knp\Bundle\PaginatorBundle\Twig\Extension\PaginationRuntime')->render($this->env, (isset($context["Reponse"]) || array_key_exists("Reponse", $context) ? $context["Reponse"] : (function () { throw new RuntimeError('Variable "Reponse" does not exist.', 37, $this->source); })()));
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
        return "reponse/indexAdmin.html.twig";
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
        return array (  161 => 37,  157 => 35,  146 => 30,  142 => 29,  136 => 26,  132 => 25,  127 => 23,  123 => 22,  119 => 20,  115 => 19,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'admin.html.twig' %}

{% block title %}Reclamation | Écotourisme{% endblock %}

{% block body %}
<style>
    .parallax-window {
        background-color: #0000 !important;
    }
</style>



<!-- Fin de la section -->
<div class=\"card-body\">
    <h5 class=\"card-title\">Réponses aux réclamations</h5>

    <!-- Tableau des réponses aux réclamations -->
    {% for response in Reponse %}
    <div class=\"card mb-3\">
        <div class=\"card-body\">
            <h6 class=\"card-subtitle mb-2 text-muted\">Réclamation: <a href=\"{{ path('afficher_reclamation', {'search': response.reclamations.name}) }}\">
    {{ response.reclamations.name }}
</a></h6>
            <p class=\"card-text\">contenu de     Reponse: {{ response.contenuReponse }}</p>
            <h7 class=\"card-subtitle mb-2 text-muted\">date: {{ response.date|date('d-m-Y') }}</h7>

            <div class=\"btn-group\" role=\"group\" aria-label=\"Actions\">
                <a class=\"btn cur-p btn-danger\" href=\"{{ path('delete_adh', {'id': response.id}) }}\">Supprimer</a>
                <a class=\"btn cur-p btn-success\" href=\"{{ path('update_adh', {'id': response.id}) }}\">Mettre à jour</a>
              </div>
        </div>
    </div>
    {% endfor %}

    <div class=\"pagination\">
        {{ knp_pagination_render(Reponse) }}
    </div>
</div>
{% endblock %}
", "reponse/indexAdmin.html.twig", "C:\\Users\\Dhia\\Downloads\\InnovaHealth-int\\InnovaHealth-int\\templates\\reponse\\indexAdmin.html.twig");
    }
}
