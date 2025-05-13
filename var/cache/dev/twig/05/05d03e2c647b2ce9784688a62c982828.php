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

/* reclamation/indexFront.html.twig */
class __TwigTemplate_ad78d45043069d71f8423d3a02af83a7 extends Template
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
        return "base1.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "reclamation/indexFront.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "reclamation/indexFront.html.twig"));

        $this->parent = $this->loadTemplate("base1.html.twig", "reclamation/indexFront.html.twig", 1);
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
                            <h5 class=\"card-title\">Liste des réclamations</h5>

                            <!-- Formulaire de recherche -->
                            <form action=\"";
        // line 14
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("afficher_reclamation");
        yield "\" method=\"GET\">
                                <div class=\"form-group\">
                                    <label for=\"search\">Rechercher par nom, type ou commentaire :</label>
                                    <input type=\"text\" class=\"form-control\" id=\"search\" name=\"search\" value=\"";
        // line 17
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 17, $this->source); })()), "request", [], "any", false, false, false, 17), "query", [], "any", false, false, false, 17), "get", ["search"], "method", false, false, false, 17), "html", null, true);
        yield "\">
                                </div>
                                <button type=\"submit\" class=\"btn btn-primary\">Rechercher</button>
                            </form>
                            <!-- Fin du formulaire de recherche -->

                            <!-- Tableau des réclamations filtrées -->
                            ";
        // line 24
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["Reclamation"]) || array_key_exists("Reclamation", $context) ? $context["Reclamation"] : (function () { throw new RuntimeError('Variable "Reclamation" does not exist.', 24, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["recl"]) {
            // line 25
            yield "                            <div class=\"card mb-3\">
                                <div class=\"card-body\">
                                    <h5 class=\"card-title\">Nom: ";
            // line 27
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "name", [], "any", false, false, false, 27), "html", null, true);
            yield "</h5>
                                    <h6 class=\"card-subtitle mb-2 text-muted\">dateSoumission: ";
            // line 28
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "dateSoumission", [], "any", false, false, false, 28), "d-m-Y"), "html", null, true);
            yield "</h6>
                                    <h7 class=\"card-subtitle mb-2 text-muted\">
                                    
                                    
                                      ";
            // line 32
            if (CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "dateResolution", [], "any", false, false, false, 32)) {
                // line 33
                yield "<span class=\"bg bg-success p-1\"  style=\"border-radius: 30px;\" >                                           Traité le  ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "dateResolution", [], "any", false, false, false, 33), "d-m-Y "), "html", null, true);
                yield "
</span>
                                            ";
            } else {
                // line 36
                yield "                                            <span class=\"bg bg-warning p-1\" style=\"border-radius: 30px;\">en attente de reponse par l'admin</span>
                                            ";
            }
            // line 38
            yield "                                    
                                    </h7>

                                    <p class=\"card-text\">Type: ";
            // line 41
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "type", [], "any", false, false, false, 41), "html", null, true);
            yield "</p>
                                    <p class=\"card-text\">Commentaire: ";
            // line 42
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "commentaire", [], "any", false, false, false, 42), "html", null, true);
            yield "</p>
                                    <img src=\"";
            // line 43
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("uploads/" . CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "image", [], "any", false, false, false, 43))), "html", null, true);
            yield "\" style=\"width:80px; height:80px;\" />
                                    <div class=\"btn-group\" role=\"group\" aria-label=\"Actions\">

                                        <a class=\"btn cur-p btn-danger\" href=\"";
            // line 46
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("delete_ab", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "id", [], "any", false, false, false, 46)]), "html", null, true);
            yield "\">Supprimer</a>

                                        ";
            // line 48
            if (CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "dateResolution", [], "any", false, false, false, 48)) {
                // line 49
                yield "
                                            ";
            } else {
                // line 51
                yield "                                             <a class=\"btn cur-p btn-success\" href=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("update_ab", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "id", [], "any", false, false, false, 51)]), "html", null, true);
                yield "\">Mettre à jour</a>
                               </span>
                                             ";
            }
            // line 53
            yield "     </div>
                                </div>
                            </div>
                            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['recl'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 57
        yield "                            <!-- Fin du tableau des réclamations filtrées -->

                            <!-- Pagination -->
                            <div class=\"pagination\">
                                ";
        // line 61
        $context["currentPage"] = CoreExtension::getAttribute($this->env, $this->source, (isset($context["Reclamation"]) || array_key_exists("Reclamation", $context) ? $context["Reclamation"] : (function () { throw new RuntimeError('Variable "Reclamation" does not exist.', 61, $this->source); })()), "currentPageNumber", [], "any", false, false, false, 61);
        // line 62
        yield "                                ";
        $context["previous"] = ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 62, $this->source); })()) > 1)) ? (((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 62, $this->source); })()) - 1)) : (false));
        // line 63
        yield "                                ";
        $context["next"] = ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 63, $this->source); })()) < CoreExtension::getAttribute($this->env, $this->source, (isset($context["Reclamation"]) || array_key_exists("Reclamation", $context) ? $context["Reclamation"] : (function () { throw new RuntimeError('Variable "Reclamation" does not exist.', 63, $this->source); })()), "pageCount", [], "any", false, false, false, 63))) ? (((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 63, $this->source); })()) + 1)) : (false));
        // line 64
        yield "                                <ul class=\"pagination\">
                                    ";
        // line 65
        if ((isset($context["previous"]) || array_key_exists("previous", $context) ? $context["previous"] : (function () { throw new RuntimeError('Variable "previous" does not exist.', 65, $this->source); })())) {
            // line 66
            yield "                                        <li class=\"page-item\">
                                            <a class=\"page-link\" href=\"";
            // line 67
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("afficher_reclamation");
            yield "?page=";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["previous"]) || array_key_exists("previous", $context) ? $context["previous"] : (function () { throw new RuntimeError('Variable "previous" does not exist.', 67, $this->source); })()), "html", null, true);
            yield "\">Précédent</a>
                                        </li>
                                    ";
        }
        // line 70
        yield "                                    <li class=\"page-item active\">
                                        <span class=\"page-link\">";
        // line 71
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 71, $this->source); })()), "html", null, true);
        yield "</span>
                                    </li>
                                    ";
        // line 73
        if ((isset($context["next"]) || array_key_exists("next", $context) ? $context["next"] : (function () { throw new RuntimeError('Variable "next" does not exist.', 73, $this->source); })())) {
            // line 74
            yield "                                        <li class=\"page-item\">
                                            <a class=\"page-link\" href=\"";
            // line 75
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("afficher_reclamation");
            yield "?page=";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["next"]) || array_key_exists("next", $context) ? $context["next"] : (function () { throw new RuntimeError('Variable "next" does not exist.', 75, $this->source); })()), "html", null, true);
            yield "\">Suivant</a>
                                        </li>
                                    ";
        }
        // line 78
        yield "                                </ul>
                            </div>
                            <!-- Fin de la pagination -->
                            <!-- Ajoutez ce lien à la suite de votre contenu -->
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
        return "reclamation/indexFront.html.twig";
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
        return array (  233 => 78,  225 => 75,  222 => 74,  220 => 73,  215 => 71,  212 => 70,  204 => 67,  201 => 66,  199 => 65,  196 => 64,  193 => 63,  190 => 62,  188 => 61,  182 => 57,  173 => 53,  166 => 51,  162 => 49,  160 => 48,  155 => 46,  149 => 43,  145 => 42,  141 => 41,  136 => 38,  132 => 36,  125 => 33,  123 => 32,  116 => 28,  112 => 27,  108 => 25,  104 => 24,  94 => 17,  88 => 14,  76 => 4,  63 => 3,  40 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base1.html.twig' %}

{% block body %}
<div class=\"content-page\">
    <div class=\"content\">
        <div class=\"container-fluid\">
            <div class=\"row\">
                <div class=\"col-12\">
                    <div class=\"card\">
                        <div class=\"card-body\">
                            <h5 class=\"card-title\">Liste des réclamations</h5>

                            <!-- Formulaire de recherche -->
                            <form action=\"{{ path('afficher_reclamation') }}\" method=\"GET\">
                                <div class=\"form-group\">
                                    <label for=\"search\">Rechercher par nom, type ou commentaire :</label>
                                    <input type=\"text\" class=\"form-control\" id=\"search\" name=\"search\" value=\"{{ app.request.query.get('search') }}\">
                                </div>
                                <button type=\"submit\" class=\"btn btn-primary\">Rechercher</button>
                            </form>
                            <!-- Fin du formulaire de recherche -->

                            <!-- Tableau des réclamations filtrées -->
                            {% for recl in Reclamation %}
                            <div class=\"card mb-3\">
                                <div class=\"card-body\">
                                    <h5 class=\"card-title\">Nom: {{ recl.name }}</h5>
                                    <h6 class=\"card-subtitle mb-2 text-muted\">dateSoumission: {{ recl.dateSoumission|date('d-m-Y') }}</h6>
                                    <h7 class=\"card-subtitle mb-2 text-muted\">
                                    
                                    
                                      {% if recl.dateResolution %}
<span class=\"bg bg-success p-1\"  style=\"border-radius: 30px;\" >                                           Traité le  {{ recl.dateResolution|date('d-m-Y ') }}
</span>
                                            {% else %}
                                            <span class=\"bg bg-warning p-1\" style=\"border-radius: 30px;\">en attente de reponse par l'admin</span>
                                            {% endif %}
                                    
                                    </h7>

                                    <p class=\"card-text\">Type: {{ recl.type }}</p>
                                    <p class=\"card-text\">Commentaire: {{ recl.commentaire }}</p>
                                    <img src=\"{{ asset('uploads/' ~ recl.image) }}\" style=\"width:80px; height:80px;\" />
                                    <div class=\"btn-group\" role=\"group\" aria-label=\"Actions\">

                                        <a class=\"btn cur-p btn-danger\" href=\"{{ path('delete_ab', {'id': recl.id}) }}\">Supprimer</a>

                                        {% if recl.dateResolution %}

                                            {% else %}
                                             <a class=\"btn cur-p btn-success\" href=\"{{ path('update_ab', {'id': recl.id}) }}\">Mettre à jour</a>
                               </span>
                                             {% endif %}     </div>
                                </div>
                            </div>
                            {% endfor %}
                            <!-- Fin du tableau des réclamations filtrées -->

                            <!-- Pagination -->
                            <div class=\"pagination\">
                                {% set currentPage = Reclamation.currentPageNumber %}
                                {% set previous = currentPage > 1 ? currentPage - 1 : false %}
                                {% set next = currentPage < Reclamation.pageCount ? currentPage + 1 : false %}
                                <ul class=\"pagination\">
                                    {% if previous %}
                                        <li class=\"page-item\">
                                            <a class=\"page-link\" href=\"{{ path('afficher_reclamation') }}?page={{ previous }}\">Précédent</a>
                                        </li>
                                    {% endif %}
                                    <li class=\"page-item active\">
                                        <span class=\"page-link\">{{ currentPage }}</span>
                                    </li>
                                    {% if next %}
                                        <li class=\"page-item\">
                                            <a class=\"page-link\" href=\"{{ path('afficher_reclamation') }}?page={{ next }}\">Suivant</a>
                                        </li>
                                    {% endif %}
                                </ul>
                            </div>
                            <!-- Fin de la pagination -->
                            <!-- Ajoutez ce lien à la suite de votre contenu -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
{% endblock %}
", "reclamation/indexFront.html.twig", "C:\\Users\\Dhia\\Downloads\\InnovaHealth-int\\InnovaHealth-int\\templates\\reclamation\\indexFront.html.twig");
    }
}
