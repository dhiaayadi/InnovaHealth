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

/* dossierMedicale/index.html.twig */
class __TwigTemplate_dcc941a089246245fba29792953947a6 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "dossierMedicale/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "dossierMedicale/index.html.twig"));

        $this->parent = $this->loadTemplate("base1.html.twig", "dossierMedicale/index.html.twig", 1);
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

                             <form action=\"";
        // line 13
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("afficher_dossierMedicale");
        yield "\" method=\"GET\">
                                <div class=\"form-group\">
                                    <label for=\"search\">Rechercher par groupeSanguin, type  :</label>
<input type=\"text\" class=\"form-control\" id=\"search\" name=\"search\" placeholder=\"Search DossierMedicale...\">
<ul id=\"suggestions\"></ul>                                </div>
                                <button type=\"submit\" class=\"btn btn-primary\">Rechercher</button>
                            </form>
                         <br>
                         <br>
                         <br>
                       <div class=\"row\">
                            ";
        // line 24
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["DossierMedicale"]) || array_key_exists("DossierMedicale", $context) ? $context["DossierMedicale"] : (function () { throw new RuntimeError('Variable "DossierMedicale" does not exist.', 24, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["recl"]) {
            // line 25
            yield "                            <div class=\"col-6\">
                            <div class=\"card mb-3\">
                                <div class=\"card-body\">
                                    <h5 class=\"card-subtitle mb-2 text-muted\">GRP Sanguin: ";
            // line 28
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "groupeSanguin", [], "any", false, false, false, 28), "html", null, true);
            yield "</h5>
                                    <h7 class=\"card-subtitle mb-2 text-muted\">Créé le: ";
            // line 29
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "datecreation", [], "any", false, false, false, 29), "d-m-Y"), "html", null, true);
            yield "</h7>
                                    <img src=\"";
            // line 30
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("uploads/" . CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "image", [], "any", false, false, false, 30))), "html", null, true);
            yield "\" style=\"width:80px; height:80px;\" />
                                    <div class=\"mt-3\">
                                        <p class=\"card-text\"><strong>Allergies:</strong> ";
            // line 32
            yield (((CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "allergies", [], "any", true, true, false, 32) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "allergies", [], "any", false, false, false, 32)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "allergies", [], "any", false, false, false, 32), "html", null, true)) : ("Non renseigné"));
            yield "</p>
                                        <p class=\"card-text\"><strong>Antécédents médicaux:</strong> ";
            // line 33
            yield (((CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "antecedentsMedecaux", [], "any", true, true, false, 33) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "antecedentsMedecaux", [], "any", false, false, false, 33)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "antecedentsMedecaux", [], "any", false, false, false, 33), "html", null, true)) : ("Non renseigné"));
            yield "</p>
                                        <p class=\"card-text\"><strong>Traitements actuels:</strong> ";
            // line 34
            yield (((CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "traitementsActuels", [], "any", true, true, false, 34) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "traitementsActuels", [], "any", false, false, false, 34)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "traitementsActuels", [], "any", false, false, false, 34), "html", null, true)) : ("Non renseigné"));
            yield "</p>
                                        <p class=\"card-text\"><strong>Notes:</strong> ";
            // line 35
            yield (((CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "notes", [], "any", true, true, false, 35) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "notes", [], "any", false, false, false, 35)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "notes", [], "any", false, false, false, 35), "html", null, true)) : ("Non renseigné"));
            yield "</p>
                                    </div>
                                    

                                    <div class=\"btn-group mt-3\" role=\"group\" aria-label=\"Actions\">
                                        <a href=\"";
            // line 40
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("show_dossier", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "id", [], "any", false, false, false, 40)]), "html", null, true);
            yield "\" class=\"btn btn-secondary\">Consulter</a>
                                        <a href=\"";
            // line 41
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("update_ab_dossier", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "id", [], "any", false, false, false, 41)]), "html", null, true);
            yield "\" class=\"btn btn-primary\">Modifier</a>
                                        <a href=\"";
            // line 42
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("delete_ab_dossier", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["recl"], "id", [], "any", false, false, false, 42)]), "html", null, true);
            yield "\" class=\"btn btn-danger\" onclick=\"return confirm('Êtes-vous sûr de vouloir supprimer ce dossier médical ?');\">Supprimer</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['recl'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 47
        yield "</div>
                          
                            <div class=\"pagination\">
                                ";
        // line 50
        $context["currentPage"] = CoreExtension::getAttribute($this->env, $this->source, (isset($context["DossierMedicale"]) || array_key_exists("DossierMedicale", $context) ? $context["DossierMedicale"] : (function () { throw new RuntimeError('Variable "DossierMedicale" does not exist.', 50, $this->source); })()), "currentPageNumber", [], "any", false, false, false, 50);
        // line 51
        yield "                                ";
        $context["previous"] = ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 51, $this->source); })()) > 1)) ? (((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 51, $this->source); })()) - 1)) : (false));
        // line 52
        yield "                                ";
        $context["next"] = ((((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 52, $this->source); })()) < CoreExtension::getAttribute($this->env, $this->source, (isset($context["DossierMedicale"]) || array_key_exists("DossierMedicale", $context) ? $context["DossierMedicale"] : (function () { throw new RuntimeError('Variable "DossierMedicale" does not exist.', 52, $this->source); })()), "pageCount", [], "any", false, false, false, 52))) ? (((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 52, $this->source); })()) + 1)) : (false));
        // line 53
        yield "                                <ul class=\"pagination\">
                                    ";
        // line 54
        if ((isset($context["previous"]) || array_key_exists("previous", $context) ? $context["previous"] : (function () { throw new RuntimeError('Variable "previous" does not exist.', 54, $this->source); })())) {
            // line 55
            yield "                                        <li class=\"page-item\">
                                            <a class=\"page-link\" href=\"";
            // line 56
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("afficher_dossierMedicale");
            yield "?page=";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["previous"]) || array_key_exists("previous", $context) ? $context["previous"] : (function () { throw new RuntimeError('Variable "previous" does not exist.', 56, $this->source); })()), "html", null, true);
            yield "\">Précédent</a>
                                        </li>
                                    ";
        }
        // line 59
        yield "                                    <li class=\"page-item active\">
                                        <span class=\"page-link\">";
        // line 60
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 60, $this->source); })()), "html", null, true);
        yield "</span>
                                    </li>
                                    ";
        // line 62
        if ((isset($context["next"]) || array_key_exists("next", $context) ? $context["next"] : (function () { throw new RuntimeError('Variable "next" does not exist.', 62, $this->source); })())) {
            // line 63
            yield "                                        <li class=\"page-item\">
                                            <a class=\"page-link\" href=\"";
            // line 64
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("afficher_dossierMedicale");
            yield "?page=";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["next"]) || array_key_exists("next", $context) ? $context["next"] : (function () { throw new RuntimeError('Variable "next" does not exist.', 64, $this->source); })()), "html", null, true);
            yield "\">Suivant</a>
                                        </li>
                                    ";
        }
        // line 67
        yield "                                </ul>
                            </div>
                             
                        </div>

                         <script src=\"https://cdn.jsdelivr.net/npm/chart.js\"></script>
