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

/* reclamation/index.html.twig */
class __TwigTemplate_13df396f4b2740145da659957897d52d extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "reclamation/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "reclamation/index.html.twig"));

        $this->parent = $this->loadTemplate("admin.html.twig", "reclamation/index.html.twig", 1);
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
<hr>
                            <!-- Tableau des réclamations filtrées -->
                            ";
        // line 24
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["Reclamation"]) || array_key_exists("Reclamation", $context) ? $context["Reclamation"] : (function () { throw new RuntimeError('Variable "Reclamation" does not exist.', 24, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["recl"]) {
            // line 25
            yield "                            <div class=\"card mb-3\">
                            <div class=\"card-header\">
                                <img src=\"";
            // line 27
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("uploads/" . CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "image", [], "any", false, false, false, 27))), "html", null, true);
            yield "\" style=\"width:100%; height:150px;\" />
                            </div>
                                <div class=\"card-body\">

                                    <h5 class=\"card-title\">Nom: ";
            // line 31
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "name", [], "any", false, false, false, 31), "html", null, true);
            yield "</h5>
                                    <h6 class=\"card-subtitle mb-2 text-muted\">
                                    
                                            ";
            // line 34
            if (CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "dateResolution", [], "any", false, false, false, 34)) {
                // line 35
                yield "<span class=\"bg bg-success p-1\"  style=\"border-radius: 30px;\" >                                           Traité le  ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "dateResolution", [], "any", false, false, false, 35), "d-m-Y "), "html", null, true);
                yield "
</span>
                                            ";
            } else {
                // line 38
                yield "                                            <span class=\"bg bg-warning p-1\" style=\"border-radius: 30px;\">en attente de traitement</span>
                                            ";
            }
            // line 40
            yield "                                    
                                    </h6>

                                    
                                    <p class=\"card-text\">Type: ";
            // line 44
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "type", [], "any", false, false, false, 44), "html", null, true);
            yield "</p>
                                    <p class=\"card-text\">Commentaire: ";
            // line 45
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "commentaire", [], "any", false, false, false, 45), "html", null, true);
            yield "</p>
                                    <div class=\"btn-group\" role=\"group\" aria-label=\"Actions\">
                                        <a class=\"btn cur-p btn-danger\" href=\"";
            // line 47
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("delete_abadmin", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "id", [], "any", false, false, false, 47)]), "html", null, true);
            yield "\">Supprimer</a>
                                
                                
                                        ";
            // line 50
            if (CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "dateResolution", [], "any", false, false, false, 50)) {
                // line 51
                yield "
                                            ";
            } else {
                // line 53
                yield "                                            <a class=\"btn cur-p btn-primary\" href=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("add_Reponse", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "id", [], "any", false, false, false, 53)]), "html", null, true);
                yield "\">Repondre</a>
                                            ";
            }
            // line 55
            yield "                                

                                    </div>
                                </div>
                                <div class=\"card-footer\">
                                    <h7 class=\"card-subtitle mb-2 text-muted\"> ";
            // line 60
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "dateResolution", [], "any", false, false, false, 60), "d-m-Y h:i"), "html", null, true);
            yield "</h7>
                                </div>
                            </div>
                            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['recl'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 64
        yield "                            <!-- Fin du tableau des réclamations filtrées -->

                            <!-- Pagination -->
                            <div class=\"pagination\">
                                ";
        // line 68
        $context["currentPage"] = CoreExtension::getAttribute($this->env, $this->source, (isset($context["Reclamation"]) || array_key_exists("Reclamation", $context) ? $context["Reclamation"] : (function () { throw new RuntimeError('Variable "Reclamation" does not exist.', 68, $this->source); })()), "currentPageNumber", [], "any", false, false, false, 68);
        // line 69
        yield "                                ";
        $context["previous"] = ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 69, $this->source); })()) > 1)) ? (((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 69, $this->source); })()) - 1)) : (false));
        // line 70
        yield "                                ";
        $context["next"] = ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 70, $this->source); })()) < CoreExtension::getAttribute($this->env, $this->source, (isset($context["Reclamation"]) || array_key_exists("Reclamation", $context) ? $context["Reclamation"] : (function () { throw new RuntimeError('Variable "Reclamation" does not exist.', 70, $this->source); })()), "pageCount", [], "any", false, false, false, 70))) ? (((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 70, $this->source); })()) + 1)) : (false));
        // line 71
        yield "                                <ul class=\"pagination\">
                                    ";
        // line 72
        if ((isset($context["previous"]) || array_key_exists("previous", $context) ? $context["previous"] : (function () { throw new RuntimeError('Variable "previous" does not exist.', 72, $this->source); })())) {
            // line 73
            yield "                                        <li class=\"page-item\">
                                            <a class=\"page-link\" href=\"";
            // line 74
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("afficher_reclamation");
            yield "?page=";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["previous"]) || array_key_exists("previous", $context) ? $context["previous"] : (function () { throw new RuntimeError('Variable "previous" does not exist.', 74, $this->source); })()), "html", null, true);
            yield "\">Précédent</a>
                                        </li>
                                    ";
        }
        // line 77
        yield "                                    <li class=\"page-item active\">
                                        <span class=\"page-link\">";
        // line 78
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 78, $this->source); })()), "html", null, true);
        yield "</span>
                                    </li>
                                    ";
        // line 80
        if ((isset($context["next"]) || array_key_exists("next", $context) ? $context["next"] : (function () { throw new RuntimeError('Variable "next" does not exist.', 80, $this->source); })())) {
            // line 81
            yield "                                        <li class=\"page-item\">
                                            <a class=\"page-link\" href=\"";
            // line 82
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("afficher_reclamation");
            yield "?page=";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["next"]) || array_key_exists("next", $context) ? $context["next"] : (function () { throw new RuntimeError('Variable "next" does not exist.', 82, $this->source); })()), "html", null, true);
            yield "\">Suivant</a>
                                        </li>
                                    ";
        }
        // line 85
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
        return "reclamation/index.html.twig";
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
        return array (  239 => 85,  231 => 82,  228 => 81,  226 => 80,  221 => 78,  218 => 77,  210 => 74,  207 => 73,  205 => 72,  202 => 71,  199 => 70,  196 => 69,  194 => 68,  188 => 64,  178 => 60,  171 => 55,  165 => 53,  161 => 51,  159 => 50,  153 => 47,  148 => 45,  144 => 44,  138 => 40,  134 => 38,  127 => 35,  125 => 34,  119 => 31,  112 => 27,  108 => 25,  104 => 24,  94 => 17,  88 => 14,  76 => 4,  63 => 3,  40 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'admin.html.twig' %}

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
<hr>
                            <!-- Tableau des réclamations filtrées -->
                            {% for recl in Reclamation %}
                            <div class=\"card mb-3\">
                            <div class=\"card-header\">
                                <img src=\"{{ asset('uploads/' ~ recl.image) }}\" style=\"width:100%; height:150px;\" />
                            </div>
                                <div class=\"card-body\">

                                    <h5 class=\"card-title\">Nom: {{ recl.name }}</h5>
                                    <h6 class=\"card-subtitle mb-2 text-muted\">
                                    
                                            {% if recl.dateResolution %}
