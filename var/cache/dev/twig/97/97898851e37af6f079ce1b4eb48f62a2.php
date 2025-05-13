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

/* rendezVous/index.html.twig */
class __TwigTemplate_c0c11df4e51ad65f6a7c68803613aacd extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "rendezVous/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "rendezVous/index.html.twig"));

        // line 1
        yield "<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"UTF-8\">
    <title>Liste des Rendez-vous</title>

    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <link rel=\"shortcut icon\" type=\"/image/x-icon\" href=\"/front-office/images/favicon.png\" />

    <!-- Stylesheets -->
    <link rel=\"stylesheet\" href=\"/front-office/plugins/bootstrap/bootstrap.min.css\">
    <link rel=\"stylesheet\" href=\"/front-office/plugins/icofont/icofont.min.css\">
    <link rel=\"stylesheet\" href=\"/front-office/plugins/slick-carousel/slick/slick.css\">
    <link rel=\"stylesheet\" href=\"/front-office/plugins/slick-carousel/slick/slick-theme.css\">
    <link rel=\"stylesheet\" href=\"/front-office/css/style.css\">
</head>
<body id=\"top\">

<header>
    <div class=\"header-top-bar\">
        <div class=\"container\">
            <div class=\"row align-items-center\">
                <div class=\"col-lg-6\">
                    <ul class=\"top-bar-info list-inline-item pl-0 mb-0\">
                        <li class=\"list-inline-item\"><a href=\"mailto:support@gmail.com\"><i class=\"icofont-support-faq mr-2\"></i>support@novena.com</a></li>
                        <li class=\"list-inline-item\"><i class=\"icofont-location-pin mr-2\"></i>Address Ta-134/A, New York, USA</li>
                    </ul>
                </div>
                <div class=\"col-lg-6 text-lg-right top-right-bar mt-2 mt-lg-0\">
                    <a href=\"tel:+23-345-67890\"><span>Call Now :</span> <span class=\"h4\">823-4565-13456</span></a>
                </div>
            </div>
        </div>
    </div>

    <nav class=\"navbar navbar-expand-lg navigation\" id=\"navbar\">
        <div class=\"container\">
            <a class=\"navbar-brand\" href=\"";
        // line 38
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_index");
        yield "\">
                <img src=\"/front-office/images/logo.png\" alt=\"logo\" class=\"img-fluid\">
            </a>
            <button class=\"navbar-toggler collapsed\" type=\"button\" data-toggle=\"collapse\" data-target=\"#navbarmain\">
                <span class=\"icofont-navigation-menu\"></span>
            </button>

            <div class=\"collapse navbar-collapse\" id=\"navbarmain\">
                <ul class=\"navbar-nav ml-auto\">
                    <li class=\"nav-item\"><a class=\"nav-link\" href=\"";
        // line 47
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_services");
        yield "\">Home</a></li>
                    <li class=\"nav-item dropdown\">
                        <a class=\"nav-link dropdown-toggle\" href=\"#\" id=\"dropdown02\" data-toggle=\"dropdown\">Rendez-vous <i class=\"icofont-thin-down\"></i></a>
                        <ul class=\"dropdown-menu\">
                            <li><a class=\"dropdown-item\" href=\"";
        // line 51
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("add_rendezVous");
        yield "\">Prendre un rendez-vous</a></li>
                            <li><a class=\"dropdown-item\" href=\"";
        // line 52
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_services");
        yield "\">Services disponibles</a></li>
                            <li><a class=\"dropdown-item\" href=\"";
        // line 53
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("afficher_rendezVous");
        yield "\">Mes rendez-vous</a></li>
                        </ul>
                    </li>
                    <li class=\"nav-item\"><a class=\"nav-link\" href=\"#\">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>
</header>