</head>
<body>
<style>
    .chart-container {
            width: 50%; /* Réduire à 50% de la largeur de la page */
            max-width: 400px; /* Taille maximale */
            margin: auto; /* Centrer */
        }
         h2 {
        font-size: 18px; /* Taille réduite du texte */
    }</style>

    <h2>Répartition des Dossiers Médicaux par Groupe Sanguin</h2>
    <div class=\"chart-container card\">
    <canvas id=\"pieChart\"></canvas>
</div>
    <script>
        var ctx = document.getElementById('pieChart').getContext('2d');
        var pieChart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: ";
        // line 94
        yield (isset($context["labels"]) || array_key_exists("labels", $context) ? $context["labels"] : (function () { throw new RuntimeError('Variable "labels" does not exist.', 94, $this->source); })());
        yield ",
                datasets: [{
                    label: 'Nombre de Rapports Médicaux',
                    data: ";
        // line 97
        yield (isset($context["values"]) || array_key_exists("values", $context) ? $context["values"] : (function () { throw new RuntimeError('Variable "values" does not exist.', 97, $this->source); })());
        yield ",
                    backgroundColor: [
                          'rgba(255, 0, 0, 0.7)',   // Rouge vif
                'rgba(0, 0, 255, 0.7)',   // Bleu pur
                'rgba(144, 238, 144, 0.7)', // Vert pastel (plus calme)
                'rgba(255, 165, 0, 0.7)', // Orange
                'rgba(128, 0, 128, 0.7)', // Violet
                'rgba(255, 192, 203, 0.7)', // Rose
                'rgba(128, 128, 128, 0.7)', // Gris
                'rgba(0, 255, 255, 0.7)'  // Cyan
                    ],
                    borderColor: '#fff',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true
            }
        });
    </script>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> 








