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

/* dossierMedicale/listB.html.twig */
class __TwigTemplate_b162a358d583dfb3134f8a28d4fc21d1 extends Template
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
        return "admin.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "dossierMedicale/listB.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "dossierMedicale/listB.html.twig"));

        $this->parent = $this->loadTemplate("admin.html.twig", "dossierMedicale/listB.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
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

        // line 4
        yield "<div class=\"content-page\">
    <div class=\"content\">
        <div class=\"container-fluid\">
            <div class=\"row\">
                <div class=\"col-12\">
                    <div class=\"card\">
                        <div class=\"card-body\">
                            <h5 class=\"card-title\">Liste des dossierMedicale</h5>

                            <!-- Formulaire de recherche -->
                            <form action=\"";
        // line 14
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("afficher_dossierMedicale");
        yield "\" method=\"GET\">
                                <div class=\"form-group\">
                                    <label for=\"search\">Rechercher par groupeSanguin, type ou  :</label>
                                    <input type=\"text\" class=\"form-control\" id=\"search\" name=\"search\" value=\"";
        // line 17
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 17, $this->source); })()), "request", [], "any", false, false, false, 17), "query", [], "any", false, false, false, 17), "get", ["search"], "method", false, false, false, 17), "html", null, true);
        yield "\">
                                </div>
                                <button type=\"submit\" class=\"btn btn-primary\">Rechercher</button>
                            </form>
                            <!-- Fin du formulaire de recherche -->

                            <!-- Tableau des dossierMedicale filtrées -->
                            ";
        // line 24
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["DossierMedicale"]) || array_key_exists("DossierMedicale", $context) ? $context["DossierMedicale"] : (function () { throw new RuntimeError('Variable "DossierMedicale" does not exist.', 24, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["recl"]) {
            // line 25
            yield "                            <div class=\"card mb-3\">
                                <div class=\"card-body\">
                                    <h5 class=\"card-subtitle mb-2 text-muted\">Nom: ";
            // line 27
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "groupeSanguin", [], "any", false, false, false, 27), "html", null, true);
            yield "</h5>
                                    <h7 class=\"card-subtitle mb-2 text-muted\">Créé le: ";
            // line 28
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "datecreation", [], "any", false, false, false, 28), "d-m-Y"), "html", null, true);
            yield "</h7>
                                    <img src=\"";
            // line 29
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("uploads/images/" . CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "image", [], "any", false, false, false, 29))), "html", null, true);
            yield "\" style=\"width:80px; height:80px;\" />
                                    <div class=\"mt-3\">
                                        <p class=\"card-text\"><strong>Allergies:</strong> ";
            // line 31
            yield (((CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "allergies", [], "any", true, true, false, 31) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "allergies", [], "any", false, false, false, 31)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "allergies", [], "any", false, false, false, 31), "html", null, true)) : ("Non renseigné"));
            yield "</p>
                                        <p class=\"card-text\"><strong>Antécédents médicaux:</strong> ";
            // line 32
            yield (((CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "antecedentsMedecaux", [], "any", true, true, false, 32) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "antecedentsMedecaux", [], "any", false, false, false, 32)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "antecedentsMedecaux", [], "any", false, false, false, 32), "html", null, true)) : ("Non renseigné"));
            yield "</p>
                                        <p class=\"card-text\"><strong>Traitements actuels:</strong> ";
            // line 33
            yield (((CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "traitementsActuels", [], "any", true, true, false, 33) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "traitementsActuels", [], "any", false, false, false, 33)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "traitementsActuels", [], "any", false, false, false, 33), "html", null, true)) : ("Non renseigné"));
            yield "</p>
                                        <p class=\"card-text\"><strong>Notes:</strong> ";
            // line 34
            yield (((CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "notes", [], "any", true, true, false, 34) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "notes", [], "any", false, false, false, 34)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "notes", [], "any", false, false, false, 34), "html", null, true)) : ("Non renseigné"));
            yield "</p>
                                    </div>
                                    <!-- Formulaire d'envoi de message -->
                                    <form action=\"";
            // line 37
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("add_rapport", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "id", [], "any", false, false, false, 37)]), "html", null, true);
            yield "\" method=\"dossierMedicale\">
                                        <button type=\"submit\" class=\"btn btn-primary\">Add rapport</button>
                                    </form>

                                    <div class=\"btn-group\" role=\"group\" aria-label=\"Actions\">
                                       

                                    </div>
                                </div>
                            </div>
                            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['recl'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 48
        yield "                            <!-- Fin du tableau des dossierMedicale filtrées -->

                            <!-- Pagination -->
                            <div class=\"pagination\">
                                ";
        // line 52
        $context["currentPage"] = CoreExtension::getAttribute($this->env, $this->source, (isset($context["DossierMedicale"]) || array_key_exists("DossierMedicale", $context) ? $context["DossierMedicale"] : (function () { throw new RuntimeError('Variable "DossierMedicale" does not exist.', 52, $this->source); })()), "currentPageNumber", [], "any", false, false, false, 52);
        // line 53
        yield "                                ";
        $context["previous"] = ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 53, $this->source); })()) > 1)) ? (((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 53, $this->source); })()) - 1)) : (false));
        // line 54
        yield "                                ";
        $context["next"] = ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 54, $this->source); })()) < CoreExtension::getAttribute($this->env, $this->source, (isset($context["DossierMedicale"]) || array_key_exists("DossierMedicale", $context) ? $context["DossierMedicale"] : (function () { throw new RuntimeError('Variable "DossierMedicale" does not exist.', 54, $this->source); })()), "pageCount", [], "any", false, false, false, 54))) ? (((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 54, $this->source); })()) + 1)) : (false));
        // line 55
        yield "                                <ul class=\"pagination\">
                                    ";
        // line 56
        if ((isset($context["previous"]) || array_key_exists("previous", $context) ? $context["previous"] : (function () { throw new RuntimeError('Variable "previous" does not exist.', 56, $this->source); })())) {
            // line 57
            yield "                                        <li class=\"page-item\">
                                            <a class=\"page-link\" href=\"";
            // line 58
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("afficher_dossierMedicaleAdmin");
            yield "?page=";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["previous"]) || array_key_exists("previous", $context) ? $context["previous"] : (function () { throw new RuntimeError('Variable "previous" does not exist.', 58, $this->source); })()), "html", null, true);
            yield "\">Précédent</a>
                                        </li>
                                    ";
        }
        // line 61
        yield "                                    <li class=\"page-item active\">
                                        <span class=\"page-link\">";
        // line 62
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 62, $this->source); })()), "html", null, true);
        yield "</span>
                                    </li>
                                    ";
        // line 64
        if ((isset($context["next"]) || array_key_exists("next", $context) ? $context["next"] : (function () { throw new RuntimeError('Variable "next" does not exist.', 64, $this->source); })())) {
            // line 65
            yield "                                        <li class=\"page-item\">
                                            <a class=\"page-link\" href=\"";
            // line 66
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("afficher_dossierMedicaleAdmin");
            yield "?page=";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["next"]) || array_key_exists("next", $context) ? $context["next"] : (function () { throw new RuntimeError('Variable "next" does not exist.', 66, $this->source); })()), "html", null, true);
            yield "\">Suivant</a>
                                        </li>
                                    ";
        }
        // line 69
        yield "                                </ul>
                            </div>
                            <!-- Fin de la pagination -->
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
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
        return "dossierMedicale/listB.html.twig";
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
        return array (  211 => 69,  203 => 66,  200 => 65,  198 => 64,  193 => 62,  190 => 61,  182 => 58,  179 => 57,  177 => 56,  174 => 55,  171 => 54,  168 => 53,  166 => 52,  160 => 48,  143 => 37,  137 => 34,  133 => 33,  129 => 32,  125 => 31,  120 => 29,  116 => 28,  112 => 27,  108 => 25,  104 => 24,  94 => 17,  88 => 14,  76 => 4,  63 => 3,  40 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'admin.html.twig' %}