<span class=\"bg bg-success p-1\"  style=\"border-radius: 30px;\" >                                           Traité le  {{ recl.dateResolution|date('d-m-Y ') }}
</span>
                                            {% else %}
                                            <span class=\"bg bg-warning p-1\" style=\"border-radius: 30px;\">en attente de traitement</span>
                                            {% endif %}
                                    
                                    </h6>

                                    
                                    <p class=\"card-text\">Type: {{ recl.type }}</p>
                                    <p class=\"card-text\">Commentaire: {{ recl.commentaire }}</p>
                                    <div class=\"btn-group\" role=\"group\" aria-label=\"Actions\">
                                        <a class=\"btn cur-p btn-danger\" href=\"{{ path('delete_abadmin', {'id': recl.id}) }}\">Supprimer</a>
                                
                                
                                        {% if recl.dateResolution %}

                                            {% else %}
                                            <a class=\"btn cur-p btn-primary\" href=\"{{ path('add_Reponse', {'id': recl.id}) }}\">Repondre</a>
                                            {% endif %}
                                

                                    </div>
                                </div>
                                <div class=\"card-footer\">
                                    <h7 class=\"card-subtitle mb-2 text-muted\"> {{ recl.dateResolution|date('d-m-Y h:i') }}</h7>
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
", "reclamation/index.html.twig", "C:\\Users\\Dhia\\Downloads\\InnovaHealth-int\\InnovaHealth-int\\templates\\reclamation\\index.html.twig");
    }
}
