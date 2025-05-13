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

/* services/allserives.html.twig */
class __TwigTemplate_a50e114f9f80ee97a203b7a9631e5704 extends Template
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
            'stylesheets' => [$this, 'block_stylesheets'],
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "admin1.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "services/allserives.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "services/allserives.html.twig"));

        $this->parent = $this->loadTemplate("admin1.html.twig", "services/allserives.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_stylesheets(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        // line 4
        yield "    ";
        yield from $this->yieldParentBlock("stylesheets", $context, $blocks);
        yield "
    <!-- FontAwesome for icons -->
    <link rel=\"stylesheet\" href=\"https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css\">
    <style>
        /* Main Container Styling */
        .content-page {
            max-width: 95%;
            margin: 0 auto;
            padding: 20px;
        }

        /* Container Styling */
        .card-container {
            background-color: #f8f9fa;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
            width: 100%;
        }

        /* Card Styling */
        .card-service {
            border: 1px solid #dee2e6;
            border-radius: 12px;
            background-color: #ffffff;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            width: 100%;
            min-height: 480px;
            display: flex;
            flex-direction: column;
            transition: box-shadow 0.2s ease, transform 0.2s ease;
            margin-bottom: 20px;
        }

        .card-service:hover {
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
            transform: translateY(-4px);
        }

        .card-service .card-body {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        /* Header Styling */
        .service-header {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .service-icon {
            font-size: 24px;
            color: #4169E1;
            margin-right: 12px;
        }

        .service-title {
            font-size: 22px;
            font-weight: 700;
            color: #2c3e50;
            text-decoration: none;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            max-width: 100%;
        }

        .service-title:hover {
            color: #1e3a8a;
        }

        /* Image Styling */
        .service-image {
            width: 180px;
            height: 120px;
            object-fit: cover;
            border-radius: 8px;
            margin: 15px auto;
            display: block;
        }

        /* Description Styling */
        .service-description {
            font-size: 15px;
            color: #34495e;
            margin-bottom: 20px;
            line-height: 1.6;
            flex-grow: 1;
        }

        .service-description strong {
            color: #2c3e50;
            font-weight: 600;
        }

        .service-description .detail-item {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }

        .service-description .detail-icon {
            font-size: 16px;
            color: #4169E1;
            margin-right: 10px;
            width: 20px;
        }

        /* Actions Styling */
        .service-actions {
            border-top: 1px solid #ececec;
            padding-top: 15px;
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        .service-actions .btn {
            font-size: 14px;
            padding: 8px 15px;
        }

        /* Usage Percentage Styling */
        .usage-percentage {
            font-size: 14px;
            color: #34495e;
            text-align: center;
            margin-top: 15px;
        }

        .progress {
            height: 8px;
            border-radius: 4px;
            background-color: #e9ecef;
            margin-top: 5px;
        }

        .progress-bar {
            background-color: #4169E1;
        }

        .badge-domicile {
            font-size: 13px;
            padding: 5px 10px;
            font-weight: 500;
        }

        /* Pagination Styling */
        .pagination {
            --bs-pagination-padding-x: 0.75rem;
            --bs-pagination-padding-y: 0.375rem;
            --bs-pagination-font-size: 1rem;
            --bs-pagination-color: #4169E1;
            --bs-pagination-bg: #fff;
            --bs-pagination-border-width: 1px;
            --bs-pagination-border-color: #dee2e6;
            --bs-pagination-border-radius: 0.375rem;
            --bs-pagination-hover-color: #1e3a8a;
            --bs-pagination-hover-bg: #e9ecef;
            --bs-pagination-hover-border-color: #dee2e6;
            --bs-pagination-active-color: #fff;
            --bs-pagination-active-bg: #4169E1;
            --bs-pagination-active-border-color: #4169E1;
            --bs-pagination-disabled-color: #adb5bd;
            --bs-pagination-disabled-bg: #fff;
            --bs-pagination-disabled-border-color: #dee2e6;
        }

        /* Title and Button Styling */
        .page-title {
            font-size: 24px;
            font-weight: 700;
            color: #2c3e50;
        }

        .add-service-btn {
            padding: 8px 20px;
            font-size: 15px;
            font-weight: 500;
        }

        /* Responsive Adjustments */
        @media (max-width: 1200px) {
            .card-service {
                min-height: 460px;
            }

            .service-image {
                width: 160px;
                height: 110px;
            }
        }

        @media (max-width: 992px) {
            .card-service {
                min-height: 440px;
            }

            .service-title {
                font-size: 20px;
            }

            .service-description {
                font-size: 14px;
            }
        }

        @media (max-width: 768px) {
            .content-page {
                max-width: 100%;
                padding: 15px;
            }
            
            .card-service {
                min-height: 400px;
            }
            
            .row-cols-md-2 {
                grid-template-columns: repeat(1, 1fr);
            }
        }
    </style>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 231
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

        // line 232
        yield "<div class=\"content-page\">
    <div class=\"content\">
        <div class=\"container-fluid\">
            <div class=\"row\">
                <div class=\"col-12\">
                    <div class=\"card border-0\">
                        <div class=\"card-body card-container\">
                            <div class=\"d-flex justify-content-between align-items-center mb-4\">
                                <h3 class=\"page-title mb-0\">Gestion des Services</h3>
                                <a href=\"";
        // line 241
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("add_services");
        yield "\" class=\"btn btn-primary add-service-btn\">
                                    <i class=\"fas fa-plus me-1\"></i> Ajouter un Service
                                </a>
                            </div>

                            <!-- Services List -->
                            <div class=\"row row-cols-1 row-cols-md-2 g-4\">
                                ";
        // line 248
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["servicesWithUsage"]) || array_key_exists("servicesWithUsage", $context) ? $context["servicesWithUsage"] : (function () { throw new RuntimeError('Variable "servicesWithUsage" does not exist.', 248, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["serviceWithUsage"]) {
            // line 249
            yield "                                    <div class=\"col\">
                                        <div class=\"card card-service h-100\">
                                            <div class=\"card-body d-flex flex-column justify-content-between\">
                                                <!-- Service Header -->
                                                <div class=\"service-header\">
                                                    <i class=\"fas fa-hospital service-icon\"></i>
                                                    <a href=\"";
            // line 255
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("serviceet", ["id" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["serviceWithUsage"], "service", [], "any", false, false, false, 255), "id", [], "any", false, false, false, 255)]), "html", null, true);
            yield "\" class=\"service-title\">
                                                        ";
            // line 256
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["serviceWithUsage"], "service", [], "any", false, false, false, 256), "nom", [], "any", false, false, false, 256), "html", null, true);
            yield "
                                                    </a>
                                                </div>

                                                <!-- Service Image -->
                                                ";
            // line 261
            if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["serviceWithUsage"], "service", [], "any", false, false, false, 261), "image", [], "any", false, false, false, 261)) {
                // line 262
                yield "                                                    <img src=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("uploads/services/" . CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["serviceWithUsage"], "service", [], "any", false, false, false, 262), "image", [], "any", false, false, false, 262))), "html", null, true);
                yield "\" alt=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["serviceWithUsage"], "service", [], "any", false, false, false, 262), "nom", [], "any", false, false, false, 262), "html", null, true);
                yield "\" class=\"service-image\">
                                                ";
            } else {
                // line 264
                yield "                                                    <p class=\"text-muted text-center mb-3\">Aucune image</p>
                                                ";
            }
            // line 266
            yield "
                                                <!-- Service Description -->
                                                <div class=\"service-description\">
                                                    <div class=\"detail-item\">
                                                        <i class=\"fas fa-info-circle detail-icon\"></i>
                                                        <span><strong>Contenu :</strong> ";
            // line 271
            yield (((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["serviceWithUsage"], "service", [], "any", false, false, false, 271), "content", [], "any", false, false, false, 271)) > 60)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["serviceWithUsage"], "service", [], "any", false, false, false, 271), "content", [], "any", false, false, false, 271), 0, 60) . "..."), "html", null, true)) : ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["serviceWithUsage"], "service", [], "any", false, false, false, 271), "content", [], "any", false, false, false, 271), "html", null, true)));
            yield "</span>
                                                    </div>
                                                    <div class=\"detail-item\">
                                                        <i class=\"fas fa-coins detail-icon\"></i>
                                                        <span><strong>Prix :</strong> ";
            // line 275
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["serviceWithUsage"], "service", [], "any", false, false, false, 275), "prix", [], "any", false, false, false, 275), "html", null, true);
            yield " TND</span>
                                                    </div>
                                                    <div class=\"detail-item\">
                                                        <i class=\"fas fa-clock detail-icon\"></i>
                                                        <span><strong>Durée :</strong> ";
            // line 279
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["serviceWithUsage"], "service", [], "any", false, false, false, 279), "duree", [], "any", false, false, false, 279), "html", null, true);
            yield " minutes</span>
                                                    </div>
                                                    <div class=\"detail-item\">
                                                        <i class=\"fas fa-home detail-icon\"></i>
                                                        <span><strong>Domicile :</strong>
                                                            <span class=\"badge badge-";
            // line 284
            yield ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["serviceWithUsage"], "service", [], "any", false, false, false, 284), "dispoDomicile", [], "any", false, false, false, 284)) ? ("success") : ("secondary"));
            yield " badge-domicile\">
                                                                ";
            // line 285
            yield ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["serviceWithUsage"], "service", [], "any", false, false, false, 285), "dispoDomicile", [], "any", false, false, false, 285)) ? ("Oui") : ("Non"));
            yield "
                                                            </span>
                                                        </span>
                                                    </div>
                                                    <div class=\"detail-item\">
                                                        <i class=\"fas fa-calendar-alt detail-icon\"></i>
                                                        <span><strong>Création :</strong> ";
            // line 291
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["serviceWithUsage"], "service", [], "any", false, false, false, 291), "created", [], "any", false, false, false, 291), "d/m/Y"), "html", null, true);
            yield "</span>
                                                    </div>
                                                    <div class=\"detail-item\">
                                                        <i class=\"fas fa-calendar-check detail-icon\"></i>
                                                        <span><strong>Mise à jour :</strong> ";
            // line 295
            yield ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["serviceWithUsage"], "service", [], "any", false, false, false, 295), "updated", [], "any", false, false, false, 295)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["serviceWithUsage"], "service", [], "any", false, false, false, 295), "updated", [], "any", false, false, false, 295), "d/m/Y"), "html", null, true)) : ("N/A"));
            yield "</span>
                                                    </div>
                                                    <div class=\"detail-item\">
                                                        <i class=\"fas fa-tag detail-icon\"></i>
                                                        <span><strong>Catégorie :</strong> ";
            // line 299
            yield (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["serviceWithUsage"], "service", [], "any", false, true, false, 299), "categorie", [], "any", true, true, false, 299) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["serviceWithUsage"], "service", [], "any", false, false, false, 299), "categorie", [], "any", false, false, false, 299)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["serviceWithUsage"], "service", [], "any", false, false, false, 299), "categorie", [], "any", false, false, false, 299), "html", null, true)) : ("N/A"));
            yield "</span>
                                                    </div>
                                                </div>

                                                <!-- Usage Percentage -->
                                                <div class=\"usage-percentage\">
                                                    <strong>Utilisation :</strong> ";
            // line 305
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["serviceWithUsage"], "usagePercentage", [], "any", false, false, false, 305), "html", null, true);
            yield "%
                                                    <div class=\"progress mt-1\">
                                                        <div class=\"progress-bar\" role=\"progressbar\" style=\"width: ";
            // line 307
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["serviceWithUsage"], "usagePercentage", [], "any", false, false, false, 307), "html", null, true);
            yield "%;\" aria-valuenow=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["serviceWithUsage"], "usagePercentage", [], "any", false, false, false, 307), "html", null, true);
            yield "\" aria-valuemin=\"0\" aria-valuemax=\"100\"></div>
                                                    </div>
                                                </div>

                                                <!-- Actions -->
                                                <div class=\"service-actions\">
                                                    <a href=\"";
            // line 313
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("update_services", ["id" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["serviceWithUsage"], "service", [], "any", false, false, false, 313), "id", [], "any", false, false, false, 313)]), "html", null, true);
            yield "\" class=\"btn btn-warning btn-sm\">
                                                        <i class=\"fas fa-edit me-1\"></i> Modifier
                                                    </a>
                                                    <a href=\"";
            // line 316
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("delete_services", ["id" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["serviceWithUsage"], "service", [], "any", false, false, false, 316), "id", [], "any", false, false, false, 316)]), "html", null, true);
            yield "\" class=\"btn btn-danger btn-sm\" onclick=\"return confirm('Êtes-vous sûr de vouloir supprimer ce service ?');\">
                                                        <i class=\"fas fa-trash me-1\"></i> Supprimer
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                ";
            $context['_iterated'] = true;
        }
        // line 323
        if (!$context['_iterated']) {
            // line 324
            yield "                                    <div class=\"col-12\">
                                        <div class=\"alert alert-info\" role=\"alert\">
                                            Aucun service trouvé.
                                        </div>
                                    </div>
                                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['serviceWithUsage'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 330
        yield "                            </div>

                            <!-- Pagination -->
                            ";
        // line 333
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["services"]) || array_key_exists("services", $context) ? $context["services"] : (function () { throw new RuntimeError('Variable "services" does not exist.', 333, $this->source); })())) > 0)) {
            // line 334
            yield "                                <div class=\"pagination justify-content-center mt-4\">
                                    <ul class=\"pagination\">
                                        ";
            // line 336
            if ((array_key_exists("previous", $context) && (isset($context["previous"]) || array_key_exists("previous", $context) ? $context["previous"] : (function () { throw new RuntimeError('Variable "previous" does not exist.', 336, $this->source); })()))) {
                // line 337
                yield "                                            <li class=\"page-item\">
                                                <a class=\"page-link\" href=\"";
                // line 338
                yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 338, $this->source); })()), "request", [], "any", false, false, false, 338), "attributes", [], "any", false, false, false, 338), "get", ["_route"], "method", false, false, false, 338));
                yield "?page=";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["previous"]) || array_key_exists("previous", $context) ? $context["previous"] : (function () { throw new RuntimeError('Variable "previous" does not exist.', 338, $this->source); })()), "html", null, true);
                yield "&search=";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 338, $this->source); })()), "request", [], "any", false, false, false, 338), "query", [], "any", false, false, false, 338), "get", ["search"], "method", false, false, false, 338), "html", null, true);
                yield "\">Précédent</a>
                                            </li>
                                        ";
            } else {
                // line 341
                yield "                                            <li class=\"page-item disabled\">
                                                <span class=\"page-link\">Précédent</span>
                                            </li>
                                        ";
            }
            // line 345
            yield "                                        <li class=\"page-item active\">
                                            <span class=\"page-link\">";
            // line 346
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 346, $this->source); })()), "html", null, true);
            yield "</span>
                                        </li>
                                        ";
            // line 348
            if ((array_key_exists("next", $context) && (isset($context["next"]) || array_key_exists("next", $context) ? $context["next"] : (function () { throw new RuntimeError('Variable "next" does not exist.', 348, $this->source); })()))) {
                // line 349
                yield "                                            <li class=\"page-item\">
                                                <a class=\"page-link\" href=\"";
                // line 350
                yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 350, $this->source); })()), "request", [], "any", false, false, false, 350), "attributes", [], "any", false, false, false, 350), "get", ["_route"], "method", false, false, false, 350));
                yield "?page=";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["next"]) || array_key_exists("next", $context) ? $context["next"] : (function () { throw new RuntimeError('Variable "next" does not exist.', 350, $this->source); })()), "html", null, true);
                yield "&search=";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 350, $this->source); })()), "request", [], "any", false, false, false, 350), "query", [], "any", false, false, false, 350), "get", ["search"], "method", false, false, false, 350), "html", null, true);
                yield "\">Suivant</a>
                                            </li>
                                        ";
            } else {
                // line 353
                yield "                                            <li class=\"page-item disabled\">
                                                <span class=\"page-link\">Suivant</span>
                                            </li>
                                        ";
            }
            // line 357
            yield "                                    </ul>
                                </div>
                                <div class=\"text-center mt-2 text-muted\">
                                    Page ";
            // line 360
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["currentPage"]) || array_key_exists("currentPage", $context) ? $context["currentPage"] : (function () { throw new RuntimeError('Variable "currentPage" does not exist.', 360, $this->source); })()), "html", null, true);
            yield " sur ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["services"]) || array_key_exists("services", $context) ? $context["services"] : (function () { throw new RuntimeError('Variable "services" does not exist.', 360, $this->source); })()), "getPageCount", [], "method", false, false, false, 360), "html", null, true);
            yield "
                                </div>
                            ";
        }
        // line 363
        yield "                        </div>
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
        return "services/allserives.html.twig";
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
        return array (  574 => 363,  566 => 360,  561 => 357,  555 => 353,  545 => 350,  542 => 349,  540 => 348,  535 => 346,  532 => 345,  526 => 341,  516 => 338,  513 => 337,  511 => 336,  507 => 334,  505 => 333,  500 => 330,  489 => 324,  487 => 323,  475 => 316,  469 => 313,  458 => 307,  453 => 305,  444 => 299,  437 => 295,  430 => 291,  421 => 285,  417 => 284,  409 => 279,  402 => 275,  395 => 271,  388 => 266,  384 => 264,  376 => 262,  374 => 261,  366 => 256,  362 => 255,  354 => 249,  349 => 248,  339 => 241,  328 => 232,  315 => 231,  77 => 4,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'admin1.html.twig' %}

