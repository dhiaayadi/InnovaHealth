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

/* Statistics/statistics.html.twig */
class __TwigTemplate_43c199ea31a9a0c08fcb0f1c5b4ab4a8 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "Statistics/statistics.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "Statistics/statistics.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "Statistics/statistics.html.twig", 1);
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

        yield "📊 Statistiques des Formations";
        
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
        yield "    <!-- Inclusion de Bootstrap CSS -->
    <link href=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css\" rel=\"stylesheet\">
    <!-- Inclusion de Chart.js -->
    <script src=\"https://cdn.jsdelivr.net/npm/chart.js\"></script>
    <!-- Inclusion de Animate.css pour les animations -->
    <link rel=\"stylesheet\" href=\"https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css\">

    <div class=\"container mt-5\">
        <h1 class=\"text-center mb-4 animate__animated animate__fadeInDown\">📊 Statistiques des Formations</h1>

        <!-- Section : Nombre de formations par mois -->
        <div class=\"card shadow mb-4 animate__animated animate__fadeInLeft\">
            <div class=\"card-header bg-primary text-white\">
                <h3 class=\"card-title\">📅 Nombre de formations par mois</h3>
            </div>
            <div class=\"card-body\">
                <table class=\"table table-hover\">
                    <thead>
                        <tr>
                            <th>Mois</th>
                            <th>Nombre de formations</th>
                        </tr>
                    </thead>
                    <tbody>
                        ";
        // line 30
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["formationsParMois"]) || array_key_exists("formationsParMois", $context) ? $context["formationsParMois"] : (function () { throw new RuntimeError('Variable "formationsParMois" does not exist.', 30, $this->source); })()));
        foreach ($context['_seq'] as $context["mois"] => $context["total"]) {
            // line 31
            yield "                            <tr>
                                <td>";
            // line 32
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["mois"], "html", null, true);
            yield "</td>
                                <td>";
            // line 33
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["total"], "html", null, true);
            yield "</td>
                            </tr>
                        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['mois'], $context['total'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 36
        yield "                    </tbody>
                </table>
                <canvas id=\"formationsChart\"></canvas>
            </div>
        </div>

        <!-- Section : Durée moyenne des formations -->
        <div class=\"card shadow mb-4 animate__animated animate__fadeInRight\">
            <div class=\"card-header bg-success text-white\">
                <h3 class=\"card-title\">⏳ Durée moyenne des formations</h3>
            </div>
            <div class=\"card-body\">
                <p class=\"lead\">";
        // line 48
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber((isset($context["dureeMoyenne"]) || array_key_exists("dureeMoyenne", $context) ? $context["dureeMoyenne"] : (function () { throw new RuntimeError('Variable "dureeMoyenne" does not exist.', 48, $this->source); })()), 2), "html", null, true);
        yield " jours</p>
            </div>
        </div>

        <!-- Section : Répartition des formations par catégorie -->
        <div class=\"card shadow mb-4 animate__animated animate__fadeInLeft\">
            <div class=\"card-header bg-info text-white\">
                <h3 class=\"card-title\">🏷️ Répartition des formations par catégorie</h3>
            </div>
            <div class=\"card-body\">
                <table class=\"table table-hover\">
                    <thead>
                        <tr>
                            <th>Catégorie</th>
                            <th>Nombre de formations</th>
                        </tr>
                    </thead>
                    <tbody>
                        ";
        // line 66
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["repartitionParCategorie"]) || array_key_exists("repartitionParCategorie", $context) ? $context["repartitionParCategorie"] : (function () { throw new RuntimeError('Variable "repartitionParCategorie" does not exist.', 66, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["categorie"]) {
            // line 67
            yield "                            <tr>
                                <td>";
            // line 68
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["categorie"], "categorie", [], "any", false, false, false, 68), "html", null, true);
            yield "</td>
                                <td>";
            // line 69
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["categorie"], "total", [], "any", false, false, false, 69), "html", null, true);
            yield "</td>
                            </tr>
                        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['categorie'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 72
        yield "                    </tbody>
                </table>
                <!-- Ajustement de la taille du canvas -->
                <canvas id=\"categoriesChart\" width=\"400\" height=\"200\"></canvas>
            </div>
        </div>

        <!-- Section : Nombre de participants par formation -->
        <div class=\"card shadow mb-4 animate__animated animate__fadeInRight\">
            <div class=\"card-header bg-warning text-dark\">
                <h3 class=\"card-title\">👥 Nombre de participants par formation</h3>
            </div>
         

            <table class=\"table table-hover\">
    <thead>
        <tr>
            <th>Formation</th>
            <th>Nombre de participants</th>
        </tr>
    </thead>
    <tbody>
        ";
        // line 94
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["participantsParFormation"]) || array_key_exists("participantsParFormation", $context) ? $context["participantsParFormation"] : (function () { throw new RuntimeError('Variable "participantsParFormation" does not exist.', 94, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["formation"]) {
            // line 95
            yield "            <tr>
                <td>";
            // line 96
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["formation"], "formation", [], "any", false, false, false, 96), "html", null, true);
            yield "</td>
                <td>";
            // line 97
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["formation"], "totalParticipants", [], "any", false, false, false, 97), "html", null, true);
            yield "</td>
            </tr>
        ";
            $context['_iterated'] = true;
        }
        // line 99
        if (!$context['_iterated']) {
            // line 100
            yield "            <tr>
                <td colspan=\"2\" class=\"text-center\">Aucun participant trouvé.</td>
            </tr>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['formation'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 104
        yield "    </tbody>
</table>
                <canvas id=\"participantsChart\"></canvas>
            </div>
        </div>

        <!-- Section : Prix moyen des formations -->
        <div class=\"card shadow mb-4 animate__animated animate__fadeInLeft\">
            <div class=\"card-header bg-danger text-white\">
                <h3 class=\"card-title\">💶 Prix moyen des formations</h3>
            </div>
            <div class=\"card-body\">
                <p class=\"lead\">";
        // line 116
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber((isset($context["prixMoyen"]) || array_key_exists("prixMoyen", $context) ? $context["prixMoyen"] : (function () { throw new RuntimeError('Variable "prixMoyen" does not exist.', 116, $this->source); })()), 2), "html", null, true);
        yield " €</p>
            </div>
        </div>
    </div>

    <!-- Scripts pour les graphiques -->
    <script>
        // Graphique des formations par mois
        var ctx1 = document.getElementById('formationsChart').getContext('2d');
        new Chart(ctx1, {
            type: 'bar',
            data: {
                labels: [";
        // line 128
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["formationsParMois"]) || array_key_exists("formationsParMois", $context) ? $context["formationsParMois"] : (function () { throw new RuntimeError('Variable "formationsParMois" does not exist.', 128, $this->source); })()));
        foreach ($context['_seq'] as $context["mois"] => $context["total"]) {
            yield " \"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["mois"], "html", null, true);
            yield "\", ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['mois'], $context['total'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        yield "],
                datasets: [{
                    label: 'Formations par Mois',
                    data: [";
        // line 131
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["formationsParMois"]) || array_key_exists("formationsParMois", $context) ? $context["formationsParMois"] : (function () { throw new RuntimeError('Variable "formationsParMois" does not exist.', 131, $this->source); })()));
        foreach ($context['_seq'] as $context["mois"] => $context["total"]) {
            yield " ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["total"], "html", null, true);
            yield ", ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['mois'], $context['total'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        yield "],
                    backgroundColor: 'rgba(54, 162, 235, 0.5)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                },
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    }
                }
            }
        });

        // Graphique des formations par catégorie
        var ctx2 = document.getElementById('categoriesChart').getContext('2d');
        new Chart(ctx2, {
            type: 'pie',
            data: {
                labels: [";
        // line 157
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["repartitionParCategorie"]) || array_key_exists("repartitionParCategorie", $context) ? $context["repartitionParCategorie"] : (function () { throw new RuntimeError('Variable "repartitionParCategorie" does not exist.', 157, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["categorie"]) {
            yield " \"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["categorie"], "categorie", [], "any", false, false, false, 157), "html", null, true);
            yield "\", ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['categorie'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        yield "],
                datasets: [{
                    label: 'Répartition des Formations par Catégorie',
                    data: [";
        // line 160
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["repartitionParCategorie"]) || array_key_exists("repartitionParCategorie", $context) ? $context["repartitionParCategorie"] : (function () { throw new RuntimeError('Variable "repartitionParCategorie" does not exist.', 160, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["categorie"]) {
            yield " ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["categorie"], "total", [], "any", false, false, false, 160), "html", null, true);
            yield ", ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['categorie'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        yield "],
                    backgroundColor: ['#4c84ff', '#80e1c1', '#8061ef', '#4bc0c0'],
                }]
            },
            options: {
                plugins: {
                    legend: {
                        display: true,
                        position: 'bottom'
                    }
                },
                responsive: false, // Désactive la réactivité pour respecter la taille définie
                maintainAspectRatio: false // Désactive le maintien du ratio d'aspect
            }
        });

        // Graphique des participants par formation
var ctx3 = document.getElementById('participantsChart').getContext('2d');
new Chart(ctx3, {
    type: 'bar',
    data: {
        labels: [";
        // line 181
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["participantsParFormation"]) || array_key_exists("participantsParFormation", $context) ? $context["participantsParFormation"] : (function () { throw new RuntimeError('Variable "participantsParFormation" does not exist.', 181, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["formation"]) {
            yield " \"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["formation"], "formation", [], "any", false, false, false, 181), "html", null, true);
            yield "\", ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['formation'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        yield "],
        datasets: [{
            label: 'Participants par Formation',
            data: [";
        // line 184
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["participantsParFormation"]) || array_key_exists("participantsParFormation", $context) ? $context["participantsParFormation"] : (function () { throw new RuntimeError('Variable "participantsParFormation" does not exist.', 184, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["formation"]) {
            yield " ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["formation"], "totalParticipants", [], "any", false, false, false, 184), "html", null, true);
            yield ", ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['formation'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        yield "],
            backgroundColor: 'rgba(75, 192, 192, 0.5)',
            borderColor: 'rgba(75, 192, 192, 1)',
            borderWidth: 1
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true
            }
        },
        plugins: {
            legend: {
                display: true,
                position: 'top'
            }
        }
    }
});
    </script>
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
        return "Statistics/statistics.html.twig";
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
        return array (  400 => 184,  385 => 181,  352 => 160,  337 => 157,  299 => 131,  284 => 128,  269 => 116,  255 => 104,  246 => 100,  244 => 99,  237 => 97,  233 => 96,  230 => 95,  225 => 94,  201 => 72,  192 => 69,  188 => 68,  185 => 67,  181 => 66,  160 => 48,  146 => 36,  137 => 33,  133 => 32,  130 => 31,  126 => 30,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}📊 Statistiques des Formations{% endblock %}

{% block body %}
    <!-- Inclusion de Bootstrap CSS -->
    <link href=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css\" rel=\"stylesheet\">
    <!-- Inclusion de Chart.js -->
    <script src=\"https://cdn.jsdelivr.net/npm/chart.js\"></script>
    <!-- Inclusion de Animate.css pour les animations -->
    <link rel=\"stylesheet\" href=\"https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css\">

    <div class=\"container mt-5\">
        <h1 class=\"text-center mb-4 animate__animated animate__fadeInDown\">📊 Statistiques des Formations</h1>

        <!-- Section : Nombre de formations par mois -->
        <div class=\"card shadow mb-4 animate__animated animate__fadeInLeft\">
            <div class=\"card-header bg-primary text-white\">
                <h3 class=\"card-title\">📅 Nombre de formations par mois</h3>
            </div>
            <div class=\"card-body\">
                <table class=\"table table-hover\">
                    <thead>
                        <tr>
                            <th>Mois</th>
                            <th>Nombre de formations</th>
                        </tr>
                    </thead>
                    <tbody>
                        {% for mois, total in formationsParMois %}
                            <tr>
                                <td>{{ mois }}</td>
                                <td>{{ total }}</td>
                            </tr>
                        {% endfor %}
                    </tbody>
                </table>
                <canvas id=\"formationsChart\"></canvas>
            </div>
        </div>

        <!-- Section : Durée moyenne des formations -->
        <div class=\"card shadow mb-4 animate__animated animate__fadeInRight\">
            <div class=\"card-header bg-success text-white\">
                <h3 class=\"card-title\">⏳ Durée moyenne des formations</h3>
            </div>
            <div class=\"card-body\">
                <p class=\"lead\">{{ dureeMoyenne|number_format(2) }} jours</p>
            </div>
        </div>

        <!-- Section : Répartition des formations par catégorie -->
        <div class=\"card shadow mb-4 animate__animated animate__fadeInLeft\">
            <div class=\"card-header bg-info text-white\">
                <h3 class=\"card-title\">🏷️ Répartition des formations par catégorie</h3>
            </div>
            <div class=\"card-body\">
                <table class=\"table table-hover\">
                    <thead>
                        <tr>
                            <th>Catégorie</th>
                            <th>Nombre de formations</th>
                        </tr>
                    </thead>
                    <tbody>
                        {% for categorie in repartitionParCategorie %}
                            <tr>
                                <td>{{ categorie.categorie }}</td>
                                <td>{{ categorie.total }}</td>
                            </tr>
                        {% endfor %}
                    </tbody>
                </table>
                <!-- Ajustement de la taille du canvas -->
                <canvas id=\"categoriesChart\" width=\"400\" height=\"200\"></canvas>
            </div>
        </div>

        <!-- Section : Nombre de participants par formation -->
        <div class=\"card shadow mb-4 animate__animated animate__fadeInRight\">
            <div class=\"card-header bg-warning text-dark\">
                <h3 class=\"card-title\">👥 Nombre de participants par formation</h3>
            </div>
         

            <table class=\"table table-hover\">
    <thead>
        <tr>
            <th>Formation</th>
            <th>Nombre de participants</th>
        </tr>
    </thead>
    <tbody>
        {% for formation in participantsParFormation %}
            <tr>
                <td>{{ formation.formation }}</td>
                <td>{{ formation.totalParticipants }}</td>
            </tr>
        {% else %}
            <tr>
                <td colspan=\"2\" class=\"text-center\">Aucun participant trouvé.</td>
            </tr>
        {% endfor %}
    </tbody>
</table>
                <canvas id=\"participantsChart\"></canvas>
            </div>
        </div>

        <!-- Section : Prix moyen des formations -->
        <div class=\"card shadow mb-4 animate__animated animate__fadeInLeft\">
            <div class=\"card-header bg-danger text-white\">
                <h3 class=\"card-title\">💶 Prix moyen des formations</h3>
            </div>
            <div class=\"card-body\">
                <p class=\"lead\">{{ prixMoyen|number_format(2) }} €</p>
            </div>
        </div>
    </div>

    <!-- Scripts pour les graphiques -->
    <script>
        // Graphique des formations par mois
        var ctx1 = document.getElementById('formationsChart').getContext('2d');
        new Chart(ctx1, {
            type: 'bar',
            data: {
                labels: [{% for mois, total in formationsParMois %} \"{{ mois }}\", {% endfor %}],
                datasets: [{
                    label: 'Formations par Mois',
                    data: [{% for mois, total in formationsParMois %} {{ total }}, {% endfor %}],
                    backgroundColor: 'rgba(54, 162, 235, 0.5)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                },
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    }
                }
            }
        });

        // Graphique des formations par catégorie
        var ctx2 = document.getElementById('categoriesChart').getContext('2d');
        new Chart(ctx2, {
            type: 'pie',
            data: {
                labels: [{% for categorie in repartitionParCategorie %} \"{{ categorie.categorie }}\", {% endfor %}],
                datasets: [{
                    label: 'Répartition des Formations par Catégorie',
                    data: [{% for categorie in repartitionParCategorie %} {{ categorie.total }}, {% endfor %}],
                    backgroundColor: ['#4c84ff', '#80e1c1', '#8061ef', '#4bc0c0'],
                }]
            },
            options: {
                plugins: {
                    legend: {
                        display: true,
                        position: 'bottom'
                    }
                },
                responsive: false, // Désactive la réactivité pour respecter la taille définie
                maintainAspectRatio: false // Désactive le maintien du ratio d'aspect
            }
        });

        // Graphique des participants par formation
var ctx3 = document.getElementById('participantsChart').getContext('2d');
new Chart(ctx3, {
    type: 'bar',
    data: {
        labels: [{% for formation in participantsParFormation %} \"{{ formation.formation }}\", {% endfor %}],
        datasets: [{
            label: 'Participants par Formation',
            data: [{% for formation in participantsParFormation %} {{ formation.totalParticipants }}, {% endfor %}],
            backgroundColor: 'rgba(75, 192, 192, 0.5)',
            borderColor: 'rgba(75, 192, 192, 1)',
            borderWidth: 1
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true
            }
        },
        plugins: {
            legend: {
                display: true,
                position: 'top'
            }
        }
    }
});
    </script>
{% endblock %}", "Statistics/statistics.html.twig", "C:\\Users\\Dhia\\Downloads\\InnovaHealth-int\\InnovaHealth-int\\templates\\Statistics\\statistics.html.twig");
    }
}
