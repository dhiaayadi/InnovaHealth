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

/* rapportMedicale/indexAdmin.html.twig */
class __TwigTemplate_1945cd3a40c1b27f7d5b56ee26cd22ef extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "rapportMedicale/indexAdmin.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "rapportMedicale/indexAdmin.html.twig"));

        $this->parent = $this->loadTemplate("admin.html.twig", "rapportMedicale/indexAdmin.html.twig", 1);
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

        yield "DossierMedicale | Écotourisme";
        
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
        yield "


<div class=\"card-body\">
    <h5 class=\"card-title\">Réponses aux dossierMedicale</h5>

  <!-- Tableau des réponses aux dossierMedicale -->
";
        // line 13
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["RapportMedicale"]) || array_key_exists("RapportMedicale", $context) ? $context["RapportMedicale"] : (function () { throw new RuntimeError('Variable "RapportMedicale" does not exist.', 13, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["response"]) {
            // line 14
            yield "<div class=\"card mb-3\">
    <div class=\"card-body\">
        <h6 class=\"card-subtitle mb-2 text-muted\">dossierMedicale: ";
            // line 16
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["response"], "dossierMedicale", [], "any", false, false, false, 16), "groupeSanguin", [], "any", false, false, false, 16), "html", null, true);
            yield "</h6>
        <h7 class=\"card-subtitle mb-2 text-muted\">Created: ";
            // line 17
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["response"], "created", [], "any", false, false, false, 17), "d-m-Y"), "html", null, true);
            yield "</h7>
     <h5 class=\"card-title\">prescription: ";
            // line 18
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["response"], "prescription", [], "any", false, false, false, 18), "html", null, true);
            yield "</h5>
     <div class=\"mt-3\">
        <p class=\"card-text\"><strong>Diagnostic:</strong> ";
            // line 20
            yield (((CoreExtension::getAttribute($this->env, $this->source, $context["response"], "diagnostic", [], "any", true, true, false, 20) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, $context["response"], "diagnostic", [], "any", false, false, false, 20)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["response"], "diagnostic", [], "any", false, false, false, 20), "html", null, true)) : ("Non renseigné"));
            yield "</p>
        <p class=\"card-text\"><strong>Notes du médecin:</strong> ";
            // line 21
            yield (((CoreExtension::getAttribute($this->env, $this->source, $context["response"], "notesMedcin", [], "any", true, true, false, 21) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, $context["response"], "notesMedcin", [], "any", false, false, false, 21)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["response"], "notesMedcin", [], "any", false, false, false, 21), "html", null, true)) : ("Non renseigné"));
            yield "</p>
        <p class=\"card-text\"><strong>Fichier joint:</strong>
            ";
            // line 23
            if (CoreExtension::getAttribute($this->env, $this->source, $context["response"], "fichierJoint", [], "any", false, false, false, 23)) {
                // line 24
                yield "                <!-- Lien de téléchargement du fichier joint -->
                <a href=\"";
                // line 25
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("uploads/" . CoreExtension::getAttribute($this->env, $this->source, $context["response"], "fichierJoint", [], "any", false, false, false, 25))), "html", null, true);
                yield "\" target=\"_blank\" class=\"btn btn-sm btn-outline-primary\">
                    <i class=\"fas fa-download\"></i> Télécharger
                </a>
            ";
            } else {
                // line 29
                yield "                <span class=\"text-muted\">Aucun fichier joint</span>
            ";
            }
            // line 31
            yield "        </p>
    </div>
       
        
        
      
       
        
        <div class=\"btn-group\" role=\"group\" aria-label=\"Actions\">
            <a class=\"btn cur-p btn-danger\" href=\"";
            // line 40
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("delete_adh", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["response"], "id", [], "any", false, false, false, 40)]), "html", null, true);
            yield "\">Supprimer</a>
            <a class=\"btn cur-p btn-success\" href=\"";
            // line 41
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("update_adh", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["response"], "id", [], "any", false, false, false, 41)]), "html", null, true);
            yield "\">Mettre à jour</a>

        </div>
    </div>
</div>
";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['response'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 47
        yield "

    <div class=\"pagination\">
        ";
        // line 50
        yield $this->env->getRuntime('Knp\Bundle\PaginatorBundle\Twig\Extension\PaginationRuntime')->render($this->env, (isset($context["RapportMedicale"]) || array_key_exists("RapportMedicale", $context) ? $context["RapportMedicale"] : (function () { throw new RuntimeError('Variable "RapportMedicale" does not exist.', 50, $this->source); })()));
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
        return "rapportMedicale/indexAdmin.html.twig";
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
        return array (  187 => 50,  182 => 47,  170 => 41,  166 => 40,  155 => 31,  151 => 29,  144 => 25,  141 => 24,  139 => 23,  134 => 21,  130 => 20,  125 => 18,  121 => 17,  117 => 16,  113 => 14,  109 => 13,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'admin.html.twig' %}

{% block title %}DossierMedicale | Écotourisme{% endblock %}

{% block body %}



<div class=\"card-body\">
    <h5 class=\"card-title\">Réponses aux dossierMedicale</h5>

  <!-- Tableau des réponses aux dossierMedicale -->
{% for response in RapportMedicale %}
<div class=\"card mb-3\">
    <div class=\"card-body\">
        <h6 class=\"card-subtitle mb-2 text-muted\">dossierMedicale: {{ response.dossierMedicale.groupeSanguin }}</h6>
        <h7 class=\"card-subtitle mb-2 text-muted\">Created: {{ response.created|date('d-m-Y') }}</h7>
     <h5 class=\"card-title\">prescription: {{ response.prescription }}</h5>
     <div class=\"mt-3\">
        <p class=\"card-text\"><strong>Diagnostic:</strong> {{ response.diagnostic ?? 'Non renseigné' }}</p>
        <p class=\"card-text\"><strong>Notes du médecin:</strong> {{ response.notesMedcin ?? 'Non renseigné' }}</p>
        <p class=\"card-text\"><strong>Fichier joint:</strong>
            {% if response.fichierJoint %}
                <!-- Lien de téléchargement du fichier joint -->
                <a href=\"{{ asset('uploads/' ~ response.fichierJoint) }}\" target=\"_blank\" class=\"btn btn-sm btn-outline-primary\">
                    <i class=\"fas fa-download\"></i> Télécharger
                </a>
            {% else %}
                <span class=\"text-muted\">Aucun fichier joint</span>
            {% endif %}
        </p>
    </div>
       
        
        
      
       
        
        <div class=\"btn-group\" role=\"group\" aria-label=\"Actions\">
            <a class=\"btn cur-p btn-danger\" href=\"{{ path('delete_adh', {'id': response.id}) }}\">Supprimer</a>
            <a class=\"btn cur-p btn-success\" href=\"{{ path('update_adh', {'id': response.id}) }}\">Mettre à jour</a>

        </div>
    </div>
</div>
{% endfor %}


    <div class=\"pagination\">
        {{ knp_pagination_render(RapportMedicale) }}
    </div>
</div>
{% endblock %}
", "rapportMedicale/indexAdmin.html.twig", "C:\\Users\\Dhia\\Downloads\\InnovaHealth-int\\InnovaHealth-int\\templates\\rapportMedicale\\indexAdmin.html.twig");
    }
}