{% block stylesheets %}
    {{ parent() }}
    <!-- FontAwesome for icons -->
    <link rel=\"stylesheet\" href=\"https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css\">
    <style>
        /* Main Container Styling */
        .content-page {
            max-width: 95%;
            margin: 0 auto;
            padding: 20px;
        }

        /* Container Styling */
        .card-container {
            background-color: #f8f9fa;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
            width: 100%;
        }

        /* Card Styling */
        .card-service {
            border: 1px solid #dee2e6;
            border-radius: 12px;
            background-color: #ffffff;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            width: 100%;
            min-height: 480px;
            display: flex;
            flex-direction: column;
            transition: box-shadow 0.2s ease, transform 0.2s ease;
            margin-bottom: 20px;
        }

        .card-service:hover {
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
            transform: translateY(-4px);
        }

        .card-service .card-body {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        /* Header Styling */
        .service-header {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .service-icon {
            font-size: 24px;
            color: #4169E1;
            margin-right: 12px;
        }

        .service-title {
            font-size: 22px;
            font-weight: 700;
            color: #2c3e50;
            text-decoration: none;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            max-width: 100%;
        }

        .service-title:hover {
            color: #1e3a8a;
        }

        /* Image Styling */
        .service-image {
            width: 180px;
            height: 120px;
            object-fit: cover;
            border-radius: 8px;
            margin: 15px auto;
            display: block;
        }

        /* Description Styling */
        .service-description {
            font-size: 15px;
            color: #34495e;
            margin-bottom: 20px;
            line-height: 1.6;
            flex-grow: 1;
        }

        .service-description strong {
            color: #2c3e50;
            font-weight: 600;
        }

        .service-description .detail-item {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }

        .service-description .detail-icon {
            font-size: 16px;
            color: #4169E1;
            margin-right: 10px;
            width: 20px;
        }

        /* Actions Styling */
        .service-actions {
            border-top: 1px solid #ececec;
            padding-top: 15px;
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        .service-actions .btn {
            font-size: 14px;
            padding: 8px 15px;
        }

        /* Usage Percentage Styling */
        .usage-percentage {
            font-size: 14px;
            color: #34495e;
            text-align: center;
            margin-top: 15px;
        }

        .progress {
            height: 8px;
            border-radius: 4px;
            background-color: #e9ecef;
            margin-top: 5px;
        }

        .progress-bar {
            background-color: #4169E1;
        }

        .badge-domicile {
            font-size: 13px;
            padding: 5px 10px;
            font-weight: 500;
        }

        /* Pagination Styling */
        .pagination {
            --bs-pagination-padding-x: 0.75rem;
            --bs-pagination-padding-y: 0.375rem;
            --bs-pagination-font-size: 1rem;
            --bs-pagination-color: #4169E1;
            --bs-pagination-bg: #fff;
            --bs-pagination-border-width: 1px;
            --bs-pagination-border-color: #dee2e6;
            --bs-pagination-border-radius: 0.375rem;
            --bs-pagination-hover-color: #1e3a8a;
            --bs-pagination-hover-bg: #e9ecef;
            --bs-pagination-hover-border-color: #dee2e6;
            --bs-pagination-active-color: #fff;
            --bs-pagination-active-bg: #4169E1;
            --bs-pagination-active-border-color: #4169E1;
            --bs-pagination-disabled-color: #adb5bd;
            --bs-pagination-disabled-bg: #fff;
            --bs-pagination-disabled-border-color: #dee2e6;
        }

        /* Title and Button Styling */
        .page-title {
            font-size: 24px;
            font-weight: 700;
            color: #2c3e50;
        }

        .add-service-btn {
            padding: 8px 20px;
            font-size: 15px;
            font-weight: 500;
        }

        /* Responsive Adjustments */
        @media (max-width: 1200px) {
            .card-service {
                min-height: 460px;
            }

            .service-image {
                width: 160px;
                height: 110px;
            }
        }

        @media (max-width: 992px) {
            .card-service {
                min-height: 440px;
            }

            .service-title {
                font-size: 20px;
            }

            .service-description {
                font-size: 14px;
            }
        }

        @media (max-width: 768px) {
            .content-page {
                max-width: 100%;
                padding: 15px;
            }
            
            .card-service {
                min-height: 400px;
            }
            
            .row-cols-md-2 {
                grid-template-columns: repeat(1, 1fr);
            }
        }
    </style>
{% endblock %}

{% block body %}
<div class=\"content-page\">
    <div class=\"content\">
        <div class=\"container-fluid\">
            <div class=\"row\">
                <div class=\"col-12\">
                    <div class=\"card border-0\">
                        <div class=\"card-body card-container\">
                            <div class=\"d-flex justify-content-between align-items-center mb-4\">
                                <h3 class=\"page-title mb-0\">Gestion des Services</h3>
                                <a href=\"{{ path('add_services') }}\" class=\"btn btn-primary add-service-btn\">
                                    <i class=\"fas fa-plus me-1\"></i> Ajouter un Service
                                </a>
                            </div>

                            <!-- Services List -->
                            <div class=\"row row-cols-1 row-cols-md-2 g-4\">
                                {% for serviceWithUsage in servicesWithUsage %}
                                    <div class=\"col\">
                                        <div class=\"card card-service h-100\">
                                            <div class=\"card-body d-flex flex-column justify-content-between\">
                                                <!-- Service Header -->
                                                <div class=\"service-header\">
                                                    <i class=\"fas fa-hospital service-icon\"></i>
                                                    <a href=\"{{ path('serviceet', {'id': serviceWithUsage.service.id}) }}\" class=\"service-title\">
                                                        {{ serviceWithUsage.service.nom }}
                                                    </a>
                                                </div>

                                                <!-- Service Image -->
                                                {% if serviceWithUsage.service.image %}
                                                    <img src=\"{{ asset('uploads/services/' ~ serviceWithUsage.service.image) }}\" alt=\"{{ serviceWithUsage.service.nom }}\" class=\"service-image\">
                                                {% else %}
                                                    <p class=\"text-muted text-center mb-3\">Aucune image</p>
                                                {% endif %}

                                                <!-- Service Description -->
                                                <div class=\"service-description\">
                                                    <div class=\"detail-item\">
                                                        <i class=\"fas fa-info-circle detail-icon\"></i>
                                                        <span><strong>Contenu :</strong> {{ serviceWithUsage.service.content|length > 60 ? serviceWithUsage.service.content|slice(0, 60) ~ '...' : serviceWithUsage.service.content }}</span>
                                                    </div>
                                                    <div class=\"detail-item\">
                                                        <i class=\"fas fa-coins detail-icon\"></i>
                                                        <span><strong>Prix :</strong> {{ serviceWithUsage.service.prix }} TND</span>
                                                    </div>
                                                    <div class=\"detail-item\">
                                                        <i class=\"fas fa-clock detail-icon\"></i>
                                                        <span><strong>Durée :</strong> {{ serviceWithUsage.service.duree }} minutes</span>
                                                    </div>
                                                    <div class=\"detail-item\">
                                                        <i class=\"fas fa-home detail-icon\"></i>
                                                        <span><strong>Domicile :</strong>
                                                            <span class=\"badge badge-{{ serviceWithUsage.service.dispoDomicile ? 'success' : 'secondary' }} badge-domicile\">
                                                                {{ serviceWithUsage.service.dispoDomicile ? 'Oui' : 'Non' }}
                                                            </span>
                                                        </span>
                                                    </div>
                                                    <div class=\"detail-item\">
                                                        <i class=\"fas fa-calendar-alt detail-icon\"></i>
                                                        <span><strong>Création :</strong> {{ serviceWithUsage.service.created|date('d/m/Y') }}</span>
                                                    </div>
                                                    <div class=\"detail-item\">
                                                        <i class=\"fas fa-calendar-check detail-icon\"></i>
                                                        <span><strong>Mise à jour :</strong> {{ serviceWithUsage.service.updated ? serviceWithUsage.service.updated|date('d/m/Y') : 'N/A' }}</span>
                                                    </div>
                                                    <div class=\"detail-item\">
                                                        <i class=\"fas fa-tag detail-icon\"></i>
                                                        <span><strong>Catégorie :</strong> {{ serviceWithUsage.service.categorie ?? 'N/A' }}</span>
                                                    </div>
                                                </div>

                                                <!-- Usage Percentage -->
                                                <div class=\"usage-percentage\">
                                                    <strong>Utilisation :</strong> {{ serviceWithUsage.usagePercentage }}%
                                                    <div class=\"progress mt-1\">
                                                        <div class=\"progress-bar\" role=\"progressbar\" style=\"width: {{ serviceWithUsage.usagePercentage }}%;\" aria-valuenow=\"{{ serviceWithUsage.usagePercentage }}\" aria-valuemin=\"0\" aria-valuemax=\"100\"></div>
                                                    </div>
                                                </div>

                                                <!-- Actions -->
                                                <div class=\"service-actions\">
                                                    <a href=\"{{ path('update_services', {'id': serviceWithUsage.service.id}) }}\" class=\"btn btn-warning btn-sm\">
                                                        <i class=\"fas fa-edit me-1\"></i> Modifier
                                                    </a>
                                                    <a href=\"{{ path('delete_services', {'id': serviceWithUsage.service.id}) }}\" class=\"btn btn-danger btn-sm\" onclick=\"return confirm('Êtes-vous sûr de vouloir supprimer ce service ?');\">
                                                        <i class=\"fas fa-trash me-1\"></i> Supprimer
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                {% else %}
                                    <div class=\"col-12\">
                                        <div class=\"alert alert-info\" role=\"alert\">
                                            Aucun service trouvé.
                                        </div>
                                    </div>
                                {% endfor %}
                            </div>

                            <!-- Pagination -->
                            {% if services|length > 0 %}
                                <div class=\"pagination justify-content-center mt-4\">
                                    <ul class=\"pagination\">
                                        {% if previous is defined and previous %}
                                            <li class=\"page-item\">
                                                <a class=\"page-link\" href=\"{{ path(app.request.attributes.get('_route')) }}?page={{ previous }}&search={{ app.request.query.get('search') }}\">Précédent</a>
                                            </li>
                                        {% else %}
                                            <li class=\"page-item disabled\">
                                                <span class=\"page-link\">Précédent</span>
                                            </li>
                                        {% endif %}
                                        <li class=\"page-item active\">
                                            <span class=\"page-link\">{{ currentPage }}</span>
                                        </li>
                                        {% if next is defined and next %}
                                            <li class=\"page-item\">
                                                <a class=\"page-link\" href=\"{{ path(app.request.attributes.get('_route')) }}?page={{ next }}&search={{ app.request.query.get('search') }}\">Suivant</a>
                                            </li>
                                        {% else %}
                                            <li class=\"page-item disabled\">
                                                <span class=\"page-link\">Suivant</span>
                                            </li>
                                        {% endif %}
                                    </ul>
                                </div>
                                <div class=\"text-center mt-2 text-muted\">
                                    Page {{ currentPage }} sur {{ services.getPageCount() }}
                                </div>
                            {% endif %}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
{% endblock %}", "services/allserives.html.twig", "C:\\Users\\Dhia\\Downloads\\InnovaHealth-int\\InnovaHealth-int\\templates\\services\\allserives.html.twig");
    }
}