<script>
document.getElementById('search').addEventListener('input', function() {
    let query = this.value;

    if (query.length < 2) {
        document.getElementById('suggestions').innerHTML = '';
        return;
    }

    fetch('/api/search?search=' + encodeURIComponent(query))
        .then(response => response.json())
        .then(data => {
            let suggestions = document.getElementById('suggestions');
            suggestions.innerHTML = '';

            data.forEach(dossier => {
                let li = document.createElement('li');
                li.textContent = dossier.GroupeSanguin + ' ' + dossier.allergies;
                li.addEventListener('click', function() {
                    document.getElementById('search').value = 'Blood type  : ' + dossier.GroupeSanguin + ' allergie : ' + dossier.allergies;
                    suggestions.innerHTML = '';
                });
                suggestions.appendChild(li);
            });
        });
});
</script>

<style>
#suggestions {
    list-style-type: none;
    padding: 0;
    margin: 0;
    border: 1px solid #ccc;
    position: absolute;
    background: white;
    width: 200px;
}
#suggestions li {
    padding: 5px;
    cursor: pointer;
}
#suggestions li:hover {
    background: #f0f0f0;
}
</style>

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
        return "dossierMedicale/index.html.twig";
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
        return array (  248 => 97,  242 => 94,  213 => 67,  205 => 64,  202 => 63,  200 => 62,  195 => 60,  192 => 59,  184 => 56,  181 => 55,  179 => 54,  176 => 53,  173 => 52,  170 => 51,  168 => 50,  163 => 47,  151 => 42,  147 => 41,  143 => 40,  135 => 35,  131 => 34,  127 => 33,  123 => 32,  118 => 30,  114 => 29,  110 => 28,  105 => 25,  101 => 24,  87 => 13,  76 => 4,  63 => 3,  40 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base1.html.twig' %}

{% block  body%}
<div class=\"content-page\">
    <div class=\"content\">
        <div class=\"container-fluid\">
            <div class=\"row\">
                <div class=\"col-12\">
                    <div class=\"card\">
                        <div class=\"card-body\">
                            <h5 class=\"card-title\">Liste des dossierMedicale</h5>

                             <form action=\"{{ path('afficher_dossierMedicale') }}\" method=\"GET\">
                                <div class=\"form-group\">
                                    <label for=\"search\">Rechercher par groupeSanguin, type  :</label>
<input type=\"text\" class=\"form-control\" id=\"search\" name=\"search\" placeholder=\"Search DossierMedicale...\">
<ul id=\"suggestions\"></ul>                                </div>
                                <button type=\"submit\" class=\"btn btn-primary\">Rechercher</button>
                            </form>
                         <br>
                         <br>
                         <br>
                       <div class=\"row\">
                            {% for recl in DossierMedicale %}
                            <div class=\"col-6\">
                            <div class=\"card mb-3\">
                                <div class=\"card-body\">
                                    <h5 class=\"card-subtitle mb-2 text-muted\">GRP Sanguin: {{ recl.groupeSanguin }}</h5>
                                    <h7 class=\"card-subtitle mb-2 text-muted\">Créé le: {{ recl.datecreation|date('d-m-Y') }}</h7>
                                    <img src=\"{{ asset('uploads/' ~ recl.image) }}\" style=\"width:80px; height:80px;\" />
                                    <div class=\"mt-3\">
                                        <p class=\"card-text\"><strong>Allergies:</strong> {{ recl.allergies ?? 'Non renseigné' }}</p>
                                        <p class=\"card-text\"><strong>Antécédents médicaux:</strong> {{ recl.antecedentsMedecaux ?? 'Non renseigné' }}</p>
                                        <p class=\"card-text\"><strong>Traitements actuels:</strong> {{ recl.traitementsActuels ?? 'Non renseigné' }}</p>
                                        <p class=\"card-text\"><strong>Notes:</strong> {{ recl.notes ?? 'Non renseigné' }}</p>
                                    </div>
                                    

                                    <div class=\"btn-group mt-3\" role=\"group\" aria-label=\"Actions\">
                                        <a href=\"{{ path('show_dossier', {'id': recl.id}) }}\" class=\"btn btn-secondary\">Consulter</a>
                                        <a href=\"{{ path('update_ab_dossier', {'id': recl.id}) }}\" class=\"btn btn-primary\">Modifier</a>
                                        <a href=\"{{ path('delete_ab_dossier', {'id': recl.id}) }}\" class=\"btn btn-danger\" onclick=\"return confirm('Êtes-vous sûr de vouloir supprimer ce dossier médical ?');\">Supprimer</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                            {% endfor %}</div>
                          
                            <div class=\"pagination\">
                                {% set currentPage = DossierMedicale.currentPageNumber %}
                                {% set previous = currentPage > 1 ? currentPage - 1 : false %}
                                {% set next = currentPage < DossierMedicale.pageCount ? currentPage + 1 : false %}
                                <ul class=\"pagination\">
                                    {% if previous %}
                                        <li class=\"page-item\">
                                            <a class=\"page-link\" href=\"{{ path('afficher_dossierMedicale') }}?page={{ previous }}\">Précédent</a>
                                        </li>
                                    {% endif %}
                                    <li class=\"page-item active\">
                                        <span class=\"page-link\">{{ currentPage }}</span>
                                    </li>
                                    {% if next %}
                                        <li class=\"page-item\">
                                            <a class=\"page-link\" href=\"{{ path('afficher_dossierMedicale') }}?page={{ next }}\">Suivant</a>
                                        </li>
                                    {% endif %}
                                </ul>
                            </div>
                             
                        </div>

                         <script src=\"https://cdn.jsdelivr.net/npm/chart.js\"></script>
</head>
<body>
<style>
    .chart-container {
            width: 50%; /* Réduire à 50% de la largeur de la page */
            max-width: 400px; /* Taille maximale */
            margin: auto; /* Centrer */
        }
         h2 {
        font-size: 18px; /* Taille réduite du texte */
    }</style>

    <h2>Répartition des Dossiers Médicaux par Groupe Sanguin</h2>
    <div class=\"chart-container card\">
    <canvas id=\"pieChart\"></canvas>
</div>
    <script>
        var ctx = document.getElementById('pieChart').getContext('2d');
        var pieChart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: {{ labels|raw }},
                datasets: [{
                    label: 'Nombre de Rapports Médicaux',
                    data: {{ values|raw }},
                    backgroundColor: [
                          'rgba(255, 0, 0, 0.7)',   // Rouge vif
                'rgba(0, 0, 255, 0.7)',   // Bleu pur
                'rgba(144, 238, 144, 0.7)', // Vert pastel (plus calme)
                'rgba(255, 165, 0, 0.7)', // Orange
                'rgba(128, 0, 128, 0.7)', // Violet
                'rgba(255, 192, 203, 0.7)', // Rose
                'rgba(128, 128, 128, 0.7)', // Gris
                'rgba(0, 255, 255, 0.7)'  // Cyan
                    ],
                    borderColor: '#fff',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true
            }
        });
    </script>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> 