<!-- MAIN SECTION -->
<section class=\"section\">
    <div class=\"container mt-5\">
        <h1 class=\"text-center mb-4\">Liste des Rendez-vous</h1>

        <!-- Search Form -->
        <div class=\"row mb-4\">
            <div class=\"col-md-6 offset-md-3\">
                <form action=\"";
        // line 71
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_search");
        yield "\" method=\"get\">
                    <div class=\"input-group\">
                        <input type=\"text\" name=\"q\" class=\"form-control\" placeholder=\"Rechercher par nom...\" value=\"";
        // line 73
        yield (((array_key_exists("searchTerm", $context) &&  !(null === $context["searchTerm"]))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["searchTerm"], "html", null, true)) : (""));
        yield "\">
                        <div class=\"input-group-append\">
                            <button type=\"submit\" class=\"btn btn-primary\">
                                <i class=\"fas fa-search\"></i> Rechercher
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Add Button -->
        <div class=\"text-right mb-3\">
            <a href=\"";
        // line 86
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("add_rendezVous");
        yield "\" class=\"btn btn-success\">
                <i class=\"fas fa-plus\"></i> Ajouter un Rendez-vous
            </a>
        </div>

        <!-- Table -->
        <table class=\"table table-striped\">
            <thead>
                <tr>
                    <th>Nom du Client</th>
                    <th>Début</th>
                    <th>Fin</th>
                    <th>Service</th>
                    <th>Lieu</th>
                    <th>Adresse</th>
                    <th>Téléphone</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            ";
        // line 106
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["RendezVous"]) || array_key_exists("RendezVous", $context) ? $context["RendezVous"] : (function () { throw new RuntimeError('Variable "RendezVous" does not exist.', 106, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["rendezVous"]) {
            // line 107
            yield "                <tr>
                    <td>";
            // line 108
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["rendezVous"], "NomClient", [], "any", false, false, false, 108), "html", null, true);
            yield "</td>
                    <td>";
            // line 109
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["rendezVous"], "start", [], "any", false, false, false, 109), "d/m/Y H:i"), "html", null, true);
            yield "</td>
                    <td>";
            // line 110
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["rendezVous"], "end", [], "any", false, false, false, 110), "d/m/Y H:i"), "html", null, true);
            yield "</td>
                    <td>";
            // line 111
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["rendezVous"], "services", [], "any", false, false, false, 111), "nom", [], "any", false, false, false, 111), "html", null, true);
            yield "</td>
                    <td>";
            // line 112
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["rendezVous"], "lieu", [], "any", false, false, false, 112), "html", null, true);
            yield "</td>
                    <td>";
            // line 113
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["rendezVous"], "adresse", [], "any", false, false, false, 113), "html", null, true);
            yield "</td>
                    <td>";
            // line 114
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["rendezVous"], "Telephone", [], "any", false, false, false, 114), "html", null, true);
            yield "</td>
                    <td>
                        <a href=\"";
            // line 116
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("updaterendez", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["rendezVous"], "id", [], "any", false, false, false, 116)]), "html", null, true);
            yield "\" class=\"btn btn-sm btn-primary\">
                            <i class=\"fas fa-edit\"></i> Modifier
                        </a>
                        <a href=\"";
            // line 119
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("deleterendez", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["rendezVous"], "id", [], "any", false, false, false, 119)]), "html", null, true);
            yield "\" class=\"btn btn-sm btn-danger\" onclick=\"return confirm('Êtes-vous sûr ?');\">
                            <i class=\"fas fa-trash\"></i> Supprimer
                        </a>
                    </td>
                </tr>
            ";
            $context['_iterated'] = true;
        }
        // line 124
        if (!$context['_iterated']) {
            // line 125
            yield "                <tr>
                    <td colspan=\"8\" class=\"text-center\">Aucun rendez-vous trouvé.</td>
                </tr>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['rendezVous'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 129
        yield "            </tbody>
        </table>

        <!-- Pagination -->
        <div class=\"d-flex justify-content-center\">
            ";
        // line 134
        yield $this->env->getRuntime('Knp\Bundle\PaginatorBundle\Twig\Extension\PaginationRuntime')->render($this->env, (isset($context["RendezVous"]) || array_key_exists("RendezVous", $context) ? $context["RendezVous"] : (function () { throw new RuntimeError('Variable "RendezVous" does not exist.', 134, $this->source); })()));
        yield "
        </div>
    </div>
</section>

<!-- Footer -->
<footer class=\"footer section gray-bg mt-5\">
    <div class=\"container text-center\">
        <p>&copy; 2024 - Plateforme Médicale | Propulsé par Symfony & Themefisher</p>
    </div>
</footer>

<!-- Scripts -->
<script src=\"/front-office/plugins/jquery/jquery.js\"></script>
<script src=\"/front-office/plugins/bootstrap/bootstrap.min.js\"></script>
<script src=\"/front-office/plugins/slick-carousel/slick/slick.min.js\"></script>
<script src=\"/front-office/plugins/shuffle/shuffle.min.js\"></script>
<script src=\"/front-office/js/script.js\"></script>

</body>
</html>";
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "rendezVous/index.html.twig";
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
        return array (  250 => 134,  243 => 129,  234 => 125,  232 => 124,  222 => 119,  216 => 116,  211 => 114,  207 => 113,  203 => 112,  199 => 111,  195 => 110,  191 => 109,  187 => 108,  184 => 107,  179 => 106,  156 => 86,  140 => 73,  135 => 71,  114 => 53,  110 => 52,  106 => 51,  99 => 47,  87 => 38,  48 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"UTF-8\">
    <title>Liste des Rendez-vous</title>

    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <link rel=\"shortcut icon\" type=\"/image/x-icon\" href=\"/front-office/images/favicon.png\" />

    <!-- Stylesheets -->
    <link rel=\"stylesheet\" href=\"/front-office/plugins/bootstrap/bootstrap.min.css\">
    <link rel=\"stylesheet\" href=\"/front-office/plugins/icofont/icofont.min.css\">
    <link rel=\"stylesheet\" href=\"/front-office/plugins/slick-carousel/slick/slick.css\">
    <link rel=\"stylesheet\" href=\"/front-office/plugins/slick-carousel/slick/slick-theme.css\">
    <link rel=\"stylesheet\" href=\"/front-office/css/style.css\">
</head>
<body id=\"top\">

<header>
    <div class=\"header-top-bar\">
        <div class=\"container\">
            <div class=\"row align-items-center\">
                <div class=\"col-lg-6\">
                    <ul class=\"top-bar-info list-inline-item pl-0 mb-0\">
                        <li class=\"list-inline-item\"><a href=\"mailto:support@gmail.com\"><i class=\"icofont-support-faq mr-2\"></i>support@novena.com</a></li>
                        <li class=\"list-inline-item\"><i class=\"icofont-location-pin mr-2\"></i>Address Ta-134/A, New York, USA</li>
                    </ul>
                </div>
                <div class=\"col-lg-6 text-lg-right top-right-bar mt-2 mt-lg-0\">
                    <a href=\"tel:+23-345-67890\"><span>Call Now :</span> <span class=\"h4\">823-4565-13456</span></a>
                </div>
            </div>
        </div>
    </div>

    <nav class=\"navbar navbar-expand-lg navigation\" id=\"navbar\">
        <div class=\"container\">
            <a class=\"navbar-brand\" href=\"{{ path('app_index') }}\">
                <img src=\"/front-office/images/logo.png\" alt=\"logo\" class=\"img-fluid\">
            </a>
            <button class=\"navbar-toggler collapsed\" type=\"button\" data-toggle=\"collapse\" data-target=\"#navbarmain\">
                <span class=\"icofont-navigation-menu\"></span>
            </button>

            <div class=\"collapse navbar-collapse\" id=\"navbarmain\">
                <ul class=\"navbar-nav ml-auto\">
                    <li class=\"nav-item\"><a class=\"nav-link\" href=\"{{ path('app_services') }}\">Home</a></li>
                    <li class=\"nav-item dropdown\">
                        <a class=\"nav-link dropdown-toggle\" href=\"#\" id=\"dropdown02\" data-toggle=\"dropdown\">Rendez-vous <i class=\"icofont-thin-down\"></i></a>
                        <ul class=\"dropdown-menu\">
                            <li><a class=\"dropdown-item\" href=\"{{ path('add_rendezVous') }}\">Prendre un rendez-vous</a></li>
                            <li><a class=\"dropdown-item\" href=\"{{ path('app_services') }}\">Services disponibles</a></li>
                            <li><a class=\"dropdown-item\" href=\"{{ path('afficher_rendezVous') }}\">Mes rendez-vous</a></li>
                        </ul>
                    </li>
                    <li class=\"nav-item\"><a class=\"nav-link\" href=\"#\">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>
</header>

<!-- MAIN SECTION -->
<section class=\"section\">
    <div class=\"container mt-5\">
        <h1 class=\"text-center mb-4\">Liste des Rendez-vous</h1>

        <!-- Search Form -->
        <div class=\"row mb-4\">
            <div class=\"col-md-6 offset-md-3\">
                <form action=\"{{ path('app_search') }}\" method=\"get\">
                    <div class=\"input-group\">
                        <input type=\"text\" name=\"q\" class=\"form-control\" placeholder=\"Rechercher par nom...\" value=\"{{ searchTerm ?? '' }}\">
                        <div class=\"input-group-append\">
                            <button type=\"submit\" class=\"btn btn-primary\">
                                <i class=\"fas fa-search\"></i> Rechercher
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Add Button -->
        <div class=\"text-right mb-3\">
            <a href=\"{{ path('add_rendezVous') }}\" class=\"btn btn-success\">
                <i class=\"fas fa-plus\"></i> Ajouter un Rendez-vous
            </a>
        </div>

        <!-- Table -->
        <table class=\"table table-striped\">
            <thead>
                <tr>
                    <th>Nom du Client</th>
                    <th>Début</th>
                    <th>Fin</th>
                    <th>Service</th>
                    <th>Lieu</th>
                    <th>Adresse</th>
                    <th>Téléphone</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            {% for rendezVous in RendezVous %}
                <tr>
                    <td>{{ rendezVous.NomClient }}</td>
                    <td>{{ rendezVous.start|date('d/m/Y H:i') }}</td>
                    <td>{{ rendezVous.end|date('d/m/Y H:i') }}</td>
                    <td>{{ rendezVous.services.nom }}</td>
                    <td>{{ rendezVous.lieu }}</td>
                    <td>{{ rendezVous.adresse }}</td>
                    <td>{{ rendezVous.Telephone }}</td>
                    <td>
                        <a href=\"{{ path('updaterendez', {'id': rendezVous.id}) }}\" class=\"btn btn-sm btn-primary\">
                            <i class=\"fas fa-edit\"></i> Modifier
                        </a>
                        <a href=\"{{ path('deleterendez', {'id': rendezVous.id}) }}\" class=\"btn btn-sm btn-danger\" onclick=\"return confirm('Êtes-vous sûr ?');\">
                            <i class=\"fas fa-trash\"></i> Supprimer
                        </a>
                    </td>
                </tr>
            {% else %}
                <tr>
                    <td colspan=\"8\" class=\"text-center\">Aucun rendez-vous trouvé.</td>
                </tr>
            {% endfor %}
            </tbody>
        </table>

        <!-- Pagination -->
        <div class=\"d-flex justify-content-center\">
            {{ knp_pagination_render(RendezVous) }}
        </div>
    </div>
</section>

<!-- Footer -->
<footer class=\"footer section gray-bg mt-5\">
    <div class=\"container text-center\">
        <p>&copy; 2024 - Plateforme Médicale | Propulsé par Symfony & Themefisher</p>
    </div>
</footer>

<!-- Scripts -->
<script src=\"/front-office/plugins/jquery/jquery.js\"></script>
<script src=\"/front-office/plugins/bootstrap/bootstrap.min.js\"></script>
<script src=\"/front-office/plugins/slick-carousel/slick/slick.min.js\"></script>
<script src=\"/front-office/plugins/shuffle/shuffle.min.js\"></script>
<script src=\"/front-office/js/script.js\"></script>

</body>
</html>", "rendezVous/index.html.twig", "C:\\Users\\Dhia\\Downloads\\InnovaHealth-int\\InnovaHealth-int\\templates\\rendezVous\\index.html.twig");
    }
}