{% block  body%}
<div class=\"content-page\">
    <div class=\"content\">
        <div class=\"container-fluid\">
            <div class=\"row\">
                <div class=\"col-12\">
                    <div class=\"card\">
                        <div class=\"card-body\">
                            <h5 class=\"card-title\">Liste des dossierMedicale</h5>

                            <!-- Formulaire de recherche -->
                            <form action=\"{{ path('afficher_dossierMedicale') }}\" method=\"GET\">
                                <div class=\"form-group\">
                                    <label for=\"search\">Rechercher par groupeSanguin, type ou  :</label>
                                    <input type=\"text\" class=\"form-control\" id=\"search\" name=\"search\" value=\"{{ app.request.query.get('search') }}\">
                                </div>
                                <button type=\"submit\" class=\"btn btn-primary\">Rechercher</button>
                            </form>
                            <!-- Fin du formulaire de recherche -->

                            <!-- Tableau des dossierMedicale filtrées -->
                            {% for recl in DossierMedicale %}
                            <div class=\"card mb-3\">
                                <div class=\"card-body\">
                                    <h5 class=\"card-subtitle mb-2 text-muted\">Nom: {{ recl.groupeSanguin }}</h5>
                                    <h7 class=\"card-subtitle mb-2 text-muted\">Créé le: {{ recl.datecreation|date('d-m-Y') }}</h7>
                                    <img src=\"{{ asset('uploads/images/' ~ recl.image) }}\" style=\"width:80px; height:80px;\" />
                                    <div class=\"mt-3\">
                                        <p class=\"card-text\"><strong>Allergies:</strong> {{ recl.allergies ?? 'Non renseigné' }}</p>
                                        <p class=\"card-text\"><strong>Antécédents médicaux:</strong> {{ recl.antecedentsMedecaux ?? 'Non renseigné' }}</p>
                                        <p class=\"card-text\"><strong>Traitements actuels:</strong> {{ recl.traitementsActuels ?? 'Non renseigné' }}</p>
                                        <p class=\"card-text\"><strong>Notes:</strong> {{ recl.notes ?? 'Non renseigné' }}</p>
                                    </div>
                                    <!-- Formulaire d'envoi de message -->
                                    <form action=\"{{ path('add_rapport', {'id': recl.id}) }}\" method=\"dossierMedicale\">
                                        <button type=\"submit\" class=\"btn btn-primary\">Add rapport</button>
                                    </form>

                                    <div class=\"btn-group\" role=\"group\" aria-label=\"Actions\">
                                       

                                    </div>
                                </div>
                            </div>
                            {% endfor %}
                            <!-- Fin du tableau des dossierMedicale filtrées -->

                            <!-- Pagination -->
                            <div class=\"pagination\">
                                {% set currentPage = DossierMedicale.currentPageNumber %}
                                {% set previous = currentPage > 1 ? currentPage - 1 : false %}
                                {% set next = currentPage < DossierMedicale.pageCount ? currentPage + 1 : false %}
                                <ul class=\"pagination\">
                                    {% if previous %}
                                        <li class=\"page-item\">
                                            <a class=\"page-link\" href=\"{{ path('afficher_dossierMedicaleAdmin') }}?page={{ previous }}\">Précédent</a>
                                        </li>
                                    {% endif %}
                                    <li class=\"page-item active\">
                                        <span class=\"page-link\">{{ currentPage }}</span>
                                    </li>
                                    {% if next %}
                                        <li class=\"page-item\">
                                            <a class=\"page-link\" href=\"{{ path('afficher_dossierMedicaleAdmin') }}?page={{ next }}\">Suivant</a>
                                        </li>
                                    {% endif %}
                                </ul>
                            </div>
                            <!-- Fin de la pagination -->
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
{% endblock %}", "dossierMedicale/listB.html.twig", "C:\\Users\\Dhia\\Downloads\\InnovaHealth-int\\InnovaHealth-int\\templates\\dossierMedicale\\listB.html.twig");
    }
}