<script>
document.getElementById('search').addEventListener('input', function() {
    let query = this.value;

    if (query.length < 2) {
        document.getElementById('suggestions').innerHTML = '';
        return;
    }

    fetch('/api/search?search=' + encodeURIComponent(query))
        .then(response => response.json())
        .then(data => {
            let suggestions = document.getElementById('suggestions');
            suggestions.innerHTML = '';

            data.forEach(dossier => {
                let li = document.createElement('li');
                li.textContent = dossier.GroupeSanguin + ' ' + dossier.allergies;
                li.addEventListener('click', function() {
                    document.getElementById('search').value = 'Blood type  : ' + dossier.GroupeSanguin + ' allergie : ' + dossier.allergies;
                    suggestions.innerHTML = '';
                });
                suggestions.appendChild(li);
            });
        });
});
</script>

<style>
#suggestions {
    list-style-type: none;
    padding: 0;
    margin: 0;
    border: 1px solid #ccc;
    position: absolute;
    background: white;
    width: 200px;
}
#suggestions li {
    padding: 5px;
    cursor: pointer;
}
#suggestions li:hover {
    background: #f0f0f0;
}
</style>

{% endblock %}
", "dossierMedicale/index.html.twig", "C:\\Users\\Dhia\\Downloads\\InnovaHealth-int\\InnovaHealth-int\\templates\\dossierMedicale\\index.html.twig");
    }
}
